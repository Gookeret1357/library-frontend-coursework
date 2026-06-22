{{--
    Material navigation item with active (pill) state.
    <x-nav-link :href="route('catalog')" :active="request()->routeIs('catalog')" icon="menu_book">Каталог</x-nav-link>
--}}
@props([
    'href' => '#',
    'active' => false,
    'block' => false,
    'icon' => null,
])

@php
    $base = 'md-ripple md-state inline-flex items-center gap-2 rounded-full font-medium transition '
          . ($block ? 'w-full px-4 py-2.5 text-base' : 'px-4 py-2 text-sm');

    $state = $active
        ? 'bg-secondary-container text-on-secondary-container'
        : 'text-on-surface-variant hover:text-on-surface';
@endphp

<a href="{{ $href }}"
   @if ($active) aria-current="page" @endif
   {{ $attributes->merge(['class' => "$base $state"]) }}>
    @if ($icon)<span class="material-icons" style="font-size:20px">{{ $icon }}</span>@endif
    {{ $slot }}
</a>
