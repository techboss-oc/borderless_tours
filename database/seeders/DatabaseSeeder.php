<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (class_exists(\Database\Seeders\RolePermissionSeeder::class)) {
            $this->call(\Database\Seeders\RolePermissionSeeder::class);
        }

        $this->call([
            LegalPagesSeeder::class,
            ContentSeeder::class,
        ]);

        if (app()->environment(['local', 'testing']) && class_exists(\Database\Seeders\TestUserSeeder::class)) {
            $this->call(\Database\Seeders\TestUserSeeder::class);
        }
    }
}
