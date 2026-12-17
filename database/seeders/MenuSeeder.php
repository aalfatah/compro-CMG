<?php

namespace Database\Seeders;

use App\Features\Navigation\Models\NavigationMenu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        NavigationMenu::query()->truncate();

        $menus = [
            // Header Navigation
            ['location' => 'header', 'label_en' => 'About Us', 'label_id' => 'Tentang Kami', 'url' => '/about', 'sort_order' => 1],
            ['location' => 'header', 'label_en' => 'Solutions & Services', 'label_id' => 'Solusi & Layanan', 'url' => '/solutions', 'sort_order' => 2],
            ['location' => 'header', 'label_en' => 'Projects', 'label_id' => 'Proyek', 'url' => '/projects', 'sort_order' => 3],
            ['location' => 'header', 'label_en' => 'Legality & KBLI', 'label_id' => 'Legalitas & KBLI', 'url' => '/legality', 'sort_order' => 4],
            ['location' => 'header', 'label_en' => 'Contact', 'label_id' => 'Kontak', 'url' => '/contact', 'sort_order' => 5],

            // Footer Column 1: Company
            ['location' => 'footer_col_1', 'label_en' => 'About PT Citra Media Group', 'label_id' => 'Tentang PT Citra Media Group', 'url' => '/about', 'sort_order' => 1],
            ['location' => 'footer_col_1', 'label_en' => 'Vision, Mission & Values', 'label_id' => 'Visi, Misi & Nilai', 'url' => '/#vision-mission', 'sort_order' => 2],
            ['location' => 'footer_col_1', 'label_en' => 'Company Legality & Deeds', 'label_id' => 'Legalitas & Akta Perusahaan', 'url' => '/legality', 'sort_order' => 3],
            ['location' => 'footer_col_1', 'label_en' => 'Partners & Customers', 'label_id' => 'Mitra & Pelanggan', 'url' => '/#partners', 'sort_order' => 4],

            // Footer Column 2: Smart Solutions
            ['location' => 'footer_col_2', 'label_en' => 'Smart Factory Solution', 'label_id' => 'Solusi Smart Factory', 'url' => '/solutions/smart-factory-solution', 'sort_order' => 1],
            ['location' => 'footer_col_2', 'label_en' => 'Smart Building Solution', 'label_id' => 'Solusi Smart Building', 'url' => '/solutions/smart-building-solution', 'sort_order' => 2],
            ['location' => 'footer_col_2', 'label_en' => 'IP Telephony & VoIP Conference', 'label_id' => 'IP Telephony & Konferensi VoIP', 'url' => '/solutions/ip-telephony-voip', 'sort_order' => 3],
            ['location' => 'footer_col_2', 'label_en' => 'Security & Fire Alarm Systems', 'label_id' => 'Sistem Keamanan & Fire Alarm', 'url' => '/solutions/security-cctv-fire-alarm', 'sort_order' => 4],

            // Footer Column 3: Engineering & MEP
            ['location' => 'footer_col_3', 'label_en' => 'Network Backbone & Fiber Optic', 'label_id' => 'Network Backbone & Fiber Optik', 'url' => '/solutions/network-backbone-infrastructure', 'sort_order' => 1],
            ['location' => 'footer_col_3', 'label_en' => 'Data Center Construction', 'label_id' => 'Konstruksi Data Center', 'url' => '/solutions/data-center-construction', 'sort_order' => 2],
            ['location' => 'footer_col_3', 'label_en' => 'Integrated Monitoring Center', 'label_id' => 'Pusat Monitoring Terintegrasi', 'url' => '/solutions/integrated-monitoring-center', 'sort_order' => 3],
            ['location' => 'footer_col_3', 'label_en' => 'Industrial MEP & HVAC Ducting', 'label_id' => 'MEP Industri & Ducting HVAC', 'url' => '/solutions/industrial-mep-hvac-solutions', 'sort_order' => 4],

            // Footer Column 4: Quick Links
            ['location' => 'footer_col_4', 'label_en' => 'All Solutions Catalog', 'label_id' => 'Katalog Lengkap Solusi', 'url' => '/solutions', 'sort_order' => 1],
            ['location' => 'footer_col_4', 'label_en' => 'Project References', 'label_id' => 'Referensi Proyek', 'url' => '/projects', 'sort_order' => 2],
            ['location' => 'footer_col_4', 'label_en' => 'KBLI 2020 Business Scope', 'label_id' => 'Bidang Usaha KBLI 2020', 'url' => '/legality#kbli', 'sort_order' => 3],
            ['location' => 'footer_col_4', 'label_en' => 'Request a Quotation', 'label_id' => 'Minta Penawaran', 'url' => '/contact', 'sort_order' => 4],

            // Footer Legal Links
            ['location' => 'footer_legal', 'label_en' => 'Company Legality', 'label_id' => 'Legalitas Perusahaan', 'url' => '/legality', 'sort_order' => 1],
            ['location' => 'footer_legal', 'label_en' => 'Contact Us', 'label_id' => 'Hubungi Kami', 'url' => '/contact', 'sort_order' => 2],
        ];

        foreach ($menus as $menu) {
            NavigationMenu::query()->create(array_merge([
                'target' => '_self',
                'is_active' => true,
            ], $menu));
        }
    }
}
