{{--
    Material Icon. Usage:
      <x-icon name="search" />
      <x-icon name="menu_book" size="20" class="text-primary" />
--}}
@props([
    'name',
    'size' => 24,
])

<span {{ $attributes->merge(['class' => 'material-icons']) }}
      style="font-size: {{ $size }}px"
      aria-hidden="true">{{ $name }}</span>
