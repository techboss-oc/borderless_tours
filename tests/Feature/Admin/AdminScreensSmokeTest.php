<?php

namespace Tests\Feature\Admin;

use App\Admin\Resource;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\SettingsController;
use App\Models\Banner;
use App\Models\BlogTag;
use App\Models\Destination;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Role;
use App\Models\Stat;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\User;
use Database\Factories\BlogCategoryFactory;
use Database\Factories\BlogPostFactory;
use Database\Factories\EnquiryFactory;
use Database\Factories\PrivateTransferFactory;
use Database\Factories\RegionFactory;
use Database\Factories\TourCategoryFactory;
use Database\Factories\VisaServiceFactory;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminScreensSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_admin_index_create_edit_and_settings_screen_renders_http_200_for_super_admin(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $superRole = Role::query()->where('slug', Role::SUPER_ADMIN)->firstOrFail();
        $superAdmin = User::factory()->create([
            'role_id' => $superRole->id,
            'is_active' => true,
        ]);

        // Seed at least one record of every resource so table row & edit views are exercised too
        $region = RegionFactory::new()->create();
        $destination = Destination::factory()->create(['region_id' => $region->id]);
        $tourCat = TourCategoryFactory::new()->create();
        $tour = Tour::factory()->create(['destination_id' => $destination->id, 'tour_category_id' => $tourCat->id]);
        $visa = VisaServiceFactory::new()->create(['is_uae_deal' => false]);
        $uaeDeal = VisaServiceFactory::new()->create(['is_uae_deal' => true, 'country' => 'United Arab Emirates']);
        $transfer = PrivateTransferFactory::new()->create();
        $testimonial = Testimonial::query()->create(['name' => 'Demo Guest', 'quote' => 'Wonderful voyage.', 'rating' => 5]);
        $gallery = Gallery::query()->create(['title' => 'Paris Sunset', 'image' => 'gallery/sample.webp']);
        $blogCat = BlogCategoryFactory::new()->create();
        $blogTag = BlogTag::query()->create(['name' => 'Luxury']);
        $blogPost = BlogPostFactory::new()->create(['blog_category_id' => $blogCat->id, 'user_id' => $superAdmin->id]);
        $legalPage = Page::query()->create(['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'type' => 'legal', 'content' => 'Policy body.']);
        $stat = Stat::query()->create(['label' => 'Countries', 'value' => 30, 'suffix' => '+']);
        $banner = Banner::query()->create(['title' => 'Summer Campaign', 'position' => 'home']);
        $enquiry = EnquiryFactory::new()->create(['tour_id' => $tour->id]);

        $this->actingAs($superAdmin);

        // Core pages
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.profile'))->assertOk();
        $this->get(route('admin.newsletter.index'))->assertOk();
        $this->get(route('admin.activity-logs.index'))->assertOk();

        // Tours index, create, edit
        $this->get(route('admin.tours.index'))->assertOk();
        $this->get(route('admin.tours.create'))->assertOk();
        $this->get(route('admin.tours.edit', $tour->id))->assertOk();

        // Every registered Resource index, create, and edit screen
        $sampleRecords = [
            'tour-categories' => $tourCat,
            'destinations' => $destination,
            'regions' => $region,
            'visa-services' => $visa,
            'uae-visa-deals' => $uaeDeal,
            'private-transfers' => $transfer,
            'testimonials' => $testimonial,
            'gallery' => $gallery,
            'blog-posts' => $blogPost,
            'blog-categories' => $blogCat,
            'blog-tags' => $blogTag,
            'legal-pages' => $legalPage,
            'stats' => $stat,
            'banners' => $banner,
            'users' => $superAdmin,
        ];

        foreach (array_keys(Resource::registry()) as $resourceKey) {
            $this->get(route('admin.resources.index', $resourceKey))->assertOk();
            $this->get(route('admin.resources.create', $resourceKey))->assertOk();
            $this->get(route('admin.resources.edit', [$resourceKey, $sampleRecords[$resourceKey]->getKey()]))->assertOk();
        }

        // Every Enquiry channel index + show
        foreach (array_keys(EnquiryController::TYPES) as $type) {
            $this->get(route('admin.enquiries.index', $type))->assertOk();
        }
        $this->get(route('admin.enquiries.show', ['enquiries', $enquiry->id]))->assertOk();

        // Every Settings group screen
        foreach (array_keys(SettingsController::GROUP_PERMISSIONS) as $group) {
            $this->get(route('admin.settings.edit', $group))->assertOk();
        }
    }
}
