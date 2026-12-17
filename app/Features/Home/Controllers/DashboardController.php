<?php

namespace App\Features\Home\Controllers;

use App\Features\Contact\Models\ContactInquiry;
use App\Features\Hero\Models\HeroSlide;
use App\Features\Home\Models\SectionConfig;
use App\Features\Legality\Models\CompanyLegality;
use App\Features\Partners\Models\Partner;
use App\Features\Projects\Models\Project;
use App\Features\Solutions\Models\Solution;
use App\Features\Solutions\Models\SolutionCategory;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard.index', [
            'stats' => [
                'categories' => SolutionCategory::query()->count(),
                'solutions' => Solution::query()->count(),
                'projects' => Project::query()->count(),
                'partners' => Partner::query()->count(),
                'legalities' => CompanyLegality::query()->count(),
                'hero_slides' => HeroSlide::query()->count(),
                'unread_inquiries' => ContactInquiry::query()->where('status', 'unread')->count(),
                'total_inquiries' => ContactInquiry::query()->count(),
            ],
            'sections' => SectionConfig::query()->ordered()->get(),
            'recentInquiries' => ContactInquiry::query()->latest()->limit(5)->get(),
        ]);
    }
}
