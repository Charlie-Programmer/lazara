<div x-show="order" x-cloak @click.self="order = null" @keydown.escape.window="order = null"
     class="fixed inset-0 z-50 grid place-items-center bg-black/40">
    <div class="bg-white rounded-xl p-6 w-[30rem] max-w-[95vw] shadow-xl">
        <template x-if="order">
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-lg">
                        Order #<span x-text="order.number"></span>
                        <span class="ml-2 text-xs px-2 py-1 rounded-full" x-text="order.label"
                              :class="order.group === 'completed' ? 'bg-green-100 text-green-800'
                                    : order.group === 'cancelled' ? 'bg-red-100 text-red-700'
                                    : 'bg-amber-100 text-amber-800'"></span>
                    </h3>
                    <button type="button" @click="order = null" class="text-gray-400 hover:text-gray-700">✕</button>
                </div>

                <div class="grid grid-cols-3 gap-2 bg-cream/60 rounded-lg p-3 mt-4 text-xs">
                    <div><div class="text-gray-500">Date</div><div class="font-medium" x-text="order.date"></div></div>
                    <div><div class="text-gray-500">Customer</div><div class="font-medium" x-text="order.customer"></div></div>
                    <div><div class="text-gray-500">Payment</div><div class="font-medium" x-text="order.payment"></div></div>
                </div>

                <div class="mt-3">
                    <template x-for="(item, i) in order.items" :key="i">
                        <div class="flex justify-between py-2 border-b text-sm">
                            <div>
                                <div x-text="item.name"></div>
                                <div class="text-xs text-gray-500" x-text="'× ' + item.qty + ' · ₱ ' + item.unit + ' each'"></div>
                            </div>
                            <div class="font-semibold" x-text="'₱ ' + item.total"></div>
                        </div>
                    </template>
                </div>

                <div class="text-sm mt-3 space-y-1">
                    <div class="flex justify-between text-gray-500"><span>Subtotal</span><span x-text="'₱ ' + order.subtotal"></span></div>
                    <div class="flex justify-between text-gray-500"><span>Tax</span><span x-text="'₱ ' + order.tax"></span></div>
                    <div class="flex justify-between font-bold"><span>Total</span><span x-text="'₱ ' + order.total"></span></div>
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <a :href="order.receipt" target="_blank" rel="noopener"
                    class="px-4 py-2 text-sm border rounded-lg bg-white">🖨 Print Receipt</a>
                    <button type="button" @click="order = null" class="px-4 py-2 text-sm bg-brand text-white rounded-lg">Done</button>
                </div>
            </div>
        </template>
    </div>
</div>