@props(['label', 'value', 'sub' => null])

<div class="bg-white rounded-xl border border-black/5 p-5">
    <div class="text-xs text-gray-500">{{ $label }}</div>
    <div class="text-2xl font-bold mt-1">{{ $value }}</div>
    @if ($sub)<div class="text-xs text-gray-500 mt-1">{{ $sub }}</div>@endif
</div>