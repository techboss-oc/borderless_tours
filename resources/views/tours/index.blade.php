<x-layouts.app
    title="Tour Packages & Curated Holidays"
    description="Explore international holiday packages, luxury honeymoons, group getaways and fixed departure tours with Borderless Priority Tours."
>
    @php
        $heroImg = $tours->first()?->featured_image;
    @endphp

    <x-page-hero
        eyebrow="Curated Global Voyages"
        title="Your Next Adventure <em>Starts Here.</em>"
        subtitle="Handcrafted holiday packages, fixed group departures, romantic island escapes and bespoke private tours across six continents."
        :image="$heroImg"
        :breadcrumbs="[['label' => 'Tour Packages']]"
    />

    <section class="section-y bg-navy-50/40">
        <div class="container-x">
            {{-- Filter Bar --}}
            <form action="{{ route('tours.index') }}" method="GET" class="rounded-3xl bg-white border border-navy-100 p-5 sm:p-6 shadow-sm mb-10">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                    <div class="lg:col-span-3">
                        <label for="f-where" class="label">Search Keyword / Country</label>
                        <input id="f-where" type="text" name="where" value="{{ request('where') ?: request('q') }}" placeholder="e.g. Maldives, Dubai, Safari" class="input">
                    </div>

                    <div class="lg:col-span-2">
                        <label for="f-dest" class="label">Destination</label>
                        <select id="f-dest" name="destination" class="input">
                            <option value="">All Destinations</option>
                            @foreach($destinations as $d)
                                <option value="{{ $d->slug }}" @selected(request('destination') === $d->slug)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="f-cat" class="label">Experience Style</label>
                        <select id="f-cat" name="category" class="input">
                            <option value="">All Categories</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="f-max" class="label">Max Budget (USD)</label>
                        <input id="f-max" type="number" name="price_max" value="{{ request('price_max') }}" placeholder="e.g. 3500" min="0" step="100" class="input">
                    </div>

                    <div class="lg:col-span-2">
                        <label for="f-sort" class="label">Sort By</label>
                        <select id="f-sort" name="sort" class="input">
                            <option value="featured" @selected(request('sort', 'featured') === 'featured')>Recommended</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                            <option value="latest" @selected(request('sort') === 'latest')>Newest Packages</option>
                        </select>
                    </div>

                    <div class="lg:col-span-1 flex gap-2">
                        <button type="submit" class="btn btn-royal w-full py-3.5 rounded-2xl" aria-label="Apply filters">
                            <i data-lucide="search" class="w-4 h-4"></i>
                            <span class="lg:hidden">Filter Tours</span>
                        </button>
                    </div>
                </div>

                @if(request()->hasAny(['where', 'q', 'destination', 'category', 'region', 'price_max', 'price_min', 'travellers', 'date']))
                    <div class="mt-4 pt-4 border-t border-navy-100 flex items-center justify-between text-xs">
                        <span class="text-navy-500">Found <strong class="text-navy-900">{{ $tours->total() }}</strong> matching tour {{ \Illuminate\Support\Str::plural('package', $tours->total()) }}</span>
                        <a href="{{ route('tours.index') }}" class="font-bold text-sunset-600 hover:underline">Clear all filters</a>
                    </div>
                @endif
            </form>

            @if($tours->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($tours as $tour)
                        <x-tour-card :tour="$tour" />
                    @endforeach
                </div>

                {{ $tours->links() }}
            @else
                <div class="rounded-3xl bg-white border border-navy-100 p-12 text-center max-w-xl mx-auto">
                    <span class="w-14 h-14 rounded-2xl bg-royal-50 text-royal-600 grid place-items-center mx-auto mb-4">
                        <i data-lucide="compass" class="w-6 h-6"></i>
                    </span>
                    <h2 class="font-display text-2xl text-navy-900">No Matching Pre-Packaged Tours Found</h2>
                    <p class="mt-2 text-sm text-navy-600 leading-relaxed">
                        Many of our finest voyages are custom-built to order. Tell our travel specialists where and when you would like to travel.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('tours.index') }}" class="btn btn-outline btn-sm">View All Packages</a>
                        <x-whatsapp-button :message="wa()->general()" label="Request Custom Itinerary" class="btn btn-wa btn-sm" />
                    </div>
                </div>
            @endif
        </div>
    </section>

    <x-cta-band />
</x-layouts.app>

