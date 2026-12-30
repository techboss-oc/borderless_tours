<?php

namespace Tests\Feature\Admin;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\TestUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    protected function makeUserWithRole(string $roleSlug, array $overrides = []): User
    {
        $role = Role::query()->where('slug', $roleSlug)->firstOrFail();

        return User::factory()->create(array_merge([
            'role_id' => $role->id,
            'is_active' => true,
        ], $overrides));
    }

    public function test_guests_are_redirected_to_admin_login_on_protected_routes(): void
    {
        $protectedRoutes = [
            '/admin',
            '/admin/profile',
            '/admin/tours',
            '/admin/r/destinations',
            '/admin/r/users',
            '/admin/enquiries/enquiries',
            '/admin/settings/company',
            '/admin/newsletter',
            '/admin/activity-logs',
        ];

        foreach ($protectedRoutes as $uri) {
            $this->get($uri)->assertRedirect(route('admin.login'));
        }
    }

    public function test_login_screen_renders_and_valid_admin_can_sign_in_and_out(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Sign In to Admin Suite');

        $admin = $this->makeUserWithRole(Role::SUPER_ADMIN, [
            'email' => 'boss@borderlessptours.test',
            'password' => Hash::make('StrongPass@2026'),
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'boss@borderlessptours.test',
            'password' => 'StrongPass@2026',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $admin->refresh();
        $this->assertNotNull($admin->last_login_at);
        $this->assertNotNull($admin->last_login_ip);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'login',
        ]);

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_password_and_enforces_rate_limit(): void
    {
        $this->makeUserWithRole(Role::SUPER_ADMIN, [
            'email' => 'throttled@borderlessptours.test',
            'password' => Hash::make('CorrectPass@2026'),
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $this->from('/admin/login')->post('/admin/login', [
                'email' => 'throttled@borderlessptours.test',
                'password' => 'WrongPassword!',
            ])->assertRedirect('/admin/login')->assertSessionHasErrors('email');
        }

        $this->assertGuest();

        // 6th attempt within 1 minute triggers rate limiter even if password is right
        $response = $this->from('/admin/login')->post('/admin/login', [
            'email' => 'throttled@borderlessptours.test',
            'password' => 'CorrectPass@2026',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsStringIgnoringCase('too many', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login_and_active_session_is_terminated_when_deactivated(): void
    {
        $inactive = $this->makeUserWithRole(Role::ADMIN, [
            'email' => 'inactive@borderlessptours.test',
            'password' => Hash::make('ValidPass@2026'),
            'is_active' => false,
        ]);

        $this->from('/admin/login')->post('/admin/login', [
            'email' => 'inactive@borderlessptours.test',
            'password' => 'ValidPass@2026',
        ])->assertRedirect('/admin/login')->assertSessionHasErrors('email');
        $this->assertGuest();

        // If an already logged-in user is deactivated, hitting /admin logs them out
        $this->actingAs($inactive)->get('/admin')
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_without_role_is_forbidden_from_admin(): void
    {
        $regularUser = User::factory()->create(['role_id' => null, 'is_active' => true]);

        $this->actingAs($regularUser)->get('/admin')->assertForbidden();
    }

    public function test_rbac_matrix_between_super_admin_admin_and_content_manager(): void
    {
        $super = $this->makeUserWithRole(Role::SUPER_ADMIN);
        $admin = $this->makeUserWithRole(Role::ADMIN);
        $content = $this->makeUserWithRole(Role::CONTENT_MANAGER);

        // Allowed for content_manager (tours, destinations, visa, transfers, content, homepage)
        $contentAllowed = [
            '/admin',
            '/admin/tours',
            '/admin/r/tour-categories',
            '/admin/r/destinations',
            '/admin/r/regions',
            '/admin/r/visa-services',
            '/admin/r/uae-visa-deals',
            '/admin/r/private-transfers',
            '/admin/r/blog-posts',
            '/admin/r/testimonials',
            '/admin/r/gallery',
            '/admin/r/legal-pages',
            '/admin/r/stats',
            '/admin/r/banners',
            '/admin/settings/homepage',
        ];

        foreach ($contentAllowed as $uri) {
            $this->actingAs($content)->get($uri)->assertOk();
            $this->actingAs($super)->get($uri)->assertOk();
        }

        // Forbidden for content_manager (enquiries, settings, seo, users)
        $contentForbidden = [
            '/admin/enquiries/enquiries',
            '/admin/enquiries/visa-enquiries',
            '/admin/settings/company',
            '/admin/settings/website',
            '/admin/settings/seo',
            '/admin/r/users',
            '/admin/activity-logs',
        ];

        foreach ($contentForbidden as $uri) {
            $this->actingAs($content)->get($uri)->assertForbidden();
            $this->actingAs($super)->get($uri)->assertOk();
        }

        // Admin role has enquiries, settings & seo, but NOT users
        $this->actingAs($admin)->get('/admin/enquiries/enquiries')->assertOk();
        $this->actingAs($admin)->get('/admin/settings/company')->assertOk();
        $this->actingAs($admin)->get('/admin/settings/seo')->assertOk();
        $this->actingAs($admin)->get('/admin/r/users')->assertForbidden();
    }

    public function test_super_admin_cannot_delete_self_and_privilege_escalation_is_blocked(): void
    {
        $super = $this->makeUserWithRole(Role::SUPER_ADMIN);
        $otherSuper = $this->makeUserWithRole(Role::SUPER_ADMIN);

        // Cannot delete self
        $this->actingAs($super)->delete(route('admin.resources.destroy', ['users', $super->id]))
            ->assertStatus(422);
        $this->assertDatabaseHas('users', ['id' => $super->id]);

        // Can delete another user
        $staff = $this->makeUserWithRole(Role::CONTENT_MANAGER);
        $this->actingAs($super)->delete(route('admin.resources.destroy', ['users', $staff->id]))
            ->assertRedirect(route('admin.resources.index', 'users'));
        $this->assertDatabaseMissing('users', ['id' => $staff->id]);

        // Suppose a custom role is granted `users` permission without being super_admin:
        // it still cannot edit or assign super_admin!
        $delegatedRole = Role::query()->create(['name' => 'HR Admin', 'slug' => 'hr_admin']);
        $usersPerm = \App\Models\Permission::query()->where('slug', 'users')->firstOrFail();
        $delegatedRole->permissions()->sync([$usersPerm->id]);
        $hrUser = User::factory()->create(['role_id' => $delegatedRole->id, 'is_active' => true]);

        $this->actingAs($hrUser)->get(route('admin.resources.edit', ['users', $otherSuper->id]))
            ->assertForbidden();

        $superRoleId = Role::query()->where('slug', Role::SUPER_ADMIN)->value('id');
        $this->actingAs($hrUser)->post(route('admin.resources.store', 'users'), [
            'name' => 'Escalated User',
            'email' => 'escalated@borderlessptours.test',
            'password' => 'StrongPass@2026',
            'role_id' => $superRoleId,
            'is_active' => '1',
        ])->assertSessionHasErrors('role_id');
    }

    public function test_test_user_seeder_and_create_admin_cli_command_work(): void
    {
        $this->seed(TestUserSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'superadmin@borderlessptours.test']);
        $this->assertDatabaseHas('users', ['email' => 'content@borderlessptours.test']);

        $this->artisan('borderless:create-admin', [
            '--name' => 'CLI Ops Admin',
            '--email' => 'cli-admin@borderlessptours.test',
            '--password' => 'CliSecurePass@2026',
            '--role' => Role::ADMIN,
        ])->assertExitCode(0);

        $cliUser = User::query()->where('email', 'cli-admin@borderlessptours.test')->first();
        $this->assertNotNull($cliUser);
        $this->assertTrue($cliUser->canAccessAdmin());
        $this->assertTrue(Hash::check('CliSecurePass@2026', $cliUser->password));
    }

    public function test_profile_details_and_password_can_be_updated(): void
    {
        $admin = $this->makeUserWithRole(Role::SUPER_ADMIN, [
            'password' => Hash::make('OldPassword@2026'),
        ]);

        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'name' => 'Updated Executive Name',
            'email' => 'executive@borderlessptours.test',
            'phone' => '+234 701 444 1488',
        ])->assertRedirect();

        $this->actingAs($admin)->put(route('admin.profile.password'), [
            'current_password' => 'OldPassword@2026',
            'password' => 'NewPassword@2026!',
            'password_confirmation' => 'NewPassword@2026!',
        ])->assertRedirect();

        $admin->refresh();
        $this->assertSame('Updated Executive Name', $admin->name);
        $this->assertSame('executive@borderlessptours.test', $admin->email);
        $this->assertTrue(Hash::check('NewPassword@2026!', $admin->password));
    }
}
