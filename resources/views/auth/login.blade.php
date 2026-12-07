<x-auth-layout title="Log In">
    <h2 class="text-2xl font-bold">Welcome back</h2>
    <p class="text-sm text-gray-500 mt-1">Log in to your account to continue.</p>

    @if (session('status'))
        <div class="mt-4 bg-green-50 text-green-800 text-sm px-3 py-2 rounded-lg">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4 text-sm" x-data="{ show: false }">
        @csrf

        <div>
            <label for="login" class="text-xs text-gray-600">Username or Email</label>
            <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                   placeholder="Enter your username or email"
                   class="w-full border rounded-lg px-3 py-2 bg-white mt-1">
            @error('login') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="text-xs text-gray-600">Password</label>
            <div class="relative mt-1">
                <input id="password" name="password" :type="show ? 'text' : 'password'" required
                       placeholder="Enter your password"
                       class="w-full border rounded-lg px-3 py-2 pr-14 bg-white">
                <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-brand"
                        x-text="show ? 'Hide' : 'Show'"></button>
            </div>
            @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded border-gray-300 accent-[#B04A21]"> Remember me
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-brand font-semibold">Forgot password?</a>
            @endif
        </div>

        <button class="w-full bg-brand hover:bg-brand-dark text-white font-medium py-2.5 rounded-lg">Log In</button>
    </form>

    @if (Route::has('register'))
        <p class="text-center text-xs text-gray-600 mt-6">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-brand font-semibold">Sign up</a>
        </p>
    @endif
</x-auth-layout>