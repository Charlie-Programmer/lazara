<x-auth-layout title="Forgot Password">

    <div class="w-11 h-11 rounded-xl bg-brand-soft text-brand grid place-items-center mb-4">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
        </svg>
    </div>

    <h2 class="text-2xl font-bold">Forgot your password?</h2>
    <p class="text-sm text-gray-500 mt-1">
        Enter the email linked to your account and we'll send you a link to reset your password.
    </p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4 text-sm">
        @csrf

        <div>
            <label for="email" class="text-xs text-gray-600">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   placeholder="you@example.com"
                   class="w-full border rounded-lg px-3 py-2 bg-white mt-1">
            @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <button class="w-full bg-brand hover:bg-brand-dark text-white font-medium py-2.5 rounded-lg">
            Send Reset Link
        </button>
    </form>

    <div class="text-center mt-5">
        <a href="{{ route('login') }}" class="text-xs font-semibold text-brand">← Back to Log In</a>
    </div>

    <hr class="my-5 border-black/10">

    <p class="text-xs text-gray-500">Staff account? Ask your store admin to reset your password.</p>

    {{-- "Check your email" popup --}}
    @if (session('status'))
        <div x-data="{ show: true }" x-show="show" x-cloak
             class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <div class="bg-white rounded-xl p-6 w-96 shadow-xl text-center relative">
                <button type="button" @click="show = false" class="absolute top-3 right-4 text-gray-400">✕</button>

                <div class="w-11 h-11 rounded-full bg-brand-soft text-brand grid place-items-center mx-auto">✉</div>
                <h3 class="font-semibold text-lg mt-3">Check your email</h3>
                <p class="text-sm text-gray-500 mt-1">
                    We sent a password reset link to
                    <strong class="text-espresso">{{ session('reset_email') ?? 'your email' }}</strong>.
                    The link expires in 30 minutes.
                </p>

                <a href="{{ route('login') }}"
                   class="block bg-brand text-white text-sm font-medium py-2.5 rounded-lg mt-5">Back to Log In</a>

                @if (session('reset_email'))
                    <form method="POST" action="{{ route('password.email') }}" class="mt-3 text-xs text-gray-500">
                        @csrf
                        <input type="hidden" name="email" value="{{ session('reset_email') }}">
                        Didn't get it?
                        <button class="text-brand font-semibold">Resend</button>
                    </form>
                @endif
            </div>
        </div>
    @endif
</x-auth-layout>