<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function store(Request $request, Job $job)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:40'],
            'cover_note' => ['nullable', 'string', 'max:3000'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $cv = $request->file('cv');
        $path = $cv->store('cv');

        JobApplication::create([
            'job_id' => $job->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'cover_note' => $data['cover_note'] ?? null,
            'cv_path' => $path,
            'cv_name' => $cv->getClientOriginalName(),
            'status' => 'new',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('site.careers.apply.success'),
            ], 201);
        }

        return back()->with('success', __('site.careers.apply.success'));
    }
}