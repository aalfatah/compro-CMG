<?php

namespace Database\Seeders;

use App\Features\Home\Models\SectionConfig;
use Illuminate\Database\Seeder;

class SectionConfigSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'section_key' => 'hero',
                'eyebrow_en' => 'Smart Technology & Creative Solution',
                'eyebrow_id' => 'Teknologi Cerdas & Solusi Kreatif',
                'title_en' => 'PT Citra Media Group',
                'title_id' => 'PT Citra Media Group',
                'subtitle_en' => 'Innovating with SMART technology & CREATIVE solutions to stay one step ahead of the market.',
                'subtitle_id' => 'Berinovasi dengan teknologi CERDAS & solusi KREATIF untuk selalu selangkah lebih maju di pasar.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section_key' => 'about',
                'eyebrow_en' => 'About Company',
                'eyebrow_id' => 'Tentang Perusahaan',
                'title_en' => 'Always One Step Ahead of Customer Expectations',
                'title_id' => 'Selangkah Lebih Maju dari Ekspektasi Pelanggan',
                'subtitle_en' => 'Creative convergence methods with intelligent technology that adds measurable value across Smart Factory, Smart Building, System Integration, and Network Infrastructure.',
                'subtitle_id' => 'Metode konvergensi kreatif dengan teknologi cerdas yang memberikan nilai tambah terukur pada Smart Factory, Smart Building, Integrasi Sistem, dan Infrastruktur Jaringan.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'section_key' => 'vision_mission',
                'eyebrow_en' => 'Vision, Mission & Values',
                'eyebrow_id' => 'Visi, Misi & Nilai Inti',
                'title_en' => 'Empowering Enterprise Connectivity & Industry 4.0',
                'title_id' => 'Mendorong Konektivitas Perusahaan & Industri 4.0',
                'subtitle_en' => 'Combining intelligent ICT architecture with the highest level of engineering service.',
                'subtitle_id' => 'Menggabungkan arsitektur ICT cerdas dengan tingkat layanan rekayasa terbaik.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'section_key' => 'solutions',
                'eyebrow_en' => 'Solutions & Services',
                'eyebrow_id' => 'Solusi & Layanan',
                'title_en' => 'Integrated ICT, Security & Industrial Engineering Solutions',
                'title_id' => 'Solusi Terpadu ICT, Keamanan & Rekayasa Industri',
                'subtitle_en' => 'End-to-end delivery from pre-sales consulting, engineering design, deployment, to 24/7 managed maintenance.',
                'subtitle_id' => 'Layanan menyeluruh mulai dari konsultasi, desain rekayasa, implementasi, hingga pemeliharaan terkelola 24/7.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'section_key' => 'projects',
                'eyebrow_en' => 'Project Reference',
                'eyebrow_id' => 'Referensi Proyek',
                'title_en' => 'Proven Execution Across Industrial & Enterprise Facilities',
                'title_id' => 'Eksekusi Terbukti di Berbagai Fasilitas Industri & Korporasi',
                'subtitle_en' => 'Selected deployments in Fiber Optic Backbone, Data Centers, Integrated Monitoring Rooms, and Industrial HVAC & MEP.',
                'subtitle_id' => 'Portofolio implementasi Fiber Optic Backbone, Data Center, Ruang Monitoring Terintegrasi, serta HVAC & MEP Industri.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'section_key' => 'legality',
                'eyebrow_en' => 'Company Legality & Governance',
                'eyebrow_id' => 'Legalitas & Tata Kelola Perusahaan',
                'title_en' => 'Certified Legal Entity Under Indonesian Law',
                'title_id' => 'Badan Hukum Resmi Sesuai Regulasi Republik Indonesia',
                'subtitle_en' => 'Registered with Ministry of Law & Human Rights (AHU), NIB, Tax Identification (NPWP), and 11 official KBLI 2020 classifications.',
                'subtitle_id' => 'Terdaftar resmi di Kemenkumham RI (AHU), NIB, NPWP Perusahaan, dan 11 klasifikasi bidang usaha KBLI 2020.',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'section_key' => 'partners',
                'eyebrow_en' => 'Partners & Customers',
                'eyebrow_id' => 'Mitra & Pelanggan',
                'title_en' => 'Creating New Value With World-Class Technology Partners',
                'title_id' => 'Menciptakan Nilai Baru Bersama Mitra Teknologi Kelas Dunia',
                'subtitle_en' => 'Committed to enhancing customer success through trusted global hardware and enterprise infrastructure principals.',
                'subtitle_id' => 'Berkomitmen meningkatkan kesuksesan pelanggan bersama principal perangkat keras dan infrastruktur kelas dunia.',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'section_key' => 'contact',
                'eyebrow_en' => 'Get In Touch',
                'eyebrow_id' => 'Hubungi Kami',
                'title_en' => 'Discuss Your Next Smart Infrastructure Project',
                'title_id' => 'Diskusikan Proyek Infrastruktur Cerdas Anda',
                'subtitle_en' => 'Connect with our engineering team at Plaza Aminta, South Jakarta for site surveys, system architecture, and project proposals.',
                'subtitle_id' => 'Hubungi tim engineering kami di Plaza Aminta, Jakarta Selatan untuk survei lokasi, arsitektur sistem, dan proposal proyek.',
                'sort_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($sections as $section) {
            SectionConfig::query()->updateOrCreate(
                ['section_key' => $section['section_key']],
                $section
            );
        }
    }
}
