<?php

namespace Database\Seeders;

use App\Features\Projects\Models\Project;
use App\Features\Solutions\Models\SolutionCategory;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::query()->truncate();

        $catIt = SolutionCategory::query()->where('slug', 'it-engineering-service')->first()?->id;
        $catMep = SolutionCategory::query()->where('slug', 'maintenance-mep-hvac')->first()?->id;
        $catSec = SolutionCategory::query()->where('slug', 'security-system')->first()?->id;

        $projects = [
            [
                'category_id' => $catIt,
                'slug' => 'enterprise-fiber-optic-backbone-deployment',
                'title_en' => 'Enterprise Fiber Optic Backbone & Underground Cabling',
                'title_id' => 'Implementasi Backbone Fiber Optik & Penggelaran Kabel Bawah Tanah',
                'client_name' => 'Industrial Plant & Campus Network',
                'location' => 'Indonesia',
                'project_year' => '2025',
                'summary_en' => 'End-to-end outdoor fiber optic trenching, fusion splicing, ODF termination, and structured distribution rack cabling connecting plant buildings.',
                'summary_id' => 'Penggelaran kabel fiber optik outdoor, penyambungan fusion splicing, terminasi ODF, dan pengkabelan rak terstruktur antar gedung pabrik.',
                'description_en' => '<p>Delivered high-capacity fiber optic backbone interconnects linking administrative offices, telecommunications rooms, and production floors with full OTDR testing and redundant core switching.</p>',
                'description_id' => '<p>Menyelesaikan jaringan tulang punggung fiber optik berkapasitas tinggi yang menghubungkan gedung perkantoran, ruang server, dan lantai produksi lengkap dengan pengujian OTDR.</p>',
                'cover_image_path' => 'assets/frontend/images/projects/fiber-optic-splicing.png',
                'gallery_images_json' => [
                    'assets/frontend/images/projects/fiber-optic-splicing.png',
                    'assets/frontend/images/projects/fiber-backbone-trenching.png',
                    'assets/frontend/images/projects/structured-rack-cabling.png',
                ],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => $catIt,
                'slug' => 'turnkey-data-center-server-room-build',
                'title_en' => 'Turnkey Data Center & Server Enclosure Construction',
                'title_id' => 'Konstruksi Turnkey Data Center & Ruang Server',
                'client_name' => 'Enterprise Manufacturing Facility',
                'location' => 'Indonesia',
                'project_year' => '2025',
                'summary_en' => 'Complete data center construction featuring raised access flooring, closed server racks, precision cooling, UPS backup, and electrical distribution.',
                'summary_id' => 'Pembangunan ruang data center lengkap dengan raised access floor, rak server tertutup, pendingin presisi, cadangan UPS, dan panel distribusi daya.',
                'description_en' => '<p>Constructed a 24/7 environmentally controlled data center room maintaining 20–23°C temperature and 40–50% humidity, backed by dual power feeds, separated data/power trays, and fire detection systems.</p>',
                'description_id' => '<p>Membangun ruang data center 24/7 dengan suhu terjaga 20–23°C dan kelembapan 40–50%, lengkap dengan jalur daya ganda, tray kabel terpisah, serta deteksi kebakaran.</p>',
                'cover_image_path' => 'assets/frontend/images/projects/data-center-server-rack.png',
                'gallery_images_json' => [
                    'assets/frontend/images/projects/data-center-server-rack.png',
                    'assets/frontend/images/projects/data-center-enclosure.png',
                    'assets/frontend/images/projects/data-center-panel.png',
                ],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => $catSec,
                'slug' => 'integrated-security-monitoring-command-room',
                'title_en' => 'Integrated Security & CCTV Monitoring Command Room',
                'title_id' => 'Ruang Komando Monitoring CCTV & Keamanan Terintegrasi',
                'client_name' => 'Industrial Complex Command Center',
                'location' => 'Indonesia',
                'project_year' => '2025',
                'summary_en' => 'Multi-screen video wall command room integrating IP CCTV surveillance, access control, fire alarms, and PA dispatch consoles.',
                'summary_id' => 'Ruang komando multi-layar video wall yang mengintegrasikan kamera IP CCTV, kontrol akses, panel fire alarm, dan konsol tata suara PA.',
                'description_en' => '<p>Designed and commissioned a centralized monitoring control room enabling security operators to monitor live facility camera walls, alarm zones, and PA announcements from unified workstations.</p>',
                'description_id' => '<p>Merancang dan mengoperasikan ruang kendali terpusat agar operator dapat memantau seluruh video wall kamera fasilitas, zona alarm, dan sistem pengumuman dari satu workstation.</p>',
                'cover_image_path' => 'assets/frontend/images/projects/monitoring-command-room-2.png',
                'gallery_images_json' => [
                    'assets/frontend/images/projects/monitoring-command-room-2.png',
                    'assets/frontend/images/projects/monitoring-command-room-1.png',
                    'assets/frontend/images/projects/monitoring-command-room-3.png',
                ],
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'category_id' => $catMep,
                'slug' => 'industrial-hvac-ducting-exhaust-installation',
                'title_en' => 'Industrial HVAC Ducting, Round Diffuser & Exhaust System',
                'title_id' => 'Instalasi Ducting HVAC Industri, Diffuser & Sistem Exhaust',
                'client_name' => 'Large-Scale Manufacturing Facility',
                'location' => 'Indonesia',
                'project_year' => '2025',
                'summary_en' => 'Custom fabrication and overhead installation of square ducts, spiral round ducts, air diffusers, and exterior wall exhaust chimneys.',
                'summary_id' => 'Fabrikasi kustom dan instalasi square duct, round duct spiral, diffuser udara, serta cerobong exhaust eksterior pabrik.',
                'description_en' => '<p>Executed precision HVAC ducting engineering across high-bay production halls to maintain optimal airflow distribution, thermal comfort, and particulate exhaust compliance.</p>',
                'description_id' => '<p>Melaksanakan rekayasa instalasi ducting HVAC di area produksi bentang lebar guna menjaga sirkulasi udara, kontrol suhu, dan pembuangan udara panas.</p>',
                'cover_image_path' => 'assets/frontend/images/projects/factory-hall-ducting.png',
                'gallery_images_json' => [
                    'assets/frontend/images/projects/factory-hall-ducting.png',
                    'assets/frontend/images/projects/round-duct-diffusers.png',
                    'assets/frontend/images/projects/exterior-exhaust-ducting.png',
                ],
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'category_id' => $catMep,
                'slug' => 'industrial-air-washer-scrubber-piping',
                'title_en' => 'Air Washer Filtration, Scrubber & Axial Exhaust Fan System',
                'title_id' => 'Sistem Filtrasi Air Washer, Scrubber & Kipas Exhaust Aksial',
                'client_name' => 'Industrial Processing Plant',
                'location' => 'Indonesia',
                'project_year' => '2025',
                'summary_en' => 'Installation of heavy-duty industrial rotary air washer drums, circulation treatment piping, and large-diameter axial exhaust blowers.',
                'summary_id' => 'Pemasangan unit drum air washer industri, pemipaan sirkulasi pengolahan air, dan blower exhaust aksial berkapasitas besar.',
                'description_en' => '<p>Engineered complete air washer filtration units with corrosion-resistant piping loops and high-CFM axial fans to capture airborne particles and regulate plant humidity.</p>',
                'description_id' => '<p>Membangun unit filtrasi air washer lengkap dengan jaringan pipa sirkulasi dan kipas aksial berdebit besar untuk penyaringan partikel serta pengendalian kelembapan pabrik.</p>',
                'cover_image_path' => 'assets/frontend/images/projects/air-washer-scrubber-piping.png',
                'gallery_images_json' => [
                    'assets/frontend/images/projects/air-washer-scrubber-piping.png',
                    'assets/frontend/images/projects/axial-industrial-exhaust-fan.png',
                    'assets/frontend/images/projects/industrial-scrubber-mesh.png',
                    'assets/frontend/images/projects/industrial-piping-treatment.png',
                ],
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'category_id' => $catMep,
                'slug' => 'factory-complex-roofing-steel-structure',
                'title_en' => 'Industrial Factory Complex Roofing & Steel Structure Works',
                'title_id' => 'Pekerjaan Atap & Struktur Baja Kompleks Pabrik Industri',
                'client_name' => 'Industrial Estate Construction',
                'location' => 'Indonesia',
                'project_year' => '2025',
                'summary_en' => 'Multi-building factory roofing installation, wide-span steel truss erection, and industrial complex site engineering.',
                'summary_id' => 'Instalasi atap multi-bangunan pabrik, pemasangan rangka struktur baja bentang lebar, dan pekerjaan konstruksi kawasan industri.',
                'description_en' => '<p>Delivered structural steel framing and insulated industrial roofing across multi-bay manufacturing blocks with strict occupational safety standards.</p>',
                'description_id' => '<p>Menyelesaikan pemasangan rangka baja dan penutup atap insulasi pada blok bangunan pabrik dengan standar keselamatan kerja industri yang ketat.</p>',
                'cover_image_path' => 'assets/frontend/images/projects/factory-complex-aerial.png',
                'gallery_images_json' => [
                    'assets/frontend/images/projects/factory-complex-aerial.png',
                    'assets/frontend/images/projects/industrial-roofing-installation.png',
                    'assets/frontend/images/projects/industrial-steel-truss.png',
                ],
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($projects as $proj) {
            Project::query()->create(array_merge(['is_active' => true], $proj));
        }
    }
}
