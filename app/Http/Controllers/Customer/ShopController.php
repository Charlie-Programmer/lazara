<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\{Category, Product};
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // "Load more" works by raising the limit 8 at a time
        $limit = min(max((int) $request->input('limit', 8), 8), 96);

        $query = Product::with('category')
            ->where('is_active', true)
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c));

        match ($request->sort) {
            'price_low'  => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            'name'       => $query->orderBy('name'),
            default      => $query->latest(),
        };

        $total    = (clone $query)->count();
        $products = $query->take($limit)->get();

        return view('customer.shop', [
            'products'   => $products,
            'total'      => $total,
            'limit'      => $limit,
            'categories' => Category::whereHas('products', fn ($q) => $q->where('is_active', true))
                                ->orderBy('name')->get(),
        ]);
    }
}