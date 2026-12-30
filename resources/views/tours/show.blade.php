<x-layouts.app
    :title="$tour->seo_title ?: $tour->title"
    :description="$tour->seo_description ?: $tour->short_description"
    :image="$tour->featured_image"
    :schema="$schemas"
    :wa="wa()->tour($tour)"
>
    @php
        $destName = $tour->destination?->name ?: $tour->country;
        $waTourMessage = wa()->tour($tour);
    @endphp

    {{-- Immersive Tour Header & Mosaic Gallery --}}
    <section
        x-data="gallery(@js($galleryItems->values()))"
        @keydown.escape.window="close()"
        @keydown.arrow-right.window="if(open) next()"
        @keydown.arrow-left.window="if(open) prev()"
        class="bg-navy-950 text-white pt-32 pb-12 lg:pt-40 lg:pb-16"
    >
        <div class="container-x">
            <x-breadcrumbs
                :items="array_values(array_filter([
                    ['label' => 'Tour Packages', 'url' => route('tours.index')],
                    $tour->destination ? ['label' => $tour->destination->name, 'url' => route('destinations.show', $tour->destination)] : null,
                    ['label' => $tour->title],
                ]))"
                class="mb-5"
            />

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        @if($tour->is_featured)
                            <span class="chip bg-sunset-500 text-white">Featured Voyage</span>
                        @endif
                        @if($tour->category)
                            <a href="{{ route('experiences.show', $tour->category) }}" class="chip bg-white/12 text-gold-200 border border-white/15 hover:bg-white/20 transition">
                                {{ $tour->category->name }}
                            </a>
                        @endif
                        @if($tour->has_discount)
                            <span class="chip bg-turquoise-400 text-navy-950">Limited Offer</span>
                        @endif
                    </div>

                    <h1 class="display text-3xl sm:text-5xl lg:text-[3.5rem] text-white leading-[1.04]">{{ $tour->title }}</h1>

                    <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-navy-100/90">
                        @if($destName)
                            <span class="inline-flex items-center gap-2">
                                <i data-lucide="map-pin" class="w-4 h-4 text-gold-300"></i>
                                <span>{{ $destName }}{{ $tour->country && $tour->country !== $destName ? ', '.$tour->country : '' }}</span>
                            </span>
                        @endif
                        @if($tour->duration_label)
                            <span class="inline-flex items-center gap-2">
                                <i data-lucide="clock" class="w-4 h-4 text-turquoise-300"></i>
                                <span>{{ $tour->duration_label }}</span>
                            </span>
                        @endif
                        @if($tour->max_travellers)
                            <span class="inline-flex items-center gap-2">
                                <i data-lucide="users" class="w-4 h-4 text-sunset-400"></i>
                                <span>Up to {{ $tour->max_travellers }} travellers</span>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex items-end lg:flex-col lg:items-end justify-between gap-3">
                    <div class="lg:text-right">
                        <span class="block text-xs uppercase tracking-widest text-gold-300 font-bold">Starting From</span>
                        @if($tour->price_label)
                            <div class="flex items-baseline gap-2.5">
                                <span class="font-display text-3xl sm:text-4xl text-white font-semibold">{{ $tour->price_label }}</span>
                                @if($tour->old_price_label)
                                    <span class="text-sm text-navy-300 line-through">{{ $tour->old_price_label }}</span>
                                @endif
                            </div>
                        @else
                            <span class="font-display text-2xl text-white">Bespoke Quotation</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Gallery Mosaic --}}
            @if($galleryItems->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 rounded-[2rem] overflow-hidden">
                    <button
                        type="button"
                        @click="show(0)"
                        class="md:col-span-{{ $galleryItems->count() > 1 ? '7' : '12' }} relative aspect-[16/10] overflow-hidden group cursor-pointer bg-navy-900 text-left"
                    >
                        <img src="{{ $galleryItems[0]['url'] }}" alt="{{ $galleryItems[0]['alt'] }}" class="w-full h-full object-cover zoom-img">
                        <span class="absolute bottom-4 left-4 chip bg-navy-950/75 text-white backdrop-blur-md border border-white/15">
                            <i data-lucide="camera" class="w-3.5 h-3.5 text-gold-300"></i>
                            {{ $galleryItems->count() }} {{ \Illuminate\Support\Str::plural('Photo', $galleryItems->count()) }} · Click to Expand
                        </span>
                    </button>

                    @if($galleryItems->count() > 1)
                        <div class="md:col-span-5 grid grid-cols-2 gap-3.5">
                            @foreach($galleryItems->slice(1, 4) as $idx => $g)
                                <button
                                    type="button"
                                    @click="show({{ $idx }})"
                                    class="relative aspect-[16/11] md:aspect-auto overflow-hidden group cursor-pointer bg-navy-900 {{ $galleryItems->count() === 2 ? 'col-span-2' : '' }}"
                                >
                                    <img src="{{ $g['url'] }}" alt="{{ $g['alt'] }}" loading="lazy" class="w-full h-full object-cover zoom-img">
                                    @if($loop->last && $galleryItems->count() > 5)
                                        <div class="absolute inset-0 bg-navy-950/70 grid place-items-center font-display text-2xl text-white">
                                            +{{ $galleryItems->count() - 5 }} more
                                        </div>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Fullscreen Lightbox --}}
                <div
                    x-show="open"
                    x-cloak
                    class="fixed inset-0 z-[9999] bg-navy-950/95 backdrop-blur-xl flex flex-col justify-between p-4 sm:p-8"
                    role="dialog"
                    aria-modal="true"
                >
                    <div class="flex items-center justify-between text-white">
                        <span class="text-xs uppercase tracking-widest text-gold-300 font-bold" x-text="(active + 1) + ' / ' + images.length"></span>
                        <button type="button" @click="close()" class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 grid place-items-center cursor-pointer" aria-label="Close gallery">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <div class="relative flex-1 flex items-center justify-center my-4">
                        <button type="button" @click="prev()" x-show="images.length > 1" class="absolute left-2 sm:left-6 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 text-white grid place-items-center cursor-pointer" aria-label="Previous image">
                            <i data-lucide="chevron-left" class="w-6 h-6"></i>
                        </button>
                        <template x-if="images[active]">
                            <img :src="images[active].url" :alt="images[active].alt" class="max-h-[78vh] max-w-[88vw] rounded-2xl object-contain shadow-2xl">
                        </template>
                        <button type="button" @click="next()" x-show="images.length > 1" class="absolute right-2 sm:right-6 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 text-white grid place-items-center cursor-pointer" aria-label="Next image">
                            <i data-lucide="chevron-right" class="w-6 h-6"></i>
                        </button>
                    </div>
                    <div class="text-center text-xs text-navy-200" x-text="images[active] ? images[active].alt : ''"></div>
                </div>
            @endif
        </div>
    </section>

    {{-- Main Tour Content + Sticky Desktop Booking Panel --}}
    <section class="section-y bg-white pb-28 lg:pb-24">
        <div class="container-x">
            <div class="grid lg:grid-cols-12 gap-12 items-start">
                {{-- Left Column: Tour Details --}}
                <div class="lg:col-span-8 space-y-14">
                    {{-- Quick Fact Pills --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-5 rounded-3xl bg-navy-50/70 border border-navy-100">
                        <div>
                            <div class="text-[11px] uppercase tracking-wider text-navy-400 font-bold">Duration</div>
                            <div class="font-bold text-navy-900 text-sm mt-0.5">{{ $tour->duration_label ?: 'Flexible' }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] uppercase tracking-wider text-navy-400 font-bold">Destination</div>
                            <div class="font-bold text-navy-900 text-sm mt-0.5">{{ $destName ?: 'International' }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] uppercase tracking-wider text-navy-400 font-bold">Style</div>
                            <div class="font-bold text-navy-900 text-sm mt-0.5">{{ $tour->category?->name ?: 'Curated Tour' }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] uppercase tracking-wider text-navy-400 font-bold">Group Size</div>
                            <div class="font-bold text-navy-900 text-sm mt-0.5">{{ $tour->max_travellers ? 'Max '.$tour->max_travellers.' guests' : 'Private / Flexible' }}</div>
                        </div>
                    </div>

                    {{-- Overview --}}
                    <div>
                        <h2 class="font-display text-2xl sm:text-3xl text-navy-900 mb-4">Voyage Overview</h2>
                        @if($tour->short_description)
                            <p class="text-lg text-navy-800 font-medium leading-relaxed mb-5">{{ $tour->short_description }}</p>
                        @endif
                        <x-prose :content="$tour->description" />
                    </div>

                    {{-- Day-by-Day Itinerary --}}
                    @if($tour->itineraries->isNotEmpty())
                        <div>
                            <div class="eyebrow mb-2">Day-by-Day Journey</div>
                            <h2 class="font-display text-2xl sm:text-3xl text-navy-900 mb-7">Complete Tour Itinerary</h2>
                            <div x-data="{ activeDay: 0 }" class="space-y-3.5">
                                @foreach($tour->itineraries as $i => $day)
                                    <div class="rounded-3xl border border-navy-100 bg-white overflow-hidden shadow-sm">
                                        <button
                                            type="button"
                                            @click="activeDay = activeDay === {{ $i }} ? -1 : {{ $i }}"
                                            class="w-full px-6 py-5 flex items-center justify-between gap-4 text-left hover:bg-navy-50/50 transition cursor-pointer"
                                        >
                                            <div class="flex items-center gap-4">
                                                <span class="px-3.5 py-1.5 rounded-full bg-navy-900 text-gold-300 text-xs font-bold uppercase tracking-wider shrink-0">
                                                    Day {{ $day->day_number }}
                                                </span>
                                                <h3 class="font-display text-lg sm:text-xl text-navy-900">{{ $day->title }}</h3>
                                            </div>
                                            <i data-lucide="chevron-down" class="w-5 h-5 text-navy-400 transition-transform duration-300" :class="activeDay === {{ $i }} ? 'rotate-180 text-sunset-500' : ''"></i>
                                        </button>
                                        <div x-show="activeDay === {{ $i }}" x-cloak class="px-6 pb-6 pt-1 border-t border-navy-50">
                                            <p class="text-sm sm:text-base text-navy-600 leading-relaxed whitespace-pre-line">{{ $day->description }}</p>
                                            @if($day->meals || $day->overnight)
                                                <div class="mt-4 flex flex-wrap gap-4 text-xs font-semibold text-navy-700">
                                                    @if($day->meals)
                                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sunset-50 text-sunset-700">
                                                            <i data-lucide="utensils" class="w-3.5 h-3.5"></i>
                                                            Meals: {{ $day->meals }}
                                                        </span>
                                                    @endif
                                                    @if($day->overnight)
                                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-royal-50 text-royal-700">
                                                            <i data-lucide="bed-double" class="w-3.5 h-3.5"></i>
                                                            Overnight: {{ $day->overnight }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Accommodation --}}
                    @if(filled($tour->accommodation))
                        <div class="rounded-3xl bg-navy-950 text-white p-7 sm:p-9">
                            <div class="flex items-center gap-3 text-gold-300 text-xs font-bold uppercase tracking-widest mb-3">
                                <i data-lucide="hotel" class="w-4 h-4"></i>
                                <span>Handpicked Accommodation</span>
                            </div>
                            <x-prose :content="$tour->accommodation" :invert="true" />
                        </div>
                    @endif

                    {{-- Inclusions & Exclusions --}}
                    @if(!empty($tour->inclusions) || !empty($tour->exclusions))
                        <div class="grid md:grid-cols-2 gap-6">
                            @if(!empty($tour->inclusions))
                                <div class="rounded-3xl bg-emerald-50/50 border border-emerald-200/70 p-7">
                                    <h3 class="font-display text-xl text-navy-900 flex items-center gap-2.5 mb-4">
                                        <span class="w-8 h-8 rounded-xl bg-emerald-500/15 text-emerald-700 grid place-items-center"><i data-lucide="check" class="w-4 h-4"></i></span>
                                        <span>What's Included</span>
                                    </h3>
                                    <ul class="space-y-2.5 text-sm text-navy-700">
                                        @foreach($tour->inclusions as $inc)
                                            <li class="flex items-start gap-2.5">
                                                <i data-lucide="circle-check" class="w-4 h-4 text-emerald-600 mt-0.5 shrink-0"></i>
                                                <span>{{ $inc }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if(!empty($tour->exclusions))
                                <div class="rounded-3xl bg-rose-50/40 border border-rose-200/70 p-7">
                                    <h3 class="font-display text-xl text-navy-900 flex items-center gap-2.5 mb-4">
                                        <span class="w-8 h-8 rounded-xl bg-rose-500/15 text-rose-700 grid place-items-center"><i data-lucide="circle-x" class="w-4 h-4"></i></span>
                                        <span>What's Excluded</span>
                                    </h3>
                                    <ul class="space-y-2.5 text-sm text-navy-700">
                                        @foreach($tour->exclusions as $exc)
                                            <li class="flex items-start gap-2.5">
                                                <i data-lucide="minus" class="w-4 h-4 text-rose-500 mt-0.5 shrink-0"></i>
                                                <span>{{ $exc }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Available Departure Dates --}}
                    @if($tour->upcomingDepartures->isNotEmpty())
                        <div>
                            <div class="eyebrow mb-2">Scheduled Windows</div>
                            <h2 class="font-display text-2xl sm:text-3xl text-navy-900 mb-6">Available Departure Dates</h2>
                            <div class="rounded-3xl border border-navy-100 overflow-hidden divide-y divide-navy-100">
                                @foreach($tour->upcomingDepartures as $dep)
                                    <div class="p-5 sm:px-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white hover:bg-navy-50/40 transition">
                                        <div class="flex items-center gap-4">
                                            <span class="w-11 h-11 rounded-2xl bg-royal-50 text-royal-600 grid place-items-center shrink-0">
                                                <i data-lucide="calendar-days" class="w-5 h-5"></i>
                                            </span>
                                            <div>
                                                <div class="font-bold text-navy-900 text-sm sm:text-base">
                                                    {{ $dep->departs_on->format('d M Y') }}
                                                    @if($dep->returns_on)
                                                        <span class="text-navy-400">→</span> {{ $dep->returns_on->format('d M Y') }}
                                                    @endif
                                                </div>
                                                <div class="text-xs text-navy-500">
                                                    @if($dep->seats) {{ $dep->seats }} seats remaining · @endif
                                                    <span class="font-semibold {{ $dep->status === 'sold_out' ? 'text-rose-600' : ($dep->status === 'limited' ? 'text-sunset-600' : 'text-emerald-600') }}">
                                                        {{ $dep->status === 'sold_out' ? 'Sold Out' : ($dep->status === 'limited' ? 'Limited Availability' : 'Open for Booking') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between sm:justify-end gap-4">
                                            <span class="font-display text-xl text-navy-900 font-semibold">
                                                {{ $dep->price ? money($dep->price, $tour->currency) : ($tour->price_label ?: 'On Request') }}
                                            </span>
                                            @if($dep->status !== 'sold_out')
                                                <x-whatsapp-button
                                                    :message="$waTourMessage.' (Preferred Departure: '.$dep->departs_on->format('d M Y').')'"
                                                    label="Reserve Date"
                                                    class="btn btn-wa btn-sm"
                                                />
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Important Info & Terms --}}
                    @if(filled($tour->important_info) || filled($tour->terms))
                        <div class="grid md:grid-cols-2 gap-6">
                            @if(filled($tour->important_info))
                                <div class="rounded-3xl bg-navy-50/70 border border-navy-100 p-6">
                                    <h3 class="font-display text-lg text-navy-900 mb-2 flex items-center gap-2">
                                        <i data-lucide="info" class="w-4 h-4 text-royal-600"></i>
                                        <span>Important Travel Information</span>
                                    </h3>
                                    <p class="text-sm text-navy-600 leading-relaxed whitespace-pre-line">{{ $tour->important_info }}</p>
                                </div>
                            @endif
                            @if(filled($tour->terms))
                                <div class="rounded-3xl bg-navy-50/70 border border-navy-100 p-6">
                                    <h3 class="font-display text-lg text-navy-900 mb-2 flex items-center gap-2">
                                        <i data-lucide="scale" class="w-4 h-4 text-sunset-600"></i>
                                        <span>Booking Terms &amp; Notes</span>
                                    </h3>
                                    <p class="text-sm text-navy-600 leading-relaxed whitespace-pre-line">{{ $tour->terms }}</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Photo Gallery Grid --}}
                    @if($tour->images->count() > 1)
                        <div>
                            <h2 class="font-display text-2xl sm:text-3xl text-navy-900 mb-6">Destination Photo Gallery</h2>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                @foreach($tour->images as $img)
                                    <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-navy-900">
                                        <x-media :path="$img->path" :alt="$img->alt ?: $tour->title" sizes="(min-width: 640px) 260px, 50vw" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Frequently Asked Questions --}}
                    @if(!empty($tour->faqs))
                        <div>
                            <div class="eyebrow mb-2">Good to Know</div>
                            <h2 class="font-display text-2xl sm:text-3xl text-navy-900 mb-6">Frequently Asked Questions</h2>
                            <x-faq :items="$tour->faqs" />
                        </div>
                    @endif
                </div>

                {{-- Right Column: Sticky Booking Enquiry Panel --}}
                <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                    <div class="rounded-[2rem] bg-white border border-navy-100 p-6 sm:p-8 shadow-[0_24px_70px_-24px_rgba(6,13,32,0.28)]">
                        <div class="pb-5 mb-6 border-b border-navy-100 flex items-baseline justify-between">
                            <div>
                                <span class="text-[11px] uppercase tracking-wider text-navy-400 font-bold block">Package Price From</span>
                                <span class="font-display text-3xl text-navy-900 font-semibold">{{ $tour->price_label ?: 'Custom Quote' }}</span>
                                @if($tour->old_price_label)
                                    <span class="text-xs text-navy-400 line-through ml-1.5">{{ $tour->old_price_label }}</span>
                                @endif
                            </div>
                            <span class="text-xs text-navy-500">per guest</span>
                        </div>

                        {{-- Instant WhatsApp Booking --}}
                        <x-whatsapp-button
                            :message="$waTourMessage"
                            label="Book Instantly on WhatsApp"
                            class="btn btn-wa w-full py-4 mb-4"
                        />

                        <div class="relative my-5 text-center">
                            <span class="bg-white px-3 text-[11px] uppercase tracking-widest text-navy-400 font-bold relative z-10">Or Request Written Quote</span>
                            <div class="absolute inset-x-0 top-1/2 h-px bg-navy-100"></div>
                        </div>

                        <form action="{{ route('tours.enquire', $tour) }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">

                            <div>
                                <label for="enq-name" class="label">Full Name *</label>
                                <input id="enq-name" type="text" name="name" value="{{ old('name') }}" required class="input @error('name') input-error @enderror" placeholder="Your full name">
                                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="enq-email" class="label">Email Address *</label>
                                <input id="enq-email" type="email" name="email" value="{{ old('email') }}" required class="input @error('email') input-error @enderror" placeholder="you@example.com">
                                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="enq-phone" class="label">Phone / WhatsApp Number *</label>
                                <input id="enq-phone" type="tel" name="phone" value="{{ old('phone') }}" required class="input @error('phone') input-error @enderror" placeholder="+234 ...">
                                @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="enq-date" class="label">Preferred Date</label>
                                    <input id="enq-date" type="date" name="travel_date" value="{{ old('travel_date') }}" class="input">
                                </div>
                                <div>
                                    <label for="enq-guests" class="label">Travellers</label>
                                    <input id="enq-guests" type="number" name="travellers" value="{{ old('travellers', 2) }}" min="1" max="200" class="input">
                                </div>
                            </div>

                            <div>
                                <label for="enq-msg" class="label">Special Preferences</label>
                                <textarea id="enq-msg" name="message" rows="3" class="input" placeholder="Room preferences, departure airport, visa assistance needed...">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-royal w-full py-4">
                                <span>Send Booking Enquiry</span>
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </button>
                        </form>

                        <div class="mt-5 pt-4 border-t border-navy-100 text-xs text-navy-500 space-y-1.5">
                            <div class="flex items-center gap-2"><i data-lucide="shield-check" class="w-4 h-4 text-turquoise-600"></i><span>No upfront card charge to enquire</span></div>
                            <div class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4 text-sunset-500"></i><span>Desk: {{ setting('phone_primary') }}</span></div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Similar Recommended Tours --}}
    @if($similarTours->isNotEmpty())
        <section class="section-y bg-navy-50/60">
            <div class="container-x">
                <x-section-heading
                    eyebrow="Continue Exploring"
                    title="Similar Recommended <em>Voyages.</em>"
                />
                <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach($similarTours as $sim)
                        <x-tour-card :tour="$sim" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Fixed Mobile WhatsApp Booking Bar --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-navy-950/95 backdrop-blur-xl border-t border-white/15 px-4 py-3 flex items-center justify-between gap-3 pr-22">
        <div>
            <span class="block text-[10px] uppercase tracking-wider text-gold-300 font-bold">From</span>
            <span class="font-display text-lg text-white font-semibold">{{ $tour->price_label ?: 'Tailored Quote' }}</span>
        </div>
        <x-whatsapp-button :message="$waTourMessage" label="Book on WhatsApp" class="btn btn-wa btn-sm flex-1 max-w-[13.5rem]" />
    </div>
</x-layouts.app>

