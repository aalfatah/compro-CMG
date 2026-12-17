<?php

namespace App\Features\CompanyProfile\Controllers;

use App\Features\CompanyProfile\Models\CompanyProfile;
use App\Features\CompanyProfile\Models\CompanyValue;
use App\Features\Legality\Models\CompanyLegality;
use App\Features\Partners\Models\Partner;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AboutPublicController extends Controller
{
    public function show(): View
    {
        $companyProfile = CompanyProfile::current();
        $values = CompanyValue::query()->active()->ordered()->get();
        $boardMembers = CompanyLegality::query()->active()->where('category', 'board_member')->ordered()->get();
        $partners = Partner::query()->active()->ordered()->get();

        return view('frontend.about.detail', [
            'companyProfile' => $companyProfile,
            'businessDomains' => $values->where('type', 'business_domain')->values(),
            'coreValues' => $values->where('type', 'value')->values(),
            'boardMembers' => $boardMembers,
            'partners' => $partners,
        ]);
    }
}
