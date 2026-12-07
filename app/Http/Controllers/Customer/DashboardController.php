<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('customer.dashboard', [
            'cartCount'   => (int) $user->cartItems()->sum('quantity'),
            'totalOrders' => $user->orders()->count(),
            'totalSpent'  => $user->orders()->completed()->sum('total'),
            'recent'      => $user->orders()->withCount('items')->latest()->limit(4)->get(),
        ]);
    }
}