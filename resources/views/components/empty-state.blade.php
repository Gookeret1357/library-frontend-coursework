{{--
    Placeholder for empty lists.
    <x-empty-state icon="search_off" title="Ничего не найдено" message="Измените запрос." />
    icon = название Material-иконки
--}}
@props([
    'icon' => 'inbox',
    'title' => 'Пусто',
    'message' => null,
])

<div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-outline-variant bg-surface-container-low px-6 py-16 text-center">
    <span class="material-icons text-on-surface-variant" style="font-size:48px">{{ $icon }}</span>
    <h3 class="mt-4 text-base font-medium text-on-surface">{{ $title }}</h3>
    @if ($message)
        <p class="mt-1 max-w-sm text-sm text-on-surface-variant">{{ $message }}</p>
    @endif
    @if (isset($action))
        <div class="mt-5">{{ $action }}</div>
    @endif
</div>
