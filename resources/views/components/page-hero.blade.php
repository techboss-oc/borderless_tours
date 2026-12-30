@props([
    'title' => '',
    'eyebrow' => null,
    'subtitle' => null,
    'image' => null,
    'breadcrumbs' => [],
    'compact' => false,
])
<section data-hero class="relative isolate overflow-hidden bg-navy-950 text-white {{ $compact ? 'pt-36 pb-16 lg:pt-44 lg:pb-20' : 'pt-40 pb-20 lg:pt-52 lg:pb-28' }}">
    <div class="absolute inset-0 -z-10" data-parallax="10">
        <x-media :path="$image" :alt="strip_tags($title)" :eager="true" sizes="100vw" class="w-full h-[118%] object-cover opacity-50" />
    </div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950 via-navy-950/80 to-navy-950/45"></div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-navy-950 via-transparent to-navy-950/60"></div>

    <div class="container-x relative">
        @if(!empty($breadcrumbs))
            <x-breadcrumbs :items="$breadcrumbs" class="mb-6" />
        @endif

        <div class="max-w-3xl">
            @if($eyebrow)
                <div class="eyebrow eyebrow-light mb-4" data-reveal>{{ $eyebrow }}</div>
            @endif
            <h1 class="display display-light text-4xl sm:text-5xl lg:text-[4.1rem] text-white leading-[1.02]" data-split>
                {!! $title !!}
            </h1>
            @if($subtitle)
                <p class="mt-5 text-base sm:text-lg lg:text-xl text-navy-100/85 leading-relaxed max-w-2xl" data-reveal data-delay="0.12">
                    {{ $subtitle }}
                </p>
            @endif
            @if($slot->isNotEmpty())
                <div class="mt-8 flex flex-wrap items-center gap-3.5" data-reveal data-delay="0.2">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </div>
</section>

