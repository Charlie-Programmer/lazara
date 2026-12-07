<x-panel-layout title="Transactions" subtitle="Every order placed in the store.">
    <x-slot:actions>
        <button type="button" x-data @click="$dispatch('open-export')"
                class="border bg-white text-sm font-medium px-4 py-2 rounded-lg">⬇ Export</button>
    </x-slot:actions>

    <div x-data="{ order: null }">
        <div class="bg-white rounded-xl border border-black/5 p-5">
            <form method="GET" class="flex flex-wrap gap-3 mb-4">
                <input name="search" value="{{ request('search') }}" placeholder="Search by order # or customer..."
                       class="border rounded-lg px-3 py-2 text-sm w-72">
                <input type="date" name="from" value="{{ request('from') }}" class="border rounded-lg px-3 py-2 text-sm">
                <input type="date" name="to" value="{{ request('to') }}" class="border rounded-lg px-3 py-2 text-sm">
                <select name="payment" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">All payments</option>
                    <option value="ewallet" @selected(request('payment') === 'ewallet')>E-Wallet</option>
                    <option value="card" @selected(request('payment') === 'card')>Card</option>
                    <option value="pay_at_pickup" @selected(request('payment') === 'pay_at_pickup')>Pay at Pickup</option>
                </select>
                <button class="bg-espresso text-white text-sm px-4 py-2 rounded-lg">Filter</button>
                @if (request()->hasAny(['search','from','to','payment']))
                    <a href="{{ route('admin.transactions') }}" class="text-sm text-brand self-center">Clear</a>
                @endif
            </form>

            <table class="w-full text-sm">
                <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="text-left p-3">Order #</th><th class="text-left p-3">Date &amp; Time</th>
                        <th class="text-left p-3">Customer</th><th class="text-left p-3">Items</th>
                        <th class="text-left p-3">Payment</th><th class="text-left p-3">Total</th>
                        <th class="text-left p-3">Status</th><th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($orders as $o)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">#{{ $o->order_number }}</td>
                        <td class="p-3">{{ $o->created_at->format('M d, g:i A') }}</td>
                        <td class="p-3">{{ $o->customer_name }}</td>
                        <td class="p-3">{{ $o->items->count() }} items</td>
                        <td class="p-3">{{ $o->payment_label }}</td>
                        <td class="p-3">₱ {{ number_format($o->total, 2) }}</td>
                        <td class="p-3"><x-order-badge :order="$o" /></td>
                        <td class="p-3">
                            <button type="button" @click="order = @js($o->modalData())"
                                    class="text-brand text-xs font-medium">👁 View</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-6 text-center text-gray-500">No transactions found.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="flex items-center justify-between mt-4 text-xs text-gray-500">
                <span>Showing {{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} transactions</span>
                {{ $orders->links() }}
            </div>
        </div>

        <x-order-modal />
    </div>

    <x-export-modal :action="route('admin.transactions.export')" />
</x-panel-layout>