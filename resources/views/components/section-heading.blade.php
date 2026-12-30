@props([
    'eyebrow' => null,
    'title' => '',
    'subtitle' => null,
    'align' => 'left', // left | center
    'light' => false,
    'eyebrowTone' => null, // light | turq | default
])
@php
    $centered = $align === 'center';
    $ebClass = match ($eyebrowTone ?? ($light ? 'light' : 'default')) {
        'light' => 'eyebrow eyebrow-light',
        'turq' => 'eyebrow eyebrow-turq',
        default => 'eyebrow',
    };
@endphp
<div {{ $attributes->merge(['class' => $centered ? 'max-w-3xl mx-auto text-center' : 'max-w-3xl']) }}>
    @if($eyebrow)
        <div class="{{ $ebClass }} {{ $centered ? 'justify-center' : '' }} mb-4" data-reveal>{{ $eyebrow }}</div>
    @endif
    <h2 class="display {{ $light ? 'text-white display-light' : 'text-navy-900' }} text-3xl sm:text-4xl lg:text-[3.35rem] leading-[1.04]" data-split>
        {!! $title !!}
    </h2>
    @if($subtitle)
        <p class="mt-5 text-base sm:text-lg leading-relaxed {{ $light ? 'text-navy-100/85' : 'text-navy-600' }}" data-reveal>
            {{ $subtitle }}
        </p>
    @endif
    @if($slot->isNotEmpty())
        <div class="mt-6" data-reveal>{{ $slot }}</div>
    @endif
</div>

