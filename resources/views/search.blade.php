<x-layouts.app
    :title="$q ? 'Search Results for '.$q : 'Search Tours, Destinations & Visas'"
    description="Search Borderless Priority Tours holiday packages, destinations, visa services and travel guides."
>
    <x-page-hero
        eyebrow="Global Search"
        :title="$q ? 'Results for <em>&ldquo;'.e($q).'&rdquo;</em>' : 'Where Would You Like to <em>Explore?</em>'"
        :subtitle="$q ? 'Found '.$totalCount.' matching travel experiences, destinations, services and guides.' : 'Search across our international tour packages, destinations, visa services and travel guides.'"
        :breadcrumbs="[['label' => 'Search']]"
        :compact="true"
    />

    <section class="section-y bg-white">
        <div class="container-x space-y-14">
            <form action="{{ route('search') }}" method="GET" class="max-w-2xl flex gap-3">
                <input type="search" name="q" value="{{ $q }}" placeholder="Search Maldives, Dubai, Paris, Thailand..." class="input text-base" autofocus>
                <button type="submit" class="btn btn-royal px-7">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Search</span>
                </button>
            </form>

            @if($q !== '' && $totalCount === 0)
                <div class="rounded-3xl bg-navy-50/70 border border-navy-100 p-10 text-center max-w-xl">
                    <h2 class="font-display text-2xl text-navy-900">No Exact Matches Found for &ldquo;{{ $q }}&rdquo;</h2>
                    <p class="text-sm text-navy-600 mt-2">Our travel specialists can create a custom package or advise on visa requirements for almost any destination worldwide.</p>
                    <x-whatsapp-button :message="wa()->general()" label="Ask a Specialist on WhatsApp" class="btn btn-wa mt-5" />
                </div>
            @endif

            @if($tours->isNotEmpty())
                <div>
                    <h2 class="font-display text-2xl text-navy-900 mb-6">Tour Packages ({{ $tours->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($tours as $tour)
                            <x-tour-card :tour="$tour" />
                        @endforeach
                    </div>
                </div>
            @endif

            @if($destinations->isNotEmpty())
                <div>
                    <h2 class="font-display text-2xl text-navy-900 mb-6">Destinations ({{ $destinations->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                        @foreach($destinations as $dest)
                            <x-destination-card :destination="$dest" />
                        @endforeach
                    </div>
                </div>
            @endif

            @if($visas->isNotEmpty())
                <div>
                    <h2 class="font-display text-2xl text-navy-900 mb-6">Visa Services ({{ $visas->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                        @foreach($visas as $v)
                            <x-visa-card :service="$v" />
                        @endforeach
                    </div>
                </div>
            @endif

            @if($transfers->isNotEmpty())
                <div>
                    <h2 class="font-display text-2xl text-navy-900 mb-6">Private Transfers ({{ $transfers->count() }})</h2>
                    <div class="grid sm:grid-cols-2 gap-5">
                        @foreach($transfers as $tr)
                            <a href="{{ route('transfers.show', $tr) }}" class="p-5 rounded-2xl border border-navy-100 hover:border-royal-300 flex items-center justify-between gap-4 transition">
                                <div>
                                    <div class="font-display text-lg text-navy-900">{{ $tr->title }}</div>
                                    <div class="text-xs text-navy-500">{{ $tr->vehicle_type }}</div>
                                </div>
                                <i data-lucide="arrow-up-right" class="w-4 h-4 text-royal-600"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($posts->isNotEmpty())
                <div>
                    <h2 class="font-display text-2xl text-navy-900 mb-6">Travel Guides ({{ $posts->count() }})</h2>
                    <div class="grid sm:grid-cols-3 gap-6">
                        @foreach($posts as $p)
                            <a href="{{ route('blog.show', $p) }}" class="p-6 rounded-3xl border border-navy-100 hover:shadow-lg transition block">
                                <div class="text-xs text-royal-600 font-bold mb-1">{{ $p->category?->name }}</div>
                                <div class="font-display text-lg text-navy-900">{{ $p->title }}</div>
                                <p class="text-xs text-navy-500 mt-2 line-clamp-2">{{ $p->excerpt }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>

