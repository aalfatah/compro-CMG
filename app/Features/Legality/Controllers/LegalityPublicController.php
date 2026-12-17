<?php

namespace App\Features\Legality\Controllers;

use App\Features\CompanyProfile\Models\CompanyProfile;
use App\Features\Legality\Models\CompanyLegality;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class LegalityPublicController extends Controller
{
    public function index(): View
    {
        $legalities = CompanyLegality::query()->active()->ordered()->get();

        return view('frontend.legality.detail', [
            'companyProfile' => CompanyProfile::current(),
            'registrations' => $legalities->where('category', 'registration')->values(),
            'deeds' => $legalities->where('category', 'deed')->values(),
            'boardMembers' => $legalities->where('category', 'board_member')->values(),
            'kblis' => $legalities->where('category', 'kbli')->values(),
        ]);
    }
}
