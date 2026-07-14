@props([
    'label',
    'value',
    'meta' => null,
    'icon' => 'bi-graph-up',
])

<div class="stat-card">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <div class="stat-label">{{ $label }}</div>
            <div class="stat-value">{{ $value }}</div>
            @if($meta)
                <div class="stat-meta">{{ $meta }}</div>
            @endif
        </div>
        <span class="stat-icon"><i class="bi {{ $icon }}"></i></span>
    </div>
</div>
