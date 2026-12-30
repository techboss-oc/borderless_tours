<?php

namespace Tests\Feature\Admin;

use App\Models\Destination;
use App\Models\Role;
use App\Models\Tour;
use App\Models\User;
use Database\Factories\TourCategoryFactory;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TourCrudTest extends TestCase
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

    public function test_full_tour_crud_with_cover_gallery_itineraries_departures_and_soft_delete(): void
    {
        $destination = Destination::factory()->create(['name' => 'Santorini', 'country' => 'Greece']);
        $category = TourCategoryFactory::new()->create(['name' => 'Mediterranean Escapes']);

        $payload = [
            'title' => 'Aegean Luxury Island Odyssey',
            'destination_id' => $destination->id,
            'tour_category_id' => $category->id,
            'country' => 'Greece',
            'short_description' => 'Seven nights sailing across Santorini and Mykonos.',
            'description' => "## Voyage Overview\n\nExperience **private caldera sunsets** and curated yachting.",
            'price' => '3450.00',
            'discount_price' => '3190.00',
            'currency' => 'USD',
            'duration' => '8 Days / 7 Nights',
            'days' => 8,
            'nights' => 7,
            'accommodation' => '5-star cliffside suites',
            'inclusions' => "Private airport transfers\nDaily champagne breakfast\nCatamaran sunset cruise",
            'exclusions' => "International airfare\nSchengen visa fee",
            'important_info' => 'Passport valid for 6 months beyond return.',
            'terms' => '30% deposit confirms reservation.',
            'max_travellers' => 12,
            'is_featured' => '1',
            'is_published' => '1',
            'sort_order' => 1,
            'seo_title' => 'Aegean Luxury Island Odyssey | Borderless Priority Tours',
            'seo_description' => 'Curated 8-day Santorini & Mykonos luxury package.',
            'featured_image' => UploadedFile::fake()->image('cover.jpg', 1200, 800),
            'gallery_files' => [
                UploadedFile::fake()->image('caldera-1.jpg', 1000, 700),
                UploadedFile::fake()->image('yacht-2.png', 1000, 700),
            ],
            'faqs' => [
                ['question' => 'Are transfers private?', 'answer' => 'Yes, luxury Mercedes transfers are included.'],
            ],
            'itineraries' => [
                [
                    'day_number' => 1,
                    'title' => 'Arrival in Santorini',
                    'description' => 'VIP airport greeting and transfer to Oia.',
                    'meals' => 'Welcome Dinner',
                    'overnight' => 'Oia Cliff Suites',
                ],
                [
                    'day_number' => 2,
                    'title' => 'Private Caldera Catamaran',
                    'description' => 'Full-day private sailing with onboard chef.',
                    'meals' => 'Breakfast, Lunch',
                    'overnight' => 'Oia Cliff Suites',
                ],
            ],
            'departures' => [
                [
                    'departs_on' => '2027-06-15',
                    'returns_on' => '2027-06-22',
                    'price' => '3190.00',
                    'seats' => 10,
                    'status' => 'open',
                ],
                [
                    'departs_on' => '2027-07-20',
                    'returns_on' => '2027-07-27',
                    'price' => '3450.00',
                    'seats' => 4,
                    'status' => 'limited',
                ],
            ],
        ];

        $this->actingAs($this->superAdmin)
            ->post(route('admin.tours.store'), $payload)
            ->assertRedirect(route('admin.tours.index'));

        $tour = Tour::query()->where('slug', 'aegean-luxury-island-odyssey')->firstOrFail();

        $this->assertNotNull($tour->featured_image);
        Storage::disk('public')->assertExists($tour->featured_image);
        $this->assertCount(3, $tour->inclusions);
        $this->assertCount(2, $tour->exclusions);
        $this->assertCount(1, $tour->faqs);
        $this->assertCount(2, $tour->images);
        $this->assertCount(2, $tour->itineraries);
        $this->assertCount(2, $tour->departures);
        $this->assertTrue($tour->is_published);
        $this->assertTrue($tour->is_featured);

        // Delete one gallery image individually
        $firstImage = $tour->images->first();
        $this->actingAs($this->superAdmin)
            ->delete(route('admin.tours.images.destroy', [$tour->id, $firstImage->id]))
            ->assertRedirect();

        $this->assertDatabaseMissing('tour_images', ['id' => $firstImage->id]);
        Storage::disk('public')->assertMissing($firstImage->path);

        // Update tour title, itineraries and departures
        $keptImage = $tour->fresh()->images->first();
        $this->actingAs($this->superAdmin)
            ->put(route('admin.tours.update', $tour->id), [
                'title' => 'Aegean Signature Odyssey Updated',
                'destination_id' => $destination->id,
                'tour_category_id' => $category->id,
                'price' => '3600.00',
                'currency' => 'USD',
                'is_published' => '1',
                'is_featured' => '0',
                'existing_images' => [
                    $keptImage->id => ['alt' => 'Sunset over Oia Caldera', 'sort_order' => 1],
                ],
                'itineraries' => [
                    [
                        'day_number' => 1,
                        'title' => 'Updated Day 1 Arrival',
                        'description' => 'Updated itinerary description.',
                        'meals' => 'Dinner',
                        'overnight' => 'Santorini Villa',
                    ],
                ],
                'departures' => [
                    [
                        'departs_on' => '2027-09-10',
                        'returns_on' => '2027-09-17',
                        'price' => '3500.00',
                        'seats' => 8,
                        'status' => 'open',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.tours.index'));

        $tour->refresh();
        $this->assertSame('Aegean Signature Odyssey Updated', $tour->title);
        $this->assertFalse($tour->is_featured);
        $this->assertCount(1, $tour->itineraries);
        $this->assertCount(1, $tour->departures);
        $this->assertSame('Sunset over Oia Caldera', $keptImage->fresh()->alt);

        // Quick toggle publish status
        $this->actingAs($this->superAdmin)
            ->post(route('admin.tours.toggle', $tour->id), ['column' => 'is_published'])
            ->assertRedirect();
        $this->assertFalse($tour->fresh()->is_published);

        // Filter index by category & destination
        $this->actingAs($this->superAdmin)
            ->get(route('admin.tours.index', [
                'tour_category_id' => $category->id,
                'destination_id' => $destination->id,
                'q' => 'Signature Odyssey',
            ]))
            ->assertOk()
            ->assertSee('Aegean Signature Odyssey Updated');

        // Soft delete & restore
        $this->actingAs($this->superAdmin)
            ->delete(route('admin.tours.destroy', $tour->id))
            ->assertRedirect(route('admin.tours.index'));

        $this->assertSoftDeleted('tours', ['id' => $tour->id]);

        $this->actingAs($this->superAdmin)
            ->post(route('admin.tours.restore', $tour->id))
            ->assertRedirect(route('admin.tours.index'));

        $this->assertNotSoftDeleted('tours', ['id' => $tour->id]);
    }
}
