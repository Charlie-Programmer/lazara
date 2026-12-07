<x-panel-layout title="Sales Reports" subtitle="See how your store is selling over time.">
    <x-slot:actions>
        <div class="flex items-center gap-2">
            <form method="GET" class="flex items-center gap-2">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="date" name="from" value="{{ $from->toDateString() }}" class="border rounded-lg px-2 py-1.5 text-sm">
                <span class="text-gray-400 text-sm">to</span>
                <input type="date" name="to" value="{{ $to->toDateString() }}" class="border rounded-lg px-2 py-1.5 text-sm">
                <button class="bg-espresso text-white text-sm px-3 py-1.5 rounded-lg">Apply</button>
            </form>
            <button type="button" x-data @click="$dispatch('open-export')"
                    class="border bg-white text-sm font-medium px-4 py-1.5 rounded-lg">⬇ Export</button>
        </div>
    </x-slot:actions>

    <div class="space-y-6">
        <p class="text-xs text-gray-500">
            Cards and Top Products cover {{ $from->format('M d, Y') }} to {{ $to->format('M d, Y') }}. Completed orders only.
        </p>

        <div class="grid grid-cols-4 gap-4">
            <x-stat-card label="Total Sales" :value="'₱ '.number_format($total, 2)" />
            <x-stat-card label="Transactions" :value="$count" />
            <x-stat-card label="Items Sold" :value="number_format($itemsSold)" />
            <x-stat-card label="Avg. Order Value" :value="'₱ '.number_format($avg, 2)" />
        </div>

        <div class="grid grid-cols-5 gap-6">
            <div class="col-span-3 bg-white rounded-xl border border-black/5 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold">Sales per {{ ['daily' => 'Day', 'weekly' => 'Week', 'monthly' => 'Month'][$period] }}</h2>
                    <div class="flex bg-cream rounded-lg p-1 text-xs">
                        @foreach (['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly'] as $key => $label)
                            <a href="{{ request()->fullUrlWithQuery(['period' => $key]) }}"
                               class="px-3 py-1 rounded-md {{ $period === $key ? 'bg-brand text-white font-medium' : 'text-gray-600' }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
                <x-bar-chart :data="$chart" />
            </div>

            <div class="col-span-2 bg-white rounded-xl border border-black/5 p-5">
                <h2 class="font-semibold mb-3">Top Products</h2>
                <table class="w-full text-sm">
                    <thead class="bg-cream/60 text-xs uppercase text-gray-500">
                        <tr><th class="text-left p-2">Product</th><th class="text-left p-2">Sold</th><th class="text-left p-2">Revenue</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($top as $t)
                        <tr class="border-t">
                            <td class="p-2">{{ $t->name }}</td>
                            <td class="p-2">{{ $t->sold }}</td>
                            <td class="p-2">₱ {{ number_format($t->revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="p-4 text-center text-gray-500">No sales in this range.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <x-export-modal :action="route('admin.reports.export')" />
</x-panel-layout>