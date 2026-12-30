@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Executive Overview')

@section('content')
    @php
        /** @var \App\Models\User|null $me */
        $me = auth()->user();
        $statusStyles = [
            'new' => 'bg-sunset-100 text-sunset-800',
            'contacted' => 'bg-royal-100 text-royal-800',
            'pending' => 'bg-amber-100 text-amber-800',
            'quoted' => 'bg-turquoise-100 text-turquoise-900',
            'confirmed' => 'bg-emerald-100 text-emerald-800',
            'completed' => 'bg-emerald-100 text-emerald-900',
            'cancelled' => 'bg-slate-200 text-slate-700',
        ];
    @endphp

    {{-- Welcome Banner & Quick Actions --}}
    <div class="mb-7 rounded-3xl bg-navy-950 text-white p-6 sm:p-8 shadow-sm relative overflow-hidden">
        <div class="pointer-events-none absolute -right-16 -top-16 w-72 h-72 rounded-full bg-royal-600/20 blur-3xl"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-turquoise-400">
                    {{ setting('company_name', 'Borderless Priority Tours') }}
                </p>
                <h2 class="mt-1 font-display text-2xl sm:text-3xl font-semibold">
                    Welcome back, {{ $me?->name }}.
                </h2>
                <p class="mt-1 text-sm text-navy-200">
                    Monitor incoming traveller enquiries, curate destination packages and update website content in real time.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($me?->hasPermission('tours'))
                    <a href="{{ route('admin.tours.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-500 text-white text-xs font-semibold shadow-sm transition-colors">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>New Tour</span>
                    </a>
                @endif
                @if($me?->hasPermission('destinations'))
                    <a href="{{ route('admin.resources.create', 'destinations') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/16 text-white text-xs font-semibold ring-1 ring-white/15 transition-colors">
                        <i data-lucide="map-pin" class="w-4 h-4 text-gold-400"></i>
                        <span>Add Destination</span>
                    </a>
                @endif
                @if($me?->hasPermission('visa'))
                    <a href="{{ route('admin.resources.create', 'visa-services') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/16 text-white text-xs font-semibold ring-1 ring-white/15 transition-colors">
                        <i data-lucide="stamp" class="w-4 h-4 text-turquoise-400"></i>
                        <span>Add Visa Service</span>
                    </a>
                @endif
                @if($me?->hasPermission('content'))
                    <a href="{{ route('admin.resources.create', 'blog-posts') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/16 text-white text-xs font-semibold ring-1 ring-white/15 transition-colors">
                        <i data-lucide="newspaper" class="w-4 h-4 text-gold-400"></i>
                        <span>Write Guide</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- 6 KPI Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between text-slate-400 mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Tours</span>
                <i data-lucide="compass" class="w-4 h-4 text-royal-600"></i>
            </div>
            <div class="font-display text-2xl font-bold text-navy-950">{{ number_format($kpis['total_tours']) }}</div>
            <div class="mt-1 text-xs text-slate-500">Catalog packages</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between text-slate-400 mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Published</span>
                <i data-lucide="circle-check" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <div class="font-display text-2xl font-bold text-navy-950">{{ number_format($kpis['published_tours']) }}</div>
            <div class="mt-1 text-xs text-emerald-700 font-medium">Live on website</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between text-slate-400 mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Destinations</span>
                <i data-lucide="map-pin" class="w-4 h-4 text-turquoise-600"></i>
            </div>
            <div class="font-display text-2xl font-bold text-navy-950">{{ number_format($kpis['total_destinations']) }}</div>
            <div class="mt-1 text-xs text-slate-500">Countries &amp; cities</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between text-slate-400 mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Visa Services</span>
                <i data-lucide="stamp" class="w-4 h-4 text-gold-600"></i>
            </div>
            <div class="font-display text-2xl font-bold text-navy-950">{{ number_format($kpis['visa_services']) }}</div>
            <div class="mt-1 text-xs text-slate-500">Global &amp; UAE deals</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between text-slate-400 mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">All Enquiries</span>
                <i data-lucide="inbox" class="w-4 h-4 text-royal-600"></i>
            </div>
            <div class="font-display text-2xl font-bold text-navy-950">{{ number_format($kpis['total_enquiries']) }}</div>
            <div class="mt-1 text-xs text-slate-500">Across 5 channels</div>
        </div>

        <div class="bg-white rounded-2xl border border-sunset-200 p-5 shadow-2xs bg-gradient-to-br from-white to-sunset-50/50">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-sunset-700">New Leads</span>
                <i data-lucide="bell" class="w-4 h-4 text-sunset-600"></i>
            </div>
            <div class="font-display text-2xl font-bold text-sunset-700">{{ number_format($kpis['new_enquiries']) }}</div>
            <div class="mt-1 text-xs text-sunset-700 font-medium">Awaiting response</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Unified Latest 10 Enquiries Table --}}
        <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-display text-base font-semibold text-navy-950">Latest Customer Enquiries</h3>
                    <p class="text-xs text-slate-500">Unified feed across tours, visas, flights, medical tourism and contact messages.</p>
                </div>
                @if($me?->hasPermission('enquiries'))
                    <a href="{{ route('admin.enquiries.index', 'enquiries') }}" class="text-xs font-semibold text-royal-600 hover:text-royal-700 inline-flex items-center gap-1">
                        <span>View all</span>
                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>

            @if($latestEnquiries->isEmpty())
                <div class="p-10 text-center text-sm text-slate-500">
                    No customer enquiries have been submitted yet.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3 text-left">Client</th>
                                <th class="px-4 py-3 text-left">Channel</th>
                                <th class="px-4 py-3 text-left">Summary</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-right">Received</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($latestEnquiries as $enq)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-5 py-3.5">
                                        @if($me?->hasPermission('enquiries'))
                                            <a href="{{ $enq['url'] }}" class="font-semibold text-navy-950 hover:text-royal-600 block">
                                                {{ $enq['name'] }}
                                            </a>
                                        @else
                                            <span class="font-semibold text-navy-950 block">{{ $enq['name'] }}</span>
                                        @endif
                                        <span class="text-xs text-slate-500">{{ $enq['email'] ?? $enq['phone'] }}</span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-navy-50 text-navy-800">
                                            {{ $enq['type_label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600 max-w-52 truncate">
                                        {{ $enq['summary'] }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $statusStyles[$enq['status']] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ $enq['status_label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right text-xs text-slate-500 whitespace-nowrap">
                                        @if($me?->hasPermission('enquiries'))
                                            <a href="{{ $enq['url'] }}" class="text-royal-600 hover:underline font-medium">
                                                {{ $enq['created_at']?->diffForHumans() ?? 'Just now' }}
                                            </a>
                                        @else
                                            {{ $enq['created_at']?->diffForHumans() ?? 'Just now' }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Recent Activity Feed --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-display text-base font-semibold text-navy-950">Recent Activity</h3>
                    <p class="text-xs text-slate-500">Administrative audit trail</p>
                </div>
                @if($me?->hasPermission('settings'))
                    <a href="{{ route('admin.activity-logs.index') }}" class="text-xs font-semibold text-royal-600 hover:text-royal-700">
                        Full log
                    </a>
                @endif
            </div>

            @if($recentActivity->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">
                    No activity recorded yet.
                </div>
            @else
                <ul class="divide-y divide-slate-100 flex-1">
                    @foreach($recentActivity as $log)
                        <li class="px-6 py-3.5 text-xs">
                            <div class="flex items-center justify-between gap-2 mb-0.5">
                                <span class="font-semibold text-navy-900">{{ $log->user?->name ?? 'System' }}</span>
                                <span class="text-[11px] text-slate-400">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="text-slate-600 leading-relaxed">{{ $log->description }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
