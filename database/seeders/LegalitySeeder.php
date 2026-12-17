<?php

namespace Database\Seeders;

use App\Features\Legality\Models\CompanyLegality;
use Illuminate\Database\Seeder;

class LegalitySeeder extends Seeder
{
    /**
     * Seed official corporate legality, governance, and KBLI 2020 data extracted from
     * Company Profile PDF (p.3) and Akta Perusahaan (No. 1262/2025 & No. 21/2026).
     * Personal PII (NIK/KTP, birth dates, private home addresses) is strictly excluded.
     */
    public function run(): void
    {
        CompanyLegality::query()->truncate();

        $records = [
            // Government Registrations
            [
                'category' => 'registration',
                'code_or_number' => 'AHU-0021632.AH.01.01.TAHUN 2025',
                'title_en' => 'Ministry of Law & Human Rights Approval (SK AHU)',
                'title_id' => 'Pengesahan Kemenkumham RI (SK AHU)',
                'authority_or_role_en' => 'Kementerian Hukum dan Hak Asasi Manusia Republik Indonesia',
                'authority_or_role_id' => 'Kementerian Hukum dan Hak Asasi Manusia Republik Indonesia',
                'description_en' => 'Legal entity ratification for PT. Citra Media Technology Groups domiciled in South Jakarta.',
                'description_id' => 'Pengesahan badan hukum perseroan terbatas PT. Citra Media Technology Groups berkedudukan di Jakarta Selatan.',
                'issued_date' => '13 Maret 2025',
                'sort_order' => 1,
            ],
            [
                'category' => 'registration',
                'code_or_number' => '2003250060599',
                'title_en' => 'Business Identification Number (NIB)',
                'title_id' => 'Nomor Induk Berusaha (NIB)',
                'authority_or_role_en' => 'OSS Republik Indonesia',
                'authority_or_role_id' => 'OSS Republik Indonesia',
                'description_en' => 'Official business licensing registration under the Risk-Based OSS system.',
                'description_id' => 'Registrasi perizinan berusaha resmi di bawah sistem Perizinan Berusaha Terintegrasi Secara Elektronik (OSS).',
                'issued_date' => '2025',
                'sort_order' => 2,
            ],
            [
                'category' => 'registration',
                'code_or_number' => '1000.0000.0107.4106',
                'title_en' => 'Corporate Tax Registration (NPWP)',
                'title_id' => 'Nomor Pokok Wajib Pajak (NPWP) Perusahaan',
                'authority_or_role_en' => 'KPP Pratama Jakarta Kebayoran Lama (DJP)',
                'authority_or_role_id' => 'KPP Pratama Jakarta Kebayoran Lama (DJP)',
                'description_en' => 'Registered at Plaza Aminta Lantai 5/504, Jl. TB Simatupang Kav. 10, Pondok Pinang, Kebayoran Lama, Jakarta Selatan.',
                'description_id' => 'Terdaftar di Plaza Aminta Lantai 5/504, Jl. TB Simatupang Kav. 10, Pondok Pinang, Kebayoran Lama, Jakarta Selatan.',
                'issued_date' => '18 Maret 2025',
                'document_image_path' => 'assets/frontend/images/legality/npwp-card.png',
                'sort_order' => 3,
            ],

            // Notarial Deeds
            [
                'category' => 'deed',
                'code_or_number' => 'Akta No. 1262',
                'title_en' => 'Deed of Establishment (Akta Pendirian Perseroan Terbatas)',
                'title_id' => 'Akta Pendirian Perseroan Terbatas',
                'authority_or_role_en' => 'Notary Santy Sagita, S.H., M.Kn. (Kota Cilegon)',
                'authority_or_role_id' => 'Notaris Santy Sagita, S.H., M.Kn. (Kota Cilegon)',
                'description_en' => 'Founding deed of PT. Citra Media Technology Groups ratified by SK Kemenkumham No. AHU-0021632.AH.01.01.TAHUN 2025.',
                'description_id' => 'Akta pendirian PT. Citra Media Technology Groups yang telah disahkan melalui SK Kemenkumham No. AHU-0021632.AH.01.01.TAHUN 2025.',
                'issued_date' => '10 Maret 2025',
                'sort_order' => 1,
            ],
            [
                'category' => 'deed',
                'code_or_number' => 'Akta No. 21',
                'title_en' => 'Deed of Shareholders Resolution (Akta Perubahan Anggaran Dasar & Pengurus)',
                'title_id' => 'Akta Pernyataan Keputusan Para Pemegang Saham Di Luar Rapat',
                'authority_or_role_en' => 'Notary & PPAT Herry Hermawan, S.H., M.Kn. (Kota Bekasi)',
                'authority_or_role_id' => 'Notaris & PPAT Herry Hermawan, S.H., M.Kn. (Kota Bekasi)',
                'description_en' => 'Latest amendment updating business purpose/KBLI 2020 classifications (Article 3) and corporate board structure.',
                'description_id' => 'Akta perubahan terbaru mengenai penambahan maksud & tujuan serta kegiatan usaha sesuai KBLI 2020 (Pasal 3) dan susunan pengurus perseroan.',
                'issued_date' => '20 Januari 2026',
                'sort_order' => 2,
            ],

            // Board Members (Corporate Governance only - no PII)
            [
                'category' => 'board_member',
                'code_or_number' => 'DIR-01',
                'title_en' => 'Erna Junita',
                'title_id' => 'Erna Junita',
                'authority_or_role_en' => 'Director',
                'authority_or_role_id' => 'Direktur',
                'description_en' => 'Leads corporate strategy, enterprise partnerships, and overall operations of PT. Citra Media Technology Groups.',
                'description_id' => 'Memimpin strategi korporasi, kemitraan enterprise, dan operasional menyeluruh PT. Citra Media Technology Groups.',
                'issued_date' => 'Akta No. 21 / 2026',
                'sort_order' => 1,
            ],
            [
                'category' => 'board_member',
                'code_or_number' => 'KOM-01',
                'title_en' => 'Heni Trisnawati',
                'title_id' => 'Heni Trisnawati',
                'authority_or_role_en' => 'Commissioner',
                'authority_or_role_id' => 'Komisaris',
                'description_en' => 'Provides corporate governance oversight and strategic supervisory counsel for the company.',
                'description_id' => 'Menjalankan fungsi pengawasan tata kelola perusahaan dan arahan strategis perseroan.',
                'issued_date' => 'Akta No. 21 / 2026',
                'sort_order' => 2,
            ],

            // 11 Official KBLI 2020 Business Classifications (Pasal 3 Akta No. 21/2026)
            [
                'category' => 'kbli',
                'code_or_number' => '62090',
                'title_en' => 'Other Information Technology & Computer Service Activities',
                'title_id' => 'Aktivitas Teknologi Informasi dan Jasa Komputer Lainnya',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(a)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(a)',
                'description_en' => 'IT troubleshooting, PC/software installation, incident management, digital forensics, and related computer services.',
                'description_id' => 'Pemulihan kerusakan komputer, instalasi PC dan perangkat lunak, manajemen insiden, forensik digital, serta jasa TI lainnya.',
                'sort_order' => 1,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '61994',
                'title_en' => 'Telecommunication Services Resale',
                'title_id' => 'Jasa Jual Kembali Jasa Telekomunikasi',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(b)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(b)',
                'description_en' => 'Provision and resale of telecommunication connectivity, internet access, and voice/data telecom services.',
                'description_id' => 'Penyelenggaraan jasa jual kembali layanan telekomunikasi dan akses internet.',
                'sort_order' => 2,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '46523',
                'title_en' => 'Wholesale of Telecommunication Equipment',
                'title_id' => 'Perdagangan Besar Peralatan Telekomunikasi',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(c)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(c)',
                'description_en' => 'Wholesale distribution of telephone, enterprise communication, networking, and broadcasting equipment.',
                'description_id' => 'Perdagangan besar perlengkapan telepon, komunikasi, jaringan, serta peralatan penyiaran.',
                'sort_order' => 3,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '46512',
                'title_en' => 'Wholesale of Computer Software',
                'title_id' => 'Perdagangan Besar Piranti Lunak',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(d)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(d)',
                'description_en' => 'Authorized enterprise distribution and licensing of system and application software.',
                'description_id' => 'Usaha perdagangan besar dan lisensi piranti lunak sistem maupun aplikasi.',
                'sort_order' => 4,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '62019',
                'title_en' => 'Other Computer Programming Activities',
                'title_id' => 'Aktivitas Pemrograman Komputer Lainnya',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(e)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(e)',
                'description_en' => 'Systems analysis, custom software architecture, ERP/MES/CRM/WMS application engineering, databases, and web platforms.',
                'description_id' => 'Konsultasi analisis, desain dan pemrograman sistem, aplikasi bisnis (ERP/MES/CRM/WMS), basis data, dan laman web.',
                'sort_order' => 5,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '46100',
                'title_en' => 'Wholesale on a Fee or Contract Basis',
                'title_id' => 'Perdagangan Besar Atas Dasar Balas Jasa (Fee) atau Kontrak',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(f)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(f)',
                'description_en' => 'Contract-based procurement and commercial agency for industrial machinery, computers, electronics, and equipment.',
                'description_id' => 'Pengadaan dan keagenan komersial berbasis kontrak untuk mesin industri, komputer, perangkat keras, dan perlengkapannya.',
                'sort_order' => 6,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '46900',
                'title_en' => 'Non-Specialized Wholesale Trade',
                'title_id' => 'Perdagangan Besar Berbagai Macam Barang',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(g)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(g)',
                'description_en' => 'General wholesale procurement supporting multi-sector enterprise and industrial projects.',
                'description_id' => 'Perdagangan besar berbagai macam barang kebutuhan proyek industri dan korporasi.',
                'sort_order' => 7,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '46591',
                'title_en' => 'Wholesale of Office & Industrial Processing Machinery, Spare Parts & Equipment',
                'title_id' => 'Perdagangan Besar Mesin Kantor dan Industri Pengolahan, Suku Cadang & Perlengkapannya',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(h)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(h)',
                'description_en' => 'Supply of industrial processing machines, production robotics, office equipment, and spare parts.',
                'description_id' => 'Perdagangan besar mesin industri pengolahan, robotika produksi, mesin kantor, serta suku cadangnya.',
                'sort_order' => 8,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '43213',
                'title_en' => 'Electronic System Installation',
                'title_id' => 'Instalasi Elektronika',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(i)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(i)',
                'description_en' => 'Installation of fire alarm systems, CCTV, sound/paging systems, access control, scoring/timing displays, and IT electronics in buildings.',
                'description_id' => 'Pemasangan instalasi sistem alarm, CCTV, sound system/paging, access control, display elektronik, dan TI gedung.',
                'sort_order' => 9,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '43291',
                'title_en' => 'Mechanical Installation',
                'title_id' => 'Instalasi Mekanikal',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(j)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(j)',
                'description_en' => 'Installation and maintenance of building/industrial mechanical systems, conveyors, automated doors, HVAC, and fire safety equipment.',
                'description_id' => 'Pemasangan dan pemeliharaan instalasi mekanikal gedung dan bangunan sipil, conveyor, pintu otomatis, dan perlengkapan keselamatan kebakaran.',
                'sort_order' => 10,
            ],
            [
                'category' => 'kbli',
                'code_or_number' => '42101',
                'title_en' => 'Civil Road & Yard Construction',
                'title_id' => 'Konstruksi Bangunan Sipil Jalan',
                'authority_or_role_en' => 'KBLI 2020 • Pasal 3(2)(k)',
                'authority_or_role_id' => 'KBLI 2020 • Pasal 3 ayat 2(k)',
                'description_en' => 'Construction and maintenance of industrial access roads, container yards, and supporting civil infrastructure.',
                'description_id' => 'Pembangunan dan pemeliharaan jalan, lapangan penyimpanan peti kemas, serta konstruksi fasilitas penunjang.',
                'sort_order' => 11,
            ],
        ];

        foreach ($records as $rec) {
            CompanyLegality::query()->create(array_merge([
                'is_active' => true,
            ], $rec));
        }
    }
}
