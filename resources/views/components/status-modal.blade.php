@php
    $options = [
        'preparing' => ['Preparing',        'Items are being packed'],
        'ready'     => ['Ready for pickup', 'The customer is notified to collect it'],
        'completed' => ['Completed',        'The customer has picked it up'],
        'cancelled' => ['Cancelled',        "The order won't be fulfilled"],
    ];
@endphp

<div x-data="{ open: false, o: { status: 'preparing', note: '' } }"
     @update-status.window="o = $event.detail; open = true"
     @keydown.escape.window="open = false">
    <div x-show="open" x-cloak @click.self="open = false"
         class="fixed inset-0 z-50 grid place-items-center bg-black/40">
        <form method="POST" :action="o.action" class="bg-white rounded-xl p-6 w-[28rem] max-w-[95vw] shadow-xl">
            @csrf
            @method('PATCH')

            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-lg">Update order status</h3>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-700">✕</button>
            </div>
            <p class="text-sm text-gray-500 mt-1">Order #<span x-text="o.number"></span> · <span x-text="o.customer"></span></p>

            <div class="mt-4 space-y-2">
                @foreach ($options as $value => [$title, $desc])
                    <label class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer"
                           :class="o.status === '{{ $value }}' ? 'border-brand bg-brand-soft' : 'border-gray-200'">
                        <input type="radio" name="status" value="{{ $value }}" x-model="o.status" class="mt-1 accent-[#B04A21]">
                        <span>
                            <span class="block text-sm font-medium">{{ $title }}</span>
                            <span class="block text-xs text-gray-500">{{ $desc }}</span>
                        </span>
                    </label>
                @endforeach
            </div>

            <div class="mt-4">
                <label class="text-xs text-gray-500">Note to customer (optional)</label>
                <input name="note" x-model="o.note" maxlength="255" placeholder="e.g. Ready at the front counter"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <p x-show="o.status === 'cancelled'" x-cloak class="text-xs text-red-700 bg-red-50 rounded-lg px-3 py-2 mt-3">
                Cancelling returns the items to stock. This can't be undone.
            </p>

            <div class="flex justify-end gap-2 mt-5">
                <button type="button" @click="open = false" class="px-4 py-2 text-sm border rounded-lg">Cancel</button>
                <button class="px-4 py-2 text-sm bg-brand text-white rounded-lg">✓ Save Status</button>
            </div>
        </form>
    </div>
</div>