<x-customer-layout title="Order History">
    @php
        $tabs = ['all' => 'All Orders', 'processing' => 'Processing', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
    @endphp

    <div x-data="{ order: null }" class="space-y-5">
        <div>
            <h1 class="text-2xl font-bold">Order History</h1>
            <p class="text-sm text-gray-500">Track and review your past orders.</p>
        </div>

        <div class="bg-white rounded-xl border border-black/5 p-5">
            <div class="flex gap-6 border-b mb-4 text-sm">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('customer.orders', ['tab' => $key]) }}"
                       class="pb-3 -mb-px border-b-2 {{ $tab === $key ? 'border-brand text-brand font-medium' : 'border-transparent text-gray-500 hover:text-gray-800' }}">{{ $label }}</a>
                @endforeach
            </div>

            <table class="w-full text-sm">
                <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="text-left p-3">Order #</th><th class="text-left p-3">Date</th>
                        <th class="text-left p-3">Items</th><th class="text-left p-3">Payment</th>
                        <th class="text-left p-3">Total</th><th class="text-left p-3">Status</th><th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($orders as $o)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">#{{ $o->order_number }}</td>
                        <td class="p-3">{{ $o->created_at->format('M d, Y') }}</td>
                        <td class="p-3">{{ $o->items->count() }} {{ Str::plural('item', $o->items->count()) }}</td>
                        <td class="p-3">{{ $o->payment_label }}</td>
                        <td class="p-3">₱ {{ number_format($o->total, 2) }}</td>
                        <td class="p-3">
                            <x-customer-badge :order="$o" />
                            @if ($o->staff_note)
                                <div class="text-xs text-gray-500 mt-1 italic">"{{ $o->staff_note }}"</div>
                            @endif
                        </td>
                        <td class="p-3">
                            <button type="button" @click="order = @js($o->modalData())"
                                    class="text-brand text-xs font-medium">👁 View</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-8 text-center text-gray-500">No orders here yet.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="flex items-center justify-between mt-4 text-xs text-gray-500">
                <span>Showing {{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} orders</span>
                {{ $orders->links() }}
            </div>
        </div>

        <x-order-modal />
    </div>
</x-customer-layout>