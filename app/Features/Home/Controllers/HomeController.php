<?php

namespace App\Features\Home\Controllers;

use App\Features\CompanyProfile\Models\CompanyProfile;
use App\Features\CompanyProfile\Models\CompanyValue;
use App\Features\Hero\Models\HeroSlide;
use App\Features\Home\Models\SectionConfig;
use App\Features\Legality\Models\CompanyLegality;
use App\Features\Partners\Models\Partner;
use App\Features\Projects\Models\Project;
use App\Features\Solutions\Models\Solution;
use App\Features\Solutions\Models\SolutionCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sections = SectionConfig::query()
            ->active()
            ->ordered()
            ->get()
            ->keyBy('section_key');

        $heroSlides = HeroSlide::query()->active()->ordered()->get();
        $companyProfile = CompanyProfile::current();
        $companyValues = CompanyValue::query()->active()->ordered()->get();
        $legalities = CompanyLegality::query()->active()->ordered()->get();
        $categories = SolutionCategory::query()->active()->ordered()->with(['solutions' => fn ($q) => $q->active()->ordered()])->get();
        $featuredSolutions = Solution::query()->active()->where('is_featured', true)->ordered()->with('category')->limit(6)->get();
        $projects = Project::query()->active()->ordered()->with('category')->limit(6)->get();
        $partners = Partner::query()->active()->ordered()->get();

        return view('frontend.home.index', [
            'sections' => $sections,
            'heroSlides' => $heroSlides,
            'companyProfile' => $companyProfile,
            'businessDomains' => $companyValues->where('type', 'business_domain')->values(),
            'coreValues' => $companyValues->where('type', 'value')->values(),
            'smartFactorySteps' => $companyValues->where('type', 'smart_factory_step')->values(),
            'registrations' => $legalities->where('category', 'registration')->values(),
            'kblis' => $legalities->where('category', 'kbli')->values(),
            'solutionCategories' => $categories,
            'featuredSolutions' => $featuredSolutions,
            'projects' => $projects,
            'partners' => $partners,
        ]);
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $solutions = collect();
        $projects = collect();
        $legalities = collect();

        if ($query !== '') {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $query).'%';
            $solutions = Solution::query()
                ->active()
                ->where(function ($q) use ($like) {
                    $q->where('title_en', 'like', $like)
                        ->orWhere('title_id', 'like', $like)
                        ->orWhere('summary_en', 'like', $like)
                        ->orWhere('summary_id', 'like', $like);
                })
                ->with('category')
                ->ordered()
                ->get();

            $projects = Project::query()
                ->active()
                ->where(function ($q) use ($like) {
                    $q->where('title_en', 'like', $like)
                        ->orWhere('title_id', 'like', $like)
                        ->orWhere('summary_en', 'like', $like)
                        ->orWhere('summary_id', 'like', $like);
                })
                ->with('category')
                ->ordered()
                ->get();

            $legalities = CompanyLegality::query()
                ->active()
                ->where(function ($q) use ($like) {
                    $q->where('code_or_number', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('title_id', 'like', $like);
                })
                ->ordered()
                ->get();
        }

        return view('frontend.search.index', compact('query', 'solutions', 'projects', 'legalities'));
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        $target = in_array($locale, ['en', 'id'], true) ? $locale : 'en';
        session(['cmg_locale' => $target]);

        return redirect()->back()->withCookie(cookie('cmg_locale', $target, 60 * 24 * 365));
    }
}
