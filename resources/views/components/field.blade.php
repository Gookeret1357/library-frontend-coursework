{{--
    Material outlined text field = <label> + <input> + help + JS error slot.
    <x-field name="email" type="email" label="E-mail" required placeholder="ivan@mail.ru" />
--}}
@props([
    'label' => null,
    'name',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'help' => null,
    'id' => null,
])

@php
    $id = $id ?? $name;
@endphp

<div>
    @if ($label)
        <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-on-surface-variant">
            {{ $label }}
            @if ($required)<span class="text-error" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $value }}"
        @if ($required) required @endif
        {{ $attributes->merge([
            'class' => 'block w-full rounded-lg border border-outline bg-surface px-4 py-3 text-sm text-on-surface '
                     . 'placeholder:text-on-surface-variant/60 focus:border-primary focus:outline-none '
                     . 'focus:ring-1 focus:ring-primary transition',
        ]) }}
    />

    @if ($help)
        <p class="mt-1.5 text-xs text-on-surface-variant">{{ $help }}</p>
    @endif

    <p data-error-for="{{ $name }}" class="mt-1.5 hidden text-xs text-error"></p>
</div>
