<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait StoresImages
{
    protected function storeImage(Request $request, string $field, string $folder, ?string $current = null): ?string
    {
        $file = $request->file($field);

        if (! $file instanceof UploadedFile) {
            return $current;
        }

        $directory = public_path('uploads/'.$folder);
        File::ensureDirectoryExists($directory);

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $base = $base !== '' ? $base : 'image';
        $name = $base.'-'.Str::lower(Str::random(6)).'.'.$file->extension();

        $file->move($directory, $name);

        $this->deleteImage($current);

        return 'uploads/'.$folder.'/'.$name;
    }

    protected function deleteImage(?string $path): void
    {
        if (! $path || ! Str::startsWith($path, 'uploads/')) {
            return;
        }

        $full = public_path($path);

        if (File::exists($full)) {
            File::delete($full);
        }
    }
}
