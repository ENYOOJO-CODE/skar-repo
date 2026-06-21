<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    public function checkout()
    {
        // Get cart items from database
        $items = CartItem::with('product')->where('user_id', auth()->id())->get();
        
        // Check if cart is empty
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Calculate subtotal and total
        $subtotal = $items->sum(fn($i) => $i->product->price * $i->quantity);
        $total = $subtotal; // For now, total equals subtotal (shipping added later)
        
        // Store in session for consistency
        session([
            'cart_items' => $items->toArray(),
            'cart_subtotal' => $subtotal
        ]);

        // Pass items, subtotal, and total to view
        return view('orders.checkout', compact('items', 'subtotal', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'shipping_city'    => 'required|string',
            'shipping_state'   => 'nullable|string',
            'shipping_zip'     => 'nullable|string',
        ]);

        $items = CartItem::with('product')->where('user_id', auth()->id())->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($request, $items) {
            $total = $items->sum(fn($i) => $i->product->price * $i->quantity);

            $order = Order::create([
                'user_id'          => auth()->id(),
                'total'            => $total,
                'status'           => 'pending',
                'shipping_address' => $request->shipping_address,
                'shipping_city'    => $request->shipping_city,
                'shipping_state'   => $request->shipping_state,
                'shipping_zip'     => $request->shipping_zip,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                ]);
                $item->product->decrement('stock', $item->quantity);
            }

            CartItem::where('user_id', auth()->id())->delete();
            
            // Clear session data
            session()->forget(['cart_items', 'cart_subtotal']);
        });

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }
}