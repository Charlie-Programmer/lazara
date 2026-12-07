@props(['size' => 'w-9 h-9'])

<div class="{{ $size }} rounded-lg bg-white ring-1 ring-black/5 grid place-items-center overflow-hidden shrink-0">
    <img src="{{ asset('images/logo.png') }}" alt="Lazara" class="w-4/5 h-4/5 object-contain">
</div>