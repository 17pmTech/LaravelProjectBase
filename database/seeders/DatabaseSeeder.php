<?php

namespace Database\Seeders;

use Database\Seeders\Shared\AdminUserSeeder;
use Database\Seeders\Shared\PermissionSeeder;
use Database\Seeders\Shared\SuperAdminSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $seeders = [
            PermissionSeeder::class,
            SuperAdminSeeder::class,
        ];

        if (config('seeding.demo_data')) {
            $seeders[] = AdminUserSeeder::class;
        }

        $this->call($seeders);
    }
}
