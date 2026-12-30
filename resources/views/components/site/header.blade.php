@props([
    'overHero' => true,
    'wa' => null,
])
@php
    $companyName = setting('company_name', 'Borderless Priority Tours');
    $logo = setting('company_logo');
    $rc = trim(implode(' · ', array_filter([setting('registration_rc'), setting('registration_licence')])));
@endphp
<header
    x-data="siteHeader({{ $overHero ? 'true' : 'false' }})"
    @keydown.escape.window="open = false; menu = null"
    class="fixed top-0 inset-x-0 z-50 transition-all duration-500"
    :class="scrolled || !overHero || open
        ? 'bg-navy-950/95 backdrop-blur-xl shadow-2xl border-b border-white/10'
        : 'bg-gradient-to-b from-navy-950/85 via-navy-950/45 to-transparent'"
>
    {{-- Top concierge ribbon --}}
    <div
        class="hidden lg:block border-b border-white/10 text-[11px] tracking-wide text-navy-100/80 transition-all duration-300"
        :class="scrolled ? 'max-h-0 overflow-hidden opacity-0 border-transparent' : 'max-h-12 opacity-100'"
    >
        <div class="container-x py-2 flex items-center justify-between gap-4">
            <div class="flex items-center gap-5">
                <span class="inline-flex items-center gap-1.5 text-gold-300 font-semibold">
                    <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                    <span>DMC · Destination Management Company</span>
                </span>
                @if(filled(setting('opening_hours')))
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="clock" class="w-3.5 h-3.5 text-turquoise-400"></i>
                        <span>{{ setting('opening_hours') }}</span>
                    </span>
                @endif
            </div>
            <div class="flex items-center gap-5">
                @if(filled(setting('phone_primary')))
                    <a href="{{ company_phone_href(setting('phone_primary')) }}" class="inline-flex items-center gap-1.5 hover:text-white transition">
                        <i data-lucide="phone" class="w-3.5 h-3.5 text-sunset-400"></i>
                        <span>{{ setting('phone_primary') }}</span>
                    </a>
                @endif
                @if(filled(setting('email_enquiry')))
                    <a href="mailto:{{ setting('email_enquiry') }}" class="inline-flex items-center gap-1.5 hover:text-white transition">
                        <i data-lucide="mail" class="w-3.5 h-3.5 text-turquoise-400"></i>
                        <span>{{ setting('email_enquiry') }}</span>
                    </a>
                @endif
                <a href="{{ route('medical.index') }}" class="inline-flex items-center gap-1.5 text-turquoise-300 hover:text-white font-semibold transition">
                    <i data-lucide="heart-pulse" class="w-3.5 h-3.5"></i>
                    <span>Borderless Priority Care</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Main Navigation Bar --}}
    <div class="container-x">
        <div class="flex items-center justify-between h-20 lg:h-[5.25rem] gap-2.5 sm:gap-4">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3.5 group min-w-0 flex-1 xl:flex-none xl:shrink-0">
                @if($logo)
                    <img src="{{ media_url($logo) }}" alt="{{ $companyName }}" class="h-10 sm:h-12 w-auto object-contain">
                @else
                    <img src="{{ asset('images/logo.png') }}" alt="{{ $companyName }}" class="h-9 sm:h-11 md:h-12 w-auto object-contain transition-transform duration-500 group-hover:scale-[1.02]">
                @endif
            </a>

            {{-- Desktop Menu --}}
            <nav class="hidden xl:flex items-center gap-1 text-sm font-semibold text-white/90" aria-label="Primary">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-full hover:text-white hover:bg-white/10 transition {{ request()->routeIs('home') ? 'bg-white/12 text-gold-300' : '' }}">
                    Home
                </a>

                {{-- Destinations Mega Dropdown --}}
                <div class="relative" @mouseenter="menu = 'destinations'" @mouseleave="menu = null">
                    <a
                        href="{{ route('destinations.index') }}"
                        @focus="menu = 'destinations'"
                        class="inline-flex items-center gap-1 px-3.5 py-2 rounded-full hover:text-white hover:bg-white/10 transition {{ request()->routeIs('destinations.*','regions.*') ? 'bg-white/12 text-gold-300' : '' }}"
                    >
                        <span>Destinations</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-75"></i>
                    </a>
                    <div
                        x-show="menu === 'destinations'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute left-1/2 -translate-x-1/2 pt-3 w-[44rem]"
                    >
                        <div class="rounded-3xl bg-navy-950/98 backdrop-blur-2xl border border-white/12 shadow-2xl p-6 grid grid-cols-12 gap-6 text-left">
                            <div class="col-span-5 border-r border-white/10 pr-5">
                                <div class="text-[10px] uppercase tracking-[0.26em] text-gold-300 font-bold mb-3">World Regions</div>
                                <ul class="space-y-1">
                                    @forelse($navRegions ?? [] as $reg)
                                        <li>
                                            <a href="{{ route('regions.show', $reg) }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-white/85 hover:text-white hover:bg-white/8 transition text-xs font-semibold">
                                                <span>{{ $reg->name }}</span>
                                                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-gold-300"></i>
                                            </a>
                                        </li>
                                    @empty
                                        <li class="text-xs text-white/60 px-3 py-2">Explore global destinations</li>
                                    @endforelse
                                </ul>
                                <a href="{{ route('destinations.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-turquoise-300 hover:text-white px-3">
                                    <span>View All Destinations</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                            <div class="col-span-7">
                                <div class="text-[10px] uppercase tracking-[0.26em] text-turquoise-300 font-bold mb-3">Featured Places</div>
                                <div class="grid grid-cols-2 gap-3">
                                    @foreach(($navDestinations ?? collect())->take(4) as $dest)
                                        <a href="{{ route('destinations.show', $dest) }}" class="group relative h-24 rounded-2xl overflow-hidden block border border-white/10">
                                            <x-media :path="$dest->image" :alt="$dest->name" sizes="220px" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
                                            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/90 via-navy-950/35 to-transparent"></div>
                                            <div class="absolute bottom-2.5 left-3 right-3">
                                                <div class="font-display text-white text-sm leading-tight">{{ $dest->name }}</div>
                                                @if($dest->country)
                                                    <div class="text-[10px] text-gold-200/90 uppercase tracking-wider">{{ $dest->country }}</div>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tours & Experiences Mega Dropdown --}}
                <div class="relative" @mouseenter="menu = 'tours'" @mouseleave="menu = null">
                    <a
                        href="{{ route('tours.index') }}"
                        @focus="menu = 'tours'"
                        class="inline-flex items-center gap-1 px-3.5 py-2 rounded-full hover:text-white hover:bg-white/10 transition {{ request()->routeIs('tours.*','experiences.*') ? 'bg-white/12 text-gold-300' : '' }}"
                    >
                        <span>Tour Packages</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-75"></i>
                    </a>
                    <div
                        x-show="menu === 'tours'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute left-1/2 -translate-x-1/2 pt-3 w-[34rem]"
                    >
                        <div class="rounded-3xl bg-navy-950/98 backdrop-blur-2xl border border-white/12 shadow-2xl p-6">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-[10px] uppercase tracking-[0.26em] text-gold-300 font-bold">Curated Travel Styles</span>
                                <a href="{{ route('tours.index') }}" class="text-xs font-bold text-sunset-400 hover:text-sunset-300 inline-flex items-center gap-1">
                                    <span>All Tour Packages</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($navCategories ?? [] as $cat)
                                    <a href="{{ route('experiences.show', $cat) }}" class="flex items-start gap-3 p-2.5 rounded-2xl hover:bg-white/8 transition">
                                        <span class="w-9 h-9 rounded-xl bg-royal-600/25 text-turquoise-300 grid place-items-center shrink-0">
                                            <i data-lucide="{{ $cat->icon ?: 'compass' }}" class="w-4 h-4"></i>
                                        </span>
                                        <span>
                                            <span class="block text-xs font-bold text-white">{{ $cat->name }}</span>
                                            <span class="block text-[11px] text-navy-200 line-clamp-1">{{ $cat->short_description }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Services Dropdown --}}
                <div class="relative" @mouseenter="menu = 'services'" @mouseleave="menu = null">
                    <button
                        type="button"
                        @click="menu = menu === 'services' ? null : 'services'"
                        class="inline-flex items-center gap-1 px-3.5 py-2 rounded-full hover:text-white hover:bg-white/10 transition cursor-pointer {{ request()->routeIs('visa.*','uae-visa.*','transfers.*','flights.*','medical.*') ? 'bg-white/12 text-gold-300' : '' }}"
                    >
                        <span>Travel Services</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-75"></i>
                    </button>
                    <div
                        x-show="menu === 'services'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute left-0 pt-3 w-80"
                    >
                        <div class="rounded-3xl bg-navy-950/98 backdrop-blur-2xl border border-white/12 shadow-2xl p-4 space-y-1">
                            <a href="{{ route('visa.index') }}" class="flex items-start gap-3 p-3 rounded-2xl hover:bg-white/8 transition">
                                <span class="w-9 h-9 rounded-xl bg-sunset-500/20 text-sunset-400 grid place-items-center shrink-0"><i data-lucide="stamp" class="w-4 h-4"></i></span>
                                <span><span class="block text-xs font-bold text-white">Visa Assistance</span><span class="block text-[11px] text-navy-200">UK, US, Schengen, Canada, UAE &amp; global</span></span>
                            </a>
                            <a href="{{ route('uae-visa.index') }}" class="flex items-start gap-3 p-3 rounded-2xl hover:bg-white/8 transition">
                                <span class="w-9 h-9 rounded-xl bg-gold-400/20 text-gold-300 grid place-items-center shrink-0"><i data-lucide="sparkles" class="w-4 h-4"></i></span>
                                <span><span class="block text-xs font-bold text-white">UAE &amp; Gulf Visa Deals</span><span class="block text-[11px] text-navy-200">Visit visas, extensions, Oman, Qatar &amp; KSA</span></span>
                            </a>
                            <a href="{{ route('flights.index') }}" class="flex items-start gap-3 p-3 rounded-2xl hover:bg-white/8 transition">
                                <span class="w-9 h-9 rounded-xl bg-royal-500/25 text-royal-300 grid place-items-center shrink-0"><i data-lucide="plane-takeoff" class="w-4 h-4"></i></span>
                                <span><span class="block text-xs font-bold text-white">Flight Booking Quotations</span><span class="block text-[11px] text-navy-200">Economy, business &amp; first-class itineraries</span></span>
                            </a>
                            <a href="{{ route('transfers.index') }}" class="flex items-start gap-3 p-3 rounded-2xl hover:bg-white/8 transition">
                                <span class="w-9 h-9 rounded-xl bg-turquoise-500/20 text-turquoise-300 grid place-items-center shrink-0"><i data-lucide="car" class="w-4 h-4"></i></span>
                                <span><span class="block text-xs font-bold text-white">Private Chauffeur Transfers</span><span class="block text-[11px] text-navy-200">Airport meet-and-assist &amp; executive vehicles</span></span>
                            </a>
                            <a href="{{ route('medical.index') }}" class="flex items-start gap-3 p-3 rounded-2xl bg-turquoise-500/12 hover:bg-turquoise-500/20 border border-turquoise-400/20 transition">
                                <span class="w-9 h-9 rounded-xl bg-turquoise-400/25 text-turquoise-300 grid place-items-center shrink-0"><i data-lucide="heart-pulse" class="w-4 h-4"></i></span>
                                <span><span class="block text-xs font-bold text-turquoise-200">Borderless Priority Care</span><span class="block text-[11px] text-navy-200">International medical tourism coordination</span></span>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('visa.index') }}" class="px-3.5 py-2 rounded-full hover:text-white hover:bg-white/10 transition {{ request()->routeIs('visa.*','uae-visa.*') ? 'bg-white/12 text-gold-300' : '' }}">
                    Visas
                </a>
                <a href="{{ route('blog.index') }}" class="px-3.5 py-2 rounded-full hover:text-white hover:bg-white/10 transition {{ request()->routeIs('blog.*') ? 'bg-white/12 text-gold-300' : '' }}">
                    Travel Guides
                </a>
                <a href="{{ route('about') }}" class="px-3.5 py-2 rounded-full hover:text-white hover:bg-white/10 transition {{ request()->routeIs('about') ? 'bg-white/12 text-gold-300' : '' }}">
                    About
                </a>
                <a href="{{ route('contact') }}" class="px-3.5 py-2 rounded-full hover:text-white hover:bg-white/10 transition {{ request()->routeIs('contact') ? 'bg-white/12 text-gold-300' : '' }}">
                    Contact
                </a>
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <a
                    href="{{ route('search') }}"
                    aria-label="Search tours and destinations"
                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/10 hover:bg-white/20 text-white grid place-items-center transition border border-white/15"
                >
                    <i data-lucide="search" class="w-4 h-4"></i>
                </a>

                <x-whatsapp-button
                    :message="$wa"
                    label="WhatsApp Us"
                    class="hidden sm:inline-flex btn btn-wa btn-sm"
                />

                <a href="{{ route('tours.index') }}" class="hidden md:inline-flex btn btn-primary btn-sm" data-magnetic>
                    <span>Plan Journey</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 arrow"></i>
                </a>

                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-label="Toggle navigation menu"
                    class="xl:hidden w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/12 hover:bg-white/20 text-white grid place-items-center border border-white/20 cursor-pointer"
                >
                    <i x-show="!open" data-lucide="menu" class="w-5 h-5"></i>
                    <i x-show="open" x-cloak data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile & Tablet Full-Screen Concierge Drawer --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-3"
        class="xl:hidden bg-navy-950 border-t border-white/10 max-h-[calc(100dvh-5rem)] overflow-y-auto"
    >
        <div class="container-x py-7 space-y-6">
            <form action="{{ route('search') }}" method="GET" class="relative">
                <input
                    type="search"
                    name="q"
                    placeholder="Search destinations, tours, visas..."
                    class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-white/8 border border-white/15 text-white placeholder:text-navy-200 text-sm focus:outline-none focus:border-turquoise-400"
                >
                <i data-lucide="search" class="w-4 h-4 text-gold-300 absolute left-4 top-1/2 -translate-y-1/2"></i>
            </form>

            <nav class="grid sm:grid-cols-2 gap-2 text-white" aria-label="Mobile">
                @php
                    $mobileLinks = [
                        ['route' => 'home', 'label' => 'Home', 'icon' => 'compass'],
                        ['route' => 'tours.index', 'label' => 'Tour Packages', 'icon' => 'map'],
                        ['route' => 'destinations.index', 'label' => 'Destinations', 'icon' => 'globe'],
                        ['route' => 'visa.index', 'label' => 'Visa Assistance', 'icon' => 'stamp'],
                        ['route' => 'uae-visa.index', 'label' => 'UAE & Gulf Visa Deals', 'icon' => 'sparkles'],
                        ['route' => 'flights.index', 'label' => 'Flight Quotations', 'icon' => 'plane-takeoff'],
                        ['route' => 'transfers.index', 'label' => 'Private Transfers', 'icon' => 'car'],
                        ['route' => 'medical.index', 'label' => 'Borderless Priority Care', 'icon' => 'heart-pulse'],
                        ['route' => 'blog.index', 'label' => 'Travel Guides & Journal', 'icon' => 'book-open'],
                        ['route' => 'gallery', 'label' => 'Destination Gallery', 'icon' => 'camera'],
                        ['route' => 'about', 'label' => 'About Borderless', 'icon' => 'award'],
                        ['route' => 'contact', 'label' => 'Contact Our Lagos Desk', 'icon' => 'phone'],
                    ];
                @endphp
                @foreach($mobileLinks as $item)
                    <a href="{{ route($item['route']) }}" class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.04] hover:bg-white/10 border border-white/8 transition">
                        <span class="w-9 h-9 rounded-xl bg-royal-600/30 text-gold-300 grid place-items-center shrink-0">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                        </span>
                        <span class="font-semibold text-sm">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="pt-4 border-t border-white/10 flex flex-col sm:flex-row gap-3">
                <x-whatsapp-button :message="$wa" label="Chat on WhatsApp" class="btn btn-wa w-full sm:flex-1" />
                @if(filled(setting('phone_primary')))
                    <a href="{{ company_phone_href(setting('phone_primary')) }}" class="btn btn-ghost w-full sm:flex-1">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                        <span>{{ setting('phone_primary') }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</header>

