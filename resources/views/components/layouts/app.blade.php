@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'canonical' => null,
    'schema' => [],
    'wa' => null,
    'overHero' => true,
    'ogType' => 'website',
])
@php
    $companyName = setting('company_name', 'Borderless Priority Tours');
    $suffix = setting('seo_title_suffix', $companyName);
    $metaTitle = $title
        ? (str_contains($title, $suffix) ? $title : $title.' | '.$suffix)
        : setting('seo_title', $companyName);
    $metaDescription = \Illuminate\Support\Str::limit(strip_tags((string) ($description ?: setting('seo_description'))), 300);
    $ogImage = $image ? media_url($image, null, true) : (setting('seo_og_image') ? media_url(setting('seo_og_image'), null, true) : asset('images/placeholder.svg'));
    $canonicalUrl = $canonical ?: url()->current();
    $allowIndexing = (string) setting('seo_allow_indexing', '1') === '1';
    $favicon = setting('company_favicon') ? media_url(setting('company_favicon')) : asset('images/logo-icon.png');
    $waMessage = $wa ?: wa()->general();

    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => $companyName,
        'slogan' => setting('company_tagline'),
        'url' => url('/'),
        'logo' => setting('company_logo') ? media_url(setting('company_logo'), null, true) : asset('images/logo.png'),
        'telephone' => setting('phone_primary'),
        'email' => setting('email_enquiry'),
        'openingHours' => 'Mo-Fr 09:00-18:00',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => setting('address'),
            'addressLocality' => 'Lagos',
            'addressCountry' => 'NG',
        ],
    ];
    $allSchemas = array_values(array_filter([$orgSchema, ...(is_array($schema) ? $schema : [])]));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js" data-base="{{ rtrim(request()->getBasePath(), '/') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $allowIndexing ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    @if(filled(setting('seo_google_verification')))
        <meta name="google-site-verification" content="{{ setting('seo_google_verification') }}">
    @endif

    <meta property="og:site_name" content="{{ $companyName }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <meta name="theme-color" content="#050504">

    <link rel="icon" href="{{ $favicon }}">

    <script>
        (function () {
            var d = document.documentElement;
            d.classList.remove('no-js');
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                d.classList.add('js-anim');
                try {
                    if (sessionStorage.getItem('bpt_pt')) {
                        sessionStorage.removeItem('bpt_pt');
                        d.classList.add('pt-entering');
                    } else {
                        var base = d.getAttribute('data-base') || '';
                        var isHome = location.pathname === (base + '/') || (base !== '' && location.pathname === base);
                        if (!sessionStorage.getItem('bpt_seen') && isHome) {
                            d.classList.add('show-preloader');
                        }
                    }
                } catch (e) {}
                setTimeout(function () {
                    if (!window.__appReady) {
                        d.classList.remove('js-anim', 'pt-entering', 'show-preloader');
                    }
                }, 2600);
            }
        })();
    </script>

    @foreach($allSchemas as $jsonLd)
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if(filled(setting('seo_analytics_id')) && preg_match('/^[A-Z0-9\-]+$/i', (string) setting('seo_analytics_id')))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode(setting('seo_analytics_id')) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json(setting('seo_analytics_id')));
        </script>
    @endif
