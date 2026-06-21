@extends('layouts.app')

@section('title', 'My Orders — Skar Apparel')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-black uppercase tracking-widest mb-10">My Orders</h1>

    @if($orders->isEmpty())
        <div class="text-center py-24 text-neutral-500">
            <p class="text-lg mb-4">You haven't placed any orders yet.</p>
            <a href="{{ route('shop.index') }}" class="text-amber-400 hover:underline">Start Shopping →</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
            <div class="bg-neutral-900 border border-neutral-800 rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-xs text-neutral-500 uppercase tracking-wider">Order #{{ $order->id }}</p>
                        <p class="text-sm text-neutral-400 mt-1">{{ $order->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-amber-400">&#8358;{{ number_format($order->total, 2) }}</p>
                        <span class="inline-block mt-2 px-3 py-1 text-xs font-bold uppercase rounded
                            @if($order->status === 'delivered') bg-green-600/20 text-green-400
                            @elseif($order->status === 'cancelled') bg-red-600/20 text-red-400
                            @else bg-amber-400/20 text-amber-400 @endif">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>
                <div class="border-t border-neutral-800 pt-4">
                    <p class="text-sm text-neutral-400">
                        <span class="text-neutral-500">Ship to:</span>
                        {{ $order->shipping_address }}, {{ $order->shipping_city }}
                        @if($order->shipping_state), {{ $order->shipping_state }}@endif
                        @if($order->shipping_zip) {{ $order->shipping_zip }}@endif
                    </p>
                    <a href="{{ route('orders.show', $order) }}" class="text-amber-400 text-sm hover:underline mt-3 inline-block">
                        View Details →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

