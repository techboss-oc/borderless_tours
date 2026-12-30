<?php

namespace Tests\Feature;

use App\Mail\NewSubmissionNotification;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\Destination;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\PrivateTransfer;
use App\Models\Region;
use App\Models\Setting;
use App\Models\Stat;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourDeparture;
use App\Models\TourItinerary;
use App\Models\VisaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function seedSampleCatalog(): array
    {
        $region = Region::create([
            'name' => 'Europe',
            'slug' => 'europe',
            'tagline' => 'Timeless culture and coastlines',
            'is_published' => true,
        ]);

        $destination = Destination::create([
            'region_id' => $region->id,
            'name' => 'Santorini',
            'slug' => 'santorini',
            'country' => 'Greece',
            'tagline' => 'Caldera sunsets and cliffside suites',
            'short_description' => 'Iconic Aegean island escape.',
            'description' => 'Explore whitewashed villages overlooking the volcanic caldera.',
            'highlights' => ['Sunset catamaran cruise', 'Oia cliffside dining'],
            'is_featured' => true,
            'is_published' => true,
        ]);

        $category = TourCategory::create([
            'name' => 'Honeymoons',
            'slug' => 'honeymoons',
            'icon' => 'heart',
            'short_description' => 'Romantic escapes tailored for two.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        $tour = Tour::create([
            'destination_id' => $destination->id,
            'tour_category_id' => $category->id,
            'title' => 'Aegean Cliffside Romance',
            'slug' => 'aegean-cliffside-romance',
            'country' => 'Greece',
            'short_description' => 'Seven nights of private caldera views.',
            'description' => "## Highlights\nPrivate yacht day and boutique cave suite.",
            'price' => 3200,
            'discount_price' => 2850,
            'currency' => 'USD',
            'duration' => '8 Days / 7 Nights',
            'days' => 8,
            'nights' => 7,
            'inclusions' => ['5-star cave suite', 'Private airport transfers'],
            'exclusions' => ['International airfare'],
            'faqs' => [['question' => 'Are transfers private?', 'answer' => 'Yes, door-to-door chauffeur transfers are included.']],
            'is_featured' => true,
            'is_published' => true,
        ]);

        TourItinerary::create([
            'tour_id' => $tour->id,
            'day_number' => 1,
            'title' => 'Arrival in Santorini',
            'description' => 'Meet-and-assist arrival and private transfer to Oia.',
            'meals' => 'Welcome Dinner',
            'overnight' => 'Oia Cliff Suites',
        ]);

        TourDeparture::create([
            'tour_id' => $tour->id,
            'departs_on' => now()->addMonths(2)->toDateString(),
            'returns_on' => now()->addMonths(2)->addDays(7)->toDateString(),
            'price' => 2850,
            'seats' => 8,
            'status' => 'open',
        ]);

        $visa = VisaService::create([
            'title' => 'Schengen Tourist Visa Assistance',
            'slug' => 'schengen-tourist-visa-assistance',
            'country' => 'Schengen Europe',
            'category' => 'Tourist Visa',
            'short_description' => 'Advisory and document review for Schengen states.',
            'requirements' => ['Valid international passport'],
            'documents' => ['6 months bank statement'],
            'is_uae_deal' => false,
            'is_published' => true,
        ]);

        $uaeVisa = VisaService::create([
            'title' => 'UAE Visit Visa',
            'slug' => 'uae-visit-visa',
            'country' => 'United Arab Emirates',
            'category' => 'Visit Visa',
            'short_description' => 'UAE short-stay visit visa assistance.',
            'is_uae_deal' => true,
            'is_published' => true,
        ]);

        $transfer = PrivateTransfer::create([
            'title' => 'Executive Chauffeur Sedan',
            'slug' => 'executive-chauffeur-sedan',
            'vehicle_type' => 'Executive Sedan',
            'passenger_capacity' => 3,
            'luggage_capacity' => 3,
            'locations' => ['Lagos (LOS)', 'Dubai (DXB)'],
            'is_published' => true,
        ]);

        $blogCat = BlogCategory::create(['name' => 'Destination Guides', 'slug' => 'destination-guides']);
        $tag = BlogTag::create(['name' => 'Islands', 'slug' => 'islands']);
        $post = BlogPost::create([
            'blog_category_id' => $blogCat->id,
            'title' => 'Planning Your First Greek Island Voyage',
            'slug' => 'planning-your-first-greek-island-voyage',
            'excerpt' => 'When to go and how to combine Santorini with Naxos.',
            'content' => 'Detailed travel guide content for Greek islands.',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'is_featured' => true,
        ]);
        $post->tags()->sync([$tag->id]);

        Stat::create(['label' => 'Destinations Explored', 'value' => 205, 'icon' => 'globe', 'is_visible' => true]);
        Testimonial::create(['name' => 'Demo Traveller', 'location' => 'Lagos', 'quote' => 'Seamless planning.', 'is_demo' => true, 'is_published' => true]);
        Gallery::create(['title' => 'Oia Sunset', 'album' => 'European Classics', 'image' => '/images/placeholder.svg', 'is_published' => true]);
        Page::create(['slug' => 'privacy-policy', 'title' => 'Privacy Policy', 'type' => 'legal', 'content' => 'Privacy policy body.', 'is_published' => true]);

        return compact('region', 'destination', 'category', 'tour', 'visa', 'uaeVisa', 'transfer', 'blogCat', 'tag', 'post');
    }

    public function test_all_public_pages_load_successfully(): void
    {
        $data = $this->seedSampleCatalog();

        $urls = [
            route('home'),
            route('about'),
            route('contact'),
            route('tours.index'),
            route('tours.show', $data['tour']),
            route('experiences.show', $data['category']),
            route('destinations.index'),
            route('regions.show', $data['region']),
            route('destinations.show', $data['destination']),
            route('visa.index'),
            route('uae-visa.index'),
            route('visa.show', $data['visa']),
            route('transfers.index'),
            route('transfers.show', $data['transfer']),
            route('flights.index'),
            route('medical.index'),
            route('blog.index'),
            route('blog.category', $data['blogCat']),
            route('blog.tag', $data['tag']),
            route('blog.show', $data['post']),
            route('gallery'),
            route('search', ['q' => 'Santorini']),
            route('legal.privacy-policy'),
            route('legal.visa-disclaimer'),
            route('sitemap'),
            route('robots'),
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
        }
    }

    public function test_unpublished_tours_and_future_blog_posts_are_hidden_from_visitors(): void
    {
        $unpublishedTour = Tour::create([
            'title' => 'Draft Safari',
            'slug' => 'draft-safari',
            'is_published' => false,
        ]);

        $scheduledPost = BlogPost::create([
            'title' => 'Future Guide',
            'slug' => 'future-guide',
            'status' => 'published',
            'published_at' => now()->addWeek(),
        ]);

        $this->get(route('tours.show', $unpublishedTour))->assertNotFound();
        $this->get(route('blog.show', $scheduledPost))->assertNotFound();
    }

    public function test_tour_filtering_and_whatsapp_contextual_link_generation(): void
    {
        $data = $this->seedSampleCatalog();

        Tour::create([
            'title' => 'Canadian Rockies Expedition',
            'slug' => 'canadian-rockies-expedition',
            'country' => 'Canada',
            'price' => 5600,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $this->get(route('tours.index', ['where' => 'Greece', 'price_max' => 3000]))
            ->assertOk()
            ->assertSee('Aegean Cliffside Romance')
            ->assertDontSee('Canadian Rockies Expedition');

        $message = wa()->tour($data['tour']);
        $this->assertStringContainsString('Tour: Aegean Cliffside Romance', $message);
        $this->assertStringContainsString('Destination: Santorini', $message);
        $this->assertStringContainsString('Price: $2,850', $message);
        $this->assertStringContainsString('Duration: 8 Days / 7 Nights', $message);

        $link = wa()->link($message);
        $this->assertStringStartsWith('https://wa.me/2347014441488?text=', $link);
    }

    public function test_all_public_enquiry_forms_persist_and_send_notifications(): void
    {
        Mail::fake();
        $data = $this->seedSampleCatalog();

        // 1. Tour booking enquiry
        $this->post(route('tours.enquire', $data['tour']), [
            'name' => 'Chioma Nwosu',
            'email' => 'chioma@example.com',
            'phone' => '+2348012345678',
            'travel_date' => now()->addMonth()->toDateString(),
            'travellers' => 2,
            'message' => 'Honeymoon suite preference',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('enquiries', [
            'type' => 'tour',
            'tour_id' => $data['tour']->id,
            'email' => 'chioma@example.com',
        ]);

        // 2. Visa enquiry
        $this->post(route('visa.enquire'), [
            'visa_service_id' => $data['visa']->id,
            'full_name' => 'Tunde Bakare',
            'email' => 'tunde@example.com',
            'phone' => '+2348098765432',
            'nationality' => 'Nigerian',
            'country_of_residence' => 'Nigeria',
            'destination_country' => 'Greece',
            'visa_category' => 'Tourist Visa',
            'travel_date' => now()->addMonths(2)->toDateString(),
            'additional_info' => 'Travelling with spouse',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('visa_enquiries', [
            'email' => 'tunde@example.com',
            'destination_country' => 'Greece',
        ]);

        // 3. Flight booking enquiry
        $this->post(route('flights.send'), [
            'trip_type' => 'return',
            'departure_airport' => 'Lagos (LOS)',
            'destination_airport' => 'London Heathrow (LHR)',
            'departure_date' => '2027-04-10',
            'return_date' => '2027-04-20',
            'adults' => 2,
            'children' => 1,
            'infants' => 0,
            'full_name' => 'Ibrahim Musa',
            'email' => 'ibrahim@example.com',
            'phone' => '+2348023456789',
            'notes' => 'Business class preferred',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('flight_enquiries', [
            'email' => 'ibrahim@example.com',
            'destination_airport' => 'London Heathrow (LHR)',
        ]);

        // 4. Medical tourism enquiry
        $this->post(route('medical.send'), [
            'full_name' => 'Ngozi Eze',
            'email' => 'ngozi@example.com',
            'phone' => '+2348033334444',
            'country_of_residence' => 'Nigeria',
            'preferred_destination' => 'UAE',
            'treatment_type' => 'Executive Health Screening',
            'consent' => '1',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('medical_enquiries', [
            'email' => 'ngozi@example.com',
            'treatment_type' => 'Executive Health Screening',
        ]);

        // 5. Contact form
        $this->post(route('contact.send'), [
            'first_name' => 'Kemi',
            'last_name' => 'Adebayo',
            'phone' => '+2348055556666',
            'email' => 'kemi@example.com',
            'subject' => 'Corporate MICE Retreat',
            'message' => 'We are planning a 35-person leadership retreat.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'kemi@example.com',
            'subject' => 'Corporate MICE Retreat',
        ]);

        // 6. Newsletter subscription
        $this->post(route('newsletter.subscribe'), [
            'email' => 'subscriber@example.com',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'subscriber@example.com',
            'is_active' => true,
        ]);

        Mail::assertSent(NewSubmissionNotification::class, 5);
    }

    public function test_company_settings_dynamically_update_public_frontend(): void
    {
        Setting::set('phone_primary', '+234 900 111 2233');
        Setting::set('hero_heading', 'Discover Iconic Journeys Today.');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('+234 900 111 2233')
            ->assertSee('Discover Iconic Journeys Today.');
    }

    public function test_cpanel_storage_fallback_route_and_host_relative_media_url(): void
    {
        \Illuminate\Support\Facades\Storage::disk('public')->put('seed/test-cpanel.webp', 'webp-bytes');

        $this->get('/media/seed/test-cpanel.webp')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/webp');
        $this->get('/storage/seed/test-cpanel.webp')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/webp');

        // Legacy 24-char hash resolves cleanly via legacy_media_map.json
        if (is_file(public_path('media/seed/iceland.webp'))) {
            $this->get('/media/seed/01crrv2q5n1jcsolfnpuy67i.webp')
                ->assertOk()
                ->assertHeader('Content-Type', 'image/webp');
            $this->get('/media/seed/01crrv2q5n1jcsolfnpuy67i-480.webp')
                ->assertOk()
                ->assertHeader('Content-Type', 'image/webp');
        }

        // Subdirectory request simulation: verify path resolution, data-base, Vite, logo, and media_url()
        $subReq = \Illuminate\Http\Request::createFromBase(new \Symfony\Component\HttpFoundation\Request([], [], [], [], [], [
            'REQUEST_METHOD' => 'GET',
            'REQUEST_URI' => '/borderless/',
            'SCRIPT_NAME' => '/borderless/index.php',
            'PHP_SELF' => '/borderless/index.php',
            'SCRIPT_FILENAME' => public_path('index.php'),
            'HTTP_HOST' => 'example.com',
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTPS' => 'on',
            'SERVER_PORT' => 443,
        ]));
        $kernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);
        $subRes = $kernel->handle($subReq);
        $kernel->terminate($subReq, $subRes);

        $this->assertSame(200, $subRes->getStatusCode());
        $subHtml = (string) $subRes->getContent();
        $this->assertStringContainsString('data-base="/borderless"', $subHtml);
        $this->assertStringContainsString('/borderless/build/assets/', $subHtml);
        $this->assertStringContainsString('/borderless/images/logo-mark.svg', $subHtml);
        $this->assertSame('/borderless/media/seed/iceland.webp', media_url('seed/iceland.webp'));

        // Security: traversal and hidden/internal files rejected
        $this->get('/media/seed/../.env')->assertNotFound();
        $this->get('/media/seed/_manifest.json')->assertNotFound();

        \Illuminate\Support\Facades\Storage::disk('public')->delete('seed/test-cpanel.webp');
    }
}

