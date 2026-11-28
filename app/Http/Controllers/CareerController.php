<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['department', 'location']);

        $jobs = Job::query()
            ->filter($filters)
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $locations = Job::query()
            ->select('location_en')
            ->distinct()
            ->orderBy('location_en')
            ->pluck('location_en');

        return view('pages.careers', compact('jobs', 'filters', 'locations'));
    }

    public function show(Job $job)
    {
        return view('pages.careers.show', compact('job'));
    }

    public function apply(Job $job)
    {
        return view('pages.careers.apply', compact('job'));
    }
}