<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['type', 'status', 'search']);

        $projects = Project::query()
            ->filter($filters)
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('pages.projects', compact('projects', 'filters'));
    }

    public function show(Project $project)
    {
        $related = Project::query()
            ->where('id', '!=', $project->id)
            ->latest()
            ->take(3)
            ->get();

        return view('pages.project.show', compact('project', 'related'));
    }
}