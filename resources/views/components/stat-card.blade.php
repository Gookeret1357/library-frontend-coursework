{{--
    Material metric tile for the dashboard.
    <x-stat-card label="Всего книг" value="32" icon="menu_book" color="primary" />
--}}
@props([
    'label' => '',
    'value' => '0',
    'icon' => 'bar_chart',
    'color' => 'primary',
    'hint' => null,
])

@php
    $accent = [
        'primary'  => 'bg-primary-container text-on-primary-container',
        'success'  => 'bg-success-container text-on-success-container',
        'warning'  => 'bg-warning-container text-on-warning-container',
        'error'    => 'bg-error-container text-on-error-container',
        'tertiary' => 'bg-tertiary-container text-on-tertiary-container',
    ];
@endphp

<div class="md-interactive rounded-xl bg-surface p-5 md-elevation-1">
    <div class="flex items-center justify-between">
        <span class="grid h-12 w-12 place-items-center rounded-full {{ $accent[$color] ?? $accent['primary'] }}">
            <span class="material-icons" style="font-size:24px">{{ $icon }}</span>
        </span>
        @if ($hint)
            <span class="text-xs font-medium text-on-surface-variant">{{ $hint }}</span>
        @endif
    </div>
    <p class="mt-4 text-3xl font-bold tracking-tight text-on-surface">{{ $value }}</p>
    <p class="mt-1 text-sm text-on-surface-variant">{{ $label }}</p>
</div>
