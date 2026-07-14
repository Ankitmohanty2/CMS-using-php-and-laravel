@props([
    'status' => 'secondary',
    'label' => null,
])

@php
    $map = [
        'active' => 'success',
        'inactive' => 'secondary',
        'prospect' => 'warning',
        'new' => 'primary',
        'contacted' => 'info',
        'qualified' => 'primary',
        'proposal' => 'warning',
        'negotiation' => 'warning',
        'won' => 'success',
        'lost' => 'danger',
        'pending' => 'warning',
        'in_progress' => 'primary',
        'completed' => 'success',
        'cancelled' => 'secondary',
        'scheduled' => 'primary',
        'low' => 'secondary',
        'medium' => 'primary',
        'high' => 'warning',
        'urgent' => 'danger',
    ];

    $tone = $map[strtolower((string) $status)] ?? 'secondary';
    $text = $label ?? str_replace('_', ' ', ucfirst((string) $status));
@endphp

<span {{ $attributes->merge(['class' => 'badge badge-soft-'.$tone]) }}>{{ $text }}</span>
