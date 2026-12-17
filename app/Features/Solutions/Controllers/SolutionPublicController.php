<?php

namespace App\Features\Solutions\Controllers;

use App\Features\CompanyProfile\Models\CompanyValue;
use App\Features\Partners\Models\Partner;
use App\Features\Solutions\Models\Solution;
use App\Features\Solutions\Models\SolutionCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SolutionPublicController extends Controller
{
    public function index(Request $request): View
    {
        $categories = SolutionCategory::query()->active()->ordered()->get();
        $activeCategorySlug = (string) $request->query('category', '');

        $solutionsQuery = Solution::query()
            ->active()
            ->with(['category', 'items' => fn ($q) => $q->active()->ordered()])
            ->ordered();

        if ($activeCategorySlug !== '') {
            $solutionsQuery->whereHas('category', fn ($q) => $q->where('slug', $activeCategorySlug));
        }

        return view('frontend.solutions.index', [
            'categories' => $categories,
            'activeCategorySlug' => $activeCategorySlug,
            'solutions' => $solutionsQuery->paginate(9)->withQueryString(),
        ]);
    }

    public function show(string $slug): View
    {
        $solution = Solution::query()
            ->active()
            ->where('slug', $slug)
            ->with([
                'category',
                'items' => fn ($q) => $q->active()->ordered(),
            ])
            ->firstOrFail();

        $relatedSolutions = Solution::query()
            ->active()
            ->where('category_id', $solution->category_id)
            ->where('id', '!=', $solution->id)
            ->ordered()
            ->limit(3)
            ->get();

        $partners = Partner::query()
            ->active()
            ->where('solution_category_id', $solution->category_id)
            ->ordered()
            ->get();

        $methodologySteps = $solution->slug === 'smart-factory-solution'
            ? CompanyValue::query()->active()->where('type', 'smart_factory_step')->ordered()->get()
            : collect();

        return view('frontend.solutions.detail', compact('solution', 'relatedSolutions', 'partners', 'methodologySteps'));
    }
}
