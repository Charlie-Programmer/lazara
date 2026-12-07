<x-panel-layout title="Orders" subtitle="Prepare customer orders and update their status.">
    @php
        $tabs = ['new' => 'New', 'preparing' => 'Preparing', 'ready' => 'Ready for Pickup', 'completed' => 'Completed'];
    @endphp

    <div x-data="{ order: null }" class="space-y-4">

        @if (session('status'))
            <div class="bg-green-50 text-green-800 text-sm px-4 py-3 rounded-lg">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="bg-red-50 text-red-800 text-sm px-4 py-3 rounded-lg">
                @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <div class="bg-white rounded-xl border border-black/5 p-5">
            {{-- Tabs --}}
            <div class="flex gap-6 border-b mb-4 text-sm">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('staff.orders', ['tab' => $key]) }}"
                       class="pb-3 -mb-px border-b-2 {{ $tab === $key ? 'border-brand text-brand font-medium' : 'border-transparent text-gray-500 hover:text-gray-800' }}">
                        {{ $label }}@if ($key !== 'completed') ({{ $counts[$key] ?? 0 }})@endif
                    </a>
                @endforeach
            </div>

            {{-- Filters --}}
            <form method="GET" class="flex gap-3 mb-4">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input name="search" value="{{ request('search') }}" placeholder="Search by order # or customer..."
                       class="border rounded-lg px-3 py-2 text-sm w-72">
                <select name="payment" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">All payments</option>
                    <option value="ewallet" @selected(request('payment') === 'ewallet')>E-Wallet</option>
                    <option value="card" @selected(request('payment') === 'card')>Card</option>
                    <option value="pay_at_pickup" @selected(request('payment') === 'pay_at_pickup')>Pay at Pickup</option>
                </select>
            </form>

            <table class="w-full text-sm">
                <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="text-left p-3">Order #</th><th class="text-left p-3">Placed</th>
                        <th class="text-left p-3">Customer</th><th class="text-left p-3">Items</th>
                        <th class="text-left p-3">Payment</th><th class="text-left p-3">Total</th>
                        <th class="text-left p-3">Status</th><th class="text-left p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($orders as $o)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">#{{ $o->order_number }}</td>
                        <td class="p-3">{{ $o->created_at->isToday() ? $o->created_at->format('g:i A') : $o->created_at->format('M d') }}</td>
                        <td class="p-3">{{ $o->customer_name }}</td>
                        <td class="p-3">{{ $o->items->count() }} items</td>
                        <td class="p-3">{{ $o->payment_label }}</td>
                        <td class="p-3">₱ {{ number_format($o->total, 2) }}</td>
                        <td class="p-3"><x-status-badge :order="$o" /></td>
                        <td class="p-3">
                            <div class="flex items-center gap-2">
                                <button type="button" @click="order = @js($o->modalData())"
                                        class="text-brand text-xs font-medium">👁 View</button>
                                @unless ($o->isFinal())
                                    <button type="button" @click="$dispatch('update-status', @js($o->statusPayload()))"
                                            class="border rounded-lg px-2 py-1 text-xs whitespace-nowrap">Update status</button>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-6 text-center text-gray-500">No orders here.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="flex items-center justify-between mt-4 text-xs text-gray-500">
                <span>Showing {{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} orders</span>
                {{ $orders->links() }}
            </div>
        </div>

        <x-order-modal />
        <x-status-modal />
    </div>
</x-panel-layout>