<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\{CartItem, Product};
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        return view('customer.cart', $request->user()->cartSummary());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::where('is_active', true)->findOrFail($data['product_id']);

        if ($product->stock < 1) {
            return back()->withErrors(['cart' => "{$product->name} is out of stock."]);
        }

        // firstOrNew on the relation fills in user_id automatically
        $item   = $request->user()->cartItems()->firstOrNew(['product_id' => $product->id]);
        $newQty = ($item->exists ? $item->quantity : 0) + ($data['quantity'] ?? 1);

        // Never let the cart hold more than what is in stock
        $newQty = min($newQty, $product->stock);

        $item->quantity = $newQty;
        $item->save();

        return back()->with('toast', [
            'title' => 'Added to cart',
            'body'  => "{$product->name} × {$newQty}",
            'link'  => route('customer.cart'),
        ]);
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);

        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        $stock = $item->product?->stock ?? 0;

        if ($data['quantity'] > $stock) {
            return back()->withErrors(['cart' => "Only {$stock} of {$item->product->name} in stock."]);
        }

        $item->update(['quantity' => $data['quantity']]);

        return back();
    }

    public function destroy(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);

        $item->delete();

        return back()->with('toast', ['title' => 'Item removed', 'body' => 'It was removed from your cart.']);
    }

    public function clear(Request $request)
    {
        $request->user()->cartItems()->delete();

        return back()->with('toast', ['title' => 'Cart cleared', 'body' => 'All items were removed.']);
    }
}