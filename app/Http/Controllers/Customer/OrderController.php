<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->tab, ['processing', 'completed', 'cancelled']) ? $request->tab : 'all';

        $statuses = match ($tab) {
            'processing' => ['new', 'preparing', 'ready'],
            'completed'  => ['completed'],
            'cancelled'  => ['cancelled'],
            default      => null,
        };

        // Always start from the user's own orders, so nobody can see another customer's order
        $orders = $request->user()->orders()
            ->with('items')
            ->when($statuses, fn ($q) => $q->whereIn('status', $statuses))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('customer.orders', compact('orders', 'tab'));
    }
}