@props([
    'variant' => 'primary',
    'size' => null,
    'type' => 'button',
    'href' => null,
    'icon' => null,
])

@php
    $classes = match ($variant) {
        'secondary' => 'btn btn-outline-secondary',
        'danger' => 'btn btn-danger',
        'ghost' => 'btn btn-light',
        'accent' => 'btn btn-info',
        default => 'btn btn-primary',
    };

    if ($size === 'sm') {
        $classes .= ' btn-sm';
    }
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)<i class="bi {{ $icon }} me-1"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)<i class="bi {{ $icon }} me-1"></i>@endif
        {{ $slot }}
    </button>
@endif
