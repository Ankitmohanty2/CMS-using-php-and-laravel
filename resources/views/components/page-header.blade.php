@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'd-flex flex-wrap align-items-center justify-content-between gap-2 mb-3']) }}>
    <div>
        <h2 class="h4 mb-0 fw-semibold">{{ $title }}</h2>
        @if($subtitle)
            <p class="text-muted small mb-0">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="d-flex flex-wrap gap-2">{{ $actions }}</div>
    @endisset
</div>
