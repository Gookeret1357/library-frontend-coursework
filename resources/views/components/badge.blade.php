{{--
    Material chip-style status label.
    <x-badge color="success" icon="check_circle">Доступна</x-badge>
    color = neutral | primary | success | warning | error | tertiary
--}}
@props([
    'color' => 'neutral',
    'icon' => null,
])

@php
    $map = [
        'neutral'   => 'bg-surface-container-high text-on-surface-variant',
        'primary'   => 'bg-primary-container text-on-primary-container',
        'success'   => 'bg-success-container text-on-success-container',
        'warning'   => 'bg-warning-container text-on-warning-container',
        'error'     => 'bg-error-container text-on-error-container',
        'tertiary'  => 'bg-tertiary-container text-on-tertiary-container',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-medium ' . ($map[$color] ?? $map['neutral']),
]) }}>
    @if ($icon)<span class="material-icons" style="font-size:14px">{{ $icon }}</span>@endif
    {{ $slot }}
</span>
