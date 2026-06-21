@extends('layouts.app')
@section('title', 'Shop — Skar Apparel')
@section('content')

{{-- SHOP HERO --}}
<div style="background:#6B1A2A; padding:4rem 1.5rem 3rem; text-align:center; position:relative; overflow:hidden;">
    <div style="position:absolute;top:-80px;left:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,0.04);"></div>
    <div style="position:absolute;bottom:-60px;right:-40px;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,0.03);"></div>
    <p style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.4em;color:rgba(250,247,242,0.5);font-weight:600;margin-bottom:0.8rem;position:relative;">Skar Apparel</p>
    <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,6vw,4.5rem);font-weight:700;color:#FAF7F2;margin-bottom:1rem;position:relative;">The Collection</h1>
    <p style="font-size:0.9rem;color:rgba(250,247,242,0.65);max-width:400px;margin:0 auto 2rem;line-height:1.7;position:relative;">Premium pieces crafted for the modern Nigerian woman.</p>

    {{-- Search bar --}}
    <form method="GET" action="{{ route('shop.index') }}" style="max-width:500px;margin:0 auto;display:flex;gap:8px;position:relative;">
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search pieces..."
               style="flex:1;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.25);border-radius:999px;padding:12px 22px;color:#FAF7F2;font-size:0.875rem;outline:none;"
               onfocus="this.style.borderColor='rgba(255,255,255,0.6)'" onblur="this.style.borderColor='rgba(255,255,255,0.25)'"
               placeholder="Search pieces...">
        <button type="submit" style="background:#FAF7F2;color:#6B1A2A;border:none;border-radius:999px;padding:12px 24px;font-size:0.875rem;font-weight:700;cursor:pointer;"
                onmouseover="this.style.background='#EDE6D6'" onmouseout="this.style.background='#FAF7F2'">Search</button>
    </form>
</div>

{{-- CATEGORY TABS --}}
<div style="background:#FAF7F2;border-bottom:1px solid #e0d8c8;position:sticky;top:68px;z-index:40;">
    <div style="max-width:1280px;margin:0 auto;padding:0 1.5rem;display:flex;gap:4px;overflow-x:auto;scrollbar-width:none;">
        @php
            $tabs = [
                ['label'=>'All',       'slug'=>null,        'icon'=>'layout-grid'],
                ['label'=>'Dresses',   'slug'=>'dresses',   'icon'=>'sparkles'],
                ['label'=>'Trousers',  'slug'=>'bottoms',   'icon'=>'scissors'],
                ['label'=>'Gowns',     'slug'=>'dresses',   'icon'=>'star'],
                ['label'=>'Tops',      'slug'=>'tops',      'icon'=>'shirt'],
                ['label'=>'Outerwear', 'slug'=>'outerwear', 'icon'=>'wind'],
            ];
        @endphp
        @foreach($tabs as $tab)
        @php $active = request('category') === $tab['slug'] || ($tab['slug'] === null && !request('category')); @endphp
        <a href="{{ route('shop.index', $tab['slug'] ? ['category'=>$tab['slug']] : []) }}"
           style="display:flex;align-items:center;gap:6px;padding:14px 20px;font-size:0.82rem;font-weight:600;text-decoration:none;white-space:nowrap;border-bottom:3px solid {{ $active ? '#6B1A2A' : 'transparent' }};color:{{ $active ? '#6B1A2A' : '#9a8a7a' }};transition:all 0.2s;"
           onmouseover="this.style.color='#6B1A2A'" onmouseout="this.style.color='{{ $active ? '#6B1A2A' : '#9a8a7a' }}'">
            <i data-lucide="{{ $tab['icon'] }}" style="width:15px;height:15px;"></i> {{ $tab['label'] }}
        </a>
        @endforeach
    </div>
</div>

