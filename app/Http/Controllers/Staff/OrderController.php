<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->tab, ['new', 'preparing', 'ready', 'completed']) ? $request->tab : 'new';

        // The "Completed" tab also holds cancelled orders, so staff can still find them
        $statuses = $tab === 'completed' ? ['completed', 'cancelled'] : [$tab];

        $orders = Order::with('items')
            ->whereIn('status', $statuses)
            ->when($request->search, function ($q, $s) {
                $s = ltrim($s, '#');
                $q->where(fn ($q) => $q->where('order_number', 'like', "%{$s}%")
                                       ->orWhere('customer_name', 'like', "%{$s}%"));
            })
            ->when($request->payment, fn ($q, $p) => $q->where('payment_method', $p))
            ->when($tab === 'completed', fn ($q) => $q->latest(), fn ($q) => $q->oldest())  // oldest first = fair queue
            ->paginate(6)
            ->withQueryString();

        $counts = Order::whereIn('status', ['new', 'preparing', 'ready'])
            ->selectRaw('status, COUNT(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');

        return view('staff.orders', compact('orders', 'tab', 'counts'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:preparing,ready,completed,cancelled'],
            'note'   => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($order, $data, $request) {
            // Lock the row so two staff members can't change the same order at once
            $locked = Order::with('items')->lockForUpdate()->findOrFail($order->id);

            if ($locked->isFinal()) {
                throw ValidationException::withMessages([
                    'status' => "Order #{$locked->order_number} is already {$locked->status} and can't be changed.",
                ]);
            }

            // Cancelling puts the items back on the shelf
            if ($data['status'] === 'cancelled') {
                foreach ($locked->items as $item) {
                    if (! $item->product_id) continue;

                    $product = Product::withTrashed()->lockForUpdate()->find($item->product_id);
                    if (! $product) continue;

                    $product->increment('stock', $item->quantity);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id'    => $request->user()->id,
                        'type'       => 'adjustment',
                        'quantity'   => $item->quantity,
                        'note'       => "Order #{$locked->order_number} cancelled",
                    ]);
                }
            }

            $locked->update([
                'status'     => $data['status'],
                'staff_note' => $data['note'] ?: $locked->staff_note,
            ]);
        });

        return back()->with('status', "Order #{$order->order_number} updated.");
    }
}