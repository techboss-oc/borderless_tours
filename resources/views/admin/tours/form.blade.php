@extends('layouts.admin')

@php
    /** @var \App\Models\Tour $tour */
    $isEdit = $tour->exists;
    $pageTitle = $isEdit ? 'Edit Tour: '.$tour->title : 'New Tour Package';

    $itinerarySeed = old('itineraries', $isEdit
        ? $tour->itineraries->map(fn ($i) => [
            'day_number' => $i->day_number,
            'title' => $i->title,
            'description' => $i->description,
            'meals' => $i->meals,
            'overnight' => $i->overnight,
        ])->values()->all()
        : []
    );

    $departureSeed = old('departures', $isEdit
        ? $tour->departures->map(fn ($d) => [
            'departs_on' => $d->departs_on?->format('Y-m-d'),
            'returns_on' => $d->returns_on?->format('Y-m-d'),
            'price' => $d->price,
            'seats' => $d->seats,
            'status' => $d->status ?? 'open',
        ])->values()->all()
        : []
    );

    $faqSeed = old('faqs', is_array($tour->faqs) ? $tour->faqs : []);
@endphp

@section('title', $pageTitle)
@section('heading', $pageTitle)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <a href="{{ route('admin.tours.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-navy-950">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Tour Packages</span>
        </a>

        <div class="flex items-center gap-2">
            @if($isEdit && $tour->slug)
                <a href="{{ route('tours.show', $tour->slug) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                    <span>View Live Tour</span>
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                </a>
            @endif

            @if($isEdit)
                <form method="POST" action="{{ route('admin.tours.destroy', $tour->id) }}" onsubmit="return confirm('Move this tour package to archive?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        <span>Archive Tour</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.tours.update', $tour->id) : route('admin.tours.store') }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-3 gap-6"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        {{-- Left / Main Column --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Core Overview --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                <h2 class="font-display text-base font-semibold text-navy-950 pb-3 border-b border-slate-100">
                    Package Overview
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tour Title <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" required value="{{ old('title', $tour->title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">URL Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $tour->slug) }}" placeholder="Auto-generated from title" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950 focus:outline-none focus:ring-2 focus:ring-royal-500/30 focus:border-royal-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Destination</label>
                        <select name="destination_id" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy-950">
                            <option value="">— Select Destination —</option>
                            @foreach($destinations as $id => $name)
                                <option value="{{ $id }}" @selected((string) old('destination_id', $tour->destination_id) === (string) $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Experience Category</label>
                        <select name="tour_category_id" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy-950">
                            <option value="">— Select Category —</option>
                            @foreach($categories as $id => $name)
                                <option value="{{ $id }}" @selected((string) old('tour_category_id', $tour->tour_category_id) === (string) $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Country / Multi-Country Label</label>
                        <input type="text" name="country" value="{{ old('country', $tour->country) }}" placeholder="France & Switzerland" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Max Group Size</label>
                        <input type="number" name="max_travellers" min="1" value="{{ old('max_travellers', $tour->max_travellers) }}" placeholder="16" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Short Summary</label>
                    <textarea name="short_description" rows="3" maxlength="500" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">{{ old('short_description', $tour->short_description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Editorial Tour Description</label>
                    @include('admin.partials.markdown-editor', [
                        'name' => 'description',
                        'value' => $tour->description,
                        'rows' => 11,
                    ])
                </div>
            </section>

            {{-- Pricing, Duration & Accommodation --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                <h2 class="font-display text-base font-semibold text-navy-950 pb-3 border-b border-slate-100">
                    Pricing, Duration &amp; Stays
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Standard Price</label>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $tour->price) }}" placeholder="2450.00" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Promotional / Discount Price</label>
                        <input type="number" step="0.01" min="0" name="discount_price" value="{{ old('discount_price', $tour->discount_price) }}" placeholder="Optional" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Currency</label>
                        <select name="currency" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy-950">
                            @foreach($currencies as $cur)
                                <option value="{{ $cur }}" @selected(old('currency', $tour->currency ?: 'USD') === $cur)>{{ $cur }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Duration Label</label>
                        <input type="text" name="duration" value="{{ old('duration', $tour->duration) }}" placeholder="7 Days / 6 Nights" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Days</label>
                        <input type="number" min="1" name="days" value="{{ old('days', $tour->days) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nights</label>
                        <input type="number" min="0" name="nights" value="{{ old('nights', $tour->nights) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Accommodation Summary</label>
                    <textarea name="accommodation" rows="3" placeholder="Handpicked 5-star hotels, private safari lodges..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">{{ old('accommodation', $tour->accommodation) }}</textarea>
                </div>
            </section>

            {{-- Gallery Images (tour_images) --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                <h2 class="font-display text-base font-semibold text-navy-950 pb-3 border-b border-slate-100">
                    Tour Photo Gallery
                </h2>

                @if($isEdit && $tour->images->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($tour->images as $img)
                            <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-50">
                                <img src="{{ media_url($img->path) }}" alt="{{ $img->alt }}" class="w-full h-36 object-cover">
                                <div class="p-3 space-y-2 bg-white">
                                    <input
                                        type="text"
                                        name="existing_images[{{ $img->id }}][alt]"
                                        value="{{ $img->alt }}"
                                        placeholder="Alt text description"
                                        class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-navy-950"
                                    >
                                    <div class="flex items-center justify-between gap-2">
                                        <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 font-medium cursor-pointer">
                                            <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="rounded border-slate-300 text-rose-600">
                                            <span>Remove on save</span>
                                        </label>
                                        <div class="flex items-center gap-2">
                                            <input
                                                type="number"
                                                name="existing_images[{{ $img->id }}][sort_order]"
                                                value="{{ $img->sort_order }}"
                                                title="Sort order"
                                                class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-xs text-navy-950"
                                            >
                                            <button
                                                type="submit"
                                                form="delete-tour-image-{{ $img->id }}"
                                                title="Delete image immediately"
                                                class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer"
                                            >
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Upload New Gallery Photos</label>
                    <input
                        type="file"
                        name="gallery_files[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700 hover:file:bg-royal-100 cursor-pointer"
                    >
                    <p class="mt-1 text-xs text-slate-500">Select multiple high-resolution JPG, PNG or WebP images (max 6 MB each).</p>
                </div>
            </section>

            {{-- Day-by-Day Itinerary Repeater --}}
            <section
                x-data="{
                    days: {{ json_encode(array_values($itinerarySeed)) }},
                    addDay() {
                        this.days.push({
                            day_number: this.days.length + 1,
                            title: '',
                            description: '',
                            meals: '',
                            overnight: ''
                        });
                    }
                }"
                class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4"
            >
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="font-display text-base font-semibold text-navy-950">Day-by-Day Itinerary</h2>
                        <p class="text-xs text-slate-500">Outline daily experiences, included meals and overnight stays.</p>
                    </div>
                    <button type="button" @click="addDay()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-royal-50 text-royal-700 hover:bg-royal-100 text-xs font-semibold cursor-pointer">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Add Day</span>
                    </button>
                </div>

                <input type="hidden" name="itineraries_present" value="1">

                <template x-if="days.length === 0">
                    <p class="text-xs text-slate-500 italic">No itinerary days added yet. Click "Add Day" to build the schedule.</p>
                </template>

                <div class="space-y-4">
                    <template x-for="(day, idx) in days" :key="idx">
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-royal-700" x-text="'Day ' + (day.day_number || (idx + 1))"></span>
                                <button type="button" @click="days.splice(idx, 1)" class="text-xs font-semibold text-rose-600 hover:text-rose-700 cursor-pointer">
                                    Remove Day
                                </button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Day #</label>
                                    <input type="number" min="1" :name="'itineraries[' + idx + '][day_number]'" x-model="day.day_number" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Day Title</label>
                                    <input type="text" :name="'itineraries[' + idx + '][title]'" x-model="day.title" placeholder="Arrival & Sunset Cruise" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Highlights &amp; Activities</label>
                                <textarea rows="3" :name="'itineraries[' + idx + '][description]'" x-model="day.description" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"></textarea>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Meals Included</label>
                                    <input type="text" :name="'itineraries[' + idx + '][meals]'" x-model="day.meals" placeholder="Breakfast, Welcome Dinner" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Overnight Stay</label>
                                    <input type="text" :name="'itineraries[' + idx + '][overnight]'" x-model="day.overnight" placeholder="5-Star Resort" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </section>

            {{-- Scheduled Departures Repeater --}}
            <section
                x-data="{
                    rows: {{ json_encode(array_values($departureSeed)) }},
                    addRow() {
                        this.rows.push({ departs_on: '', returns_on: '', price: '', seats: 12, status: 'open' });
                    }
                }"
                class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4"
            >
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="font-display text-base font-semibold text-navy-950">Departure Dates</h2>
                        <p class="text-xs text-slate-500">Optional scheduled group departure dates and seat availability.</p>
                    </div>
                    <button type="button" @click="addRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-royal-50 text-royal-700 hover:bg-royal-100 text-xs font-semibold cursor-pointer">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Add Departure</span>
                    </button>
                </div>

                <template x-if="rows.length === 0">
                    <p class="text-xs text-slate-500 italic">No fixed departure dates configured (flexible/private departures).</p>
                </template>

                <div class="space-y-3">
                    <template x-for="(dep, idx) in rows" :key="idx">
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 grid grid-cols-1 sm:grid-cols-6 gap-3 items-end">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Departs On</label>
                                <input type="date" :name="'departures[' + idx + '][departs_on]'" x-model="dep.departs_on" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Returns On</label>
                                <input type="date" :name="'departures[' + idx + '][returns_on]'" x-model="dep.returns_on" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Special Price</label>
                                <input type="number" step="0.01" min="0" :name="'departures[' + idx + '][price]'" x-model="dep.price" placeholder="Default" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Seats</label>
                                <input type="number" min="0" :name="'departures[' + idx + '][seats]'" x-model="dep.seats" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Status</label>
                                <select :name="'departures[' + idx + '][status]'" x-model="dep.status" class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    <option value="open">Open</option>
                                    <option value="limited">Limited</option>
                                    <option value="sold_out">Sold Out</option>
                                </select>
                            </div>
                            <div class="text-right">
                                <button type="button" @click="rows.splice(idx, 1)" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    Remove
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </section>

            {{-- Inclusions, Exclusions, Notes, Terms & FAQs --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
                <h2 class="font-display text-base font-semibold text-navy-950 pb-3 border-b border-slate-100">
                    Inclusions, Terms &amp; FAQs
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">What's Included (one per line)</label>
                        <textarea name="inclusions" rows="6" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">{{ old('inclusions', is_array($tour->inclusions) ? implode("\n", $tour->inclusions) : $tour->inclusions) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">What's Excluded (one per line)</label>
                        <textarea name="exclusions" rows="6" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">{{ old('exclusions', is_array($tour->exclusions) ? implode("\n", $tour->exclusions) : $tour->exclusions) }}</textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Important Travel Information</label>
                    @include('admin.partials.markdown-editor', [
                        'name' => 'important_info',
                        'value' => $tour->important_info,
                        'rows' => 5,
                    ])
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Booking Terms &amp; Conditions</label>
                    @include('admin.partials.markdown-editor', [
                        'name' => 'terms',
                        'value' => $tour->terms,
                        'rows' => 5,
                    ])
                </div>

                {{-- FAQs Repeater --}}
                <div x-data="{ faqs: {{ json_encode(array_values($faqSeed)) }} }" class="pt-2">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600">Frequently Asked Questions</label>
                        <button type="button" @click="faqs.push({ question: '', answer: '' })" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-semibold bg-royal-50 text-royal-700 hover:bg-royal-100 cursor-pointer">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Add FAQ</span>
                        </button>
                    </div>
                    <div class="space-y-3">
                        <template x-for="(faq, idx) in faqs" :key="idx">
                            <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-slate-500" x-text="'FAQ #' + (idx + 1)"></span>
                                    <button type="button" @click="faqs.splice(idx, 1)" class="text-xs text-rose-600 font-semibold cursor-pointer">Remove</button>
                                </div>
                                <input type="text" :name="'faqs[' + idx + '][question]'" x-model="faq.question" placeholder="Question" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                <textarea rows="2" :name="'faqs[' + idx + '][answer]'" x-model="faq.answer" placeholder="Answer" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"></textarea>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            {{-- SEO --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                <h2 class="font-display text-base font-semibold text-navy-950 pb-3 border-b border-slate-100">
                    Search Engine Optimization
                </h2>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">SEO Meta Title</label>
                    <input type="text" name="seo_title" value="{{ old('seo_title', $tour->seo_title) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">SEO Meta Description</label>
                    <textarea name="seo_description" rows="3" maxlength="320" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-navy-950">{{ old('seo_description', $tour->seo_description) }}</textarea>
                </div>
            </section>
        </div>

        {{-- Right Publishing Column --}}
        <div class="space-y-6">
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4 sticky top-22">
                <h2 class="font-display text-base font-semibold text-navy-950 pb-3 border-b border-slate-100">
                    Publishing &amp; Cover
                </h2>

                <label class="flex items-start gap-3 cursor-pointer p-3 rounded-xl border border-slate-200 bg-slate-50/70">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" @checked((bool) old('is_published', $tour->is_published)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-royal-600">
                    <span class="text-sm">
                        <span class="font-semibold text-navy-950 block">Published</span>
                        <span class="text-xs text-slate-500">Visible in public catalog &amp; search</span>
                    </span>
                </label>

                <label class="flex items-start gap-3 cursor-pointer p-3 rounded-xl border border-slate-200 bg-slate-50/70">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $tour->is_featured)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-royal-600">
                    <span class="text-sm">
                        <span class="font-semibold text-navy-950 block">Featured Package</span>
                        <span class="text-xs text-slate-500">Highlighted on homepage showcase</span>
                    </span>
                </label>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Display Sort Order</label>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $tour->sort_order ?? 0) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-navy-950">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Featured Cover Image</label>
                    @if($tour->featured_image)
                        <div class="mb-3 rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                            <img src="{{ media_url($tour->featured_image) }}" alt="{{ $tour->title }}" class="w-full h-40 object-cover">
                            <label class="flex items-center gap-2 px-3 py-2 bg-white border-t border-slate-200 text-xs text-rose-600 font-medium cursor-pointer">
                                <input type="checkbox" name="remove_featured_image" value="1" class="rounded border-slate-300 text-rose-600">
                                <span>Remove cover image</span>
                            </label>
                        </div>
                    @endif
                    <input
                        type="file"
                        name="featured_image"
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-royal-50 file:text-royal-700 hover:file:bg-royal-100 cursor-pointer"
                    >
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold shadow-2xs transition-colors cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>{{ $isEdit ? 'Save Tour Package' : 'Create Tour Package' }}</span>
                    </button>

                    @if($isEdit)
                        <button type="submit" name="_stay" value="1" class="w-full inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-navy-900 text-xs font-semibold cursor-pointer">
                            Save &amp; Continue Editing
                        </button>
                    @endif
                </div>
            </section>
        </div>
    </form>

    {{-- External non-nested forms for immediate single-image deletion --}}
    @if($isEdit && $tour->images->count())
        @foreach($tour->images as $img)
            <form
                id="delete-tour-image-{{ $img->id }}"
                method="POST"
                action="{{ route('admin.tours.images.destroy', [$tour->id, $img->id]) }}"
                onsubmit="return confirm('Delete this gallery image immediately?');"
                class="hidden"
            >
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
@endsection
