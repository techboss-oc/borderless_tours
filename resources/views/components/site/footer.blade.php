@props(['wa' => null])
@php
    $companyName = setting('company_name', 'Borderless Priority Tours');
    $logo = setting('company_logo');
    $rc = trim(implode(' · ', array_filter([setting('registration_rc'), setting('registration_licence')])));
    $socials = array_filter([
        'facebook' => ['url' => setting('social_facebook'), 'label' => 'Facebook', 'svg' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>'],
        'instagram' => ['url' => setting('social_instagram'), 'label' => 'Instagram', 'svg' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>'],
        'x' => ['url' => setting('social_x'), 'label' => 'X', 'svg' => '<path d="M4 4l11.733 16h4.267l-11.733 -16z"/><path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"/>'],
        'youtube' => ['url' => setting('social_youtube'), 'label' => 'YouTube', 'svg' => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>'],
        'linkedin' => ['url' => setting('social_linkedin'), 'label' => 'LinkedIn', 'svg' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>'],
        'tiktok' => ['url' => setting('social_tiktok'), 'label' => 'TikTok', 'svg' => '<path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/>'],
    ], fn ($s) => filled($s['url']));

    $catSlugMap = ($navCategories ?? collect())->keyBy('slug');
    $expLink = fn (string $slug) => $catSlugMap->has($slug)
        ? route('experiences.show', $slug)
        : route('tours.index', ['category' => $slug]);
@endphp

<footer class="relative bg-navy-950 text-white overflow-hidden">
    {{-- Ambient decorative glow --}}
    <div class="pointer-events-none absolute -top-40 -right-32 w-[36rem] h-[36rem] rounded-full bg-royal-700/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-48 -left-32 w-[32rem] h-[32rem] rounded-full bg-turquoise-600/15 blur-3xl"></div>

    {{-- Newsletter Band --}}
    @if((string) setting('newsletter_enabled', '1') === '1')
        <div class="relative border-b border-white/10">
            <div class="container-x py-14 lg:py-16">
                <div class="rounded-3xl bg-gradient-to-br from-navy-900 via-navy-900 to-royal-900/80 border border-white/12 p-7 sm:p-10 lg:p-12 grid lg:grid-cols-12 gap-8 items-center shadow-2xl">
                    <div class="lg:col-span-7">
                        <div class="eyebrow eyebrow-light mb-3">Private Dispatch</div>
                        <h3 class="font-display text-2xl sm:text-3xl lg:text-4xl text-white">
                            Receive Seasonal Voyages, Visa Alerts &amp; <em class="italic text-gold-300 font-normal">Exclusive Departures.</em>
                        </h3>
                        <p class="text-navy-200 text-sm sm:text-base mt-2">
                            Curated travel intelligence from our Lagos international desk — zero spam, unsubscribe anytime.
                        </p>
                    </div>
                    <div class="lg:col-span-5">
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-3">
                            @csrf
                            <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">
                            <div class="flex flex-col sm:flex-row gap-2.5">
                                <label for="footer-newsletter-email" class="sr-only">Email address</label>
                                <input
                                    id="footer-newsletter-email"
                                    type="email"
                                    name="email"
                                    required
                                    placeholder="Enter your email address"
                                    class="flex-1 px-5 py-3.5 rounded-full bg-white/10 border border-white/20 text-white placeholder:text-navy-200 text-sm focus:outline-none focus:border-gold-300"
                                >
                                <button type="submit" class="btn btn-primary shrink-0">
                                    <span>Subscribe</span>
                                    <i data-lucide="send" class="w-4 h-4"></i>
                                </button>
                            </div>
                            @error('email', 'newsletter')
                                <p class="text-xs text-sunset-300">{{ $message }}</p>
                            @enderror
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Four-Column Main Footer --}}
    <div class="relative container-x py-16 lg:py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 lg:gap-8">
            {{-- Column 1: Brand --}}
            <div class="lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3.5">
                    @if($logo)
                        <img src="{{ media_url($logo) }}" alt="{{ $companyName }}" class="h-12 w-auto object-contain">
                    @else
                        <img src="{{ asset('images/logo.png') }}" alt="{{ $companyName }}" class="h-12 sm:h-14 w-auto object-contain">
                    @endif
                </a>

                <p class="text-sm text-navy-200 leading-relaxed">
                    {{ setting('footer_description') }}
                </p>

                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.05] border border-gold-400/20 text-xs text-gold-200 font-semibold">
                    <i data-lucide="globe" class="w-4 h-4 text-gold-300"></i>
                    <span>DMC · Destination Management Company</span>
                </div>

                <div class="pt-1 flex flex-wrap items-center gap-2.5">
                    <x-whatsapp-button :message="$wa" label="WhatsApp Desk" class="btn btn-wa btn-sm" />
                    @foreach($socials as $s)
                        <a
                            href="{{ $s['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="{{ $s['label'] }}"
                            class="w-10 h-10 rounded-full bg-white/8 hover:bg-sunset-500 text-white grid place-items-center border border-white/12 transition"
                        >
                            <svg viewBox="0 0 24 24" class="w-4 h-4 stroke-current fill-none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $s['svg'] !!}</svg>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Column 2: Explore --}}
            <div class="lg:col-span-2">
                <h4 class="text-xs uppercase tracking-[0.26em] text-gold-300 font-bold mb-5 font-sans">Explore</h4>
                <ul class="space-y-3 text-sm text-navy-100/85">
                    <li><a href="{{ route('destinations.index') }}" class="link-sweep hover:text-white">Destinations</a></li>
                    <li><a href="{{ route('tours.index') }}" class="link-sweep hover:text-white">Tour Packages</a></li>
                    <li><a href="{{ $expLink('luxury-travel') }}" class="link-sweep hover:text-white">Luxury Travel</a></li>
                    <li><a href="{{ $expLink('group-getaways') }}" class="link-sweep hover:text-white">Group Getaways</a></li>
                    <li><a href="{{ $expLink('honeymoons') }}" class="link-sweep hover:text-white">Honeymoons</a></li>
                    <li><a href="{{ $expLink('family-vacations') }}" class="link-sweep hover:text-white">Family Vacations</a></li>
                    <li><a href="{{ route('blog.index') }}" class="link-sweep hover:text-white">Travel Guides</a></li>
                    <li><a href="{{ route('gallery') }}" class="link-sweep hover:text-white">Photo Gallery</a></li>
                </ul>
            </div>

            {{-- Column 3: Our Services --}}
            <div class="lg:col-span-3">
                <h4 class="text-xs uppercase tracking-[0.26em] text-turquoise-300 font-bold mb-5 font-sans">Our Services</h4>
                <ul class="space-y-3 text-sm text-navy-100/85">
                    <li><a href="{{ route('visa.index') }}" class="link-sweep hover:text-white">Visa Assistance</a></li>
                    <li><a href="{{ route('uae-visa.index') }}" class="link-sweep hover:text-white">UAE &amp; Gulf Visa Deals</a></li>
                    <li><a href="{{ route('medical.index') }}" class="link-sweep hover:text-white">Medical Tourism (Priority Care)</a></li>
                    <li><a href="{{ route('transfers.index') }}" class="link-sweep hover:text-white">Private Transfers</a></li>
                    <li><a href="{{ route('flights.index') }}" class="link-sweep hover:text-white">Flight Booking Assistance</a></li>
                    <li><a href="{{ $expLink('destination-weddings') }}" class="link-sweep hover:text-white">Destination Weddings</a></li>
                    <li><a href="{{ $expLink('mice') }}" class="link-sweep hover:text-white">MICE &amp; Corporate Events</a></li>
                    <li><a href="{{ route('about') }}" class="link-sweep hover:text-white">About Borderless Priority</a></li>
                </ul>
            </div>

            {{-- Column 4: Contact --}}
            <div class="lg:col-span-3 space-y-4 text-sm text-navy-100/85">
                <h4 class="text-xs uppercase tracking-[0.26em] text-sunset-400 font-bold mb-5 font-sans">Contact Us</h4>

                @if(filled(setting('address')))
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-4 h-4 text-gold-300 mt-1 shrink-0"></i>
                        <span class="leading-relaxed">{{ setting('address') }}</span>
                    </div>
                @endif

                <div class="space-y-1.5">
                    @foreach(array_filter([setting('phone_primary'), setting('phone_secondary')]) as $phone)
                        <a href="{{ company_phone_href($phone) }}" class="flex items-center gap-3 hover:text-white transition">
                            <i data-lucide="phone" class="w-4 h-4 text-sunset-400 shrink-0"></i>
                            <span>{{ $phone }}</span>
                        </a>
                    @endforeach
                </div>

                <div class="space-y-1.5">
                    @foreach(array_filter([setting('email_enquiry'), setting('email_care'), setting('email_ops'), setting('email_other')]) as $em)
                        <a href="mailto:{{ $em }}" class="flex items-center gap-3 hover:text-white transition break-all">
                            <i data-lucide="mail" class="w-4 h-4 text-turquoise-400 shrink-0"></i>
                            <span>{{ $em }}</span>
                        </a>
                    @endforeach
                </div>

                @if(filled(setting('opening_hours')))
                    <div class="flex items-center gap-3 pt-1 text-xs text-gold-200">
                        <i data-lucide="clock" class="w-4 h-4 text-gold-300 shrink-0"></i>
                        <span>{{ setting('opening_hours') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Bottom Legal & Copyright Bar --}}
    <div class="relative border-t border-white/10 bg-navy-950/80">
        <div class="container-x py-6 flex flex-col lg:flex-row items-center justify-between gap-4 text-xs text-navy-300">
            <div class="text-center lg:text-left">
                @if(filled(setting('footer_copyright')))
                    {{ setting('footer_copyright') }}
                @else
                    &copy; {{ date('Y') }} {{ $companyName }}. All rights reserved.
                @endif
                <span class="block sm:inline sm:ml-2 text-navy-400">· Designed and developed by <span class="text-gold-300 font-semibold">Smikedigital</span>.</span>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2">
                @foreach(config('borderless.legal_pages', []) as $slug => $label)
                    <a href="{{ route('legal.'.$slug) }}" class="hover:text-gold-300 transition">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>

