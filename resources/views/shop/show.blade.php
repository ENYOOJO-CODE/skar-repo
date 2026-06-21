@extends('layouts.app')

@section('title', $product->name . ' — Skar Apparel')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-12">

    <a href="{{ route('shop.index') }}" class="text-neutral-500 text-sm hover:text-amber-400 transition mb-8 inline-block">← Back to Shop</a>

    <div class="grid md:grid-cols-2 gap-12">
        {{-- Image --}}
        <div class="aspect-square bg-neutral-900 rounded-lg overflow-hidden border border-neutral-800">
            @if($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-neutral-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            @endif
        </div>

        {{-- Details --}}
        <div class="flex flex-col justify-center">
            <p class="text-amber-400 text-xs uppercase tracking-widest mb-2">{{ $product->category->name }}</p>
            <h1 class="text-4xl font-black uppercase mb-4">{{ $product->name }}</h1>
            <p class="text-3xl font-bold text-amber-400 mb-6">₦{{ number_format($product->price, 0) }}</p>

            @if($product->description)
                <p class="text-neutral-400 leading-relaxed mb-8">{{ $product->description }}</p>
            @endif

            <p class="text-sm mb-6 {{ $product->stock > 0 ? 'text-green-400' : 'text-red-400' }}">
                {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
            </p>

            @if($product->stock > 0)
                @auth
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="flex gap-3">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                               class="w-20 bg-neutral-900 border border-neutral-700 rounded px-3 py-2 text-center text-white focus:outline-none focus:border-amber-400">
                        <button class="flex-1 bg-amber-400 text-black font-bold uppercase tracking-widest py-3 hover:bg-amber-300 transition rounded">
                            Add to Cart
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="block text-center bg-amber-400 text-black font-bold uppercase tracking-widest py-3 hover:bg-amber-300 transition rounded">
                        Login to Purchase
                    </a>
                @endauth
            @endif
        </div>
    </div>

    {{-- Related --}}
    @if($related->count())
    <div class="mt-20">
        <h2 class="text-xl font-bold uppercase tracking-widest mb-8">You Might Also Like</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($related as $relatedProduct)
                @include('partials.product-card', ['product' => $relatedProduct])
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection