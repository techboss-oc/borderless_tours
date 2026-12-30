<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        if (Role::query()->where('slug', Role::SUPER_ADMIN)->doesntExist()) {
            $this->call(RolePermissionSeeder::class);
        }

        $superRole = Role::query()->where('slug', Role::SUPER_ADMIN)->firstOrFail();
        $contentRole = Role::query()->where('slug', Role::CONTENT_MANAGER)->firstOrFail();

        User::query()->updateOrCreate(
            ['email' => 'superadmin@borderlessptours.test'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('Borderless@Admin2026'),
                'role_id' => $superRole->id,
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'content@borderlessptours.test'],
            [
                'name' => 'Content Administrator',
                'password' => Hash::make('Borderless@Content2026'),
                'role_id' => $contentRole->id,
                'is_active' => true,
            ]
        );
    }
}
