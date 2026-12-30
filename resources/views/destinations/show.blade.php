<x-layouts.app
    :title="$destination->seo_title ?: $destination->name.($destination->country ? ', '.$destination->country : '').' Tours & Holidays'"
    :description="$destination->seo_description ?: $destination->short_description"
    :image="$destination->image"
    :wa="'Hello Borderless Priority Tours, I am interested in travelling to '.$destination->name.'. Please share available packages and requirements.'"
>
    <x-page-hero
        :eyebrow="$destination->country ?: ($destination->region?->name ?: 'Destination Guide')"
        :title="$destination->name"
        :subtitle="$destination->tagline ?: $destination->short_description"
        :image="$destination->image"
        :breadcrumbs="array_values(array_filter([
            ['label' => 'Destinations', 'url' => route('destinations.index')],
            $destination->region ? ['label' => $destination->region->name, 'url' => route('regions.show', $destination->region)] : null,
            ['label' => $destination->name],
        ]))"
    >
        <x-whatsapp-button
            :message="'Hello Borderless Priority Tours, I would like to plan a trip to '.$destination->name.'. Please share tour packages and visa guidance.'"
            :label="'Plan Your '.$destination->name.' Trip'"
            class="btn btn-wa"
        />
        @if($destination->best_time)
            <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full glass text-xs font-semibold text-gold-200">
                <i data-lucide="sun" class="w-4 h-4 text-gold-300"></i>
                <span>Best Time: {{ $destination->best_time }}</span>
            </span>
        @endif
    </x-page-hero>

    <section class="section-y bg-white">
        <div class="container-x space-y-16">
            {{-- Overview + Travel Highlights --}}
            <div class="grid lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-7">
                    <div class="eyebrow mb-3">Destination Briefing</div>
                    <h2 class="font-display text-3xl text-navy-900 mb-5">Discover {{ $destination->name }}</h2>
                    <x-prose :content="$destination->description ?: $destination->short_description" />
                </div>

                <div class="lg:col-span-5 space-y-6">
                    @if(!empty($destination->highlights))
                        <div class="rounded-3xl bg-navy-950 text-white p-7 sm:p-8 shadow-xl">
                            <div class="text-xs uppercase tracking-[0.25em] text-gold-300 font-bold mb-4">Signature Highlights</div>
                            <ul class="space-y-3 text-sm text-navy-100">
                                @foreach($destination->highlights as $hl)
                                    <li class="flex items-start gap-3">
                                        <i data-lucide="sparkles" class="w-4 h-4 text-turquoise-300 mt-0.5 shrink-0"></i>
                                        <span>{{ $hl }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="rounded-3xl bg-navy-50/70 border border-navy-100 p-6 space-y-3 text-sm">
                        <h3 class="font-display text-xl text-navy-900">Need Flights or Visa Support for {{ $destination->country ?: $destination->name }}?</h3>
                        <p class="text-navy-600 text-xs leading-relaxed">Our Lagos desk handles flight quotations, visa documentation and private airport transfers alongside your hotel or tour package.</p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <a href="{{ route('visa.index') }}" class="btn btn-outline btn-sm">Visa Assistance</a>
                            <a href="{{ route('flights.index') }}" class="btn btn-royal btn-sm">Flight Quote</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Destination Gallery --}}
            @if(!empty($destination->gallery))
                <div>
                    <h3 class="font-display text-2xl text-navy-900 mb-6">Scenes From {{ $destination->name }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($destination->gallery as $gPath)
                            <div class="aspect-[16/11] rounded-3xl overflow-hidden bg-navy-900 shadow-md">
                                <x-media :path="$gPath" :alt="$destination->name" sizes="(min-width: 1024px) 33vw, 100vw" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" />
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Available Tours --}}
            <div>
                <x-section-heading
                    eyebrow="Curated Packages"
                    :title="'Available Tours in <em>'.e($destination->name).'</em>'"
                />
                @if($tours->isNotEmpty())
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($tours as $tour)
                            <x-tour-card :tour="$tour" />
                        @endforeach
                    </div>
                    {{ $tours->links() }}
                @else
                    <div class="mt-8 rounded-3xl bg-navy-50/70 border border-navy-100 p-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div>
                            <h3 class="font-display text-xl text-navy-900">Tailor-Made {{ $destination->name }} Packages</h3>
                            <p class="text-sm text-navy-600 mt-1">Contact our travel designers for a custom quotation matching your exact travel dates.</p>
                        </div>
                        <x-whatsapp-button
                            :message="'Hello Borderless Priority Tours, please build a custom itinerary for '.$destination->name.'.'"
                            label="Request Custom Package"
                            class="btn btn-wa shrink-0"
                        />
                    </div>
                @endif
            </div>

            @if($relatedDestinations->isNotEmpty())
                <div class="pt-10 border-t border-navy-100">
                    <h3 class="font-display text-2xl text-navy-900 mb-6">More Destinations to Consider</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($relatedDestinations as $rel)
                            <x-destination-card :destination="$rel" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>

