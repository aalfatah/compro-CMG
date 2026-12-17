<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSettingSeeder::class,
            MenuSeeder::class,
            SectionConfigSeeder::class,
            HeroSlideSeeder::class,
            CompanyProfileSeeder::class,
            CompanyValueSeeder::class,
            LegalitySeeder::class,
            SolutionSeeder::class,
            ProjectSeeder::class,
            PartnerSeeder::class,
        ]);
    }
}
