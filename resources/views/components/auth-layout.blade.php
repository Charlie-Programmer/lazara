<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Welcome' }} - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-espresso">
<div class="min-h-screen grid lg:grid-cols-2">

    {{-- LEFT: brand panel (hidden on small screens) --}}
<div class="hidden lg:flex bg-brand text-white flex-col p-10">

    {{-- Logo at the top --}}
    <div class="flex items-center gap-3">
        <x-logo-mark />
        <span class="font-semibold">Lazara</span>
    </div>

    {{-- Centered tagline --}}
    <div class="flex-1 flex flex-col items-center justify-center text-center">

        <h1 class="text-6xl font-bold leading-tight font-serif">
            Everything You Need,<br>
            All in One Store
        </h1>

        <p class="text-base mt-4 font-light"
        style="font-family: 'Nunito Sans', sans-serif;">
            Your everyday essentials, just a few clicks away.
        </p>

    </div>


</div>

    {{-- RIGHT: form --}}
    <div class="bg-cream flex items-center justify-center p-8">
        <div class="w-full max-w-sm">
            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>