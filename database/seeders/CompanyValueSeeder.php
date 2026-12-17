<?php

namespace Database\Seeders;

use App\Features\CompanyProfile\Models\CompanyValue;
use Illuminate\Database\Seeder;

class CompanyValueSeeder extends Seeder
{
    public function run(): void
    {
        CompanyValue::query()->truncate();

        $items = [
            // 5 Core Business Domains (PDF Page 2)
            [
                'type' => 'business_domain',
                'title_en' => 'Smart Factory Solution',
                'title_id' => 'Solusi Smart Factory',
                'description_en' => 'Industry 4.0 sensor deployment, OEE tracking, MES/ERP integration, inventory & power monitoring.',
                'description_id' => 'Implementasi sensor Industri 4.0, pelacakan OEE, integrasi MES/ERP, inventori & monitoring daya.',
                'icon_class' => 'ti-building-factory-2',
                'sort_order' => 1,
            ],
            [
                'type' => 'business_domain',
                'title_en' => 'Smart Building Solution',
                'title_id' => 'Solusi Smart Building',
                'description_en' => 'Intelligent building automation, energy management, in-building fiber/Wi-Fi, and 3D security monitoring.',
                'description_id' => 'Otomasi gedung cerdas, manajemen energi, jaringan fiber/Wi-Fi gedung, dan monitoring keamanan 3D.',
                'icon_class' => 'ti-building-skyscraper',
                'sort_order' => 2,
            ],
            [
                'type' => 'business_domain',
                'title_en' => 'Smart Home Solution',
                'title_id' => 'Solusi Smart Home',
                'description_en' => 'Connected residential automation for lighting, HVAC, smart security, and remote access control.',
                'description_id' => 'Otomasi hunian terhubung untuk pencahayaan, tata udara, keamanan pintar, dan kontrol akses jarak jauh.',
                'icon_class' => 'ti-home-cog',
                'sort_order' => 3,
            ],
            [
                'type' => 'business_domain',
                'title_en' => 'System Integration',
                'title_id' => 'Integrasi Sistem',
                'description_en' => 'Unified convergence of IP telephony, VoIP conference, fire alarm, paging, CCTV, and enterprise apps.',
                'description_id' => 'Konvergensi terpadu IP telephony, konferensi VoIP, fire alarm, paging, CCTV, dan aplikasi enterprise.',
                'icon_class' => 'ti-cpu',
                'sort_order' => 4,
            ],
            [
                'type' => 'business_domain',
                'title_en' => 'Network Integration',
                'title_id' => 'Integrasi Jaringan',
                'description_en' => 'Enterprise fiber optic backbone, LAN/WAN/WLAN, data center construction, and 24/7 monitoring.',
                'description_id' => 'Backbone fiber optik enterprise, LAN/WAN/WLAN, konstruksi data center, serta pemantauan 24/7.',
                'icon_class' => 'ti-network',
                'sort_order' => 5,
            ],

            // 4 Core Values (PDF Page 5)
            [
                'type' => 'value',
                'title_en' => 'Improve the Quality of Work',
                'title_id' => 'Meningkatkan Kualitas Kerja',
                'description_en' => 'Delivering precision engineering and measurable operational quality across every deployment.',
                'description_id' => 'Menghadirkan rekayasa presisi dan kualitas operasional terukur pada setiap implementasi.',
                'icon_class' => 'ti-award',
                'sort_order' => 1,
            ],
            [
                'type' => 'value',
                'title_en' => 'Provides Convenience in Working',
                'title_id' => 'Memberikan Kemudahan Bekerja',
                'description_en' => 'Streamlining workflows with intuitive dashboards, automated alerts, and reliable infrastructure.',
                'description_id' => 'Menyederhanakan alur kerja melalui dashboard intuitif, notifikasi otomatis, dan infrastruktur andal.',
                'icon_class' => 'ti-sparkles',
                'sort_order' => 2,
            ],
            [
                'type' => 'value',
                'title_en' => 'Increasing Company Connectivity',
                'title_id' => 'Meningkatkan Konektivitas Perusahaan',
                'description_en' => 'Connecting offices, plants, remote sites, and teams over resilient high-speed networks.',
                'description_id' => 'Menghubungkan kantor, pabrik, lokasi terpencil, dan tim melalui jaringan berkecepatan tinggi yang tangguh.',
                'icon_class' => 'ti-plug-connected',
                'sort_order' => 3,
            ],
            [
                'type' => 'value',
                'title_en' => 'Supporting the Industry 4.0 Movement',
                'title_id' => 'Mendukung Gerakan Industri 4.0',
                'description_en' => 'Accelerating digital transformation with IoT telemetry, real-time analytics, and smart automation.',
                'description_id' => 'Mempercepat transformasi digital dengan telemetri IoT, analitik real-time, dan otomasi cerdas.',
                'icon_class' => 'ti-rocket',
                'sort_order' => 4,
            ],

            // 5-Step Smart Factory Methodology (PDF Page 8)
            [
                'type' => 'smart_factory_step',
                'step_number' => 1,
                'title_en' => 'Design',
                'title_id' => 'Perancangan',
                'description_en' => 'Our experienced team designs tailored architecture based on your plant requirements.',
                'description_id' => 'Tim berpengalaman kami merancang solusi khusus sesuai kebutuhan pabrik Anda.',
                'icon_class' => 'ti-compass',
                'sort_order' => 1,
            ],
            [
                'type' => 'smart_factory_step',
                'step_number' => 2,
                'title_en' => 'Gathering',
                'title_id' => 'Pengumpulan Data',
                'description_en' => 'We provide sensor and edge technologies to gather accurate real-time data from your equipment.',
                'description_id' => 'Kami menyediakan teknologi sensor untuk menghimpun data real-time dari peralatan produksi Anda.',
                'icon_class' => 'ti-access-point',
                'sort_order' => 2,
            ],
            [
                'type' => 'smart_factory_step',
                'step_number' => 3,
                'title_en' => 'Visualization',
                'title_id' => 'Visualisasi',
                'description_en' => 'We deliver clear, interactive visualization dashboards for leaner and more efficient operations.',
                'description_id' => 'Kami menghadirkan visualisasi sistem yang jernih agar operasional lebih ramping dan efisien.',
                'icon_class' => 'ti-chart-dots-3',
                'sort_order' => 3,
            ],
            [
                'type' => 'smart_factory_step',
                'step_number' => 4,
                'title_en' => 'Analyze',
                'title_id' => 'Analisis',
                'description_en' => 'We analyze your production process and KPIs so our solution generates measurable business benefits.',
                'description_id' => 'Kami menganalisis proses bisnis Anda agar solusi yang diterapkan memberi manfaat nyata.',
                'icon_class' => 'ti-chart-bar',
                'sort_order' => 4,
            ],
            [
                'type' => 'smart_factory_step',
                'step_number' => 5,
                'title_en' => 'Products',
                'title_id' => 'Produk Kelas Dunia',
                'description_en' => 'We partner with class-leading, industrial-grade equipment principals as part of our integrated solutions.',
                'description_id' => 'Kami bermitra dengan produsen perangkat industri kelas dunia sebagai bagian dari solusi terpadu.',
                'icon_class' => 'ti-packages',
                'sort_order' => 5,
            ],
        ];

        foreach ($items as $item) {
            CompanyValue::query()->create(array_merge([
                'is_active' => true,
            ], $item));
        }
    }
}
