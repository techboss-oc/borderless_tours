@extends('layouts.admin')

@php
    /** @var \App\Admin\Resource $resource */
    $badgePalette = [
        'emerald' => 'bg-emerald-100 text-emerald-800',
        'green' => 'bg-emerald-100 text-emerald-800',
        'amber' => 'bg-amber-100 text-amber-800',
        'yellow' => 'bg-amber-100 text-amber-800',
        'blue' => 'bg-royal-100 text-royal-800',
        'rose' => 'bg-rose-100 text-rose-800',
        'red' => 'bg-rose-100 text-rose-800',
        'slate' => 'bg-slate-100 text-slate-700',
    ];
@endphp

@section('title', $resource->label())
@section('heading', $resource->label())

@section('content')
    {{-- Header Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            @if($resource->subtitle())
                <p class="text-sm text-slate-600">{{ $resource->subtitle() }}</p>
            @endif
        </div>
        @if($resource->canCreate())
            <a
                href="{{ route('admin.resources.create', $resource->key()) }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold shadow-2xs transition-colors shrink-0"
            >
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>New {{ $resource->singular() }}</span>
            </a>
        @endif
    </div>

    {{-- Optional Compliance / Editorial Notice --}}
    @if($resource->notice())
        <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-200/90 px-4 py-3.5 flex items-start gap-3 text-xs sm:text-sm text-amber-950">
            <i data-lucide="info" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
            <div>{{ $resource->notice() }}</div>
        </div>
    @endif

    {{-- Search & Filter Bar --}}
    <form method="GET" action="{{ route('admin.resources.index', $resource->key()) }}" class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-5 shadow-2xs flex flex-wrap items-center gap-3">
        @if(count($resource->searchable()))
            <div class="relative flex-1 min-w-56">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search {{ strtolower($resource->label()) }}..."
                    class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-slate-300 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
                >
            </div>
        @endif

        @foreach($resource->filters() as $param => $cfg)
            <select
                name="{{ $param }}"
                onchange="this.form.submit()"
                class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
            >
                <option value="">{{ $cfg['label'] }}</option>
                @foreach($cfg['options'] as $optVal => $optLabel)
                    <option value="{{ $optVal }}" @selected((string) request($param) === (string) $optVal)>{{ $optLabel }}</option>
                @endforeach
            </select>
        @endforeach

        <button type="submit" class="px-4 py-2 rounded-xl bg-navy-950 hover:bg-navy-800 text-white text-xs font-semibold transition-colors cursor-pointer">
            Filter
        </button>

        @if(request()->hasAny(array_merge(['q'], array_keys($resource->filters()))))
            <a href="{{ route('admin.resources.index', $resource->key()) }}" class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                Reset
            </a>
        @endif
    </form>

    {{-- Data Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        @if($items->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="{{ $resource->icon() }}" class="w-6 h-6"></i>
                </div>
                <h3 class="font-display text-base font-semibold text-navy-950">No {{ strtolower($resource->label()) }} found</h3>
                <p class="text-xs text-slate-500 mt-1">Get started by adding your first {{ strtolower($resource->singular()) }}.</p>
                @if($resource->canCreate())
                    <a href="{{ route('admin.resources.create', $resource->key()) }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-royal-600 text-white text-xs font-semibold">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Create {{ $resource->singular() }}</span>
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/90 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            @foreach($resource->columns() as $col)
                                <th class="px-4 py-3 text-left {{ $col->class }}">{{ $col->label }}</th>
                            @endforeach
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($items as $row)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                @foreach($resource->columns() as $col)
                                    <td class="px-4 py-3.5 align-middle {{ $col->class }}">
                                        @switch($col->type)
                                            @case('image')
                                                @if(!empty($row->{$col->key}))
                                                    <img src="{{ media_url($row->{$col->key}) }}" alt="" class="w-12 h-9 rounded-lg object-cover border border-slate-200 bg-slate-100">
                                                @else
                                                    <div class="w-12 h-9 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                                                        <i data-lucide="image" class="w-4 h-4"></i>
                                                    </div>
                                                @endif
                                                @break

                                            @case('relation')
                                                <span class="text-slate-700">{{ data_get($row, $col->key) ?? '—' }}</span>
                                                @break

                                            @case('date')
                                                @php $dt = $row->{$col->key}; @endphp
                                                <span class="text-xs text-slate-600 whitespace-nowrap">
                                                    {{ $dt ? $dt->format(!empty($col->map['time']) ? 'd M Y, H:i' : 'd M Y') : '—' }}
                                                </span>
                                                @break

                                            @case('money')
                                                @php
                                                    $amt = $row->{$col->key};
                                                    $cur = data_get($row, $col->map['currency'] ?? 'currency');
                                                @endphp
                                                <span class="font-semibold text-navy-900">
                                                    {{ $amt !== null ? money($amt, $cur) : '—' }}
                                                </span>
                                                @break

                                            @case('count')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                                    {{ number_format((int) ($row->{$col->key} ?? 0)) }}
                                                </span>
                                                @break

                                            @case('bool')
                                                @if($row->{$col->key})
                                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700">
                                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Yes
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                                        <span class="w-2 h-2 rounded-full bg-slate-300"></span> No
                                                    </span>
                                                @endif
                                                @break

                                            @case('toggle')
                                                @php $on = (bool) $row->{$col->key}; @endphp
                                                <form method="POST" action="{{ route('admin.resources.toggle', [$resource->key(), $row->getKey()]) }}" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="column" value="{{ $col->key }}">
                                                    <button
                                                        type="submit"
                                                        title="Toggle {{ $col->label }}"
                                                        class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 {{ $on ? 'bg-emerald-500' : 'bg-slate-300' }}"
                                                    >
                                                        <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition duration-200 {{ $on ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                                    </button>
                                                </form>
                                                @break

                                            @case('badge')
                                                @php
                                                    $raw = (string) ($row->{$col->key} ?? '');
                                                    [$bLabel, $bColor] = $col->map[$raw] ?? [ucfirst($raw ?: '—'), 'slate'];
                                                @endphp
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $badgePalette[$bColor] ?? $badgePalette['slate'] }}">
                                                    {{ $bLabel }}
                                                </span>
                                                @break

                                            @case('badgefn')
                                                @php
                                                    [$bLabel, $bColor] = ($col->fn)($row);
                                                @endphp
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $badgePalette[$bColor] ?? $badgePalette['slate'] }}">
                                                    {{ $bLabel }}
                                                </span>
                                                @break

                                            @case('computed')
                                                <span class="text-slate-700 font-medium">{{ ($col->fn)($row) }}</span>
                                                @break

                                            @default
                                                @if($col->primary)
                                                    <a href="{{ route('admin.resources.edit', [$resource->key(), $row->getKey()]) }}" class="font-semibold text-navy-950 hover:text-royal-600 transition-colors">
                                                        {{ $row->{$col->key} ?? '—' }}
                                                    </a>
                                                @else
                                                    <span class="text-slate-700">{{ $row->{$col->key} ?? '—' }}</span>
                                                @endif
                                        @endswitch
                                    </td>
                                @endforeach

                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($pubUrl = $resource->publicUrl($row))
                                            <a href="{{ $pubUrl }}" target="_blank" rel="noopener" title="View on site" class="p-1.5 rounded-lg text-slate-400 hover:text-royal-600 hover:bg-slate-100">
                                                <i data-lucide="external-link" class="w-4 h-4"></i>
                                            </a>
                                        @endif
                                        <a
                                            href="{{ route('admin.resources.edit', [$resource->key(), $row->getKey()]) }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-navy-800 bg-slate-100 hover:bg-royal-50 hover:text-royal-700 transition-colors"
                                        >
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            <span>Edit</span>
                                        </a>
                                        @if($resource->canDelete($row))
                                            <form
                                                method="POST"
                                                action="{{ route('admin.resources.destroy', [$resource->key(), $row->getKey()]) }}"
                                                onsubmit="return confirm('Delete this {{ strtolower($resource->singular()) }}?');"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        @endif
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
