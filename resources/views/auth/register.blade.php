<x-auth-layout title="Sign Up">
    @php $input = 'w-full border rounded-lg px-3 py-2 bg-white mt-1'; @endphp
    
    <h2 class="text-xl font-bold">Create an account</h2>

    @if ($errors->any())
        <div class="mt-4 bg-red-50 text-red-800 text-xs px-3 py-2 rounded-lg">
            @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="mt-5 space-y-3 text-sm">
        @csrf

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs text-gray-600">First Name</label>
                <input name="first_name" value="{{ old('first_name') }}" placeholder="First name" required class="{{ $input }}">
            </div>
            <div>
                <label class="text-xs text-gray-600">Last Name</label>
                <input name="last_name" value="{{ old('last_name') }}" placeholder="Last name" required class="{{ $input }}">
            </div>
        </div>

        <div>
            <label class="text-xs text-gray-600">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required class="{{ $input }}">
        </div>

        <div>
            <label class="text-xs text-gray-600">Phone Number</label>
            <input name="phone" value="{{ old('phone') }}" placeholder="Phone Number" required class="{{ $input }}">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs text-gray-600">Password</label>
                <input type="password" name="password" placeholder="At least 8 characters" required class="{{ $input }}">
            </div>
            <div>
                <label class="text-xs text-gray-600">Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Re-enter password" required class="{{ $input }}">
            </div>
        </div>

        <label class="flex items-center gap-2 text-xs">
            <input type="checkbox" name="terms" value="1" required class="rounded border-gray-300 accent-[#B04A21]">
            I agree to the <span class="text-brand">Terms &amp; Privacy Policy</span>
        </label>

        <button class="w-full bg-brand hover:bg-brand-dark text-white font-medium py-2.5 rounded-lg">Create Account</button>
    </form>

    <p class="text-center text-xs text-gray-600 mt-5">
        Already have an account?
        <a href="{{ route('login') }}" class="text-brand font-semibold">Log in</a>
    </p>
</x-auth-layout>