<x-panel-layout title="Inventory" subtitle="Track stock levels and restock items.">
    <x-slot:actions>
        <button type="button" x-data @click="$dispatch('stock-in', {})"
                class="bg-brand hover:bg-brand-dark text-white text-sm font-medium px-4 py-2 rounded-lg">+ Stock In</button>
    </x-slot:actions>

    <div x-data="{ open: @json($errors->any()), product: @js(old('product_id', '')) }"
         @stock-in.window="open = true; product = $event.detail.product ?? ''"
         class="space-y-6">

        @if (session('status'))
            <div class="bg-green-50 text-green-800 text-sm px-4 py-3 rounded-lg">{{ session('status') }}</div>
        @endif

        <div class="grid grid-cols-3 gap-4">
            <x-stat-card label="Total Items" :value="$total" />
            <x-stat-card label="Low Stock" :value="$low" />
            <x-stat-card label="Out of Stock" :value="$out" />
        </div>

        <div class="bg-white rounded-xl border border-black/5 p-5">
            <form method="GET" class="flex gap-3 mb-4">
                <input name="search" value="{{ request('search') }}" placeholder="Search by product or SKU..."
                       class="border rounded-lg px-3 py-2 text-sm w-72">
                <select name="status" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">All status</option>
                    <option value="in"  @selected(request('status') === 'in')>In stock</option>
                    <option value="low" @selected(request('status') === 'low')>Low stock</option>
                    <option value="out" @selected(request('status') === 'out')>Out of stock</option>
                </select>
            </form>

            <table class="w-full text-sm">
                <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="text-left p-3">Product</th><th class="text-left p-3">SKU</th>
                        <th class="text-left p-3">In Stock</th><th class="text-left p-3">Reorder At</th>
                        <th class="text-left p-3">Status</th><th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($products as $p)
                    @php
                        $badge = match ($p->stock_status) {
                            'out'   => ['Out of stock', 'bg-red-100 text-red-700'],
                            'low'   => ['Low stock',    'bg-amber-100 text-amber-800'],
                            default => ['In stock',     'bg-green-100 text-green-800'],
                        };
                    @endphp
                    <tr class="border-t">
                        <td class="p-3 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-brand-soft overflow-hidden">
                                @if ($p->image_path)<img src="{{ asset('storage/'.$p->image_path) }}" class="w-full h-full object-cover">@endif
                            </div>
                            {{ $p->name }}
                        </td>
                        <td class="p-3">{{ $p->sku }}</td>
                        <td class="p-3">{{ $p->stock }}</td>
                        <td class="p-3">{{ $p->reorder_level }}</td>
                        <td class="p-3"><span class="px-2 py-1 rounded-full text-xs {{ $badge[1] }}">{{ $badge[0] }}</span></td>
                        <td class="p-3 text-right">
                            <button type="button" @click="$dispatch('stock-in', { product: '{{ $p->id }}' })"
                                    class="border rounded-lg px-2 py-1 text-xs">+ Stock In</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">No products found.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="flex items-center justify-between mt-4 text-xs text-gray-500">
                <span>Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} items</span>
                {{ $products->links() }}
            </div>
        </div>

        {{-- Stock In popup --}}
        <div x-show="open" x-cloak @click.self="open = false" @keydown.escape.window="open = false"
            class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <form method="POST"
                action="{{ route(auth()->user()->isAdmin() ? 'admin.inventory.stock-in' : 'staff.inventory.stock-in') }}"
                class="bg-white rounded-xl p-6 w-[28rem] shadow-xl">
                @csrf
                <h3 class="font-semibold text-lg">Stock In</h3>
                <p class="text-sm text-gray-500">Add new stock to a product.</p>

                @if ($errors->any())
                    <div class="bg-red-50 text-red-800 text-xs px-3 py-2 rounded-lg mt-3">
                        @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                    </div>
                @endif

                <div class="mt-4 space-y-3 text-sm">
                    <div>
                        <label class="text-xs text-gray-500">Product</label>
                        <select name="product_id" x-model="product" required class="w-full border rounded-lg px-3 py-2">
                            <option value="">Select product</option>
                            @foreach ($allProducts as $ap)
                                <option value="{{ $ap->id }}">{{ $ap->name }} ({{ $ap->sku }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs text-gray-500">Quantity</label>
                            <input type="number" name="quantity" min="1" value="{{ old('quantity') }}" placeholder="0" required
                                   class="w-full border rounded-lg px-3 py-2">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Date Received</label>
                            <input type="date" name="received_at" value="{{ old('received_at', now()->toDateString()) }}"
                                   class="w-full border rounded-lg px-3 py-2">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Supplier / Reference</label>
                        <input name="supplier" value="{{ old('supplier') }}" placeholder="[Supplier] · [Ref #]"
                               class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Note (optional)</label>
                        <textarea name="note" rows="2" placeholder="Add a note" class="w-full border rounded-lg px-3 py-2">{{ old('note') }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <button type="button" @click="open = false" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                   <button type="submit" class="px-4 py-2 text-sm bg-brand text-white rounded-lg">
                        ✓ Save Stock In
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-panel-layout>