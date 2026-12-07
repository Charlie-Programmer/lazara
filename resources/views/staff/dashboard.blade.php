<x-panel-layout title="Dashboard" subtitle="Hi {{ auth()->user()->first_name }}. Here are today's orders to prepare.">
    <x-slot:actions>
        <a href="{{ route('staff.orders') }}"
           class="bg-brand hover:bg-brand-dark text-white text-sm font-medium px-4 py-2 rounded-lg">View Orders</a>
    </x-slot:actions>

    <div x-data class="space-y-6">
        @if (session('status'))
            <div class="bg-green-50 text-green-800 text-sm px-4 py-3 rounded-lg">{{ session('status') }}</div>
        @endif

        <div class="grid grid-cols-4 gap-4">
            <x-stat-card label="Orders Today" :value="$ordersToday" />
            <x-stat-card label="To Prepare" :value="$toPrepare" />
            <x-stat-card label="Ready for Pickup" :value="$ready" />
            <x-stat-card label="Low Stock Items" :value="$lowCount" />
        </div>

        <div class="grid grid-cols-3 gap-6">
            {{-- Order queue --}}
            <div class="col-span-2 bg-white rounded-xl border border-black/5 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold">Order Queue</h2>
                    <a href="{{ route('staff.orders') }}" class="text-xs text-brand font-medium">View all</a>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="text-left p-3">Order #</th><th class="text-left p-3">Customer</th>
                            <th class="text-left p-3">Items</th><th class="text-left p-3">Status</th><th class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($queue as $o)
                        <tr class="border-t">
                            <td class="p-3 font-semibold">#{{ $o->order_number }}</td>
                            <td class="p-3">{{ $o->customer_name }}</td>
                            <td class="p-3">{{ $o->items->count() }} items</td>
                            <td class="p-3"><x-status-badge :order="$o" /></td>
                            <td class="p-3 text-right">
                                <button type="button" @click="$dispatch('update-status', @js($o->statusPayload()))"
                                        class="border rounded-lg px-2 py-1 text-xs whitespace-nowrap">Update status</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-gray-500">No orders waiting. Nice work!</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Low stock --}}
            <div class="bg-white rounded-xl border border-black/5 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold">Low Stock</h2>
                    <a href="{{ route('staff.inventory', ['status' => 'low']) }}" class="text-xs text-brand font-medium">View all</a>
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

        <x-status-modal />
    </div>
</x-panel-layout>