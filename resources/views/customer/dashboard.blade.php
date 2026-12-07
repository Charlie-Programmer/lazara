<x-customer-layout title="Dashboard">
    <div class="space-y-6">
        <div class="bg-brand text-white rounded-xl p-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Welcome back, {{ auth()->user()->first_name }}!</h1>
                <p class="text-sm text-white/80">Find what you need and check out in a few clicks.</p>
            </div>
            <a href="{{ route('customer.shop') }}" class="bg-white text-brand text-sm font-medium px-4 py-2 rounded-lg">Browse Products</a>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <x-stat-card label="Items in Cart" :value="$cartCount" />
            <x-stat-card label="Total Orders" :value="$totalOrders" />
            <x-stat-card label="Total Spent" :value="'₱ '.number_format($totalSpent, 2)" sub="Completed orders" />
        </div>

        <div class="bg-white rounded-xl border border-black/5 p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold">Recent Orders</h2>
                <a href="{{ route('customer.orders') }}" class="text-xs text-brand font-medium">View all</a>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="text-left p-3">Order #</th><th class="text-left p-3">Date</th>
                        <th class="text-left p-3">Items</th><th class="text-left p-3">Total</th>
                        <th class="text-left p-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($recent as $o)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">#{{ $o->order_number }}</td>
                        <td class="p-3">{{ $o->created_at->format('M d, Y') }}</td>
                        <td class="p-3">{{ $o->items_count }} {{ Str::plural('item', $o->items_count) }}</td>
                        <td class="p-3">₱ {{ number_format($o->total, 2) }}</td>
                        <td class="p-3"><x-customer-badge :order="$o" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-gray-500">No orders yet. Start by browsing products.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-customer-layout>