{{--
    Page title block with optional actions slot.
    <x-page-header title="Каталог" subtitle="...">
        <x-slot:actions><x-button>Добавить</x-button></x-slot:actions>
    </x-page-header>
--}}
@props([
    'title',
    'subtitle' => null,
])

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-on-surface sm:text-3xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-on-surface-variant">{{ $subtitle }}</p>
        @endif
    </div>

    @if (isset($actions))
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endif
</div>
