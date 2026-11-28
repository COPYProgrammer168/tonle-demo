<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = JobApplication::with('job')
            ->latest()
            ->paginate(15);

        return view('admin.applications.index', compact('applications'));
    }

    public function updateStatus(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:'.implode(',', JobApplication::STATUSES)],
        ]);

        $application->update($data);

        return back()->with('success', __('admin.saved'));
    }

    public function download(JobApplication $application): StreamedResponse
    {
        abort_unless(
            $application->cv_path && Storage::disk()->exists($application->cv_path),
            404,
        );

        return Storage::disk()->download(
            $application->cv_path,
            $application->cv_name ?: basename($application->cv_path),
        );
    }
}