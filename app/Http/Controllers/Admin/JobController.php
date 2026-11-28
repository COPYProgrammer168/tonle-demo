<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::latest()->paginate(10);

        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('admin.jobs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateJob($request);

        Job::create($data);

        return redirect()->route('admin.jobs.index')->with('success', __('admin.saved'));
    }

    public function edit(Job $job)
    {
        return view('admin.jobs.edit', compact('job'));
    }

    public function update(Request $request, Job $job): RedirectResponse
    {
        $data = $this->validateJob($request, $job->id);

        $job->update($data);

        return redirect()->route('admin.jobs.index')->with('success', __('admin.saved'));
    }

    public function destroy(Job $job): RedirectResponse
    {
        $job->delete();

        return back()->with('success', __('admin.deleted'));
    }

    private function validateJob(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'title_en' => ['required', 'string', 'max:150'],
            'title_km' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:180', 'unique:job_openings,slug'.($id ? ",{$id}" : '')],
            'department' => ['required', 'string', 'in:it,engineering,sales'],
            'location_en' => ['required', 'string', 'max:100'],
            'location_km' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'in:internship,full_time'],
            'description_en' => ['required', 'string'],
            'description_km' => ['required', 'string'],
            'responsibilities_en' => ['required', 'string'],
            'responsibilities_km' => ['required', 'string'],
            'requirements_en' => ['required', 'string'],
            'requirements_km' => ['required', 'string'],
        ]);
    }
}