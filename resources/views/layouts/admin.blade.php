@php
    use App\Models\ContactMessage;
    use App\Models\Enquiry;
    use App\Models\FlightEnquiry;
    use App\Models\MedicalEnquiry;
    use App\Models\VisaEnquiry;

    /** @var \App\Models\User|null $authUser */
    $authUser = auth()->user();

    $newCounts = [
        'enquiries' => 0,
        'visa-enquiries' => 0,
        'flight-enquiries' => 0,
        'medical-enquiries' => 0,
        'contact-messages' => 0,
    ];
    if ($authUser?->hasPermission('enquiries')) {
        try {
            $newCounts = [
                'enquiries' => Enquiry::query()->newOnly()->count(),
                'visa-enquiries' => VisaEnquiry::query()->newOnly()->count(),
                'flight-enquiries' => FlightEnquiry::query()->newOnly()->count(),
                'medical-enquiries' => MedicalEnquiry::query()->newOnly()->count(),
                'contact-messages' => ContactMessage::query()->newOnly()->count(),
            ];
        } catch (\Throwable $e) {
            // Safe fallback if tables are unavailable
        }
    }

    $currentUrl = request()->url();
    $isNavActive = function (string $pattern, ?string $resourceKey = null, ?string $enquiryType = null, ?string $settingGroup = null): bool {
        if ($resourceKey !== null) {
            return request()->routeIs('admin.resources.*') && request()->route('resource') === $resourceKey;
        }
        if ($enquiryType !== null) {
            return request()->routeIs('admin.enquiries.*') && (request()->route('type') ?? 'enquiries') === $enquiryType;
        }
        if ($settingGroup !== null) {
            return request()->routeIs('admin.settings.*') && request()->route('group') === $settingGroup;
        }

        return request()->routeIs($pattern);
    };
