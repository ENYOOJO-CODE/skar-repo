@php
    $waNumber = '2348000000000'; // Replace with Skar Apparel WhatsApp number
    $waMsg = urlencode("Hi Skar Apparel! I'm interested in *{$product->name}* (₦" . number_format($product->price, 0) . "). " . ($product->description ?? '') . " Please let me know availability.");
    $waLink = "https://wa.me/{$waNumber}?text={$waMsg}";
@endphp

<div style="
    position:relative;
    border-radius:20px;
    overflow:hidden;
    background:rgba(250,247,242,0.7);
    backdrop-filter:blur(16px);
    -webkit-backdrop-filter:blur(16px); 
    border:1px solid rgba(107,26,42,0.12);
    box-shadow:0 4px 24px rgba(107,26,42,0.08), 0 1px 0 rgba(255,255,255,0.8) inset;
    transition:all 0.3s cubic-bezier(0.4,0,0.2,1);
    cursor:pointer;
" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 20px 48px rgba(107,26,42,0.18), 0 1px 0 rgba(255,255,255,0.8) inset';this.style.borderColor='rgba(107,26,42,0.35)'"
   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 24px rgba(107,26,42,0.08), 0 1px 0 rgba(255,255,255,0.8) inset';this.style.borderColor='rgba(107,26,42,0.12)'">

    {{-- Image --}}
    <div style="position:relative;aspect-ratio:3/4;overflow:hidden;background:linear-gradient(135deg,#EDE6D6,#d8cfc0);">
        <a href="{{ route('shop.show', $product->slug) }}" style="display:block;width:100%;height:100%;">
            @if($product->image)
            <img src="{{ asset($product->image) }}"
            @else
                <div style="width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;">
                    <i data-lucide="shirt" style="width:52px;height:52px;color:rgba(107,26,42,0.2);"></i>
                    <span style="font-size:0.65rem;color:rgba(107,26,42,0.3);letter-spacing:0.1em;text-transform:uppercase;">Skar Apparel</span>
                </div>
            @endif
        </a>

        {{-- Category badge --}}
        <div style="position:absolute;top:12px;left:12px;background:rgba(107,26,42,0.88);color:#FAF7F2;font-size:0.6rem;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;padding:4px 10px;border-radius:999px;backdrop-filter:blur(8px);">
            {{ $product->category->name }}
        </div>

        {{-- Stock warning --}}
        @if($product->stock > 0 && $product->stock <= 3)
        <div style="position:absolute;top:12px;right:12px;background:rgba(220,38,38,0.88);color:white;font-size:0.6rem;font-weight:700;padding:4px 8px;border-radius:999px;backdrop-filter:blur(8px);">
            Only {{ $product->stock }} left
        </div>
        @endif

        {{-- Quick View overlay --}}
        <div style="position:absolute;inset:0;background:rgba(107,26,42,0.0);display:flex;align-items:center;justify-content:center;opacity:0;transition:all 0.3s;"
             onmouseover="this.style.opacity='1';this.style.background='rgba(107,26,42,0.35)'"
             onmouseout="this.style.opacity='0';this.style.background='rgba(107,26,42,0.0)'">
            <button onclick="openModal({{ $product->id }},'{{ addslashes($product->name) }}','{{ number_format($product->price,2) }}','{{ $product->stock }}','{{ addslashes($product->category->name) }}','{{ $product->description ? addslashes(\Illuminate\Support\Str::limit($product->description,120)) : '' }}','{{ $product->image ? asset($product->image) : '' }}','{{ route('cart.add',$product) }}')"
        </div>
    </div>

    {{-- Glass info panel --}}
    <div style="padding:1.2rem;background:rgba(250,247,242,0.85);backdrop-filter:blur(12px);">
        <a href="{{ route('shop.show', $product->slug) }}" style="text-decoration:none;">
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.15rem;font-weight:700;color:#1a1a1a;margin-bottom:4px;line-height:1.2;">{{ $product->name }}</h3>
        </a>
        @if($product->description)
        <p style="font-size:0.75rem;color:#9a8a7a;line-height:1.5;margin-bottom:10px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $product->description }}</p>
        @endif

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
            <span style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;font-weight:700;color:#6B1A2A;">&#8358;{{ number_format($product->price, 0) }}</span>
            <span style="font-size:0.68rem;font-weight:600;color:{{ $product->stock > 0 ? '#4a7c59' : '#c0392b' }};">
                {{ $product->stock > 0 ? $product->stock.' in stock' : 'Out of stock' }}
            </span>
        </div>

        <div style="display:flex;gap:6px;">
            @auth
            <form method="POST" action="{{ route('cart.add', $product) }}" style="flex:1;">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" style="width:100%;background:#6B1A2A;color:#FAF7F2;border:none;border-radius:10px;padding:9px;font-size:0.78rem;font-weight:700;cursor:pointer;letter-spacing:0.05em;display:flex;align-items:center;justify-content:center;gap:5px;"
                        onmouseover="this.style.background='#4e1220'" onmouseout="this.style.background='#6B1A2A'">
                    <i data-lucide="shopping-bag" style="width:13px;height:13px;"></i> Add to Cart
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" style="flex:1;display:flex;align-items:center;justify-content:center;gap:5px;background:#EDE6D6;color:#6B1A2A;border-radius:10px;padding:9px;font-size:0.78rem;font-weight:700;text-decoration:none;">
                <i data-lucide="log-in" style="width:13px;height:13px;"></i> Login to Buy
            </a>
            @endauth

            {{-- WhatsApp button --}}
            <a href="{{ $waLink }}" target="_blank" rel="noopener"
               style="width:38px;height:38px;border-radius:10px;background:#25D366;display:flex;align-items:center;justify-content:center;flex-shrink:0;text-decoration:none;"
               title="Order via WhatsApp"
               onmouseover="this.style.background='#1da851'" onmouseout="this.style.background='#25D366'">
                <svg viewBox="0 0 24 24" style="width:18px;height:18px;fill:#FAF7F2;" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
            </a>
        </div>
    </div>
</div>

