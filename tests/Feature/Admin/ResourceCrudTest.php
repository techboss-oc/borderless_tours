<?php

namespace Tests\Feature\Admin;

use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\Role;
use App\Models\Stat;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\VisaService;
use Database\Factories\BlogCategoryFactory;
use Database\Factories\RegionFactory;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResourceCrudTest extends TestCase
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

    public function test_destination_crud_with_highlights_gallery_and_inline_toggle(): void
    {
        $region = RegionFactory::new()->create(['name' => 'Indian Ocean']);

        $this->actingAs($this->superAdmin)
            ->post(route('admin.resources.store', 'destinations'), [
                'name' => 'Maldives Archipelago',
                'region_id' => $region->id,
                'country' => 'Maldives',
                'tagline' => 'Overwater villas and turquoise lagoons',
                'best_time' => 'December to April',
                'short_description' => 'Pristine coral atolls in the Indian Ocean.',
                'description' => '## Luxury Island Sanctuary',
                'highlights' => "Overwater pool villas\nSeaplane transfers\nPrivate sandbank dining",
                'is_featured' => '1',
                'is_published' => '1',
                'image' => UploadedFile::fake()->image('maldives.jpg', 900, 600),
                'gallery_new' => [
                    UploadedFile::fake()->image('lagoon-1.jpg', 800, 600),
                    UploadedFile::fake()->image('villa-2.jpg', 800, 600),
                ],
            ])
            ->assertRedirect(route('admin.resources.index', 'destinations'));

        $dest = Destination::query()->where('slug', 'maldives-archipelago')->firstOrFail();
        $this->assertNotNull($dest->image);
        Storage::disk('public')->assertExists($dest->image);
        $this->assertCount(3, $dest->highlights);
        $this->assertCount(2, $dest->gallery);

        // Inline boolean toggle via /admin/r/{resource}/{id}/toggle
        $this->actingAs($this->superAdmin)
            ->post(route('admin.resources.toggle', ['destinations', $dest->id]), [
                'column' => 'is_published',
            ])
            ->assertRedirect();
        $this->assertFalse($dest->fresh()->is_published);

        // Update destination keeping only the first gallery photo
        $keepFirst = $dest->gallery[0];
        $removedSecond = $dest->gallery[1];

        $this->actingAs($this->superAdmin)
            ->put(route('admin.resources.update', ['destinations', $dest->id]), [
                'name' => 'Maldives Islands',
                'region_id' => $region->id,
                'country' => 'Maldives',
                'highlights' => "Overwater villas\nCoral reef diving",
                'gallery_present' => '1',
                'gallery_keep' => [$keepFirst],
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.resources.index', 'destinations'));

        $dest->refresh();
        $this->assertSame('Maldives Islands', $dest->name);
        $this->assertCount(1, $dest->gallery);
        Storage::disk('public')->assertMissing($removedSecond);

        // Delete destination cleans up media
        $imgPath = $dest->image;
        $this->actingAs($this->superAdmin)
            ->delete(route('admin.resources.destroy', ['destinations', $dest->id]))
            ->assertRedirect(route('admin.resources.index', 'destinations'));

        $this->assertDatabaseMissing('destinations', ['id' => $dest->id]);
        Storage::disk('public')->assertMissing($imgPath);
    }

    public function test_visa_services_and_uae_visa_deals_crud(): void
    {
        // Create global visa service
        $this->actingAs($this->superAdmin)
            ->post(route('admin.resources.store', 'visa-services'), [
                'title' => 'United Kingdom Standard Visitor Visa',
                'country' => 'United Kingdom',
                'category' => 'Tourist Visa',
                'requirements' => "Valid passport\n6 months bank statements",
                'documents' => "Employment letter\nHotel itinerary",
                'processing_info' => 'Standard UKVI processing timelines apply.',
                'price' => '280.00',
                'currency' => 'USD',
                'is_uae_deal' => '0',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.resources.index', 'visa-services'));

        // Create UAE visa deal via uae-visa-deals resource
        $this->actingAs($this->superAdmin)
            ->post(route('admin.resources.store', 'uae-visa-deals'), [
                'title' => '30-Day Dubai Tourist E-Visa',
                'category' => 'UAE Tourist Visa',
                'price' => '145.00',
                'currency' => 'USD',
                'is_uae_deal' => '1',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.resources.index', 'uae-visa-deals'));

        $uaeVisa = VisaService::query()->where('slug', '30-day-dubai-tourist-e-visa')->firstOrFail();
        $this->assertTrue($uaeVisa->is_uae_deal);
        $this->assertSame('United Arab Emirates', $uaeVisa->country);

        // UAE deals index shows only UAE deals and displays compliance reminder
        $this->actingAs($this->superAdmin)
            ->get(route('admin.resources.index', 'uae-visa-deals'))
            ->assertOk()
            ->assertSee('30-Day Dubai Tourist E-Visa')
            ->assertDontSee('United Kingdom Standard Visitor Visa')
            ->assertSee('UAE immigration authorities');
    }

    public function test_blog_post_crud_with_scheduled_publishing_and_auto_synced_tags(): void
    {
        $blogCat = BlogCategoryFactory::new()->create(['name' => 'Visa Insights']);
        $futureDate = now()->addDays(5)->format('Y-m-d\TH:i');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.resources.store', 'blog-posts'), [
                'title' => 'Essential Schengen Visa Checklist for Nigerian Travellers',
                'blog_category_id' => $blogCat->id,
                'excerpt' => 'How to prepare an accurate Schengen visa application dossier.',
                'content' => "## Preparation Guide\n\nGather your **travel insurance** and verified itinerary.",
                'status' => 'published',
                'published_at' => $futureDate,
                'tags' => 'Schengen Visa, Europe Travel, Travel Tips',
                'is_featured' => '1',
                'seo_title' => 'Schengen Visa Checklist Guide',
                'featured_image' => UploadedFile::fake()->image('schengen.jpg', 1000, 600),
            ])
            ->assertRedirect(route('admin.resources.index', 'blog-posts'));

        $post = BlogPost::query()->with('tags')->where('slug', 'essential-schengen-visa-checklist-for-nigerian-travellers')->firstOrFail();
        $this->assertSame($this->superAdmin->id, $post->user_id);
        $this->assertCount(3, $post->tags);
        $this->assertFalse($post->is_live); // scheduled in future!

        // Index renders "Scheduled" badge
        $this->actingAs($this->superAdmin)
            ->get(route('admin.resources.index', 'blog-posts'))
            ->assertOk()
            ->assertSee('Scheduled');
    }

    public function test_testimonial_and_homepage_stats_crud(): void
    {
        $this->actingAs($this->superAdmin)
            ->post(route('admin.resources.store', 'testimonials'), [
                'name' => 'Adebayo Ogunlesi',
                'location' => 'Lagos, Nigeria',
                'trip' => 'Dubai & Abu Dhabi Executive Escape',
                'quote' => 'Seamless visa processing and impeccable hotel selection from start to finish.',
                'rating' => '5',
                'is_demo' => '1',
                'is_featured' => '1',
                'is_published' => '1',
                'photo' => UploadedFile::fake()->image('client.jpg', 400, 400),
            ])
            ->assertRedirect(route('admin.resources.index', 'testimonials'));

        $testimonial = Testimonial::query()->where('name', 'Adebayo Ogunlesi')->firstOrFail();
        $this->assertTrue($testimonial->is_demo);
        $this->assertTrue($testimonial->is_featured);
        $this->assertNotNull($testimonial->photo);

        // Stat CRUD + hideable via is_visible toggle
        $this->actingAs($this->superAdmin)
            ->post(route('admin.resources.store', 'stats'), [
                'label' => 'Destinations Covered',
                'value' => '45',
                'suffix' => '+',
                'icon' => 'globe',
                'is_visible' => '1',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.resources.index', 'stats'));

        $stat = Stat::query()->where('label', 'Destinations Covered')->firstOrFail();
        $this->assertTrue($stat->is_visible);

        $this->actingAs($this->superAdmin)
            ->post(route('admin.resources.toggle', ['stats', $stat->id]), ['column' => 'is_visible'])
            ->assertRedirect();
        $this->assertFalse($stat->fresh()->is_visible);
    }
}
