@props(['status' => 'secondary', 'label' => null])

<x-ui.badge :status="$status" :label="$label" {{ $attributes }} />
