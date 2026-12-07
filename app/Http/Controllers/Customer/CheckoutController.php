<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $cart = $request->user()->cartSummary();

        // Empty cart: only allowed right after an order was just placed (for the success popup)
        if ($cart['items']->isEmpty() && ! session('placed')) {
            return redirect()->route('customer.shop');
        }

        return view('customer.checkout', $cart);
    }

    public function place(Request $request, CheckoutService $checkout)
    {
        $data = $request->validate([
            'full_name'      => ['required', 'string', 'max:255'],
            'phone'          => ['required', 'string', 'max:20'],
            'email'          => ['required', 'email', 'max:255'],
            'payment_method' => ['required', 'in:ewallet,card,pay_at_pickup'],
        ]);

        // Throws a ValidationException (shown as an error banner) if stock ran out
        $order = $checkout->placeOrder($request->user(), $data);

        return redirect()->route('customer.checkout')->with('placed', [
            'number'  => $order->order_number,
            'payment' => $order->payment_label,
            'total'   => number_format($order->total, 2),
        ]);
    }
}