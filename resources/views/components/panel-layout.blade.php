@props(['title', 'subtitle' => null])

@php
    $role = auth()->user()->role;

    $links = $role === 'admin'
        ? [
            ['Dashboard',     'admin.dashboard',        'admin'],
            ['Products',      'admin.products.index',   'admin/products*'],
            ['Inventory',     'admin.inventory',        'admin/inventory*'],
            ['Transactions',  'admin.transactions',     'admin/transactions*'],
            ['Sales Reports', 'admin.reports',          'admin/reports*'],
            ['Staff',         'admin.staff.index',      'admin/staff*'],
            ['Categories', 'admin.categories.index', 'admin/categories*'],
        ]
        : [
            ['Dashboard', 'staff.dashboard', 'staff'],
            ['Orders',    'staff.orders',    'staff/orders*'],
            ['Inventory', 'staff.inventory', 'staff/inventory*'],
            ['Products',  'staff.products',  'staff/products*'],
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
<body class="font-sans bg-cream text-espresso antialiased">
<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-60 bg-espresso text-white flex flex-col fixed inset-y-0">
        <div class="p-5 flex items-center gap-3">
            <x-logo-mark />
            <div>
                <div class="font-semibold leading-tight">Lazara</div>
            </div>
        </div>

        <div class="px-5 text-[10px] tracking-widest text-white/40 mt-4 mb-2">MENU</div>
        <nav class="px-3 space-y-1 flex-1">
            @foreach ($links as [$label, $route, $pattern])
                <a href="{{ route($route) }}"
                   class="block px-3 py-2 rounded-lg text-sm
                   {{ request()->is($pattern) ? 'bg-brand text-white font-medium' : 'text-white/70 hover:bg-white/10' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        {{-- user + logout --}}
        <div class="p-4 border-t border-white/10 flex items-center gap-3"
             x-data="{ confirm: false }">
            <div class="w-9 h-9 rounded-full bg-cream text-espresso grid place-items-center text-xs font-semibold">
                {{ strtoupper(substr(auth()->user()->first_name, 0, 1) . substr(auth()->user()->last_name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-medium truncate">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                <div class="text-xs text-white/50 capitalize">{{ $role }}</div>
            </div>
            <button @click="confirm = true" class="text-white/60 hover:text-white" title="Log out">⎋</button>

            {{-- Log out popup --}}
            <div x-show="confirm" x-cloak class="fixed inset-0 z-50 grid place-items-center bg-black/40">
                <div @click.outside="confirm = false" class="bg-white text-espresso rounded-xl p-6 w-96 shadow-xl">
                    <h3 class="font-semibold text-lg">Log out?</h3>
                    <p class="text-sm text-gray-500 mt-1">You'll need to log in again to access your account.</p>
                    <div class="flex justify-end gap-2 mt-5">
                        <button @click="confirm = false" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="px-4 py-2 text-sm bg-brand text-white rounded-lg">Log out</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="flex-1 ml-60">
        <header class="bg-white/70 border-b border-black/5 px-8 py-5 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ $title }}</h1>
            </div>
            <div>{{ $actions ?? '' }}</div>
        </header>

        <div class="p-8">
            {{ $slot }}
        </div>
    </main>
</div>
</body>
</html>