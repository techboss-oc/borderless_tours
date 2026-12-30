<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\FlightEnquiry;
use App\Models\MedicalEnquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Role;
use App\Models\User;
use App\Models\VisaEnquiry;
use Database\Factories\EnquiryFactory;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsAndEnquiriesTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(RolePermissionSeeder::class);

        $role = Role::query()->where('slug', Role::SUPER_ADMIN)->firstOrFail();
        $this->superAdmin = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }

    public function test_company_and_website_settings_update_and_reflect_via_setting_helper(): void
    {
        $this->actingAs($this->superAdmin)
            ->put(route('admin.settings.update', 'company'), [
                'company_name' => 'Borderless Priority Tours Ltd',
                'phone_primary' => '+234 701 444 1488',
                'email_enquiry' => 'concierge@borderlessptours.com',
                'company_logo' => UploadedFile::fake()->image('logo.png', 400, 120),
            ])
            ->assertRedirect(route('admin.settings.edit', 'company'));

        $this->assertSame('Borderless Priority Tours Ltd', setting('company_name'));
        $this->assertSame('concierge@borderlessptours.com', setting('email_enquiry'));
        $this->assertNotNull(setting('company_logo'));
        Storage::disk('public')->assertExists(setting('company_logo'));

        // Website settings + toggle + WhatsApp link helper
        $this->actingAs($this->superAdmin)
            ->put(route('admin.settings.update', 'website'), [
                'whatsapp_number' => '+234 816 296 6433',
                'notification_email' => 'alerts@borderlessptours.com',
                'newsletter_enabled' => '0',
                'cookie_banner_enabled' => '1',
            ])
            ->assertRedirect(route('admin.settings.edit', 'website'));

        $this->assertSame('+234 816 296 6433', setting('whatsapp_number'));
        $this->assertSame('0', setting('newsletter_enabled'));
        $this->assertSame('1', setting('cookie_banner_enabled'));
        $this->assertStringContainsString('2348162966433', wa()->link());
    }

    public function test_enquiry_detail_whatsapp_link_status_update_and_csv_formula_injection_escaping(): void
    {
        $safeEnquiry = EnquiryFactory::new()->create([
            'name' => 'Chidinma Okafor',
            'email' => 'chidinma@example.com',
            'phone' => '0701 444 1488',
            'message' => 'Interested in a Maldives honeymoon package.',
            'status' => 'new',
        ]);

        // Malicious CSV formula-injection payload across fields
        $maliciousEnquiry = EnquiryFactory::new()->create([
            'name' => '=CMD|\' /C calc\'!A0',
            'email' => 'attacker@example.com',
            'phone' => '+2347014441488',
            'message' => '@SUM(1+1)',
            'admin_notes' => '-2+3',
            'status' => 'quoted',
        ]);

        // Also seed one record in each of the other 4 enquiry tables
        VisaEnquiry::query()->create([
            'full_name' => 'Tunde Bakare',
            'email' => 'tunde@example.com',
            'phone' => '+234 803 000 1111',
            'nationality' => 'Nigerian',
            'country_of_residence' => 'Nigeria',
            'destination_country' => 'United Arab Emirates',
            'visa_category' => '30-Day Tourist',
            'status' => 'new',
        ]);

        FlightEnquiry::query()->create([
            'trip_type' => 'return',
            'departure_airport' => 'LOS - Lagos',
            'destination_airport' => 'LHR - London Heathrow',
            'departure_date' => '2027-05-10',
            'return_date' => '2027-05-20',
            'adults' => 2,
            'full_name' => 'Ngozi Eze',
            'email' => 'ngozi@example.com',
            'phone' => '+234 802 111 2222',
            'status' => 'new',
        ]);

        MedicalEnquiry::query()->create([
            'full_name' => 'Dr. Samuel Ade',
            'email' => 'samuel@example.com',
            'phone' => '+234 805 333 4444',
            'preferred_destination' => 'India',
            'treatment_type' => 'Executive Health Checkup',
            'consent' => true,
            'status' => 'new',
        ]);

        ContactMessage::query()->create([
            'first_name' => 'Amaka',
            'last_name' => 'Nwosu',
            'phone' => '+234 809 555 6666',
            'email' => 'amaka@example.com',
            'subject' => 'Corporate Travel Partnership',
            'message' => 'We would like to discuss corporate travel management.',
            'status' => 'new',
        ]);

        // Detail screen renders with direct WhatsApp reply URL
        $this->actingAs($this->superAdmin)
            ->get(route('admin.enquiries.show', ['enquiries', $safeEnquiry->id]))
            ->assertOk()
            ->assertSee('Chidinma Okafor')
            ->assertSee('Open WhatsApp Conversation')
            ->assertSee('https://wa.me/2347014441488');

        // Update status & internal admin notes
        $this->actingAs($this->superAdmin)
            ->put(route('admin.enquiries.update', ['enquiries', $safeEnquiry->id]), [
                'status' => 'contacted',
                'admin_notes' => 'Sent resort brochure and flight options via WhatsApp.',
            ])
            ->assertRedirect();

        $safeEnquiry->refresh();
        $this->assertSame('contacted', $safeEnquiry->status);
        $this->assertSame('Sent resort brochure and flight options via WhatsApp.', $safeEnquiry->admin_notes);

        // CSV Export honouring status=quoted filter and escaping formula characters (=, +, -, @)
        $exportResponse = $this->actingAs($this->superAdmin)
            ->get(route('admin.enquiries.export', ['type' => 'enquiries', 'status' => 'quoted']));

        $exportResponse->assertOk();
        $csv = $exportResponse->streamedContent();

        // Starts with UTF-8 BOM
        $this->assertTrue(str_starts_with($csv, "\xEF\xBB\xBF"));
        // Filtered out the 'contacted' enquiry
        $this->assertStringNotContainsString('Chidinma Okafor', $csv);
        // Formula injection cells are prefixed with a single quote '
        $this->assertStringContainsString("'=CMD|", $csv);
        $this->assertStringContainsString("'@SUM(1+1)", $csv);
        $this->assertStringContainsString("'-2+3", $csv);
        $this->assertStringContainsString("'+2347014441488", $csv);

        // Delete enquiry record
        $this->actingAs($this->superAdmin)
            ->delete(route('admin.enquiries.destroy', ['enquiries', $maliciousEnquiry->id]))
            ->assertRedirect(route('admin.enquiries.index', 'enquiries'));

        $this->assertDatabaseMissing('enquiries', ['id' => $maliciousEnquiry->id]);
    }

    public function test_newsletter_subscribers_list_csv_export_and_delete(): void
    {
        $sub = NewsletterSubscriber::query()->create([
            'email' => 'traveller@example.com',
            'name' => '=HYPERLINK("http://evil.test")',
            'source' => 'footer',
            'is_active' => true,
            'subscribed_at' => now(),
        ]);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.newsletter.index', ['q' => 'traveller@example.com']))
            ->assertOk()
            ->assertSee('traveller@example.com');

        $csv = $this->actingAs($this->superAdmin)
            ->get(route('admin.newsletter.export'))
            ->assertOk()
            ->streamedContent();

        $this->assertTrue(str_starts_with($csv, "\xEF\xBB\xBF"));
        $this->assertStringContainsString("'=HYPERLINK", $csv);

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.newsletter.destroy', $sub->id))
            ->assertRedirect(route('admin.newsletter.index'));

        $this->assertDatabaseMissing('newsletter_subscribers', ['id' => $sub->id]);
    }
}
