@props(['order'])
@php
    $group = $order->status_group;
    $classes = [
        'completed' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-700',
        'pending'   => 'bg-amber-100 text-amber-800',
    ][$group];
@endphp
<span class="px-2 py-1 rounded-full text-xs {{ $classes }}">{{ ucfirst($group) }}</span>