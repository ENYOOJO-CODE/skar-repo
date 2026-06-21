@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' — Skar Apparel')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">

    <a href="{{ route('orders.index') }}" class="text-neutral-500 text-sm hover:text-amber-400 transition mb-8 inline-block">← My Orders</a>

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black uppercase tracking-widest">Order #{{ $order->id }}</h1>
            <p class="text-neutral-500 text-sm mt-1">{{ $order->created_at->format('F d, Y') }}</p>
        </div>
        <span class="px-4 py-1.5 text-sm font-bold uppercase rounded
            @if($order->status === 'delivered') bg-green-600/20 text-green-400
            @elseif($order->status === 'cancelled') bg-red-600/20 text-red-400
            @else bg-amber-400/20 text-amber-400 @endif">
            {{ $order->status }}
        </span>
    </div>

    {{-- Items --}}
    <div class="bg-neutral-900 border border-neutral-800 rounded-lg divide-y divide-neutral-800 mb-6">
        @foreach($order->items as $item)
        <div class="flex items-center gap-4 p-5">
            <div class="w-16 h-16 bg-neutral-800 rounded overflow-hidden shrink-0">
                @if($item->product->image)
                    <img src="{{ asset(' . $item->product->image) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-neutral-600 text-xs">No img</div>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold truncate">{{ $item->product->name }}</p>
                <p class="text-neutral-500 text-sm">Qty: {{ $item->quantity }}</p>
            </div>
            <div class="text-right">
                <p class="text-amber-400 font-bold">${{ number_format($item->price * $item->quantity, 2) }}</p>
                <p class="text-neutral-500 text-xs">${{ number_format($item->price, 2) }} each</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Summary --}}
    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6 mb-6">
        <div class="flex justify-between mb-2 text-sm text-neutral-400">
            <span>Subtotal</span>
            <span>${{ number_format($order->total, 2) }}</span>
        </div>
        <div class="flex justify-between mb-2 text-sm text-neutral-400">
            <span>Shipping</span>
            <span class="text-green-400">Free</span>
        </div>
        <div class="flex justify-between font-bold text-lg border-t border-neutral-800 pt-4 mt-4">
            <span>Total</span>
            <span class="text-amber-400">${{ number_format($order->total, 2) }}</span>
        </div>
    </div>

    {{-- Shipping --}}
    <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
        <h2 class="text-xs uppercase tracking-widest text-neutral-500 mb-3">Shipping Address</h2>
        <p class="text-white">{{ $order->shipping_address }}</p>
        <p class="text-neutral-400">
            {{ $order->shipping_city }}@if($order->shipping_state), {{ $order->shipping_state }}@endif
            @if($order->shipping_zip) {{ $order->shipping_zip }}@endif
        </p>
    </div>

</div>
@endsection

