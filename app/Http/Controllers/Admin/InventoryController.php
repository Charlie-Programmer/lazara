<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Product, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('sku', 'like', "%{$s}%")))
            ->when($request->status === 'out', fn ($q) => $q->where('stock', '<=', 0))
            ->when($request->status === 'low', fn ($q) =>
                $q->where('stock', '>', 0)->whereColumn('stock', '<=', 'reorder_level'))
            ->when($request->status === 'in', fn ($q) => $q->whereColumn('stock', '>', 'reorder_level'))
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        return view('admin.inventory', [
            'products'    => $products,
            'allProducts' => Product::orderBy('name')->get(['id', 'name', 'sku']),
            'total'       => Product::count(),
            'low'         => Product::where('stock', '>', 0)->whereColumn('stock', '<=', 'reorder_level')->count(),
            'out'         => Product::where('stock', '<=', 0)->count(),
        ]);
    }

    public function stockIn(Request $request)
    {
        $data = $request->validate([
            'product_id'  => ['required', 'exists:products,id'],
            'quantity'    => ['required', 'integer', 'min:1', 'max:100000'],
            'received_at' => ['nullable', 'date'],
            'supplier'    => ['nullable', 'string', 'max:255'],
            'note'        => ['nullable', 'string', 'max:500'],
        ]);

        $product = DB::transaction(function () use ($data, $request) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            $product->increment('stock', $data['quantity']);

            StockMovement::create([
                'product_id'  => $product->id,
                'user_id'     => $request->user()->id,
                'type'        => 'in',
                'quantity'    => $data['quantity'],
                'supplier'    => $data['supplier'] ?? null,
                'received_at' => $data['received_at'] ?? now()->toDateString(),
                'note'        => $data['note'] ?? null,
            ]);

            return $product;
        });

        return back()->with(
            'status',
            "Added {$data['quantity']} to {$product->name}. New stock: {$product->stock}"
        );
    }
}