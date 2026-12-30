@props([
    'destination',
    'tall' => false,
])
@php
    $toursCount = $destination->tours_count ?? $destination->published_tours_count ?? null;
@endphp
<a
    href="{{ route('destinations.show', $destination) }}"
    data-reveal
    class="group relative overflow-hidden rounded-[1.85rem] block bg-navy-950 {{ $tall ? 'aspect-[4/5] sm:aspect-[3/4]' : 'aspect-[4/3]' }} shadow-xl"
>
    <x-media
        :path="$destination->image"
        :alt="$destination->name"
        sizes="(min-width: 1280px) 380px, (min-width: 768px) 48vw, 94vw"
        class="w-full h-full object-cover zoom-img"
    />
    <div class="absolute inset-0 bg-gradient-to-t from-navy-950/95 via-navy-950/30 to-navy-950/10 group-hover:via-navy-950/45 transition-colors duration-500"></div>

    <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
        @if($destination->country)
            <span class="chip bg-white/15 backdrop-blur-md text-white border border-white/20">
                <i data-lucide="map-pin" class="w-3 h-3 text-gold-300"></i>
                {{ $destination->country }}
            </span>
        @else
            <span></span>
        @endif

        @if($toursCount !== null)
            <span class="chip bg-navy-950/75 text-turquoise-300 border border-white/15 backdrop-blur-md">
                {{ $toursCount }} {{ \Illuminate\Support\Str::plural('Tour', $toursCount) }}
            </span>
        @endif
    </div>

    <div class="absolute inset-x-5 bottom-5 sm:inset-x-6 sm:bottom-6">
        @if($destination->region)
            <div class="text-[11px] uppercase tracking-[0.24em] text-gold-300 font-bold mb-1">{{ $destination->region->name }}</div>
        @endif
        <div class="flex items-end justify-between gap-3">
            <div>
                <h3 class="font-display text-2xl sm:text-3xl text-white leading-tight">{{ $destination->name }}</h3>
                @if($destination->tagline || $destination->short_description)
                    <p class="text-xs sm:text-sm text-navy-100/85 mt-1.5 line-clamp-2">
                        {{ $destination->tagline ?: $destination->short_description }}
                    </p>
                @endif
            </div>
            <span class="w-11 h-11 rounded-full bg-white/15 group-hover:bg-sunset-500 text-white grid place-items-center shrink-0 border border-white/20 transition-all duration-300 group-hover:scale-105">
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </span>
        </div>
    </div>
</a>

