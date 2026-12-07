<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Top cards
        $todaySales     = Order::completed()->whereDate('created_at', today())->sum('total');
        $yesterdaySales = Order::completed()->whereDate('created_at', today()->subDay())->sum('total');
        $change = $yesterdaySales > 0
            ? round((($todaySales - $yesterdaySales) / $yesterdaySales) * 100)
            : null;

        // Weekly bars (Mon-Sun), this week or last week
        $weekStart = $request->week === 'last'
            ? now()->startOfWeek()->subWeek()
            : now()->startOfWeek();

        $byDay = Order::completed()
            ->whereBetween('created_at', [$weekStart, $weekStart->copy()->endOfWeek()])
            ->selectRaw('DATE(created_at) as day, SUM(total) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $weekly = collect(range(0, 6))->map(function ($i) use ($weekStart, $byDay) {
            $d = $weekStart->copy()->addDays($i);
            return ['label' => $d->format('D'), 'total' => (float) ($byDay[$d->toDateString()] ?? 0)];
        })->all();

        return view('admin.dashboard', [
            'todaySales'     => $todaySales,
            'salesChange'    => $change === null ? 'No sales yesterday' : sprintf('%+d%% vs yesterday', $change),
            'transactions'   => Order::whereDate('created_at', today())->count(),
            'activeProducts' => Product::where('is_active', true)->count(),
            'lowStockCount'  => Product::lowStock()->count(),
            'lowStock'       => Product::lowStock()->orderBy('stock')->limit(3)->get(),
            'weekly'         => $weekly,
            'recent'         => Order::latest()->limit(5)->get(),
        ]);
    }
}