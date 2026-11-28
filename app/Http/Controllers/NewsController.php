<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $news = News::query()
            ->published()
            ->latest('published_at')
            ->paginate(4)
            ->withQueryString();

        return view('pages.news', compact('news'));
    }

    public function show(News $news)
    {
        abort_unless($news->published_at !== null && $news->published_at->isPast(), 404);

        $latest = News::query()
            ->published()
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.news.show', compact('news', 'latest'));
    }
}