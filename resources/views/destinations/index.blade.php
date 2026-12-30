<x-layouts.app
    title="International Destinations"
    description="Explore handpicked destinations across Europe, Asia, Africa, North & South America, Australia and Undiscovered Horizons with Borderless Priority Tours."
>
    @php
        $heroImg = $destinations->first()?->image ?? $regions->first()?->image;
    @endphp

    <x-page-hero
        eyebrow="Global Destination Portfolio"
        title="Explore Extraordinary <em>Places Worldwide.</em>"
        subtitle="From sun-drenched Indian Ocean atolls and Arabian skylines to alpine rail journeys and African wildlife reserves."
        :image="$heroImg"
        :breadcrumbs="[['label' => 'Destinations']]"
    />

    {{-- Region Pills --}}
    @if($regions->isNotEmpty())
        <section class="py-8 bg-navy-950 border-b border-white/10">
            <div class="container-x flex items-center gap-2.5 overflow-x-auto no-scrollbar">
                <a
                    href="{{ route('destinations.index') }}"
                    class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider shrink-0 transition {{ !request('region') ? 'bg-sunset-500 text-white' : 'bg-white/8 text-navy-100 hover:bg-white/15' }}"
                >
                    All Regions
                </a>
                @foreach($regions as $reg)
                    <a
                        href="{{ route('destinations.index', ['region' => $reg->slug]) }}"
                        class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider shrink-0 transition {{ request('region') === $reg->slug ? 'bg-sunset-500 text-white' : 'bg-white/8 text-navy-100 hover:bg-white/15' }}"
                    >
                        {{ $reg->name }} ({{ $reg->destinations_count ?? 0 }})
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section-y bg-white">
        <div class="container-x">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10">
                <div>
                    <h2 class="font-display text-2xl sm:text-3xl text-navy-900">
                        {{ request('region') ? ($regions->firstWhere('slug', request('region'))?->name ?? 'Selected Region') : 'All Destinations' }}
                    </h2>
                    <p class="text-sm text-navy-500 mt-1">{{ $destinations->total() }} {{ \Illuminate\Support\Str::plural('destination', $destinations->total()) }} available</p>
                </div>

                <form action="{{ route('destinations.index') }}" method="GET" class="flex gap-2 w-full sm:w-80">
                    @if(request('region'))
                        <input type="hidden" name="region" value="{{ request('region') }}">
                    @endif
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Filter by city or country..." class="input py-2.5 text-sm">
                    <button type="submit" class="btn btn-navy btn-sm" aria-label="Filter destinations"><i data-lucide="search" class="w-4 h-4"></i></button>
                </form>
            </div>

            @if($destinations->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($destinations as $dest)
                        <x-destination-card :destination="$dest" :tall="true" />
                    @endforeach
                </div>

                {{ $destinations->links() }}
            @else
                <div class="rounded-3xl bg-navy-50/60 border border-navy-100 p-12 text-center max-w-lg mx-auto">
                    <h3 class="font-display text-2xl text-navy-900">Looking for Another Destination?</h3>
                    <p class="text-sm text-navy-600 mt-2">Our travel desk plans custom itineraries to over 200 global cities and islands.</p>
                    <x-whatsapp-button :message="wa()->general()" label="Ask a Destination Specialist" class="btn btn-wa mt-5" />
                </div>
            @endif
        </div>
    </section>

    <x-cta-band />
</x-layouts.app>

