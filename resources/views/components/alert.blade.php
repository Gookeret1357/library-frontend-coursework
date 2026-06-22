{{--
    Material banner. <x-alert type="success">Готово!</x-alert>
    type = success | error | warning | info
--}}
@props(['type' => 'info'])

@php
    $map = [
        'success' => ['bg-success-container text-on-success-container', 'check_circle'],
        'error'   => ['bg-error-container text-on-error-container', 'error'],
        'warning' => ['bg-warning-container text-on-warning-container', 'warning'],
        'info'    => ['bg-secondary-container text-on-secondary-container', 'info'],
    ];
    [$wrap, $icon] = $map[$type] ?? $map['info'];
@endphp

<div role="alert" {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-xl px-4 py-3 text-sm ' . $wrap]) }}>
    <span class="material-icons" style="font-size:20px">{{ $icon }}</span>
    <div class="leading-relaxed">{{ $slot }}</div>
</div>
