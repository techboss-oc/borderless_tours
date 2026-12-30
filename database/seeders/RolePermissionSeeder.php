<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'tours' => ['name' => 'Tours & Categories', 'group' => 'catalog'],
            'destinations' => ['name' => 'Destinations & Regions', 'group' => 'catalog'],
            'visa' => ['name' => 'Visa Services & UAE Deals', 'group' => 'services'],
            'transfers' => ['name' => 'Private Transfers', 'group' => 'services'],
            'enquiries' => ['name' => 'Customer Enquiries & Messages', 'group' => 'enquiries'],
            'content' => ['name' => 'Blog, Gallery, Testimonials & Legal Pages', 'group' => 'content'],
            'homepage' => ['name' => 'Homepage Content, Stats & Banners', 'group' => 'marketing'],
            'settings' => ['name' => 'Company, Website Settings & Audit Logs', 'group' => 'system'],
            'seo' => ['name' => 'SEO & Analytics Settings', 'group' => 'system'],
            'users' => ['name' => 'Admin Users & Roles', 'group' => 'system'],
        ];

        $permissionIds = [];
        foreach ($permissions as $slug => $meta) {
            $perm = Permission::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $meta['name'], 'group' => $meta['group']]
            );
            $permissionIds[$slug] = $perm->id;
        }

        $superAdmin = Role::query()->updateOrCreate(
            ['slug' => Role::SUPER_ADMIN],
            [
                'name' => 'Super Administrator',
                'description' => 'Full unrestricted access to every administrative module, user and system setting.',
            ]
        );
        $superAdmin->permissions()->sync(array_values($permissionIds));

        $admin = Role::query()->updateOrCreate(
            ['slug' => Role::ADMIN],
            [
                'name' => 'Administrator',
                'description' => 'Access to all operational, catalog, enquiry and website modules except user management.',
            ]
        );
        $adminSlugs = array_values(array_diff(array_keys($permissionIds), ['users']));
        $admin->permissions()->sync(array_map(fn ($s) => $permissionIds[$s], $adminSlugs));

        $contentManager = Role::query()->updateOrCreate(
            ['slug' => Role::CONTENT_MANAGER],
            [
                'name' => 'Content Manager',
                'description' => 'Manages tours, destinations, visa services, transfers, editorial content and homepage sections.',
            ]
        );
        $contentSlugs = ['tours', 'destinations', 'visa', 'transfers', 'content', 'homepage'];
        $contentManager->permissions()->sync(array_map(fn ($s) => $permissionIds[$s], $contentSlugs));
    }
}
