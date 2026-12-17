<?php

namespace Database\Seeders;

use App\Features\Hero\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        HeroSlide::query()->truncate();

        $slides = [
            [
                'badge_en' => 'PT. CITRA MEDIA TECHNOLOGY GROUPS • SMART SOLUTION',
                'badge_id' => 'PT. CITRA MEDIA TECHNOLOGY GROUPS • SOLUSI CERDAS',
                'title_en' => 'Innovating with SMART Technology & CREATIVE Solutions',
                'title_id' => 'Berinovasi dengan Teknologi CERDAS & Solusi KREATIF',
                'subtitle_en' => 'Empowering factories, smart buildings, and enterprise networks through integrated Industry 4.0 automation, IT engineering, security systems, and industrial MEP.',
                'subtitle_id' => 'Memberdayakan pabrik, gedung pintar, dan jaringan enterprise melalui otomasi Industri 4.0, rekayasa IT, sistem keamanan, serta MEP industri.',
                'cta_label_en' => 'Explore Solutions',
                'cta_label_id' => 'Jelajahi Solusi',
                'cta_url' => '/solutions',
                'secondary_cta_label_en' => 'Contact Engineering Team',
                'secondary_cta_label_id' => 'Hubungi Tim Engineering',
                'secondary_cta_url' => '/contact',
                'background_image_path' => 'assets/frontend/images/brand/hero-network.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'badge_en' => 'INDUSTRY 4.0 & SYSTEM INTEGRATION',
                'badge_id' => 'INDUSTRI 4.0 & INTEGRASI SISTEM',
                'title_en' => 'Real-Time Visibility for Smart Factories & Data Centers',
                'title_id' => 'Visibilitas Real-Time untuk Smart Factory & Data Center',
                'subtitle_en' => 'From wireless IoT sensors and MES/ERP integration to 24/7 data center construction and integrated command monitoring centers.',
                'subtitle_id' => 'Dari sensor IoT nirkabel dan integrasi MES/ERP hingga konstruksi data center 24/7 dan pusat monitoring komando terintegrasi.',
                'cta_label_en' => 'View Project References',
                'cta_label_id' => 'Lihat Referensi Proyek',
                'cta_url' => '/projects',
                'secondary_cta_label_en' => 'Company Legality',
                'secondary_cta_label_id' => 'Legalitas Perusahaan',
                'secondary_cta_url' => '/legality',
                'background_image_path' => 'assets/frontend/images/solutions/monitoring-center-illustration.png',
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->create($slide);
        }
    }
}
