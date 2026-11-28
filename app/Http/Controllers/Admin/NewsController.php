<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    use StoresImages;

    public function index()
    {
        $news = News::latest()->paginate(10);

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateNews($request);
        $data['image'] = $this->storeImage($request, 'image_file', 'news', $data['image'] ?? null);
        unset($data['image_file']);

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', __('admin.saved'));
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $data = $this->validateNews($request, $news->id);
        $data['image'] = $this->storeImage($request, 'image_file', 'news', $data['image'] ?? $news->image);

        if (! $data['image'] && $news->image) {
            $this->deleteImage($news->image);
        }

        unset($data['image_file']);

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', __('admin.saved'));
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deleteImage($news->image);
        $news->delete();

        return back()->with('success', __('admin.deleted'));
    }

    private function validateNews(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'title_en' => ['required', 'string', 'max:200'],
            'title_km' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:200', 'unique:news,slug'.($id ? ",{$id}" : '')],
            'body_en' => ['required', 'string'],
            'body_km' => ['required', 'string'],
            'category_en' => ['nullable', 'string', 'max:100'],
            'category_km' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'published_at' => ['nullable', 'date'],
        ]);
    }
}
