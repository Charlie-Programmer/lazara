<x-customer-layout title="Checkout">
    @php
        $user = auth()->user();
        $input = 'w-full border rounded-lg px-3 py-2 text-sm';
        $methods = [
            'ewallet'       => ['E-Wallet',        'GCash, Maya'],
            'card'          => ['Credit / Debit Card', 'Visa, Mastercard'],
            'pay_at_pickup' => ['Pay at Pickup',   'Pay in cash when you collect your order'],
        ];
    @endphp

    <div class="space-y-5">
        <div class="flex items-end justify-between">
            <div>
                <h1 class="text-2xl font-bold">Checkout</h1>
                <p class="text-sm text-gray-500">Almost done. Confirm your details and payment.</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="flex items-center gap-1 text-gray-500"><span class="w-5 h-5 rounded-full bg-brand text-white grid place-items-center">✓</span> Cart</span>
                <span class="flex items-center gap-1 font-semibold"><span class="w-5 h-5 rounded-full bg-brand text-white grid place-items-center">2</span> Checkout</span>
                <span class="flex items-center gap-1 text-gray-400"><span class="w-5 h-5 rounded-full bg-gray-200 grid place-items-center">3</span> Done</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-800 text-sm px-4 py-3 rounded-lg">
                @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('customer.checkout.place') }}" class="grid grid-cols-3 gap-6 items-start"
              x-data="{ pay: '{{ old('payment_method', 'ewallet') }}' }">
            @csrf

            <div class="col-span-2 space-y-5">
                <div class="bg-white rounded-xl border border-black/5 p-5">
                    <h2 class="font-semibold mb-3">Pickup Details</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-gray-500">Full Name</label>
                            <input name="full_name" value="{{ old('full_name', $user->name) }}" required class="{{ $input }}">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Phone Number</label>
                            <input name="phone" value="{{ old('phone', $user->phone) }}" placeholder="09XX XXX XXXX" required class="{{ $input }}">
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs text-gray-500">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="{{ $input }}">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-black/5 p-5">
                    <h2 class="font-semibold mb-3">Payment Method</h2>
                    <div class="space-y-2">
                        @foreach ($methods as $value => [$title, $desc])
                            <label class="flex items-center gap-3 border rounded-lg p-3 cursor-pointer"
                                   :class="pay === '{{ $value }}' ? 'border-brand bg-brand-soft' : 'border-gray-200'">
                                <input type="radio" name="payment_method" value="{{ $value }}" x-model="pay" class="accent-[#B04A21]">
                                <span>
                                    <span class="block text-sm font-medium">{{ $title }}</span>
                                    <span class="block text-xs text-gray-500">{{ $desc }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Summary --}}
            <div class="bg-white rounded-xl border border-black/5 p-5">
                <h2 class="font-semibold mb-3">Order Summary</h2>
                <div class="space-y-3">
                    @foreach ($items as $item)
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-9 h-9 rounded-lg bg-brand-soft grid place-items-center overflow-hidden">
                                @if ($item->product->image_path)
                                    <img src="{{ asset('storage/'.$item->product->image_path) }}" class="w-full h-full object-cover">
                                @else 📦 @endif
                            </div>
                            <span class="flex-1">{{ $item->product->name }} × {{ $item->quantity }}</span>
                            <span>₱ {{ number_format($item->product->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="text-sm space-y-2 border-t mt-4 pt-4">
                    <div class="flex justify-between text-gray-500"><span>Subtotal</span><span>₱ {{ number_format($subtotal, 2) }}</span></div>
                    <div class="flex justify-between text-gray-500"><span>Tax</span><span>₱ {{ number_format($tax, 2) }}</span></div>
                    <div class="flex justify-between font-bold text-base border-t pt-3"><span>Total</span><span>₱ {{ number_format($total, 2) }}</span></div>
                </div>

                <button class="w-full bg-brand hover:bg-brand-dark text-white text-sm font-medium py-2.5 rounded-lg mt-4 disabled:opacity-40"
                        @disabled($items->isEmpty())>Place Order</button>
                <a href="{{ route('customer.cart') }}" class="block text-center text-xs text-brand mt-3">← Back to cart</a>
            </div>
        </form>
    </div>

    {{-- Order placed popup --}}
    @if (session('placed'))
        @php $placed = session('placed'); @endphp
        <div x-data="{ show: true }" x-show="show" class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <div class="bg-white rounded-xl p-6 w-[26rem] shadow-xl text-center">
                <div class="w-12 h-12 rounded-full bg-green-100 text-green-700 grid place-items-center mx-auto text-xl">✓</div>
                <h3 class="font-semibold text-lg mt-3">Order placed!</h3>
                <p class="text-sm text-gray-500 mt-1">Thanks! We'll let you know when your order is ready for pickup.</p>

                <div class="bg-cream/60 rounded-lg p-3 mt-4 text-sm space-y-1 text-left">
                    <div class="flex justify-between"><span class="text-gray-500">Order #</span><span class="font-bold">#{{ $placed['number'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Payment</span><span class="font-bold">{{ $placed['payment'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Total</span><span class="font-bold">₱ {{ $placed['total'] }}</span></div>
                </div>

                <div class="flex gap-2 mt-5">
                    <a href="{{ route('customer.shop') }}" class="flex-1 px-4 py-2 text-sm border rounded-lg">Continue Shopping</a>
                    <a href="{{ route('customer.orders') }}" class="flex-1 px-4 py-2 text-sm bg-brand text-white rounded-lg">View My Orders</a>
                </div>
            </div>
        </div>
    @endif
</x-customer-layout>