{{-- MAIN CONTENT --}}
<div style="max-width:1280px;margin:0 auto;padding:3rem 1.5rem 5rem;">

    {{-- Results count --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;">
        <p style="font-size:0.85rem;color:#9a8a7a;">
            @if(request('search'))
                Results for "<strong style="color:#1a1a1a;">{{ request('search') }}</strong>"
            @elseif(request('category'))
                Showing <strong style="color:#1a1a1a;">{{ ucfirst(request('category')) }}</strong>
            @else
                All Pieces
            @endif
            — <span style="color:#6B1A2A;font-weight:600;">{{ $products->total() }} items</span>
        </p>
        @if(request('search') || request('category'))
        <a href="{{ route('shop.index') }}" style="font-size:0.8rem;color:#6B1A2A;text-decoration:underline;">Clear filters</a>
        @endif
    </div>

    @if($products->isEmpty())
        <div style="text-align:center;padding:6rem 1rem;">
            <p style="font-family:'Cormorant Garamond',serif;font-size:2rem;color:#c4b5a5;margin-bottom:1rem;">No pieces found</p>
            <a href="{{ route('shop.index') }}" style="color:#6B1A2A;font-size:0.875rem;text-decoration:underline;">Browse all items</a>
        </div>
    @else
        {{-- Glass product grid --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;">
            @foreach($products as $product)
            <div style="background:#FAF7F2;border:1.5px solid #e0d8c8;border-radius:20px;overflow:hidden;transition:all 0.25s;box-shadow:0 2px 12px rgba(107,26,42,0.06);"
                 onmouseover="this.style.borderColor='#6B1A2A';this.style.boxShadow='0 8px 32px rgba(107,26,42,0.15)';this.style.transform='translateY(-4px)'"
                 onmouseout="this.style.borderColor='#e0d8c8';this.style.boxShadow='0 2px 12px rgba(107,26,42,0.06)';this.style.transform='translateY(0)'">

                {{-- Image --}}
                <a href="{{ route('shop.show', $product->slug) }}" style="display:block;text-decoration:none;">
                    <div style="aspect-ratio:3/4;background:linear-gradient(135deg,#EDE6D6 0%,#d8cfc0 100%);position:relative;overflow:hidden;">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                                 style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s;"
                                 onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                        @else
                            <div style="width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:48px;height:48px;color:#b8a898;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                        @endif
                        {{-- Category badge --}}
                        <div style="position:absolute;top:12px;left:12px;background:rgba(107,26,42,0.85);color:#FAF7F2;font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;padding:4px 10px;border-radius:999px;backdrop-filter:blur(4px);">
                            {{ $product->category->name }}
                        </div>
                        {{-- Stock badge --}}
                        @if($product->stock <= 3 && $product->stock > 0)
                        <div style="position:absolute;top:12px;right:12px;background:rgba(220,38,38,0.85);color:white;font-size:0.6rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;padding:4px 8px;border-radius:999px;">
                            Only {{ $product->stock }} left
                        </div>
                        @endif
                    </div>
                </a>

                {{-- Glass info panel --}}
                <div style="padding:1.2rem;background:rgba(250,247,242,0.95);backdrop-filter:blur(8px);">
                    <a href="{{ route('shop.show', $product->slug) }}" style="text-decoration:none;">
                        <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;font-weight:700;color:#1a1a1a;margin-bottom:4px;line-height:1.2;">{{ $product->name }}</h3>
                    </a>
                    @if($product->description)
                    <p style="font-size:0.78rem;color:#9a8a7a;line-height:1.5;margin-bottom:10px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $product->description }}</p>
                    @endif
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <span style="font-family:'Cormorant Garamond',serif;font-size:1.4rem;font-weight:700;color:#6B1A2A;">&#8358;{{ number_format($product->price, 0) }}</span>
                        <span style="font-size:0.72rem;color:{{ $product->stock > 0 ? '#4a7c59' : '#c0392b' }};font-weight:600;">
                            {{ $product->stock > 0 ? $product->stock.' in stock' : 'Out of stock' }}
                        </span>
                    </div>
                    <div style="display:flex;gap:8px;">
                        @auth
                        <form method="POST" action="{{ route('cart.add', $product) }}" style="flex:1;">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" style="width:100%;background:#6B1A2A;color:#FAF7F2;border:none;border-radius:10px;padding:10px;font-size:0.8rem;font-weight:700;cursor:pointer;letter-spacing:0.05em;transition:background 0.2s;"
                                    onmouseover="this.style.background='#4e1220'" onmouseout="this.style.background='#6B1A2A'">
                                Add to Cart
                            </button>
                        </form>
                        <button onclick="openModal({{ $product->id }},'{{ addslashes($product->name) }}','{{ number_format($product->price,2) }}','{{ $product->stock }}','{{ addslashes($product->category->name) }}','{{ $product->description ? addslashes(\Illuminate\Support\Str::limit($product->description,120)) : '' }}','{{ $product->image ? asset($product->image) : '' }}','{{ route('cart.add',$product) }}')"
                                style="width:40px;height:40px;border-radius:10px;border:1.5px solid #e0d8c8;background:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#6B1A2A;transition:all 0.2s;flex-shrink:0;"
                                onmouseover="this.style.borderColor='#6B1A2A';this.style.background='#FAF7F2'" onmouseout="this.style.borderColor='#e0d8c8';this.style.background='none'">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                        @else
                        <a href="{{ route('login') }}" style="flex:1;display:block;text-align:center;background:#EDE6D6;color:#6B1A2A;border-radius:10px;padding:10px;font-size:0.8rem;font-weight:700;text-decoration:none;border:1.5px solid #e0d8c8;">
                            Login to Buy
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div style="margin-top:3rem;display:flex;justify-content:center;">
            {{ $products->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection

