@props(['action'])

<div x-data="{ open: false }" @open-export.window="open = true">
    <div x-show="open" x-cloak @click.self="open = false" @keydown.escape.window="open = false"
         class="fixed inset-0 z-50 grid place-items-center bg-black/40">
        <form method="GET" action="{{ $action }}" class="bg-white rounded-xl p-6 w-[28rem] shadow-xl">
            <h3 class="font-semibold text-lg">Export</h3>
            <p class="text-sm text-gray-500">Download a copy of this data as a CSV file.</p>

            <input type="hidden" name="format" value="csv">

            <div class="grid grid-cols-2 gap-3 mt-4">
                <div>
                    <label class="text-xs text-gray-500">From</label>
                    <input type="date" name="from" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-xs text-gray-500">To</label>
                    <input type="date" name="to" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
            </div>

            <div class="flex justify-end gap-2 mt-5">
                <button type="button" @click="open = false" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                <button class="px-4 py-2 text-sm bg-brand text-white rounded-lg">Export CSV</button>
            </div>
        </form>
    </div>
</div>