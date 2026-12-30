@props(['tour', 'mobileCarousel' => false])
@php
    $destName = $tour->destination?->name ?: $tour->country;
    $catName = $tour->category?->name;
@endphp
<article
    data-tour
    data-destination="{{ $tour->destination?->slug }}"
    data-category="{{ $tour->category?->slug }}"
    data-price="{{ (float) ($tour->current_price ?? 0) }}"
    data-reveal
    class="group relative flex flex-col rounded-[1.75rem] bg-white border border-navy-100/80 overflow-hidden shadow-[0_18px_50px_-26px_rgba(6,13,32,0.28)] hover:shadow-[0_28px_70px_-24px_rgba(31,77,224,0.28)] hover:-translate-y-1.5 transition-all duration-500 {{ $mobileCarousel ? 'w-[84vw] max-w-[21rem] sm:w-[calc(50%-0.75rem)] sm:max-w-none lg:w-[calc(33.333%-1.17rem)] shrink-0 snap-start' : '' }}"
>
    {{-- Image header --}}
    <a href="{{ route('tours.show', $tour) }}" class="relative aspect-[16/11] overflow-hidden block bg-navy-900">
        <x-media
            :path="$tour->featured_image"
            :alt="$tour->title"
            sizes="(min-width: 1280px) 380px, (min-width: 768px) 48vw, 94vw"
            class="w-full h-full object-cover zoom-img"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/80 via-navy-950/15 to-transparent"></div>

        {{-- Top Badges --}}
        <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-1.5">
                @if($tour->is_featured)
                    <span class="chip bg-sunset-500 text-white shadow-lg">
                        <i data-lucide="sparkles" class="w-3 h-3"></i>
                        Featured
                    </span>
                @endif
                @if($catName)
                    <span class="chip bg-navy-950/75 text-gold-200 backdrop-blur-md border border-white/15">
                        {{ $catName }}
                    </span>
                @endif
            </div>
            @if($tour->has_discount)
                <span class="chip bg-turquoise-400 text-navy-950">Special Offer</span>
            @endif
        </div>

        {{-- Bottom Meta Overlay --}}
        <div class="absolute bottom-3.5 left-4 right-4 flex items-center justify-between gap-3 text-xs text-white/95">
            @if($destName)
                <span class="inline-flex items-center gap-1.5 font-semibold truncate">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-gold-300 shrink-0"></i>
                    <span class="truncate">{{ $destName }}</span>
                </span>
            @endif
            @if($tour->duration_label)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/15 backdrop-blur-md shrink-0">
                    <i data-lucide="clock" class="w-3 h-3 text-turquoise-300"></i>
                    <span>{{ $tour->duration_label }}</span>
                </span>
            @endif
        </div>
    </a>

    {{-- Body --}}
    <div class="flex-1 flex flex-col p-6 sm:p-7">
        <h3 class="font-display text-xl sm:text-[1.35rem] text-navy-900 leading-snug group-hover:text-royal-600 transition-colors">
            <a href="{{ route('tours.show', $tour) }}">{{ $tour->title }}</a>
        </h3>

        @if($tour->short_description)
            <p class="mt-2.5 text-sm text-navy-600 leading-relaxed line-clamp-2">
                {{ $tour->short_description }}
            </p>
        @endif

        {{-- Price & CTA Footer --}}
        <div class="mt-auto pt-5">
            <div class="pt-4 border-t border-navy-100 flex items-end justify-between gap-3">
                <div>
                    <span class="block text-[11px] uppercase tracking-wider text-navy-400 font-bold">Starting From</span>
                    @if($tour->price_label)
                        <div class="flex items-baseline gap-2">
                            <span class="font-display text-2xl text-navy-900 font-semibold">{{ $tour->price_label }}</span>
                            @if($tour->old_price_label)
                                <span class="text-xs text-navy-400 line-through">{{ $tour->old_price_label }}</span>
                            @endif
                        </div>
                    @else
                        <span class="font-display text-lg text-navy-800">Tailored Quote</span>
                    @endif
                </div>
                <span class="text-[11px] text-navy-400 font-medium">per person</span>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5">
                <a href="{{ route('tours.show', $tour) }}" class="btn btn-navy btn-sm w-full">
                    <span>View Details</span>
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 arrow"></i>
                </a>
                <x-whatsapp-button
                    :message="wa()->tour($tour)"
                    label="WhatsApp"
                    class="btn btn-wa btn-sm w-full"
                />
            </div>
        </div>
    </div>
</article>

