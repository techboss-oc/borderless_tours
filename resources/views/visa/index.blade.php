<x-layouts.app
    title="International Visa Application & Advisory Services"
    description="Professional visa documentation review and application assistance for UAE, UK, Canada, USA, Schengen Europe, Australia, Africa, Asia and South America."
    :wa="wa()->visa()"
>
    @php
        $heroImg = $globalVisas->first()?->image ?? $uaeDeals->first()?->image;
    @endphp

    <x-page-hero
        eyebrow="Global Visa Assistance"
        title="Your Next Destination Is <em>Closer Than You Think.</em>"
        subtitle="Meticulous visa advisory, document verification and application preparation for tourist, business, family and medical travel worldwide."
        :image="$heroImg"
        :breadcrumbs="[['label' => 'Visa Services']]"
    >
        <a href="#visa-enquiry-form" class="btn btn-primary">
            <span>Apply for Visa Assistance</span>
            <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
        </a>
        <a href="{{ route('uae-visa.index') }}" class="btn btn-ghost">
            <span>UAE &amp; Gulf Visa Deals</span>
        </a>
    </x-page-hero>

    <section class="section-y bg-white">
        <div class="container-x space-y-20">
            {{-- Global Visa Destinations --}}
            <div>
                <x-section-heading
                    eyebrow="Worldwide Coverage"
                    title="International Visa <em>Destinations.</em>"
                    subtitle="Select a destination to review general eligibility notes, document checklists and submit an enquiry."
                />

                @if($globalVisas->isNotEmpty())
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($globalVisas as $service)
                            <x-visa-card :service="$service" />
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- UAE & Gulf Spotlight --}}
            @if($uaeDeals->isNotEmpty())
                <div class="rounded-[2.25rem] bg-navy-950 text-white p-8 sm:p-12 lg:p-14">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                        <div>
                            <div class="eyebrow eyebrow-light mb-3">Middle East &amp; Regional Desk</div>
                            <h2 class="font-display text-3xl sm:text-4xl text-white">UAE, Gulf &amp; Regional Visa Assistance</h2>
                            <p class="text-navy-200 text-sm sm:text-base mt-2 max-w-2xl">
                                Dedicated coordination for UAE visit visas, extensions, airport-to-airport status changes, Oman visa changes, Qatar, Saudi Arabia and Armenia.
                            </p>
                        </div>
                        <a href="{{ route('uae-visa.index') }}" class="btn btn-primary self-start lg:self-auto">
                            <span>Explore UAE Visa Desk</span>
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($uaeDeals->take(4) as $deal)
                            <a href="{{ route('visa.show', $deal) }}" class="rounded-2xl bg-white/[0.06] hover:bg-white/10 border border-white/12 p-5 transition block">
                                <div class="text-[11px] uppercase tracking-widest text-gold-300 font-bold">{{ $deal->country ?: 'UAE & Gulf' }}</div>
                                <h3 class="font-display text-lg text-white mt-1">{{ $deal->title }}</h3>
                                <p class="text-xs text-navy-200 mt-1.5 line-clamp-2">{{ $deal->short_description }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Application Enquiry Form --}}
            <div class="max-w-4xl mx-auto">
                @include('visa._form', ['allServices' => $allServices, 'selectedService' => null])
            </div>
        </div>
    </section>
</x-layouts.app>

