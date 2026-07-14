@props([
    'title' => 'No results',
    'description' => 'Try adjusting your filters or create a new record.',
    'icon' => 'bi-inbox',
])

<div class="empty-state">
    <div><i class="bi {{ $icon }}"></i></div>
    <div class="fw-semibold text-dark mb-1">{{ $title }}</div>
    <div class="small">{{ $description }}</div>
    @isset($actions)
        <div class="mt-3">{{ $actions }}</div>
    @endisset
</div>