</head>
<body class="bg-white text-navy-900 antialiased selection:bg-sunset-500 selection:text-white">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[10000] focus:px-5 focus:py-3 focus:rounded-full focus:bg-sunset-500 focus:text-white focus:font-bold">
        Skip to content
    </a>

    {{-- First-visit fast split-shutter flight preloader --}}
    <div id="preloader" aria-hidden="true">
        <div data-shutter-top class="absolute inset-x-0 top-0 h-1/2 bg-navy-950"></div>
        <div data-shutter-bottom class="absolute inset-x-0 bottom-0 h-1/2 bg-navy-950"></div>
        <div data-horizon class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-[2px] bg-gradient-to-r from-transparent via-gold-300 to-transparent opacity-80"></div>

        <div class="relative z-10 text-center px-6" data-logo>
            <div class="relative w-24 h-24 mx-auto mb-5 grid place-items-center">
                <svg viewBox="0 0 96 96" class="absolute inset-0 w-full h-full preloader-orbit" fill="none">
                    <circle cx="48" cy="48" r="44" stroke="url(#preRing)" stroke-width="1.5" stroke-dasharray="6 5"/>
                    <defs>
                        <linearGradient id="preRing" x1="0" y1="0" x2="96" y2="96" gradientUnits="userSpaceOnUse">
                            <stop offset="0" stop-color="#f0dc98"/>
                            <stop offset="0.5" stop-color="#d4a532"/>
                            <stop offset="1" stop-color="#996f13"/>
                        </linearGradient>
                    </defs>
                </svg>
                <img src="{{ setting('company_logo') ? media_url(setting('company_logo')) : asset('images/logo-icon.png') }}" alt="" class="w-14 h-14 object-contain relative z-10">
            </div>

            <div class="text-[11px] uppercase tracking-[0.38em] text-gold-300 font-bold">{{ $companyName }}</div>
            <div class="mt-1 flex items-center justify-center gap-3 text-xs text-turquoise-300 font-mono font-bold tracking-widest">
                <span>BOARDING</span>
                <span data-pct>0%</span>
            </div>

            <div class="relative w-52 h-[3px] bg-white/10 mx-auto mt-4 overflow-hidden rounded-full">
                <div data-bar class="h-full bg-gradient-to-r from-sunset-500 via-gold-300 to-turquoise-400"></div>
            </div>
        </div>
    </div>

    {{-- Page transition curtain --}}
    <div id="curtain" aria-hidden="true">
        <div class="flex flex-col items-center gap-3 text-white/90">
            <img src="{{ asset('images/logo.png') }}" alt="{{ $companyName }}" class="h-12 sm:h-14 w-auto object-contain">
            <span class="text-[10px] uppercase tracking-[0.38em] text-gold-300/80 font-bold">Destination Management Company</span>
        </div>
    </div>

    <x-site.header :over-hero="$overHero" :wa="$waMessage" />

    <x-flash />

    <main id="main-content">
        {{ $slot }}
    </main>

    <x-site.footer :wa="$waMessage" />

    {{-- Floating WhatsApp Concierge Button --}}
    @if(filled(wa()->number()))
        <div class="fixed bottom-5 right-5 sm:bottom-7 sm:right-7 z-40 flex items-center gap-3 group">
            <span class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-full bg-navy-950/95 text-white text-xs font-semibold tracking-wide shadow-xl border border-white/10 opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 pointer-events-none">
                <span class="w-2 h-2 rounded-full bg-[#25d366] animate-pulse"></span>
                Chat with a Travel Specialist
            </span>
            <a
                href="{{ wa()->link($waMessage) }}"
                target="_blank"
                rel="noopener noreferrer"
                data-no-transition
                aria-label="Chat with {{ $companyName }} on WhatsApp"
                class="wa-float relative w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-[#25d366] text-navy-950 shadow-2xl grid place-items-center hover:scale-105 transition-transform duration-300"
            >
                <svg viewBox="0 0 32 32" class="w-7 h-7 sm:w-8 sm:h-8 fill-current" aria-hidden="true">
                    <path d="M19.11 17.21c-.27-.14-1.6-.79-1.85-.88-.25-.09-.43-.14-.61.14-.18.27-.7.88-.86 1.06-.16.18-.32.2-.59.07-.27-.14-1.15-.42-2.19-1.35-.81-.72-1.36-1.61-1.52-1.88-.16-.27-.02-.42.12-.55.12-.12.27-.32.41-.48.14-.16.18-.27.27-.45.09-.18.05-.34-.02-.48-.07-.14-.61-1.47-.84-2.02-.22-.53-.45-.46-.61-.47h-.52c-.18 0-.48.07-.73.34-.25.27-.95.93-.95 2.27s.98 2.63 1.11 2.81c.14.18 1.92 2.93 4.65 4.11.65.28 1.16.45 1.55.57.65.21 1.24.18 1.71.11.52-.08 1.6-.65 1.83-1.28.23-.63.23-1.18.16-1.28-.07-.11-.25-.18-.52-.32zM16.02 3.2c-6.99 0-12.68 5.68-12.68 12.67 0 2.23.58 4.42 1.69 6.34L3.2 28.8l6.75-1.77a12.65 12.65 0 0 0 6.07 1.55h.01c6.99 0 12.67-5.68 12.67-12.67 0-3.39-1.32-6.57-3.71-8.97A12.59 12.59 0 0 0 16.02 3.2zm0 23.23h-.01a10.52 10.52 0 0 1-5.37-1.47l-.38-.23-4.01 1.05 1.07-3.9-.25-.4a10.52 10.52 0 0 1-1.61-5.61c0-5.82 4.74-10.55 10.56-10.55 2.82 0 5.47 1.1 7.46 3.09a10.48 10.48 0 0 1 3.09 7.46c0 5.82-4.74 10.56-10.55 10.56z"/>
                </svg>
            </a>
        </div>
    @endif

    {{-- Cookie Notice --}}
    @if((string) setting('cookie_banner_enabled', '1') === '1')
        <div
            x-data="cookieNotice"
            x-show="show"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-6"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="fixed bottom-4 left-4 right-20 sm:right-auto sm:max-w-md z-40 rounded-2xl bg-navy-950/95 backdrop-blur-xl text-white p-5 shadow-2xl border border-white/15"
        >
            <div class="flex items-start gap-3.5">
                <span class="w-9 h-9 rounded-xl bg-gold-400/15 text-gold-300 grid place-items-center shrink-0">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </span>
                <div class="text-xs text-navy-100/85 leading-relaxed">
                    <p class="font-bold text-white text-sm mb-1">Your Privacy & Travel Preferences</p>
                    We use essential cookies to keep enquiries secure and deliver a smooth browsing experience.
                    <a href="{{ route('legal.cookie-policy') }}" class="text-gold-300 underline underline-offset-2">Cookie Policy</a>.
                    <div class="mt-3 flex items-center gap-2">
                        <button type="button" @click="accept()" class="px-4 py-2 rounded-full bg-sunset-500 hover:bg-sunset-400 text-white font-bold text-xs cursor-pointer transition">
                            Accept & Continue
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</body>
</html>

