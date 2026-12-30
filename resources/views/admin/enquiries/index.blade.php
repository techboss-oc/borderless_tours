@extends('layouts.admin')

@php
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

@section('title', $cfg['label'])
@section('heading', $cfg['label'])

@section('content')
    {{-- Channel Switcher Tabs --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-1.5 bg-white p-1.5 rounded-2xl border border-slate-200/80 shadow-2xs">
            @foreach($allTypes as $tKey => $tCfg)
                <a
                    href="{{ route('admin.enquiries.index', $tKey) }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors {{ $type === $tKey ? 'bg-navy-950 text-white shadow-2xs' : 'text-slate-600 hover:text-navy-950 hover:bg-slate-100' }}"
                >
                    <i data-lucide="{{ $tCfg['icon'] }}" class="w-3.5 h-3.5"></i>
                    <span>{{ $tCfg['label'] }}</span>
                </a>
            @endforeach
        </div>

        <a
            href="{{ route('admin.enquiries.export', array_merge(['type' => $type], request()->only(['q', 'status', 'from', 'to']))) }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-navy-900 text-xs font-semibold shadow-2xs transition-colors"
        >
            <i data-lucide="download" class="w-4 h-4 text-royal-600"></i>
            <span>Export CSV</span>
        </a>
    </div>

    {{-- Search, Status & Date Filters --}}
    <form method="GET" action="{{ route('admin.enquiries.index', $type) }}" class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-5 shadow-2xs flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-56">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Search by client name, email, phone or details..."
                class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-slate-300 text-sm text-navy-950"
            >
        </div>

        <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-navy-950">
            <option value="">All Statuses</option>
            @foreach($statuses as $sKey => $sLabel)
                <option value="{{ $sKey }}" @selected(request('status') === $sKey)>
                    {{ $sLabel }} ({{ $statusCounts[$sKey] ?? 0 }})
                </option>
            @endforeach
        </select>

        <input
            type="date"
            name="from"
            value="{{ request('from') }}"
            title="From date"
            class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-navy-950"
        >

        <input
            type="date"
            name="to"
            value="{{ request('to') }}"
            title="To date"
            class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-navy-950"
        >

        <button type="submit" class="px-4 py-2 rounded-xl bg-navy-950 hover:bg-navy-800 text-white text-xs font-semibold cursor-pointer">
            Filter
        </button>

        @if(request()->hasAny(['q', 'status', 'from', 'to']))
            <a href="{{ route('admin.enquiries.index', $type) }}" class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                Reset
            </a>
        @endif
    </form>

    {{-- Enquiries List --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        @if($items->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="{{ $cfg['icon'] }}" class="w-6 h-6"></i>
                </div>
                <h3 class="font-display text-base font-semibold text-navy-950">No {{ strtolower($cfg['label']) }} found</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $cfg['subtitle'] }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/90 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Client</th>
                            <th class="px-4 py-3 text-left">Contact</th>
                            <th class="px-4 py-3 text-left">Enquiry Summary</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Received</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($items as $item)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('admin.enquiries.show', [$type, $item->id]) }}" class="font-semibold text-navy-950 hover:text-royal-600">
                                        {{ $item->contactName() }}
                                    </a>
                                    <div class="text-[11px] text-slate-400">#{{ $item->id }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    @if($item->contactEmail())
                                        <div class="text-slate-700">{{ $item->contactEmail() }}</div>
                                    @endif
                                    @if($item->contactPhone())
                                        <div class="text-slate-500">{{ $item->contactPhone() }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-700 max-w-xs truncate">
                                    {{ $item->summary() }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $statusStyles[$item->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                    {{ $item->created_at?->format('d M Y, H:i') }}
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($item->whatsapp_reply_url)
                                            <a
                                                href="{{ $item->whatsapp_reply_url }}"
                                                target="_blank"
                                                rel="noopener"
                                                title="Reply on WhatsApp"
                                                class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50"
                                            >
                                                <i data-lucide="message-circle" class="w-4 h-4"></i>
                                            </a>
                                        @endif
                                        <a
                                            href="{{ route('admin.enquiries.show', [$type, $item->id]) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-navy-900 hover:bg-royal-50 hover:text-royal-700"
                                        >
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                            <span>Open</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4">
                {{ $items->links('admin.partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
