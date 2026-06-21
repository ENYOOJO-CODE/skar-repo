@extends('layouts.app')

@section('content')

<style>
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes slideDown {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(20px); }
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    .cart-item {
        transition: all 0.3s ease;
    }
    .cart-item:hover {
        background: rgba(250, 247, 242, 0.5);
        border-radius: 16px;
        padding-left: 16px;
        padding-right: 16px;
        margin-left: -16px;
        margin-right: -16px;
    }
    .cart-item-removing {
        animation: slideDown 0.3s ease forwards;
    }
    .quantity-btn {
        transition: all 0.2s ease;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 1px solid #e0d8d0;
        background: white;
        cursor: pointer;
        font-size: 16px;
        color: #1a1a1a;
        user-select: none;
    }
    .quantity-btn:hover {
        background: #6B1A2A;
        border-color: #6B1A2A;
        color: white;
        transform: scale(1.05);
    }
    .quantity-btn:active {
        transform: scale(0.95);
    }
    .quantity-btn:disabled {
        opacity: 0.4;
        cursor: not-allowed;
        transform: none;
    }
    .quantity-input {
        width: 48px;
        text-align: center;
        border: none;
        background: transparent;
        font-size: 1rem;
        font-weight: 500;
        color: #1a1a1a;
        outline: none;
        padding: 8px 0;
    }
    .quantity-input::-webkit-inner-spin-button,
    .quantity-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .quantity-input {
        -moz-appearance: textfield;
    }

    .remove-btn {
        transition: all 0.2s ease;
        opacity: 0.3;
        cursor: pointer;
        padding: 6px;
        border-radius: 50%;
        border: none;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .remove-btn:hover {
        opacity: 1;
        background: #fdf0f2;
        transform: scale(1.1);
    }
    .remove-btn:active {
        transform: scale(0.9);
    }

    .summary-card {
        transition: all 0.3s ease;
        position: sticky;
        top: 24px;
    }
    @media (max-width: 768px) {
        .summary-card {
            position: relative;
            top: 0;
        }
    }

    .checkout-btn {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(107, 26, 42, 0.3);
    }
    .checkout-btn:active {
        transform: translateY(0);
    }

    .toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #1a5c35;
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: fadeIn 0.3s ease;
        z-index: 10000;
        max-width: 360px;
    }
    @media (max-width: 480px) {
        .toast {
            bottom: 16px;
            right: 16px;
            left: 16px;
            max-width: none;
            padding: 14px 18px;
            font-size: 0.85rem;
        }
    }

    .loading-shimmer {
        background: linear-gradient(90deg, #f0ede8 25%, #e8e3dc 50%, #f0ede8 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
        border-radius: 4px;
    }

    .cart-grid {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 40px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .cart-grid {
            grid-template-columns: 1fr 280px;
            gap: 32px;
        }
    }
    @media (max-width: 768px) {
        .cart-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }
    }

    .cart-items-container {
        border-top: 1px solid #ede8e0;
    }
    .cart-item {
        display: flex;
        gap: 20px;
        padding: 28px 0;
        border-bottom: 1px solid #ede8e0;
    }
    @media (max-width: 480px) {
        .cart-item {
            flex-direction: column;
            gap: 16px;
            padding: 20px 0;
        }
    }

    .product-image {
        width: 96px;
        height: 120px;
        border-radius: 14px;
        overflow: hidden;
        background: #EDE6D6;
        flex-shrink: 0;
    }
    @media (max-width: 480px) {
        .product-image {
            width: 100%;
            height: 200px;
        }
    }

    .product-details {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    @media (max-width: 480px) {
        .product-details {
            gap: 12px;
        }
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    @media (max-width: 480px) {
        .quantity-controls {
            flex-wrap: wrap;
        }
    }

    .item-actions {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    @media (max-width: 480px) {
        .item-actions {
            justify-content: space-between;
            width: 100%;
        }
    }

    .empty-state {
        text-align: center;
        padding: 100px 0;
    }
    @media (max-width: 480px) {
        .empty-state {
            padding: 60px 0;
        }
        .empty-state h2 {
            font-size: 1.8rem;
        }
    }

    .page-header {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 40px;
    }
    @media (max-width: 480px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        .page-header h1 {
            font-size: 1.8rem !important;
        }
    }
</style>

<div id="skar-modal" style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;background:rgba(10,5,5,0.5);backdrop-filter:blur(8px);animation:fadeIn 0.3s ease;">
    <div style="background:#FAF7F2;border-radius:24px;padding:48px 40px;max-width:400px;width:90%;text-align:center;box-shadow:0 32px 80px rgba(0,0,0,0.2);animation:slideUp 0.3s ease;">
        <div style="width:64px;height:64px;border-radius:50%;background:#fdf0f2;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <svg width="28" height="28" fill="none" stroke="#6B1A2A" stroke-width="1.8" viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/>
            </svg>
        </div>
        <p style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;color:#1a1a1a;margin:0 0 8px;font-weight:500;">Remove item?</p>
        <p style="font-size:0.9rem;color:#999;margin:0 0 32px;line-height:1.6;">This piece will be removed from your cart. You can always add it back.</p>
        <div style="display:flex;gap:12px;">
            <button onclick="closeSkarModal()"
                    style="flex:1;padding:14px;border:1px solid #e0d8d0;border-radius:999px;background:none;color:#888;font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;cursor:pointer;transition:all 0.2s;">
                Cancel
            </button>
            <button id="skar-confirm-btn"
                    style="flex:1;padding:14px;border:none;border-radius:999px;background:#6B1A2A;color:#FAF7F2;font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;cursor:pointer;transition:all 0.2s;">
                Remove
            </button>
        </div>
    </div>
</div>

<div id="toast" style="display:none;"></div>

<div style="max-width:1200px;margin:56px auto;padding:0 24px;">

    <div class="page-header">
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:2.2rem;font-weight:400;color:#1a1a1a;margin:0;letter-spacing:0.04em;">
            Your Cart
        </h1>
        @if(!$items->isEmpty())
            <span id="item-count" style="font-size:0.8rem;color:#aaa;letter-spacing:0.12em;text-transform:uppercase;">
                {{ $items->count() }} {{ Str::plural('piece', $items->count()) }}
            </span>
        @endif
    </div>

    @if(session('success'))
        <div style="display:flex;align-items:center;gap:10px;background:#f0faf4;border:1px solid #b6e4c7;color:#1a5c35;padding:13px 18px;border-radius:12px;margin-bottom:28px;font-size:0.88rem;animation:fadeIn 0.3s ease;">
            <svg width="16" height="16" fill="none" stroke="#1a5c35" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20 6L9 17l-5-5"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="display:flex;align-items:center;gap:10px;background:#fdf0f2;border:1px solid #f5c6cb;color:#6B1A2A;padding:13px 18px;border-radius:12px;margin-bottom:28px;font-size:0.88rem;animation:fadeIn 0.3s ease;">
            <svg width="16" height="16" fill="none" stroke="#6B1A2A" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    @if($items->isEmpty())

        <div class="empty-state">
            <div style="width:80px;height:80px;border-radius:50%;background:#f4ede8;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;">
                <svg width="32" height="32" fill="none" stroke="#6B1A2A" stroke-width="1.4" viewBox="0 0 24 24" opacity="0.5">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>
                </svg>
            </div>
            <h2 style="font-family:'Cormorant Garamond',serif;font-size:2rem;color:#888;margin:0 0 8px;">Your cart is empty</h2>
            <p style="font-size:0.9rem;color:#bbb;margin:0 0 32px;">Discover pieces made for you.</p>
            <a href="{{ url('/') }}"
               style="display:inline-block;background:#6B1A2A;color:#FAF7F2;padding:14px 40px;border-radius:999px;font-size:0.75rem;letter-spacing:0.18em;text-transform:uppercase;text-decoration:none;transition:all 0.3s ease;">
                Continue Shopping
            </a>
        </div>

    @else

        <div class="cart-grid">

            <div>
                <div class="cart-items-container" id="cart-items-container">
                    @foreach($items as $item)
                    <div class="cart-item" data-item-id="{{ $item->id }}" data-price="{{ $item->product->price }}">
                        <div class="product-image">
                            @if($item->product->image)
                                <img src="{{ asset($item->product->image) }}"
                                     alt="{{ $item->product->name }}"
                                     style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                    <svg width="32" height="32" fill="none" stroke="rgba(107,26,42,0.25)" stroke-width="1.5" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="M21 15l-5-5L5 21"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="product-details">
                            <div>
                                <p style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;font-weight:500;color:#1a1a1a;margin:0 0 4px;">
                                    {{ $item->product->name }}
                                </p>
                                <p style="font-size:0.82rem;color:#aaa;margin:0;letter-spacing:0.06em;">
                                    ₦{{ number_format($item->product->price) }} each
                                </p>
                            </div>

                            <div class="item-actions">
                                <div class="quantity-controls">
                                    <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, -1)" aria-label="Decrease quantity">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <line x1="5" y1="12" x2="19" y2="12"/>
                                        </svg>
                                    </button>
                                    <input type="number" 
                                           class="quantity-input" 
                                           id="qty-{{ $item->id }}"
                                           value="{{ $item->quantity }}" 
                                           min="1" 
                                           max="99"
                                           data-item-id="{{ $item->id }}"
                                           onchange="updateQuantityInput(this)">
                                    <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, 1)" aria-label="Increase quantity">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                                        </svg>
                                    </button>
                                </div>

                                <div style="display:flex;align-items:center;gap:20px;">
                                    <span class="line-total" id="line-total-{{ $item->id }}" 
                                          style="font-family:'Cormorant Garamond',serif;font-size:1.15rem;color:#1a1a1a;font-weight:500;min-width:80px;">
                                        ₦{{ number_format($item->product->price * $item->quantity) }}
                                    </span>
                                    <button class="remove-btn" 
                                            onclick="openSkarModal({{ $item->id }})"
                                            title="Remove item">
                                        <svg width="18" height="18" fill="none" stroke="#6B1A2A" stroke-width="1.8" viewBox="0 0 24 24">
                                            <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="summary-card">
                <div style="background:#FAF7F2;border:1px solid #ede8e0;border-radius:20px;padding:32px;">
                    <p style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;color:#1a1a1a;margin:0 0 24px;letter-spacing:0.05em;">
                        Order Summary
                    </p>

                    <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                        <span style="font-size:0.83rem;color:#888;">Subtotal</span>
                        <span id="subtotal-display" style="font-size:0.9rem;color:#1a1a1a;font-weight:500;">
                            ₦{{ number_format($subtotal) }}
                        </span>
                    </div>

                    <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                        <span style="font-size:0.83rem;color:#888;">Shipping</span>
                        <span style="font-size:0.83rem;color:#aaa;font-style:italic;">Calculated at checkout</span>
                    </div>

                    <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                        <span style="font-size:0.83rem;color:#888;">Tax</span>
                        <span style="font-size:0.83rem;color:#1a1a1a;">₦0</span>
                    </div>

                    <div style="border-top:1px solid #e5e0d8;margin:20px 0;"></div>

                    <div style="display:flex;justify-content:space-between;margin-bottom:28px;">
                        <span style="font-family:'Cormorant Garamond',serif;font-size:1.05rem;color:#1a1a1a;">Total</span>
                        <span id="total-display" style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;font-weight:500;color:#6B1A2A;">
                            ₦{{ number_format($subtotal) }}
                        </span>
                    </div>

                    <a href="{{ route('checkout') }}"
                       class="checkout-btn"
                       style="display:flex;align-items:center;justify-content:center;gap:12px;background:#6B1A2A;color:#FAF7F2;padding:16px;border-radius:999px;font-size:0.75rem;letter-spacing:0.18em;text-transform:uppercase;text-decoration:none;margin-bottom:12px;transition:all 0.3s ease;">
                        <span>Proceed to Checkout</span>
                        <span style="background:rgba(255,255,255,0.15);padding:4px 14px;border-radius:999px;font-weight:500;">
                            ₦{{ number_format($subtotal) }}
                        </span>
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                    
                    <a href="{{ url('/') }}"
                       style="display:block;text-align:center;color:#aaa;font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;text-decoration:none;padding:8px 0;transition:color 0.2s;">
                        Continue Shopping
                    </a>
                </div>
            </div>

        </div>

    @endif
</div>

<script>
    let skarTargetId = null;
    let isSubmitting = false;

    function openSkarModal(itemId) {
        skarTargetId = itemId;
        const modal = document.getElementById('skar-modal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeSkarModal() {
        skarTargetId = null;
        document.getElementById('skar-modal').style.display = 'none';
        document.body.style.overflow = '';
    }

    document.getElementById('skar-confirm-btn').addEventListener('click', function() {
        if (!skarTargetId || isSubmitting) return;
        
        isSubmitting = true;
        this.disabled = true;
        this.textContent = 'Removing...';
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/cart/remove/${skarTargetId}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    });

    document.getElementById('skar-modal').addEventListener('click', function(e) {
        if (e.target === this) closeSkarModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeSkarModal();
    });

    function updateQuantity(itemId, change) {
        const input = document.getElementById(`qty-${itemId}`);
        let newVal = parseInt(input.value) + change;
        if (newVal < 1) newVal = 1;
        if (newVal > 99) newVal = 99;
        input.value = newVal;
        updateQuantityInput(input);
    }

    function updateQuantityInput(input) {
        const itemId = input.dataset.itemId;
        let val = parseInt(input.value);
        if (isNaN(val) || val < 1) val = 1;
        if (val > 99) val = 99;
        input.value = val;
        
        clearTimeout(input._timeout);
        input._timeout = setTimeout(() => {
            updateCartItem(itemId, val);
        }, 500);
    }

    function updateCartItem(itemId, quantity) {
        const itemElement = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
        itemElement.style.opacity = '0.6';
        
        fetch(`/cart/update/${itemId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const lineTotal = document.getElementById(`line-total-${itemId}`);
                if (lineTotal) {
                    lineTotal.textContent = `₦${formatNumber(data.line_total)}`;
                }
                
                document.getElementById('subtotal-display').textContent = `₦${formatNumber(data.subtotal)}`;
                document.getElementById('total-display').textContent = `₦${formatNumber(data.total)}`;
                
                const itemCount = document.getElementById('item-count');
                if (itemCount) {
                    const count = data.item_count;
                    itemCount.textContent = `${count} ${count === 1 ? 'piece' : 'pieces'}`;
                }
                
                showToast('Cart updated successfully!');
            } else {
                showToast('Failed to update cart. Please try again.', 'error');
                const input = document.getElementById(`qty-${itemId}`);
                input.value = data.current_quantity || 1;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            itemElement.style.opacity = '1';
        });
    }

    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const colors = {
            success: '#1a5c35',
            error: '#6B1A2A',
            info: '#2c3e50'
        };
        const icons = {
            success: '✓',
            error: '✕',
            info: 'ℹ'
        };
        
        toast.style.display = 'flex';
        toast.style.background = colors[type] || colors.info;
        toast.innerHTML = `
            <span style="font-weight:bold;font-size:1.2rem;">${icons[type] || 'ℹ'}</span>
            <span>${message}</span>
        `;
        
        clearTimeout(toast._timeout);
        toast._timeout = setTimeout(() => {
            toast.style.display = 'none';
        }, 3000);
    }

    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    document.querySelectorAll('.quantity-btn').forEach(btn => {
        btn.addEventListener('touchstart', function(e) {
            e.preventDefault();
        });
    });

    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('blur', function() {
            let val = parseInt(this.value);
            if (isNaN(val) || val < 1) val = 1;
            if (val > 99) val = 99;
            this.value = val;
            updateCartItem(this.dataset.itemId, val);
        });
    });
</script>

@endsection