<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\News;
use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        $static = [
            '/' => ['changefreq' => 'weekly', 'priority' => '1.0'],
            '/about' => ['changefreq' => 'monthly', 'priority' => '0.7'],
            '/businesses' => ['changefreq' => 'monthly', 'priority' => '0.7'],
            '/projects' => ['changefreq' => 'weekly', 'priority' => '0.9'],
            '/csr' => ['changefreq' => 'monthly', 'priority' => '0.6'],
            '/news' => ['changefreq' => 'weekly', 'priority' => '0.8'],
            '/careers' => ['changefreq' => 'daily', 'priority' => '0.7'],
        ];

        foreach ($static as $path => $options) {
            $urls[] = ['loc' => url($path)] + $options;
        }

        foreach (Project::query()->latest()->get() as $project) {
            $urls[] = [
                'loc' => route('projects.show', $project),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        foreach (News::query()->published()->latest('published_at')->get() as $article) {
            $urls[] = [
                'loc' => route('news.show', $article),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        foreach (Job::query()->latest()->get() as $job) {
            $urls[] = [
                'loc' => route('careers.show', $job),
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ];
        }

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $body = "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: ".url('/sitemap.xml')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}