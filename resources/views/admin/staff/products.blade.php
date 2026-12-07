<x-panel-layout title="Products" subtitle="Look up prices and stock. Only admins can add or edit products.">
    <div class="bg-white rounded-xl border border-black/5 p-5">
        <form method="GET" class="flex gap-3 mb-4">
            <input name="search" value="{{ request('search') }}" placeholder="Search products..."
                   class="border rounded-lg px-3 py-2 text-sm w-72">
            <select name="category" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">All categories</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </form>

        <table class="w-full text-sm">
            <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                <tr>
                    <th class="text-left p-3">Product</th><th class="text-left p-3">SKU</th>
                    <th class="text-left p-3">Category</th><th class="text-left p-3">Price</th>
                    <th class="text-left p-3">Stock</th><th class="text-left p-3">Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($products as $p)
                <tr class="border-t">
                    <td class="p-3 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-brand-soft overflow-hidden">
                            @if ($p->image_path)<img src="{{ asset('storage/'.$p->image_path) }}" class="w-full h-full object-cover">@endif
                        </div>
                        {{ $p->name }}
                    </td>
                    <td class="p-3">{{ $p->sku }}</td>
                    <td class="p-3">{{ $p->category->name ?? '-' }}</td>
                    <td class="p-3">₱ {{ number_format($p->price, 2) }}</td>
                    <td class="p-3">{{ $p->stock }} pcs</td>
                    <td class="p-3">
                        @if ($p->stock > 0)
                            <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">Available</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">Out of stock</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-gray-500">No products found.</td></tr>
            @endforelse
            </tbody>
        </table>

        <div class="flex items-center justify-between mt-4 text-xs text-gray-500">
            <span>Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</span>
            {{ $products->links() }}
        </div>
    </div>
</x-panel-layout>