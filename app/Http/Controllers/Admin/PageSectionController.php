<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\PageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageSectionController extends Controller
{
    use StoresImages;

    public function index()
    {
        $sections = PageSection::query()
            ->orderBy('page')
            ->orderBy('section')
            ->orderBy('sort_order')
            ->paginate(15);

        return view('admin.pages.index', compact('sections'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSection($request);
        $data['image'] = $this->storeImage($request, 'image_file', 'pages', $data['image'] ?? null);
        unset($data['image_file']);

        PageSection::create($data);

        return redirect()->route('admin.pages.index')->with('success', __('admin.saved'));
    }

    public function edit(PageSection $page)
    {
        return view('admin.pages.edit', ['section' => $page]);
    }

    public function update(Request $request, PageSection $page): RedirectResponse
    {
        $data = $this->validateSection($request);
        $data['image'] = $this->storeImage($request, 'image_file', 'pages', $data['image'] ?? $page->image);

        if (! $data['image'] && $page->image) {
            $this->deleteImage($page->image);
        }

        unset($data['image_file']);

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('success', __('admin.saved'));
    }

    public function destroy(PageSection $page): RedirectResponse
    {
        $this->deleteImage($page->image);
        $page->delete();

        return back()->with('success', __('admin.deleted'));
    }

    private function validateSection(Request $request): array
    {
        $data = $request->validate([
            'page' => ['required', 'string', 'in:'.implode(',', PageSection::PAGES)],
            'section' => ['required', 'string', 'max:50'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'title_km' => ['nullable', 'string', 'max:200'],
            'subtitle_en' => ['nullable', 'string', 'max:500'],
            'subtitle_km' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
