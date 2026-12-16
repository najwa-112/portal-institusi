@props([
    'variant' => 'status',
])

@php
    $variants = [
        'status' => 'bg-accent-container text-on-accent-container',
        'accent' => 'bg-accent text-on-accent',
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'primary' => 'bg-primary-container text-on-primary-container',
        'secondary' => 'bg-secondary-container text-on-secondary-container',
    ];

    $classes = $variants[$variant] ?? $variants['status'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-label-md $classes"]) }}>
    {{ $slot }}
</span>
