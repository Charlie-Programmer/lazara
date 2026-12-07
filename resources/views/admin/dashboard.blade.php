<x-panel-layout title="Dashboard" subtitle="Welcome back, {{ auth()->user()->name }}. Here's what's happening today.">
    <x-slot:actions>
        <a href="{{ route('admin.products.create') }}"
           class="bg-brand hover:bg-brand-dark text-white text-sm font-medium px-4 py-2 rounded-lg">+ Add Product</a>
    </x-slot:actions>

    <div class="space-y-6">
        <div class="grid grid-cols-4 gap-4">
            <x-stat-card label="Today's Sales" :value="'₱ '.number_format($todaySales, 2)" :sub="$salesChange" />
            <x-stat-card label="Transactions" :value="$transactions" sub="Today" />
            <x-stat-card label="Products" :value="$activeProducts" sub="Active items" />
            <x-stat-card label="Low Stock Items" :value="$lowStockCount" sub="Need restocking" />
        </div>

        <div class="grid grid-cols-3 gap-4">
            {{-- Weekly sales --}}
            <div class="col-span-2 bg-white rounded-xl border border-black/5 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold">Weekly Sales</h2>
                    <form method="GET">
                        <select name="week" onchange="this.form.submit()" class="border rounded-lg px-3 py-1.5 text-sm">
                            <option value="this" @selected(request('week') !== 'last')>This week</option>
                            <option value="last" @selected(request('week') === 'last')>Last week</option>
                        </select>
                    </form>
                </div>
                <x-bar-chart :data="$weekly" />
            </div>

            {{-- Low stock --}}
            <div class="bg-white rounded-xl border border-black/5 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold">Low Stock</h2>
                    <a href="{{ route('admin.inventory', ['status' => 'low']) }}" class="text-xs text-brand font-medium">View all</a>
                </div>
                @forelse ($lowStock as $p)
                    <div class="flex items-center justify-between py-3 border-t text-sm">
                        <div>
                            <div class="font-medium">{{ $p->name }}</div>
                            <div class="text-xs text-gray-500">{{ $p->sku }}</div>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">{{ $p->stock }} left</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Everything is well stocked.</p>
                @endforelse
            </div>
        </div>

        {{-- Recent transactions --}}
        <div class="bg-white rounded-xl border border-black/5 p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold">Recent Transactions</h2>
                <a href="{{ route('admin.transactions') }}" class="text-xs text-brand font-medium">View all</a>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="text-left p-3">Order #</th><th class="text-left p-3">Customer</th>
                        <th class="text-left p-3">Time</th><th class="text-left p-3">Total</th>
                        <th class="text-left p-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($recent as $o)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">#{{ $o->order_number }}</td>
                        <td class="p-3">{{ $o->customer_name }}</td>
                        <td class="p-3">{{ $o->created_at->format('M d, g:i A') }}</td>
                        <td class="p-3">₱ {{ number_format($o->total, 2) }}</td>
                        <td class="p-3"><x-order-badge :order="$o" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-gray-500">No orders yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-panel-layout>