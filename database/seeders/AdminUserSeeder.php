<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the initial CMS administrator strictly from environment variables.
     * Never hardcode production passwords inside version-controlled seeders.
     */
    public function run(): void
    {
        $email = env('ADMIN_INITIAL_EMAIL');
        $password = env('ADMIN_INITIAL_PASSWORD');
        $name = env('ADMIN_INITIAL_NAME', 'Super Admin CMG');

        if (empty($email) || empty($password)) {
            if (app()->isProduction()) {
                throw new RuntimeException('ADMIN_INITIAL_EMAIL and ADMIN_INITIAL_PASSWORD must be set in .env before seeding production.');
            }
            $this->command?->warn('Skipping AdminUserSeeder: ADMIN_INITIAL_EMAIL or ADMIN_INITIAL_PASSWORD is empty in .env.');
            return;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'super_admin',
                'is_active' => true,
                'must_change_password' => app()->isProduction(),
            ]
        );
    }
}
