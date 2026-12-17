<?php

namespace Database\Seeders;

use App\Features\Partners\Models\Partner;
use App\Features\Solutions\Models\SolutionCategory;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        Partner::query()->truncate();

        $catSmart = SolutionCategory::query()->where('slug', 'smart-solutions')->first()?->id;
        $catSystem = SolutionCategory::query()->where('slug', 'smart-system')->first()?->id;
        $catSec = SolutionCategory::query()->where('slug', 'security-system')->first()?->id;
        $catIt = SolutionCategory::query()->where('slug', 'it-engineering-service')->first()?->id;

        $partners = [
            // Page 4 Main Partners & Customers
            ['name' => 'Hikvision', 'type' => 'partner', 'solution_category_id' => $catSec, 'logo_path' => 'assets/frontend/images/partners/hikvision.png', 'sort_order' => 1],
            ['name' => 'Belden', 'type' => 'partner', 'solution_category_id' => $catIt, 'logo_path' => 'assets/frontend/images/partners/belden.png', 'sort_order' => 2],
            ['name' => 'Lenovo', 'type' => 'partner', 'solution_category_id' => $catIt, 'logo_path' => 'assets/frontend/images/partners/lenovo.png', 'sort_order' => 3],
            ['name' => 'NetVil', 'type' => 'partner', 'solution_category_id' => $catIt, 'logo_path' => 'assets/frontend/images/partners/netvil.png', 'sort_order' => 4],
            ['name' => 'KCC', 'type' => 'customer', 'solution_category_id' => $catSmart, 'logo_path' => 'assets/frontend/images/partners/kcc.png', 'sort_order' => 5],
            ['name' => 'TOA', 'type' => 'partner', 'solution_category_id' => $catSec, 'logo_path' => 'assets/frontend/images/partners/toa.png', 'sort_order' => 6],
            ['name' => 'Solution', 'type' => 'partner', 'solution_category_id' => $catSec, 'logo_path' => 'assets/frontend/images/partners/solution.png', 'sort_order' => 7],
            ['name' => 'ALBox Smart', 'type' => 'partner', 'solution_category_id' => $catSmart, 'logo_path' => 'assets/frontend/images/partners/albox-smart.png', 'sort_order' => 8],
            ['name' => 'Parkland', 'type' => 'customer', 'solution_category_id' => $catSmart, 'logo_path' => 'assets/frontend/images/partners/parkland.png', 'sort_order' => 9],
            ['name' => 'Cisco', 'type' => 'partner', 'solution_category_id' => $catIt, 'logo_path' => 'assets/frontend/images/partners/cisco.png', 'sort_order' => 10],

            // Technology Principals across Solutions (Pages 8, 13-18)
            ['name' => 'Autonics', 'type' => 'technology_brand', 'solution_category_id' => $catSmart, 'logo_path' => 'assets/frontend/images/partners/autonics.png', 'sort_order' => 11],
            ['name' => 'OMRON', 'type' => 'technology_brand', 'solution_category_id' => $catSmart, 'logo_path' => 'assets/frontend/images/partners/omron.png', 'sort_order' => 12],
            ['name' => 'Schneider Electric', 'type' => 'technology_brand', 'solution_category_id' => $catSmart, 'logo_path' => 'assets/frontend/images/partners/schneider-electric.png', 'sort_order' => 13],
            ['name' => 'S-net', 'type' => 'technology_brand', 'solution_category_id' => $catSmart, 'logo_path' => 'assets/frontend/images/partners/snet.png', 'sort_order' => 14],
            ['name' => 'AVTECH', 'type' => 'technology_brand', 'solution_category_id' => $catSec, 'logo_path' => 'assets/frontend/images/partners/avtech.png', 'sort_order' => 15],
            ['name' => 'Bose', 'type' => 'technology_brand', 'solution_category_id' => $catSec, 'logo_path' => 'assets/frontend/images/partners/bose.png', 'sort_order' => 16],
            ['name' => 'TP-Link', 'type' => 'technology_brand', 'solution_category_id' => $catSystem, 'logo_path' => 'assets/frontend/images/partners/tp-link.png', 'sort_order' => 17],
            ['name' => 'LS Cable', 'type' => 'technology_brand', 'solution_category_id' => $catIt, 'logo_path' => 'assets/frontend/images/partners/ls-cable.png', 'sort_order' => 18],
            ['name' => 'Fanvil', 'type' => 'technology_brand', 'solution_category_id' => $catSystem, 'logo_path' => 'assets/frontend/images/partners/fanvil.png', 'sort_order' => 19],
            ['name' => 'Polycom', 'type' => 'technology_brand', 'solution_category_id' => $catSystem, 'logo_path' => 'assets/frontend/images/partners/polycom.png', 'sort_order' => 20],
            ['name' => 'Logitech', 'type' => 'technology_brand', 'solution_category_id' => $catSystem, 'logo_path' => 'assets/frontend/images/partners/logitech.png', 'sort_order' => 21],
            ['name' => 'Hong Chang', 'type' => 'technology_brand', 'solution_category_id' => $catSec, 'logo_path' => 'assets/frontend/images/partners/hong-chang.png', 'sort_order' => 22],
            ['name' => 'Honeywell', 'type' => 'technology_brand', 'solution_category_id' => $catSec, 'logo_path' => 'assets/frontend/images/partners/honeywell.png', 'sort_order' => 23],
            ['name' => 'Bosch', 'type' => 'technology_brand', 'solution_category_id' => $catSec, 'logo_path' => 'assets/frontend/images/partners/bosch.png', 'sort_order' => 24],
            ['name' => 'Panasonic', 'type' => 'technology_brand', 'solution_category_id' => $catSec, 'logo_path' => 'assets/frontend/images/partners/panasonic.png', 'sort_order' => 25],
        ];

        foreach ($partners as $p) {
            Partner::query()->create(array_merge(['is_active' => true], $p));
        }
    }
}
