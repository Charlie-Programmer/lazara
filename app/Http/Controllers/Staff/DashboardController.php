<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product};

class DashboardController extends Controller
{
    public function index()
    {
        return view('staff.dashboard', [
            'ordersToday' => Order::whereDate('created_at', today())->count(),
            'toPrepare'   => Order::whereIn('status', ['new', 'preparing'])->count(),
            'ready'       => Order::where('status', 'ready')->count(),
            'lowCount'    => Product::lowStock()->count(),
            'lowStock'    => Product::lowStock()->orderBy('stock')->limit(3)->get(),
            'queue'       => Order::with('items')
                                ->whereIn('status', ['new', 'preparing', 'ready'])
                                ->oldest()->limit(5)->get(),
        ]);
    }
}