{{--
    Material Design button. Renders <a> when :href is given, otherwise <button>.
    Props:
      variant = filled | tonal | outlined | text | danger
      size    = sm | md | lg
      icon    = название Material-иконки (необязательно, ставится слева)
--}}
@props([
    'variant' => 'filled',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
])

@php
    $base = 'md-ripple md-state inline-flex items-center justify-center gap-2 rounded-full font-medium tracking-wide '
          . 'transition select-none focus:outline-none focus-visible:ring-2 focus-visible:ring-primary '
          . 'focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none';

    $sizes = [
        'sm' => 'px-4 py-2 text-sm',
        'md' => 'px-6 py-2.5 text-sm',
        'lg' => 'px-8 py-3 text-base',
    ];

    $variants = [
        'filled'   => 'bg-primary text-on-primary md-elevation-1 hover:md-elevation-2',
        'tonal'    => 'bg-secondary-container text-on-secondary-container',
        'outlined' => 'border border-outline text-primary',
        'text'     => 'text-primary',
        'danger'   => 'bg-error text-on-error md-elevation-1',
    ];

    $classes = $base . ' '
        . ($sizes[$size] ?? $sizes['md']) . ' '
        . ($variants[$variant] ?? $variants['filled']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<span class="material-icons" style="font-size:18px">{{ $icon }}</span>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<span class="material-icons" style="font-size:18px">{{ $icon }}</span>@endif
        {{ $slot }}
    </button>
@endif