@endphp
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — {{ setting('company_name', 'Borderless Priority Tours') }} Admin</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="h-full font-sans text-navy-950 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex bg-slate-50">

        {{-- Mobile Sidebar Backdrop --}}
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-navy-950/70 backdrop-blur-xs lg:hidden"
        ></div>

        {{-- Deep Midnight Navy Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-72 bg-navy-950 text-white flex flex-col border-r border-white/10 transition-transform duration-300 ease-out lg:static lg:shrink-0"
        >
            {{-- Brand Crest --}}
            <div class="h-18 px-6 flex items-center justify-between border-b border-white/10 shrink-0 py-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3.5 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Borderless Priority Tours" class="h-10 w-auto object-contain">
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="lg:hidden p-1.5 rounded-lg text-navy-300 hover:text-white hover:bg-white/10"
                    aria-label="Close navigation"
                >
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            {{-- Navigation Scroll Container --}}
            <nav class="flex-1 overflow-y-auto admin-sidebar-scroll px-3.5 py-5 space-y-6 text-sm">

                {{-- Overview --}}
                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-navy-300/80">Overview</p>
                    <ul class="space-y-1">
                        <li>
                            @php $active = $isNavActive('admin.dashboard'); @endphp
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ $active ? 'bg-white/12 text-white ring-1 ring-gold-400/35 shadow-xs' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                <i data-lucide="layout-dashboard" class="w-4 h-4 {{ $active ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Enquiries & Leads --}}
                @if($authUser?->hasPermission('enquiries'))
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-navy-300/80">Enquiries &amp; Leads</p>
                        <ul class="space-y-1">
                            @php
                                $enquiryNav = [
                                    ['type' => 'enquiries', 'label' => 'Customer Enquiries', 'icon' => 'inbox'],
                                    ['type' => 'visa-enquiries', 'label' => 'Visa Enquiries', 'icon' => 'stamp'],
                                    ['type' => 'flight-enquiries', 'label' => 'Flight Enquiries', 'icon' => 'plane'],
                                    ['type' => 'medical-enquiries', 'label' => 'Medical Tourism', 'icon' => 'stethoscope'],
                                    ['type' => 'contact-messages', 'label' => 'Contact Messages', 'icon' => 'mail'],
                                ];
                            @endphp
                            @foreach($enquiryNav as $item)
                                @php
                                    $active = $isNavActive('', null, $item['type']);
                                    $badge = $newCounts[$item['type']] ?? 0;
                                @endphp
                                <li>
                                    <a href="{{ route('admin.enquiries.index', $item['type']) }}"
                                       class="flex items-center justify-between px-3 py-2 rounded-xl font-medium transition-all {{ $active ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <span class="flex items-center gap-3 truncate">
                                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 {{ $active ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                            <span class="truncate">{{ $item['label'] }}</span>
                                        </span>
                                        @if($badge > 0)
                                            <span class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-[11px] font-bold rounded-full bg-sunset-500 text-white shadow-xs">
                                                {{ $badge }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Tours & Destinations --}}
                @if($authUser?->hasPermission('tours') || $authUser?->hasPermission('destinations'))
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-navy-300/80">Catalog &amp; Places</p>
                        <ul class="space-y-1">
                            @if($authUser->hasPermission('tours'))
                                @php $activeTours = $isNavActive('admin.tours.*'); @endphp
                                <li>
                                    <a href="{{ route('admin.tours.index') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeTours ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="compass" class="w-4 h-4 {{ $activeTours ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>Tour Packages</span>
                                    </a>
                                </li>
                                @php $activeCats = $isNavActive('', 'tour-categories'); @endphp
                                <li>
                                    <a href="{{ route('admin.resources.index', 'tour-categories') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeCats ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="folder" class="w-4 h-4 {{ $activeCats ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>Tour Categories</span>
                                    </a>
                                </li>
                            @endif
                            @if($authUser->hasPermission('destinations'))
                                @php $activeDest = $isNavActive('', 'destinations'); @endphp
                                <li>
                                    <a href="{{ route('admin.resources.index', 'destinations') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeDest ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="map-pin" class="w-4 h-4 {{ $activeDest ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>Destinations</span>
                                    </a>
                                </li>
                                @php $activeReg = $isNavActive('', 'regions'); @endphp
                                <li>
                                    <a href="{{ route('admin.resources.index', 'regions') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeReg ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="globe" class="w-4 h-4 {{ $activeReg ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>World Regions</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif

                {{-- Travel Services --}}
                @if($authUser?->hasPermission('visa') || $authUser?->hasPermission('transfers'))
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-navy-300/80">Travel Services</p>
                        <ul class="space-y-1">
                            @if($authUser->hasPermission('visa'))
                                @php $activeVisa = $isNavActive('', 'visa-services'); @endphp
                                <li>
                                    <a href="{{ route('admin.resources.index', 'visa-services') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeVisa ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="stamp" class="w-4 h-4 {{ $activeVisa ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>Visa Services</span>
                                    </a>
                                </li>
                                @php $activeUae = $isNavActive('', 'uae-visa-deals'); @endphp
                                <li>
                                    <a href="{{ route('admin.resources.index', 'uae-visa-deals') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeUae ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="sparkles" class="w-4 h-4 {{ $activeUae ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>UAE Visa Deals</span>
                                    </a>
                                </li>
                            @endif
                            @if($authUser->hasPermission('transfers'))
                                @php $activeTrans = $isNavActive('', 'private-transfers'); @endphp
                                <li>
                                    <a href="{{ route('admin.resources.index', 'private-transfers') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeTrans ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="car" class="w-4 h-4 {{ $activeTrans ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>Private Transfers</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif

                {{-- Editorial & Content --}}
                @if($authUser?->hasPermission('content') || $authUser?->hasPermission('enquiries'))
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-navy-300/80">Editorial &amp; Media</p>
                        <ul class="space-y-1">
                            @if($authUser->hasPermission('content'))
                                @foreach([
                                    ['key' => 'blog-posts', 'label' => 'Travel Guides & Blog', 'icon' => 'newspaper'],
                                    ['key' => 'blog-categories', 'label' => 'Blog Categories', 'icon' => 'folder'],
                                    ['key' => 'blog-tags', 'label' => 'Blog Tags', 'icon' => 'tag'],
                                    ['key' => 'gallery', 'label' => 'Media Gallery', 'icon' => 'image'],
                                    ['key' => 'testimonials', 'label' => 'Testimonials', 'icon' => 'quote'],
                                    ['key' => 'legal-pages', 'label' => 'Legal Pages', 'icon' => 'scale'],
                                ] as $cItem)
                                    @php $active = $isNavActive('', $cItem['key']); @endphp
                                    <li>
                                        <a href="{{ route('admin.resources.index', $cItem['key']) }}"
                                           class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $active ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                            <i data-lucide="{{ $cItem['icon'] }}" class="w-4 h-4 {{ $active ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                            <span>{{ $cItem['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            @endif
                            @php $activeNews = $isNavActive('admin.newsletter.*'); @endphp
                            <li>
                                <a href="{{ route('admin.newsletter.index') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeNews ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                    <i data-lucide="send" class="w-4 h-4 {{ $activeNews ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                    <span>Newsletter Subscribers</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif

                {{-- Homepage & Marketing --}}
                @if($authUser?->hasPermission('homepage'))
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-navy-300/80">Homepage &amp; Campaigns</p>
                        <ul class="space-y-1">
                            @php $activeHome = $isNavActive('', null, null, 'homepage'); @endphp
                            <li>
                                <a href="{{ route('admin.settings.edit', 'homepage') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeHome ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                    <i data-lucide="home" class="w-4 h-4 {{ $activeHome ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                    <span>Homepage Content</span>
                                </a>
                            </li>
                            @php $activeStats = $isNavActive('', 'stats'); @endphp
                            <li>
                                <a href="{{ route('admin.resources.index', 'stats') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeStats ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                    <i data-lucide="bar-chart-3" class="w-4 h-4 {{ $activeStats ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                    <span>Homepage Statistics</span>
                                </a>
                            </li>
                            @php $activeBanners = $isNavActive('', 'banners'); @endphp
                            <li>
                                <a href="{{ route('admin.resources.index', 'banners') }}"
                                   class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeBanners ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                    <i data-lucide="megaphone" class="w-4 h-4 {{ $activeBanners ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                    <span>Promotional Banners</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif

                {{-- System & Settings --}}
                @if($authUser?->hasPermission('settings') || $authUser?->hasPermission('seo') || $authUser?->hasPermission('users'))
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-navy-300/80">Configuration</p>
                        <ul class="space-y-1">
                            @if($authUser->hasPermission('settings'))
                                @php $activeComp = $isNavActive('', null, null, 'company'); @endphp
                                <li>
                                    <a href="{{ route('admin.settings.edit', 'company') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeComp ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="building-2" class="w-4 h-4 {{ $activeComp ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>Company Information</span>
                                    </a>
                                </li>
                                @php $activeWeb = $isNavActive('', null, null, 'website'); @endphp
                                <li>
                                    <a href="{{ route('admin.settings.edit', 'website') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeWeb ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="sliders" class="w-4 h-4 {{ $activeWeb ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>Website Settings</span>
                                    </a>
                                </li>
                            @endif
                            @if($authUser->hasPermission('seo'))
                                @php $activeSeo = $isNavActive('', null, null, 'seo'); @endphp
                                <li>
                                    <a href="{{ route('admin.settings.edit', 'seo') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeSeo ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="search" class="w-4 h-4 {{ $activeSeo ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>SEO &amp; Analytics</span>
                                    </a>
                                </li>
                            @endif
                            @if($authUser->hasPermission('users'))
                                @php $activeUsers = $isNavActive('', 'users'); @endphp
                                <li>
                                    <a href="{{ route('admin.resources.index', 'users') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeUsers ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="users" class="w-4 h-4 {{ $activeUsers ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>Admin Users</span>
                                    </a>
                                </li>
                            @endif
                            @if($authUser->hasPermission('settings'))
                                @php $activeLogs = $isNavActive('admin.activity-logs.*'); @endphp
                                <li>
                                    <a href="{{ route('admin.activity-logs.index') }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all {{ $activeLogs ? 'bg-white/12 text-white ring-1 ring-gold-400/35' : 'text-navy-200 hover:text-white hover:bg-white/6' }}">
                                        <i data-lucide="history" class="w-4 h-4 {{ $activeLogs ? 'text-gold-400' : 'text-navy-300' }}"></i>
                                        <span>Activity Logs</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif
            </nav>

            {{-- Sidebar Footer User Card --}}
            @if($authUser)
                <div class="p-3.5 border-t border-white/10 bg-navy-900/60 shrink-0">
                    <div class="flex items-center justify-between gap-2">
                        <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 min-w-0 group">
                            <div class="w-9 h-9 rounded-full bg-royal-600/30 ring-1 ring-turquoise-400/40 flex items-center justify-center text-xs font-bold text-turquoise-300 shrink-0">
                                {{ strtoupper(mb_substr($authUser->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-semibold text-white truncate group-hover:text-gold-300 transition-colors">
                                    {{ $authUser->name }}
                                </div>
                                <div class="text-[11px] text-navy-300 truncate">
                                    {{ $authUser->role?->name ?? 'Staff' }}
                                </div>
                            </div>
                        </a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button
                                type="submit"
                                title="Sign out"
                                class="p-2 rounded-lg text-navy-300 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
                            >
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </aside>

        {{-- Main Editorial Content Workspace --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top Bar --}}
            <header class="sticky top-0 z-30 h-16 bg-white/90 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden p-2 -ml-2 rounded-xl text-slate-600 hover:text-navy-950 hover:bg-slate-100"
                        aria-label="Open menu"
                    >
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="font-display text-lg sm:text-xl font-semibold text-navy-950 truncate">
                            @yield('heading', 'Dashboard')
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a
                        href="{{ url('/') }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200/80 transition-colors"
                    >
                        <span>Live Website</span>
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    </a>
                    <a
                        href="{{ route('admin.profile') }}"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-navy-800 bg-navy-50 hover:bg-navy-100 transition-colors"
                    >
                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                        <span>Profile</span>
                    </a>
                </div>
            </header>

            {{-- Main Page Body --}}
            <main class="flex-1 px-4 sm:px-8 py-6 sm:py-8 max-w-7xl w-full mx-auto">
                @include('admin.partials.flash')
                @yield('content')
            </main>

            <footer class="px-4 sm:px-8 py-4 border-t border-slate-200/70 text-xs text-slate-500 flex flex-wrap items-center justify-between gap-2 max-w-7xl w-full mx-auto">
                <span>&copy; {{ date('Y') }} {{ setting('company_name', 'Borderless Priority Tours') }}. Administrative Suite.</span>
                <span>DMC · Destination Management Company</span>
            </footer>
        </div>
    </div>
</body>
</html>
