<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;

class PageController extends Controller
{
    public function home()
    {
        $featured = Project::published()->featured()->ordered()->take(3)->get();

        // If nothing is marked featured, show the latest three instead.
        if ($featured->isEmpty()) {
            $featured = Project::published()->ordered()->take(3)->get();
        }

        return view('pages.home', [
            'services' => Service::active()->ordered()->get(),
            'featured' => $featured,
        ]);
    }

    public function projects()
    {
        return view('projects.index', [
            'projects'   => Project::published()->ordered()->get(),
            'categories' => setting('categories', []),
        ]);
    }

    public function project(string $slug)
    {
        $project = Project::published()->where('slug', $slug)->firstOrFail();

        $others = Project::published()->ordered()->where('id', '!=', $project->id)->get();

        // Next project in the list order (wraps around to the first one)
        $all   = Project::published()->ordered()->get()->values();
        $index = $all->search(fn ($p) => $p->id === $project->id);
        $next  = $all->count() > 1 ? $all[($index + 1) % $all->count()] : null;

        return view('projects.show', [
            'project' => $project,
            'next'    => $next,
            'related' => $others->sortByDesc(fn ($p) => $p->category === $project->category)->take(3),
        ]);
    }
}
