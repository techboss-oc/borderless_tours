<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\Destination;
use App\Models\Gallery;
use App\Models\PrivateTransfer;
use App\Models\Region;
use App\Models\Stat;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourDeparture;
use App\Models\TourImage;
use App\Models\TourItinerary;
use App\Models\User;
use App\Models\VisaService;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ContentSeeder extends Seeder
{
    protected ImageService $imageService;

    /** @var array<string, string> */
    protected array $manifest = [];

    protected string $manifestPath = 'seed/_manifest.json';

    public function run(): void
    {
        $this->imageService = app(ImageService::class);
        $this->loadManifest();

        $categories = $this->seedTourCategories();
        $regions = $this->seedRegions();
        $destinations = $this->seedDestinations($regions);
        $this->seedTours($destinations, $categories);
        $this->seedVisaServices();
        $this->seedPrivateTransfers();
        $this->seedBlog();
        $this->seedSiteExtras();
    }

    protected function loadManifest(): void
    {
        $disk = Storage::disk('public');
        if ($disk->exists($this->manifestPath)) {
            $decoded = json_decode((string) $disk->get($this->manifestPath), true);
            if (is_array($decoded)) {
                $this->manifest = $decoded;
            }
        }
    }

    protected function seedImage(string $filename, string $folder = 'seed'): string
    {
        $disk = Storage::disk('public');
        $slug = \Illuminate\Support\Str::slug(pathinfo($filename, PATHINFO_FILENAME));
        $dir = trim($folder, '/');

        foreach (['webp', 'jpg'] as $ext) {
            $candidate = "{$dir}/{$slug}.{$ext}";
            if ($disk->exists($candidate) && is_file(public_path('media/'.$candidate))) {
                $variantsExist = true;
                foreach (ImageService::WIDTHS as $width) {
                    $variant = ImageService::variant($candidate, $width);
                    if (! $disk->exists($variant) || ! is_file(public_path('media/'.$variant))) {
                        $variantsExist = false;
                        break;
                    }
                }
                if ($variantsExist) {
                    $this->manifest[$filename] = $candidate;

                    return $candidate;
                }
            }
        }

        $sourcePath = database_path("seeders/images/{$filename}");
        if (! is_file($sourcePath)) {
            throw new RuntimeException("Missing seed image file: {$sourcePath}");
        }

        $storedPath = $this->imageService->storeFromPath($sourcePath, $dir, null, $slug);
        $this->manifest[$filename] = $storedPath;
        $disk->put($this->manifestPath, json_encode($this->manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $storedPath;
    }

    /**
     * @return array<string, TourCategory>
     */
    protected function seedTourCategories(): array
    {
        $items = [
            [
                'slug' => 'destination-weddings',
                'name' => 'Destination Weddings',
                'icon' => 'heart',
                'image' => 'wedding-chairs.jpg',
                'short_description' => 'Intimate cliffside vows, beachfront ceremonies, and multi-day wedding celebrations orchestrated seamlessly for couples and their guests.',
                'description' => 'From Aegean caldera terraces in Santorini to private Indian Ocean sandbanks and heritage chateaux in Europe, Borderless Priority Tours coordinates every travel detail of your destination wedding—guest flight blocks, visa advisory for travelling family members, group rooming allocations, private airport transfers, and bespoke pre- and post-wedding excursions.',
                'seo_title' => 'Destination Weddings & Guest Travel Coordination | Borderless Priority Tours',
                'seo_description' => 'Plan a seamless destination wedding abroad with Borderless Priority Tours—venue scouting support, guest group flights, visa assistance, and luxury hospitality.',
            ],
            [
                'slug' => 'honeymoons',
                'name' => 'Honeymoons',
                'icon' => 'gem',
                'image' => 'maldives-villa.jpg',
                'short_description' => 'Secluded overwater sanctuaries, candlelit private dining, and romantic twin-centre escapes crafted exclusively for newlyweds.',
                'description' => 'Begin married life with an unhurried journey tailored around privacy, romance, and effortless transitions. Whether you dream of waking above turquoise lagoons in the Maldives, combining a Serengeti bush camp with Zanzibar, or strolling hand-in-hand along the Seine and French Riviera, our honeymoon specialists arrange VIP resort privileges, couples spa rituals, and private transfers.',
                'seo_title' => 'Luxury Honeymoon Packages & Romantic Escapes | Borderless Priority Tours',
                'seo_description' => 'Discover bespoke honeymoon packages from Nigeria to the Maldives, Santorini, Paris, Zanzibar, Bali, and Seychelles with VIP newlywed perks.',
            ],
            [
                'slug' => 'group-getaways',
                'name' => 'Group Getaways',
                'icon' => 'users',
                'image' => 'friends.jpg',
                'short_description' => 'Milestone birthdays, alumni reunions, social clubs, and curated friend-group adventures with dedicated private logistics.',
                'description' => 'Travelling together should feel joyful rather than logistically exhausting. We design cohesive group itineraries for milestone birthdays, bridal squads, alumni networks, and private clubs—handling coordinated flights, interconnecting villas or boutique hotel wings, private coaches, group dining reservations, and flexible payment schedules.',
                'seo_title' => 'Private Group Getaways & Milestone Trips | Borderless Priority Tours',
                'seo_description' => 'Celebrate birthdays, reunions, and group holidays worldwide with coordinated flights, visa guidance, private villas, and curated group excursions.',
            ],
            [
                'slug' => 'family-vacations',
                'name' => 'Family Vacations',
                'icon' => 'sun',
                'image' => 'family.jpg',
                'short_description' => 'Thoughtfully paced multi-generational holidays balancing kid-friendly wonder, cultural discovery, and restful downtime for parents.',
                'description' => 'Our family vacation itineraries are engineered around school holiday calendars, comfortable flight connections, spacious family suites, and experiences every generation will cherish—from Dubai theme parks and desert safaris to Orlando, London, Cape Town coastlines, and Mediterranean cruises.',
                'seo_title' => 'Family Vacation Packages & School Holiday Trips | Borderless Priority Tours',
                'seo_description' => 'Stress-free international family holidays with spacious suites, child-friendly excursions, family visa advisory, and private airport transfers.',
            ],
            [
                'slug' => 'mice',
                'name' => 'MICE (Meetings, Incentives, Conferences & Exhibitions)',
                'icon' => 'briefcase',
                'image' => 'conference.jpg',
                'short_description' => 'End-to-end corporate retreats, executive board summits, incentive reward trips, and international trade delegation logistics.',
                'description' => 'Borderless Priority Tours partners with corporate boards, professional associations, and multinational teams to deliver high-impact MICE programmes across Dubai, Kigali, Cape Town, London, Doha, Toronto, and Singapore. We manage conference venue sourcing, AV-ready meeting spaces, delegate flight manifests, protocol airport meet-and-assist, gala dinners, and team-building excursions.',
                'seo_title' => 'MICE & Corporate Delegation Travel Management | Borderless Priority Tours',
                'seo_description' => 'Executive retreats, corporate incentive travel, international conferences, and delegation logistics managed end-to-end by Borderless Priority Tours.',
            ],
            [
                'slug' => 'fixed-departure-tours',
                'name' => 'Fixed Departure Tours',
                'icon' => 'calendar-check',
                'image' => 'cruise-ship.jpg',
                'short_description' => 'Scheduled small-group departures on prime seasonal dates with locked-in hotel allocations, expert tour leaders, and instant camaraderie.',
                'description' => 'Join like-minded travellers on our calendar of scheduled seasonal departures—timed for peak phenomena such as the Northern Lights in Iceland, summer glacier lakes in the Canadian Rockies, festive Dubai shopping seasons, and Mediterranean cruise-and-stay voyages. Enjoy group value without sacrificing boutique hospitality.',
                'seo_title' => 'Scheduled Fixed Departure Group Tours | Borderless Priority Tours',
                'seo_description' => 'Reserve seats on upcoming 2027 fixed departure holiday packages featuring curated hotels, guided sightseeing, and transparent per-person pricing.',
            ],
            [
                'slug' => 'luxury-travel',
                'name' => 'Luxury Travel',
                'icon' => 'crown',
                'image' => 'resort-pool.jpg',
                'short_description' => 'Five-star flagship hotels, private aviation & yacht charters, bush-plane safaris, and discreet concierge access worldwide.',
                'description' => 'For discerning travellers seeking uncompromising comfort, privacy, and insider access, our Luxury Travel desk curates bespoke journeys anchored by architectural icons, Michelin-starred gastronomy, private safari concessions, fast-track airport protocol, and dedicated English-speaking private guides.',
                'seo_title' => 'Bespoke Luxury Travel & VIP Concierge Journeys | Borderless Priority Tours',
                'seo_description' => 'Experience ultra-luxury resorts, private safaris, chauffeur-driven European grand tours, and VIP protocol travel curated by Borderless Priority Tours.',
            ],
            [
                'slug' => 'medical-tourism',
                'name' => 'Medical Tourism',
                'icon' => 'heart-pulse',
                'image' => 'medical-reception.jpg',
                'short_description' => 'Compassionate medical travel coordination connecting patients and families with accredited international hospitals and serene recovery stays.',
                'description' => 'Through Borderless Priority Care, we support patients and accompanying relatives travelling for executive health screenings, specialist consultations, diagnostics, orthopaedic, cardiac, fertility, and wellness programmes across the UAE, India, Turkey, the UK, Germany, and Egypt—coordinating medical visa files, hospital introductions, wheelchair-accessible transfers, and quiet recovery apartments.',
                'seo_title' => 'Medical Tourism & Executive Health Travel | Borderless Priority Care',
                'seo_description' => 'Compassionate medical travel logistics, international hospital coordination, medical visa advisory, and recovery accommodation for patients and families.',
            ],
        ];

        $result = [];
        foreach ($items as $idx => $item) {
            $category = TourCategory::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'icon' => $item['icon'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'image' => $this->seedImage($item['image']),
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => $idx + 1,
                    'seo_title' => $item['seo_title'],
                    'seo_description' => $item['seo_description'],
                ]
            );
            $result[$item['slug']] = $category;
        }

        return $result;
    }

    /**
     * @return array<string, Region>
     */
    protected function seedRegions(): array
    {
        $items = [
            [
                'slug' => 'undiscovered-destinations',
                'name' => 'Undiscovered Destinations',
                'tagline' => 'Remote horizons, volcanic wonders, and storied crossroads beyond the conventional tourist map.',
                'description' => 'Venture where few travellers linger—from geothermal lagoons beneath Iceland\'s dancing aurora to Georgia\'s ancient Caucasus wine valleys and unspoilt archipelagos where stillness and authenticity define luxury.',
                'image' => 'tbilisi.jpg',
            ],
            [
                'slug' => 'europe',
                'name' => 'Europe',
                'tagline' => 'Timeless boulevards, sun-bleached Mediterranean islands, alpine peaks, and centuries of art and gastronomy.',
                'description' => 'Explore Europe through private gallery mornings in Paris, cliffside sunsets over the Aegean in Santorini, Venetian canal palazzos, Swiss alpine trains, and coastal Riviera retreats tailored to every season.',
                'image' => 'venice.jpg',
            ],
            [
                'slug' => 'united-states',
                'name' => 'United States',
                'tagline' => 'Iconic skylines, red-rock desert canyons, world-famous entertainment capitals, and coast-to-coast grandeur.',
                'description' => 'From Manhattan penthouses, Broadway evenings, and flagship shopping avenues to private helicopter flights over the Grand Canyon and scenic Southwest desert lodges, experience America at its boldest.',
                'image' => 'new-york.jpg',
            ],
            [
                'slug' => 'canada',
                'name' => 'Canada',
                'tagline' => 'Turquoise glacier lakes, soaring Rocky Mountain peaks, cosmopolitan waterfronts, and warm northern hospitality.',
                'description' => 'Discover emerald alpine waters in Banff and Lake Louise, glass-domed rail journeys across the Continental Divide, vibrant multicultural dining in Toronto, and thunderous vistas at Niagara Falls.',
                'image' => 'lake-louise.jpg',
            ],
            [
                'slug' => 'south-and-central-america',
                'name' => 'South and Central America',
                'tagline' => 'Lost Andean citadels, rhythmic Atlantic bays, lush rainforest canopies, and vibrant culinary heritage.',
                'description' => 'Journey through Peru\'s Sacred Valley aboard luxury panoramic trains to Machu Picchu, unwind along Brazil\'s dramatic granite-framed beaches in Rio de Janeiro, and savour Latin America\'s soulful warmth.',
                'image' => 'machu-picchu.jpg',
            ],
            [
                'slug' => 'asia',
                'name' => 'Asia',
                'tagline' => 'Overwater coral sanctuaries, futuristic Arabian skylines, serene Zen gardens, and legendary hospitality.',
                'description' => 'Spanning the private coral atolls of the Maldives, the architectural marvels of Dubai and the Arabian Gulf, Kyoto\'s bamboo groves, and Bali\'s highland sanctuaries, Asia blends ultra-modern luxury with ancient grace.',
                'image' => 'kyoto.jpg',
            ],
            [
                'slug' => 'africa',
                'name' => 'Africa',
                'tagline' => 'Endless savannah migrations, spice-scented Indian Ocean islands, dramatic capes, and regal heritage.',
                'description' => 'Witness the Great Migration thundering across the Serengeti, toast sunset from Table Mountain and Franschhoek vineyards, wander Marrakech riads, and unwind along Zanzibar\'s powder-white coral shores.',
                'image' => 'safari-sunset.jpg',
            ],
            [
                'slug' => 'australia-and-new-zealand',
                'name' => 'Australia and New Zealand',
                'tagline' => 'Living coral reefs, sail-crowned harbours, dramatic glacial fjords, and Southern Hemisphere adventure.',
                'description' => 'Pair private yachting on Sydney Harbour and Outer Great Barrier Reef marine expeditions with New Zealand\'s cinematic Southern Alps, geothermal valleys, and boutique vineyard lodges.',
                'image' => 'sydney.jpg',
            ],
        ];

        $result = [];
        foreach ($items as $idx => $item) {
            $region = Region::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'tagline' => $item['tagline'],
                    'description' => $item['description'],
                    'image' => $this->seedImage($item['image']),
                    'sort_order' => $idx + 1,
                    'is_published' => true,
                    'seo_title' => $item['name'].' Holidays & Tour Packages | Borderless Priority Tours',
                    'seo_description' => $item['tagline'].' Explore curated destinations and luxury packages in '.$item['name'].' with Borderless Priority Tours.',
                ]
            );
            $result[$item['slug']] = $region;
        }

        return $result;
    }

    /**
     * @param  array<string, Region>  $regions
     * @return array<string, Destination>
     */
    protected function seedDestinations(array $regions): array
    {
        $items = [
            // 1. Undiscovered Destinations (2)
            [
                'slug' => 'iceland-and-northern-lights',
                'region' => 'undiscovered-destinations',
                'name' => 'Iceland & Northern Lights',
                'country' => 'Iceland',
                'tagline' => 'Fire, glacial ice, mineral geothermal lagoons, and emerald ribbons across the Arctic night sky.',
                'short_description' => 'Experience Reykjavik\'s Nordic design scene, black-sand volcanic coasts, thundering Golden Circle geysers, and private Super-Jeep hunts for the Aurora Borealis.',
                'image' => 'iceland.jpg',
                'gallery' => ['aurora.jpg', 'mountains.jpg', 'spa.jpg'],
                'best_time' => 'September to March (Northern Lights) & June to August (Midnight Sun)',
                'is_featured' => true,
                'highlights' => [
                    'Private Super-Jeep Aurora Borealis expeditions far from city light pollution',
                    'VIP Silica & Retreat Lagoon geothermal mineral spa immersion',
                    'Golden Circle wonders: Thingvellir tectonic rift, Strokkur geyser & Gullfoss waterfall',
                    'South Coast black-sand beaches of Reynisfjara and glacier lagoon zodiac cruising',
                    'Nordic tasting-menu dining in boutique Reykjavik harbour restaurants',
                ],
                'description' => <<<'MD'
## Where Earth Is Still Being Forged

Few places on Earth feel as elemental and otherworldly as **Iceland**. Positioned atop the Mid-Atlantic Ridge where North American and Eurasian tectonic plates drift apart, this North Atlantic island rewards travellers with steaming lava fields, sapphire ice caves, thunderous waterfalls, and astonishingly warm Nordic hospitality.

### Why Travel With Borderless Priority Tours
Navigating Arctic weather windows and remote highland tracks demands seasoned local coordination. Our Iceland itineraries pair design-led boutique hotels in Reykjavik and the South Coast with private 4x4 Super-Jeep driver-guides who monitor cloud-cover forecasts in real time to maximise your **Northern Lights** sightings.

### Signature Experiences
- **Geothermal Wellness:** Soak in mineral-rich volcanic waters surrounded by moss-draped lava fields with private changing suites and skincare rituals.
- **Glaciers & Volcanic Coasts:** Walk beside crystalline icebergs at Jökulsárlón Diamond Beach and admire basalt sea stacks along Vik's dramatic shoreline.
- **Schengen Visa Advisory:** Our Lagos visa desk assists Nigerian and West African travellers with complete Iceland/Schengen documentation and winter packing checklists.
MD,
            ],
            [
                'slug' => 'tbilisi-and-caucasus',
                'region' => 'undiscovered-destinations',
                'name' => 'Tbilisi & The Caucasus',
                'country' => 'Georgia',
                'tagline' => 'Carved wooden balconies, 8,000-year-old qvevri wine cellars, and snow-Crowned Caucasus peaks.',
                'short_description' => 'Discover Old Tbilisi\'s sulphur bathhouses, Kakheti\'s boutique vineyard estates, and dramatic alpine highways ascending toward Mount Kazbek.',
                'image' => 'tbilisi.jpg',
                'gallery' => ['mountains.jpg', 'dining.jpg', 'luxury-lodge.jpg'],
                'best_time' => 'May to October (Vineyards & Mountains) & December to February (Alpine Snow)',
                'is_featured' => false,
                'highlights' => [
                    'Walking tours of Old Tbilisi, Narikala Fortress, and historic Abanotubani sulphur baths',
                    'Private qvevri clay-vessel wine tastings and supra feasts in Kakheti Valley',
                    'Scenic Georgian Military Highway excursion to Gergeti Trinity Church beneath Mount Kazbek',
                    'Design-forward boutique hotels in restored 19th-century avenues',
                    'UNESCO-listed ancient capital of Mtskheta and Jvari Monastery',
                ],
                'description' => <<<'MD'
## At the Crossroads of Europe and Asia

Nestled between the Greater Caucasus mountain wall and the Black Sea, **Georgia** is one of travel's most rewarding revelations. Its capital, **Tbilisi**, layers medieval stone churches, Persian-inspired domed bathhouses, pastel carved balconies, and contemporary culinary creativity along the banks of the Mtkvari River.

### Effortless Discovery & Warm Hospitality
In Georgian tradition, every guest is considered a gift—expressed through the legendary *supra* table overflowing with artisanal cheeses, walnut-spiced dishes, freshly baked puri bread, and amber wines fermented in underground clay *qvevri* vessels.

### Beyond the Capital
Within two hours of Tbilisi, our private chauffeurs take you either east into the rolling vineyard estates of **Kakheti** or north into the soaring alpine air of **Stepantsminda (Kazbegi)**, where the 14th-century Gergeti Trinity Church stands silhouetted against 5,054-metre Mount Kazbek.
MD,
            ],

            // 2. Europe (2)
            [
                'slug' => 'santorini-and-cyclades',
                'region' => 'europe',
                'name' => 'Santorini & The Cyclades',
                'country' => 'Greece',
                'tagline' => 'Whitewashed caldera suites, cobalt domes, private catamaran sunsets, and Aegean island glamour.',
                'short_description' => 'Perched high above a flooded volcanic caldera, Santorini captivates honeymooners, wedding parties, and sun-seekers with cliffside plunge pools and radiant sunsets.',
                'image' => 'santorini.jpg',
                'gallery' => ['greece-steps.jpg', 'wedding-table.jpg', 'cruise-port.jpg'],
                'best_time' => 'April to October (May, June & September offer ideal warmth and serenity)',
                'is_featured' => true,
                'highlights' => [
                    'Cave-style luxury suites in Oia and Imerovigli with heated caldera plunge pools',
                    'Private sunset catamaran cruise with Aegean seafood barbecue on board',
                    'Volcanic Assyrtiko vineyard tastings at cliffside estate wineries',
                    'Bespoke destination wedding & vow-renewal terraces overlooking the sea',
                    'Easy high-speed ferry or helicopter hops to Mykonos, Paros, or Crete',
                ],
                'description' => <<<'MD'
## The Jewel of the Aegean

Few vistas in the world rival the first glimpse of **Santorini's** crescent-shaped caldera—where sugar-cube villages cling to striated volcanic cliffs three hundred metres above a sapphire sea. Whether you are exchanging vows on a sun-drenched terrace in Imerovigli or celebrating an anniversary in Oia, the Cyclades deliver effortless Mediterranean theatre.

### Curated Aegean Living
Borderless Priority Tours selects boutique cliffside properties prized for privacy, panoramic sightlines, and attentive concierge teams. Away from midday crowds, we arrange private morning photography walks through Pyrgos and Megalochori, volcanic wine pairings at sunset, and private yacht charters around the hot springs and Red Beach.

### Island-Hopping Extensions
Pair Santorini seamlessly with cosmopolitan **Athens**, vibrant **Mykonos**, or a multi-port Greek Isles luxury cruise for a complete Aegean odyssey.
MD,
            ],
            [
                'slug' => 'paris-and-cote-dazur',
                'region' => 'europe',
                'name' => 'Paris & Côte d\'Azur',
                'country' => 'France',
                'tagline' => 'Haussmannian elegance, haute couture avenues, Michelin gastronomy, and sun-kissed Riviera bays.',
                'short_description' => 'Combine Parisian palace hotels, private Louvre walk-throughs, and Seine evening cruises with high-speed TGV glamour down to Nice, Cannes, Eze, and Monaco.',
                'image' => 'paris.jpg',
                'gallery' => ['paris-bridge.jpg', 'dining.jpg', 'wedding-rings.jpg'],
                'best_time' => 'April to October (Spring blossoms, Riviera summer & Champagne harvest)',
                'is_featured' => true,
                'highlights' => [
                    'Private after-hours or skip-the-line curator tours of the Louvre and Musée d\'Orsay',
                    'Champagne dinner cruise past illuminated bridges and the Eiffel Tower',
                    'Personal shopping appointments along Avenue Montaigne and Place Vendôme',
                    'First-class TGV journey to the French Riviera: Nice, Antibes, Eze & Monte Carlo',
                    'Private day excursion to the Palace of Versailles or Reims Champagne houses',
                ],
                'description' => <<<'MD'
## From the City of Light to the Mediterranean Riviera

France remains the gold standard of refined European travel. Begin in **Paris**, where gilded domes, riverside bookstalls, patisserie terraces, and grand couture houses invite unhurried exploration. Continue south to the **Côte d'Azur**, where Belle Époque promenades meet cliffside perfumeries in Èze and superyacht marinas in Antibes and Monaco.

### Tailored Around Your Tastes
Whether you are travelling as a couple, a fashion-loving family, or an executive delegation, our France specialists secure connecting palace suites, private English-speaking art historians, halal or kosher fine-dining reservations on request, and discreet Mercedes-Benz chauffeur service throughout your stay.
MD,
            ],

            // 3. United States (2)
            [
                'slug' => 'new-york-city',
                'region' => 'united-states',
                'name' => 'New York City',
                'country' => 'United States',
                'tagline' => 'Soaring Midtown spires, Broadway curtains, Fifth Avenue icons, and electric cultural energy.',
                'short_description' => 'Experience Manhattan in first-class comfort—Central Park park-view hotels, VIP Broadway seating, private architectural harbour cruises, and world-class museum access.',
                'image' => 'new-york.jpg',
                'gallery' => ['chauffeur.jpg', 'dining.jpg', 'hotel-pool.jpg'],
                'best_time' => 'April to June & September to December (Autumn foliage & festive holiday lights)',
                'is_featured' => false,
                'highlights' => [
                    'Central Park and Midtown luxury stays steps from Fifth Avenue and Madison Avenue',
                    'House-seat Broadway theatre tickets and private Lincoln Center evenings',
                    'Summit One Vanderbilt or Top of the Rock sunset skyline access',
                    'Private harbour yacht charter past the Statue of Liberty and Brooklyn Bridge',
                    'Curated neighbourhood culinary walks through SoHo, Tribeca, and Greenwich Village',
                ],
                'description' => <<<'MD'
## The Capital of Ambition, Culture & Style

**New York City** rewards both first-time visitors and seasoned frequent flyers with constant reinvention. Within a single day, you can enjoy breakfast overlooking Central Park, browse masterpieces at the Metropolitan Museum of Art, shop flagship Fifth Avenue ateliers, and dine forty storeys above the Hudson before a Broadway curtain rises.

### Seamless VIP Ground Logistics
From tarmac-to-town private SUV airport transfers out of JFK or Newark to timed observatory passes and hard-to-book restaurant tables, Borderless Priority Tours removes every friction point so you experience Manhattan effortlessly.
MD,
            ],
            [
                'slug' => 'grand-canyon-and-southwest',
                'region' => 'united-states',
                'name' => 'Grand Canyon & American Southwest',
                'country' => 'United States',
                'tagline' => 'Monumental crimson gorges, sculpted sandstone slot canyons, and starlit desert sanctuaries.',
                'short_description' => 'Discover Arizona, Utah, and Nevada in elevated comfort—helicopter flights into the Grand Canyon, Sedona red-rock spas, Antelope Canyon light beams, and desert resort luxury.',
                'image' => 'grand-canyon.jpg',
                'gallery' => ['us-roadtrip.jpg', 'campervan.jpg', 'offroad.jpg'],
                'best_time' => 'March to May & September to November (Crisp canyon air and golden desert light)',
                'is_featured' => false,
                'highlights' => [
                    'Private helicopter flight over the Grand Canyon rim and Colorado River',
                    'Navajo-guided exploration of Upper or Lower Antelope Canyon sandstone waves',
                    'Red-rock wellness retreats and sunset 4x4 tours in Sedona, Arizona',
                    'Horseshoe Bend overlook and Lake Powell scenic boat excursions',
                    'Optional Las Vegas luxury resort & entertainment finale',
                ],
                'description' => <<<'MD'
## America's Open-Air Cathedral of Stone

Carved over millions of years by wind and the mighty Colorado River, the **American Southwest** offers landscapes of breathtaking scale. Standing on the rim of the **Grand Canyon** at sunrise as layers of ochre, terracotta, and violet ignite across a mile-deep chasm is one of travel's defining moments.

### Elevated Desert Adventure
Rather than exhausting bus loops, we craft private SUV-driven journeys linking Las Vegas, Sedona, Page, and Monument Valley—combining luxury desert resorts, private geological guides, stargazing evenings under certified Dark Sky reserves, and aerial canyon flights.
MD,
            ],

            // 4. Canada (2)
            [
                'slug' => 'banff-and-canadian-rockies',
                'region' => 'canada',
                'name' => 'Banff & Canadian Rockies',
                'country' => 'Canada',
                'tagline' => 'Glacier-fed turquoise lakes, castle resorts in the pines, and untamed alpine grandeur.',
                'short_description' => 'Immerse yourself in Banff National Park, emerald Lake Louise, Moraine Lake, and the Icefields Parkway—staying in iconic mountain lodges surrounded by soaring peaks.',
                'image' => 'banff.jpg',
                'gallery' => ['lake-louise.jpg', 'boat-lake.jpg', 'mountains.jpg'],
                'best_time' => 'June to September (Turquoise Alpine Lakes) & December to March (Winter Wonderland)',
                'is_featured' => true,
                'highlights' => [
                    'Lakefront heritage stays at Lake Louise and Banff Springs alpine chateaux',
                    'Private sunrise access to Moraine Lake and canoeing across Lake Louise',
                    'Scenic Icefields Parkway journey to Athabasca Glacier and Columbia Icefield Skywalk',
                    'Banff Gondola summit dining overlooking six mountain ranges',
                    'Wildlife viewing along Bow Valley Parkway for elk, bighorn sheep, and bears',
                ],
                'description' => <<<'MD'
## Symphony of Peaks, Pines & Emerald Waters

Declared Canada's first national park, **Banff** and its neighbouring Rocky Mountain reserves showcase alpine scenery on an epic scale. When summer snowmelt carries fine glacial rock flour into **Lake Louise**, **Moraine Lake**, and **Peyto Lake**, the water glows an almost surreal shade of turquoise framed by spruce forests and 3,000-metre peaks.

### Seamless Canadian Rocky Logistics
With seasonal road restrictions now governing private access to Moraine Lake and high demand across summer months, our early-allocation packages secure licensed private shuttles, lakeview lodge rooms, Calgary Airport private transfers, and optional Rocky Mountaineer rail extensions to Vancouver.
MD,
            ],
            [
                'slug' => 'toronto-and-niagara',
                'region' => 'canada',
                'name' => 'Toronto & Niagara Escarpment',
                'country' => 'Canada',
                'tagline' => 'Cosmopolitan Lake Ontario skyline, thriving diaspora culture, and the thundering mist of Niagara Falls.',
                'short_description' => 'Pair Toronto\'s luxury Yorkville shopping, CN Tower vistas, and vibrant culinary districts with private winery lunches in Niagara-on-the-Lake and close-up waterfall cruises.',
                'image' => 'toronto.jpg',
                'gallery' => ['conference.jpg', 'dining.jpg', 'hotel-pool.jpg'],
                'best_time' => 'May to October (Warm waterfront days, autumn vineyards & festival season)',
                'is_featured' => false,
                'highlights' => [
                    'Five-star stays in Yorkville or downtown Toronto\'s entertainment district',
                    'Private excursion to Niagara Falls with Hornblower voyage and helicopter flyover',
                    'Icewine and farm-to-table tasting lunch in historic Niagara-on-the-Lake',
                    'CN Tower 360 dining and private harbour islands sunset sail',
                    'Ideal gateway for family visits, university tours, and executive MICE conferences',
                ],
                'description' => <<<'MD'
## Canada's Dynamic Cultural & Business Metropolis

Welcoming, diverse, and effortlessly refined, **Toronto** is a favourite North American gateway for Nigerian families, business leaders, and leisure travellers alike. Stroll Victorian cobblestone lanes in the Distillery District, browse international flagship boutiques in Yorkville, and dine across neighbourhoods celebrating over a hundred global cuisines.

### The Majesty of Niagara
Just ninety minutes south along the Niagara Peninsula, witness millions of litres of water plunging over **Horseshoe Falls**—paired with a tranquil afternoon among heritage streets and award-winning vineyards in **Niagara-on-the-Lake**.
MD,
            ],

            // 5. South and Central America (2)
            [
                'slug' => 'machu-picchu-and-cusco',
                'region' => 'south-and-central-america',
                'name' => 'Machu Picchu & Cusco',
                'country' => 'Peru',
                'tagline' => 'Cloud-wrapped Inca stone sanctuaries, panoramic Andean rail journeys, and world-leading Lima gastronomy.',
                'short_description' => 'Acclimatise gently in the Sacred Valley\'s boutique haciendas before riding panoramic luxury trains to Machu Picchu and exploring imperial Cusco and culinary Lima.',
                'image' => 'machu-picchu.jpg',
                'gallery' => ['mountains.jpg', 'luxury-lodge.jpg', 'travel-flatlay.jpg'],
                'best_time' => 'April to October (Dry Andean season with crisp blue skies)',
                'is_featured' => true,
                'highlights' => [
                    'First-class panoramic rail journey (Vistadome or Hiram Bingham) to Machu Picchu',
                    'Private archaeologist-led morning tour of the Lost Citadel of the Incas',
                    'Gentle altitude acclimatisation in luxury Sacred Valley garden haciendas',
                    'Imperial Cusco\'s San Blas artisans, Sacsayhuamán fortress, and Koricancha temple',
                    'Nikkei and contemporary Peruvian tasting menus in Lima\'s Miraflores & Barranco',
                ],
                'description' => <<<'MD'
## High in the Sacred Andes

Few bucket-list milestones carry the emotional resonance of watching morning mist lift off **Machu Picchu's** terraced granite citadel, cradled by emerald sugarloaf peaks high above the Urubamba River gorge.

### Designed for Comfort at Altitude
Our Peru itineraries are carefully sequenced: you arrive first in coastal **Lima**—home to several of the world's highest-ranked restaurants—before descending immediately from Cusco Airport into the lower, oxygen-rich **Sacred Valley** for restful acclimatisation, private textile demonstrations, and effortless timed entry permits into Machu Picchu.
MD,
            ],
            [
                'slug' => 'rio-de-janeiro',
                'region' => 'south-and-central-america',
                'name' => 'Rio de Janeiro & Emerald Coast',
                'country' => 'Brazil',
                'tagline' => 'Sculpted granite peaks rising from golden Atlantic bays, samba spirit, and lush coastal islands.',
                'short_description' => 'Savour oceanfront stays in Ipanema and Copacabana, private early-morning visits to Christ the Redeemer, Sugarloaf cable cars, and schooner escapes along the Costa Verde.',
                'image' => 'rio.jpg',
                'gallery' => ['beach-aerial.jpg', 'beach-sunrise.jpg', 'resort-pool.jpg'],
                'best_time' => 'December to March (Vibrant Summer) & April to October (Pleasant Tropical Sunshine)',
                'is_featured' => false,
                'highlights' => [
                    'Ocean-view luxury hotels along Ipanema, Leblon, or iconic Copacabana Palace',
                    'Early-access private excursion up Corcovado Mountain to Christ the Redeemer',
                    'Sunset cable car ascent to Sugarloaf Mountain overlooking Guanabara Bay',
                    'Traditional churrascaria dining, Santa Teresa colonial villas & samba culture',
                    'Optional colonial Paraty or Angra dos Reis private island yacht extension',
                ],
                'description' => <<<'MD'
## The Marvelous City Between Rainforest and Sea

Framed by rainforest-clad mountains plunging straight into Atlantic surf, **Rio de Janeiro** possesses one of the most dramatic urban settings on the planet. Beyond its famous beaches of **Ipanema** and **Copacabana**, Rio delights sophisticated travellers with botanical gardens, modernist architecture, lively bossa nova lounges, and nearby colonial coastal retreats like **Paraty**.
MD,
            ],

            // 6. Asia (2)
            [
                'slug' => 'maldives',
                'region' => 'asia',
                'name' => 'Maldives',
                'country' => 'Maldives',
                'tagline' => 'Private-island overwater villas, translucent coral lagoons, sandbank picnics, and barefoot luxury.',
                'short_description' => 'Touch down by scenic seaplane or luxury speedboat at a one-island-one-resort sanctuary featuring infinity plunge pools, house-reef snorkelling, and visa-on-arrival ease.',
                'image' => 'hero-maldives.jpg',
                'gallery' => ['maldives-islands.jpg', 'maldives-villa.jpg', 'spa.jpg'],
                'best_time' => 'November to April (Dry Northeast Monsoon) & May to October (Lush Shoulder Value)',
                'is_featured' => true,
                'highlights' => [
                    'Overwater and beachfront pool villas with direct lagoon ladder access',
                    'Hassle-free tourist visa on arrival for international passport holders meeting entry rules',
                    'Scenic seaplane or VIP speedboat transfers coordinated end-to-end from Velana Airport',
                    'Private sandbank champagne breakfasts, floating pool trays, and sunset dolphin cruises',
                    'Overwater glass-floor spa pavilions and guided manta-ray & reef-turtle snorkelling',
                ],
                'description' => <<<'MD'
## A Necklace of Coral Sanctuaries in the Indian Ocean

Strung across twenty-six natural coral atolls southwest of Sri Lanka, the **Maldives** is the undisputed global icon of island escapism. Each resort occupies its own private coral island—meaning the moment you step off your seaplane or luxury speedboat, roads and traffic vanish in favour of powder-soft white sand and crystalline turquoise shallows.

### Why Nigerian & Global Travellers Love the Maldives
In addition to unmatched romance and privacy, the Maldives offers straightforward **tourist entry on arrival** (subject to standard return ticket, confirmed resort voucher, and IMUGA traveller declaration), making it ideal for both spontaneous luxury breaks and milestone honeymoons.

### Matched to the Right Atoll
Not every Maldivian island is alike. Our travel architects match you to the ideal resort—whether you prioritise a vibrant house reef in Baa Atoll, adults-only tranquillity, halal gourmet all-inclusive dining, or expansive two-bedroom family residences with waterslides into the lagoon.
MD,
            ],
            [
                'slug' => 'dubai-and-uae',
                'region' => 'asia',
                'name' => 'Dubai & United Arab Emirates',
                'country' => 'United Arab Emirates',
                'tagline' => 'Record-breaking architecture, Arabian Gulf beach palaces, golden desert dunes, and global connectivity.',
                'short_description' => 'From Downtown Burj Khalifa suites and Palm Jumeirah resorts to Abu Dhabi\'s cultural icons, private yacht charters, desert conservation reserves, and executive healthcare.',
                'image' => 'dubai-skyline.jpg',
                'gallery' => ['dubai-coast.jpg', 'resort-pool.jpg', 'suv-blue.jpg'],
                'best_time' => 'October to April (Ideal outdoor beach, yachting & desert weather)',
                'is_featured' => true,
                'highlights' => [
                    'Luxury beachfront resorts on Palm Jumeirah, Jumeirah Beach, and Saadiyat Island',
                    'Private Dubai Marina yacht charters and VIP Burj Khalifa lounge access',
                    'Luxury vintage Land Rover or private camp desert conservation safaris',
                    'World-class family attractions, Dubai Mall VIP shopping & Abu Dhabi Louvre day trips',
                    'Dedicated in-house UAE visit visa, extension, and Gulf travel desk support',
                ],
                'description' => <<<'MD'
## Where Visionary Modernity Meets Arabian Heritage

Few destinations deliver such effortless versatility as **Dubai and the United Arab Emirates**. Within forty-five minutes of landing at Dubai International Airport, you can check into a Palm Jumeirah beachfront palace, host a regional corporate summit in DIFC, take your children to world-leading aquariums and theme parks, or retreat to a private pool villa amid wandering Arabian oryx in the desert conservation reserve.

### Integrated UAE Visa & Ground Concierge
Borderless Priority Tours maintains a dedicated **UAE & Gulf Visa Desk** alongside luxury chauffeur fleets and JCI-accredited hospital partnerships—making us your single point of contact for UAE holidays, business trips, status changes, and executive health check-ups.
MD,
            ],

            // 7. Africa (2)
            [
                'slug' => 'serengeti-and-zanzibar',
                'region' => 'africa',
                'name' => 'Serengeti & Zanzibar',
                'country' => 'Tanzania',
                'tagline' => 'Big-five savannah drama by day, lantern-lit luxury tented camps by night, and turquoise Zanzibar shores.',
                'short_description' => 'Experience the ultimate East African bush-and-beach pairing: private 4x4 safari game drives across the Serengeti and Ngorongoro Crater followed by barefoot luxury in Zanzibar.',
                'image' => 'safari-savanna.jpg',
                'gallery' => ['safari-sunset.jpg', 'luxury-lodge.jpg', 'beach-sunrise.jpg'],
                'best_time' => 'June to October (Dry Safari & River Crossings) & January to March (Calving Season)',
                'is_featured' => true,
                'highlights' => [
                    'Private pop-top 4x4 Land Cruiser safaris with veteran naturalist tracker-guides',
                    'Sunrise hot-air balloon flight over the Serengeti plains with bush champagne breakfast',
                    'Ngorongoro Crater floor game viewing amid dense lion, elephant, and rhino habitats',
                    'Direct bush-plane connection from Serengeti airstrips straight to Zanzibar Island',
                    'Stone Town spice heritage walk and Indian Ocean beachfront pool villa relaxation',
                ],
                'description' => <<<'MD'
## The Ultimate Bush-to-Beach Masterpiece

Nowhere else on Earth stages wildlife theatre on the scale of **Tanzania's Northern Safari Circuit**. Across the golden grasslands of the **Serengeti** and the volcanic amphitheatre of **Ngorongoro Crater**, over a million wildebeest and zebra move in an ancient seasonal rhythm trailed by prides of lion, cheetah, and leopard.

### Effortless Transition to the Spice Island
After thrilling mornings on safari, board a light aircraft directly from your Serengeti bush airstrip and touch down on **Zanzibar** in time for sunset over the Indian Ocean—trading khaki boots for warm coral lagoons, dhow sails, and Swahili coastal cuisine.
MD,
            ],
            [
                'slug' => 'cape-town',
                'region' => 'africa',
                'name' => 'Cape Town & Winelands',
                'country' => 'South Africa',
                'tagline' => 'Table Mountain vistas, Atlantic Seaboard villas, penguin coves, and historic Cape Dutch wine estates.',
                'short_description' => 'Savour V&A Waterfront luxury, scenic Chapman\'s Peak coastal drives to Cape Point, African penguins at Boulders Beach, and gourmet vineyard estates in Franschhoek and Stellenbosch.',
                'image' => 'cape-town.jpg',
                'gallery' => ['beach-aerial.jpg', 'dining.jpg', 'conference.jpg'],
                'best_time' => 'November to April (Warm Cape Summer) & September to November (Whale Watching)',
                'is_featured' => false,
                'highlights' => [
                    'Revolving cableway ascent up Table Mountain and V&A Waterfront harbour stays',
                    'Private chauffeured Peninsula tour along Chapman\'s Peak to Cape of Good Hope & Boulders Beach',
                    'Gourmet wine-and-culinary pairings across Franschhoek and Stellenbosch estates',
                    'Robben Island heritage excursion and Zeitz MOCAA contemporary African art museum',
                    'Premier infrastructure for executive retreats, destination weddings, and family holidays',
                ],
                'description' => <<<'MD'
## Where Two Oceans Meet Beneath Table Mountain

Crowned by the flat-topped granite massif of **Table Mountain** and washed by crystalline Atlantic coves, **Cape Town** consistently ranks among the world's most visually arresting cities. Within an hour of its cosmopolitan V&A Waterfront and Camps Bay promenade lie the oak-lined vineyards of **Stellenbosch** and **Franschhoek**, making the Western Cape ideal for gastronomy, executive retreats, and multi-generational family travel.
MD,
            ],

            // 8. Australia and New Zealand (2)
            [
                'slug' => 'sydney-and-great-barrier-reef',
                'region' => 'australia-and-new-zealand',
                'name' => 'Sydney & Great Barrier Reef',
                'country' => 'Australia',
                'tagline' => 'Gleaming Opera House sails, sun-drenched surf beaches, and the planet\'s richest coral ecosystem.',
                'short_description' => 'Combine Sydney Harbour luxury stays, private Opera House tours, and Blue Mountains lookouts with Tropical North Queensland\'s Great Barrier Reef and Daintree Rainforest.',
                'image' => 'sydney.jpg',
                'gallery' => ['great-barrier-reef.jpg', 'cruise-ship.jpg', 'beach-aerial.jpg'],
                'best_time' => 'May to November (Clear Great Barrier Reef visibility & pleasant Sydney sunshine)',
                'is_featured' => false,
                'highlights' => [
                    'Harbour-view rooms overlooking the Sydney Opera House and Sydney Harbour Bridge',
                    'Private skipper cruise across Sydney Harbour with secluded cove lunch',
                    'Outer Great Barrier Reef luxury catamaran or helicopter coral-cay expedition',
                    'UNESCO-listed Daintree Rainforest boardwalks and Indigenous cultural storytelling',
                    'Bondi-to-Coogee coastal clifftop walk and Blue Mountains eucalyptus valleys',
                ],
                'description' => <<<'MD'
## Icons of the Southern Hemisphere

Experience Australia's signature contrast between vibrant harbour sophistication and ancient natural wonders. Start in **Sydney**, where ferries crisscross a sparkling harbour framed by the white ceramic shells of the **Sydney Opera House**, before flying north to Cairns or Port Douglas—gateway to both the **Great Barrier Reef** and the primordial **Daintree Rainforest**.
MD,
            ],
            [
                'slug' => 'auckland-and-new-zealand',
                'region' => 'australia-and-new-zealand',
                'name' => 'Auckland & Fiordland',
                'country' => 'New Zealand',
                'tagline' => 'Volcanic harbours, Waiheke Island vineyards, geothermal valleys, and mist-veiled glacial fjords.',
                'short_description' => 'Journey from Auckland\'s City of Sails and Waiheke Island wineries down to Queenstown\'s alpine lakes and dramatic Milford Sound fjord cruises.',
                'image' => 'auckland.jpg',
                'gallery' => ['boat-lake.jpg', 'campervan.jpg', 'mountains.jpg'],
                'best_time' => 'November to April (Long Southern Summer & Autumn Alpine Colours)',
                'is_featured' => false,
                'highlights' => [
                    'Waterfront luxury in Auckland\'s Viaduct Harbour and Waiheke Island vineyard ferry escape',
                    'Rotorua geothermal geysers and authentic Māori cultural evening feast',
                    'Queenstown lakefront lodges framed by The Remarkables mountain range',
                    'Scenic helicopter or boutique cruiser voyage through Milford Sound in Fiordland',
                    'Private Pinot Noir tastings across Central Otago\'s alpine valleys',
                ],
                'description' => <<<'MD'
## Middle-Earth Grandeur & Refined Kiwi Hospitality

Spanning two remarkably varied islands, **New Zealand** packs subtropical islands, steaming geothermal parks, braided glacial rivers, and sheer granite fjords into unforgettable scenic journeys. Begin in **Auckland**, sail across the Hauraki Gulf to **Waiheke Island** for coastal wine lunches, and fly south to **Queenstown** for alpine luxury and **Milford Sound** expeditions.
MD,
            ],
        ];

        $result = [];
        foreach ($items as $idx => $item) {
            $galleryPaths = array_map(fn (string $img) => $this->seedImage($img), $item['gallery']);

            $destination = Destination::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'region_id' => $regions[$item['region']]->id,
                    'name' => $item['name'],
                    'country' => $item['country'],
                    'tagline' => $item['tagline'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'highlights' => $item['highlights'],
                    'image' => $this->seedImage($item['image']),
                    'gallery' => $galleryPaths,
                    'best_time' => $item['best_time'],
                    'is_featured' => $item['is_featured'],
                    'is_published' => true,
                    'sort_order' => $idx + 1,
                    'seo_title' => $item['name'].' (' . $item['country'] . ') Travel Guide & Packages | Borderless Priority Tours',
                    'seo_description' => $item['short_description'],
                ]
            );
            $result[$item['slug']] = $destination;
        }

        return $result;
    }

    /**
     * @param  array<string, Destination>  $destinations
     * @param  array<string, TourCategory>  $categories
     */
    protected function seedTours(array $destinations, array $categories): void
    {
        $standardTerms = 'A 40% booking deposit secures hotel, villa, or lodge space, with full balance due 45 days prior to departure (60 days for peak festive and overwater resort allocations). All rates are per person based on double/twin occupancy in USD unless noted otherwise and remain subject to availability at confirmation. See our full Booking and Cancellation Policy for tiered amendment and cancellation schedules.';

        $tours = [
            // 1. Maldives Honeymoon (Featured #1, Discount #1)
            [
                'slug' => 'maldives-overwater-villa-honeymoon-sanctuary',
                'title' => 'Maldives Overwater Villa Honeymoon Sanctuary',
                'destination' => 'maldives',
                'category' => 'honeymoons',
                'country' => 'Maldives',
                'featured_image' => 'maldives-villa.jpg',
                'short_description' => 'Five enchanted nights in a private-pool overwater villa with seaplane transfers, floating champagne breakfasts, couples spa rituals, and sunset dolphin cruising.',
                'price' => 4250.00,
                'discount_price' => 3790.00,
                'duration' => '6 Days / 5 Nights',
                'days' => 6,
                'nights' => 5,
                'max_travellers' => 2,
                'is_featured' => true,
                'accommodation' => '5 Nights in a Sunset Overwater Pool Villa at a 5-Star Private Island Resort (Baa or Ari Atoll)',
                'important_info' => 'Maldives tourist visa is granted gratis on arrival for eligible international passport holders holding a passport valid for at least 6 months, return air ticket, confirmed resort voucher, and completed IMUGA traveller declaration within 96 hours of arrival. Seaplane transfers operate during daylight hours only (international flights should land in Malé before 15:00).',
                'description' => <<<'MD'
## An Unhurried Newlywed Sanctuary Above Turquoise Water

Designed exclusively for honeymooners and anniversary couples, this six-day Maldivian escape places you in a spacious **Sunset Overwater Pool Villa** where teak sundecks step directly down into a crystal-clear coral lagoon. From the moment our airport representative greets you outside customs at Velana International Airport and escorts you to the resort's VIP seaplane lounge, every transition is effortless.

### Journey Highlights
- **Scenic Seaplane Arrival:** Soar over ring-shaped emerald atolls before touching down beside your private island jetty.
- **Romantic Newlywed Privileges:** Enjoy a floating lagoon breakfast served in your private infinity pool, a 60-minute Balinese overwater couples massage, and a three-course candlelit dinner on a lantern-lit beach sandbank.
- **Vibrant Marine Life:** Snorkel hand-in-hand along the resort's house reef alongside hawksbill turtles, reef sharks, and kaleidoscopic tropical fish.
MD,
                'inclusions' => [
                    '5 nights accommodation in a 5-star Sunset Overwater Villa with private infinity plunge pool',
                    'Round-trip scenic seaplane or luxury speedboat transfers from Velana International Airport (Malé)',
                    'VIP airport lounge access on arrival while awaiting domestic atoll transfer',
                    'Daily gourmet breakfast and evening dine-around half-board dinners across resort restaurants',
                    'One signature floating villa breakfast and one private candlelit beachside honeymoon dinner',
                    '60-minute couples aromatherapy ritual at the overwater glass-floor spa pavilion',
                    'Guided house-reef snorkelling orientation, sunset dolphin dhoni cruise, and non-motorised watersports',
                ],
                'exclusions' => [
                    'International return airfare to Malé (quoted separately from Lagos, Abuja, or London upon request)',
                    'Premium vintage champagnes and private motorised yacht or scuba certification charters',
                    'Comprehensive international travel and medical insurance',
                    'Personal boutique purchases and discretionary island butler gratuities',
                ],
                'faqs' => [
                    ['question' => 'Do Nigerian passport holders require a visa before flying to the Maldives?', 'answer' => 'Eligible international travellers receive a complimentary 30-day tourist entry stamp on arrival in Malé, provided your passport has at least 6 months validity, you hold a confirmed resort booking and return ticket, and you complete the online IMUGA declaration prior to boarding.'],
                    ['question' => 'Can we upgrade to a Premium All-Inclusive meal and beverage plan?', 'answer' => 'Yes. Our honeymoon specialists can upgrade your booking to the resort\'s Dine-Around All-Inclusive plan covering à la carte lunches, afternoon high tea, minibar replenishment, and selected beverages.'],
                    ['question' => 'What marriage proof is needed for the honeymoon amenities?', 'answer' => 'Resorts typically request a copy of your wedding certificate dated within 6 to 12 months of travel at check-in to unlock complimentary newlywed dining and spa privileges.'],
                ],
                'gallery' => [
                    ['file' => 'hero-maldives.jpg', 'alt' => 'Aerial view of overwater villas curving across a turquoise Maldivian lagoon'],
                    ['file' => 'maldives-islands.jpg', 'alt' => 'Ring-shaped coral island and white sandbank viewed from a seaplane'],
                    ['file' => 'spa.jpg', 'alt' => 'Serene couples wellness sanctuary prepared for aromatherapy massage'],
                    ['file' => 'beach-sunrise.jpg', 'alt' => 'Golden Indian Ocean sunrise along a secluded palm-fringed beach'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Arrival in Malé & Scenic Seaplane Flight to Your Atoll', 'description' => 'Meet our airport concierge outside Velana arrivals for VIP lounge refreshment before boarding your scenic seaplane across the Indian Ocean. Check into your overwater pool villa to chilled welcome elixirs and romantic bed floral artistry.', 'meals' => 'Dinner', 'overnight' => 'Overwater Pool Villa, Maldives'],
                    ['day_number' => 2, 'title' => 'Floating Lagoon Breakfast & House-Reef Snorkelling', 'description' => 'Wake to a curated floating breakfast tray delivered to your private deck pool. Late morning, join the resident marine biologist for a guided snorkel along the coral drop-off before an unhurried afternoon in your overwater hammock.', 'meals' => 'Breakfast, Dinner', 'overnight' => 'Overwater Pool Villa, Maldives'],
                    ['day_number' => 3, 'title' => 'Overwater Couples Spa Ritual & Sunset Dolphin Dhoni Cruise', 'description' => 'Indulge in a 60-minute synchronised couples massage above glass viewing panels in the overwater spa. At golden hour, sail aboard a traditional wooden dhoni watching spinner dolphins leap across the horizon.', 'meals' => 'Breakfast, Dinner', 'overnight' => 'Overwater Pool Villa, Maldives'],
                    ['day_number' => 4, 'title' => 'Castaway Sandbank Leisure & Private Candlelit Beach Dinner', 'description' => 'Spend a blissful day kayaking crystal shallows or lounging by the main infinity pool. As twilight settles, your private table awaits directly on the powder-white sand beneath lanterns and stars.', 'meals' => 'Breakfast, Private Beach Dinner', 'overnight' => 'Overwater Pool Villa, Maldives'],
                    ['day_number' => 5, 'title' => 'Atoll Serenity & Optional Underwater Dining or Dive Excursion', 'description' => 'A full free day to savour barefoot island living—book an optional Discover Scuba dive, jet-ski safari, or sunset cocktail session at the overwater lounge.', 'meals' => 'Breakfast, Dinner', 'overnight' => 'Overwater Pool Villa, Maldives'],
                    ['day_number' => 6, 'title' => 'Lagoon Farewell & Seaplane Transfer to Velana Airport', 'description' => 'Savour a final oceanfront breakfast and morning swim off your villa steps before your return seaplane flight connects seamlessly with your onward international departure.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-04-12', 'returns_on' => '2027-04-17', 'price' => 3790.00, 'seats' => 6, 'status' => 'open'],
                    ['departs_on' => '2027-07-19', 'returns_on' => '2027-07-24', 'price' => 3650.00, 'seats' => 8, 'status' => 'open'],
                    ['departs_on' => '2027-11-15', 'returns_on' => '2027-11-20', 'price' => 3990.00, 'seats' => 4, 'status' => 'limited'],
                ],
            ],

            // 2. Santorini Destination Wedding & Celebration (Featured #2)
            [
                'slug' => 'santorini-caldera-cliffside-wedding-celebration',
                'title' => 'Santorini Caldera Cliffside Wedding & Celebration',
                'destination' => 'santorini-and-cyclades',
                'category' => 'destination-weddings',
                'country' => 'Greece',
                'featured_image' => 'santorini.jpg',
                'short_description' => 'Celebrate vows or a milestone union atop Santorini\'s volcanic cliffs with cave-suite hospitality, private sunset catamaran sailing, and vineyard reception dining.',
                'price' => 5400.00,
                'discount_price' => null,
                'duration' => '5 Days / 4 Nights',
                'days' => 5,
                'nights' => 4,
                'max_travellers' => 24,
                'is_featured' => true,
                'accommodation' => '4 Nights in Caldera-View Luxury Suites in Imerovigli or Oia, Santorini',
                'important_info' => 'Greece is part of the Schengen Area; travellers requiring a Schengen visa should initiate advisory at least 8 to 12 weeks ahead of travel. Symbolic wedding blessings and vow renewals require no Greek civil paperwork, whereas legal civil weddings require apostilled documentation coordinated in advance.',
                'description' => <<<'MD'
## Exchange Vows Above the Sapphire Aegean

Crafted for couples hosting an intimate destination wedding, symbolic vow renewal, or bridal celebration in the Greek Isles, this five-day **Santorini** programme blends iconic Cycladic cliffside architecture with seamless group hospitality. Your party resides in whitewashed caldera suites overlooking the sunken volcano while our ground coordinators manage ceremony terrace styling, private vineyard tastings, and a celebratory catamaran cruise.

### Seamless Group & Guest Support
Travelling with family from Lagos, London, or North America? Our wedding travel desk coordinates companion hotel blocks across three budget tiers, private Mercedes minicoach transfers from Santorini Airport or Athinios Port, and Schengen visa checklist guidance for invited guests.
MD,
                'inclusions' => [
                    '4 nights caldera-view boutique suite accommodation with daily à la carte champagne breakfast',
                    'Private VIP arrival and departure transfers from Santorini Airport (JTR) or ferry port',
                    'Reserved cliffside ceremony terrace venue hire for symbolic vows or intimate celebration reception',
                    'Bridal bouquet, groom boutonniere, floral arch styling, and 3-hour professional golden-hour photography',
                    'Private 5-hour sunset catamaran charter around the caldera with freshly grilled Greek barbecue & open bar',
                    'Guided volcanic wine tasting across three estate Assyrtiko vintages with Cycladic mezze pairing',
                    'Dedicated on-island celebration coordinator and guest logistics concierge',
                ],
                'exclusions' => [
                    'International flights to Athens/Santorini and Schengen visa consular fees',
                    'Greek municipal civil marriage registrar fees and legal document translation (if opting for legal civil ceremony)',
                    'Extended multi-tier reception open-bar buyouts for guest lists exceeding package allocation',
                    'Travel insurance and municipal Greek climate resilience room tax payable directly at check-in',
                ],
                'faqs' => [
                    ['question' => 'Can Borderless Priority Tours manage hotel bookings for 20 to 50 wedding guests?', 'answer' => 'Absolutely. The listed per-person package covers the core bridal/celebration experience, and our groups desk sets up dedicated guest room blocks, airport transfers, and Schengen visa guidance for your entire guest list.'],
                    ['question' => 'Which months offer the best weather for an outdoor caldera terrace ceremony?', 'answer' => 'May, June, September, and early October offer warm golden light, calm seas for catamaran charters, and comfortable evening temperatures without peak August heat.'],
                    ['question' => 'Can we combine Santorini with a honeymoon extension in Mykonos or Athens?', 'answer' => 'Yes—high-speed SeaJets ferries and short domestic flights make adding 3 nights in Athens or Mykonos effortless.'],
                ],
                'gallery' => [
                    ['file' => 'wedding-chairs.jpg', 'alt' => 'Outdoor wedding ceremony chairs dressed in white florals overlooking the sea'],
                    ['file' => 'wedding-table.jpg', 'alt' => 'Candlelit reception table setting prepared for an intimate Mediterranean celebration'],
                    ['file' => 'wedding-rings.jpg', 'alt' => 'Wedding bands photographed before a cliffside Aegean ceremony'],
                    ['file' => 'greece-steps.jpg', 'alt' => 'Sunlit whitewashed Cycladic steps descending toward the cobalt Aegean Sea'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Touchdown in Santorini & Caldera Terrace Welcome', 'description' => 'Private chauffeur welcome at Santorini Airport and transfer to Imerovigli. Settle into your heated plunge-pool cave suite before an evening venue walkthrough and sunset aperitifs.', 'meals' => 'Welcome Aperitifs', 'overnight' => 'Caldera Boutique Suites, Santorini'],
                    ['day_number' => 2, 'title' => 'Oia Morning Stroll & Volcanic Estate Winery Reception', 'description' => 'Explore Oia\'s marble lanes and blue-domed chapels in crisp morning light before midday relaxation. Late afternoon, gather at a cliffside winery overlooking the caldera for private Assyrtiko wine pairings.', 'meals' => 'Breakfast, Winery Tasting', 'overnight' => 'Caldera Boutique Suites, Santorini'],
                    ['day_number' => 3, 'title' => 'Cliffside Ceremony Vows & Starlit Celebration Dinner', 'description' => 'Enjoy unhurried spa and styling preparation in your suite before exchanging vows on a flower-draped caldera terrace at golden hour, followed by photography and a celebratory Mediterranean feast.', 'meals' => 'Breakfast, Celebration Dinner', 'overnight' => 'Caldera Boutique Suites, Santorini'],
                    ['day_number' => 4, 'title' => 'Private Sunset Catamaran Sail Across the Aegean', 'description' => 'Board your private luxury catamaran at Vlychada Marina to swim off Red and White Beaches, cruise past volcanic hot springs, and toast sunset beneath Oia\'s cliffs over a freshly grilled seafood feast.', 'meals' => 'Breakfast, Onboard BBQ Dinner', 'overnight' => 'Caldera Boutique Suites, Santorini'],
                    ['day_number' => 5, 'title' => 'Cycladic Farewell & Private Airport Transfer', 'description' => 'Savour a leisurely terrace breakfast overlooking the Aegean before private transfer to Santorini Airport or ferry port for onward island-hopping.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-05-18', 'returns_on' => '2027-05-22', 'price' => 5400.00, 'seats' => 12, 'status' => 'open'],
                    ['departs_on' => '2027-06-15', 'returns_on' => '2027-06-19', 'price' => 5650.00, 'seats' => 8, 'status' => 'limited'],
                    ['departs_on' => '2027-09-14', 'returns_on' => '2027-09-18', 'price' => 5400.00, 'seats' => 12, 'status' => 'open'],
                ],
            ],

            // 3. Dubai Family Holiday (Featured #3, Discount #2)
            [
                'slug' => 'dubai-royal-horizons-arabian-desert-escape',
                'title' => 'Dubai Royal Horizons & Arabian Desert Escape',
                'destination' => 'dubai-and-uae',
                'category' => 'family-vacations',
                'country' => 'United Arab Emirates',
                'featured_image' => 'dubai-skyline.jpg',
                'short_description' => 'A crowd-pleasing six-day luxury family holiday combining Palm Jumeirah beach living, Burj Khalifa VIP views, private Marina yachting, and desert dunes.',
                'price' => 2450.00,
                'discount_price' => 2150.00,
                'duration' => '6 Days / 5 Nights',
                'days' => 6,
                'nights' => 5,
                'max_travellers' => 12,
                'is_featured' => true,
                'accommodation' => '5 Nights at a 5-Star Beachfront Resort on Palm Jumeirah or Jumeirah Beach, Dubai',
                'important_info' => 'UAE tourist visas must be approved prior to travel for nationalities requiring pre-entry clearance; our dedicated in-house UAE Visa Desk handles family visa submissions once your booking is initiated. Tourism Dirham fee (approx. AED 20 per bedroom per night) is payable directly to the hotel.',
                'description' => <<<'MD'
## Sunshine, Record-Breaking Wonders & Effortless Family Comfort

Engineered specifically for families and multi-generational groups, **Dubai Royal Horizons** balances thrilling city icons with restful beachfront resort downtime. Stay five nights along Dubai's warm Arabian Gulf shoreline—complete with kids' clubs, temperature-controlled lagoon pools, and interconnecting room options—while enjoying private SUV transfers throughout the emirate.

### Something Unforgettable for Every Age
Parents savour private sunset cruising past Dubai Marina and Ain Dubai alongside world-class Dubai Mall shopping, while children and teenagers marvel at **At The Top Burj Khalifa**, **Museum of the Future**, **Aquaventure Waterpark**, and falconry displays in the golden desert dunes.
MD,
                'inclusions' => [
                    '5 nights 5-star beachfront resort accommodation in Dubai with sumptuous daily buffet breakfast',
                    'Private luxury SUV or Mercedes Sprinter round-trip transfers from Dubai International Airport (DXB)',
                    'Timed-entry tickets to Burj Khalifa Levels 124 & 125 plus Dubai Aquarium & Underwater Zoo',
                    'Private 2-hour luxury yacht cruise from Dubai Marina past JBR, Bluewaters Island, and Atlantis',
                    'Premium Arabian Desert Safari in 4x4 Land Cruisers with camel rides, falconry, and Majlis BBQ dinner',
                    'Full-day Atlantis Aquaventure Waterpark & Lost Chambers pass with private hotel transfers',
                    'Half-day private guided Old & Modern Dubai city tour including Al Fahidi Creek abra crossing',
                ],
                'exclusions' => [
                    'International return flights to Dubai and UAE tourist visa consular/processing fees (available via our Visa Desk)',
                    'Dubai Tourism Dirham hotel fee (AED 20 per room per night at check-out)',
                    'Lunches and unscheduled evening meals at Dubai Mall or resort speciality venues',
                    'Travel insurance and personal shopping expenses',
                ],
                'faqs' => [
                    ['question' => 'Can you process our family\'s UAE visit visas alongside this tour package?', 'answer' => 'Yes. Our in-house UAE Visa Desk reviews your family\'s documentation and submits tourist visa applications directly through authorised channels. Please see our Visa Disclaimer for sovereign immigration terms.'],
                    ['question' => 'Are interconnecting rooms or two-bedroom hotel apartments available for larger families?', 'answer' => 'Yes, we routinely secure guaranteed interconnecting rooms or spacious 2- and 3-bedroom beachfront residences on Palm Jumeirah and JBR.'],
                    ['question' => 'Can we add a day trip to Abu Dhabi\'s Sheikh Zayed Grand Mosque and Yas Island?', 'answer' => 'Certainly—a private chauffeured day excursion to Sheikh Zayed Grand Mosque, Louvre Abu Dhabi, or Ferrari World can be added seamlessly.'],
                ],
                'gallery' => [
                    ['file' => 'dubai-coast.jpg', 'alt' => 'Palm Jumeirah coastline and Arabian Gulf waters gleaming in afternoon sun'],
                    ['file' => 'family.jpg', 'alt' => 'Happy family enjoying a sunlit beachfront holiday together'],
                    ['file' => 'resort-pool.jpg', 'alt' => 'Five-star palm-lined resort swimming pool and cabanas'],
                    ['file' => 'offroad.jpg', 'alt' => '4x4 desert safari vehicle cresting golden Arabian sand dunes'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'VIP Arrival at Dubai International & Beach Resort Check-In', 'description' => 'Meet your private chauffeur at DXB Terminal arrivals and transfer smoothly to your five-star beach resort. Spend the evening unwinding along the private beach promenade.', 'meals' => 'None', 'overnight' => '5-Star Beach Resort, Dubai'],
                    ['day_number' => 2, 'title' => 'Heritage Creek, Modern Icons & Burj Khalifa Sky Views', 'description' => 'Explore historic Al Fahidi courtyard lanes, cross Dubai Creek by wooden abra to the Gold & Spice Souks, photo-stop at Jumeirah Mosque and Museum of the Future, then ascend Burj Khalifa before watching the Dubai Fountain show.', 'meals' => 'Breakfast', 'overnight' => '5-Star Beach Resort, Dubai'],
                    ['day_number' => 3, 'title' => 'Atlantis Aquaventure Waterpark & Private Sunset Marina Yacht', 'description' => 'Enjoy a thrilling morning across world-record waterslides and lazy rivers at Aquaventure. Late afternoon, step aboard your private yacht in Dubai Marina for a breezy golden-hour coastline cruise.', 'meals' => 'Breakfast', 'overnight' => '5-Star Beach Resort, Dubai'],
                    ['day_number' => 4, 'title' => 'Morning Beach Leisure & Royal Desert Dune Expedition', 'description' => 'Relax by the resort pool until mid-afternoon pickup in private 4x4 Land Cruisers. Experience gentle or adventurous dune drives, sunset falconry photos, henna artistry, and a starlit Arabian barbecue.', 'meals' => 'Breakfast, Desert BBQ Dinner', 'overnight' => '5-Star Beach Resort, Dubai'],
                    ['day_number' => 5, 'title' => 'Free Day for Luxury Shopping or Optional Abu Dhabi Excursion', 'description' => 'Enjoy an unscheduled day for Dubai Mall boutiques, Ski Dubai snow park, or an optional private excursion to Abu Dhabi\'s Sheikh Zayed Grand Mosque and Yas Island.', 'meals' => 'Breakfast', 'overnight' => '5-Star Beach Resort, Dubai'],
                    ['day_number' => 6, 'title' => 'Leisurely Resort Morning & Private DXB Departure Transfer', 'description' => 'Enjoy one final breakfast overlooking the Arabian Gulf before your chauffeur transfers your family comfortably to Dubai International Airport.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-03-28', 'returns_on' => '2027-04-02', 'price' => 2150.00, 'seats' => 14, 'status' => 'open'],
                    ['departs_on' => '2027-08-09', 'returns_on' => '2027-08-14', 'price' => 2050.00, 'seats' => 16, 'status' => 'open'],
                    ['departs_on' => '2027-12-19', 'returns_on' => '2027-12-24', 'price' => 2690.00, 'seats' => 6, 'status' => 'limited'],
                ],
            ],

            // 4. Serengeti & Zanzibar Odyssey (Featured #4)
            [
                'slug' => 'serengeti-great-migration-zanzibar-spice-odyssey',
                'title' => 'Serengeti Great Migration & Zanzibar Spice Island Odyssey',
                'destination' => 'serengeti-and-zanzibar',
                'category' => 'luxury-travel',
                'country' => 'Tanzania',
                'featured_image' => 'safari-sunset.jpg',
                'short_description' => 'An eight-day East African masterpiece pairing private 4x4 game drives in Ngorongoro and the Serengeti with bush-plane flights to a Zanzibar beachfront villa.',
                'price' => 5890.00,
                'discount_price' => null,
                'duration' => '8 Days / 7 Nights',
                'days' => 8,
                'nights' => 7,
                'max_travellers' => 6,
                'is_featured' => true,
                'accommodation' => '1 Night Arusha Coffee Estate Lodge, 1 Night Ngorongoro Highlands, 2 Nights Luxury Serengeti Tented Camp, 3 Nights 5-Star Zanzibar Beach Resort',
                'important_info' => 'Soft-sided duffel bags (max 15–20 kg including hand luggage) are required on domestic bush flights between Arusha, Serengeti, and Zanzibar. Travellers arriving from or transiting Yellow Fever endemic regions should carry a valid Yellow Fever vaccination card.',
                'description' => <<<'MD'
## Wilderness Grandeur Followed by Coral-Coast Serenity

Experience the definitive luxury East African journey without gruelling backtrack drives. Flying into Kilimanjaro International Airport, you descend into the wildlife-rich caldera of **Ngorongoro Crater**, spend two unforgettable nights under canvas in the heart of the **Serengeti** with your own private 4x4 Land Cruiser and master naturalist guide, and then board a bush aircraft directly from the savannah to the turquoise beaches of **Zanzibar**.
MD,
                'inclusions' => [
                    '7 nights luxury accommodation across coffee-plantation lodges, luxury safari tented camps, and a 5-star Zanzibar beach resort',
                    'Exclusive use of a custom 4x4 Safari Land Cruiser with pop-up roof, window seats, and chilled refreshment fridge',
                    'Domestic bush flights: Serengeti airstrip direct to Zanzibar (ZNZ)',
                    'All national park conservation fees, Ngorongoro Crater service permit, and wildlife concession fees',
                    'Full-board gourmet dining and house beverages while on safari; half-board dining in Zanzibar',
                    'Private guided heritage spice & Stone Town walking tour on Zanzibar Island',
                    'Flying Doctors (AMREF) emergency air evacuation cover throughout Tanzania',
                ],
                'exclusions' => [
                    'International flights into Kilimanjaro (JRO) and out of Zanzibar (ZNZ)',
                    'Tanzania tourist e-Visa fee and mandatory Zanzibar inbound travel insurance levy',
                    'Optional sunrise Serengeti hot-air balloon safari ($590 per person pre-booked)',
                    'Gratuities for your private safari tracker-guide and camp hospitality staff',
                ],
                'faqs' => [
                    ['question' => 'Is the safari vehicle shared with other guests?', 'answer' => 'No—every Borderless Priority Tours booking on this itinerary enjoys a private 4x4 Land Cruiser and dedicated naturalist guide so you set your own pace at wildlife sightings.'],
                    ['question' => 'What happens if our luggage exceeds the 15 kg bush-flight limit?', 'answer' => 'We can pre-purchase an extra freight seat on the light aircraft or arrange secure excess-baggage transfer depending on your routing.'],
                    ['question' => 'Is this itinerary suitable for honeymooners or older children?', 'answer' => 'It is one of our highest-rated honeymoon and family milestone journeys; luxury family safari tents accommodate children aged 6 and above comfortably.'],
                ],
                'gallery' => [
                    ['file' => 'safari-savanna.jpg', 'alt' => 'Acacia trees and golden plains stretching across Serengeti National Park'],
                    ['file' => 'luxury-lodge.jpg', 'alt' => 'Timber deck and lantern-lit lounge at an East African luxury safari lodge'],
                    ['file' => 'beach-aerial.jpg', 'alt' => 'Translucent turquoise tides washing white coral sands on Zanzibar Island'],
                    ['file' => 'beach-sunrise.jpg', 'alt' => 'Traditional wooden dhow silhouette at dawn off the Zanzibar coast'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Touchdown at Kilimanjaro & Arusha Coffee Plantation Retreat', 'description' => 'Private VIP welcome at Kilimanjaro Airport and transfer to a tranquil coffee-estate lodge in Arusha to rest beneath views of Mount Meru.', 'meals' => 'Dinner', 'overnight' => 'Coffee Estate Lodge, Arusha'],
                    ['day_number' => 2, 'title' => 'Great Rift Valley Escarpment to Ngorongoro Highlands', 'description' => 'Journey past Masai grazing lands and Lake Manyara viewpoints, ascending into the misty forested rim of the Ngorongoro Conservation Area for fireside dining.', 'meals' => 'Breakfast, Lunch, Dinner', 'overnight' => 'Ngorongoro Highland Lodge'],
                    ['day_number' => 3, 'title' => 'Ngorongoro Crater Floor Safari & Entrance Into the Serengeti', 'description' => 'Descend 600 metres onto the Crater floor at dawn to spot black rhino, black-maned lions, hippos, and flamingo-rimmed lakes before continuing onto the boundless Serengeti plains.', 'meals' => 'Breakfast, Picnic Lunch, Dinner', 'overnight' => 'Luxury Tented Camp, Serengeti'],
                    ['day_number' => 4, 'title' => 'Full-Day Serengeti Predators, Migration Herds & Sundowners', 'description' => 'Optional dawn hot-air balloon safari, followed by full-day tracking of leopard along Seronera riverine trees, cheetah on kopjes, and sunset lantern cocktails in the bush.', 'meals' => 'Breakfast, Lunch, Dinner', 'overnight' => 'Luxury Tented Camp, Serengeti'],
                    ['day_number' => 5, 'title' => 'Morning Bush Game Drive & Direct Flight to Zanzibar', 'description' => 'Enjoy an early game drive en route to the bush airstrip, then board your light aircraft over Tanzania\'s coastline direct to Zanzibar and check into your oceanfront resort.', 'meals' => 'Breakfast, Lunch, Dinner', 'overnight' => '5-Star Beach Resort, Zanzibar'],
                    ['day_number' => 6, 'title' => 'Indian Ocean Coral Lagoons & Swahili Coastal Serenity', 'description' => 'Unwind beside the palm-fringed pool or snorkel Mnemba Atoll\'s coral gardens, concluding with freshly caught Indian Ocean seafood beneath coconut palms.', 'meals' => 'Breakfast, Dinner', 'overnight' => '5-Star Beach Resort, Zanzibar'],
                    ['day_number' => 7, 'title' => 'Private Stone Town Heritage Walk & Sunset Dhow Sail', 'description' => 'Explore UNESCO-listed Stone Town\'s carved brass-studded doors and aromatic spice plantations with a private historian before a sunset wooden dhow cruise.', 'meals' => 'Breakfast, Dinner', 'overnight' => '5-Star Beach Resort, Zanzibar'],
                    ['day_number' => 8, 'title' => 'Zanzibar Morning Breeze & Departure Transfer', 'description' => 'Savour a relaxed tropical breakfast overlooking the turquoise tide before private transfer to Abeid Amani Karume International Airport.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-07-10', 'returns_on' => '2027-07-17', 'price' => 5890.00, 'seats' => 6, 'status' => 'limited'],
                    ['departs_on' => '2027-08-21', 'returns_on' => '2027-08-28', 'price' => 5890.00, 'seats' => 6, 'status' => 'open'],
                    ['departs_on' => '2027-10-09', 'returns_on' => '2027-10-16', 'price' => 5590.00, 'seats' => 6, 'status' => 'open'],
                ],
            ],

            // 5. Paris & French Riviera (Featured #5, Discount #3)
            [
                'slug' => 'parisian-elegance-french-riviera-grand-sojourn',
                'title' => 'Parisian Elegance & French Riviera Grand Sojourn',
                'destination' => 'paris-and-cote-dazur',
                'category' => 'luxury-travel',
                'country' => 'France',
                'featured_image' => 'paris.jpg',
                'short_description' => 'Seven cultured days linking Right Bank Parisian luxury, private Louvre curation, and Seine champagne cruising with first-class rail down to Nice, Èze, and Monte Carlo.',
                'price' => 4680.00,
                'discount_price' => 4290.00,
                'duration' => '7 Days / 6 Nights',
                'days' => 7,
                'nights' => 6,
                'max_travellers' => 10,
                'is_featured' => true,
                'accommodation' => '3 Nights 5-Star Boutique Palace Hotel in Central Paris + 3 Nights 5-Star Seafront Hotel on the Promenade des Anglais, Nice',
                'important_info' => 'Schengen visa required for non-exempt passport holders (apply via France/TLScontact with our visa advisory support). First-class TGV luggage porterage is assisted at Gare de Lyon and Nice-Ville.',
                'description' => <<<'MD'
## Two Faces of French Art de Vivre

Experience the unmistakable romance of **Paris** alongside the sun-drenched Mediterranean glamour of the **Côte d'Azur** in one seamless seven-day itinerary. Spend three nights steps from Place Vendôme and the Tuileries—exploring the Louvre with your own private art historian and dining along the illuminated Seine—before gliding south in First Class aboard the high-speed TGV to **Nice, Èze, Antibes, and Monaco**.
MD,
                'inclusions' => [
                    '6 nights 5-star hotel accommodation (3 nights central Paris, 3 nights seafront Nice) with gourmet daily breakfast',
                    'Private Mercedes-Benz E/V-Class airport & rail station chauffeur transfers in Paris and Nice',
                    'Skip-the-line private 3-hour curator-guided tour of the Louvre Museum and Palais Royal',
                    'Evening gourmet dinner cruise aboard a glass-canopied yacht along the River Seine',
                    'First-Class high-speed TGV rail tickets from Paris Gare de Lyon to Nice-Ville',
                    'Full-day private chauffeured Côte d\'Azur excursion: medieval Èze perfumery, Cap Ferrat & Monte Carlo',
                ],
                'exclusions' => [
                    'International flights into Paris CDG and out of Nice Côte d\'Azur (NCE)',
                    'Schengen visa consular & biometric centre charges',
                    'French municipal city taxes (taxe de séjour) settled at hotel check-out',
                    'Personal couture shopping, lunches, and optional Helicopter transfer to Monaco',
                ],
                'faqs' => [
                    ['question' => 'Should we book open-jaw flights into Paris and out of Nice?', 'answer' => 'Yes! Flying into Paris Charles de Gaulle (CDG) and departing from Nice (NCE) eliminates backtracking and maximises your leisure time on the Riviera.'],
                    ['question' => 'Can you arrange private personal shopping or Versailles Palace extensions?', 'answer' => 'Yes, we frequently add a half-day private excursion to the Palace of Versailles or private salon appointments at flagship Parisian department stores.'],
                    ['question' => 'Are dietary preferences such as Halal or vegetarian accommodated on the Seine dinner cruise?', 'answer' => 'Yes—when noted at booking, our concierge pre-registers non-alcoholic champagne alternatives and dietary-compliant gourmet menus.'],
                ],
                'gallery' => [
                    ['file' => 'paris-bridge.jpg', 'alt' => 'Ornate Parisian bridge spanning the River Seine at twilight'],
                    ['file' => 'dining.jpg', 'alt' => 'Refined French fine-dining table set with crystal stemware'],
                    ['file' => 'cruise-port.jpg', 'alt' => 'Yachts moored in a sunlit Mediterranean harbour along the Côte d\'Azur'],
                    ['file' => 'hotel-pool.jpg', 'alt' => 'Sun-drenched Mediterranean luxury hotel terrace and pool'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Bienvenue à Paris & Illuminations Along the Seine', 'description' => 'Private chauffeur greeting at Paris CDG and transfer to your Right Bank 5-star hotel. This evening, glide past Notre-Dame, Musée d\'Orsay, and the sparkling Eiffel Tower over a four-course Seine dinner cruise.', 'meals' => 'Seine Dinner Cruise', 'overnight' => '5-Star Hotel, Paris'],
                    ['day_number' => 2, 'title' => 'Private Louvre Masterpieces & Saint-Germain Café Culture', 'description' => 'Bypass museum queues with your private art historian to view masterpieces of the Louvre, stroll the Tuileries Gardens, and enjoy an afternoon exploring Saint-Germain-des-Prés or Avenue Montaigne.', 'meals' => 'Breakfast', 'overnight' => '5-Star Hotel, Paris'],
                    ['day_number' => 3, 'title' => 'Montmartre Panoramas & Leisurely Parisian Atelier Day', 'description' => 'Enjoy a guided morning walk through Montmartre\'s artists\' squares and Sacré-Cœur viewpoints, leaving the afternoon free for Galeries Lafayette VIP shopping or an optional Versailles excursion.', 'meals' => 'Breakfast', 'overnight' => '5-Star Hotel, Paris'],
                    ['day_number' => 4, 'title' => 'First-Class TGV Through Provence to the French Riviera', 'description' => 'Transfer to Gare de Lyon and relax in First Class as vineyards, lavender hills, and sparkling Mediterranean coves unfold en route to Nice. Check into your Promenade des Anglais seafront hotel.', 'meals' => 'Breakfast', 'overnight' => '5-Star Seafront Hotel, Nice'],
                    ['day_number' => 5, 'title' => 'Cliffside Èze Perfumery, Cap-Ferrat & Principality of Monaco', 'description' => 'Travel the spectacular Moyenne Corniche by private Mercedes to medieval Èze for a bespoke fragrance workshop at Fragonard, then continue into Monaco for the Prince\'s Palace, Cathedral, and Monte Carlo Casino square.', 'meals' => 'Breakfast', 'overnight' => '5-Star Seafront Hotel, Nice'],
                    ['day_number' => 6, 'title' => 'Cours Saleya Flower Market, Antibes Yacht Quay & Cannes', 'description' => 'Browse Nice\'s vibrant Old Town flower market before visiting Picasso\'s coastal stronghold in Antibes and strolling La Croisette in Cannes, returning for a relaxed Mediterranean farewell evening.', 'meals' => 'Breakfast', 'overnight' => '5-Star Seafront Hotel, Nice'],
                    ['day_number' => 7, 'title' => 'Riviera Morning Light & Nice Côte d\'Azur Departure', 'description' => 'Enjoy breakfast overlooking the Baie des Anges before your private chauffeur transfer to Nice Côte d\'Azur International Airport.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-05-09', 'returns_on' => '2027-05-15', 'price' => 4290.00, 'seats' => 8, 'status' => 'open'],
                    ['departs_on' => '2027-07-04', 'returns_on' => '2027-07-10', 'price' => 4590.00, 'seats' => 6, 'status' => 'limited'],
                    ['departs_on' => '2027-09-19', 'returns_on' => '2027-09-25', 'price' => 4290.00, 'seats' => 10, 'status' => 'open'],
                ],
            ],

            // 6. Banff & Canadian Rockies Fixed Departure (Featured #6)
            [
                'slug' => 'banff-lake-louise-rocky-mountain-glacier-expedition',
                'title' => 'Banff, Lake Louise & Rocky Mountain Glacier Expedition',
                'destination' => 'banff-and-canadian-rockies',
                'category' => 'fixed-departure-tours',
                'country' => 'Canada',
                'featured_image' => 'lake-louise.jpg',
                'short_description' => 'A summer alpine fixed-departure journey across Banff, Lake Louise, Moraine Lake, and the Columbia Icefield with iconic chateau stays and summit gondola dining.',
                'price' => 3950.00,
                'discount_price' => null,
                'duration' => '7 Days / 6 Nights',
                'days' => 7,
                'nights' => 6,
                'max_travellers' => 14,
                'is_featured' => true,
                'accommodation' => '3 Nights Fairmont/Boutique Alpine Resort in Banff + 2 Nights Lake Louise / Jasper National Park + 1 Night Calgary Luxury Downtown Hotel',
                'important_info' => 'Canadian Temporary Resident Visa (TRV) or eTA is required depending on passport nationality; Canadian visa processing times vary widely, so early enrolment is strongly recommended. Layered outdoor clothing is advised even in July and August at glacier elevations.',
                'description' => <<<'MD'
## Emerald Glacial Lakes & Soaring Continental Divide Peaks

Timed specifically for the brief, glorious Canadian Rockies summer when **Lake Louise** and **Moraine Lake** thaw into brilliant turquoise mirrors, this small-group fixed departure secures prized alpine lodge rooms, guaranteed commercial shuttle permits into restricted lake valleys, and an Ice Explorer expedition onto the 10,000-year-old **Athabasca Glacier**.
MD,
                'inclusions' => [
                    '6 nights handpicked 4.5- and 5-star mountain lodge and downtown hotel accommodation with daily full breakfast',
                    'Calgary International Airport (YYC) arrival & departure transfers',
                    'Banff Gondola round-trip summit ascent up Sulphur Mountain with Sky Bistro dinner',
                    'Guaranteed commercial permit access to both Lake Louise and Valley of the Ten Peaks (Moraine Lake)',
                    'Full-day scenic Icefields Parkway expedition including Ice Explorer all-terrain glacier ride & Glacier Skywalk',
                    'Emerald Lake, Natural Bridge in Yoho National Park, and Lake Minnewanka wildlife cruise',
                    'Parks Canada National Park Discovery passes and veteran Rockies expedition director',
                ],
                'exclusions' => [
                    'International return flights to Calgary (YYC) and Canadian visa/biometric fees',
                    'Lunches and unscheduled evening dinners in Banff town',
                    'Optional helicopter flight over the Three Sisters peaks',
                    'Travel insurance and customary driver-guide gratuities',
                ],
                'faqs' => [
                    ['question' => 'How strenuous are the walks around Lake Louise and the Columbia Icefield?', 'answer' => 'All core viewpoints feature well-maintained boardwalks and paved lakeshore trails suitable for active travellers of all ages, with optional steeper alpine hikes for keen walkers.'],
                    ['question' => 'Can we extend this tour to Vancouver aboard the Rocky Mountaineer luxury train?', 'answer' => 'Yes! Adding the 2-day GoldLeaf glass-dome rail journey from Banff to Vancouver is our most popular Canadian extension.'],
                    ['question' => 'How early should we apply for a Canadian visitor visa?', 'answer' => 'Because IRCC processing timelines fluctuate significantly by country of residence, we recommend consulting our Canada Visa Desk several months ahead or holding an active multi-entry Canadian visa.'],
                ],
                'gallery' => [
                    ['file' => 'banff.jpg', 'alt' => 'Turquoise glacial lake framed by pine forests and jagged Canadian Rockies peaks'],
                    ['file' => 'mountains.jpg', 'alt' => 'Snow-dusted mountain ridges glowing in crisp alpine morning light'],
                    ['file' => 'boat-lake.jpg', 'alt' => 'Wooden canoes resting on calm emerald alpine water'],
                    ['file' => 'luxury-lodge.jpg', 'alt' => 'Warm timber mountain lodge lounge overlooking pine valleys'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Arrival in Calgary & Ascent Into Banff National Park', 'description' => 'Meet your tour director at Calgary Airport and travel west across rolling foothills as the limestone wall of the Canadian Rockies rises ahead. Check into your Banff alpine resort.', 'meals' => 'Welcome Dinner', 'overnight' => 'Alpine Resort, Banff'],
                    ['day_number' => 2, 'title' => 'Sulphur Mountain Gondola, Bow Falls & Lake Minnewanka Cruise', 'description' => 'Cruise glacier-carved Lake Minnewanka watching for bighorn sheep along the shoreline, explore Hoodoos overlooks, and ride the Banff Gondola to 2,281 metres for panoramic summit dining.', 'meals' => 'Breakfast, Summit Dinner', 'overnight' => 'Alpine Resort, Banff'],
                    ['day_number' => 3, 'title' => 'Moraine Lake, Lake Louise & Yoho\'s Emerald Waters', 'description' => 'Beat midday crowds with guaranteed shuttle entry into Moraine Lake\'s Valley of the Ten Peaks, stroll or canoe iconic Lake Louise, and cross Kicking Horse Pass to Yoho\'s Emerald Lake.', 'meals' => 'Breakfast', 'overnight' => 'Alpine Resort, Banff / Lake Louise'],
                    ['day_number' => 4, 'title' => 'The Icefields Parkway, Peyto Lake & Athabasca Glacier', 'description' => 'Traverse one of the planet\'s greatest mountain highways past Bow Summit and wolf-head-shaped Peyto Lake, then board a massive Ice Explorer onto the Athabasca Glacier and step onto the glass-floored Skywalk.', 'meals' => 'Breakfast, Glacier Lunch', 'overnight' => 'Mountain Lodge, Rockies'],
                    ['day_number' => 5, 'title' => 'Athabasca Falls, Maligne Canyon & Wildlife Valley Dusk', 'description' => 'Admire thundering glacier-fed gorges and turquoise river confluences, with late-afternoon wildlife spotting for elk, black bear, and osprey along peaceful alpine meadows.', 'meals' => 'Breakfast', 'overnight' => 'Mountain Lodge, Rockies'],
                    ['day_number' => 6, 'title' => 'Kananaskis Panorama Return & Cosmopolitan Calgary Finale', 'description' => 'Descend along scenic mountain passes back toward Calgary for boutique tax-advantage Alberta shopping and a celebratory farewell steakhouse dinner.', 'meals' => 'Breakfast, Farewell Dinner', 'overnight' => '5-Star Downtown Hotel, Calgary'],
                    ['day_number' => 7, 'title' => 'Calgary Departure or Vancouver Rail Extension', 'description' => 'Transfer to Calgary International Airport for homeward flights or connect to your optional Rocky Mountaineer rail journey.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-06-20', 'returns_on' => '2027-06-26', 'price' => 3950.00, 'seats' => 10, 'status' => 'open'],
                    ['departs_on' => '2027-07-25', 'returns_on' => '2027-07-31', 'price' => 4150.00, 'seats' => 6, 'status' => 'limited'],
                    ['departs_on' => '2027-08-22', 'returns_on' => '2027-08-28', 'price' => 3950.00, 'seats' => 12, 'status' => 'open'],
                ],
            ],

            // 7. Machu Picchu & Sacred Valley Group Getaway (Featured #7)
            [
                'slug' => 'sacred-valley-machu-picchu-private-citadel-journey',
                'title' => 'Sacred Valley & Machu Picchu Private Citadel Journey',
                'destination' => 'machu-picchu-and-cusco',
                'category' => 'group-getaways',
                'country' => 'Peru',
                'featured_image' => 'machu-picchu.jpg',
                'short_description' => 'Six unforgettable days of Lima Nikkei gastronomy, Sacred Valley hacienda living, panoramic Andean rail travel, and private archaeologist-guided Machu Picchu discovery.',
                'price' => 3490.00,
                'discount_price' => null,
                'duration' => '6 Days / 5 Nights',
                'days' => 6,
                'nights' => 5,
                'max_travellers' => 12,
                'is_featured' => true,
                'accommodation' => '1 Night Miraflores Oceanfront Lima, 2 Nights Sacred Valley Garden Hacienda, 2 Nights Boutique Historic Monastery/Palace Hotel in Cusco',
                'important_info' => 'Machu Picchu Citadel circuits are strictly capacity-controlled by name and passport number; early booking is essential to secure upper panoramic terrace circuits. Our itinerary descends straight into the lower Sacred Valley (2,800m) before sleeping in Cusco (3,400m) for gentle altitude acclimatisation.',
                'description' => <<<'MD'
## Culinary Lima, Andean Haciendas & The Lost Citadel of the Incas

Created for close friends, couples, and curious cultural clubs, this six-day Peruvian journey combines **Lima's** celebrated Pacific gastronomy with gentle acclimatisation in the **Sacred Valley of the Incas**, panoramic glass-roof train travel beside the rushing Urubamba River, and a deeply moving private exploration of **Machu Picchu** and imperial **Cusco**.
MD,
                'inclusions' => [
                    '5 nights luxury boutique accommodation across Lima, the Sacred Valley, and historic Cusco with daily breakfast',
                    'Domestic round-trip flights between Lima and Alejandro Velasco Astete Airport (Cusco)',
                    'Panoramic Vistadome Observatory (or Hiram Bingham upgrade) round-trip rail journey to Aguas Calientes',
                    'Reserved timed-entry Machu Picchu Citadel circuit permit, shuttle bus tickets, and private archaeologist guide',
                    'Sacred Valley excursion to Pisac weaving communities, Maras salt terraces, and Ollantaytambo fortress',
                    'Lima culinary & historic centre tour plus gourmet Pachamanca Andean earth-oven garden lunch',
                ],
                'exclusions' => [
                    'International return airfare to Jorge Chávez International Airport, Lima (LIM)',
                    'Peruvian consular visa fees where applicable',
                    'Optional Huayna Picchu steep mountain hike permit',
                    'Personal travel insurance and discretionary guide tips',
                ],
                'faqs' => [
                    ['question' => 'Will we experience altitude sickness in Cusco and Machu Picchu?', 'answer' => 'Machu Picchu itself sits lower (2,430m) than Cusco (3,400m). By driving straight from Cusco Airport down into the milder Sacred Valley for your first two Andean nights and supplying coca/muña herbal teas and oxygen-equipped hotels, most guests acclimatise very comfortably.'],
                    ['question' => 'How far in advance do Machu Picchu permits sell out?', 'answer' => 'Prime morning panoramic circuits (Circuit 2) often sell out 8 to 14 weeks ahead during May–September, so early confirmation with exact passport details is vital.'],
                    ['question' => 'Can we upgrade to the Belmond Hiram Bingham luxury dining train?', 'answer' => 'Yes—subject to operating days, we can upgrade your return rail journey to the Pullman-style Hiram Bingham complete with live Andean music and fine dining onboard.'],
                ],
                'gallery' => [
                    ['file' => 'friends.jpg', 'alt' => 'Group of friends sharing scenic travel moments together outdoors'],
                    ['file' => 'mountains.jpg', 'alt' => 'Dramatic emerald Andean peaks rising above misty river valleys'],
                    ['file' => 'dining.jpg', 'alt' => 'Contemporary Peruvian tasting-menu presentation in Lima'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Touchdown in Lima & Miraflores Pacific Cliffside Welcome', 'description' => 'Private meet-and-greet at Lima Airport and transfer to seaside Miraflores. Enjoy ceviche and Nikkei welcome plates overlooking the Pacific surf.', 'meals' => 'Welcome Tapas', 'overnight' => '5-Star Hotel, Miraflores Lima'],
                    ['day_number' => 2, 'title' => 'Flight Over the Andes & Gentle Sacred Valley Acclimatisation', 'description' => 'Take a short morning flight to Cusco and descend immediately into the lush Sacred Valley, meeting master Quechua weavers before relaxing amid hummingbirds and gardens at your hacienda.', 'meals' => 'Breakfast, Hacienda Lunch', 'overnight' => 'Luxury Hacienda, Sacred Valley'],
                    ['day_number' => 3, 'title' => 'Maras Terraced Salt Pans, Moray Circles & Ollantaytambo', 'description' => 'Explore thousands of dazzling pre-Inca white salt pans at Maras, concentric agricultural terraces at Moray, a traditional Pachamanca garden feast, and living Inca streets in Ollantaytambo.', 'meals' => 'Breakfast, Pachamanca Lunch', 'overnight' => 'Luxury Hacienda, Sacred Valley'],
                    ['day_number' => 4, 'title' => 'Panoramic Andean Train & Private Machu Picchu Discovery', 'description' => 'Board the glass-canopied train along surging canyon rapids to Aguas Calientes and ascend to Machu Picchu with your private historian to explore temples, agricultural terraces, and cloud-forest vistas before evening return to Cusco.', 'meals' => 'Breakfast, Sanctuary Lunch', 'overnight' => 'Boutique Palace Hotel, Cusco'],
                    ['day_number' => 5, 'title' => 'Imperial Cusco, Sacsayhuamán & San Blas Artisans', 'description' => 'Tour Koricancha\'s Temple of the Sun, colossal zig-zag limestone walls at Sacsayhuamán, and San Blas galleries before a festive candlelit Andean farewell dinner.', 'meals' => 'Breakfast, Farewell Dinner', 'overnight' => 'Boutique Palace Hotel, Cusco'],
                    ['day_number' => 6, 'title' => 'Return Flight to Lima & Historic Plaza Mayor Before Departure', 'description' => 'Fly back to sea-level Lima, tour colonial balconies and Larco Museum treasures with private luggage storage in your chauffeur van, and connect comfortably to evening international flights.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-05-16', 'returns_on' => '2027-05-21', 'price' => 3490.00, 'seats' => 10, 'status' => 'open'],
                    ['departs_on' => '2027-08-08', 'returns_on' => '2027-08-13', 'price' => 3590.00, 'seats' => 6, 'status' => 'limited'],
                    ['departs_on' => '2027-10-03', 'returns_on' => '2027-10-08', 'price' => 3490.00, 'seats' => 10, 'status' => 'open'],
                ],
            ],

            // 8. Iceland Aurora & Geothermal Retreat (Featured #8, Discount #4)
            [
                'slug' => 'iceland-aurora-borealis-geothermal-wellness-retreat',
                'title' => 'Iceland Aurora Borealis & Geothermal Wellness Retreat',
                'destination' => 'iceland-and-northern-lights',
                'category' => 'group-getaways',
                'country' => 'Iceland',
                'featured_image' => 'aurora.jpg',
                'short_description' => 'Chase the Northern Lights by private Super-Jeep, soak in steaming volcanic lagoons, and explore Iceland\'s waterfalls, black-sand coasts, and Nordic design hotels.',
                'price' => 3850.00,
                'discount_price' => 3450.00,
                'duration' => '6 Days / 5 Nights',
                'days' => 6,
                'nights' => 5,
                'max_travellers' => 10,
                'is_featured' => true,
                'accommodation' => '3 Nights Design Boutique Hotel in Downtown Reykjavik + 2 Nights Luxury Countryside Aurora Lodge on the South Coast',
                'important_info' => 'Northern Lights (Aurora Borealis) are a natural solar and atmospheric phenomenon; while our Super-Jeep guides actively track clear-sky microclimates across two dedicated nights plus countryside lodge wake-up calls, sightings cannot be guaranteed by nature. Waterproof thermal outerwear guidance is supplied before departure.',
                'description' => <<<'MD'
## Arctic Skies, Steaming Mineral Waters & Elemental Drama

Experience winter or autumn **Iceland** in cosy Nordic luxury. Rather than confining you to large highway buses, this six-day retreat blends downtown **Reykjavik's** acclaimed culinary and geothermal spa culture with two nights in a dark-sky South Coast lodge—complete with private aurora wake-up alerts, Super-Jeep highland capability, and VIP passes to both **Sky Lagoon** and the **Blue Lagoon**.
MD,
                'inclusions' => [
                    '5 nights upscale Nordic boutique & dark-sky lodge accommodation with daily artisanal breakfast',
                    'Private Keflavik International Airport (KEF) transfers including Blue Lagoon VIP Comfort/Premium entry',
                    'Sky Lagoon 7-Step Skjól Geothermal Ritual overlooking the North Atlantic Ocean',
                    'Private Super-Jeep Northern Lights expedition with hot Icelandic chocolate and aurora photography tripod assistance',
                    'Full-day Golden Circle tour including Thingvellir, Geysir, Gullfoss & tomato greenhouse lunch at Friðheimar',
                    'South Coast waterfalls (Seljalandsfoss & Skógafoss), Vik black-sand beach, and glacier walk experience',
                ],
                'exclusions' => [
                    'International flights to Keflavik (KEF) and Schengen visa fees',
                    'Thermal winter boots/parkas (available for pre-booked rental in Reykjavik if preferred)',
                    'Unscheduled evening dinners in Reykjavik',
                    'Comprehensive winter travel insurance',
                ],
                'faqs' => [
                    ['question' => 'What if clouds block the Northern Lights on our scheduled Super-Jeep evening?', 'answer' => 'Because we schedule your first Super-Jeep hunt early in the itinerary AND spend two nights at a dark-sky countryside lodge away from Reykjavik streetlights, you enjoy multiple evening opportunities during your stay.'],
                    ['question' => 'How cold does Reykjavik actually feel during Aurora season?', 'answer' => 'Thanks to the North Atlantic Gulf Stream, coastal Reykjavik winters average around -2°C to +4°C—milder than Toronto or Chicago—though windproof outer layers and warm boots are essential near waterfalls.'],
                    ['question' => 'Which visa covers travel to Iceland?', 'answer' => 'Iceland is a member of the Schengen Area. Our visa advisory team provides full checklist guidance for the appropriate Schengen diplomatic mission representing Iceland in your country of residence.'],
                ],
                'gallery' => [
                    ['file' => 'iceland.jpg', 'alt' => 'Cascading Icelandic waterfall framed by volcanic basalt cliffs'],
                    ['file' => 'spa.jpg', 'alt' => 'Warm mineral-rich geothermal wellness sanctuary'],
                    ['file' => 'mountains.jpg', 'alt' => 'Snow-covered volcanic peaks beneath crisp Arctic twilight'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Arrival at Keflavik, Sky Lagoon Ocean Ritual & Reykjavik Check-In', 'description' => 'Land at Keflavik Airport and transfer to Reykjavik, unwinding from your flight in the oceanfront infinity geothermal waters and turf-house sauna of Sky Lagoon.', 'meals' => 'None', 'overnight' => 'Design Boutique Hotel, Reykjavik'],
                    ['day_number' => 2, 'title' => 'Reykjavik Harbour Culture & Private Super-Jeep Aurora Hunt', 'description' => 'Explore Hallgrímskirkja, Harpa Glass Concert Hall, and artisan bakeries by day. After dinner, board a high-clearance Super-Jeep tracking clear skies across lava plains for dancing green aurora ribbons.', 'meals' => 'Breakfast', 'overnight' => 'Design Boutique Hotel, Reykjavik'],
                    ['day_number' => 3, 'title' => 'Golden Circle Tectonic Wonders & Greenhouse Dining to South Coast', 'description' => 'Walk between continents at Thingvellir, watch Strokkur erupt skyward, savor geothermal greenhouse soup at Friðheimar, admire Gullfoss, and check into your secluded South Coast aurora lodge.', 'meals' => 'Breakfast, Greenhouse Lunch', 'overnight' => 'Countryside Aurora Lodge, South Coast'],
                    ['day_number' => 4, 'title' => 'Waterfalls, Black-Sand Reynisfjara & Sólheimajökull Glacier Walk', 'description' => 'Admire thundering Skógafoss and Seljalandsfoss, strap on crampons with a certified glacier guide on Sólheimajökull\'s blue ice formations, and visit Vik\'s hexagonal basalt columns.', 'meals' => 'Breakfast, Lodge Dinner', 'overnight' => 'Countryside Aurora Lodge, South Coast'],
                    ['day_number' => 5, 'title' => 'Blue Lagoon Silica Immersion & Nordic Farewell Evening', 'description' => 'Return across moss-blanketed lava fields on the Reykjanes Peninsula for an unhurried soak in the iconic Milky-Blue Lagoon before a celebratory Reykjavik tasting dinner.', 'meals' => 'Breakfast', 'overnight' => 'Design Boutique Hotel, Reykjavik'],
                    ['day_number' => 6, 'title' => 'Arctic Morning & Private Keflavik Airport Departure', 'description' => 'Transfer privately to Keflavik International Airport in time for your onward European or transatlantic connections.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-02-14', 'returns_on' => '2027-02-19', 'price' => 3450.00, 'seats' => 8, 'status' => 'limited'],
                    ['departs_on' => '2027-10-17', 'returns_on' => '2027-10-22', 'price' => 3450.00, 'seats' => 10, 'status' => 'open'],
                    ['departs_on' => '2027-11-21', 'returns_on' => '2027-11-26', 'price' => 3450.00, 'seats' => 10, 'status' => 'open'],
                ],
            ],

            // 9. Cape Town MICE & Executive Summit (is_featured: false)
            [
                'slug' => 'cape-town-table-mountain-franschhoek-executive-summit',
                'title' => 'Cape Town, Table Mountain & Franschhoek Executive Summit',
                'destination' => 'cape-town',
                'category' => 'mice',
                'country' => 'South Africa',
                'featured_image' => 'cape-town.jpg',
                'short_description' => 'A turnkey five-day corporate retreat and incentive programme combining V&A Waterfront boardrooms, Cape Point coastal touring, and Franschhoek vineyard gala dining.',
                'price' => 2890.00,
                'discount_price' => null,
                'duration' => '5 Days / 4 Nights',
                'days' => 5,
                'nights' => 4,
                'max_travellers' => 40,
                'is_featured' => false,
                'accommodation' => '4 Nights 5-Star Executive Hotel at the V&A Waterfront, Cape Town',
                'important_info' => 'Package pricing is benchmarked on a minimum delegation of 10 executives sharing or in single-supplement upgrades. AV specifications, branded signage, and keynote staging can be customised to your corporate brief.',
                'description' => <<<'MD'
## Where Boardroom Strategy Meets World-Class Incentive Hospitality

Designed for leadership retreats, board strategy offsites, and top-performer incentive delegations, this five-day **Cape Town** MICE programme seamlessly integrates morning executive conference sessions at the **V&A Waterfront** with unforgettable afternoon team rewards—sunset sails off Clifton, scenic Chapman's Peak drives, and private estate dining in **Franschhoek**.
MD,
                'inclusions' => [
                    '4 nights 5-star V&A Waterfront hotel accommodation with full executive breakfast',
                    'Dedicated protocol airport meet-and-assist and private executive coach transfers from CPT Airport',
                    'Two half-day plenary boardroom packages including high-speed Wi-Fi, 4K projection, and barista breaks',
                    'Fast-track Table Mountain Aerial Cableway tickets and private sunset catamaran charter from V&A Marina',
                    'Full-day Cape Peninsula excursion via Chapman\'s Peak to Cape Point and Boulders Beach penguin colony',
                    'Private Winelands incentive day in Franschhoek & Stellenbosch concluding with an awards gala dinner',
                ],
                'exclusions' => [
                    'International return airfares to Cape Town (CPT) and South African e-Visa / consular fees',
                    'Single-occupancy room supplement where private executive rooms are requested ($540 per delegate)',
                    'Bespoke stage fabrication, live entertainment bands, or external keynote speaker honoraria',
                    'Corporate travel insurance',
                ],
                'faqs' => [
                    ['question' => 'Can every executive have a private single-occupancy room?', 'answer' => 'Yes—for corporate boards and C-suite retreats, most clients select our single-occupancy room configuration, which we invoice transparently alongside shared plenary costs.'],
                    ['question' => 'Can Borderless Priority Tours issue corporate invoices and handle group flight ticketing from Lagos?', 'answer' => 'Yes, we provide consolidated corporate invoicing, group PNR airline seat blocks, and visa documentation support for the entire delegation.'],
                    ['question' => 'Can we swap a conference morning for golf or shark-cage/whale excursions?', 'answer' => 'Every MICE itinerary is modular—golf tee times at Erinvale or Steenberg and seasonal Hermanus whale-watching can be substituted effortlessly.'],
                ],
                'gallery' => [
                    ['file' => 'conference.jpg', 'alt' => 'Executive conference hall prepared for an international leadership summit'],
                    ['file' => 'dining.jpg', 'alt' => 'Private Winelands estate table prepared for a corporate awards dinner'],
                    ['file' => 'hotel-pool.jpg', 'alt' => 'Luxury waterfront hotel terrace overlooking Cape Town'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Protocol Arrival at Cape Town International & Waterfront Sunset Sail', 'description' => 'Branded meet-and-greet at CPT arrivals, private transfer to the V&A Waterfront, and a relaxed sunset champagne catamaran cruise beneath Table Mountain.', 'meals' => 'Welcome Canapés & Dinner', 'overnight' => '5-Star Hotel, V&A Waterfront'],
                    ['day_number' => 2, 'title' => 'Executive Strategy Session I & Table Mountain Summit Panorama', 'description' => 'Morning plenary conference session with gourmet networking lunch, followed by fast-track ascent up Table Mountain and dinner in Camps Bay.', 'meals' => 'Breakfast, Working Lunch', 'overnight' => '5-Star Hotel, V&A Waterfront'],
                    ['day_number' => 3, 'title' => 'Executive Strategy Session II & Cape Peninsula Coastal Drive', 'description' => 'Conclude mid-week sessions before driving scenic Chapman\'s Peak to Cape of Good Hope Nature Reserve and Boulders Beach.', 'meals' => 'Breakfast, Coastal Seafood Lunch', 'overnight' => '5-Star Hotel, V&A Waterfront'],
                    ['day_number' => 4, 'title' => 'Franschhoek Wine Tram Experience & Corporate Gala Awards Dinner', 'description' => 'Spend a rewarding incentive day amid historic Cape Dutch estates in Franschhoek and Stellenbosch, culminating in a private cellar awards dinner.', 'meals' => 'Breakfast, Cellar Gala Dinner', 'overnight' => '5-Star Hotel, V&A Waterfront'],
                    ['day_number' => 5, 'title' => 'Zeitz MOCAA Morning & Coordinated Delegation Departures', 'description' => 'Optional morning visit to Zeitz Museum of Contemporary Art Africa or Watershed craft market before staggered executive transfers to Cape Town Airport.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-03-15', 'returns_on' => '2027-03-19', 'price' => 2890.00, 'seats' => 24, 'status' => 'open'],
                    ['departs_on' => '2027-06-07', 'returns_on' => '2027-06-11', 'price' => 2690.00, 'seats' => 30, 'status' => 'open'],
                    ['departs_on' => '2027-11-08', 'returns_on' => '2027-11-12', 'price' => 2990.00, 'seats' => 16, 'status' => 'limited'],
                ],
            ],

            // 10. New York Manhattan Family & Cultural Immersion (is_featured: false)
            [
                'slug' => 'new-york-manhattan-executive-cultural-immersion',
                'title' => 'New York Manhattan Executive & Cultural Immersion',
                'destination' => 'new-york-city',
                'category' => 'family-vacations',
                'country' => 'United States',
                'featured_image' => 'new-york.jpg',
                'short_description' => 'Six vibrant nights and days in Midtown Manhattan featuring Broadway house seats, private Statue of Liberty harbour cruising, Central Park, and VIP observatory views.',
                'price' => 3650.00,
                'discount_price' => null,
                'duration' => '6 Days / 5 Nights',
                'days' => 6,
                'nights' => 5,
                'max_travellers' => 8,
                'is_featured' => false,
                'accommodation' => '5 Nights 5-Star Luxury Hotel near Central Park South / Fifth Avenue, Manhattan',
                'important_info' => 'Travellers must hold a valid US B1/B2 Visitor Visa or ESTA eligibility prior to booking non-refundable travel dates. US visa interview wait times vary significantly by consulate; consult our US Visa Desk early if you do not already hold an active visa.',
                'description' => <<<'MD'
## Experience Manhattan With Zero Queue Stress

Perfect for families with school-age children or couples celebrating an urban escape, this six-day **New York City** package combines a flagship Midtown address near **Central Park** with private Cadillac Escalade airport transfers, orchestra-level **Broadway** tickets, VIP timed entry to **Summit One Vanderbilt**, and private guiding through Manhattan's most storied neighbourhoods.
MD,
                'inclusions' => [
                    '5 nights 5-star Midtown Manhattan hotel accommodation including daily American breakfast',
                    'Private luxury SUV airport transfers from JFK, Newark (EWR), or LaGuardia (LGA)',
                    'Orchestra or front-mezzanine seats to a flagship Broadway musical (e.g., The Lion King or Aladdin)',
                    'VIP timed sunset admission to Summit One Vanderbilt sky observatory',
                    'Private 4-hour chauffeured Manhattan architectural highlights tour from Harlem to Lower Manhattan & 9/11 Memorial',
                    'Statue of Liberty & Ellis Island Express cruise or private Hudson twilight sailboat upgrade',
                ],
                'exclusions' => [
                    'International flights to New York and US B1/B2 visa MRV fees',
                    'New York hotel destination/resort fees where charged locally at check-out',
                    'Lunches, dinners, and personal Fifth Avenue or Woodbury Common shopping',
                    'Comprehensive US medical & travel insurance',
                ],
                'faqs' => [
                    ['question' => 'Should we hold an active US visa before confirming this tour?', 'answer' => 'Yes—if you do not currently hold a valid US B1/B2 visa or ESTA-eligible passport, we recommend completing your US visa process first due to variable embassy interview calendars.'],
                    ['question' => 'Can we add a private shopping day at Woodbury Common Premium Outlets?', 'answer' => 'Yes! A private SUV chauffeur disposal for 8 hours to Woodbury Common is one of our most requested Day 5 add-ons.'],
                    ['question' => 'Can we combine New York with Washington, D.C. or Orlando?', 'answer' => 'Easily—Amtrak Acela First Class connects Penn Station to Washington, D.C. in under 3 hours, and direct 2.5-hour flights connect to Orlando theme parks.'],
                ],
                'gallery' => [
                    ['file' => 'chauffeur.jpg', 'alt' => 'Private luxury chauffeur greeting guests for an executive city transfer'],
                    ['file' => 'dining.jpg', 'alt' => 'Manhattan skyline dining experience at dusk'],
                    ['file' => 'family.jpg', 'alt' => 'Family enjoying a memorable international holiday together'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Touchdown in New York & Fifth Avenue Evening Stroll', 'description' => 'Meet your private SUV chauffeur inside JFK or Newark arrivals and transfer to Central Park South. Enjoy a gentle evening stroll past Rockefeller Center and Fifth Avenue.', 'meals' => 'None', 'overnight' => '5-Star Hotel, Midtown Manhattan'],
                    ['day_number' => 2, 'title' => 'Private Manhattan Icons Tour & Summit One Vanderbilt Sunset', 'description' => 'Explore Lincoln Center, Central Park Strawberry Fields, Grand Central Terminal, SoHo cast-iron districts, and the 9/11 Memorial with your private guide, ascending Summit One Vanderbilt at golden hour.', 'meals' => 'Breakfast', 'overnight' => '5-Star Hotel, Midtown Manhattan'],
                    ['day_number' => 3, 'title' => 'Statue of Liberty Harbour Cruise & Broadway Curtain Call', 'description' => 'Sail across New York Harbor to Liberty Island and the Brooklyn waterfront in the morning, followed by pre-theatre dining and prime orchestra seating on Broadway.', 'meals' => 'Breakfast', 'overnight' => '5-Star Hotel, Midtown Manhattan'],
                    ['day_number' => 4, 'title' => 'Museum Mile Masterpieces & Central Park Horse-Carriage or Pedicab', 'description' => 'Enjoy curated admission to The Metropolitan Museum of Art or American Museum of Natural History, followed by a relaxed afternoon through Central Park.', 'meals' => 'Breakfast', 'overnight' => '5-Star Hotel, Midtown Manhattan'],
                    ['day_number' => 5, 'title' => 'High Line, Chelsea Market & Personal Shopping Day', 'description' => 'Walk the elevated High Line park from Hudson Yards to Chelsea Market, leaving the afternoon open for flagship shopping or an optional Woodbury Common luxury outlet trip.', 'meals' => 'Breakfast', 'overnight' => '5-Star Hotel, Midtown Manhattan'],
                    ['day_number' => 6, 'title' => 'Manhattan Farewell & Private SUV Transfer to JFK / Newark', 'description' => 'Enjoy breakfast overlooking Midtown before your chauffeur transfers you smoothly to the airport.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-04-18', 'returns_on' => '2027-04-23', 'price' => 3650.00, 'seats' => 8, 'status' => 'open'],
                    ['departs_on' => '2027-07-18', 'returns_on' => '2027-07-23', 'price' => 3650.00, 'seats' => 8, 'status' => 'open'],
                    ['departs_on' => '2027-12-05', 'returns_on' => '2027-12-10', 'price' => 3980.00, 'seats' => 6, 'status' => 'limited'],
                ],
            ],

            // 11. Sydney & Great Barrier Reef Fixed Departure (is_featured: false)
            [
                'slug' => 'sydney-harbour-great-barrier-reef-cruise-and-stay',
                'title' => 'Sydney Harbour & Great Barrier Reef Cruise-and-Stay',
                'destination' => 'sydney-and-great-barrier-reef',
                'category' => 'fixed-departure-tours',
                'country' => 'Australia',
                'featured_image' => 'great-barrier-reef.jpg',
                'short_description' => 'Eight sun-drenched days linking Sydney Harbour luxury yachting and the Opera House with Port Douglas, the Outer Great Barrier Reef, and ancient Daintree Rainforest.',
                'price' => 5190.00,
                'discount_price' => null,
                'duration' => '8 Days / 7 Nights',
                'days' => 8,
                'nights' => 7,
                'max_travellers' => 14,
                'is_featured' => false,
                'accommodation' => '4 Nights 5-Star Harbour-View Hotel in Circular Quay, Sydney + 3 Nights Luxury Tropical Resort in Port Douglas, Queensland',
                'important_info' => 'Australian Visitor Visa (Subclass 600) is required prior to travel for most passport holders; our Australia Visa Desk assists with complete online ImmiAccount preparation. Domestic flights between Sydney and Cairns are included.',
                'description' => <<<'MD'
## Two UNESCO Icons in One Effortless Australian Journey

Experience the quintessential Australian pairing: four nights on glittering **Sydney Harbour**—complete with a VIP backstage Sydney Opera House tour, private motor-yacht lunch cruise, and Blue Mountains excursion—followed by three tropical nights in **Port Douglas** exploring the living coral gardens of the **Outer Great Barrier Reef** and the world's oldest tropical rainforest in **Daintree**.
MD,
                'inclusions' => [
                    '7 nights 5-star accommodation across Sydney Circular Quay and Port Douglas with daily gourmet breakfast',
                    'Domestic flight from Sydney (SYD) to Cairns (CNS) including 23 kg checked baggage and private transfers',
                    'VIP architectural tour of the Sydney Opera House and private harbour motor-yacht lunch cruise',
                    'Full-day small-group Blue Mountains wildlife & Three Sisters excursion with Featherdale koala encounter',
                    'Outer Great Barrier Reef luxury sailing/catamaran expedition with marine biologist snorkelling & buffet lunch',
                    'Full-day Daintree Rainforest, Mossman Gorge Indigenous Dreamtime walk, and Daintree River crocodile cruise',
                ],
                'exclusions' => [
                    'International long-haul flights to Sydney and homeward from Cairns/Sydney',
                    'Australian Subclass 600 Visitor Visa consular fee',
                    'Optional scenic helicopter flight over Heart Reef or Sydney Harbour BridgeClimb',
                    'Travel insurance and unscheduled evening meals',
                ],
                'faqs' => [
                    ['question' => 'Do I need to be an experienced swimmer to enjoy the Great Barrier Reef day?', 'answer' => 'Not at all—our reef vessels feature semi-submersible glass-bottom coral viewers, underwater observatories, buoyancy vests, and shallow coral-cay platforms alongside guided snorkelling.'],
                    ['question' => 'What is the best flight routing from Lagos to Sydney?', 'answer' => 'One-stop connections via Doha, Dubai, adds smooth lounge transit directly into Sydney Kingsford Smith Airport; our Flight Desk quotes Business and Economy options alongside your tour.'],
                    ['question' => 'Can we add Auckland and Queenstown in New Zealand onto the end of this trip?', 'answer' => 'Yes—a short 3-hour trans-Tasman flight connects Sydney directly to Auckland or Queenstown for a 5-night New Zealand extension.'],
                ],
                'gallery' => [
                    ['file' => 'sydney.jpg', 'alt' => 'Sydney Opera House white sails and Harbour Bridge sparkling across the water'],
                    ['file' => 'cruise-ship.jpg', 'alt' => 'Luxury ocean vessel gliding into a sun-drenched Pacific harbour'],
                    ['file' => 'cruise-port.jpg', 'alt' => 'Yachts anchored along a clear tropical coastal marina'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'Touchdown in Sydney & Circular Quay Harbour Evening', 'description' => 'Private chauffeur greeting at Sydney Airport and transfer to The Rocks / Circular Quay. Settle into your harbour-view room watching ferries glide past the Opera House.', 'meals' => 'Welcome Harbour Dinner', 'overnight' => '5-Star Harbour Hotel, Sydney'],
                    ['day_number' => 2, 'title' => 'Sydney Opera House VIP Tour & Private Harbour Yacht Lunch', 'description' => 'Go behind the curtains of the UNESCO-listed Sydney Opera House before stepping aboard a sleek motor yacht to cruise secluded harbour bays over a freshly shucked seafood lunch.', 'meals' => 'Breakfast, Yacht Lunch', 'overnight' => '5-Star Harbour Hotel, Sydney'],
                    ['day_number' => 3, 'title' => 'Blue Mountains Eucalyptus Valleys & Australian Wildlife', 'description' => 'Meet koalas and kangaroos up close before ascending into the Blue Mountains for dramatic Three Sisters cliff vistas and scenic cableway rides.', 'meals' => 'Breakfast, Mountain Lunch', 'overnight' => '5-Star Harbour Hotel, Sydney'],
                    ['day_number' => 4, 'title' => 'Bondi Coastal Breeze & Leisurely Sydney Afternoon', 'description' => 'Visit Bondi Beach and Icebergs overlooks in the morning, with a free afternoon for Barangaroo dining, Queen Victoria Building boutiques, or an optional Harbour BridgeClimb.', 'meals' => 'Breakfast', 'overnight' => '5-Star Harbour Hotel, Sydney'],
                    ['day_number' => 5, 'title' => 'Flight to Tropical North Queensland & Coastal Drive to Port Douglas', 'description' => 'Fly north to Cairns and trace the palm-lined Captain Cook Highway along the Coral Sea to laid-back, upscale Port Douglas.', 'meals' => 'Breakfast', 'overnight' => 'Luxury Tropical Resort, Port Douglas'],
                    ['day_number' => 6, 'title' => 'Outer Great Barrier Reef Coral Gardens Expedition', 'description' => 'Cruise out to pristine Outer Reef moorings at Agincourt or Opal Reef to snorkel giant clam gardens, vivid coral bommies, and tropical marine life with reef naturalists.', 'meals' => 'Breakfast, Tropical Reef Lunch', 'overnight' => 'Luxury Tropical Resort, Port Douglas'],
                    ['day_number' => 7, 'title' => 'Ancient Daintree Rainforest & Mossman Gorge Indigenous Walk', 'description' => 'Experience a traditional Kuku Yalanji smoke welcome at Mossman Gorge, cruise the Daintree River watching for estuarine crocodiles, and walk rainforest canopies meeting the reef at Cape Tribulation.', 'meals' => 'Breakfast, Rainforest Lunch, Farewell Dinner', 'overnight' => 'Luxury Tropical Resort, Port Douglas'],
                    ['day_number' => 8, 'title' => 'Tropical Farewell & Cairns Airport Departure', 'description' => 'Enjoy a relaxed morning beneath frangipani trees before private coastal transfer to Cairns Airport for onward international connections.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-05-23', 'returns_on' => '2027-05-30', 'price' => 5190.00, 'seats' => 12, 'status' => 'open'],
                    ['departs_on' => '2027-09-05', 'returns_on' => '2027-09-12', 'price' => 5190.00, 'seats' => 10, 'status' => 'open'],
                    ['departs_on' => '2027-11-07', 'returns_on' => '2027-11-14', 'price' => 5350.00, 'seats' => 6, 'status' => 'limited'],
                ],
            ],

            // 12. Dubai Executive Health Screening & Recovery Retreat (Medical Tourism, is_featured: false)
            [
                'slug' => 'dubai-executive-health-screening-recovery-retreat',
                'title' => 'Dubai Executive Health Screening & Recovery Retreat',
                'destination' => 'dubai-and-uae',
                'category' => 'medical-tourism',
                'country' => 'United Arab Emirates',
                'featured_image' => 'medical-reception.jpg',
                'short_description' => 'A discreet five-day preventative health and wellness travel package pairing JCI-accredited executive diagnostics coordination in Dubai with serene five-star coastal recovery.',
                'price' => 3200.00,
                'discount_price' => null,
                'duration' => '5 Days / 4 Nights',
                'days' => 5,
                'nights' => 4,
                'max_travellers' => 4,
                'is_featured' => false,
                'accommodation' => '4 Nights Quiet Luxury Wellness Suite or One-Bedroom Serviced Residence in Jumeirah / Dubai Healthcare City Corridor',
                'important_info' => 'Borderless Priority Care facilitates travel logistics, hospital international-patient desk appointments, private transfers, and recovery accommodation. Clinical assessments, diagnostic protocols, and any additional specialist procedures are determined and billed solely by the independent JCI-accredited healthcare facility.',
                'description' => <<<'MD'
## Proactive Executive Diagnostics Paired With Restorative Comfort

Designed through **Borderless Priority Care** for busy executives, founders, and couples prioritising annual preventative health, this five-day **Dubai** retreat removes the stress from international medical check-ups. We coordinate your VIP international-patient appointment at an accredited Dubai hospital centre alongside quiet five-star suite accommodation, private chauffeur transfers to every clinical visit, and gentle post-screening wellness rest.
MD,
                'inclusions' => [
                    '4 nights luxury wellness hotel suite or serviced residence with nutritious à la carte breakfast',
                    'VIP airport meet-and-assist at Dubai International (DXB) and private luxury sedan transfers',
                    'Dedicated chauffeur transfers between your residence and the accredited hospital international patient lounge',
                    'Pre-arrival medical travel coordination & scheduling of core comprehensive executive health screening package',
                    'Companion hospitality support and gentle restorative coastal wellness spa session (non-clinical)',
                    '24/7 Borderless Priority Care travel concierge throughout your stay in Dubai',
                ],
                'exclusions' => [
                    'International flights to Dubai and UAE medical/tourist entry visa fees',
                    'Additional clinical procedures, advanced imaging, prescriptions, or specialist interventions recommended beyond core screening',
                    'Personal companion shopping and unscheduled meals',
                    'International travel & medical complication insurance',
                ],
                'faqs' => [
                    ['question' => 'Does Borderless Priority Tours provide medical advice or choose my treatment?', 'answer' => 'No. Borderless Priority Tours is a travel facilitator, not a healthcare provider. All medical advice, diagnostic selection, and clinical consultations occur directly between you and licensed physicians at the accredited partner hospital.'],
                    ['question' => 'Can a spouse or family companion travel with me on the same accommodation booking?', 'answer' => 'Yes—our suite and residence options comfortably accommodate an accompanying spouse or relative, and we can arrange optional companion city tours while you attend morning diagnostics.'],
                    ['question' => 'Can this retreat be customized for Turkey, India, the UK, or Egypt instead of Dubai?', 'answer' => 'Yes! Submit an enquiry via our Borderless Priority Care medical tourism page and our team will tailor travel and hospital-introduction logistics for your preferred destination.'],
                ],
                'gallery' => [
                    ['file' => 'doctor.jpg', 'alt' => 'International specialist physician reviewing preventative health consultation notes'],
                    ['file' => 'spa.jpg', 'alt' => 'Tranquil wellness lounge designed for restful recovery'],
                    ['file' => 'dubai-coast.jpg', 'alt' => 'Calm Arabian Gulf shoreline along Dubai\'s Jumeirah coast'],
                ],
                'itinerary' => [
                    ['day_number' => 1, 'title' => 'VIP Airport Fast-Track & Quiet Suite Check-In', 'description' => 'Meet our protocol representative at DXB arrivals for smooth immigration transition and private sedan transfer to your serene hotel residence. Light evening rest ahead of morning fasting labs.', 'meals' => 'Light Wellness Welcome', 'overnight' => '5-Star Wellness Residence, Dubai'],
                    ['day_number' => 2, 'title' => 'Comprehensive Executive Health Screening at Partner Hospital', 'description' => 'Chauffeured transfer to the hospital\'s VIP International Patient Lounge for scheduled blood panels, cardiac profiling, imaging, and physician consultations, followed by nutritious post-fasting lunch and suite rest.', 'meals' => 'Hospital Lounge Refreshment', 'overnight' => '5-Star Wellness Residence, Dubai'],
                    ['day_number' => 3, 'title' => 'Restorative Coastal Downtime & Gentle Thalasso/Thermal Wellness', 'description' => 'Enjoy an unhurried day by the sea with gentle hydrotherapy or relaxation treatments while laboratory analyses are finalised.', 'meals' => 'Breakfast', 'overnight' => '5-Star Wellness Residence, Dubai'],
                    ['day_number' => 4, 'title' => 'Physician Results Review & Peaceful Evening Marina Stroll', 'description' => 'Return privately (or connect via executive tele-review) with your attending hospital physician to receive your comprehensive health dossier and lifestyle roadmap, leaving the evening free for coastal dining.', 'meals' => 'Breakfast', 'overnight' => '5-Star Wellness Residence, Dubai'],
                    ['day_number' => 5, 'title' => 'Unhurried Morning & Private DXB Departure Transfer', 'description' => 'Enjoy a nourishing breakfast and late morning check-out coordination where available before chauffeured transfer to Dubai International Airport.', 'meals' => 'Breakfast', 'overnight' => 'Departure'],
                ],
                'departures' => [
                    ['departs_on' => '2027-03-08', 'returns_on' => '2027-03-12', 'price' => 3200.00, 'seats' => 4, 'status' => 'open'],
                    ['departs_on' => '2027-06-14', 'returns_on' => '2027-06-18', 'price' => 3200.00, 'seats' => 4, 'status' => 'open'],
                    ['departs_on' => '2027-10-11', 'returns_on' => '2027-10-15', 'price' => 3200.00, 'seats' => 4, 'status' => 'open'],
                ],
            ],
        ];

        foreach ($tours as $idx => $item) {
            $tour = Tour::withTrashed()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'destination_id' => $destinations[$item['destination']]->id,
                    'tour_category_id' => $categories[$item['category']]->id,
                    'title' => $item['title'],
                    'country' => $item['country'],
                    'featured_image' => $this->seedImage($item['featured_image']),
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'currency' => 'USD',
                    'discount_price' => $item['discount_price'],
                    'duration' => $item['duration'],
                    'days' => $item['days'],
                    'nights' => $item['nights'],
                    'accommodation' => $item['accommodation'],
                    'inclusions' => $item['inclusions'],
                    'exclusions' => $item['exclusions'],
                    'important_info' => $item['important_info'],
                    'terms' => $standardTerms,
                    'faqs' => $item['faqs'],
                    'max_travellers' => $item['max_travellers'],
                    'is_featured' => $item['is_featured'],
                    'is_published' => true,
                    'sort_order' => $idx + 1,
                    'seo_title' => $item['title'].' | Borderless Priority Tours',
                    'seo_description' => $item['short_description'],
                    'deleted_at' => null,
                ]
            );

            // Sync TourImage gallery idempotently by sort_order
            $maxGalleryOrder = count($item['gallery']);
            TourImage::where('tour_id', $tour->id)->where('sort_order', '>', $maxGalleryOrder)->delete();
            foreach ($item['gallery'] as $gIdx => $photo) {
                TourImage::updateOrCreate(
                    ['tour_id' => $tour->id, 'sort_order' => $gIdx + 1],
                    [
                        'path' => $this->seedImage($photo['file']),
                        'alt' => $photo['alt'],
                    ]
                );
            }

            // Sync TourItinerary day-by-day idempotently by day_number
            $maxDays = count($item['itinerary']);
            TourItinerary::where('tour_id', $tour->id)->where('day_number', '>', $maxDays)->delete();
            foreach ($item['itinerary'] as $day) {
                TourItinerary::updateOrCreate(
                    ['tour_id' => $tour->id, 'day_number' => $day['day_number']],
                    [
                        'title' => $day['title'],
                        'description' => $day['description'],
                        'meals' => $day['meals'],
                        'overnight' => $day['overnight'],
                        'sort_order' => $day['day_number'],
                    ]
                );
            }

            // Sync TourDeparture dates idempotently by departs_on
            $departureDates = array_column($item['departures'], 'departs_on');
            TourDeparture::where('tour_id', $tour->id)->whereNotIn('departs_on', $departureDates)->delete();
            foreach ($item['departures'] as $dep) {
                TourDeparture::updateOrCreate(
                    ['tour_id' => $tour->id, 'departs_on' => $dep['departs_on']],
                    [
                        'returns_on' => $dep['returns_on'],
                        'price' => $dep['price'],
                        'seats' => $dep['seats'],
                        'status' => $dep['status'],
                    ]
                );
            }
        }
    }

    protected function seedVisaServices(): void
    {
        $priceNote = 'Contact our visa desk for current consular & service fee breakdown';
        $sovereignProcessingNote = 'Processing timelines vary depending on embassy, high commission, or immigration authority workload, applicant nationality, biometric appointment availability, and seasonal travel volume. All visa issuance decisions, validity durations, and final entry permissions rest exclusively with the respective sovereign immigration authorities—Borderless Priority Tours provides professional advisory and documentation preparation without guaranteeing approval or fixed turnaround dates.';

        $visas = [
            // 10 Global Visa Destinations (is_uae_deal = false, is_featured = true)
            [
                'slug' => 'united-arab-emirates-visa',
                'title' => 'United Arab Emirates Visa Assistance',
                'country' => 'United Arab Emirates',
                'category' => 'Tourist & Business Entry Advisory',
                'image' => 'dubai-skyline.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'Comprehensive documentation review and electronic tourist or business visit visa submission support for Dubai, Abu Dhabi, and all seven emirates.',
                'description' => <<<'MD'
## Seamless Travel Preparation for Dubai & The Seven Emirates

Whether you are travelling to the **United Arab Emirates** for a family beachfront vacation, luxury shopping break, international trade exhibition, or executive health check-up, our Lagos visa advisory team verifies every requirement under active UAE ICP and GDRFA entry directives before lodging your file through authorised channels.

### How Our UAE Visa Desk Assists You
- Pre-screening your passport validity, travel history, confirmed accommodation, and return ticket compliance;
- Guiding families, corporate delegates, and solo travellers on current sponsor/airline or hotel-linked filing pathways;
- Reviewing all uploaded bio-data scans and photographs for legibility and format accuracy to prevent avoidable technical rejections.
MD,
                'requirements' => [
                    'International passport valid for at least 6 months beyond your intended UAE entry date',
                    'Confirmed return or onward airline reservation matching your intended stay window',
                    'Verifiable hotel reservation or UAE host residential tenancy/Emirates ID documentation where applicable',
                    'Compliance with current UAE nationality-specific financial, age, or family-accompaniment rules',
                    'Clear travel purpose statement (tourism, family visit, conference, or medical consultation)',
                ],
                'documents' => [
                    'High-resolution colour scan of passport bio-data page (and observation page if applicable)',
                    'Recent studio-quality passport photograph on a plain white background',
                    'Confirmed round-trip flight itinerary and hotel accommodation voucher',
                    'Personal or corporate bank statement / employment introduction letter where required by current UAE directives',
                    'Birth certificate and parents\' marriage certificate for accompanying minor children',
                    'Completed Borderless Priority Tours visa intake questionnaire',
                ],
            ],
            [
                'slug' => 'united-kingdom-visa',
                'title' => 'United Kingdom Visa Assistance',
                'country' => 'United Kingdom',
                'category' => 'Standard Visitor & Family Visa Advisory',
                'image' => 'london.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'Structured UKVI Standard Visitor application guidance, financial narrative auditing, document checklist review, and biometric centre appointment booking.',
                'description' => <<<'MD'
## Methodical Preparation for UK Standard Visitor Applications

Applying for a **United Kingdom Standard Visitor Visa** (6-month or long-term 2-, 5-, and 10-year multi-entry categories) demands clear, consistent alignment between your stated income, bank statements, family/economic ties to your country of residence, and realistic trip costing.

### What Our UK Advisory Covers
- Detailed review of employment, business registration (CAC), tax, and six-month financial records to identify unexplained lump-sum deposits before submission;
- Accurate completion of the official GOV.UK online visitor form based on your verified disclosures;
- Biometric appointment scheduling and digital document upload formatting for the designated UK Visa Application Centre in Lagos or Abuja.
MD,
                'requirements' => [
                    'Valid international passport with at least 6 months validity and a clean blank page on both sides',
                    'Demonstrable economic, professional, and family ties to your home country showing clear intent to return',
                    'Consistent 6-month personal financial history clearly reflecting declared salary or business income',
                    'Realistic trip budget proportional to disposable monthly income',
                    'In-person attendance at the designated UK biometric Visa Application Centre',
                ],
                'documents' => [
                    'Current international passport and previous passports showing prior travel history',
                    'Employer introduction letter, approved leave letter, last 6 months payslips, or CAC registration & tax clearance for business owners',
                    '6 months personal (and where relevant, corporate) stamped bank statements',
                    'Provisional hotel itinerary or UK host invitation letter with host passport/immigration status & council tax/utility proof',
                    'Marriage certificate, children\'s birth certificates, or property/asset documentation demonstrating home ties',
                    'Completed UK visa advisory intake form',
                ],
            ],
            [
                'slug' => 'canada-visa',
                'title' => 'Canada Visa Assistance',
                'country' => 'Canada',
                'category' => 'Temporary Resident (Visitor) Visa Advisory',
                'image' => 'toronto.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'End-to-end IRCC portal guidance, letter-of-explanation structuring, family-tie documentation audit, and VFS biometric scheduling for Canadian visitor visas.',
                'description' => <<<'MD'
## Comprehensive IRCC Visitor File Structuring

Canadian **Temporary Resident Visa (TRV)** assessments by Immigration, Refugees and Citizenship Canada (IRCC) rely exclusively on your submitted digital dossier—there is ordinarily no face-to-face consular interview. Presenting a lucid, well-indexed file with a coherent Letter of Explanation is therefore critical.

### Our Advisory Approach
- Auditing travel purpose, host invitations (family graduations, tourism, or corporate summits), and financial liquidity;
- Structuring clear PDF bundles within IRCC portal file-size limits;
- Coordinating biometric instruction letter (BIL) appointment booking if you do not already have active 10-year Canadian biometrics on file.
MD,
                'requirements' => [
                    'Valid international passport (note: Canadian multi-entry visas cannot exceed passport expiry date)',
                    'Clear, verifiable purpose of visit to Canada supported by itinerary or host documentation',
                    'Strong home-country establishment (career, active enterprise, dependents, or property)',
                    'Verifiable liquid funds sufficient for flights, accommodation, and daily expenses without straining savings',
                    'Biometric enrolment at VFS Global (unless valid prior Canadian biometrics remain active)',
                ],
                'documents' => [
                    'International passport bio-data page and copies of all stamped visa/entry pages from current and past passports',
                    'Digital visa photograph meeting exact IRCC pixel and crown-to-chin specifications',
                    'Employment verification, pay records, or CAC Incorporation certificates, MEMART, and business invoices',
                    '6 months verifiable bank statements and investment/treasury certificates',
                    'Notarised Canadian host invitation letter, PR card/citizenship copy, and host notice of assessment (if visiting family/friends)',
                    'Detailed purpose-of-travel itinerary and family information schedule disclosures',
                ],
            ],
            [
                'slug' => 'united-states-visa',
                'title' => 'United States Visa Assistance',
                'country' => 'United States',
                'category' => 'B1/B2 Business & Tourist Visa Advisory',
                'image' => 'new-york.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'Precision DS-160 form guidance, US embassy appointment portal navigation, renewal waiver checks, and structured consular interview preparation.',
                'description' => <<<'MD'
## Thorough DS-160 Accuracy & Consular Interview Readiness

For **United States B1/B2 Visitor Visas**, the online **DS-160** form and your brief in-person interview with a US Consular Officer in Lagos or Abuja form the cornerstone of adjudication. Inconsistent dates, vague job descriptions, or poorly articulated travel plans frequently undermine otherwise qualified applicants.

### How We Support US Applicants
- Careful review of your DS-160 entries for accuracy across employment history, prior travel, and family disclosures;
- Eligibility screening for Interview Waiver (Dropbox) renewals where applicable under current US Mission Nigeria rules;
- One-on-one mock interview briefing focused on clear, truthful, and confident communication.
MD,
                'requirements' => [
                    'International passport valid for at least 6 months beyond intended period of stay in the United States',
                    'Accurate, truthful completion of Form DS-160 Nonimmigrant Visa Electronic Application',
                    'Payment of official US MRV visa application fee via authorised banking channels',
                    'Strong social, familial, and economic ties outside the United States under INA Section 214(b)',
                    'In-person consular interview attendance in Lagos or Abuja (unless eligible for official interview waiver)',
                ],
                'documents' => [
                    'Current and expired international passports',
                    'DS-160 confirmation barcode page and US appointment confirmation printout',
                    ' compliant 2x2 inch (51x51 mm) white-background US visa photograph (recent within 6 months)',
                    'MRV fee payment receipt',
                    'Supporting evidence of employment, business ownership, conference registration, or medical appointment for interview reference',
                    'Prior US visa copy if applying for a B1/B2 renewal',
                ],
            ],
            [
                'slug' => 'europe-schengen-visa',
                'title' => 'Europe & Schengen Countries Visa Assistance',
                'country' => 'Europe & Schengen Area',
                'category' => 'Schengen Short-Stay (Type C) Advisory',
                'image' => 'rome.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'Strategic country-of-main-destination routing, Schengen travel insurance compliance, itinerary alignment, and TLScontact/VFS submission advisory.',
                'description' => <<<'MD'
## One Coordinated Strategy Across 29 European Schengen Nations

Whether your European itinerary spans **France, Greece, Italy, Spain, Switzerland, Germany, the Netherlands, or Iceland**, Schengen rules require lodging your application with the diplomatic mission of your **main destination** (longest stay) or first port of entry when stays are equal.

### Complete Schengen Checklist Auditing
Our consultants align inter-country flight/rail bookings, hotel vouchers for every single night in the Schengen zone, compliant €30,000 minimum medical evacuation insurance, and financial records so your submission meets uniform European Visa Code standards.
MD,
                'requirements' => [
                    'Passport issued within the last 10 years, valid for at least 3 months after departing the Schengen Area, with 2 blank pages',
                    'Correct identification of the competent Schengen embassy based on longest stay / primary purpose',
                    'Mandatory Schengen-compliant travel medical insurance providing minimum €30,000 emergency & repatriation coverage',
                    'Night-by-night confirmed accommodation and intra-Schengen transport reservations',
                    'Biometric fingerprint capture at VFS Global / TLScontact / BLS centre',
                ],
                'documents' => [
                    'Completed and signed harmonized Schengen Visa Application Form',
                    'Two recent ICAO-compliant 35x45 mm colour biometric photographs',
                    'Round-trip flight reservation and confirmed accommodation covering every night across all Schengen stops',
                    'Schengen travel medical insurance policy certificate (minimum €30,000 cover)',
                    'Employment introduction & approved leave letters, or CAC business documents & tax clearance receipts',
                    'Stamped 3- to 6-month personal bank statements and proof of family/civil status',
                ],
            ],
            [
                'slug' => 'australia-visa',
                'title' => 'Australia Visa Assistance',
                'country' => 'Australia',
                'category' => 'Visitor Visa (Subclass 600) Advisory',
                'image' => 'sydney.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'Digital ImmiAccount filing support, genuine-visitor documentation structuring, and Australian biometric collection scheduling for Subclass 600.',
                'description' => <<<'MD'
## Digital Precision for Australian Subclass 600 Applications

Australia processes **Visitor Visas (Subclass 600 — Tourist and Business Visitor streams)** 100% digitally via the Department of Home Affairs **ImmiAccount** portal, followed by biometric capture at an Australian Biometrics Collection Centre (ABCC).

We assist leisure travellers, families visiting relatives in Sydney or Melbourne, and conference delegates with clear document indexing, Genuine Visitor criteria evidence, and Form 54 / family composition accuracy.
MD,
                'requirements' => [
                    'Valid international passport (Australia issues electronic visa grant notices linked digitally to your passport)',
                    'Satisfaction of the Genuine Visitor requirement showing incentive to return home after a temporary stay',
                    'Sufficient personal or sponsor financial capacity for long-haul travel and Australian living costs',
                    'Biometrics enrolment within the timeframe stipulated after online ImmiAccount lodgement',
                    'Health or chest X-ray examination only if requested by Australian Home Affairs based on duration or medical settings',
                ],
                'documents' => [
                    'Colour scans of passport bio-data page and all pages containing visas or entry/exit stamps',
                    'Recent passport-sized digital facial photograph and national identity document scan',
                    'Detailed Australian day-by-day travel plan or host statutory declaration/invitation & Australian residency proof',
                    '6 months stamped bank statements, payslips, tax records, or CAC corporate registration portfolio',
                    'Evidence of home-country commitments (employer leave approval, dependent family records, property ownership)',
                    'Parental consent Form 1229 where a child under 18 travels without one or both parents',
                ],
            ],
            [
                'slug' => 'africa-visa-assistance',
                'title' => 'Africa Visa Assistance (South Africa, Kenya, Morocco & Egypt)',
                'country' => 'South Africa, Kenya, Morocco & Egypt',
                'category' => 'Pan-African Tourist, Business & eTA Advisory',
                'image' => 'morocco.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'Tailored visa and electronic travel authorisation support for South Africa, Kenya eTA, Tanzania, Morocco, Egypt, Rwanda, and Mauritius.',
                'description' => <<<'MD'
## Unlocking the Continent's Premier Leisure & Business Hubs

Intra-African visa rules vary widely—from electronic travel authorisations (**Kenya eTA**, **Tanzania e-Visa**) and visa-on-arrival hubs (**Rwanda**, **Mauritius**) to consular/VFS submissions for **South Africa**, **Morocco**, and **Egypt**. Our Africa desk guides individuals, wedding groups, and corporate teams through each country's exact health, Yellow Fever, invitation, and financial requirements.
MD,
                'requirements' => [
                    'Passport valid for at least 6 months beyond intended travel dates with minimum 2 blank pages',
                    'Valid International Certificate of Vaccination against Yellow Fever where mandated by port health authorities',
                    'Confirmed return flight itinerary and verifiable hotel or safari lodge vouchers',
                    'Compliance with country-specific VFS physical submission (e.g., South Africa/Morocco) or official e-Visa portal timelines',
                    'Sufficient travel funds evidenced via stamped bank statements',
                ],
                'documents' => [
                    'International passport and colour copies of bio-data and prior travel pages',
                    'Passport photographs matching destination mission dimensions',
                    'Yellow Fever vaccination card scan/original',
                    'Employer introduction letter or business registration documents',
                    '3 to 6 months stamped personal bank statement (per specific mission checklist)',
                    'Confirmed hotel/safari lodge confirmation directly on property letterhead and return flight booking',
                ],
            ],
            [
                'slug' => 'asia-visa-assistance',
                'title' => 'Asia Visa Assistance (Japan, Singapore, China & Thailand)',
                'country' => 'Japan, Singapore, China & Thailand',
                'category' => 'East & Southeast Asia Consular & e-Visa Advisory',
                'image' => 'singapore.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'Expert documentation preparation for Japan, Singapore, China (L & M visas), Thailand, Malaysia, Indonesia, and India tourist or medical visas.',
                'description' => <<<'MD'
## Navigating East, Southeast & South Asian Entry Pathways

From Canton Fair business missions in **China** and cherry-blossom tours in **Japan** to family holidays in **Singapore**, wellness retreats in **Thailand**, and specialist hospital travel to **India**, our Asia Visa Desk prepares accurate consular schedules, authorised local contact/sponsor verifications, and COVA/e-Visa portal submissions.
MD,
                'requirements' => [
                    'International passport valid for at least 6 months with required blank visa pages',
                    'Country-specific visa pathway verification (embassy submission in Abuja/Lagos vs. official e-Visa or local sponsor portal)',
                    'Day-by-day Schedule of Stay (mandatory for Japan) or verified Chinese business/trade invitation (for China M-visas)',
                    'Confirmed round-trip air reservations and accommodation details',
                    'Yellow Fever certificate for arrivals from designated regions into Singapore, Thailand, India, or Indonesia',
                ],
                'documents' => [
                    'Valid international passport and previous passports',
                    'White-background biometric photographs meeting exact country dimensions (e.g., 45x35 mm or 48x33 mm for China)',
                    'Completed country-specific application form (e.g., China COVA form, Japan Schedule of Stay, Thailand e-Visa dossier)',
                    'Employment/CAC business documents, tax clearance, and 6 months stamped bank statements',
                    'Official host company invitation or hospital medical appointment letter (for business or India medical travel)',
                    'Confirmed flight itinerary and hotel reservations',
                ],
            ],
            [
                'slug' => 'south-america-visa-assistance',
                'title' => 'South America Visa Assistance (Brazil & Regional)',
                'country' => 'Brazil & South America',
                'category' => 'Latin American Visitor & Consular Advisory',
                'image' => 'rio.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'Consular checklist guidance, online RER form preparation, and embassy submission advisory for Brazil, Peru, Argentina, Colombia, and regional hubs.',
                'description' => <<<'MD'
## Smooth Preparation for Brazil & Latin American Journeys

Planning a coastal holiday in **Rio de Janeiro**, an Andean expedition to **Machu Picchu**, or an energy/agribusiness conference in São Paulo? Our consultants guide you through South American consular portals (including Brazil's RER electronic receipt system), transit visa checks for connecting flights through Europe or North America, and Yellow Fever compliance.
MD,
                'requirements' => [
                    'International passport valid for at least 6 months with two blank visa pages',
                    'Careful transit-visa verification for your chosen transatlantic airline hub (e.g., Schengen, UK, US, or Middle East connections)',
                    'Online consular pre-registration (such as Brazil\'s RER form) and uploaded supporting scans prior to physical submission',
                    'Proof of financial self-sufficiency and confirmed accommodation in the destination country',
                    'Valid Yellow Fever vaccination card recommended and required for specific regional border crossings',
                ],
                'documents' => [
                    'Valid international passport and signed online consular confirmation receipt',
                    'ICAO-compliant white-background passport photograph',
                    'Introduction letter from employer or CAC company incorporation documents',
                    '3 to 6 months stamped personal bank statements',
                    'Confirmed hotel bookings and round-trip flight itinerary showing transit hubs',
                    'Notarised local invitation letter where travelling for corporate meetings or academic conferences',
                ],
            ],
            [
                'slug' => 'other-international-destinations-visa',
                'title' => 'Other International Destinations Visa Advisory',
                'country' => 'Worldwide',
                'category' => 'Bespoke Global Consular & Transit Advisory',
                'image' => 'istanbul.jpg',
                'is_uae_deal' => false,
                'is_featured' => true,
                'short_description' => 'Personalised visa research and filing assistance for Turkey, Ireland, New Zealand, Caribbean islands, non-Schengen Europe, and multi-country world tours.',
                'description' => <<<'MD'
## Bespoke Consular Research for Any Corner of the Globe

Travelling to **Turkey**, **Ireland**, **New Zealand**, **Georgia**, **the Caribbean**, or stringing together a multi-continent itinerary with complex airport transits? Even when a destination does not maintain a resident embassy in Lagos, our visa research desk identifies the accredited diplomatic mission or e-Visa pathway, verifies transit rules, and prepares your complete documentation file.
MD,
                'requirements' => [
                    'Valid international passport with minimum 6 months validity beyond final return date',
                    'Advance consultation to confirm whether the destination operates a resident mission in Nigeria, concurrent accreditation abroad, or e-Visa',
                    'Clear itinerary outlining every transit airport to prevent denied boarding on multi-carrier tickets',
                    'Verifiable proof of accommodation, travel insurance, and financial means',
                    'Authentic civil and professional supporting records',
                ],
                'documents' => [
                    'Passport bio-data scan and overview of active visas currently held (e.g., valid US, UK, or Schengen visas that may unlock e-Visa exemptions)',
                    'Recent white-background passport photographs',
                    'Employment or business ownership verification and stamped bank statements',
                    'Proposed multi-city flight routing and hotel confirmations',
                    'Travel medical insurance policy covering all countries on the itinerary',
                    'Completed Borderless Priority Tours global visa consultation brief',
                ],
            ],

            // 7 Dedicated UAE & Gulf Visa Deals (is_uae_deal = true, is_published = true)
            [
                'slug' => 'uae-visit-visa',
                'title' => 'UAE Visit Visa',
                'country' => 'United Arab Emirates',
                'category' => '30-Day & 60-Day UAE Visit Visa',
                'image' => 'dubai-coast.jpg',
                'is_uae_deal' => true,
                'is_featured' => false,
                'short_description' => 'Single-entry and multiple-entry 30-day or 60-day UAE tourist visit visa documentation assistance for leisure travellers, families, and business visitors.',
                'description' => <<<'MD'
## Dedicated Short- & Medium-Stay UAE Entry Solutions

Our **UAE Visit Visa** desk assists leisure holidaymakers, visiting family members, and short-term business guests seeking 30-day or 60-day entry permits into Dubai, Abu Dhabi, Sharjah, and neighbouring emirates. Every submission is pre-checked against current UAE Federal Authority for Identity, Citizenship, Customs & Port Security (ICP) and GDRFA guidelines for your nationality.
MD,
                'requirements' => [
                    'Passport valid for a minimum of 6 months from the planned date of arrival in the UAE',
                    'Confirmed round-trip airline ticket and verifiable UAE hotel booking or host Ejari/Emirates ID details',
                    'Compliance with active nationality-specific UAE immigration security and documentation rules',
                    'Clean prior UAE immigration record (no unresolved overstay fines or absconding blocks)',
                    'Mandatory inbound UAE travel health insurance coverage',
                ],
                'documents' => [
                    'Clear colour scan of international passport bio-data page',
                    'Recent high-resolution colour passport photo on plain white background',
                    'Confirmed return flight ticket and confirmed hotel voucher / UAE host residency documents',
                    'Supporting bank statement or family accompaniment records where required under active directives',
                    'Birth certificate scan (in English or Arabic) for accompanying children under 18',
                    'Signed Borderless Priority Tours UAE visa intake declaration',
                ],
            ],
            [
                'slug' => 'uae-visa-extensions',
                'title' => 'UAE Visa Extensions',
                'country' => 'United Arab Emirates',
                'category' => 'In-Country Tourist Visa Extension',
                'image' => 'dubai-skyline.jpg',
                'is_uae_deal' => true,
                'is_featured' => false,
                'short_description' => 'Timely advisory and processing assistance for eligible visitors already inside the UAE seeking an authorised in-country stay extension before visa expiry.',
                'description' => <<<'MD'
## Extend Your UAE Stay Lawfully Without Overstay Penalties

If your business negotiations, medical follow-up, or family holiday in Dubai or Abu Dhabi requires additional time, our **UAE Visa Extensions** service evaluates whether your current entry permit qualifies for an in-country extension under prevailing GDRFA/ICP regulations—helping you initiate filing well ahead of your permit's expiry date.
MD,
                'requirements' => [
                    'Active, unexpired UAE visit/tourist visa currently eligible for in-country extension under issuing sponsor rules',
                    'Submission initiated sufficiently ahead of your current permitted stay expiry date to avoid daily overstay fines',
                    'Passport retaining at least 6 months remaining validity',
                    'Updated return flight booking and continued UAE accommodation confirmation',
                    'Verification of original visa sponsor channel (some permits require processing through the original sponsor or status change)',
                ],
                'documents' => [
                    'Copy of your current active UAE entry permit / tourist visa PDF',
                    'Colour scan of passport bio-data page and UAE entry stamp / UID number',
                    'Recent white-background digital passport photograph',
                    'Updated UAE hotel confirmation or host address details',
                    'Amended return flight itinerary',
                    'Contact WhatsApp number reachable inside the UAE',
                ],
            ],
            [
                'slug' => 'airport-to-airport-visa-change',
                'title' => 'Airport-to-Airport Visa Change',
                'country' => 'United Arab Emirates',
                'category' => 'A2A Regional Flight & Status Change',
                'image' => 'airport-apron.jpg',
                'is_uae_deal' => true,
                'is_featured' => false,
                'short_description' => 'Coordinated regional turnaround flight ticketing and fresh UAE visit visa filing for visitors transitioning permits via authorised airport-to-airport routing.',
                'description' => <<<'MD'
## Coordinated Turnaround Flights & New Entry Permit Advisory

When an existing UAE tourist permit has reached its in-country extension limit, eligible travellers may utilise an **Airport-to-Airport (A2A) Visa Change**—departing on a short regional Gulf turnaround flight while a fresh UAE visit entry permit is processed in accordance with current airline and immigration protocols. Our desk checks nationality eligibility in real time before any flight ticket is issued.
MD,
                'requirements' => [
                    'Advance nationality and immigration-system eligibility check prior to booking any A2A turnaround flight',
                    'Departure from the UAE prior to expiry of current stay period to prevent airport overstay settlement delays',
                    'Passport valid for at least 6 months beyond the new intended return date',
                    'Compliance with transit airport rules on the selected regional carrier (e.g., Muscat, Doha, Bahrain, or Kuwait routing)',
                    'Approval of the new UAE entry permit remain subject exclusively to UAE immigration clearance before re-boarding',
                ],
                'documents' => [
                    'Colour scan of passport bio-data page',
                    'Copy of current UAE tourist/visit visa or residency cancellation paper (if transitioning from cancelled residence visa)',
                    'High-resolution white-background passport photograph',
                    'Confirmed onward/return international ticket and UAE accommodation details',
                    'Active mobile/WhatsApp contact for real-time airport dispatch updates',
                    'Signed acknowledgement of sovereign immigration processing terms',
                ],
            ],
            [
                'slug' => 'oman-visa-change-packages',
                'title' => 'Oman Visa Change Packages',
                'country' => 'United Arab Emirates & Oman',
                'category' => 'UAE–Oman Short-Break Status Change',
                'image' => 'resort-pool.jpg',
                'is_uae_deal' => true,
                'is_featured' => false,
                'short_description' => 'Comfortable Muscat hotel stay, Oman tourist entry advisory, and coordinated new UAE visa filing for travellers completing a regional exit-and-return.',
                'description' => <<<'MD'
## Turn a Visa Transition Into a Relaxing Muscat Mini-Break

Rather than waiting in airport transit lounges during an immigration status transition, our **Oman Visa Change Package** pairs an eligible **Oman tourist entry visa**, short flights between Dubai/Sharjah and **Muscat**, and comfortable hotel accommodation in Oman while your fresh UAE visit visa application undergoes official immigration review.
MD,
                'requirements' => [
                    'Pre-verification of applicant nationality eligibility for both Oman tourist entry and subsequent UAE visit visa filing',
                    'International passport with at least 6 months remaining validity',
                    'Exit from the UAE completed prior to current UAE visa expiry',
                    'Understanding that travelers must remain in Oman (or travel onward home) until UAE immigration formally issues the new permit',
                    'Confirmed hotel booking in Muscat and return/onward flight reservations',
                ],
                'documents' => [
                    'Colour scan of international passport bio-data page',
                    'Studio white-background passport photograph',
                    'Copy of current UAE visa or UAE residence cancellation document',
                    'Supporting financial or hotel documentation required for Oman e-Visa and UAE tourist filing',
                    'Active email and WhatsApp number for digital visa delivery',
                    'Travel health insurance covering both Oman and the UAE',
                ],
            ],
            [
                'slug' => 'armenia-visa-assistance',
                'title' => 'Armenia Visa Assistance',
                'country' => 'Armenia',
                'category' => 'Caucasus Tourist & Gulf Excursion Visa Advisory',
                'image' => 'tbilisi.jpg',
                'is_uae_deal' => true,
                'is_featured' => false,
                'short_description' => 'Popular 3-hour flight pairing from Dubai/Sharjah—complete Armenia e-Visa or consular checklist review alongside optional Yerevan hotel and tour arrangements.',
                'description' => <<<'MD'
## Explore Yerevan & The Caucasus From the Gulf or Nigeria

Just three hours by direct flight from Dubai, Sharjah, or Abu Dhabi, **Armenia** has become a favourite short-break and regional travel pairing for Gulf visitors and leisure explorers seeking mountain monasteries, Lake Sevan scenery, and rich heritage. Our desk advises on **Armenia e-Visa** eligibility (including rules linked to holding active GCC, US, UK, or Schengen residencies/visas) or standard consular requirements.
MD,
                'requirements' => [
                    'Valid international passport with at least 6 months validity beyond departure from Armenia',
                    'Verification of e-Visa vs. diplomatic mission pathway based on nationality and active residency/visas held',
                    'Confirmed return flight itinerary and hotel accommodation in Yerevan',
                    'Proof of sufficient travel funds and travel medical insurance',
                    'Clear tourist or cultural visit itinerary',
                ],
                'documents' => [
                    'High-resolution colour scan of passport bio-data page',
                    'Copies of any active GCC residence permit or valid US/UK/Schengen visas held',
                    'Digital white-background biometric passport photograph',
                    'Confirmed Yerevan hotel reservation and round-trip flight booking',
                    'Stamped personal bank statement and employment/business introduction letter',
                    'Travel medical insurance certificate covering Armenia',
                ],
            ],
            [
                'slug' => 'qatar-visa-assistance',
                'title' => 'Qatar Visa Assistance',
                'country' => 'Qatar',
                'category' => 'Hayya Portal & Doha Tourist Visa Advisory',
                'image' => 'hotel-pool.jpg',
                'is_uae_deal' => true,
                'is_featured' => false,
                'short_description' => 'Guided Hayya platform tourist visa preparation, Discover Qatar hotel-requirement checks, and Doha stopover or business visit documentation support.',
                'description' => <<<'MD'
## Effortless Preparation for Doha Stopovers, Conferences & Holidays

From Museum of Islamic Art waterfront stays and Lusail luxury resorts to Qatar Airways stopovers and Gulf energy summits, **Qatar** offers world-class Arabian hospitality. Our visa desk guides travellers through current **Hayya** platform categories (including A1 Tourist, A2 GCC Resident, and A3 ETA pathways for holders of qualifying visas) as well as mandatory portal-linked hotel rules where applicable.
MD,
                'requirements' => [
                    'International passport valid for at least 3 to 6 months depending on the applicable Hayya / Qatari entry category',
                    'Confirmed return or onward flight ticket out of Hamad International Airport (DOH)',
                    'Accommodation booked via Discover Qatar where mandated by current nationality-specific Hayya rules',
                    'Valid visitors health insurance recognized by Qatar Ministry of Public Health where required',
                    'Active GCC residency or qualifying US/UK/Schengen/Canada/Australia visa if applying under A2 or A3 categories',
                ],
                'documents' => [
                    'Clear colour scan of passport bio-data page (machine-readable zone fully visible)',
                    'Recent colour passport photograph meeting Hayya digital upload standards',
                    'Confirmed Doha accommodation voucher (Discover Qatar voucher where applicable)',
                    'Confirmed return/onward airline ticket',
                    'Copy of qualifying GCC residency card or active Western visa (if applying via A2/A3 stream)',
                    'Travel health insurance certificate',
                ],
            ],
            [
                'slug' => 'saudi-arabia-visa-assistance',
                'title' => 'Saudi Arabia Visa Assistance',
                'country' => 'Saudi Arabia',
                'category' => 'Tourist e-Visa, Business & Umrah Travel Advisory',
                'image' => 'riyadh.jpg',
                'is_uae_deal' => true,
                'is_featured' => false,
                'short_description' => 'Expert advisory across Saudi Tourist e-Visa eligibility, commercial/conference visit filings, transit stopovers, and authorised Umrah travel documentation.',
                'description' => <<<'MD'
## Gateway to Riyadh Business Summits, AlUla Heritage & Spiritual Umrah Journeys

As **Saudi Arabia** opens dramatic Red Sea resorts, AlUla heritage landscapes, and major Riyadh investment forums alongside year-round **Umrah** pilgrimage pathways, entry rules differ significantly depending on whether you hold an active used US/UK/Schengen visa, GCC residency, a Saudi Ministry-verified business invitation, or require an authorised Umrah/consular package. Our Gulf Visa Desk identifies your exact eligible pathway before submission.
MD,
                'requirements' => [
                    'International passport valid for at least 6 months from the intended date of entry into the Kingdom of Saudi Arabia',
                    'Pathway verification: Tourist e-Visa (via qualifying used US/UK/Schengen visa or GCC residency), authorised Umrah operator pathway, or Consular/Tasheer submission',
                    'Mandatory Saudi-integrated medical insurance coverage included within official visa portal filings',
                    'Confirmed round-trip flights and accommodation in Riyadh, Jeddah, Makkah, Madinah, or AlUla',
                    'Compliance with required vaccination certificates (including Meningococcal ACYW135 for Umrah pilgrims)',
                ],
                'documents' => [
                    'Colour scan of valid international passport bio-data page',
                    'White-background digital passport photograph meeting Saudi MOFA specifications',
                    'Scan of active, previously used US, UK, or Schengen visa & entry stamp, or valid GCC Residency ID (if using e-Visa stream)',
                    'Verified Saudi Chamber of Commerce / MOFA invitation letter (for commercial business visas)',
                    'Confirmed flight itinerary and hotel reservations',
                    'Meningitis (ACYW135) & Yellow Fever vaccination certificates as applicable',
                ],
            ],
        ];

        foreach ($visas as $idx => $item) {
            VisaService::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'country' => $item['country'],
                    'category' => $item['category'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'requirements' => $item['requirements'],
                    'documents' => $item['documents'],
                    'processing_info' => $sovereignProcessingNote,
                    'price' => null,
                    'currency' => 'USD',
                    'price_note' => $priceNote,
                    'image' => $this->seedImage($item['image']),
                    'is_uae_deal' => $item['is_uae_deal'],
                    'is_featured' => $item['is_featured'],
                    'is_published' => true,
                    'sort_order' => $idx + 1,
                    'seo_title' => $item['title'].' | Borderless Priority Tours',
                    'seo_description' => $item['short_description'],
                ]
            );
        }
    }

    protected function seedPrivateTransfers(): void
    {
        $transfers = [
            [
                'slug' => 'executive-business-sedan',
                'title' => 'Executive Business Sedan',
                'vehicle_type' => 'Mercedes-Benz E-Class / BMW 5 Series or equivalent',
                'passenger_capacity' => 3,
                'luggage_capacity' => 3,
                'price' => 120.00,
                'price_note' => 'Starting airport-to-city rate; hourly & multi-day executive disposal quoted on request',
                'image' => 'sedan.jpg',
                'gallery' => ['chauffeur.jpg', 'airport-apron.jpg'],
                'locations' => ['Lagos (LOS)', 'Abuja (ABV)', 'London (LHR/LGW)', 'Dubai (DXB)', 'Paris (CDG)', 'Johannesburg & Cape Town'],
                'short_description' => 'Discreet, flight-tracked airport pickups and point-to-point executive city transfers with uniformed English-speaking chauffeurs.',
                'description' => <<<'MD'
## Punctual Door-to-Door Executive Comfort

Ideal for solo executives, couples, and diplomatic travellers, our **Executive Business Sedan** service pairs late-model **Mercedes-Benz E-Class**, **BMW 5 Series**, or equivalent luxury saloons with vetted professional chauffeurs.

### Included With Every Reservation
- **Real-Time Flight Monitoring:** Your chauffeur tracks early arrivals or airline delays automatically and waits inside the arrivals hall with a personalised name board.
- **60 Minutes Complimentary Airport Waiting Time:** Unhurried transition through immigration and baggage claim.
- **Onboard Amenities:** Chilled bottled water, climate-controlled leather seating, and mobile charging cables.
MD,
            ],
            [
                'slug' => 'first-class-luxury-suv',
                'title' => 'First-Class Luxury SUV',
                'vehicle_type' => 'Cadillac Escalade / Range Rover / Toyota Land Cruiser Prado VX',
                'passenger_capacity' => 5,
                'luggage_capacity' => 5,
                'price' => 195.00,
                'price_note' => 'Starting point-to-point tariff; full-day chauffeur & security escort upgrades available',
                'image' => 'suv-blue.jpg',
                'gallery' => ['chauffeur.jpg', 'dubai-skyline.jpg'],
                'locations' => ['Lagos & Victoria Island', 'Abuja', 'Dubai & Abu Dhabi', 'New York (JFK/EWR)', 'London', 'Doha & Riyadh'],
                'short_description' => 'Commanding road presence, generous luggage room, and elevated cabin privacy for VIP principals, families, and full-day city itineraries.',
                'description' => <<<'MD'
## Commanding Presence & Spacious First-Class Privacy

Our **First-Class Luxury SUV** fleet—featuring **Toyota Land Cruiser Prado VX / V8** models in Lagos and Abuja, **GMC Yukon / Cadillac Escalade** in Dubai and North America, and **Range Rover** options in the UK—delivers elevated ride comfort, tinted cabin privacy, and ample capacity for long-haul luggage. Available for single airport transfers or 10-hour daily chauffeur disposal.
MD,
            ],
            [
                'slug' => 'vip-chauffeur-sprinter-van',
                'title' => 'VIP Chauffeur Sprinter Van',
                'vehicle_type' => 'Mercedes-Benz V-Class / Executive Sprinter Lounge',
                'passenger_capacity' => 10,
                'luggage_capacity' => 10,
                'price' => 260.00,
                'price_note' => 'Starting group airport transfer rate; multi-city European & Gulf touring available',
                'image' => 'chauffeur.jpg',
                'gallery' => ['sedan.jpg', 'hotel-pool.jpg'],
                'locations' => ['Dubai & UAE', 'London & UK', 'Paris & Côte d\'Azur', 'Geneva & Swiss Alps', 'Toronto', 'Istanbul'],
                'short_description' => 'Keep your family, bridal party, or shopping delegation together in one spacious leather-appointed Mercedes-Benz V-Class or Executive Sprinter.',
                'description' => <<<'MD'
## Seamless Group Mobility Without Splitting Into Multiple Taxis

When travelling with extended family, children's strollers, bridal gowns, or heavy shopping trunks, our **VIP Chauffeur Sprinter & V-Class** fleet keeps everyone together in effortless comfort—featuring conference-style leather captain seats, dual-zone rear air conditioning, and generous dedicated luggage bays.
MD,
            ],
            [
                'slug' => 'airport-meet-and-assist-transfer',
                'title' => 'Murtala Mohammed & International Airport Meet-and-Assist Transfer',
                'vehicle_type' => 'VIP Airport Protocol Concierge + Private Executive Vehicle',
                'passenger_capacity' => 4,
                'luggage_capacity' => 4,
                'price' => 150.00,
                'price_note' => 'Per transfer up to 4 guests; VIP lounge & fast-track packages vary by airport terminal',
                'image' => 'lagos.jpg',
                'gallery' => ['airport-apron.jpg', 'sedan.jpg'],
                'locations' => ['Lagos (MMIA Terminal 1 & 2)', 'Abuja (Nnamdi Azikiwe Intl)', 'Dubai (DXB Marhaba/VIP)', 'London Heathrow', 'Cairo & Johannesburg'],
                'short_description' => 'Dedicated airport protocol assistance from terminal arrival or check-in right to your waiting air-conditioned executive vehicle.',
                'description' => <<<'MD'
## Effortless Terminal Transitions in Lagos & Major Global Hubs

Located minutes from **Murtala Mohammed International Airport (MMIA)** in Lagos, Borderless Priority Tours specialises in seamless terminal arrivals and departures for visiting expatriates, elderly parents, medical travellers, and busy C-suite executives—pairing authorized terminal meet-and-assist porterage coordination with an awaiting air-conditioned vehicle right outside arrivals.
MD,
            ],
            [
                'slug' => 'corporate-delegation-mini-coach',
                'title' => 'Corporate Delegation Mini-Coach',
                'vehicle_type' => '22- to 30-Seater Executive Touring Mini-Coach',
                'passenger_capacity' => 22,
                'luggage_capacity' => 22,
                'price' => null,
                'price_note' => 'Tailored quotation based on delegation headcount, route manifest, and multi-day MICE schedule',
                'image' => 'conference.jpg',
                'gallery' => ['chauffeur.jpg', 'toronto.jpg'],
                'locations' => ['Lagos & Abuja', 'Cape Town & Johannesburg', 'Dubai & Abu Dhabi', 'Kigali', 'London', 'Toronto'],
                'short_description' => 'Coordinated conference shuttles, destination wedding guest transport, and trade-mission coaches with dedicated dispatch coordinators.',
                'description' => <<<'MD'
## Synchronised Fleet Operations for MICE Summits & Destination Weddings

Moving twenty to two hundred delegates between international airports, five-star hotels, conference venues, and gala dinners requires military-grade dispatch precision. Our **Corporate Delegation Mini-Coach** service includes flight-wave manifest grouping, onboard PA systems, branded welcome signage, and an on-ground transport coordinator.
MD,
            ],
            [
                'slug' => 'private-safari-and-coastal-4x4-transfer',
                'title' => 'Private Safari & Coastal 4x4 Transfer',
                'vehicle_type' => 'Custom 4x4 Toyota Land Cruiser / All-Terrain Overland SUV',
                'passenger_capacity' => 6,
                'luggage_capacity' => 6,
                'price' => 240.00,
                'price_note' => 'Starting bush airstrip, national park lodge, or highland resort transfer tariff',
                'image' => 'offroad.jpg',
                'gallery' => ['safari-savanna.jpg', 'luxury-lodge.jpg'],
                'locations' => ['Arusha, Serengeti & Zanzibar', 'Nairobi & Maasai Mara', 'Iceland Highlands & Keflavik', 'Oman & UAE Desert Reserves', 'Cape Winelands'],
                'short_description' => 'Rugged luxury 4x4 Land Cruisers and Super-Jeeps engineered for remote safari lodges, bush airstrips, desert resorts, and winter highlands.',
                'description' => <<<'MD'
## Go Further Without Compromising Safety or Comfort

Some of the world's finest lodges sit beyond paved highways—amid Serengeti savannah tracks, Arabian desert conservation dunes, or Icelandic volcanic valleys. Our **Private Safari & Coastal 4x4** fleet equips experienced specialist drivers with high-clearance four-wheel-drive vehicles, onboard cool boxes, charging ports, and satellite/radio communications.
MD,
            ],
        ];

        foreach ($transfers as $idx => $item) {
            $galleryPaths = array_map(fn (string $img) => $this->seedImage($img), $item['gallery']);

            PrivateTransfer::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'vehicle_type' => $item['vehicle_type'],
                    'passenger_capacity' => $item['passenger_capacity'],
                    'luggage_capacity' => $item['luggage_capacity'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'locations' => $item['locations'],
                    'price' => $item['price'],
                    'currency' => 'USD',
                    'price_note' => $item['price_note'],
                    'image' => $this->seedImage($item['image']),
                    'gallery' => $galleryPaths,
                    'is_published' => true,
                    'sort_order' => $idx + 1,
                    'seo_title' => $item['title'].' | Private Chauffeur Transfers | Borderless Priority Tours',
                    'seo_description' => $item['short_description'],
                ]
            );
        }
    }

    protected function seedBlog(): void
    {
        $categorySpecs = [
            ['slug' => 'travel-tips', 'name' => 'Travel Tips', 'description' => 'Practical pre-departure checklists, airport transit wisdom, and smart international packing advice.'],
            ['slug' => 'visa-information', 'name' => 'Visa Information', 'description' => 'Clear guidance on consular documentation, financial narratives, and sovereign visa submission best practices.'],
            ['slug' => 'destination-guides', 'name' => 'Destination Guides', 'description' => 'In-depth seasonal insights, neighbourhood recommendations, and cultural highlights across our global portfolio.'],
            ['slug' => 'holiday-planning', 'name' => 'Holiday Planning', 'description' => 'How to pace multi-generational family trips, group milestones, and twin-centre itineraries.'],
            ['slug' => 'travel-deals', 'name' => 'Travel Deals', 'description' => 'Shoulder-season luxury value, early-bird fixed departure strategies, and resort upgrade windows.'],
            ['slug' => 'luxury-travel', 'name' => 'Luxury Travel', 'description' => 'Overwater island sanctuaries, private safaris, honeymoon inspirations, and bespoke VIP concierge journeys.'],
            ['slug' => 'medical-tourism', 'name' => 'Medical Tourism', 'description' => 'Guides for patients and accompanying families coordinating international hospital visits and recovery travel.'],
        ];

        $categories = [];
        foreach ($categorySpecs as $idx => $spec) {
            $categories[$spec['slug']] = BlogCategory::updateOrCreate(
                ['slug' => $spec['slug']],
                [
                    'name' => $spec['name'],
                    'description' => $spec['description'],
                    'sort_order' => $idx + 1,
                ]
            );
        }

        $tagSpecs = [
            'visa-advisory' => 'Visa Advisory',
            'honeymoon-ideas' => 'Honeymoon Ideas',
            'schengen-travel' => 'Schengen Travel',
            'uae-and-gulf' => 'UAE & Gulf',
            'african-safari' => 'African Safari',
            'family-holidays' => 'Family Holidays',
            'medical-travel' => 'Medical Travel',
            'luxury-escapes' => 'Luxury Escapes',
            'packing-and-prep' => 'Packing & Prep',
            'corporate-mice' => 'Corporate MICE',
        ];

        $tags = [];
        foreach ($tagSpecs as $slug => $name) {
            $tags[$slug] = BlogTag::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $authorId = User::query()->orderBy('id')->value('id');

        $posts = [
            // Post 1 (~740 words, Featured #1)
            [
                'slug' => 'how-to-prepare-a-strong-tourist-visa-application-from-nigeria',
                'category' => 'visa-information',
                'tags' => ['visa-advisory', 'schengen-travel', 'packing-and-prep'],
                'title' => 'How to Prepare a Strong Tourist Visa Application From Nigeria: Documentation, Financial Clarity & Common Pitfalls',
                'featured_image' => 'travel-flatlay.jpg',
                'is_featured' => true,
                'days_ago' => 3,
                'views' => 418,
                'excerpt' => 'Consular officers assess credibility, financial consistency, and home-country ties within minutes. Learn how to structure an authentic, well-indexed tourist visa file without common mistakes.',
                'content' => <<<'MD'
Whether you are applying for a **United Kingdom Standard Visitor Visa**, a **Canadian Temporary Resident Visa (TRV)**, a **Schengen short-stay visa** to France or Greece, or preparing for a **United States B1/B2 interview**, one foundational truth governs every diplomatic mission: visa issuance is an exercise of sovereign border discretion, never a formality. Yet year after year at **Borderless Priority Tours**, our visa advisory desk sees genuinely qualified professionals, entrepreneurs, and families face avoidable refusals simply because their documentation failed to tell a clear, verifiable story.

Here is a practical framework for preparing an honest, well-structured tourist visa submission before you book non-refundable travel.

## 1. Understand What Consular Officers Actually Evaluate

Behind every country's checklist sit three core questions that a visa officer must answer positively from your submitted file:

1. **Is your travel purpose credible and specific?** A five-night holiday to Paris and Nice with realistic museum and coastal plans makes sense; a vague three-week solo trip to an expensive capital during your company's busiest quarter without clear leave approval raises immediate doubts.
2. **Can you comfortably afford the trip from legitimate, recurring income?** Officers do not merely look at your closing bank balance—they examine six months of inflows and outflows to verify that spending three or four thousand dollars on a holiday will not wipe out your household liquidity.
3. **What compels you to return home on schedule?** Ongoing senior employment, an active tax-paying Nigerian business, dependent family members, professional licences, or long-term asset commitments demonstrate strong home establishment.

## 2. Avoid the "Last-Minute Lump-Sum Deposit" Trap

The single most frequent trigger for UK, Canadian, and Schengen refusal letters is an unexplained large credit entering a personal bank account two or three weeks before the statement is printed. Even when the money legitimately belongs to you—such as liquidating a treasury bill, transferring funds from a corporate account, or selling a vehicle—an undocumented deposit looks to a caseworker like "show money" borrowed strictly to inflate a visa balance.

- **For Salaried Professionals:** Submit the exact salary account into which your monthly net pay is credited, matching the figures on your payslips and employer introduction letter to the kobo. If you keep savings in a separate mutual fund or fixed-deposit investment, include both statements along with the transfer trail linking them.
- **For Business Owners & Founders:** Separate corporate revenue from personal drawings cleanly. Pair your personal bank statement with your Corporate Affairs Commission (CAC) incorporation certificates, Status Report, company tax clearance, recent client invoices, and corporate bank statements so the officer can trace how your enterprise generates your personal income.

## 3. Match Your Schengen Embassy to Your True Main Destination

When visiting multiple European countries on a single trip, you cannot simply pick whichever Schengen Visa Application Centre has the earliest appointment slot. Under the European Visa Code:

- You **must** apply to the country where you will spend the **most nights** (or where the primary conference/event takes place).
- Only when you spend an **identical number of nights** in two countries (for example, four nights in Paris followed by four nights in Rome) do you apply to your **first port of entry** (France in that example).
- Ensure your Schengen travel medical insurance covers the entire Schengen territory for at least **€30,000** in emergency medical and repatriation benefits, spanning your exact entry and exit dates plus any required buffer days.

## 4. Keep Every Date, Title, and Disclosure 100% Consistent

Modern diplomatic missions retain historical visa applications for decades and share biometric records across statutory partner agreements. Before submitting any new form:

- Verify that employment start dates, job titles, marital status, and prior travel dates match what you declared on previous UK, US, Canadian, or Schengen applications.
- Disclose **every** prior visa refusal from **any** country truthfully whenever asked. A prior refusal rarely bars future approval once your circumstances or documentation have improved—whereas failing to disclose a past refusal is treated as deception and can trigger multi-year admissibility bans.
- Never allow any third-party tout to insert altered bank statements, fabricated hotel holds, or unverified invitation letters into your dossier.

## 5. Respect Sovereign Timelines Before Buying Non-Refundable Tickets

Embassy workloads fluctuate sharply ahead of Easter, summer school holidays (June–August), and December festive travel. Because no travel agency can guarantee processing durations or consular outcomes, initiate your visa consultation **eight to twelve weeks before intended departure**—and hold off on non-refundable airfare tiers until your passport returns with a verified visa vignette or electronic grant notice.

*Need a calm, professional review of your upcoming travel checklist? Visit our Lagos office on Osolo Way or reach our Visa Advisory Desk for a tailored requirement briefing.*
MD,
            ],

            // Post 2 (~710 words, Featured #2)
            [
                'slug' => 'maldives-vs-santorini-choosing-your-dream-honeymoon',
                'category' => 'luxury-travel',
                'tags' => ['honeymoon-ideas', 'luxury-escapes', 'schengen-travel'],
                'title' => 'Overwater Serenity vs. Caldera Romance: Choosing Between the Maldives and Santorini for Your Honeymoon',
                'featured_image' => 'maldives-islands.jpg',
                'is_featured' => true,
                'days_ago' => 9,
                'views' => 364,
                'excerpt' => 'Torn between waking above a turquoise Indian Ocean lagoon and watching Aegean sunsets from a cliffside plunge pool? Compare privacy, visas, seasonality, and dining style.',
                'content' => <<<'MD'
When newlyweds sit down with our honeymoon architects at **Borderless Priority Tours**, two destinations top almost every shortlist: the **Maldives** and **Santorini, Greece**. Both deliver postcard-perfect water vistas, private plunge pools, and unforgettable romantic theatre—yet the day-to-day rhythm, visa timeline, and atmosphere of each could not be more distinct.

If you and your partner are deciding where to spend your first week of married life, comparing five practical dimensions will quickly reveal which sanctuary fits your personalities best.

## 1. The Daily Rhythm: Barefoot Seclusion vs. Cliffside Exploration

In the **Maldives**, almost every luxury resort operates on a **one-island, one-resort** concept. Once you step off your seaplane or speedboat onto the wooden arrival jetty, shoes become optional for the rest of the week. Your days unfold in blissful stillness: slipping down your villa ladder straight into warm coral shallows, cycling sandy palm lanes to an overwater spa, enjoying floating breakfasts in complete privacy, and dining beneath star-filled skies by lantern light. If you are coming off months of intense Nigerian wedding planning and traditional ceremonies, the Maldives offers unmatched restorative quiet.

**Santorini**, by contrast, rewards couples who love **movement, architecture, and Mediterranean energy**. Perched three hundred metres above a dramatic flooded volcanic caldera, villages like **Oia**, **Imerovigli**, and **Pyrgos** invite you to dress up for twilight promenades along marble-paved lanes, browse art galleries and jewellery boutiques, hop aboard a sunset catamaran across dark volcanic waters, and linger over long vineyard dinners overlooking shimmering village lights.

## 2. Visa Preparation & Lead Time From Nigeria

For couples planning on a tight timeline between wedding commitments and work leave, entry requirements often tip the scale:

- **The Maldives:** Offers remarkably straightforward **tourist entry on arrival** for international travellers holding a passport with at least six months' validity, a confirmed resort voucher, return flight tickets, and a completed online IMUGA traveller declaration. That makes the Maldives effortless even four weeks before your wedding date.
- **Santorini (Greece):** Requires a **Schengen short-stay visa** prior to travel for Nigerian passport holders who do not already hold an active multi-entry Schengen visa. While straightforward when planned early with complete financial and wedding-leave records, couples should initiate Schengen preparation at least **ten to twelve weeks** before departure.

## 3. Privacy Levels Around Your Plunge Pool

Many couples are surprised to learn that Santorini's iconic amphitheatre layout means terraced caldera suites step down the cliff face next to pedestrian footpaths. Selecting the right village matters enormously: **Imerovigli** (the highest point of the caldera rim) generally offers far deeper terrace privacy and uninterrupted sunset panoramas than busy central footpaths in Oia.

In the **Maldives**, overwater villas are spaced along private timber boardwalks facing open ocean horizon, while beachfront pool villas sit tucked behind lush tropical sea-lettuce hedges—giving honeymooners near-total seclusion from dawn until midnight.

## 4. Seasonality & Best Months to Travel

Matching your wedding month to regional weather ensures radiant skies:

- **November to April weddings:** Favour the **Maldives** during its dry northeast monsoon, when calm seas, crystal underwater visibility, and 29°C sunshine prevail (whereas Santorini is cool and many cliffside boutiques close between late November and March).
- **May to early October weddings:** Shine across **Santorini and the Greek Cyclades**, especially in **May, June, and September**, when Aegean waters warm up, bougainvillea blooms vivid magenta against whitewashed walls, and sunset breezes feel magical. Meanwhile, shoulder-season Maldives trips in May–July still deliver exceptional five-star villa value with occasional brief tropical showers and lush emerald skies.

## 5. Gastronomy & Twin-Centre Pairing Potential

Because Maldivian guests dine exclusively on their private resort island, choosing a property with three to five varied restaurants—and upgrading to a **Dine-Around Half-Board or Premium All-Inclusive plan**—is key to keeping culinary costs predictable. Plus, flying via **Dubai or Doha** makes it effortless to pair four nights of cosmopolitan shopping and fine dining in the Arabian Gulf with five barefoot nights in a Maldivian overwater villa.

Santorini pairs naturally with two nights exploring ancient wonders in **Athens**, three beach-club days in **Mykonos**, or a romantic stopover in **Paris**—giving you culture, history, and island glamour in one European honeymoon.

*Still torn between the two? Speak with our Honeymoon Specialists to compare tailored resort allocations, newlywed complimentary perks, and twin-centre flight routings.*
MD,
            ],

            // Post 3 (~700 words, Featured #3)
            [
                'slug' => 'planning-seamless-medical-travel-abroad-patient-and-family-checklist',
                'category' => 'medical-tourism',
                'tags' => ['medical-travel', 'uae-and-gulf', 'visa-advisory', 'packing-and-prep'],
                'title' => 'Planning Seamless Medical Travel Abroad: What Patients & Accompanying Families Should Organise Before Departure',
                'featured_image' => 'doctor.jpg',
                'is_featured' => true,
                'days_ago' => 16,
                'views' => 295,
                'excerpt' => 'Travelling overseas for executive health screenings or specialist hospital care requires calm coordination across medical records, visas, airlines, and recovery stays.',
                'content' => <<<'MD'
Travelling internationally for healthcare—whether for a proactive two-day **executive diagnostic check-up in Dubai**, an orthopaedic or cardiac consultation in **India or Turkey**, or specialist care in the **United Kingdom, Germany, or Egypt**—carries emotional and logistical demands very different from a leisure vacation. When a patient and an accompanying spouse or adult child are preparing to travel, unclear flight mobility clearance, poorly located hotels, or incomplete hospital appointment letters can create unnecessary strain at the exact moment calm is needed most.

Through **Borderless Priority Care**, our dedicated medical travel facilitation desk works alongside families to handle non-clinical travel logistics with discretion and empathy. While all clinical diagnoses and treatment decisions always remain strictly between you and your licensed physicians, preparing the following six pillars before departure transforms the entire experience.

## 1. Assemble a Clean, Chronological Clinical Dossier First

International hospitals' International Patient Departments review your pre-arrival records to assign the right sub-specialist consultant, issue an official **Medical Visa Invitation Letter**, and provide an indicative hospital cost estimate before you fly. Prepare digital PDF copies (and a printed travel binder) containing:

- Recent referral summary from your local attending physician in Nigeria;
- Diagnostic imaging reports and DICOM files (MRI, CT, PET, X-ray, or echocardiogram files uploaded via secure cloud link or USB);
- Laboratory blood panels dated within the last 30 to 90 days;
- Complete current medication list including exact dosages and known drug allergies.

## 2. Select the Correct Medical vs. Visitor Visa Stream

Never assume a standard tourist e-Visa permits inpatient hospital procedures. Many countries operate specific medical visa pathways:

- **India (Medical Visa — MED & Medical Attendant — MED-X):** Requires an official letter emitted via the accredited Indian hospital's portal referencing the patient's and up to two attendants' exact passport details.
- **United Kingdom (Standard Visitor for Private Medical Treatment):** Requires confirmation from the UK private hospital or consultant detailing the medical condition, estimated duration, cost of private treatment, and proof that funds are fully available so there is zero recourse to public NHS resources.
- **United Arab Emirates, Turkey & Egypt:** Depending on whether you are attending a 48-hour outpatient executive health check-up or a multi-week surgical admission, entry pathways differ between standard visit permits and hospital-sponsored medical entry permits.

## 3. Arrange Airline Medical Clearance (MEDIF) & Airport Assistance Early

Even travellers who walk comfortably at home can find huge international airport concourses in Dubai, Doha, Istanbul, or London Heathrow exhausting prior to treatment—or during post-procedure return flights.

- Request **complimentary airline wheelchair meet-and-assist (WCHR/WCHS)** at ticket issuance so ground staff escort the patient seamlessly through check-in, security, transit gates, and baggage claim.
- If travelling within ten to fourteen days after surgery, having plaster casts, requiring supplemental cabin oxygen, or needing Business Class flat-bed elevation, airlines require their **Medical Information Form (MEDIF)** signed by the treating hospital doctor **48 to 72 hours prior to departure** to guarantee boarding clearance.

## 4. Choose Recovery Accommodation Engineered for Accessibility & Quiet

A glamorous tourist hotel far across town from your hospital adds stressful daily traffic commutes. For medical journeys exceeding three days, our coordinators prioritise **serviced one- or two-bedroom hotel apartments** within ten to fifteen minutes of the hospital campus featuring:

- Step-free elevator access and walk-in showers (avoiding high bathtub rims after orthopaedic or abdominal procedures);
- A full kitchenette so accompanying family members can prepare familiar, doctor-approved nourishing meals;
- Quiet courtyard room orientation and flexible date-extension policies in case your consultant recommends an extra few days of post-discharge observation before flying long-haul.

## 5. Protect Companion Wellbeing & Financial Contingencies

Accompanying caregivers carry immense responsibility—managing hospital billing desks, pharmacy collections, and updates to relatives back home. Pre-arranging a **dedicated private chauffeur** for hospital runs, local eSIM data connectivity on arrival, and clear bank card international-limit authorisations for hospital deposits removes daily friction so family members can focus entirely on supporting their loved one's recovery.

*To discuss confidential travel logistics, hospital introductions, and recovery accommodation for an upcoming check-up or specialist consultation, reach out to our Borderless Priority Care desk.*
MD,
            ],

            // Post 4 (~680 words, is_featured = false)
            [
                'slug' => 'first-timers-guide-serengeti-safari-and-zanzibar-coast',
                'category' => 'destination-guides',
                'tags' => ['african-safari', 'luxury-escapes', 'honeymoon-ideas', 'packing-and-prep'],
                'title' => 'The First-Timer\'s Guide to Combining a Serengeti Safari With Zanzibar\'s Coral Coast',
                'featured_image' => 'safari-savanna.jpg',
                'is_featured' => false,
                'days_ago' => 24,
                'views' => 248,
                'excerpt' => 'Everything first-time safari travellers need to know about timing the Great Migration, bush-plane luggage limits, luxury tented camps, and unwinding in Zanzibar.',
                'content' => <<<'MD'
Few journeys anywhere on the planet deliver the sensory contrast of Tanzania's classic **bush-and-beach pairing**: waking to the distant roar of lions across golden **Serengeti** plains for four mornings, then boarding a light bush aircraft after lunch and sipping fresh coconut water beside **Zanzibar's** translucent Indian Ocean lagoon before sunset the very same day.

For travellers planning their first East African safari from Lagos, Abuja, or London, small logistical choices—which month you travel, where your camp is positioned, and what bags you pack—make the difference between a rushed road loop and an effortless lifetime memory.

## 1. Matching Your Dates to the Serengeti's Seasonal Rhythm

A common misconception is that the **Great Migration** of 1.5 million wildebeest and 300,000 zebra happens only in July and August. In reality, the migration moves in a continuous clockwise circle across the Serengeti-Mara ecosystem all year round—meaning our safari planners position your tented camp in the right sector for your exact travel window:

- **January to March (Southern Serengeti & Ndutu Plains):** Calving season on lush emerald short-grass plains, where thousands of calves are born daily and cheetah, lion, and leopard action is extraordinary.
- **June to July (Western Corridor & Grumeti River):** Vast columns trek northwest across savannah woodlands and crocodile-patrolled river bends.
- **July to October (Northern Serengeti — Kogatende & Mara River):** Peak dry-season drama featuring iconic Mara River crossings and crisp, sunny game-viewing mornings.
- **November to December:** Refreshing short rains turn landscapes photogenic green with fewer vehicles at sightings and attractive shoulder-season camp rates.

## 2. What "Luxury Under Canvas" Actually Feels Like

First-time safari guests sometimes hesitate when they hear the words *tented camp*, picturing sleeping bags or rustic camping. Modern five-star Serengeti tented suites could not be further from roughing it: expect polished hardwood floors, king-sized four-poster beds dressed in crisp Egyptian cotton, en-suite flush bathrooms with hot brass rain showers, private viewing decks overlooking wildlife corridors, solar/inverter power for camera batteries, and three-course candlelit dinners paired with fine South African wines.

Best of all, canvas walls let you hear the night symphony of the African wilderness safely while escorted Maasai guards walk you between the campfire lounge and your suite after dark.

## 3. Fly One-Way Out of the Bush Instead of Driving Back

Driving overland west from Arusha through the **Ngorongoro Highlands** and onto the **Ngorongoro Crater floor** before entering the central Serengeti is wonderfully scenic on the outbound leg. On the way out, however, spending eight bumpy hours retracing gravel roads back to Arusha wastes a precious vacation day.

Instead, we book a direct flight from your nearest **Serengeti bush airstrip (such as Seronera or Kogatende)** straight across Mount Kilimanjaro's skyline to **Zanzibar Island**—turning a full day of dusty driving into an exhilarating 90-minute scenic hop.

## 4. Pack Smart for Light-Aircraft Duffel Rules

Because Cessna Caravan bush aircraft load cargo into streamlined belly pods, rigid hard-shell suitcases cannot fit safely. Follow three golden packing rules:

- **Use soft-sided canvas or nylon duffel bags** (small flexible wheels on one end are fine, provided the top and sides compress) weighing **15 kg to 20 kg per guest** inclusive of hand luggage;
- **Choose neutral earth tones**—olive, khaki, sand, and stone—while **avoiding dark navy blue and black** during daytime game drives (those two shades attract tsetse flies in woodland belts) and avoiding military camouflage prints (prohibited for civilians across East Africa);
- **Bring a warm fleece or light down jacket:** Ngorongoro Crater rim sits above 2,200 metres, making dawn departures surprisingly brisk before the equatorial sun warms the savannah by 10:00 AM.

## 5. Choosing the Right Coastline on Zanzibar

Not every beach on Zanzibar experiences tides the same way. While the eastern beaches (Paje and Jambiani) boast dramatic tidal flats and kitesurfing lagoons, couples seeking all-day deep-water ocean swimming right off the sand often prefer the northern tip around **Nungwi and Kendwa**, paired with an atmospheric afternoon exploring UNESCO-listed **Stone Town's** carved wooden doors and spice estates before flying home.
MD,
            ],

            // Post 5 (~665 words, is_featured = false)
            [
                'slug' => 'navigating-uae-visit-visas-and-regional-status-changes',
                'category' => 'visa-information',
                'tags' => ['uae-and-gulf', 'visa-advisory', 'corporate-mice'],
                'title' => 'Navigating UAE Visit Visas and Regional Status Changes: Essential Guidance for Gulf Travellers',
                'featured_image' => 'wing-sunrise.jpg',
                'is_featured' => false,
                'days_ago' => 35,
                'views' => 312,
                'excerpt' => 'Planning a Dubai holiday, business summit, in-country stay extension, or Gulf multi-city trip? Understand how modern UAE tourist permits and regional rules operate.',
                'content' => <<<'MD'
The **United Arab Emirates** remains one of the world's most connected cross-continental hubs—welcoming families on Palm Jumeirah holidays, corporate delegates attending GITEX and Gulfood exhibitions, patients visiting Dubai Healthcare City, and regional entrepreneurs exploring wider **GCC** markets across **Saudi Arabia, Qatar, and Oman**.

Because electronic immigration portals across the Arabian Gulf evolve regularly to reflect updated security, hotel-verification, and nationality-specific guidelines, relying on outdated social-media advice can lead to delayed filings or airport check-in complications. Here is what prudent travellers should keep in mind before initiating a UAE or regional Gulf trip.

## 1. Align Flight Tickets, Hotel Vouchers, and Permit Validity

Modern UAE visit visa filings (typically structured in **30-day or 60-day** stay categories, single or multiple entry) require close harmony between three core documents:

- **Confirmed Return or Onward Air Ticket:** Airline check-in desks and UAE immigration portals verify that you hold a valid confirmed ticket exiting the UAE within your permitted stay window—not merely an unticketed PNR hold that expires before travel.
- **Verifiable Accommodation:** Your hotel booking voucher (with guest names matching passport bio-data) or UAE resident family host details (Emirates ID and registered Ejari/tenancy contract where applicable) must cover your intended stay cleanly.
- **Six-Month Passport Validity & Clean Scan Quality:** Blurred smartphone photos of bio-data pages with glare across the bottom Machine-Readable Zone (MRZ) remain one of the most common causes of automated portal hold-ups. Always provide flat, high-resolution colour scans alongside a fresh white-background studio headshot.

## 2. Plan In-Country Extensions Well Before Your Final Day

Sometimes a business negotiation in DIFC runs into an extra week, or a family decides to extend a Dubai break across a school holiday. Where your original entry permit category qualifies for an **in-country UAE visa extension**, timing is everything:

- Initiate extension checks **at least seven to ten days prior to your current stay expiry date** (referenced on your entry record via UAE ICP / GDRFA tracking, calculated from your actual date of arrival at UAE border control rather than visa issue date).
- Waiting until the final 24 hours risks encountering weekend/public-holiday cutoffs or sponsor-channel restrictions, which can trigger daily administrative overstay penalties and complicate future Gulf visa applications.

## 3. Understand Airport-to-Airport (A2A) & Oman Status-Change Realities

For visitors already inside the UAE who have utilised eligible in-country extensions and wish to apply for a fresh visit stay, two lawful regional exit pathways are commonly discussed: **Airport-to-Airport (A2A) turnaround flights** and **Oman short-break visa change packages** via Muscat.

Before committing to either route, responsible advisory requires three clear checks:

1. **Real-Time Nationality Eligibility:** Immigration clearance rules for immediate re-entry filings shift periodically by passport nationality and UAE emirate of sponsorship. Always have an experienced visa desk confirm current eligibility *before* purchasing any regional turnaround ticket.
2. **Sovereign Adjudication:** Exiting the UAE fulfills your legal obligation not to overstay your expiring permit—it never obligates UAE immigration authorities to approve a subsequent visa automatically or within a guaranteed hour window.
3. **Comfort & Buffer Planning:** Choosing an **Oman Visa Change Package** with a confirmed Muscat hotel stay often provides a far calmer, more dignified buffer while a new application undergoes review compared with waiting airside on a tight same-day airport turnaround.

## 4. Expanding Your Gulf Trip to Doha, Riyadh, or Yerevan

Dubai's unrivalled flight network also makes twin-centre regional trips effortless when planned ahead:

- **Qatar:** Doha sits just a 70-minute hop away, with entry managed via the **Hayya** portal (including streamlined ETA options for travellers holding qualifying active Western visas or GCC residencies, and specific Discover Qatar hotel rules where mandated).
- **Saudi Arabia:** Business visitors, AlUla cultural explorers, and **Umrah** pilgrims each follow distinct Saudi MOFA pathways—so confirming whether you qualify for an instant Tourist e-Visa (via an active used US, UK, or Schengen visa) versus an authorised Umrah or Tasheer consular filing saves weeks of guesswork.
- **Armenia & Georgia:** Three-hour flights north into the Caucasus offer refreshing mountain scenery and rich heritage as a seamless add-on to any Arabian Gulf itinerary.

*Speak with our dedicated UAE & Gulf Visa Desk for up-to-date requirement verification and current consular & service fee guidance.*
MD,
            ],

            // Post 6 (~690 words, is_featured = false)
            [
                'slug' => 'designing-multi-generational-family-holidays-everyone-loves',
                'category' => 'holiday-planning',
                'tags' => ['family-holidays', 'luxury-escapes', 'packing-and-prep', 'uae-and-gulf'],
                'title' => 'Designing Multi-Generational Family Holidays That Delight Grandparents, Parents & Teenagers Alike',
                'featured_image' => 'beach-sunrise.jpg',
                'is_featured' => false,
                'days_ago' => 48,
                'views' => 279,
                'excerpt' => 'Travelling with three generations is one of life\'s greatest gifts—when paced wisely. Discover how suite configurations, private vans, and anchor moments prevent holiday fatigue.',
                'content' => <<<'MD'
Across Nigerian and international families alike, one travel trend has grown stronger than almost any other over the past five years: **the multi-generational milestone holiday**. Whether celebrating a parent's 70th birthday, rewarding teenagers after major school exams, or reuniting siblings living across Lagos, London, and Toronto in one sunny destination, gathering three generations under one sky creates memories children talk about into adulthood.

Yet anyone who has tried herding ten relatives between separate ride-hailing cars, incompatible restaurant menus, and over-packed sightseeing schedules knows how quickly group logistics can tire out grandparents and frustrate energetic kids. Here are five proven design principles our family travel planners use to keep multi-generational journeys joyful from takeoff to touchdown.

## 1. Choose "High-Infrastructure, Diverse-Interest" Destinations

The best three-generation destinations combine smooth paved accessibility, top-tier healthcare proximity, short transfer distances, and activities that naturally branch by energy level within the same resort neighbourhood:

- **Dubai & Abu Dhabi:** Unbeatable for mixing Palm Jumeirah beachfront cabanas and shaded mall promenades for grandparents with world-class waterparks, desert falconry safaris, and private Marina yachting for parents and teens.
- **Cape Town & The Winelands:** Easy time-zone alignment with Nigeria and Europe (zero jet lag!), revolving cable cars up Table Mountain, Boulders Beach penguin boardwalks, and sprawling vineyard lawns in Franschhoek where children play outdoors while adults enjoy long gourmet lunches.
- **Mediterranean Cruise-and-Stay Voyages:** Unpack once aboard a floating luxury resort visiting Rome, Barcelona, Santorini, and the French Riviera—letting teenagers enjoy onboard sports decks while grandparents savour sea-view balconies and evening theatre without daily suitcase repacking.

## 2. Prioritise Interconnecting Suites & Two- or Three-Bedroom Residences

Booking four standard hotel rooms scattered across different floors subtly fragments a family trip—parents end up whispering in dark hotel rooms at 8:30 PM after young children fall asleep, and morning meet-up times drag out.

Instead, we secure **two- and three-bedroom luxury hotel residences** or **guaranteed internal interconnecting suites** around a shared living lounge and terrace. Early risers can brew morning tea together on the balcony without waking sleeping teenagers, and evenings stay convivial long after younger children are tucked into bed.

## 3. Keep One Shared "Anchor Moment" Per Day—Not Four

The fastest way to exhaust a multi-generational group is scheduling morning-to-night group marches from 9:00 AM until 10:00 PM. Our golden pacing rule is **one shared signature experience per day**, paired with flexible half-days:

- For example, keep mornings completely unhurried around the resort pool and breakfast terrace, then bring all three generations together at 4:00 PM for a **private sunset harbour yacht cruise** or **private desert conservation dinner**.
- Or tour major landmarks together in the cool morning hours (9:30 AM – 1:00 PM), return to the resort for midday rest and swimming, and give parents a romantic evening out while older cousins enjoy supervised resort cinema night.

## 4. Pre-Book One Dedicated Private Sprinter Van With Chauffeur

Trying to hail three separate taxis outside busy attractions—while folding strollers, assisting an older parent's knee comfort, and keeping track of shopping bags—adds needless friction to every outing. Reserving a **private 10- to 16-seater Mercedes-Benz Sprinter or Executive Mini-Coach** with a single familiar driver for your core sightseeing days means:

- Child car seats, bottled water, spare cardigans, and strollers stay safely onboard between stops;
- Grandparents can return comfortably to the hotel whenever they wish without cutting short an afternoon theme-park stop for the younger cousins.

## 5. Coordinate Visas & Flight Arrivals Across Diaspora Cities Early

When part of the family is flying out of **Murtala Mohammed International Airport in Lagos** while aunts or cousins fly in from **Heathrow or Pearson in Toronto**, aligning arrival windows within two hours of one another lets everyone ride the first hotel transfer together and share a celebratory welcome dinner on Night One. Starting group planning **four to six months ahead** also gives Nigerian-based family members calm breathing room for visa documentation while locking in scarce multi-bedroom resort residences before school holiday peaks sell out.

*Planning a milestone birthday, anniversary reunion, or school-holiday family escape? Contact Borderless Priority Tours to craft a multi-generational itinerary tailored around every age in your family.*
MD,
            ],
        ];

        foreach ($posts as $item) {
            $post = BlogPost::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'blog_category_id' => $categories[$item['category']]->id,
                    'user_id' => $authorId,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'featured_image' => $this->seedImage($item['featured_image']),
                    'status' => 'published',
                    'published_at' => now()->subDays($item['days_ago'])->setTime(9, 30),
                    'is_featured' => $item['is_featured'],
                    'views' => $item['views'],
                    'seo_title' => $item['title'].' | Borderless Priority Tours',
                    'seo_description' => $item['excerpt'],
                ]
            );

            $syncIds = array_map(fn (string $tagSlug) => $tags[$tagSlug]->id, $item['tags']);
            $post->tags()->sync($syncIds);
        }
    }

    protected function seedSiteExtras(): void
    {
        // 1. 4 Exact Statistics
        $stats = [
            ['label' => 'Bookings', 'value' => 12000000, 'icon' => 'ticket', 'sort_order' => 1],
            ['label' => 'Destinations Explored', 'value' => 205, 'icon' => 'globe', 'sort_order' => 2],
            ['label' => 'Happy Travellers', 'value' => 11500000, 'icon' => 'smile', 'sort_order' => 3],
            ['label' => 'Awards Won', 'value' => 89, 'icon' => 'award', 'sort_order' => 4],
        ];

        foreach ($stats as $item) {
            Stat::updateOrCreate(
                ['label' => $item['label']],
                [
                    'value' => $item['value'],
                    'prefix' => null,
                    'suffix' => null,
                    'icon' => $item['icon'],
                    'sort_order' => $item['sort_order'],
                    'is_visible' => true,
                ]
            );
        }

        // 2. 2 Promotional Banners
        $banners = [
            [
                'title' => 'Dedicated UAE & Gulf Visa Solutions',
                'subtitle' => 'Seamless documentation advisory for 30- & 60-day UAE visit visas, lawful in-country extensions, airport-to-airport status transitions, and Saudi, Qatar & Oman travel.',
                'image' => 'dubai-coast.jpg',
                'button_label' => 'Explore UAE Visa Deals',
                'button_url' => '/visa-services/uae-visa-deals',
                'position' => 'home',
                'sort_order' => 1,
            ],
            [
                'title' => '2027 Flagship Departures & Private Island Escapes',
                'subtitle' => 'Secure preferred overwater villas, caldera wedding terraces, and private Serengeti-to-Zanzibar safaris with early-booking privileges and concierge flight coordination.',
                'image' => 'cruise-ship.jpg',
                'button_label' => 'Browse Holiday Packages',
                'button_url' => '/tours',
                'position' => 'home',
                'sort_order' => 2,
            ],
        ];

        foreach ($banners as $item) {
            Banner::updateOrCreate(
                ['title' => $item['title']],
                [
                    'subtitle' => $item['subtitle'],
                    'image' => $this->seedImage($item['image']),
                    'button_label' => $item['button_label'],
                    'button_url' => $item['button_url'],
                    'position' => $item['position'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        // 3. 4 Demo Testimonials (explicitly tagged is_demo = true)
        $testimonials = [
            [
                'name' => 'Adebayo & Chisom O.',
                'location' => 'Victoria Island, Lagos',
                'trip' => 'Maldives Overwater Villa Honeymoon',
                'rating' => 5,
                'quote' => 'From meeting us with lounge passes before our seaplane hop in Malé to arranging our floating lagoon breakfast and candlelit sandbank dinner, every detail of our honeymoon felt calm, thoughtful, and effortless.',
            ],
            [
                'name' => 'Arc. Folake Adeyemi',
                'location' => 'Maitama, Abuja',
                'trip' => 'Europe & Schengen Family Visa Advisory',
                'rating' => 5,
                'quote' => 'Their visa desk audited our family documents line by line, spotted an insurance date mismatch before our biometric appointment, and kept communication transparent without ever making unrealistic promises.',
            ],
            [
                'name' => 'Engr. Tunde Balogun',
                'location' => 'Lekki Phase 1, Lagos',
                'trip' => 'Cape Town Executive MICE Retreat',
                'rating' => 5,
                'quote' => 'Moving eighteen directors between Lagos, Cape Town waterfront boardrooms, and Franschhoek wine estates ran like clockwork. Single-point corporate invoicing and protocol coaches saved our team weeks of admin.',
            ],
            [
                'name' => 'Ngozi & Family',
                'location' => 'GRA, Port Harcourt',
                'trip' => 'Dubai Royal Horizons Family Holiday',
                'rating' => 5,
                'quote' => 'Travelling with both our parents and three kids could have been overwhelming, but the interconnecting Palm Jumeirah rooms, dedicated Sprinter chauffeur, and private Marina sunset yacht made everyone smile.',
            ],
        ];

        foreach ($testimonials as $idx => $item) {
            Testimonial::updateOrCreate(
                ['name' => $item['name'], 'trip' => $item['trip']],
                [
                    'location' => $item['location'],
                    'quote' => $item['quote'],
                    'rating' => $item['rating'],
                    'photo' => null,
                    'is_demo' => true,
                    'is_featured' => true,
                    'is_published' => true,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // 4. 12 Gallery Photos across 4 Albums
        $galleryItems = [
            // Album 1: Island Sanctuaries (3)
            [
                'album' => 'Island Sanctuaries',
                'title' => 'Limestone Lagoons of El Nido',
                'image' => 'el-nido.jpg',
                'caption' => 'Emerald karst lagoons and secluded powder-white coves sheltered from open ocean swells.',
            ],
            [
                'album' => 'Island Sanctuaries',
                'title' => 'Granite Boulders of Seychelles',
                'image' => 'seychelles.jpg',
                'caption' => 'Sculpted pink-granite boulders meeting warm turquoise Indian Ocean shallows at Anse Source d\'Argent.',
            ],
            [
                'album' => 'Island Sanctuaries',
                'title' => 'Andaman Sunset Over Phuket',
                'image' => 'phuket.jpg',
                'caption' => 'Longtail wooden boats anchored off Thailand\'s palm-lined Andaman coastline at dusk.',
            ],

            // Album 2: European Grand Tour (3)
            [
                'album' => 'European Grand Tour',
                'title' => 'Morning Mist on the Grand Canal, Venice',
                'image' => 'venice.jpg',
                'caption' => 'Gondolas resting before Renaissance palazzo facades in the timeless lagoon city of Venice.',
            ],
            [
                'album' => 'European Grand Tour',
                'title' => 'Mirror Waters of the Italian Dolomites',
                'image' => 'dolomites-lake.jpg',
                'caption' => 'Lago di Braies reflecting sheer limestone spires and alpine larch forests in Northern Italy.',
            ],
            [
                'album' => 'European Grand Tour',
                'title' => 'High Alpine Villages of the Swiss Alps',
                'image' => 'swiss-alps.jpg',
                'caption' => 'Crisp mountain air, panoramic glacier railways, and timber chalets beneath snow-crowned Swiss peaks.',
            ],

            // Album 3: African Wilderness (3)
            [
                'album' => 'African Wilderness',
                'title' => 'Golden Dusk Across the Serengeti',
                'image' => 'safari-sunset.jpg',
                'caption' => 'Silhouetted umbrella acacias glowing amber as evening settles over East Africa\'s endless plains.',
            ],
            [
                'album' => 'African Wilderness',
                'title' => 'Timeless Monuments of Ancient Egypt',
                'image' => 'egypt.jpg',
                'caption' => 'Millennia of pharaonic artistry illuminated along the Nile corridor and Giza plateau.',
            ],
            [
                'album' => 'African Wilderness',
                'title' => 'Zellige Courtyards & Medinas of Morocco',
                'image' => 'morocco.jpg',
                'caption' => 'Intricate mosaic craftsmanship, spice-scented souks, and serene riad sanctuaries in Marrakech.',
            ],

            // Album 4: Arabian Horizons (3)
            [
                'album' => 'Arabian Horizons',
                'title' => 'Twilight Spires of Downtown Dubai',
                'image' => 'dubai-skyline.jpg',
                'caption' => 'Futuristic towers rising between the Arabian Gulf and golden desert horizons.',
            ],
            [
                'album' => 'Arabian Horizons',
                'title' => 'Modern Skylines of Riyadh',
                'image' => 'riyadh.jpg',
                'caption' => 'Architectural icons illuminating Saudi Arabia\'s fast-evolving business and cultural capital.',
            ],
            [
                'album' => 'Arabian Horizons',
                'title' => 'Above the Clouds En Route to the Gulf',
                'image' => 'wing-clouds.jpg',
                'caption' => 'Seamless international air connections linking West Africa with Arabian and global gateways.',
            ],
        ];

        foreach ($galleryItems as $idx => $item) {
            Gallery::updateOrCreate(
                ['title' => $item['title'], 'album' => $item['album']],
                [
                    'image' => $this->seedImage($item['image']),
                    'caption' => $item['caption'],
                    'sort_order' => $idx + 1,
                    'is_published' => true,
                ]
            );
        }
    }
}
