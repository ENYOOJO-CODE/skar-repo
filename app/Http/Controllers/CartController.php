<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get()
            ->filter(fn($item) => $item->product !== null);

        $subtotal = $items->sum(fn($item) => $item->product->price * $item->quantity);
        
        session([
            'cart_items' => $items->toArray(),
            'cart_subtotal' => $subtotal
        ]);

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'integer|min:1']);

        $qty = $request->input('quantity', 1);

        $item = CartItem::firstOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $product->id],
            ['quantity' => 0]
        );

        $item->increment('quantity', $qty);

        return back()->with('success', "{$product->name} added to cart.");
    }

    public function remove($id)
    {
        $cartItem = CartItem::findOrFail($id);
        abort_if($cartItem->user_id !== auth()->id(), 403);
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function update(Request $request, $id)
    {
        $cartItem = CartItem::findOrFail($id);
        abort_if($cartItem->user_id !== auth()->id(), 403);
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cartItem->update(['quantity' => $request->quantity]);

        $items = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get()
            ->filter(fn($item) => $item->product !== null);
        
        $subtotal = $items->sum(fn($item) => $item->product->price * $item->quantity);
        
        session([
            'cart_items' => $items->toArray(),
            'cart_subtotal' => $subtotal
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'line_total' => $cartItem->product->price * $cartItem->quantity,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'item_count' => $items->count(),
                'current_quantity' => $cartItem->quantity
            ]);
        }

        return back()->with('success', 'Cart updated.');
    }
}