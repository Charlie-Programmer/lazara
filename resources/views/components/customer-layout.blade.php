@props(['title' => 'Shop'])

@php
    $user      = auth()->user();
    $cartCount = (int) $user->cartItems()->sum('quantity');
    $links = [
        ['Dashboard',       'customer.dashboard'],
        ['Browse Products', 'customer.shop'],
        ['Shopping Cart',   'customer.cart'],
        ['Checkout',        'customer.checkout'],
        ['Order History',   'customer.orders'],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-cream text-espresso antialiased min-h-screen">

{{-- NAVBAR --}}
<header class="bg-white border-b border-black/5 sticky top-0 z-40" x-data="{ logout: false }">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center gap-4">

        {{-- Brand --}}
        <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 shrink-0">
            <x-logo-mark />
            <span class="font-semibold text-base leading-none whitespace-nowrap">Lazara</span>
        </a>

        {{-- Links --}}
        <nav class="flex items-center gap-2 text-sm whitespace-nowrap">
            @foreach ($links as [$label, $route])
                <a href="{{ route($route) }}"
                class="px-3 py-2 rounded-lg leading-none {{ request()->routeIs($route.'*') ? 'bg-brand-soft text-brand font-medium' : 'text-gray-600 hover:text-espresso' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        {{-- Right side --}}
        <div class="ml-auto flex items-center gap-3 shrink-0">
            <form method="GET" action="{{ route('customer.shop') }}" class="hidden md:block">
                <input name="search" value="{{ request('search') }}" placeholder="Search products..."
                       class="border rounded-lg px-3 py-2 text-sm w-48 xl:w-60 bg-white">
            </form>

            <a href="{{ route('customer.cart') }}" title="Cart"
               class="relative border rounded-lg w-10 h-10 grid place-items-center hover:bg-cream">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 4h2l2.4 11.2a1 1 0 001 .8h8.9a1 1 0 001-.8L20 8H6.2M9 20.5h.01M17 20.5h.01"/>
                </svg>
                @if ($cartCount > 0)
                    <span class="absolute -top-2 -right-2 bg-brand text-white text-[10px] rounded-full min-w-[18px] h-[18px] grid place-items-center px-1">{{ $cartCount }}</span>
                @endif
            </a>

            <div class="w-10 h-10 rounded-full bg-cream text-espresso grid place-items-center text-xs font-semibold border">
                {{ strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)) }}
            </div>

            <button @click="logout = true" title="Log out"
                    class="border rounded-lg w-10 h-10 grid place-items-center hover:bg-cream">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 12H4m0 0l3-3m-3 3l3 3M10 5V4a1 1 0 011-1h7a1 1 0 011 1v16a1 1 0 01-1 1h-7a1 1 0 01-1-1v-1"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Log out popup (keep your existing one here, unchanged) --}}
    <div x-show="logout" x-cloak @click.self="logout = false" @keydown.escape.window="logout = false"
         class="fixed inset-0 z-50 grid place-items-center bg-black/40">
        <div class="bg-white rounded-xl p-6 w-96 shadow-xl">
            <h3 class="font-semibold text-lg">Log out?</h3>
            <p class="text-sm text-gray-500 mt-1">You'll need to log in again to access your account.</p>
            <div class="flex justify-end gap-2 mt-5">
                <button type="button" @click="logout = false" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-4 py-2 text-sm bg-brand text-white rounded-lg">Log out</button>
                </form>
            </div>
        </div>
    </div>
</header>

{{-- "Added to cart" toast --}}
@if (session('toast'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4500)" x-show="show" x-transition
         class="fixed top-20 right-6 z-50 bg-espresso text-white rounded-lg shadow-xl px-4 py-3 flex items-center gap-4 text-sm">
        <div>
            <div class="font-semibold">{{ session('toast')['title'] }}</div>
            <div class="text-xs text-white/70">{{ session('toast')['body'] }}</div>
        </div>
        @if (! empty(session('toast')['link']))
            <a href="{{ session('toast')['link'] }}" class="text-orange-200 text-xs font-medium">View cart</a>
        @endif
        <button @click="show = false" class="text-white/60">✕</button>
    </div>
@endif

<main class="max-w-6xl mx-auto px-6 py-8">
    @error('cart')
        <div class="mb-4 bg-red-50 text-red-800 text-sm px-4 py-3 rounded-lg">{{ $message }}</div>
    @enderror

    {{ $slot }}
</main>

</body>
</html>