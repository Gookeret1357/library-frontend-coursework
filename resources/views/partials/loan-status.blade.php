{{--
    Status badge for a loan. Overdue = status overdue OR active & past due date.
    Expects: $loan
--}}
@php
    $isReturned = $loan->status === 'returned';
    $isOverdue = $loan->status === 'overdue'
        || ($loan->status === 'active' && $loan->due_date && $loan->due_date->isPast());
@endphp

@if ($isReturned)
    <x-badge color="success" icon="check_circle">Возвращена</x-badge>
@elseif ($isOverdue)
    <x-badge color="error" icon="error">Просрочена</x-badge>
@else
    <x-badge color="warning" icon="schedule">Активна</x-badge>
@endif
