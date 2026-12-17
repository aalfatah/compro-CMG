<?php

namespace App\Features\Projects\Controllers;

use App\Features\Projects\Models\Project;
use App\Features\Solutions\Models\SolutionCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectPublicController extends Controller
{
    public function index(Request $request): View
    {
        $categories = SolutionCategory::query()->active()->ordered()->get();
        $activeCategorySlug = (string) $request->query('category', '');

        $projectsQuery = Project::query()->active()->with('category')->ordered();

        if ($activeCategorySlug !== '') {
            $projectsQuery->whereHas('category', fn ($q) => $q->where('slug', $activeCategorySlug));
        }

        return view('frontend.projects.index', [
            'categories' => $categories,
            'activeCategorySlug' => $activeCategorySlug,
            'projects' => $projectsQuery->paginate(9)->withQueryString(),
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::query()
            ->active()
            ->where('slug', $slug)
            ->with('category')
            ->firstOrFail();

        $relatedProjects = Project::query()
            ->active()
            ->where('id', '!=', $project->id)
            ->ordered()
            ->limit(3)
            ->get();

        return view('frontend.projects.detail', compact('project', 'relatedProjects'));
    }
}
