<?php

namespace Database\Seeders;

use App\Features\Settings\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'PT Citra Media Group',
                'legal_name' => 'PT. CITRA MEDIA TECHNOLOGY GROUPS',
                'tagline_en' => 'Smart Technology & Creative Solution',
                'tagline_id' => 'Solusi Teknologi Cerdas & Kreatif',
                'logo_dark_path' => 'assets/frontend/images/brand/cmg-logo-dark.png',
                'logo_white_path' => 'assets/frontend/images/brand/cmg-logo-white.png',
                'favicon_path' => 'assets/frontend/images/brand/cmg-favicon.png',
                'og_image_path' => 'assets/frontend/images/brand/cmg-og.jpg',
                'meta_title_en' => 'PT Citra Media Group | Smart ICT, System Integration & Industrial Engineering',
                'meta_title_id' => 'PT Citra Media Group | Solusi ICT Cerdas, Integrasi Sistem & Teknik Industri',
                'meta_description_en' => 'PT Citra Media Group (PT. Citra Media Technology Groups) delivers Smart Factory, Smart Building, Network Integration, Data Center, Security Systems, and Industrial MEP/HVAC solutions across Indonesia.',
                'meta_description_id' => 'PT Citra Media Group (PT. Citra Media Technology Groups) menghadirkan solusi Smart Factory, Smart Building, Integrasi Jaringan, Data Center, Sistem Keamanan, dan MEP/HVAC Industri di Indonesia.',
                'meta_keywords' => 'PT Citra Media Group, Citra Media Technology Groups, Smart Factory, Smart Building, System Integration, Network Backbone, Data Center, Security System, HVAC Ducting',
                'phone_primary' => '085718419993',
                'phone_secondary' => '081285366844',
                'whatsapp_number' => '6285718419993',
                'email' => 'citramedia.techgroups@gmail.com',
                'website_url' => 'https://www.citramedia.group',
                'address' => 'Plaza Aminta Lt.5, Jl. TB Simatupang Kav 10, Jakarta Selatan 12310',
                'google_maps_embed' => 'https://www.google.com/maps?q=Plaza+Aminta+TB+Simatupang+Kav+10+Jakarta+Selatan&output=embed',
                'header_cta_label_en' => 'Request Consultation',
                'header_cta_label_id' => 'Konsultasi Proyek',
                'header_cta_url' => '/contact',
                'footer_copyright_en' => '© 2026 PT Citra Media Group (PT. Citra Media Technology Groups). All Rights Reserved.',
                'footer_copyright_id' => '© 2026 PT Citra Media Group (PT. Citra Media Technology Groups). Hak Cipta Dilindungi.',
                'social_links_json' => [
                    ['platform' => 'LinkedIn', 'url' => 'https://www.linkedin.com', 'icon' => 'ti-brand-linkedin'],
                    ['platform' => 'Instagram', 'url' => 'https://www.instagram.com', 'icon' => 'ti-brand-instagram'],
                    ['platform' => 'YouTube', 'url' => 'https://www.youtube.com', 'icon' => 'ti-brand-youtube'],
                    ['platform' => 'WhatsApp', 'url' => 'https://wa.me/6285718419993', 'icon' => 'ti-brand-whatsapp'],
                ],
                'sister_company_name' => env('SISTER_COMPANY_NAME', 'PT Citra Mitra Wood'),
                'sister_company_url' => env('SISTER_COMPANY_URL') ?: null,
                'ga_measurement_id' => null,
                'show_preloader' => false,
            ]
        );
    }
}
