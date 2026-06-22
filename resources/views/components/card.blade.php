{{--
    Material card. variant = elevated | filled | outlined
    Add padding where you use it: <x-card class="p-6"> ... </x-card>
--}}
@props(['variant' => 'elevated'])

@php
    $variants = [
        'elevated' => 'bg-surface md-elevation-1',
        'filled'   => 'bg-surface-container-high',
        'outlined' => 'bg-surface border border-outline-variant',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl ' . ($variants[$variant] ?? $variants['elevated'])]) }}>
    {{ $slot }}
</div>
