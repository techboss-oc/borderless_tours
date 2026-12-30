<x-layouts.app
    title="About Borderless Priority Tours | Destination Management Company"
    description="Borderless Priority Tours is an international Destination Management Company (DMC) offering holiday packages, visa assistance, medical tourism and private travel services."
>
    @php
        $heroImg = $featuredDestination?->image;
    @endphp

    <x-page-hero
        eyebrow="Welcome to Borderless Priority Tours"
        title="Experience the World, <em>One Voyage at a Time.</em>"
        subtitle="Let us transport you with our highly affordable and reliable holiday packages."
        :image="$heroImg"
        :breadcrumbs="[['label' => 'About Us']]"
    >
        <a href="{{ route('tours.index') }}" class="btn btn-primary">Explore Holiday Packages</a>
        <a href="{{ route('contact') }}" class="btn btn-ghost">Contact Our Lagos Office</a>
    </x-page-hero>

    {{-- Who We Are --}}
    <section class="section-y bg-white">
        <div class="container-x space-y-24">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="eyebrow">Who We Are</div>
                    <h2 class="display text-3xl sm:text-5xl text-navy-900">
                        Traveling Opens the Door to <em>Creating Memories.</em>
                    </h2>
                    <p class="text-base sm:text-lg text-navy-700 leading-relaxed">
                        We feel obliged to introduce our ambitious agency, a Destination Management Company (DMC), <strong>BORDERLESS PRIORITY TOURS</strong>, as an entity which takes care of any tour and travel requirements of its esteemed clients at the global level.
                    </p>
                    <p class="text-base sm:text-lg text-navy-700 leading-relaxed">
                        Borderless Priority Tours is a one-stop agency that offers a complete range of travel and tourism-related services.
                    </p>
                    <p class="text-base sm:text-lg text-navy-700 leading-relaxed">
                        Superior knowledge, efficient planning and the ability to anticipate and resolve potential problems along the way are the reasons behind our success.
                    </p>

                    <div class="pt-3 flex flex-wrap gap-3">
                        <span class="px-4 py-2 rounded-xl bg-navy-50 border border-gold-300/60 text-xs font-bold text-navy-800">
                            DMC · Destination Management Company
                        </span>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-[2.2rem] bg-navy-950 text-white p-8 sm:p-10 shadow-2xl space-y-6">
                        <div>
                            <div class="text-xs uppercase tracking-[0.26em] text-gold-300 font-bold mb-2">Our Vision</div>
                            <p class="font-display text-2xl text-white leading-snug">
                                To become a trusted leader in the global tourism industry through excellence, personalised travel experiences and reliable services.
                            </p>
                        </div>
                        <div class="pt-6 border-t border-white/10">
                            <div class="text-xs uppercase tracking-[0.26em] text-turquoise-300 font-bold mb-2">Our Mission</div>
                            <p class="text-sm text-navy-100/90 leading-relaxed">
                                To make international travel accessible, seamless and deeply rewarding for individuals, families and corporate organisations through honest advisory, vetted global partners and proactive care from planning to return.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Our Story & Travel Philosophy --}}
            <div class="grid md:grid-cols-2 gap-8">
                <div class="rounded-[2rem] bg-navy-50/70 border border-navy-100 p-8 sm:p-10">
                    <div class="eyebrow mb-3">Our Story</div>
                    <h3 class="font-display text-2xl sm:text-3xl text-navy-900 mb-4">Born Along Lagos's International Gateway</h3>
                    <p class="text-sm sm:text-base text-navy-600 leading-relaxed">
                        Headquartered along Murtala Mohammed International Airport Road in Ajao Estate, Lagos, Borderless Priority Tours grew out of a clear conviction: travellers deserve an international-calibre Destination Management Company that combines global reach with warm, accountable local service. From single-country holiday breaks to complex multi-continent delegations and medical travel via Borderless Priority Care, we coordinate every touchpoint under one roof.
                    </p>
                </div>

                <div class="rounded-[2rem] bg-royal-50/50 border border-royal-100 p-8 sm:p-10">
                    <div class="eyebrow mb-3">Our Travel Philosophy</div>
                    <h3 class="font-display text-2xl sm:text-3xl text-navy-900 mb-4">Anticipate Every Detail Before Takeoff</h3>
                    <p class="text-sm sm:text-base text-navy-600 leading-relaxed">
                        Great travel feels effortless only because dozens of moving parts — transit rules, visa checklists, flight connections, airport meet-and-greet and hotel rooming — were verified ahead of time. We treat every client's journey with executive-level diligence, whether you are booking a weekend Dubai getaway, a Mediterranean honeymoon or an urgent medical consultation abroad.
                    </p>
                </div>
            </div>

            {{-- Our Values --}}
            <div>
                <x-section-heading
                    eyebrow="Core Principles"
                    title="The Values Guiding Every <em>Journey.</em>"
                    align="center"
                />
                <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-stagger>
                    @foreach([
                        ['icon' => 'shield-check', 'title' => 'Integrity & Transparency', 'desc' => 'Honest pricing, realistic visa guidance and clear documentation without exaggerated promises.'],
                        ['icon' => 'sparkles', 'title' => 'Personalised Craft', 'desc' => 'No two travellers are identical — we shape pacing, hotels and experiences around your priorities.'],
                        ['icon' => 'clock', 'title' => 'Proactive Reliability', 'desc' => 'Anticipating and resolving travel friction before it ever reaches your itinerary.'],
                        ['icon' => 'earth', 'title' => 'Global Reach, Local Care', 'desc' => 'Worldwide DMC partnerships paired with an accessible Lagos team you can call or visit.'],
                    ] as $val)
                        <div data-reveal class="rounded-3xl bg-white border border-navy-100 p-7 shadow-sm">
                            <span class="w-11 h-11 rounded-2xl bg-royal-50 text-royal-600 grid place-items-center mb-4">
                                <i data-lucide="{{ $val['icon'] }}" class="w-5 h-5"></i>
                            </span>
                            <h3 class="font-display text-xl text-navy-900">{{ $val['title'] }}</h3>
                            <p class="mt-2 text-sm text-navy-600 leading-relaxed">{{ $val['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Our Complete Range of Services --}}
            <div class="rounded-[2.25rem] bg-navy-950 text-white p-8 sm:p-12 lg:p-16">
                <div class="max-w-2xl mb-10">
                    <div class="eyebrow eyebrow-light mb-3">One-Stop DMC Portfolio</div>
                    <h2 class="font-display text-3xl sm:text-4xl text-white">Our Complete Range of Services &amp; Global Reach</h2>
                    <p class="text-navy-200 text-sm sm:text-base mt-2">Serving leisure travellers, honeymooners, families, corporate MICE teams and medical travellers across Africa, the Middle East, Europe, Asia, the Americas and Oceania.</p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach([
                        ['title' => 'Holiday & Tour Packages', 'desc' => 'Fixed departures, luxury resorts, honeymoons, destination weddings & family holidays.', 'url' => route('tours.index'), 'icon' => 'compass'],
                        ['title' => 'Visa Application Assistance', 'desc' => 'Advisory & checklist verification for UK, US, Canada, Schengen, UAE, Australia & more.', 'url' => route('visa.index'), 'icon' => 'stamp'],
                        ['title' => 'UAE & Regional Visa Desk', 'desc' => 'UAE visit visas, extensions, airport-to-airport status changes, Oman, Qatar, KSA & Armenia.', 'url' => route('uae-visa.index'), 'icon' => 'sparkles'],
                        ['title' => 'Borderless Priority Care', 'desc' => 'International medical tourism hospital coordination, travel & patient accommodation.', 'url' => route('medical.index'), 'icon' => 'heart-pulse'],
                        ['title' => 'Private Chauffeur Transfers', 'desc' => 'Airport meet-and-assist, executive sedans, luxury SUVs & group coaches.', 'url' => route('transfers.index'), 'icon' => 'car'],
                        ['title' => 'Flight Booking Quotations', 'desc' => 'Competitive multi-airline fare options across all cabin classes.', 'url' => route('flights.index'), 'icon' => 'plane-takeoff'],
                    ] as $svc)
                        <a href="{{ $svc['url'] }}" class="rounded-3xl bg-white/[0.05] hover:bg-white/10 border border-white/12 p-6 transition block">
                            <i data-lucide="{{ $svc['icon'] }}" class="w-5 h-5 text-gold-300 mb-3"></i>
                            <h3 class="font-display text-xl text-white">{{ $svc['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-navy-200 mt-2 leading-relaxed">{{ $svc['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-cta-band />
</x-layouts.app>

