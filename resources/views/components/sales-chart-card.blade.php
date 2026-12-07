@props(['period', 'year', 'month', 'years', 'chart'])

<div class="bg-white rounded-xl border border-black/5 p-5">
    <div class="flex items-center justify-between mb-4 gap-3">
        <h2 class="font-semibold">
            {{ ['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'yearly' => 'Yearly'][$period] }} Sales
        </h2>

        <div class="flex items-center gap-2">
            {{-- Year / month pickers (Weekly and Monthly only) --}}
            @if (in_array($period, ['weekly', 'monthly']))
                <form method="GET" class="flex items-center gap-1">
                    <input type="hidden" name="period" value="{{ $period }}">

                    <select name="year" onchange="this.form.submit()" class="border rounded-lg px-2 py-1 text-xs">
                        @foreach ($years as $y)
                            <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
                        @endforeach
                    </select>

                    @if ($period === 'weekly')
                        <select name="month" onchange="this.form.submit()" class="border rounded-lg px-2 py-1 text-xs">
                            @foreach (range(1, 12) as $m)
                                <option value="{{ $m }}" @selected($month == $m)>
                                    {{ \Carbon\Carbon::create(null, $m, 1)->format('F') }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </form>
            @endif

            {{-- Tabs --}}
            <div class="flex bg-cream rounded-lg p-1 text-xs">
                @foreach (['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'yearly' => 'Yearly'] as $key => $label)
                    <a href="{{ request()->fullUrlWithQuery(['period' => $key]) }}"
                       class="px-3 py-1.5 rounded-md {{ $period === $key ? 'bg-brand text-white font-medium' : 'text-gray-600' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <x-bar-chart :data="$chart" />
</div>