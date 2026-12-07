<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($q) => $q->where('name', 'like', "%{$s}%")
                                       ->orWhere('sku', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->status === 'hidden', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(6)
            ->withQueryString();   // keeps filters when you click page 2

        return view('admin.products.index', [
            'products'   => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['stock'] = $data['stock'] ?? 0;
        $data['reorder_level'] = $data['reorder_level'] ?? 10;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        unset($data['image']);

        // Product + its opening stock record must succeed or fail together
        $product = DB::transaction(function () use ($data, $request) {
            $product = Product::create($data);

            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id'  => $product->id,
                    'user_id'     => $request->user()->id,
                    'type'        => 'in',
                    'quantity'    => $product->stock,
                    'received_at' => now()->toDateString(),
                    'note'        => 'Initial stock',
                ]);
            }

            return $product;
        });

        return redirect()
            ->route('admin.products.create')
            ->with('saved', $product->name);   // triggers the "Product saved" popup
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        unset($data['stock']);   // stock changes only through Stock In, so history stays accurate

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        unset($data['image']);

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('status', "{$product->name} updated.");
    }

    public function destroy(Product $product)
    {
        $product->delete();   // soft delete: old orders still keep their snapshot

        return redirect()->route('admin.products.index')
            ->with('status', "{$product->name} deleted.");
    }

    public function show() { abort(404); }
}