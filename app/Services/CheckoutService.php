<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function placeOrder(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {

            $cartItems = $user->cartItems()->get()->sortBy('product_id');

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $subtotal = 0;
            $lines = [];

            foreach ($cartItems as $item) {
                // lockForUpdate: nobody else can buy this row until we finish
                $product = Product::lockForUpdate()->find($item->product_id);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'An item in your cart is no longer available. Please review your cart.',
                    ]);
                }

                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Sorry, only {$product->stock} of {$product->name} left in stock.",
                    ]);
                }

                $lineTotal = $product->price * $item->quantity;
                $subtotal += $lineTotal;

                $lines[] = [
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'unit_price'   => $product->price,
                    'quantity'     => $item->quantity,
                    'line_total'   => $lineTotal,
                ];

                $product->decrement('stock', $item->quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id'    => $user->id,
                    'type'       => 'out',
                    'quantity'   => $item->quantity,
                    'note'       => 'Online order',
                ]);
            }

            $tax = round($subtotal * config('lazara.tax_rate'), 2);

            $order = Order::create([
                'order_number'   => 'T' . Str::random(10),   // temporary, replaced below
                'user_id'        => $user->id,
                'customer_name'  => $data['full_name'],
                'customer_phone' => $data['phone'],
                'customer_email' => $data['email'],
                'payment_method' => $data['payment_method'],
                'status'         => 'new',
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'total'          => $subtotal + $tax,
            ]);

            // The database id is unique by definition, so the order number can't collide
            $order->update(['order_number' => str_pad($order->id, 4, '0', STR_PAD_LEFT)]);

            $order->items()->createMany($lines);
            $user->cartItems()->delete();

            return $order;
        });
    }
}