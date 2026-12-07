<x-panel-layout title="Products" subtitle="Manage the items you sell.">
    <x-slot:actions>
        <a href="{{ route('admin.products.create') }}"
           class="bg-brand hover:bg-brand-dark text-white text-sm font-medium px-4 py-2 rounded-lg">
            + Add Product
        </a>
    </x-slot:actions>

    <div x-data="{ open: false, action: '', name: '' }">

        @if (session('status'))
            <div class="mb-4 bg-green-50 text-green-800 text-sm px-4 py-3 rounded-lg">{{ session('status') }}</div>
        @endif

        <div class="bg-white rounded-xl border border-black/5 p-5">
            {{-- Filters --}}
            <form method="GET" class="flex gap-3 mb-4">
                <input name="search" value="{{ request('search') }}" placeholder="Search products..."
                       class="border rounded-lg px-3 py-2 text-sm w-64">
                <select name="category" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">All categories</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <select name="status" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">All status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="hidden" @selected(request('status') === 'hidden')>Hidden</option>
                </select>
            </form>

            <table class="w-full text-sm">
                <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="text-left p-3">Product</th>
                        <th class="text-left p-3">SKU</th>
                        <th class="text-left p-3">Category</th>
                        <th class="text-left p-3">Price</th>
                        <th class="text-left p-3">Stock</th>
                        <th class="text-left p-3">Status</th>
                        <th class="text-left p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($products as $product)
                    <tr class="border-t">
                        <td class="p-3 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-brand-soft overflow-hidden">
                                @if ($product->image_path)
                                    <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            {{ $product->name }}
                        </td>
                        <td class="p-3">{{ $product->sku }}</td>
                        <td class="p-3">{{ $product->category->name ?? '-' }}</td>
                        <td class="p-3">₱ {{ number_format($product->price, 2) }}</td>
                        <td class="p-3">{{ $product->stock }} pcs</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full text-xs
                                {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                                {{ $product->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="p-3 space-x-2">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="inline-block border rounded-lg px-2 py-1 text-xs">Edit</a>
                            <button type="button"
                                    @click="open = true; name = @js($product->name); action = '{{ route('admin.products.destroy', $product) }}'"
                                    class="border border-red-200 text-brand rounded-lg px-2 py-1 text-xs">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-gray-500">No products found.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="flex items-center justify-between mt-4 text-xs text-gray-500">
                <span>Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</span>
                {{ $products->links() }}
            </div>
        </div>

        {{-- Delete popup --}}
        <div x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center bg-black/40">
            <div @click.outside="open = false" class="bg-white rounded-xl p-6 w-96 shadow-xl">
                <h3 class="font-semibold text-lg">Delete this product?</h3>
                <p class="text-sm text-gray-500 mt-1">
                    "<span x-text="name"></span>" and its stock record will be removed. This can't be undone.
                </p>
                <div class="flex justify-end gap-2 mt-5">
                    <button @click="open = false" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                    <form method="POST" :action="action">
                        @csrf @method('DELETE')
                        <button class="px-4 py-2 text-sm bg-brand-dark text-white rounded-lg">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-panel-layout>