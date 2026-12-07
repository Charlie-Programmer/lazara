
@props(['data' => []])

@php
    $max = collect($data)->max('total') ?? 0;
    $max = max((float) $max, 0);
@endphp

<div class="flex items-end gap-3">
    @foreach ($data as $row)
        @php
            $total = (float) ($row['total'] ?? 0);
            $pct = $max > 0 ? max(($total / $max) * 100, 2) : 2;
            $isMax = $max > 0 && $total == $max;
        @endphp

        <div class="flex-1 flex flex-col items-center gap-2"
             title="₱ {{ number_format($total, 2) }}">

            <div class="h-44 w-full flex items-end">
                <div
                    class="w-full rounded-md {{ $isMax ? 'bg-brand' : 'bg-brand/60' }}"
                    @style(['height: ' . $pct . '%'])
                >
                </div>
            </div>

            <span class="text-xs text-gray-500">
                {{ $row['label'] ?? '' }}
            </span>
        </div>
    @endforeach
</div>
