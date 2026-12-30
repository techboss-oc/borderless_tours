@props([
    'message' => null,
    'label' => 'Book via WhatsApp',
    'class' => 'btn btn-wa',
    'icon' => true,
])
<a
    href="{{ wa()->link($message) }}"
    target="_blank"
    rel="noopener noreferrer"
    data-no-transition
    {{ $attributes->merge(['class' => $class]) }}
>
    @if($icon)
        <i data-lucide="message-circle" class="w-4 h-4"></i>
    @endif
    <span>{{ $label }}</span>
</a>

