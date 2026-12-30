<x-layouts.app
    :title="$region->seo_title ?: $region->name.' Travel & Tour Packages'"
    :description="$region->seo_description ?: $region->tagline"
    :image="$region->image"
>
    <x-page-hero
        eyebrow="World Region"
        :title="$region->name"
        :subtitle="$region->tagline"
        :image="$region->image"
        :breadcrumbs="[
            ['label' => 'Destinations', 'url' => route('destinations.index')],
            ['label' => $region->name],
        ]"
    />

    <section class="section-y bg-white">
        <div class="container-x space-y-16">
            @if(filled($region->description))
                <div class="max-w-3xl">
                    <x-prose :content="$region->description" />
                </div>
            @endif

            @if($destinations->isNotEmpty())
                <div>
                    <x-section-heading
                        eyebrow="Featured Places"
                        :title="'Destinations in <em>'.e($region->name).'</em>'"
                    />
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($destinations as $dest)
                            <x-destination-card :destination="$dest" />
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <x-section-heading
                    eyebrow="Available Packages"
                    :title="'Curated Voyages Across <em>'.e($region->name).'</em>'"
                />
                @if($tours->isNotEmpty())
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($tours as $tour)
                            <x-tour-card :tour="$tour" />
                        @endforeach
                    </div>
                    {{ $tours->links() }}
                @else
                    <div class="mt-8 rounded-3xl bg-navy-50/60 border border-navy-100 p-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div>
                            <h3 class="font-display text-xl text-navy-900">Planning a Tailor-Made Journey to {{ $region->name }}?</h3>
                            <p class="text-sm text-navy-600 mt-1">Speak with our specialists for custom hotel, flight, visa and guided touring options.</p>
                        </div>
                        <x-whatsapp-button
                            :message="'Hello Borderless Priority Tours, I would like to plan a journey to '.$region->name.'. Please share recommendations.'"
                            label="Chat on WhatsApp"
                            class="btn btn-wa shrink-0"
                        />
                    </div>
                @endif
            </div>

            @if($otherRegions->isNotEmpty())
                <div class="pt-10 border-t border-navy-100">
                    <h3 class="font-display text-2xl text-navy-900 mb-5">Explore Other World Regions</h3>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($otherRegions as $r)
                            <a href="{{ route('regions.show', $r) }}" class="px-5 py-2.5 rounded-full border border-navy-200 text-sm font-semibold text-navy-800 hover:bg-navy-900 hover:text-white transition">
                                {{ $r->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>

