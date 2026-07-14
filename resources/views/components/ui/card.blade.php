@props([
    'title' => null,
    'subtitle' => null,
    'padding' => true,
    'class' => '',
])

@php
    $base = 'ui-card';
    if (! $padding) {
        $base .= ' p-0';
    }
    if ($class !== '') {
        $base .= ' '.$class;
    }
@endphp

<div {{ $attributes->merge(['class' => $base]) }}>
    @if($title || isset($actions))
        <div class="ui-card-header {{ $padding ? '' : 'px-4 pt-4 mb-0' }}">
            <div>
                @if($title)
                    <h2 class="ui-card-title">{{ $title }}</h2>
                @endif
                @if($subtitle)
                    <p class="ui-card-subtitle">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="d-flex flex-wrap gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</div>
