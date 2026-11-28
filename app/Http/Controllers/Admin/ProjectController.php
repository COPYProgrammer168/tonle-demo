<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    use StoresImages;

    public function index()
    {
        $projects = Project::latest()->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['gallery'] = $this->gallery($request);
        $data['image'] = $this->storeImage($request, 'image_file', 'projects', $data['image'] ?? null);
        unset($data['image_file']);

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success', __('admin.saved'));
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validateProject($request, $project->id);
        $data['gallery'] = $this->gallery($request);
        $data['image'] = $this->storeImage($request, 'image_file', 'projects', $data['image'] ?? $project->image);

        if (! $data['image'] && $project->image) {
            $this->deleteImage($project->image);
        }

        unset($data['image_file']);

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', __('admin.saved'));
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->deleteImage($project->image);
        $project->delete();

        return back()->with('success', __('admin.deleted'));
    }

    private function validateProject(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'name_en' => ['required', 'string', 'max:150'],
            'name_km' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:180', 'unique:projects,slug'.($id ? ",{$id}" : '')],
            'type' => ['required', 'string', 'in:borey,condo,commercial'],
            'location_en' => ['required', 'string', 'max:100'],
            'location_km' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:completed,under_construction,planned'],
            'description_en' => ['required', 'string'],
            'description_km' => ['required', 'string'],
            'gallery' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function gallery(Request $request): array
    {
        $raw = trim((string) $request->input('gallery', ''));

        if ($raw === '') {
            return ['images/gallery-1.jpg', 'images/gallery-2.jpg', 'images/gallery-3.jpg'];
        }

        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }
}
