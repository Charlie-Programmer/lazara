@props(['order'])
@php
    $classes = [
        'new'       => 'bg-stone-200 text-stone-700',
        'preparing' => 'bg-amber-100 text-amber-800',
        'ready'     => 'bg-green-100 text-green-800',
        'completed' => 'bg-emerald-100 text-emerald-800',
        'cancelled' => 'bg-red-100 text-red-700',
    ][$order->status] ?? 'bg-gray-100 text-gray-700';
@endphp
<span class="px-2 py-1 rounded-full text-xs whitespace-nowrap {{ $classes }}">{{ $order->status_label }}</span>