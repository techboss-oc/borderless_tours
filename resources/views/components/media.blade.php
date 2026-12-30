@props([
    'path' => null,
    'alt' => '',
    'class' => 'w-full h-full object-cover',
    'sizes' => '(min-width: 1280px) 33vw, (min-width: 768px) 50vw, 100vw',
    'eager' => false,
    'fallback' => null,
])
@php
    $src = media_url($path, $fallback);
    $srcset = media_srcset($path);
@endphp
<img
    src="{{ $src }}"
    @if($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
    alt="{{ $alt }}"
    data-fallback="{{ media_url(null) }}"
    onerror="if(this.hasAttribute('srcset')){this.removeAttribute('srcset');}else if(this.dataset.fallback&&this.src!==this.dataset.fallback){this.onerror=null;this.src=this.dataset.fallback;}"
    loading="{{ $eager ? 'eager' : 'lazy' }}"
    decoding="{{ $eager ? 'sync' : 'async' }}"
    @if($eager) fetchpriority="high" @endif
    {{ $attributes->merge(['class' => $class]) }}
>

