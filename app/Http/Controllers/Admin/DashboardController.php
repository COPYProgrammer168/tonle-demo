<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\News;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'jobs' => Job::count(),
            'projects' => Project::count(),
            'news' => News::count(),
            'applications' => JobApplication::count(),
            'new_applications' => JobApplication::where('status', 'new')->count(),
        ];

        return view('admin.dashboard', compact('counts'));
    }
}