@props([
    'content' => null,
    'invert' => false,
])
<div {{ $attributes->merge(['class' => 'prose-bpt'.($invert ? ' prose-invert-bpt' : '')]) }}>
    {!! md($content) !!}
</div>

