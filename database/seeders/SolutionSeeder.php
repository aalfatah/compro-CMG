<?php

namespace Database\Seeders;

use App\Features\Solutions\Models\Solution;
use App\Features\Solutions\Models\SolutionCategory;
use App\Features\Solutions\Models\SolutionItem;
use Illuminate\Database\Seeder;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        SolutionItem::query()->delete();
        Solution::query()->delete();
        SolutionCategory::query()->delete();

        $categories = [
            'smart-solutions' => SolutionCategory::query()->create([
                'slug' => 'smart-solutions',
                'name_en' => 'Smart Solutions',
                'name_id' => 'Solusi Cerdas',
                'short_description_en' => 'Industry 4.0 Smart Factory, Smart Building, and Smart Power monitoring solutions.',
                'short_description_id' => 'Solusi Industri 4.0 untuk Smart Factory, Smart Building, dan pemantauan Smart Power.',
                'icon_class' => 'ti-bulb',
                'cover_image_path' => 'assets/frontend/images/solutions/smart-factory-industry40.png',
                'sort_order' => 1,
                'is_active' => true,
            ]),
            'smart-system' => SolutionCategory::query()->create([
                'slug' => 'smart-system',
                'name_en' => 'Smart System',
                'name_id' => 'Sistem Cerdas',
                'short_description_en' => 'Unified IP Telephony, enterprise VoIP Video Conference, and high-availability LAN/WLAN systems.',
                'short_description_id' => 'Sistem komunikasi terpadu IP Telephony, Konferensi Video VoIP, dan jaringan LAN/WLAN.',
                'icon_class' => 'ti-server-2',
                'cover_image_path' => 'assets/frontend/images/solutions/ip-telephony-diagram.png',
                'sort_order' => 2,
                'is_active' => true,
            ]),
            'it-engineering' => SolutionCategory::query()->create([
                'slug' => 'it-engineering-service',
                'name_en' => 'IT Engineering Service',
                'name_id' => 'Layanan Teknik IT',
                'short_description_en' => 'Fiber optic network backbone, Data Center construction, Integrated Monitoring Center, and IT managed services.',
                'short_description_id' => 'Infrastruktur Network Backbone fiber optik, Konstruksi Data Center, Monitoring Center, dan Managed Services IT.',
                'icon_class' => 'ti-topology-star-3',
                'cover_image_path' => 'assets/frontend/images/solutions/network-backbone-diagram.png',
                'sort_order' => 3,
                'is_active' => true,
            ]),
            'security-system' => SolutionCategory::query()->create([
                'slug' => 'security-system',
                'name_en' => 'Security System',
                'name_id' => 'Sistem Keamanan',
                'short_description_en' => 'IP Fire Alarm, IP Paging & Evacuation, IP CCTV Surveillance, and Access Control.',
                'short_description_id' => 'Sistem IP Fire Alarm, IP Paging & Evakuasi, Pengawasan IP CCTV, serta Kontrol Akses.',
                'icon_class' => 'ti-shield-check',
                'cover_image_path' => 'assets/frontend/images/solutions/ip-fire-alarm-diagram.png',
                'sort_order' => 4,
                'is_active' => true,
            ]),
            'maintenance-mep' => SolutionCategory::query()->create([
                'slug' => 'maintenance-mep-hvac',
                'name_en' => 'Maintenance & Industrial MEP',
                'name_id' => 'Pemeliharaan & MEP Industri',
                'short_description_en' => 'IT maintenance, HVAC ducting fabrication, air washer, fire extinguishing, jacketing insulation, and roof fans.',
                'short_description_id' => 'Pemeliharaan IT, fabrikasi ducting HVAC, air washer, sistem pemadam kebakaran, insulasi pipa, dan roof fan.',
                'icon_class' => 'ti-settings-cog',
                'cover_image_path' => 'assets/frontend/images/solutions/mep-ducting.png',
                'sort_order' => 5,
                'is_active' => true,
            ]),
        ];

        // 1. Smart Factory Solution
        $smartFactory = Solution::query()->create([
            'category_id' => $categories['smart-solutions']->id,
            'slug' => 'smart-factory-solution',
            'title_en' => 'Smart Factory Solution',
            'title_id' => 'Solusi Smart Factory',
            'subtitle_en' => 'Bringing Industry 4.0 Technology to Your Factory',
            'subtitle_id' => 'Menghadirkan Teknologi Industri 4.0 ke Pabrik Anda',
            'summary_en' => 'Real-time IoT data gathering, OEE dashboards, MES/ERP integration, Inventory Management, Metal Detector quality telemetry, and Power Monitoring.',
            'summary_id' => 'Pengumpulan data IoT real-time, dashboard OEE, integrasi MES/ERP, Manajemen Inventori, telemetri Metal Detector, dan Pemantauan Daya.',
            'content_en' => '<p>We provide data gathering and visualization solutions to manufacturing companies. We help organizations move away from paper and spreadsheets and guide them digitally through streamlined production workflows using wireless sensors and cutting-edge IoT technology to capture, analyze, and visualize KPIs in real time.</p><p>Our lifecycle implementation spans pre-sales consulting, on-site gap analysis, system design, MES/ERP integration, validation, UAT, and ongoing support.</p>',
            'content_id' => '<p>Kami menghadirkan solusi akuisisi dan visualisasi data bagi perusahaan manufaktur untuk bertransformasi dari pencatatan manual menuju proses kerja digital berbasis sensor nirkabel dan IoT guna memantau KPI produksi secara real-time.</p><p>Implementasi kami mencakup konsultasi pra-penjualan, survei gap lapangan, desain sistem, integrasi MES/ERP, validasi, UAT, hingga dukungan operasional berkelanjutan.</p>',
            'thumbnail_path' => 'assets/frontend/images/solutions/smart-factory-industry40.png',
            'banner_path' => 'assets/frontend/images/solutions/smart-factory-industry40.png',
            'is_featured' => true,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $sfItems = [
            [
                'group_label_en' => 'Key Feature',
                'group_label_id' => 'Fitur Utama',
                'title_en' => 'Sensor Deployment',
                'title_id' => 'Implementasi Sensor',
                'description_en' => 'Evaluation and deployment of physical hardware and software solutions to capture key data elements across the manufacturing environment.',
                'description_id' => 'Evaluasi serta pemasangan perangkat keras dan lunak untuk menangkap data penting dari mesin produksi.',
                'bullets_en_json' => ['Installing sensors on key machine components for predictive analytics', 'Real-time machine state telemetry'],
                'bullets_id_json' => ['Pemasangan sensor pada komponen mesin vital untuk analitik prediktif', 'Telemetri status mesin secara real-time'],
                'icon_class' => 'ti-access-point',
                'sort_order' => 1,
            ],
            [
                'group_label_en' => 'Key Feature',
                'group_label_id' => 'Fitur Utama',
                'title_en' => 'Factory Operations (OEE)',
                'title_id' => 'Operasional Pabrik (OEE)',
                'description_en' => 'Empowering operators, supervisors, and plant managers to proactively manage manufacturing processes through streamlined transactions and KPI enablement.',
                'description_id' => 'Memberdayakan operator, supervisor, dan manajer pabrik mengelola proses produksi secara proaktif melalui KPI OEE.',
                'bullets_en_json' => ['Real-time OEE & downtime visualization dashboards', 'Automated production transaction logging'],
                'bullets_id_json' => ['Dashboard visualisasi OEE & downtime secara real-time', 'Pencatatan transaksi produksi otomatis'],
                'icon_class' => 'ti-gauge',
                'sort_order' => 2,
            ],
            [
                'group_label_en' => 'Key Feature',
                'group_label_id' => 'Fitur Utama',
                'title_en' => 'Supply Chain & Product Lifecycle Management',
                'title_id' => 'Rantai Pasok & Manajemen Siklus Produk',
                'description_en' => 'Integrating inventory, sourcing, production planning, distribution, and engineering lifecycle into one cohesive workflow.',
                'description_id' => 'Mengintegrasikan inventori, pengadaan, perencanaan produksi, distribusi, dan siklus produk dalam satu alur terpadu.',
                'bullets_en_json' => ['End-to-end inventory & shipping traceability', 'MES & ERP platform synchronization'],
                'bullets_id_json' => ['Pelacakan inventori dan pengiriman menyeluruh', 'Sinkronisasi langsung dengan platform MES & ERP'],
                'icon_class' => 'ti-route',
                'sort_order' => 3,
            ],
            [
                'group_label_en' => 'Core System',
                'group_label_id' => 'Sistem Inti',
                'title_en' => 'Inventory Management System',
                'title_id' => 'Sistem Manajemen Inventori',
                'description_en' => 'Automated warehouse receiving/shipping tracking and real-time stock control.',
                'description_id' => 'Pelacakan penerimaan/pengiriman gudang otomatis dan kontrol stok real-time.',
                'bullets_en_json' => ['Automatic count Receiving and Shipping', 'Automatic scanning product code and data', 'Real-time stock status & shipping tracking', 'Daily/Weekly/Monthly report generation'],
                'bullets_id_json' => ['Penghitungan otomatis barang masuk & keluar', 'Pemindaian kode produk dan data otomatis', 'Laporan status stok & pelacakan pengiriman real-time', 'Pembuatan laporan harian, mingguan, dan bulanan'],
                'image_path' => 'assets/frontend/images/solutions/smart-factory-inventory.png',
                'icon_class' => 'ti-packages',
                'sort_order' => 4,
            ],
            [
                'group_label_en' => 'Core System',
                'group_label_id' => 'Sistem Inti',
                'title_en' => 'Metal Detector System',
                'title_id' => 'Sistem Metal Detector',
                'description_en' => 'Automated inline quality inspection monitoring and calibration compliance alerts.',
                'description_id' => 'Pemantauan inspeksi kualitas lini produksi otomatis dan pengingat kalibrasi.',
                'bullets_en_json' => ['Alarm for calibration time & machine error detection', 'Real-time metal detection and quality pass report', 'Per-machine quality results & scheduled reporting'],
                'bullets_id_json' => ['Alarm jadwal kalibrasi & deteksi error mesin', 'Laporan deteksi logam & kelolosan kualitas real-time', 'Laporan hasil kualitas per mesin secara berkala'],
                'image_path' => 'assets/frontend/images/solutions/smart-factory-metal-detector.png',
                'icon_class' => 'ti-scan',
                'sort_order' => 5,
            ],
            [
                'group_label_en' => 'Core System',
                'group_label_id' => 'Sistem Inti',
                'title_en' => 'Power Monitoring System',
                'title_id' => 'Sistem Pemantauan Daya Listrik',
                'description_en' => 'Real-time electrical panel monitoring to prevent blackouts, overcurrent, and energy waste.',
                'description_id' => 'Pemantauan panel listrik real-time untuk mencegah gangguan daya, arus berlebih, dan pemborosan energi.',
                'bullets_en_json' => ['Alarm for black-out and overcurrent conditions', 'Real-time power flow & electric consumption tracking', 'Power quality reporting from each electric panel'],
                'bullets_id_json' => ['Alarm kondisi black-out dan overcurrent', 'Pemantauan aliran daya & konsumsi listrik real-time', 'Laporan kualitas daya dari tiap panel listrik'],
                'image_path' => 'assets/frontend/images/solutions/smart-factory-power-monitoring.png',
                'icon_class' => 'ti-bolt',
                'sort_order' => 6,
            ],
        ];
        foreach ($sfItems as $item) {
            SolutionItem::query()->create(array_merge(['solution_id' => $smartFactory->id, 'is_active' => true], $item));
        }

        // 2. Smart Building Solution
        $smartBuilding = Solution::query()->create([
            'category_id' => $categories['smart-solutions']->id,
            'slug' => 'smart-building-solution',
            'title_en' => 'Smart Building Solution',
            'title_id' => 'Solusi Smart Building',
            'subtitle_en' => 'Integrating Intelligence, Enterprise, Control & Energy Efficiency',
            'subtitle_id' => 'Mengintegrasikan Kecerdasan, Kontrol Gedung & Efisiensi Energi',
            'summary_en' => 'Web-based Building Management System (BMS), In-Building Fiber Optic Backbone, Enterprise Wi-Fi, 3D GUI Smart CCTV, Lighting & HVAC control.',
            'summary_id' => 'Building Management System (BMS) berbasis web, Fiber Optik Gedung, Wi-Fi Enterprise, Smart CCTV 3D GUI, kontrol pencahayaan & HVAC.',
            'content_en' => '<p>Our Smart Building Solution is an intelligent automated system designed for commercial buildings, factories, and apartments to create a comfortable, energy-efficient environment utilizing integrated facility control.</p><p>We combine modern IT infrastructure with construction engineering — from In-Building Fiber Optic Backbone and Enterprise Wi-Fi to 3D GUI Smart CCTV and IP Telephony.</p>',
            'content_id' => '<p>Solusi Smart Building kami merupakan sistem otomasi cerdas untuk gedung komersial, pabrik, dan apartemen guna menciptakan kenyamanan, efisiensi energi, dan pengelolaan fasilitas yang terintegrasi.</p><p>Kami menggabungkan teknologi IT mutakhir dengan konstruksi bangunan — mulai dari Fiber Optik Gedung dan Wi-Fi Enterprise hingga Smart CCTV berbasis 3D GUI dan IP Telephony.</p>',
            'thumbnail_path' => 'assets/frontend/images/solutions/smart-building-ui.png',
            'banner_path' => 'assets/frontend/images/solutions/smart-building-architecture.png',
            'is_featured' => true,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $sbItems = [
            [
                'group_label_en' => 'Building Infrastructure',
                'group_label_id' => 'Infrastruktur Gedung',
                'title_en' => 'In-Building Fiber Optic Backbone',
                'title_id' => 'Backbone Fiber Optik Dalam Gedung',
                'description_en' => 'High-bandwidth fiber optic risers connecting enterprise communications, BMS, and electrical coordination.',
                'description_id' => 'Kabel backbone fiber optik berkapasitas tinggi untuk komunikasi enterprise, BMS, dan koordinasi daya.',
                'bullets_en_json' => ['Integral vertical & horizontal building communication backbone', 'Seamless BMS and electrical-power coordination'],
                'bullets_id_json' => ['Tulang punggung komunikasi vertikal & horizontal gedung', 'Terintegrasi dengan BMS dan koordinasi kelistrikan'],
                'image_path' => 'assets/frontend/images/solutions/smart-building-fiber.png',
                'icon_class' => 'ti-topology-ring-3',
                'sort_order' => 1,
            ],
            [
                'group_label_en' => 'Building Infrastructure',
                'group_label_id' => 'Infrastruktur Gedung',
                'title_en' => 'In-Building Wi-Fi Service',
                'title_id' => 'Layanan Wi-Fi Gedung Terkelola',
                'description_en' => 'Dual private corporate and segmented public guest Wi-Fi on business-grade access points.',
                'description_id' => 'Jaringan Wi-Fi privat perusahaan dan jaringan publik terpisah berbasis perangkat kelas enterprise.',
                'bullets_en_json' => ['Fast, secure private corporate VLAN', 'Separate public Wi-Fi portal for visitors & tenants'],
                'bullets_id_json' => ['Jaringan privat yang cepat dan aman untuk operasional', 'Jaringan tamu terpisah dengan koneksi ISP yang andal'],
                'image_path' => 'assets/frontend/images/solutions/smart-building-wifi.png',
                'icon_class' => 'ti-wifi',
                'sort_order' => 2,
            ],
            [
                'group_label_en' => 'Building Automation',
                'group_label_id' => 'Otomasi Gedung',
                'title_en' => 'Web-Based BMS & 3D GUI Smart CCTV',
                'title_id' => 'BMS Berbasis Web & Smart CCTV 3D GUI',
                'description_en' => 'Unified control for lighting, HVAC, energy management, and vivid 3D CCTV surveillance with rapid remote event response.',
                'description_id' => 'Kendali terpadu pencahayaan, HVAC, manajemen energi, dan pengawasan CCTV 3D GUI dengan respons cepat.',
                'bullets_en_json' => ['User-friendly 3D GUI and dynamic Windows GUI management', 'Energy, HVAC, lighting & roll-screen automation'],
                'bullets_id_json' => ['Antarmuka 3D GUI yang intuitif dan respons kendali jarak jauh cepat', 'Otomasi energi, HVAC, pencahayaan & pengawasan video live'],
                'image_path' => 'assets/frontend/images/solutions/smart-building-architecture.png',
                'icon_class' => 'ti-device-analytics',
                'sort_order' => 3,
            ],
        ];
        foreach ($sbItems as $item) {
            SolutionItem::query()->create(array_merge(['solution_id' => $smartBuilding->id, 'is_active' => true], $item));
        }

        // 3. IP Telephony & VoIP Conference
        $ipTelephony = Solution::query()->create([
            'category_id' => $categories['smart-system']->id,
            'slug' => 'ip-telephony-voip',
            'title_en' => 'IP Telephony & VoIP Conference',
            'title_id' => 'IP Telephony & Konferensi VoIP',
            'subtitle_en' => 'Secure Converged Enterprise Voice & Video Collaboration',
            'subtitle_id' => 'Komunikasi Suara & Kolaborasi Video Enterprise Terkonvergensi',
            'summary_en' => 'Cost-effective IP PBX/PSTN communications (Cisco, Fanvil) and HD room video conferencing systems (Polycom Group Series, Logitech Group).',
            'summary_id' => 'Komunikasi IP PBX/PSTN hemat biaya (Cisco, Fanvil) dan sistem konferensi video HD ruang rapat (Polycom Group Series, Logitech Group).',
            'content_en' => '<p>IP telephony extends secure, reliable, and consistent communications across campus headquarters, branch offices, and remote employees over open-standards Internet Protocol. Combined with Polycom® RealPresence® Group Series and Logitech GROUP video conferencing, teams collaborate effortlessly across locations.</p>',
            'content_id' => '<p>IP Telephony memperluas layanan komunikasi yang aman dan konsisten ke kantor pusat, kantor cabang, hingga tim lapangan melalui jaringan IP. Dipadukan dengan sistem konferensi video Polycom® RealPresence® Group Series dan Logitech GROUP, kolaborasi lintas lokasi berlangsung real-time dan efisien.</p>',
            'thumbnail_path' => 'assets/frontend/images/solutions/ip-telephony-diagram.png',
            'banner_path' => 'assets/frontend/images/solutions/ip-telephony-overview.png',
            'is_featured' => true,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        SolutionItem::query()->create([
            'solution_id' => $ipTelephony->id,
            'group_label_en' => 'Voice System',
            'group_label_id' => 'Sistem Suara',
            'title_en' => 'Enterprise VoIP & IP PBX Benefits',
            'title_id' => 'Keunggulan Sistem VoIP & IP PBX',
            'description_en' => 'Converged packet-switched voice communication reducing call costs and boosting team mobility.',
            'description_id' => 'Komunikasi suara berbasis paket IP yang menurunkan biaya panggilan dan meningkatkan mobilitas.',
            'bullets_en_json' => ['Low Cost-Per-Call over converged IP network', 'Service Mobility across branches & remote staff', 'Simple multi-party conference calls & efficient client interaction'],
            'bullets_id_json' => ['Biaya panggilan rendah melalui jaringan data IP', 'Mobilitas layanan lintas cabang dan kerja jarak jauh', 'Panggilan konferensi mudah & interaksi klien efisien'],
            'image_path' => 'assets/frontend/images/solutions/ip-telephony-diagram.png',
            'icon_class' => 'ti-phone-call',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        SolutionItem::query()->create([
            'solution_id' => $ipTelephony->id,
            'group_label_en' => 'Video Collaboration',
            'group_label_id' => 'Kolaborasi Video',
            'title_en' => 'Polycom & Logitech Room Video Conferencing',
            'title_id' => 'Konferensi Video Polycom & Logitech',
            'description_en' => 'Real-time voice, HD video, and document collaboration for mid-to-large conference rooms and remote field management.',
            'description_id' => 'Kolaborasi suara, video HD, dan dokumen real-time untuk ruang rapat menengah hingga besar.',
            'bullets_en_json' => ['Polycom® RealPresence® Group 500 & 300 Series', 'Logitech GROUP for mid-to-large meeting spaces'],
            'bullets_id_json' => ['Polycom® RealPresence® Group 500 & 300 Series', 'Logitech GROUP untuk ruang konferensi menengah hingga besar'],
            'image_path' => 'assets/frontend/images/solutions/voip-polycom.png',
            'icon_class' => 'ti-video',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // 4. Network Backbone & IT Infrastructure
        $networkBackbone = Solution::query()->create([
            'category_id' => $categories['it-engineering']->id,
            'slug' => 'network-backbone-infrastructure',
            'title_en' => 'Network Backbone & IT Infrastructure',
            'title_id' => 'Backbone Jaringan & Infrastruktur IT',
            'subtitle_en' => 'Resilient Fiber Optic Cabling, Switching & 24/7 Managed Services',
            'subtitle_id' => 'Kabel Fiber Optik Tangguh, Switching & Layanan Terkelola 24/7',
            'summary_en' => 'End-to-end fiber optic backbone cabling, LAN/WAN/WLAN design, router turn-up, IT outsourcing (ERP/MES/CRM/WMS), and proactive managed services.',
            'summary_id' => 'Pemasangan backbone fiber optik menyeluruh, desain LAN/WAN/WLAN, konfigurasi router, outsourcing aplikasi (ERP/MES/CRM/WMS), dan managed services.',
            'content_en' => '<p>Fiber optic backbone cabling provides the vital telecommunications foundation connecting front offices, telecommunications rooms, equipment rooms, and manufacturing floors.</p><p>Supported by our Managed Services team, we deliver hybrid cloud/on-premise optimization, 24/7 proactive network monitoring, scheduled maintenance, and dedicated technical account management.</p>',
            'content_id' => '<p>Kabel backbone fiber optik menjadi fondasi vital yang menghubungkan area perkantoran, ruang telekomunikasi, ruang perangkat, hingga lantai pabrik secara cepat dan andal.</p><p>Didukung tim Managed Services kami, kami menyediakan optimasi hybrid cloud/lokal, monitoring jaringan proaktif 24/7, pemeliharaan terjadwal, serta pendampingan teknis khusus.</p>',
            'thumbnail_path' => 'assets/frontend/images/solutions/network-backbone-diagram.png',
            'banner_path' => 'assets/frontend/images/solutions/network-backbone-diagram.png',
            'is_featured' => true,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        SolutionItem::query()->create([
            'solution_id' => $networkBackbone->id,
            'group_label_en' => 'Network Lifecycle',
            'group_label_id' => 'Siklus Jaringan',
            'title_en' => 'Design, Implementation & Network Optimization',
            'title_id' => 'Desain, Implementasi & Optimasi Jaringan',
            'description_en' => 'Structured methodology from architecture planning to continuous WAN/LAN optimization.',
            'description_id' => 'Metodologi terstruktur mulai dari perencanaan arsitektur hingga optimasi WAN/LAN berkelanjutan.',
            'bullets_en_json' => ['Network Architecture, Detailed Design & Integration Planning', 'Fiber Optic Backbone / LAN Cabling & Router Configuration', 'Operations Support, Trouble Ticket & RMA Management', 'Network Health Check & WAN Optimization'],
            'bullets_id_json' => ['Arsitektur Jaringan, Desain Detail & Rencana Integrasi', 'Instalasi Kabel Fiber Optik / LAN & Konfigurasi Router', 'Dukungan Operasional, Penanganan Gangguan & RMA', 'Audit Kesehatan Jaringan & Optimasi WAN'],
            'image_path' => 'assets/frontend/images/solutions/network-backbone-diagram.png',
            'icon_class' => 'ti-network',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        SolutionItem::query()->create([
            'solution_id' => $networkBackbone->id,
            'group_label_en' => 'Managed Services',
            'group_label_id' => 'Layanan Terkelola',
            'title_en' => 'IT Engineering, Outsourcing & 24/7 Managed Services',
            'title_id' => 'Teknik IT, Outsourcing & Managed Services 24/7',
            'description_en' => 'Comprehensive operational support for enterprise networks, hardware, and business applications.',
            'description_id' => 'Dukungan operasional menyeluruh bagi jaringan, perangkat keras, dan aplikasi bisnis perusahaan.',
            'bullets_en_json' => ['Free IT Network Infrastructure Audit', '24/7 Proactive Network Monitoring & Scheduled Maintenance', 'Reactive & Scheduled Onsite Support + Unlimited Remote Support', 'ERP / PMS / MES / CRM / SCM / WMS Development & Maintenance', 'Dedicated Technical Account Manager'],
            'bullets_id_json' => ['Gratis Audit Infrastruktur Jaringan IT', 'Monitoring Jaringan Proaktif 24/7 & Pemeliharaan Terjadwal', 'Dukungan Onsite Terjadwal/Reaktif & Remote Support Tanpa Batas', 'Pengembangan & Pemeliharaan Aplikasi ERP / PMS / MES / CRM / SCM / WMS', 'Technical Account Manager Khusus'],
            'image_path' => 'assets/frontend/images/solutions/managed-services-icons-1.png',
            'icon_class' => 'ti-headset',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // 5. Data Center Construction
        $dataCenter = Solution::query()->create([
            'category_id' => $categories['it-engineering']->id,
            'slug' => 'data-center-construction',
            'title_en' => 'Data Center Construction',
            'title_id' => 'Konstruksi Data Center',
            'subtitle_en' => '24/7 Power-Protected, Environmentally Controlled Server Facilities',
            'subtitle_id' => 'Fasilitas Server Terkendali Lingkungan & Daya Terproteksi 24/7',
            'summary_en' => 'Turnkey server room & data center build: precision HVAC (20–23°C, 40–50% RH), UPS (>1h + 10–15s auto generator), dual power, raised access floor, and fire suppression.',
            'summary_id' => 'Pembangunan ruang server & data center turnkey: HVAC presisi (20–23°C, RH 40–50%), UPS (>1 jam + genset otomatis 10–15 dtk), lantai akses, dan pemadam api.',
            'content_en' => '<p>Our Data Center Construction delivers secure, power-protected, environmentally controlled facilities designed for cost-effective and highly stable mission-critical IT operations 24 hours a day.</p>',
            'content_id' => '<p>Konstruksi Data Center kami menghadirkan ruang server yang aman, terproteksi daya ganda, dan terkendali suhu serta kelembapannya untuk menjamin stabilitas layanan IT 24 jam penuh.</p>',
            'thumbnail_path' => 'assets/frontend/images/solutions/data-center-main.png',
            'banner_path' => 'assets/frontend/images/solutions/data-center-main.png',
            'is_featured' => true,
            'sort_order' => 5,
            'is_active' => true,
        ]);

        SolutionItem::query()->create([
            'solution_id' => $dataCenter->id,
            'group_label_en' => 'Data Center Facilities',
            'group_label_id' => 'Fasilitas Data Center',
            'title_en' => 'HVAC, UPS, Dual Power & Physical Protection',
            'title_id' => 'HVAC, UPS, Daya Ganda & Proteksi Fisik',
            'description_en' => 'Six critical engineering standards built into every server facility.',
            'description_id' => 'Enam standar rekayasa penting pada setiap fasilitas ruang server dan data center.',
            'bullets_en_json' => ['Precision HVAC: 20–23°C & 40–50% humidity 24/7', 'UPS (>1 hr battery backup) + Auto Generator transfer in 10–15s', 'Dual Power Feeds, 3-step supply & dedicated grounding trays', 'Raised Access Floor, separate power/comm trays & secure server racks', 'Ceiling & under-floor fire detectors, fireproof walls & suppression'],
            'bullets_id_json' => ['HVAC Presisi: menjaga suhu 20–23°C & kelembapan 40–50% 24/7', 'UPS cadangan >1 jam + genset otomatis aktif dalam 10–15 detik', 'Dual Power Feed, sistem 3-tahap & grounding terpisah', 'Raised Access Floor, jalur kabel data/daya terpisah & rak server aman', 'Detektor api plafon & bawah lantai, dinding tahan api & sistem pemadam'],
            'image_path' => 'assets/frontend/images/solutions/data-center-main.png',
            'icon_class' => 'ti-server',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // 6. Integrated Monitoring Center
        $monitoringCenter = Solution::query()->create([
            'category_id' => $categories['it-engineering']->id,
            'slug' => 'integrated-monitoring-center',
            'title_en' => 'Integrated Monitoring Center',
            'title_id' => 'Pusat Monitoring Terintegrasi',
            'subtitle_en' => 'Unified Command Workstation for Video, Access, Intrusion & Fire Alarm',
            'subtitle_id' => 'Pusat Komando Terpadu untuk CCTV, Kontrol Akses, Intrusi & Fire Alarm',
            'summary_en' => 'Centralized operator workstations consolidating video walls, graphical floor plans, alarm actuators, and rapid threat response.',
            'summary_id' => 'Workstation operator terpusat yang menyatukan video wall, denah grafis fasilitas, aktuator alarm, dan respons ancaman real-time.',
            'content_en' => '<p>All telemetry from video surveillance, access control, intrusion detection, and fire alarm systems is consolidated into a single monitoring center and displayed on operator workstations for situational awareness and immediate response.</p>',
            'content_id' => '<p>Seluruh informasi dari kamera pengawas, kontrol akses, deteksi intrusi, dan sistem fire alarm dihimpun ke satu pusat monitoring untuk pengawasan situasional dan penanganan ancaman secara seketika.</p>',
            'thumbnail_path' => 'assets/frontend/images/solutions/monitoring-center-illustration.png',
            'banner_path' => 'assets/frontend/images/solutions/monitoring-center-illustration.png',
            'is_featured' => false,
            'sort_order' => 6,
            'is_active' => true,
        ]);

        SolutionItem::query()->create([
            'solution_id' => $monitoringCenter->id,
            'group_label_en' => 'Command Center Workflow',
            'group_label_id' => 'Alur Kerja Pusat Komando',
            'title_en' => '4-Stage Centralized Situational Monitoring',
            'title_id' => '4 Tahap Pemantauan Situasional Terpusat',
            'description_en' => 'Single-pane operational visibility across multi-vendor security and building subsystems.',
            'description_id' => 'Visibilitas operasional terpusat di atas berbagai subsistem keamanan dan gedung.',
            'bullets_en_json' => ['Comprehensive facility monitoring via a single interface', 'Current events shown on video displays & graphical plans', 'Management of actuating devices connected to alarm systems', 'Automatic detection of potential security threats & rapid response'],
            'bullets_id_json' => ['Pemantauan fasilitas menyeluruh melalui satu antarmuka', 'Kejadian aktif tampil di layar video wall & denah grafis', 'Kendali perangkat aktuator yang terhubung ke sistem alarm', 'Deteksi otomatis ancaman keamanan dan respons cepat'],
            'image_path' => 'assets/frontend/images/solutions/monitoring-center-illustration.png',
            'icon_class' => 'ti-device-desktop-analytics',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // 7. Security System (IP Fire Alarm, IP Paging, IP CCTV, Access Control)
        $securitySystem = Solution::query()->create([
            'category_id' => $categories['security-system']->id,
            'slug' => 'security-cctv-fire-alarm',
            'title_en' => 'Security, IP CCTV, Fire Alarm & IP Paging',
            'title_id' => 'Keamanan, IP CCTV, Fire Alarm & IP Paging',
            'subtitle_en' => 'Networked Enterprise Protection, Mass Notification & Life Safety',
            'subtitle_id' => 'Proteksi Perusahaan Berbasis IP, Siaran Evakuasi & Keselamatan Gedung',
            'summary_en' => 'IP Fire Alarm with CMS graphic monitoring (Honeywell, Bosch, Hong Chang), SIP/Multicast IP Paging (TOA, Bose), HD/PTZ IP CCTV (Hikvision, Panasonic, AVTECH), and Access Control.',
            'summary_id' => 'IP Fire Alarm dengan grafis CMS (Honeywell, Bosch, Hong Chang), IP Paging SIP/Multicast (TOA, Bose), IP CCTV HD/PTZ (Hikvision, Panasonic, AVTECH), dan Kontrol Akses.',
            'content_en' => '<p>Our IP-based Security Systems connect Fire Alarm Control Panels, PA/SIP Paging amplifiers, HD/PTZ IP CCTV cameras with AI analytics, and electronic door access control over unified enterprise LAN/fiber networks.</p>',
            'content_id' => '<p>Sistem Keamanan berbasis IP kami menghubungkan panel Fire Alarm, sistem audio IP Paging/evakuasi, kamera IP CCTV dengan analitik cerdas, serta kontrol akses pintu dalam satu infrastruktur jaringan terpadu.</p>',
            'thumbnail_path' => 'assets/frontend/images/solutions/ip-fire-alarm-diagram.png',
            'banner_path' => 'assets/frontend/images/solutions/ip-cctv-monitoring.png',
            'is_featured' => true,
            'sort_order' => 7,
            'is_active' => true,
        ]);

        $secItems = [
            [
                'group_label_en' => 'Life Safety',
                'group_label_id' => 'Keselamatan Kebakaran',
                'title_en' => 'IP Fire Alarm System',
                'title_id' => 'Sistem IP Fire Alarm',
                'description_en' => 'Remote monitoring connecting FACP, repeater panels, IP sounder beacons, multi-sensors, and fire suppression panels via LAN/OFC to Central Monitoring System.',
                'description_id' => 'Pemantauan jarak jauh panel kontrol fire alarm, repeater, sirine IP, multi-sensor, dan panel supresi menuju Central Monitoring System.',
                'bullets_en_json' => ['LAN/OFC networked Fire Alarm & Suppression Control Panels', 'CMS graphic monitoring software for instant zone location', 'Compatible with Honeywell, Bosch & Hong Chang systems'],
                'bullets_id_json' => ['Panel kontrol Fire Alarm & Supresi terhubung via LAN/Fiber Optik', 'Perangkat lunak grafis CMS untuk pelacakan zona seketika', 'Mendukung perangkat Honeywell, Bosch & Hong Chang'],
                'image_path' => 'assets/frontend/images/solutions/ip-fire-alarm-diagram.png',
                'icon_class' => 'ti-flame',
                'sort_order' => 1,
            ],
            [
                'group_label_en' => 'Mass Notification',
                'group_label_id' => 'Sistem Siaran & Evakuasi',
                'title_en' => 'IP Paging & Emergency Evacuation System',
                'title_id' => 'Sistem IP Paging & Evakuasi Darurat',
                'description_en' => 'PA/IP and SIP-enabled VoIP paging over existing Ethernet networks with flexible zone template mapping.',
                'description_id' => 'Sistem tata suara PA/IP dan VoIP berbasis SIP melalui jaringan Ethernet dengan pemetaan zona fleksibel.',
                'bullets_en_json' => ['Multicast low-bandwidth digital audio across indoor/outdoor campus', 'Automated if-then emergency evacuation triggers', 'IP Power Amplifier, Network Audio Adaptor & Intercom Master Station'],
                'bullets_id_json' => ['Distribusi audio digital multicast hemat bandwidth untuk indoor/outdoor', 'Otomasi pemicu siaran evakuasi darurat (if-then triggers)', 'IP Power Amplifier, Network Audio Adaptor & Intercom Master Station'],
                'image_path' => 'assets/frontend/images/solutions/ip-paging-diagram.png',
                'icon_class' => 'ti-speakerphone',
                'sort_order' => 2,
            ],
            [
                'group_label_en' => 'Video & Access',
                'group_label_id' => 'Video & Kontrol Akses',
                'title_en' => 'IP CCTV & Access Control System',
                'title_id' => 'Sistem IP CCTV & Kontrol Akses',
                'description_en' => 'HD/FHD Fixed & PTZ IP cameras with motion, facial, and license-plate analytics integrated with NVR, VMS display walls, and biometric/RFID door access.',
                'description_id' => 'Kamera IP Fixed/PTZ HD/FHD dengan analitik gerak, wajah, dan pelat nomor terintegrasi NVR, display wall VMS, dan akses pintu biometrik/RFID.',
                'bullets_en_json' => ['Fixed & PTZ IP Cameras + NVR/DVR recording redundancy', 'Motion, facial recognition & LPR intelligent analytics', 'Integrated door access control & emergency alarm triggers'],
                'bullets_id_json' => ['Kamera IP Fixed & PTZ + redundansi perekaman NVR/DVR', 'Analitik cerdas deteksi gerak, pengenalan wajah & pelat nomor', 'Terintegrasi dengan kontrol akses pintu dan alarm darurat'],
                'image_path' => 'assets/frontend/images/solutions/ip-cctv-monitoring.png',
                'icon_class' => 'ti-cctv',
                'sort_order' => 3,
            ],
        ];
        foreach ($secItems as $item) {
            SolutionItem::query()->create(array_merge(['solution_id' => $securitySystem->id, 'is_active' => true], $item));
        }

        // 8. Industrial MEP, HVAC & Maintenance
        $mepHvac = Solution::query()->create([
            'category_id' => $categories['maintenance-mep']->id,
            'slug' => 'industrial-mep-hvac-solutions',
            'title_en' => 'Industrial MEP, HVAC & Ducting Engineering',
            'title_id' => 'Rekayasa MEP Industri, HVAC & Ducting',
            'subtitle_en' => 'Fabrication, Air Quality, Fire Suppression & Thermal Control',
            'subtitle_id' => 'Fabrikasi, Tata Udara, Pemadam Kebakaran & Kontrol Termal',
            'summary_en' => 'Customized Square/Round/Exhaust Ducting fabrication, Ventilation & AC chillers, Air Washer filtration, Sprinkler/Hydrant fire extinguishing, Pipe Jacketing insulation, and Roof Fans.',
            'summary_id' => 'Fabrikasi & instalasi Square/Round/Exhaust Ducting, Ventilasi & AC Chiller, sistem Air Washer, Sprinkler/Hydrant, Insulasi Jacketing pipa, dan Roof Fan.',
            'content_en' => '<p>Extending our industrial engineering capabilities under KBLI mechanical & electronic installation standards, PT Citra Media Group delivers end-to-end MEP and HVAC engineering for factories, warehouses, and commercial buildings.</p>',
            'content_id' => '<p>Melengkapi kapabilitas rekayasa industri di bawah standar KBLI instalasi mekanikal dan elektronika, PT Citra Media Group menyediakan layanan rekayasa MEP dan HVAC menyeluruh untuk pabrik, gudang, dan gedung komersial.</p>',
            'thumbnail_path' => 'assets/frontend/images/solutions/mep-ducting.png',
            'banner_path' => 'assets/frontend/images/solutions/mep-ventilation-ac.png',
            'is_featured' => true,
            'sort_order' => 8,
            'is_active' => true,
        ]);

        $mepItems = [
            [
                'group_label_en' => 'HVAC & Airflow',
                'group_label_id' => 'HVAC & Sirkulasi Udara',
                'title_en' => 'Ducting System Fabrication & Installation',
                'title_id' => 'Fabrikasi & Instalasi Sistem Ducting',
                'description_en' => 'Custom ducting fabrication and installation ensuring optimal indoor air quality and maximum HVAC efficiency.',
                'description_id' => 'Layanan fabrikasi dan instalasi ducting kustom untuk menjaga kualitas udara optimal dan performa sistem HVAC.',
                'bullets_en_json' => ['Square Duct Installation & Fabrication', 'Round Duct Installation & Fabrication', 'Industrial Exhaust Duct Installation'],
                'bullets_id_json' => ['Instalasi dan Fabrikasi Square Duct', 'Instalasi dan Fabrikasi Round Duct', 'Instalasi Exhaust Duct Industri'],
                'image_path' => 'assets/frontend/images/solutions/mep-ducting.png',
                'icon_class' => 'ti-wind',
                'sort_order' => 1,
            ],
            [
                'group_label_en' => 'HVAC & Airflow',
                'group_label_id' => 'HVAC & Sirkulasi Udara',
                'title_en' => 'Ventilation Air Conditioning & Roof Fans',
                'title_id' => 'Ventilasi Tata Udara AC & Roof Fan',
                'description_en' => 'Installation of fans, ducting, chillers to wall-mounted split AC, plus industrial roof fans to remove excess heat.',
                'description_id' => 'Instalasi kipas ventilasi, ducting, chiller hingga AC split, serta roof fan untuk membuang panas berlebih di dalam pabrik.',
                'bullets_en_json' => ['Chiller & split air conditioner installation', 'Roof fan installation for indoor temperature regulation'],
                'bullets_id_json' => ['Instalasi chiller hingga AC split dinding', 'Instalasi roof fan untuk menjaga kenyamanan & produktivitas'],
                'image_path' => 'assets/frontend/images/solutions/mep-ventilation-ac.png',
                'icon_class' => 'ti-propeller',
                'sort_order' => 2,
            ],
            [
                'group_label_en' => 'Air Filtration & Insulation',
                'group_label_id' => 'Filtrasi Udara & Insulasi',
                'title_en' => 'Air Washer Filtration & Jacketing Insulation',
                'title_id' => 'Sistem Air Washer & Insulasi Jacketing Pipa',
                'description_en' => 'Air Washer systems reducing dust/allergens and controlling humidity, paired with thermal jacketing to prevent pipe condensation.',
                'description_id' => 'Sistem Air Washer untuk menyaring partikel dan mengontrol kelembapan, serta jacketing pipa untuk mencegah kondensasi.',
                'bullets_en_json' => ['Air Washer Filtration System installation', 'Pipe Jacketing Insulation for temperature stability'],
                'bullets_id_json' => ['Instalasi Sistem Filtrasi Air Washer', 'Pelapisan Jacketing Pipa untuk kestabilan suhu'],
                'image_path' => 'assets/frontend/images/solutions/mep-air-washer.png',
                'icon_class' => 'ti-snowflake',
                'sort_order' => 3,
            ],
            [
                'group_label_en' => 'Fire Protection',
                'group_label_id' => 'Proteksi Kebakaran',
                'title_en' => 'Fire Extinguishing Installation',
                'title_id' => 'Instalasi Sistem Pemadam Kebakaran',
                'description_en' => 'Specialized fire suppression installations including pump rooms, sprinkler networks, and industrial hydrants.',
                'description_id' => 'Spesialis sistem pemadaman api meliputi instalasi pompa pemadam, jaringan sprinkler, dan hidran industri.',
                'bullets_en_json' => ['Fire pump station installation', 'Automatic sprinkler & outdoor hydrant networks'],
                'bullets_id_json' => ['Instalasi rumah pompa pemadam kebakaran', 'Jaringan sprinkler otomatis & hidran industri'],
                'image_path' => 'assets/frontend/images/solutions/mep-fire-extinguishing.png',
                'icon_class' => 'ti-fire-extinguisher',
                'sort_order' => 4,
            ],
        ];
        foreach ($mepItems as $item) {
            SolutionItem::query()->create(array_merge(['solution_id' => $mepHvac->id, 'is_active' => true], $item));
        }
    }
}
