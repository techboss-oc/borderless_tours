<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'borderless:create-admin
                            {--name= : Administrator full name}
                            {--email= : Administrator email address}
                            {--password= : Password (minimum 10 characters)}
                            {--role=super_admin : Role slug (super_admin, admin, content_manager)}';

    protected $description = 'Create or update an administrative user account for Borderless Priority Tours';

    public function handle(): int
    {
        if (Role::query()->count() === 0) {
            app(RolePermissionSeeder::class)->run();
        }

        $name = (string) ($this->option('name') ?: $this->ask('Full name'));
        $email = strtolower(trim((string) ($this->option('email') ?: $this->ask('Email address'))));
        $password = (string) ($this->option('password') ?: $this->secret('Password (minimum 10 characters)'));
        $roleSlug = (string) ($this->option('role') ?: Role::SUPER_ADMIN);

        $role = Role::query()->where('slug', $roleSlug)->first();
        if (! $role) {
            $available = Role::query()->pluck('slug')->implode(', ');
            $this->error("Unknown role [{$roleSlug}]. Available roles: {$available}");

            return self::FAILURE;
        }

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email:rfc', 'max:255'],
                'password' => ['required', 'string', 'min:10', 'max:100'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role_id' => $role->id,
                'is_active' => true,
            ]
        );

        ActivityLog::record('user.cli_created', "Created/updated admin user {$user->email} ({$role->slug}) via CLI", $user);

        $this->info("Admin account [{$user->email}] assigned role [{$role->name}] and activated.");

        return self::SUCCESS;
    }
}
