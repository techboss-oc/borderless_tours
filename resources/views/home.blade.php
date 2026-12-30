<x-layouts.app>
    @php
        $slides = $heroSlides->isNotEmpty()
            ? $heroSlides
            : collect([['image' => null, 'label' => setting('company_name')]]);
        $firstHeroImg = $slides->first()['image'] ?? null;
    @endphp

    {{-- =====================================================================
         1. CINEMATIC FULL-SCREEN HERO + LIVE DESTINATION SEARCH
    ====================================================================== --}}
    <section
        data-hero
        x-data="heroSlider(7500)"
        class="relative isolate min-h-[100svh] flex flex-col justify-start sm:justify-between bg-navy-950 text-white pt-24 pb-10 sm:pt-32 sm:pb-12 lg:pt-40 lg:pb-16 overflow-hidden"
    >
        {{-- Background Slideshow --}}
        <div class="absolute inset-0 -z-20">
            @foreach($slides as $idx => $slide)
                <div class="hero-slide absolute inset-0 {{ $idx === 0 ? 'is-active' : '' }}" :class="index === {{ $idx }} ? 'is-active' : ''">
                    <x-media
                        :path="$slide['image']"
                        :alt="$slide['label']"
                        :eager="$idx === 0"
                        sizes="100vw"
                        class="w-full h-full object-cover"
                    />
                </div>
            @endforeach
        </div>

        {{-- Atmospheric Luxury Black & Gold Overlays --}}
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950/94 via-navy-950/72 to-navy-950/42"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-navy-950 via-navy-950/25 to-navy-950/65"></div>
        <div class="pointer-events-none absolute -top-24 right-1/4 -z-10 w-[34rem] h-[34rem] rounded-full bg-gold-500/15 blur-3xl"></div>

        {{-- Subtle DMC Background Watermark --}}
        <div aria-hidden="true" class="pointer-events-none select-none absolute inset-0 -z-10 overflow-hidden flex flex-col items-center justify-center">
            <span class="font-display font-bold tracking-[0.22em] text-gold-300/[0.08] leading-none text-[28vw] sm:text-[22vw] lg:text-[18rem] xl:text-[22rem]">
                DMC
            </span>
            <span class="text-[10px] sm:text-xs md:text-sm uppercase tracking-[0.42em] sm:tracking-[0.55em] text-gold-200/[0.14] font-bold -mt-2 sm:-mt-4 text-center px-4">
                Destination Management Company
            </span>
        </div>

        <div class="container-x sm:my-auto py-4 sm:py-8 lg:py-12">
            <div class="grid lg:grid-cols-12 gap-10 items-end">
                <div class="lg:col-span-8">
                    <div class="inline-flex flex-wrap items-center gap-x-2.5 gap-y-1 px-3.5 py-1.5 rounded-full glass text-[11px] sm:text-xs font-semibold text-gold-200 mb-5 sm:mb-6 max-w-full" data-reveal>
                        <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse shrink-0"></span>
                        <span>{{ setting('company_tagline', 'Experience the world, One voyage at a time.') }}</span>
                    </div>

                    <h1 class="display display-light text-4xl sm:text-6xl lg:text-[4.85rem] xl:text-[5.35rem] text-white leading-[0.98] tracking-tight" data-split>
                        {{ setting('hero_heading', 'The World Is Yours to Explore.') }}
                    </h1>

                    <p class="mt-6 text-base sm:text-lg lg:text-xl text-navy-100/90 max-w-2xl leading-relaxed" data-reveal data-delay="0.15">
                        {{ setting('hero_description', 'Experience extraordinary destinations, unforgettable journeys and seamless travel experiences with Borderless Priority Tours.') }}
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-3.5" data-reveal data-delay="0.25">
                        <a href="{{ route('destinations.index') }}" class="btn btn-primary btn-lg" data-magnetic>
                            <span>{{ setting('hero_cta_primary', 'Explore Destinations') }}</span>
                            <i data-lucide="compass" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('tours.index') }}" class="btn btn-ghost btn-lg">
                            <span>{{ setting('hero_cta_secondary', 'Plan Your Journey') }}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
                        </a>
                        <x-whatsapp-button
                            :message="wa()->general()"
                            label="Book on WhatsApp"
                            class="btn btn-wa btn-lg"
                        />
                    </div>
                </div>

                {{-- Slide Indicator & Editorial Stamp --}}
                <div class="lg:col-span-4 hidden lg:flex flex-col items-end justify-end text-right" data-reveal data-delay="0.3">
                    <div class="glass-dark rounded-3xl p-5 max-w-xs">
                        <div class="text-[10px] uppercase tracking-[0.28em] text-gold-300 font-bold">DMC · Destination Management Company</div>
                        <p class="font-display italic text-lg text-white mt-1">"Crafting seamless journeys across six continents from Lagos to the world."</p>
                        @if($slides->count() > 1)
                            <div class="mt-4 flex items-center justify-end gap-2">
                                @foreach($slides as $idx => $slide)
                                    <button
                                        type="button"
                                        @click="go({{ $idx }})"
                                        aria-label="Show hero slide {{ $idx + 1 }}"
                                        class="h-1.5 rounded-full transition-all duration-500 cursor-pointer"
                                        :class="index === {{ $idx }} ? 'w-8 bg-gold-300' : 'w-2 bg-white/35 hover:bg-white/60'"
                                    ></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Futuristic Concierge Search Console --}}
            <div
                class="mt-12 lg:mt-14"
                data-reveal
                data-delay="0.35"
                x-data="{
                    where: '',
                    guests: 2,
                    inc() { this.guests = Math.min(20, this.guests + 1); },
                    dec() { this.guests = Math.max(1, this.guests - 1); },
                    pick(city) {
                        this.where = city;
                        this.$refs.whereInput?.focus();
                    }
                }"
            >
                <div class="relative rounded-[2.1rem] p-[1px] bg-gradient-to-r from-gold-400/50 via-white/15 to-gold-400/50 shadow-[0_32px_100px_-24px_rgba(0,0,0,0.92),0_0_55px_-20px_rgba(212,165,50,0.32)]">
                    <form
                        action="{{ route('tours.index') }}"
                        method="GET"
                        class="relative overflow-hidden rounded-[calc(2.1rem-1px)] bg-[#0b0a08]/90 backdrop-blur-2xl text-white p-3.5 sm:p-5"
                    >
                        {{-- Subtle Ambient Gold Beam --}}
                        <div aria-hidden="true" class="pointer-events-none absolute -top-24 left-1/4 w-96 h-40 rounded-full bg-gold-400/12 blur-3xl"></div>
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-gold-300/70 to-transparent"></div>

                        {{-- Top Micro-Bar + Quick Destination Chips --}}
                        <div class="relative flex flex-wrap items-center justify-between gap-2.5 px-1.5 pb-3.5 mb-3.5 border-b border-white/[0.08]">
                            <div class="inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.26em] text-gold-300">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gold-300 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-gold-400"></span>
                                </span>
                                <span>Concierge Journey Finder</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="hidden sm:inline text-[10px] uppercase tracking-[0.18em] text-white/40 mr-1">Popular:</span>
                                @foreach(['Maldives', 'Dubai', 'Paris', 'Thailand'] as $quickDest)
                                    <button
                                        type="button"
                                        @click="pick('{{ $quickDest }}')"
                                        class="px-2.5 py-1 rounded-full text-[11px] font-semibold border transition-all duration-200 cursor-pointer"
                                        :class="where === '{{ $quickDest }}'
                                            ? 'bg-gold-400 text-navy-950 border-gold-300 shadow-[0_0_16px_rgba(212,165,50,0.45)]'
                                            : 'bg-white/[0.04] text-gold-100/80 border-white/10 hover:border-gold-400/45 hover:text-gold-300 hover:bg-gold-400/10'"
                                    >
                                        {{ $quickDest }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Input Capsules Grid --}}
                        <div class="relative grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-stretch">
                            {{-- Destination --}}
                            <div class="lg:col-span-4 group flex items-center gap-3.5 px-4 py-3 rounded-2xl bg-white/[0.035] hover:bg-white/[0.06] focus-within:bg-gold-400/[0.08] border border-white/[0.08] focus-within:border-gold-400/55 focus-within:shadow-[0_0_0_3px_rgba(212,165,50,0.12)] transition-all duration-300">
                                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-400/20 to-gold-600/10 border border-gold-400/25 text-gold-300 grid place-items-center shrink-0 group-focus-within:bg-gold-400 group-focus-within:text-navy-950 transition-colors duration-300">
                                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <label for="hero-where" class="block text-[10px] font-bold uppercase tracking-[0.2em] text-gold-300/85 mb-0.5">Where would you like to go?</label>
                                    <input
                                        id="hero-where"
                                        x-ref="whereInput"
                                        x-model="where"
                                        type="text"
                                        name="where"
                                        list="hero-destinations-list"
                                        placeholder="Maldives, Dubai, Paris, Thailand..."
                                        class="w-full bg-transparent text-sm font-semibold text-white placeholder:text-white/35 focus:outline-none truncate"
                                    >
                                    <datalist id="hero-destinations-list">
                                        @foreach($destinations as $d)
                                            <option value="{{ $d->name }}">{{ $d->country }}</option>
                                        @endforeach
                                    </datalist>
                                </div>
                            </div>

                            {{-- Travel Category --}}
                            <div class="lg:col-span-3 group relative flex items-center gap-3.5 px-4 py-3 rounded-2xl bg-white/[0.035] hover:bg-white/[0.06] focus-within:bg-gold-400/[0.08] border border-white/[0.08] focus-within:border-gold-400/55 focus-within:shadow-[0_0_0_3px_rgba(212,165,50,0.12)] transition-all duration-300">
                                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-400/20 to-gold-600/10 border border-gold-400/25 text-gold-300 grid place-items-center shrink-0 group-focus-within:bg-gold-400 group-focus-within:text-navy-950 transition-colors duration-300">
                                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                                </span>
                                <div class="min-w-0 flex-1 pr-5">
                                    <label for="hero-category" class="block text-[10px] font-bold uppercase tracking-[0.2em] text-gold-300/85 mb-0.5">Travel Category</label>
                                    <select id="hero-category" name="category" class="w-full appearance-none bg-transparent text-sm font-semibold text-white focus:outline-none cursor-pointer truncate">
                                        <option value="" class="bg-navy-950 text-white">All Travel Styles</option>
                                        @foreach($allCategories as $cat)
                                            <option value="{{ $cat->slug }}" class="bg-navy-950 text-white">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <i data-lucide="chevron-down" class="pointer-events-none w-4 h-4 text-gold-300/70 absolute right-3.5 top-1/2 -translate-y-1/2"></i>
                            </div>

                            {{-- Preferred Date --}}
                            <div class="lg:col-span-2 group flex items-center gap-3 px-4 py-3 rounded-2xl bg-white/[0.035] hover:bg-white/[0.06] focus-within:bg-gold-400/[0.08] border border-white/[0.08] focus-within:border-gold-400/55 focus-within:shadow-[0_0_0_3px_rgba(212,165,50,0.12)] transition-all duration-300">
                                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-gold-400/20 to-gold-600/10 border border-gold-400/25 text-gold-300 grid place-items-center shrink-0 group-focus-within:bg-gold-400 group-focus-within:text-navy-950 transition-colors duration-300">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <label for="hero-date" class="block text-[10px] font-bold uppercase tracking-[0.18em] text-gold-300/85 mb-0.5">Preferred Date</label>
                                    <input
                                        id="hero-date"
                                        type="date"
                                        name="date"
                                        class="hero-date-dark w-full bg-transparent text-xs sm:text-sm font-semibold text-white/90 focus:outline-none cursor-pointer"
                                    >
                                </div>
                            </div>

                            {{-- Guests Stepper --}}
                            <div class="lg:col-span-1 flex flex-col justify-center px-3 py-2.5 rounded-2xl bg-white/[0.035] hover:bg-white/[0.06] border border-white/[0.08] focus-within:border-gold-400/55 transition-all duration-300">
                                <label for="hero-travellers" class="block text-[10px] font-bold uppercase tracking-[0.18em] text-gold-300/85 text-center mb-1">Guests</label>
                                <input id="hero-travellers" type="hidden" name="travellers" :value="guests">
                                <div class="flex items-center justify-between gap-1">
                                    <button
                                        type="button"
                                        @click="dec()"
                                        aria-label="Decrease guests"
                                        class="w-6 h-6 rounded-full bg-white/[0.07] hover:bg-gold-400 hover:text-navy-950 text-gold-200 grid place-items-center text-sm font-bold leading-none transition cursor-pointer"
                                    >&minus;</button>
                                    <span class="text-sm font-bold text-white tabular-nums min-w-[1.25rem] text-center" x-text="guests">2</span>
                                    <button
                                        type="button"
                                        @click="inc()"
                                        aria-label="Increase guests"
                                        class="w-6 h-6 rounded-full bg-white/[0.07] hover:bg-gold-400 hover:text-navy-950 text-gold-200 grid place-items-center text-sm font-bold leading-none transition cursor-pointer"
                                    >+</button>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <div class="sm:col-span-2 lg:col-span-2 flex">
                                <button
                                    type="submit"
                                    class="hero-search-cta w-full min-h-[3.5rem] px-5 py-3.5 rounded-2xl inline-flex items-center justify-center gap-2 font-bold text-sm tracking-wide text-navy-950 bg-gradient-to-r from-gold-500 via-gold-300 to-gold-500 shadow-[0_14px_34px_-12px_rgba(212,165,50,0.75)] hover:shadow-[0_18px_42px_-10px_rgba(212,165,50,0.95)] hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.99] transition-all duration-300 cursor-pointer"
                                >
                                    <i data-lucide="search" class="w-4 h-4 shrink-0"></i>
                                    <span class="whitespace-nowrap">Search Journeys</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Marquee Brand Strip --}}
    <div class="bg-navy-950 border-y border-white/10 py-4 overflow-hidden select-none">
        <div class="marquee flex items-center gap-10 text-xs uppercase tracking-[0.28em] text-gold-200/80 font-bold">
            @for($i = 0; $i < 2; $i++)
                <span class="inline-flex items-center gap-3"><i data-lucide="sparkles" class="w-3.5 h-3.5 text-sunset-400"></i> Luxury Holiday Packages</span>
                <span class="inline-flex items-center gap-3"><i data-lucide="stamp" class="w-3.5 h-3.5 text-turquoise-400"></i> Global Visa Assistance</span>
                <span class="inline-flex items-center gap-3"><i data-lucide="crown" class="w-3.5 h-3.5 text-gold-300"></i> UAE &amp; Gulf Visa Desk</span>
                <span class="inline-flex items-center gap-3"><i data-lucide="heart-pulse" class="w-3.5 h-3.5 text-turquoise-400"></i> Borderless Priority Care</span>
                <span class="inline-flex items-center gap-3"><i data-lucide="car" class="w-3.5 h-3.5 text-sunset-400"></i> Chauffeur Transfers</span>
                <span class="inline-flex items-center gap-3"><i data-lucide="plane-takeoff" class="w-3.5 h-3.5 text-gold-300"></i> Tailored Flight Quotations</span>
                <span class="inline-flex items-center gap-3"><i data-lucide="ship" class="w-3.5 h-3.5 text-turquoise-400"></i> Ocean Cruise &amp; Land Voyages</span>
            @endfor
        </div>
    </div>

    {{-- =====================================================================
         2. FEATURED EXPERIENCES — "Find Your Kind of Extraordinary."
    ====================================================================== --}}
    @if((string) setting('show_experiences', '1') === '1' && $experiences->isNotEmpty())
        <section class="section-y bg-gradient-to-b from-white via-navy-50/40 to-white">
            <div class="container-x">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12 lg:mb-16">
                    <x-section-heading
                        eyebrow="Signature Travel Styles"
                        title="Find Your Kind of <em>Extraordinary.</em>"
                        subtitle="From intimate island honeymoons and executive MICE summits to accredited international medical care, every itinerary is choreographed around you."
                    />
                    <a href="{{ route('tours.index') }}" class="btn btn-outline self-start lg:self-auto" data-reveal>
                        <span>Browse All Packages</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6" data-stagger>
                    @foreach($experiences as $idx => $exp)
                        @php $isWideMob = in_array($idx, [0, 5]); @endphp
                        <a
                            href="{{ $exp->slug === 'medical-tourism' ? route('medical.index') : route('experiences.show', $exp) }}"
                            data-reveal
                            class="group relative overflow-hidden rounded-2xl sm:rounded-[1.9rem] bg-navy-950 flex flex-col justify-end p-4 sm:p-7 shadow-xl {{ $isWideMob ? 'col-span-2 aspect-[16/9] sm:col-span-1 sm:aspect-[4/5]' : 'aspect-[3/4] sm:aspect-[4/5]' }} {{ in_array($idx, [1, 3, 5, 7]) ? 'lg:mt-6 lg:-mb-6' : '' }}"
                        >
                            <x-media
                                :path="$exp->image"
                                :alt="$exp->name"
                                sizes="(min-width: 1024px) 25vw, 50vw"
                                class="absolute inset-0 w-full h-full object-cover zoom-img"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-950/40 to-transparent group-hover:via-navy-950/55 transition-colors duration-500"></div>

                            <div class="relative z-10">
                                <span class="w-8 h-8 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl bg-white/15 backdrop-blur-md border border-white/20 text-gold-300 grid place-items-center mb-2.5 sm:mb-4 group-hover:bg-sunset-500 group-hover:text-white group-hover:border-sunset-400 transition-colors duration-300">
                                    <i data-lucide="{{ $exp->icon ?: 'compass' }}" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                                </span>
                                <h3 class="font-display text-base sm:text-2xl text-white leading-tight">{{ $exp->name }}</h3>
                                @if($exp->short_description)
                                    <p class="hidden sm:block mt-2 text-xs sm:text-sm text-navy-100/85 leading-relaxed line-clamp-2">
                                        {{ $exp->short_description }}
                                    </p>
                                @endif
                                <span class="mt-2 sm:mt-4 inline-flex items-center gap-1.5 sm:gap-2 text-[10px] sm:text-xs font-bold uppercase tracking-[0.18em] sm:tracking-[0.2em] text-turquoise-300 group-hover:text-gold-300 transition">
                                    <span>Explore</span>
                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         3. FEATURED TOUR PACKAGES — "Your Next Adventure Starts Here."
    ====================================================================== --}}
    @if((string) setting('show_tours', '1') === '1' && $featuredTours->isNotEmpty())
        <section x-data="tourFilter" class="section-y bg-navy-50/60 dots-dark">
            <div class="container-x">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-10">
                    <x-section-heading
                        eyebrow="Handpicked Departures"
                        title="Your Next Adventure <em>Starts Here.</em>"
                        subtitle="Filter our most sought-after international holiday packages by destination, travel style or budget — and reserve directly with our concierge."
                    />

                    {{-- Instant Filter Controls --}}
                    <div class="flex flex-wrap items-center gap-2.5 bg-white p-2.5 rounded-3xl shadow-sm border border-navy-100" data-reveal>
                        <select x-model="destination" @change="apply()" aria-label="Filter by destination" class="px-4 py-2.5 rounded-2xl bg-navy-50/70 text-xs font-bold text-navy-800 focus:outline-none cursor-pointer">
                            <option value="">All Destinations</option>
                            @foreach($featuredTours->pluck('destination')->filter()->unique('id') as $dest)
                                <option value="{{ $dest->slug }}">{{ $dest->name }}</option>
                            @endforeach
                        </select>

                        <select x-model="category" @change="apply()" aria-label="Filter by category" class="px-4 py-2.5 rounded-2xl bg-navy-50/70 text-xs font-bold text-navy-800 focus:outline-none cursor-pointer">
                            <option value="">All Categories</option>
                            @foreach($featuredTours->pluck('category')->filter()->unique('id') as $cat)
                                <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>

                        <select x-model="price" @change="apply()" aria-label="Filter by price" class="px-4 py-2.5 rounded-2xl bg-navy-50/70 text-xs font-bold text-navy-800 focus:outline-none cursor-pointer">
                            <option value="">Any Budget</option>
                            <option value="0-2000">Under $2,000</option>
                            <option value="2000-4000">$2,000 – $4,000</option>
                            <option value="4000-999999">$4,000+</option>
                        </select>

                        <button
                            type="button"
                            x-show="destination || category || price"
                            x-cloak
                            @click="reset()"
                            class="px-3.5 py-2.5 rounded-2xl bg-sunset-50 text-sunset-600 text-xs font-bold hover:bg-sunset-100 cursor-pointer transition"
                        >
                            Reset
                        </button>
                    </div>
                </div>

                {{-- Carousel Toolbar --}}
                <div class="flex items-center justify-between gap-4 mb-5">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold text-navy-500">
                        <span class="w-2 h-2 rounded-full bg-sunset-500"></span>
                        <span>Showing <strong class="text-navy-900" x-text="visible"></strong> curated <span x-text="visible === 1 ? 'package' : 'packages'"></span></span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="scrollTrack(-1)"
                            :disabled="!canPrev"
                            aria-label="Previous tour packages"
                            class="w-11 h-11 rounded-full bg-white border border-navy-200 text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 disabled:opacity-35 disabled:pointer-events-none grid place-items-center shadow-sm transition cursor-pointer"
                        >
                            <i data-lucide="chevron-left" class="w-5 h-5"></i>
                        </button>
                        <button
                            type="button"
                            @click="scrollTrack(1)"
                            :disabled="!canNext"
                            aria-label="Next tour packages"
                            class="w-11 h-11 rounded-full bg-navy-900 border border-navy-900 text-gold-300 hover:bg-sunset-500 hover:text-white hover:border-sunset-500 disabled:opacity-35 disabled:pointer-events-none grid place-items-center shadow-md transition cursor-pointer"
                        >
                            <i data-lucide="chevron-right" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                {{-- Modern Snap Carousel Track --}}
                <div class="relative">
                    <div
                        x-ref="track"
                        @scroll.passive="updateNav()"
                        class="flex overflow-x-auto snap-x snap-mandatory gap-4 sm:gap-6 lg:gap-7 pb-6 -mx-5 px-5 sm:mx-0 sm:px-0 no-scrollbar scroll-smooth"
                    >
                        @foreach($featuredTours as $tour)
                            <x-tour-card :tour="$tour" :mobile-carousel="true" />
                        @endforeach
                    </div>
                </div>

                {{-- Interactive Dot Progress --}}
                <div x-show="dotCount > 1" x-cloak class="mt-2 flex items-center justify-center gap-2">
                    <template x-for="i in dotCount" :key="i">
                        <button
                            type="button"
                            @click="scrollToDot(i - 1)"
                            :aria-label="'Slide ' + i"
                            class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                            :class="activeDot === (i - 1) ? 'w-8 bg-sunset-500' : 'w-2 bg-navy-200 hover:bg-navy-400'"
                        ></button>
                    </template>
                </div>

                <div x-show="visible === 0" x-cloak class="text-center py-14 rounded-3xl bg-white border border-navy-100 mt-6">
                    <p class="font-display text-2xl text-navy-900">No featured tours match that exact filter combination.</p>
                    <p class="text-sm text-navy-600 mt-1">Reset the filter or explore our complete global tour catalogue.</p>
                    <button type="button" @click="reset()" class="btn btn-royal btn-sm mt-5">Show All Featured Tours</button>
                </div>

                <div class="mt-12 text-center" data-reveal>
                    <a href="{{ route('tours.index') }}" class="btn btn-royal btn-lg">
                        <span>Explore All Tour Packages</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         4. EXPLORE THE WORLD — 8 Geographical Regions Mosaic
    ====================================================================== --}}
    @if((string) setting('show_regions', '1') === '1' && $regions->isNotEmpty())
        <section class="section-y bg-navy-950 text-white relative overflow-hidden">
            <div class="pointer-events-none absolute top-0 left-1/3 w-[38rem] h-[38rem] rounded-full bg-royal-700/15 blur-3xl"></div>
            <div class="container-x relative">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14">
                    <x-section-heading
                        eyebrow="Explore the World"
                        title="Eight Horizons. <em>Infinite Voyages.</em>"
                        subtitle="Step into iconic capitals, untamed wildlife reserves, alpine peaks and secret archipelagos across every continent."
                        :light="true"
                    />
                    <a href="{{ route('destinations.index') }}" class="btn btn-ghost self-start lg:self-auto" data-reveal>
                        <span>All Destinations</span>
                        <i data-lucide="globe" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-6 lg:grid-cols-12 gap-3 md:gap-5 auto-rows-[10.5rem] md:auto-rows-[19rem]" data-stagger>
                    @foreach($regions as $i => $region)
                        @php
                            $span = match ($i) {
                                0 => 'col-span-2 md:col-span-6 lg:col-span-6 lg:row-span-2 !h-auto',
                                1 => 'col-span-1 md:col-span-3 lg:col-span-6',
                                2, 3 => 'col-span-1 md:col-span-3 lg:col-span-3',
                                4 => 'col-span-1 md:col-span-6 lg:col-span-5',
                                5 => 'col-span-1 md:col-span-3 lg:col-span-4',
                                6 => 'col-span-1 md:col-span-3 lg:col-span-3',
                                default => 'col-span-2 md:col-span-6 lg:col-span-12',
                            };
                        @endphp
                        <a
                            href="{{ route('regions.show', $region) }}"
                            data-reveal
                            class="group relative overflow-hidden rounded-2xl md:rounded-[1.9rem] border border-white/10 block bg-navy-900 {{ $span }}"
                        >
                            <x-media
                                :path="$region->image"
                                :alt="$region->name"
                                sizes="(min-width: 1024px) 50vw, 50vw"
                                class="w-full h-full object-cover zoom-img"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/95 via-navy-950/30 to-transparent"></div>
                            <div class="absolute top-3 left-3 md:top-5 md:left-5">
                                <span class="chip bg-navy-950/70 backdrop-blur-md text-gold-200 border border-white/15 !text-[10px] md:!text-[.72rem] !px-2.5 md:!px-3">
                                    {{ $region->destinations_count ?? 0 }} {{ \Illuminate\Support\Str::plural('Destination', $region->destinations_count ?? 0) }}
                                </span>
                            </div>
                            <div class="absolute inset-x-3.5 bottom-3.5 md:inset-x-6 md:bottom-6 flex items-end justify-between gap-2 md:gap-4">
                                <div>
                                    <h3 class="font-display {{ $i === 0 ? 'text-2xl sm:text-4xl lg:text-5xl' : 'text-lg md:text-2xl lg:text-3xl' }} text-white leading-tight">
                                        {{ $region->name }}
                                    </h3>
                                    @if($region->tagline)
                                        <p class="hidden md:block text-xs sm:text-sm text-navy-100/85 mt-1.5 max-w-md line-clamp-2">{{ $region->tagline }}</p>
                                    @endif
                                </div>
                                <span class="w-8 h-8 md:w-11 md:h-11 rounded-full bg-white/15 group-hover:bg-sunset-500 text-white grid place-items-center shrink-0 border border-white/20 transition-all duration-300">
                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 md:w-4 md:h-4"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         5. WHY CHOOSE US — 5 Core Assurances
    ====================================================================== --}}
    @if((string) setting('show_why_us', '1') === '1')
        <section class="section-y bg-white">
            <div class="container-x">
                <x-section-heading
                    eyebrow="The Borderless Standard"
                    title="Why Discerning Travellers <em>Choose Us.</em>"
                    subtitle="Registered Destination Management excellence backed by meticulous planning, transparent value and human travel specialists reachable whenever you need us."
                    align="center"
                />

                @php
                    $pillars = [
                        ['icon' => 'badge-dollar-sign', 'tone' => 'bg-sunset-50 text-sunset-600', 'title' => 'Best Price Guarantee', 'desc' => 'Your one-stop shop for affordable travel solutions and services.'],
                        ['icon' => 'zap', 'tone' => 'bg-royal-50 text-royal-600', 'title' => 'Easy and Quick Booking', 'desc' => 'Simple and convenient booking enquiries with swift concierge turnaround.'],
                        ['icon' => 'compass', 'tone' => 'bg-turquoise-50 text-turquoise-700', 'title' => 'Best Tour Selection', 'desc' => 'Discover breathtaking destinations and carefully selected travel experiences.'],
                        ['icon' => 'credit-card', 'tone' => 'bg-gold-50 text-gold-600', 'title' => 'Multiple Payment Options', 'desc' => 'Flexible payment arrangements, subject to available company payment methods.'],
                        ['icon' => 'headset', 'tone' => 'bg-navy-50 text-navy-800', 'title' => 'Expert Travel Assistance', 'desc' => 'Professional guidance throughout the travel planning process.'],
                    ];
                @endphp

                {{-- Mobile: Editorial Specification Table --}}
                <div class="mt-9 sm:hidden rounded-3xl bg-white border border-navy-100 shadow-sm overflow-hidden" data-reveal>
                    <div class="px-5 py-3 bg-navy-950 text-gold-300 text-[10px] font-bold uppercase tracking-[0.24em] flex items-center justify-between">
                        <span>Our Service Guarantees</span>
                        <span>5 Pillars</span>
                    </div>
                    <div class="divide-y divide-navy-100">
                        @foreach($pillars as $p)
                            <div class="p-4 flex items-start gap-3.5">
                                <span class="w-10 h-10 rounded-xl {{ $p['tone'] }} grid place-items-center shrink-0 mt-0.5">
                                    <i data-lucide="{{ $p['icon'] }}" class="w-5 h-5"></i>
                                </span>
                                <div class="min-w-0">
                                    <h3 class="font-display text-base text-navy-900 leading-snug">{{ $p['title'] }}</h3>
                                    <p class="text-xs text-navy-600 mt-0.5 leading-relaxed">{{ $p['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Desktop: 5-Column Cards (untouched) --}}
                <div class="hidden sm:grid mt-14 sm:grid-cols-2 lg:grid-cols-5 gap-6" data-stagger>
                    @foreach($pillars as $p)
                        <div data-reveal class="rounded-[1.75rem] p-7 bg-white border border-navy-100 shadow-[0_16px_44px_-24px_rgba(6,13,32,0.2)] hover:-translate-y-1.5 hover:border-royal-200 transition-all duration-400">
                            <span class="w-13 h-13 rounded-2xl {{ $p['tone'] }} grid place-items-center mb-5">
                                <i data-lucide="{{ $p['icon'] }}" class="w-6 h-6"></i>
                            </span>
                            <h3 class="font-display text-xl text-navy-900 leading-snug">{{ $p['title'] }}</h3>
                            <p class="mt-2.5 text-sm text-navy-600 leading-relaxed">{{ $p['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         6. PRIVATE TOURING — "See More of the World. Without the Rest of the World."
    ====================================================================== --}}
    @if((string) setting('show_private', '1') === '1')
        @php
            $privateImg = $featuredTours->first()?->featured_image ?? $destinations->first()?->image;
            $privateImg2 = $destinations->skip(2)->first()?->image ?? $privateImg;
        @endphp
        <section class="section-y bg-navy-50/70 overflow-hidden">
            <div class="container-x">
                <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                    <div class="lg:col-span-6 relative">
                        <div class="relative rounded-[2.2rem] overflow-hidden aspect-[4/5] shadow-2xl bg-navy-900" data-parallax="8">
                            <x-media :path="$privateImg" alt="Private touring experience" sizes="(min-width: 1024px) 48vw, 100vw" class="w-full h-[116%] object-cover" />
                        </div>
                        <div class="hidden sm:block absolute -bottom-8 -right-6 w-56 rounded-3xl overflow-hidden border-4 border-white shadow-2xl aspect-[4/3] bg-navy-900 float-slow">
                            <x-media :path="$privateImg2" alt="Bespoke travel companions" sizes="240px" class="w-full h-full object-cover" />
                        </div>
                        <div class="absolute top-6 left-6 glass-dark text-white rounded-2xl px-4 py-3 text-xs font-semibold">
                            <span class="text-gold-300 font-bold block uppercase tracking-wider text-[10px]">Your Pace · Your Circle</span>
                            100% Private Vehicles &amp; Dedicated Guides
                        </div>
                    </div>

                    <div class="lg:col-span-6">
                        <x-section-heading
                            eyebrow="Private Touring"
                            title="See More of the World. <em>Without the Rest of the World.</em>"
                            subtitle="Trade rigid coach schedules and crowded sightseeing queues for journeys built exclusively around your family, close friends and personal travel companions."
                        />

                        <div class="mt-8 space-y-4" data-stagger>
                            @foreach([
                                ['icon' => 'users-round', 'title' => 'Travel Only With Your Chosen Circle', 'text' => 'Celebrate milestones, family reunions or executive retreats in complete privacy and comfort.'],
                                ['icon' => 'clock', 'title' => 'Unhurried Mornings & Flexible Pacing', 'text' => 'Linger longer at a Tuscan vineyard or add a spontaneous sunset dhow cruise — your itinerary adapts to you.'],
                                ['icon' => 'car', 'title' => 'Chauffeur-Driven Vehicles & Local Specialists', 'text' => 'Door-to-door private transfers, vetted regional guides and curated boutique stays.'],
                            ] as $b)
                                <div data-reveal class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-navy-100/80 shadow-sm">
                                    <span class="w-10 h-10 rounded-xl bg-royal-50 text-royal-600 grid place-items-center shrink-0 mt-0.5">
                                        <i data-lucide="{{ $b['icon'] }}" class="w-5 h-5"></i>
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-navy-900 text-sm sm:text-base">{{ $b['title'] }}</h4>
                                        <p class="text-xs sm:text-sm text-navy-600 mt-0.5 leading-relaxed">{{ $b['text'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-9 flex flex-wrap items-center gap-3.5" data-reveal>
                            <x-whatsapp-button
                                :message="'Hello Borderless Priority Tours, I would like to design a private tour for my family/group. Please assist me.'"
                                label="Design a Private Tour"
                                class="btn btn-primary"
                            />
                            <a href="{{ route('transfers.index') }}" class="btn btn-outline">
                                <span>View Chauffeur Fleet</span>
                                <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         7. CRUISE AND TOUR — Ocean & Land Combined Voyages
    ====================================================================== --}}
    @if((string) setting('show_cruise', '1') === '1')
        @php
            $cruiseImg = $destinations->firstWhere('slug', 'santorini-greek-islands')?->image
                ?? $destinations->skip(1)->first()?->image
                ?? $firstHeroImg;
        @endphp
        <section class="section-y bg-white">
            <div class="container-x">
                <div class="relative overflow-hidden rounded-[2.4rem] bg-gradient-to-br from-navy-950 via-royal-900 to-turquoise-900 text-white grid lg:grid-cols-12 shadow-2xl">
                    <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 flex flex-col justify-center">
                        <div class="eyebrow eyebrow-turq mb-4" data-reveal>Cruise &amp; Land Voyages</div>
                        <h2 class="display display-light text-3xl sm:text-5xl text-white leading-[1.04]" data-split>
                            Unpack Once. Wake Up to a <em>New Horizon Every Morning.</em>
                        </h2>
                        <p class="mt-5 text-navy-100/90 text-base sm:text-lg leading-relaxed max-w-xl" data-reveal>
                            Pair ocean and river cruising with curated pre- and post-sailing hotel stays, private shore excursions, flight coordination and multi-country visa support — from the Mediterranean and Arabian Gulf to Norwegian fjords.
                        </p>

                        <div class="mt-7 grid sm:grid-cols-3 gap-4 text-xs" data-stagger>
                            <div data-reveal class="rounded-2xl bg-white/8 border border-white/12 p-4">
                                <i data-lucide="ship" class="w-5 h-5 text-turquoise-300 mb-2"></i>
                                <div class="font-bold text-white text-sm">Ocean &amp; River Lines</div>
                                <div class="text-navy-200 mt-0.5">Balcony suites &amp; family cabins</div>
                            </div>
                            <div data-reveal class="rounded-2xl bg-white/8 border border-white/12 p-4">
                                <i data-lucide="hotel" class="w-5 h-5 text-gold-300 mb-2"></i>
                                <div class="font-bold text-white text-sm">Land Extensions</div>
                                <div class="text-navy-200 mt-0.5">5-star city &amp; resort stays</div>
                            </div>
                            <div data-reveal class="rounded-2xl bg-white/8 border border-white/12 p-4">
                                <i data-lucide="stamp" class="w-5 h-5 text-sunset-400 mb-2"></i>
                                <div class="font-bold text-white text-sm">Multi-Port Visas</div>
                                <div class="text-navy-200 mt-0.5">End-to-end documentation</div>
                            </div>
                        </div>

                        <div class="mt-9 flex flex-wrap gap-3.5" data-reveal>
                            <x-whatsapp-button
                                :message="'Hello Borderless Priority Tours, I am interested in a combined Cruise and Land Tour package. Please share upcoming sailings.'"
                                label="Enquire About Cruise & Tour"
                                class="btn btn-wa"
                            />
                            <a href="{{ route('tours.index') }}" class="btn btn-ghost">
                                <span>Explore Land &amp; Sea Packages</span>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 relative min-h-[20rem] lg:min-h-full overflow-hidden">
                        <x-media :path="$cruiseImg" alt="Cruise and land travel experience" sizes="(min-width: 1024px) 42vw, 100vw" class="absolute inset-0 w-full h-full object-cover" />
                        <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-royal-900/70 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         8. VISA SERVICES PROMOTION — "Your Next Destination Is Closer Than You Think."
    ====================================================================== --}}
    @if((string) setting('show_visa', '1') === '1')
        <section class="section-y bg-gradient-to-b from-navy-50/70 to-white">
            <div class="container-x">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                    <x-section-heading
                        eyebrow="Global Visa Advisory"
                        title="Your Next Destination Is <em>Closer Than You Think.</em>"
                        subtitle="Structured documentation review, application preparation and appointment guidance across the world's major embassies and consulates."
                    />
                    <a href="{{ route('visa.index') }}" class="btn btn-royal self-start lg:self-auto" data-reveal>
                        <span>Apply for Visa Assistance</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
                    </a>
                </div>

                @if($globalVisas->isNotEmpty())
                    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3 sm:gap-5" data-stagger>
                        @foreach($globalVisas->take(10) as $visa)
                            <a
                                href="{{ route('visa.show', $visa) }}"
                                data-reveal
                                class="group rounded-2xl sm:rounded-3xl bg-white border border-navy-100 p-3 sm:p-5 shadow-sm hover:shadow-xl hover:border-royal-300 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between"
                            >
                                <div>
                                    <div class="aspect-[16/10] rounded-xl sm:rounded-2xl overflow-hidden mb-2.5 sm:mb-4 bg-navy-900 relative">
                                        <x-media :path="$visa->image" :alt="$visa->title" sizes="260px" class="w-full h-full object-cover zoom-img" />
                                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/75 to-transparent"></div>
                                        <span class="absolute bottom-2 left-2.5 sm:bottom-2.5 sm:left-3 text-[9px] sm:text-[10px] font-bold uppercase tracking-widest text-gold-200">{{ $visa->country }}</span>
                                    </div>
                                    <h3 class="font-display text-sm sm:text-lg text-navy-900 group-hover:text-royal-600 transition-colors leading-snug">{{ $visa->title }}</h3>
                                    @if($visa->short_description)
                                        <p class="hidden sm:block mt-1.5 text-xs text-navy-600 line-clamp-2">{{ $visa->short_description }}</p>
                                    @endif
                                </div>
                                <span class="mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-navy-100 inline-flex items-center justify-between text-[11px] sm:text-xs font-bold text-royal-600">
                                    <span>Checklist &amp; Apply</span>
                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif

                <p class="mt-6 text-xs text-navy-500 flex items-center gap-2" data-reveal>
                    <i data-lucide="shield-check" class="w-4 h-4 text-royal-600 shrink-0"></i>
                    <span>Visa issuance and timelines are determined solely by the relevant embassy or immigration authority. Borderless Priority Tours provides professional advisory and documentation support.</span>
                </p>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         9. UAE & GULF VISA DEALS
    ====================================================================== --}}
    @if((string) setting('show_uae', '1') === '1' && $uaeDeals->isNotEmpty())
        <section class="section-y bg-navy-950 text-white relative overflow-hidden">
            <div class="pointer-events-none absolute -right-24 top-12 w-[30rem] h-[30rem] rounded-full bg-sunset-500/15 blur-3xl"></div>
            <div class="container-x relative">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                    <x-section-heading
                        eyebrow="Middle East & Caucasus Desk"
                        title="Dedicated UAE &amp; Regional <em>Visa Solutions.</em>"
                        subtitle="Specialist support for UAE visit visas, in-country extensions, airport-to-airport status changes and neighbouring Oman, Qatar, Saudi Arabia and Armenia travel."
                        :light="true"
                    />
                    <a href="{{ route('uae-visa.index') }}" class="btn btn-primary self-start lg:self-auto" data-reveal>
                        <span>View All UAE &amp; Gulf Services</span>
                        <i data-lucide="arrow-up-right" class="w-4 h-4 arrow"></i>
                    </a>
                </div>

                {{-- Mobile: Dark Glass Directory Table --}}
                <div class="md:hidden rounded-3xl bg-white/[0.05] border border-white/12 overflow-hidden" data-reveal>
                    <div class="px-4 py-3 bg-white/[0.04] border-b border-white/10 flex items-center justify-between text-[10px] uppercase tracking-[0.22em] text-gold-300 font-bold">
                        <span>Service &amp; Region</span>
                        <span>Quick Action</span>
                    </div>
                    <div class="divide-y divide-white/10">
                        @foreach($uaeDeals as $deal)
                            <div class="p-4 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-turquoise-300">{{ $deal->country ?: 'UAE & Gulf' }}</span>
                                    <h3 class="font-display text-base text-white leading-snug truncate">
                                        <a href="{{ route('visa.show', $deal) }}" class="hover:text-gold-300">{{ $deal->title }}</a>
                                    </h3>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <a href="{{ route('visa.show', $deal) }}" class="px-3 py-1.5 rounded-full border border-white/25 text-[11px] font-bold text-white">View</a>
                                    <x-whatsapp-button :message="wa()->visa($deal)" label="Chat" class="btn btn-wa !px-3 !py-1.5 !text-[11px]" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Desktop: Cards Grid (untouched) --}}
                <div class="hidden md:grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5" data-stagger>
                    @foreach($uaeDeals as $deal)
                        <div data-reveal class="rounded-3xl bg-white/[0.05] hover:bg-white/[0.09] border border-white/12 p-6 flex flex-col justify-between transition-all duration-300">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <span class="chip bg-gold-400/20 text-gold-300 border border-gold-300/25">{{ $deal->country ?: 'UAE & Gulf' }}</span>
                                    <i data-lucide="stamp" class="w-4 h-4 text-turquoise-300"></i>
                                </div>
                                <h3 class="font-display text-xl text-white leading-snug">
                                    <a href="{{ route('visa.show', $deal) }}" class="hover:text-gold-300 transition">{{ $deal->title }}</a>
                                </h3>
                                @if($deal->short_description)
                                    <p class="mt-2.5 text-xs sm:text-sm text-navy-200 leading-relaxed line-clamp-3">{{ $deal->short_description }}</p>
                                @endif
                            </div>

                            <div class="mt-6 pt-4 border-t border-white/10 flex items-center gap-2">
                                <a href="{{ route('visa.show', $deal) }}" class="btn btn-ghost btn-sm flex-1">Details</a>
                                <x-whatsapp-button :message="wa()->visa($deal)" label="WhatsApp" class="btn btn-wa btn-sm flex-1" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         10. MEDICAL TOURISM — Borderless Priority Care
    ====================================================================== --}}
    @if((string) setting('show_medical', '1') === '1')
        @php
            $medCategory = $experiences->firstWhere('slug', 'medical-tourism');
            $medImg = $medCategory?->image ?? $firstHeroImg;
        @endphp
        <section class="section-y bg-gradient-to-br from-turquoise-50/60 via-white to-royal-50/40">
            <div class="container-x">
                <div class="grid lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-6 order-2 lg:order-1">
                        <x-section-heading
                            eyebrow="Borderless Priority Care"
                            eyebrow-tone="turq"
                            title="Compassionate Global <em>Medical Travel</em> Coordination."
                            subtitle="Bridging patients with accredited international hospitals and specialist centres — while our team handles medical travel logistics, accommodation and companion arrangements with discretion."
                        />

                        <div class="mt-8 grid grid-cols-2 gap-2.5 sm:gap-4" data-stagger>
                            @foreach([
                                ['icon' => 'hospital', 'title' => 'International Hospital Partnerships', 'desc' => 'Coordinated referrals to established multi-specialty hospitals abroad.'],
                                ['icon' => 'Calendar-check', 'title' => 'Medical Travel Coordination', 'desc' => 'Appointment scheduling, medical visa support and flight alignment.'],
                                ['icon' => 'hand-heart', 'title' => 'Dedicated Patient Assistance', 'desc' => 'Airport reception, transfers and companion support from departure to return.'],
                                ['icon' => 'hotel', 'title' => 'Recovery Accommodation', 'desc' => 'Comfortable hotels and serviced apartments near partner facilities.'],
                                ['icon' => 'route', 'title' => 'End-to-End Travel Planning', 'desc' => 'Seamless itineraries tailored around clinical schedules.'],
                                ['icon' => 'receipt', 'title' => 'Transparent Pricing', 'desc' => 'Clear hospital estimates and travel coordination quotes upfront.'],
                            ] as $m)
                                <div data-reveal class="p-3.5 sm:p-4 rounded-2xl bg-white border border-turquoise-200/70 shadow-sm flex flex-col sm:flex-row items-start gap-2.5 sm:gap-3.5">
                                    <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-turquoise-500/15 text-turquoise-700 grid place-items-center shrink-0">
                                        <i data-lucide="{{ strtolower($m['icon']) }}" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-xs sm:text-sm text-navy-900 leading-snug">{{ $m['title'] }}</h4>
                                        <p class="text-[11px] sm:text-xs text-navy-600 mt-0.5 leading-relaxed line-clamp-2 sm:line-clamp-none">{{ $m['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5" data-reveal>
                            <a href="{{ route('medical.index') }}" class="btn btn-royal btn-lg">
                                <span>Explore Medical Tourism</span>
                                <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
                            </a>
                            <x-whatsapp-button :message="wa()->medical()" label="Speak With Priority Care" class="btn btn-wa btn-lg" />
                        </div>
                    </div>

                    <div class="lg:col-span-6 order-1 lg:order-2">
                        <div class="relative rounded-[2.25rem] overflow-hidden aspect-[4/4] sm:aspect-[5/4] shadow-2xl border border-turquoise-200/60 bg-navy-900">
                            <x-media :path="$medImg" alt="Borderless Priority Care medical travel coordination" sizes="(min-width: 1024px) 48vw, 100vw" class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/85 via-transparent to-transparent"></div>
                            <div class="absolute bottom-6 left-6 right-6 glass-dark rounded-2xl p-5 text-white">
                                <div class="flex items-center gap-2 text-turquoise-300 text-xs font-bold uppercase tracking-widest">
                                    <i data-lucide="heart-pulse" class="w-4 h-4"></i>
                                    <span>Borderless Priority Care</span>
                                </div>
                                <p class="text-xs sm:text-sm text-navy-100 mt-1.5 leading-relaxed">
                                    Confidential medical travel logistics to India, UAE, Turkey, UK, Germany, Egypt &amp; beyond. Clinical advice and treatment decisions remain solely with licensed healthcare providers.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         11. PROMOTIONAL BANNERS (Admin-Managed)
    ====================================================================== --}}
    @if((string) setting('show_banners', '1') === '1' && $banners->isNotEmpty())
        <section class="py-10 bg-white">
            <div class="container-x grid md:grid-cols-{{ min(2, $banners->count()) }} gap-6">
                @foreach($banners as $banner)
                    <div data-reveal class="relative overflow-hidden rounded-[2rem] bg-navy-950 text-white p-8 sm:p-10 min-h-[16rem] flex flex-col justify-end shadow-xl">
                        @if($banner->image)
                            <x-media :path="$banner->image" :alt="$banner->title" sizes="50vw" class="absolute inset-0 w-full h-full object-cover opacity-45" />
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-r from-navy-950/90 via-navy-950/65 to-transparent"></div>
                        <div class="relative z-10 max-w-lg">
                            <span class="chip bg-sunset-500 text-white mb-3">Seasonal Spotlight</span>
                            <h3 class="font-display text-2xl sm:text-3xl text-white">{{ $banner->title }}</h3>
                            @if($banner->subtitle)
                                <p class="text-sm text-navy-100/90 mt-2">{{ $banner->subtitle }}</p>
                            @endif
                            @if($banner->button_url)
                                <a href="{{ \Illuminate\Support\Str::startsWith($banner->button_url, '/') ? url($banner->button_url) : $banner->button_url }}" class="btn btn-primary btn-sm mt-5">
                                    <span>{{ $banner->button_label ?: 'Discover Offer' }}</span>
                                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- =====================================================================
         12. ANIMATED STATISTICS (Editable & Hideable Marketing Figures)
    ====================================================================== --}}
    @if((string) setting('show_stats', '1') === '1' && $stats->isNotEmpty())
        <section class="py-16 lg:py-24 bg-navy-950 text-white dots relative overflow-hidden">
            <div class="container-x relative">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8" data-stagger>
                    @foreach($stats as $stat)
                        <div data-reveal class="rounded-3xl bg-white/[0.04] border border-white/10 p-6 sm:p-8 text-center">
                            @if($stat->icon)
                                <span class="w-11 h-11 rounded-2xl bg-gold-400/15 text-gold-300 grid place-items-center mx-auto mb-4">
                                    <i data-lucide="{{ $stat->icon }}" class="w-5 h-5"></i>
                                </span>
                            @endif
                            <div class="font-display text-3xl sm:text-4xl lg:text-5xl text-white font-semibold tracking-tight">
                                <span>{{ $stat->prefix }}</span><span data-counter="{{ $stat->value }}">{{ number_format($stat->value) }}</span><span>{{ $stat->suffix }}</span>
                            </div>
                            <div class="mt-2 text-xs sm:text-sm uppercase tracking-[0.2em] text-turquoise-300 font-bold">{{ $stat->label }}</div>
                        </div>
                    @endforeach
                </div>

                @if(filled(setting('stats_note')))
                    <p class="mt-6 text-center text-[11px] text-navy-300 max-w-xl mx-auto">
                        * {{ setting('stats_note') }}
                    </p>
                @endif
            </div>
        </section>
    @endif

    {{-- =====================================================================
         13. TESTIMONIALS & SOCIAL PROOF (Clearly Flagged When Demo Content)
    ====================================================================== --}}
    @if((string) setting('show_testimonials', '1') === '1' && $testimonials->isNotEmpty())
        <section class="section-y bg-navy-50/50">
            <div class="container-x">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <x-section-heading
                        eyebrow="Traveller Reflections"
                        title="Stories From Across <em>Borders.</em>"
                        subtitle="Feedback and journey impressions managed directly by our customer care desk."
                    />
                    @if($testimonials->contains('is_demo', true))
                        <span class="chip bg-amber-100 text-amber-900 border border-amber-300 self-start md:self-auto">
                            <i data-lucide="info" class="w-3.5 h-3.5"></i>
                            Sample Demonstration Content
                        </span>
                    @endif
                </div>

                <div class="flex md:grid overflow-x-auto md:overflow-visible snap-x snap-mandatory md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-7 pb-3 md:pb-0 -mx-5 px-5 md:mx-0 md:px-0 no-scrollbar" data-stagger>
                    @foreach($testimonials->take(3) as $t)
                        <blockquote data-reveal class="w-[84vw] max-w-[21rem] shrink-0 snap-start md:w-auto md:max-w-none rounded-[1.85rem] bg-white border border-navy-100 p-6 sm:p-8 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-5">
                                    <div class="flex items-center gap-1 text-gold-500">
                                        @for($s = 1; $s <= max(1, min(5, (int) $t->rating)); $s++)
                                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                        @endfor
                                    </div>
                                    @if($t->is_demo)
                                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-navy-50 text-navy-500 border border-navy-200">
                                            Demo Placeholder
                                        </span>
                                    @endif
                                </div>
                                <p class="font-display italic text-lg text-navy-900 leading-relaxed">
                                    &ldquo;{{ $t->quote }}&rdquo;
                                </p>
                            </div>

                            <footer class="mt-6 pt-5 border-t border-navy-100 flex items-center gap-3.5">
                                @if($t->photo)
                                    <img src="{{ media_url($t->photo) }}" alt="{{ $t->name }}" class="w-11 h-11 rounded-full object-cover">
                                @else
                                    <span class="w-11 h-11 rounded-full bg-navy-900 text-gold-300 font-display font-semibold grid place-items-center">
                                        {{ mb_substr($t->name, 0, 1) }}
                                    </span>
                                @endif
                                <div>
                                    <div class="font-bold text-sm text-navy-900">{{ $t->name }}</div>
                                    <div class="text-xs text-navy-500">
                                        {{ implode(' · ', array_filter([$t->location, $t->trip])) }}
                                    </div>
                                </div>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         14. TRAVEL GUIDES & EDITORIAL JOURNAL
    ====================================================================== --}}
    @if((string) setting('show_blog', '1') === '1' && $posts->isNotEmpty())
        <section class="section-y bg-white">
            <div class="container-x">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                    <x-section-heading
                        eyebrow="The Borderless Journal"
                        title="Destination Guides &amp; <em>Travel Intelligence.</em>"
                        subtitle="Practical visa checklists, seasonal destination briefings and packing wisdom from our specialists."
                    />
                    <a href="{{ route('blog.index') }}" class="btn btn-outline self-start lg:self-auto" data-reveal>
                        <span>Read All Articles</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 arrow"></i>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-3.5 md:gap-7" data-stagger>
                    @foreach($posts as $post)
                        <article data-reveal class="group flex flex-col rounded-2xl md:rounded-[1.75rem] bg-white border border-navy-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 {{ $loop->first ? 'col-span-2 md:col-span-1' : '' }}">
                            <a href="{{ route('blog.show', $post) }}" class="relative aspect-[16/10] overflow-hidden block bg-navy-900">
                                <x-media :path="$post->featured_image" :alt="$post->title" sizes="(min-width: 768px) 33vw, 50vw" class="w-full h-full object-cover zoom-img" />
                                @if($post->category)
                                    <span class="absolute top-2.5 left-2.5 md:top-4 md:left-4 chip bg-navy-950/80 text-gold-200 backdrop-blur-md border border-white/15 !text-[9px] md:!text-[.72rem] !px-2.5 md:!px-3">
                                        {{ $post->category->name }}
                                    </span>
                                @endif
                            </a>
                            <div class="p-3.5 md:p-6 flex-1 flex flex-col">
                                <div class="text-[10px] md:text-xs text-navy-400 font-semibold mb-1.5 md:mb-2">
                                    {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }} · {{ $post->reading_time }} min read
                                </div>
                                <h3 class="font-display text-sm sm:text-base md:text-xl text-navy-900 group-hover:text-royal-600 transition-colors leading-snug">
                                    <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                                </h3>
                                @if($post->excerpt)
                                    <p class="hidden md:block mt-2.5 text-sm text-navy-600 line-clamp-2">{{ $post->excerpt }}</p>
                                @endif
                                <a href="{{ route('blog.show', $post) }}" class="mt-auto pt-3 md:pt-4 inline-flex items-center gap-1.5 text-[11px] md:text-xs font-bold uppercase tracking-wider text-royal-600">
                                    <span>Read Guide</span>
                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         15. FINAL CTA — "Not Sure Where to Go Next?"
    ====================================================================== --}}
    @if((string) setting('show_final_cta', '1') === '1')
        <x-cta-band
            eyebrow="Personal Travel Designers"
            title="Not Sure Where to <em>Go Next?</em>"
            subtitle="Tell us your travel dreams. Our team will help you find the perfect journey."
            :image="$firstHeroImg"
            :wa-message="wa()->general()"
            primary-label="Chat With Us on WhatsApp"
            secondary-label="Explore Our Tours"
            :secondary-url="route('tours.index')"
        />
    @endif
</x-layouts.app>

