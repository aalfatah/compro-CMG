<?php

namespace Database\Seeders;

use App\Features\CompanyProfile\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'PT Citra Media Group',
                'legal_name' => 'PT. CITRA MEDIA TECHNOLOGY GROUPS',
                'tagline_en' => 'SMART SOLUTION',
                'tagline_id' => 'SOLUSI CERDAS',
                'headline_en' => 'Innovating with SMART technology & CREATIVE solutions to stay one step ahead of the market.',
                'headline_id' => 'Berinovasi dengan teknologi CERDAS & solusi KREATIF untuk selalu selangkah lebih maju di pasar.',
                'overview_en' => 'PT. CITRA MEDIA TECHNOLOGY GROUPS is always one step ahead of customer expectations. We carry out this innovation through creative convergence methods with intelligent technology that adds value to our customers\' thoughts and ideas.',
                'overview_id' => 'PT. CITRA MEDIA TECHNOLOGY GROUPS senantiasa selangkah lebih maju dalam memenuhi ekspektasi pelanggan. Kami mewujudkan inovasi tersebut melalui metode konvergensi kreatif dengan teknologi cerdas yang memberikan nilai tambah nyata bagi ide dan kebutuhan bisnis pelanggan.',
                'established_year' => '2025',
                'director_name' => 'Erna Junita',
                'director_title_en' => 'Director / President Director',
                'director_title_id' => 'Direktur',
                'commissioner_name' => 'Heni Trisnawati',
                'commissioner_title_en' => 'Commissioner',
                'commissioner_title_id' => 'Komisaris',
                'vision_en' => 'For PT. Citra Media Technology Groups to become an ICT provider combining intelligent technology with the highest level of service — dedicated to increasing customer value and building a better future through smart, creative technology.',
                'vision_id' => 'Menjadikan PT. Citra Media Technology Groups sebagai penyedia layanan ICT yang menggabungkan teknologi cerdas dengan tingkat pelayanan terbaik — berdedikasi meningkatkan nilai pelanggan dan masa depan yang lebih baik melalui teknologi yang cerdas dan kreatif.',
                'mission_en' => 'As an ICT Specialist, PT. Citra Media Technology Groups moves beyond customer expectations through continuous challenges and innovation — leading the market and developing capabilities that consistently exceed customer needs. We keep moving forward.',
                'mission_id' => 'Sebagai spesialis ICT, PT. Citra Media Technology Groups bergerak melampaui ekspektasi pelanggan melalui tantangan dan inovasi berkelanjutan — memimpin pasar serta mengembangkan kapabilitas yang secara konsisten melampaui kebutuhan pelanggan. Kami terus bergerak maju.',
                'about_image_path' => 'assets/frontend/images/brand/smart-technology-banner.png',
                'vision_image_path' => 'assets/frontend/images/brand/smart-solutions-banner.png',
            ]
        );
    }
}
