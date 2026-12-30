@extends('layouts.admin')

@section('title', 'Tour Packages')
@section('heading', 'Tour Packages')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <p class="text-sm text-slate-600">Manage international holiday packages, itineraries, gallery images and departure dates.</p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.resources.index', 'tour-categories') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                <i data-lucide="folder" class="w-4 h-4"></i>
                <span>Categories</span>
            </a>
            <a href="{{ route('admin.tours.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold shadow-2xs transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>New Tour Package</span>
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.tours.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-5 shadow-2xs flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-56">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Search tours by title, country or slug..."
                class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-slate-300 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500"
            >
        </div>

        <select name="tour_category_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-navy-950">
            <option value="">All Categories</option>
            @foreach($categories as $id => $name)
                <option value="{{ $id }}" @selected((string) request('tour_category_id') === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>

        <select name="destination_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-navy-950">
            <option value="">All Destinations</option>
            @foreach($destinations as $id => $name)
                <option value="{{ $id }}" @selected((string) request('destination_id') === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>

        <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-navy-950">
            <option value="">All Statuses</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            <option value="featured" @selected(request('status') === 'featured')>Featured</option>
            <option value="trashed" @selected(request('status') === 'trashed')>Archived ({{ $trashedCount }})</option>
        </select>

        <button type="submit" class="px-4 py-2 rounded-xl bg-navy-950 hover:bg-navy-800 text-white text-xs font-semibold cursor-pointer">
            Filter
        </button>

        @if(request()->hasAny(['q', 'tour_category_id', 'destination_id', 'status']))
            <a href="{{ route('admin.tours.index') }}" class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                Reset
            </a>
        @endif
    </form>

    {{-- Tours Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        @if($tours->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="compass" class="w-6 h-6"></i>
                </div>
                <h3 class="font-display text-base font-semibold text-navy-950">No tour packages found</h3>
                <p class="text-xs text-slate-500 mt-1">Create a new tour package or adjust your active filters.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/90 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Cover</th>
                            <th class="px-4 py-3 text-left">Package</th>
                            <th class="px-4 py-3 text-left">Destination / Category</th>
                            <th class="px-4 py-3 text-left">Duration</th>
                            <th class="px-4 py-3 text-left">Price</th>
                            <th class="px-4 py-3 text-center">Featured</th>
                            <th class="px-4 py-3 text-center">Published</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($tours as $tour)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3.5">
                                    @if($tour->featured_image)
                                        <img src="{{ media_url($tour->featured_image) }}" alt="" class="w-14 h-10 rounded-lg object-cover border border-slate-200">
                                    @else
                                        <div class="w-14 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                                            <i data-lucide="image" class="w-4 h-4"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    @if(!$tour->trashed())
                                        <a href="{{ route('admin.tours.edit', $tour->id) }}" class="font-semibold text-navy-950 hover:text-royal-600 block">
                                            {{ $tour->title }}
                                        </a>
                                    @else
                                        <span class="font-semibold text-slate-500 line-through block">{{ $tour->title }}</span>
                                    @endif
                                    <span class="text-xs text-slate-500">
                                        {{ $tour->itineraries_count }} days · {{ $tour->images_count }} photos · {{ $tour->departures_count }} departures
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    <div class="font-medium text-slate-800">{{ $tour->destination?->name ?? $tour->country ?? '—' }}</div>
                                    <div class="text-slate-500">{{ $tour->category?->name ?? 'Uncategorised' }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-700 whitespace-nowrap">
                                    {{ $tour->duration_label ?? '—' }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if($tour->price_label)
                                        <span class="font-semibold text-navy-950">{{ $tour->price_label }}</span>
                                        @if($tour->old_price_label)
                                            <span class="text-xs text-slate-400 line-through ml-1">{{ $tour->old_price_label }}</span>
                                        @endif
                                    @else
                                        <span class="text-xs text-slate-400">On request</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if(!$tour->trashed())
                                        <form method="POST" action="{{ route('admin.tours.toggle', $tour->id) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="column" value="is_featured">
                                            <button type="submit" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors {{ $tour->is_featured ? 'bg-gold-500' : 'bg-slate-300' }}">
                                                <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition {{ $tour->is_featured ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if(!$tour->trashed())
                                        <form method="POST" action="{{ route('admin.tours.toggle', $tour->id) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="column" value="is_published">
                                            <button type="submit" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors {{ $tour->is_published ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                                <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition {{ $tour->is_published ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-semibold text-rose-600">Archived</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    @if($tour->trashed())
                                        <form method="POST" action="{{ route('admin.tours.restore', $tour->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 cursor-pointer">
                                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                                                <span>Restore</span>
                                            </button>
                                        </form>
                                    @else
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($tour->slug)
                                                <a href="{{ route('tours.show', $tour->slug) }}" target="_blank" rel="noopener" title="Preview on website" class="p-1.5 rounded-lg text-slate-400 hover:text-royal-600 hover:bg-slate-100">
                                                    <i data-lucide="external-link" class="w-4 h-4"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('admin.tours.edit', $tour->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-navy-800 bg-slate-100 hover:bg-royal-50 hover:text-royal-700">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('admin.tours.destroy', $tour->id) }}" onsubmit="return confirm('Archive this tour package?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Archive" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4">
                {{ $tours->links('admin.partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
