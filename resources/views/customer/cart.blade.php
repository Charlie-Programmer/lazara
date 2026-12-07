<x-customer-layout title="Shopping Cart">
    <div x-data="{ removeOpen: false, clearOpen: false, name: '', action: '' }" class="space-y-5">
        <div>
            <h1 class="text-2xl font-bold">Shopping Cart</h1>
            <p class="text-sm text-gray-500">Review your items before checking out.</p>
        </div>

        @if ($items->isEmpty())
            <div class="bg-white rounded-xl border border-black/5 p-12 text-center">
                <div class="text-4xl mb-2">🛒</div>
                <p class="text-gray-500 mb-4">Your cart is empty.</p>
                <a href="{{ route('customer.shop') }}" class="bg-brand text-white text-sm font-medium px-4 py-2 rounded-lg">Browse Products</a>
            </div>
        @else
            <div class="grid grid-cols-3 gap-6 items-start">
                {{-- Items --}}
                <div class="col-span-2 bg-white rounded-xl border border-black/5">
                    <div class="flex items-center justify-between px-5 py-4 border-b">
                        <h2 class="font-semibold text-sm">Items ({{ $items->count() }})</h2>
                        <button type="button" @click="clearOpen = true" class="text-xs text-brand font-medium">Clear cart</button>
                    </div>

                    @foreach ($items as $item)
                        @php $p = $item->product; @endphp
                        <div class="flex items-center gap-4 px-5 py-4 {{ ! $loop->last ? 'border-b' : '' }}">
                            <div class="w-16 h-16 rounded-lg bg-brand-soft overflow-hidden grid place-items-center text-2xl shrink-0">
                                @if ($p->image_path)
                                    <img src="{{ asset('storage/'.$p->image_path) }}" class="w-full h-full object-cover">
                                @else
                                    📦
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-sm">{{ $p->name }}</div>
                                <div class="text-xs text-gray-500">{{ $p->category->name ?? 'Uncategorized' }} · ₱ {{ number_format($p->price, 2) }} each</div>
                                <button type="button"
                                        @click="removeOpen = true; name = @js($p->name); action = @js(route('customer.cart.destroy', $item))"
                                        class="text-xs text-brand mt-1">Remove</button>
                            </div>

                            {{-- Quantity stepper: each button is its own tiny form --}}
                            <div class="flex items-center border rounded-lg text-sm">
                                <form method="POST" action="{{ route('customer.cart.update', $item) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ max($item->quantity - 1, 1) }}">
                                    <button class="px-3 py-1 disabled:opacity-30" @disabled($item->quantity <= 1)>−</button>
                                </form>
                                <span class="px-2 min-w-[2rem] text-center">{{ $item->quantity }}</span>
                                <form method="POST" action="{{ route('customer.cart.update', $item) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                    <button class="px-3 py-1 disabled:opacity-30" @disabled($item->quantity >= $p->stock)>+</button>
                                </form>
                            </div>

                            <div class="w-24 text-right font-bold text-sm">₱ {{ number_format($p->price * $item->quantity, 2) }}</div>
                        </div>
                    @endforeach
                </div>

                {{-- Summary --}}
                <div class="bg-white rounded-xl border border-black/5 p-5">
                    <h2 class="font-semibold mb-3">Order Summary</h2>
                    <div class="text-sm space-y-2">
                        <div class="flex justify-between text-gray-500"><span>Subtotal</span><span>₱ {{ number_format($subtotal, 2) }}</span></div>
                        <div class="flex justify-between text-gray-500"><span>Tax</span><span>₱ {{ number_format($tax, 2) }}</span></div>
                        <div class="flex justify-between font-bold text-base border-t pt-3"><span>Total</span><span>₱ {{ number_format($total, 2) }}</span></div>
                    </div>
                    <a href="{{ route('customer.checkout') }}"
                       class="block text-center bg-brand hover:bg-brand-dark text-white text-sm font-medium py-2.5 rounded-lg mt-4">Proceed to Checkout</a>
                    <a href="{{ route('customer.shop') }}" class="block text-center text-xs text-brand mt-3">← Continue shopping</a>
                </div>
            </div>
        @endif

        {{-- Remove item popup --}}
        <div x-show="removeOpen" x-cloak @click.self="removeOpen = false" @keydown.escape.window="removeOpen = false"
             class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <div class="bg-white rounded-xl p-6 w-96 shadow-xl">
                <h3 class="font-semibold text-lg">Remove this item?</h3>
                <p class="text-sm text-gray-500 mt-1">"<span x-text="name"></span>" will be removed from your cart.</p>
                <div class="flex justify-end gap-2 mt-5">
                    <button type="button" @click="removeOpen = false" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                    <form method="POST" :action="action">
                        @csrf @method('DELETE')
                        <button class="px-4 py-2 text-sm bg-brand-dark text-white rounded-lg">Remove</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Clear cart popup --}}
        <div x-show="clearOpen" x-cloak @click.self="clearOpen = false" @keydown.escape.window="clearOpen = false"
             class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <div class="bg-white rounded-xl p-6 w-96 shadow-xl">
                <h3 class="font-semibold text-lg">Clear your cart?</h3>
                <p class="text-sm text-gray-500 mt-1">All {{ $items->count() }} items will be removed from your cart.</p>
                <div class="flex justify-end gap-2 mt-5">
                    <button type="button" @click="clearOpen = false" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                    <form method="POST" action="{{ route('customer.cart.clear') }}">
                        @csrf @method('DELETE')
                        <button class="px-4 py-2 text-sm bg-brand-dark text-white rounded-lg">Clear cart</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-customer-layout>