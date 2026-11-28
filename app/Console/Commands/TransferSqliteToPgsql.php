<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class TransferSqliteToPgsql extends Command
{
    /**
     * Copy the local SQLite database (demo data) into the configured
     * PostgreSQL connection (e.g. Neon on Render).
     */
    protected $signature = 'tonle:sqlite-to-pgsql
        {--target=pgsql : Target connection name}
        {--url= : Target connection URL (overrides the target connection; falls back to TARGET_DB_URL / DATABASE_URL_UNPOOLED)}
        {--backup : Copy database/database.sqlite into backups/ first}
        {--truncate : Empty the target tables before inserting}
        {--chunk=500 : Rows per insert}';

    protected $description = 'Back up the SQLite database and transfer its rows into PostgreSQL';

    public function handle(): int
    {
        $target = (string) $this->option('target');
        $chunk = max(1, (int) $this->option('chunk'));

        $sqlitePath = database_path('database.sqlite');
        if (! is_file($sqlitePath)) {
            $this->error("SQLite database not found: {$sqlitePath}");

            return self::FAILURE;
        }

        if ($this->option('backup')) {
            $dir = base_path('backups');
            File::ensureDirectoryExists($dir);
            $copy = $dir.'/database-'.now()->format('Ymd-His').'.sqlite';
            File::copy($sqlitePath, $copy);
            $this->info("Backed up SQLite -> {$copy}");
        }

        // Force the source to the local SQLite file (never the target URL).
        config([
            'database.connections.sqlite.url' => null,
            'database.connections.sqlite.database' => $sqlitePath,
        ]);
        DB::purge('sqlite');

        // Point the target connection at the given URL (or the unpooled Neon URL).
        $targetUrl = $this->option('url')
            ?: (env('TARGET_DB_URL') ?: env('DATABASE_URL_UNPOOLED'));
        if ($targetUrl) {
            config(["database.connections.{$target}.url" => $targetUrl]);
            DB::purge($target);
        }

        $src = DB::connection('sqlite');
        $dst = DB::connection($target);

        // Runtime-only tables we never copy.
        $skip = [
            'migrations', 'sessions', 'cache', 'cache_locks',
            'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens',
        ];

        // Parent tables first so foreign keys are satisfied.
        $order = [
            'users', 'projects', 'news', 'job_openings', 'job_applications',
            'contact_messages', 'newsletter_subscribers', 'page_sections',
        ];

        $tables = $src->select(
            "select name from sqlite_master where type='table' and name not like 'sqlite_%' order by name"
        );
        $names = array_map(fn ($r) => (string) $r->name, $tables);
        $names = array_values(array_filter($names, fn ($n) => ! in_array($n, $skip, true)));

        usort($names, function (string $a, string $b) use ($order) {
            $pa = array_search($a, $order, true);
            $pb = array_search($b, $order, true);
            $pa = $pa === false ? 999 : $pa;
            $pb = $pb === false ? 999 : $pb;

            return $pa <=> $pb;
        });

        if ($this->option('truncate')) {
            foreach (array_reverse($names) as $t) {
                $dst->table($t)->delete();
            }
            $this->info('Truncated target tables.');
        }

        $total = 0;

        foreach ($names as $t) {
            $rows = $src->table($t)->get()->map(fn ($r) => (array) $r)->all();

            if (empty($rows)) {
                $this->line("  {$t}: 0 rows (skipped)");

                continue;
            }

            // Cast SQLite 0/1 into real booleans for Postgres boolean columns.
            $boolCols = [];
            try {
                $columns = $dst->getSchemaBuilder()->getColumns($t);
                $boolCols = array_values(array_map(
                    fn ($c) => $c['name'],
                    array_filter($columns, fn ($c) => ($c['type_name'] ?? '') === 'bool'),
                ));
            } catch (\Throwable $e) {
                // Column introspection unavailable; insert as-is.
            }

            if (! empty($boolCols)) {
                foreach ($rows as &$row) {
                    foreach ($boolCols as $bc) {
                        if (array_key_exists($bc, $row)) {
                            $row[$bc] = (bool) $row[$bc];
                        }
                    }
                }
                unset($row);
            }

            $dst->transaction(function () use ($dst, $t, $rows, $chunk) {
                foreach (array_chunk($rows, $chunk) as $part) {
                    $dst->table($t)->insert($part);
                }
            });

            // Keep the id sequence ahead of the explicit ids we just inserted.
            try {
                $dst->statement(
                    'SELECT setval(pg_get_serial_sequence(?, \'id\'), COALESCE((SELECT MAX(id) FROM "'.$t.'"), 1), true)',
                    [$t]
                );
            } catch (\Throwable $e) {
                // Table has no serial id; ignore.
            }

            $count = count($rows);
            $total += $count;
            $this->line("  {$t}: {$count} rows");
        }

        $this->info("Done. Transferred {$total} rows into the '{$target}' connection.");

        return self::SUCCESS;
    }
}