@props(['order'])
@php
    [$label, $class] = match ($order->status) {
        'new', 'preparing' => ['Processing',       'bg-amber-100 text-amber-800'],
        'ready'            => ['Ready for pickup', 'bg-green-100 text-green-800'],
        'completed'        => ['Completed',        'bg-emerald-100 text-emerald-800'],
        'cancelled'        => ['Cancelled',        'bg-red-100 text-red-700'],
        default            => [ucfirst($order->status), 'bg-gray-100 text-gray-700'],
    };
@endphp
<span class="px-2 py-1 rounded-full text-xs whitespace-nowrap {{ $class }}">{{ $label }}</span>