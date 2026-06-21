@extends('layouts.app')

@section('title', 'Checkout — Skar Apparel')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes pulseGlow {
        0%, 100% { box-shadow: 0 0 20px rgba(251, 191, 36, 0.1); }
        50% { box-shadow: 0 0 40px rgba(251, 191, 36, 0.2); }
    }
    @keyframes shimmerBorder {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    
    .checkout-container {
        animation: fadeInUp 0.6s ease;
    }
    
    .summary-card {
        background: linear-gradient(145deg, #1a1a1a, #0d0d0d);
        border: 1px solid #2a2a2a;
        position: relative;
        overflow: hidden;
    }
    
    .summary-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, #fbbf24, transparent);
        background-size: 200% 100%;
        animation: shimmerBorder 3s infinite;
    }
    
    .summary-card::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(251, 191, 36, 0.03), transparent 70%);
        pointer-events: none;
    }
    
    .form-input {
        background: #111111;
        border: 1px solid #2a2a2a;
        transition: all 0.3s ease;
        color: #f5f5f5;
    }
    
    .form-input:focus {
        border-color: #fbbf24;
        box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
        background: #161616;
    }
    
    .form-input:hover {
        border-color: #3a3a3a;
    }
    
    .form-input.error {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }
    
    .form-label {
        color: #9ca3af;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-weight: 600;
    }
    
    .order-item {
        transition: all 0.2s ease;
        border-bottom: 1px solid #1f1f1f;
    }
    
    .order-item:hover {
        background: rgba(255, 255, 255, 0.02);
        padding-left: 8px;
        padding-right: 8px;
        margin-left: -8px;
        margin-right: -8px;
        border-radius: 6px;
    }
    
    .place-order-btn {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: #0a0a0a;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .place-order-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(251, 191, 36, 0.3);
    }
    
    .place-order-btn:active {
        transform: translateY(0);
    }
    
    .place-order-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
    }
    
    .place-order-btn:hover::before {
        left: 100%;
    }
    
    .secure-badge {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #6b7280;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
    }
    
    .back-link {
        transition: all 0.2s ease;
        color: #6b7280;
    }
    
    .back-link:hover {
        color: #fbbf24;
    }
    
    .divider {
        border: none;
        border-top: 1px solid #1f1f1f;
        margin: 20px 0;
    }
    
    .badge-pending {
        background: #1f1f1f;
        color: #9ca3af;
        padding: 2px 12px;
        border-radius: 999px;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .input-icon-wrapper {
        position: relative;
    }
    
    .input-icon-wrapper svg {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #4b5563;
        width: 18px;
        height: 18px;
    }
    
    .input-icon-wrapper input {
        padding-left: 44px;
    }
    
    .payment-option {
        background: #111111;
        border: 1px solid #2a2a2a;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .payment-option:hover {
        border-color: #4a4a4a;
        background: #161616;
    }
    
    .payment-option input:checked + .payment-option-content {
        border-color: #fbbf24;
    }
    
    .payment-option input:checked ~ .payment-option-check {
        background: #fbbf24;
        border-color: #fbbf24;
    }
    
    @media (max-width: 768px) {
        .checkout-grid {
            grid-template-columns: 1fr;
        }
        .summary-card {
            order: 2;
        }
        .form-section {
            order: 1;
        }
    }
</style>

<div class="checkout-container max-w-6xl mx-auto px-4 py-8 md:py-16">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="font-serif text-4xl md:text-5xl font-light tracking-wide text-white">
                Checkout
            </h1>
            <p class="text-neutral-500 text-sm mt-2 tracking-wide">
                Complete your order with confidence
            </p>
        </div>
        <a href="{{ route('cart.index') }}" class="back-link flex items-center gap-2 text-sm">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Return to Cart
        </a>
    </div>

    <div class="checkout-grid grid md:grid-cols-5 gap-8">

        {{-- Form Section --}}
        <div class="form-section md:col-span-3 space-y-6">
            <form method="POST" action="{{ route('orders.store') }}" id="checkout-form" class="space-y-6">
                @csrf

                {{-- Shipping Information --}}
                <div class="bg-neutral-900/50 border border-neutral-800 rounded-2xl p-6 md:p-8 backdrop-blur-sm">
                    <h2 class="flex items-center gap-3 font-bold uppercase tracking-wider text-xs text-amber-400 mb-6">
                        <span class="w-8 h-8 rounded-full bg-amber-400/10 flex items-center justify-center text-amber-400 font-bold text-sm">1</span>
                        Shipping Information
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label class="form-label block mb-1.5">Street Address</label>
                            <div class="input-icon-wrapper">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <input type="text" name="shipping_address" value="{{ old('shipping_address') }}" required
                                       class="form-input w-full rounded-xl px-4 py-3.5 pl-12 focus:outline-none @error('shipping_address') error @enderror"
                                       placeholder="Enter your street address">
                            </div>
                            @error('shipping_address') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label block mb-1.5">City</label>
                                <div class="input-icon-wrapper">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="2" y="2" width="20" height="20" rx="2.18"/>
                                        <line x1="9" y1="2" x2="9" y2="22"/>
                                        <line x1="15" y1="2" x2="15" y2="22"/>
                                        <line x1="2" y1="9" x2="22" y2="9"/>
                                        <line x1="2" y1="15" x2="22" y2="15"/>
                                    </svg>
                                    <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" required
                                           class="form-input w-full rounded-xl px-4 py-3.5 pl-12 focus:outline-none @error('shipping_city') error @enderror"
                                           placeholder="City">
                                </div>
                                @error('shipping_city') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="form-label block mb-1.5">State</label>
                                <div class="input-icon-wrapper">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                                        <polyline points="2 17 12 22 22 17"/>
                                        <polyline points="2 12 12 17 22 12"/>
                                    </svg>
                                    <input type="text" name="shipping_state" value="{{ old('shipping_state') }}"
                                           class="form-input w-full rounded-xl px-4 py-3.5 pl-12 focus:outline-none"
                                           placeholder="State">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="form-label block mb-1.5">ZIP / Postal Code</label>
                            <div class="input-icon-wrapper">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="2" y="2" width="20" height="20" rx="2.18"/>
                                    <line x1="8" y1="2" x2="8" y2="22"/>
                                    <line x1="16" y1="2" x2="16" y2="22"/>
                                    <line x1="2" y1="8" x2="22" y2="8"/>
                                    <line x1="2" y1="16" x2="22" y2="16"/>
                                </svg>
                                <input type="text" name="shipping_zip" value="{{ old('shipping_zip') }}"
                                       class="form-input w-full rounded-xl px-4 py-3.5 pl-12 focus:outline-none"
                                       placeholder="ZIP code">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="bg-neutral-900/50 border border-neutral-800 rounded-2xl p-6 md:p-8 backdrop-blur-sm">
                    <h2 class="flex items-center gap-3 font-bold uppercase tracking-wider text-xs text-amber-400 mb-6">
                        <span class="w-8 h-8 rounded-full bg-amber-400/10 flex items-center justify-center text-amber-400 font-bold text-sm">2</span>
                        Payment Method
                    </h2>

                    <div class="space-y-3">
                        <label class="payment-option flex items-center gap-4 rounded-xl p-4">
                            <input type="radio" name="payment_method" value="card" checked class="hidden">
                            <div class="w-5 h-5 rounded-full border-2 border-neutral-600 flex items-center justify-center flex-shrink-0">
                                <div class="w-2.5 h-2.5 rounded-full bg-amber-400 opacity-0 peer-checked:opacity-100"></div>
                            </div>
                            <div class="flex-1 flex items-center justify-between">
                                <span class="text-white font-medium">Credit / Debit Card</span>
                                <div class="flex gap-2">
                                    <span class="text-xs text-neutral-500">Visa</span>
                                    <span class="text-xs text-neutral-500">Mastercard</span>
                                    <span class="text-xs text-neutral-500">Amex</span>
                                </div>
                            </div>
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="text-neutral-600">
                                <rect x="1" y="4" width="22" height="16" rx="2"/>
                                <line x1="1" y1="10" x2="23" y2="10"/>
                            </svg>
                        </label>

                        <label class="payment-option flex items-center gap-4 rounded-xl p-4">
                            <input type="radio" name="payment_method" value="bank_transfer" class="hidden">
                            <div class="w-5 h-5 rounded-full border-2 border-neutral-600 flex items-center justify-center flex-shrink-0">
                                <div class="w-2.5 h-2.5 rounded-full bg-amber-400 opacity-0 peer-checked:opacity-100"></div>
                            </div>
                            <div class="flex-1 flex items-center justify-between">
                                <span class="text-white font-medium">Bank Transfer</span>
                                <span class="text-xs text-neutral-500">Direct bank payment</span>
                            </div>
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="text-neutral-600">
                                <rect x="2" y="6" width="20" height="12" rx="2"/>
                                <line x1="2" y1="10" x2="22" y2="10"/>
                                <line x1="6" y1="14" x2="10" y2="14"/>
                            </svg>
                        </label>

                        <label class="payment-option flex items-center gap-4 rounded-xl p-4">
                            <input type="radio" name="payment_method" value="paypal" class="hidden">
                            <div class="w-5 h-5 rounded-full border-2 border-neutral-600 flex items-center justify-center flex-shrink-0">
                                <div class="w-2.5 h-2.5 rounded-full bg-amber-400 opacity-0 peer-checked:opacity-100"></div>
                            </div>
                            <div class="flex-1 flex items-center justify-between">
                                <span class="text-white font-medium">PayPal</span>
                                <span class="text-xs text-neutral-500">Pay with PayPal</span>
                            </div>
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="text-neutral-600">
                                <path d="M7 11H4v10h4v-6h3l2-4h-3v-2h-3v2z"/>
                                <path d="M15 7c0-3-2-5-5-5H6v4h4c2 0 4 1 4 3s-2 3-4 3H6v4h4c3 0 5-2 5-5z"/>
                            </svg>
                        </label>
                    </div>
                </div>

                {{-- Submit Button --}}
                <button type="submit" form="checkout-form"
                        class="place-order-btn w-full rounded-2xl py-4 text-base">
                    <span class="flex items-center justify-center gap-3">
                        Place Order
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </span>
                </button>

                <div class="flex items-center justify-center gap-6 mt-4">
                    <span class="secure-badge">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        Secure Checkout
                    </span>
                    <span class="secure-badge">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        Fast Delivery
                    </span>
                    <span class="secure-badge">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                        </svg>
                        Easy Returns
                    </span>
                </div>
            </form>
        </div>

        {{-- Order Summary --}}
        <div class="md:col-span-2">
            <div class="summary-card rounded-2xl p-6 md:p-8 sticky top-24">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-bold uppercase tracking-wider text-xs text-amber-400">
                        Order Summary
                    </h2>
                    <span class="badge-pending">{{ count($items) }} items</span>
                </div>

                <div class="space-y-0.5 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                    @foreach($items as $item)
                    <div class="order-item flex justify-between items-center py-3 text-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-neutral-800 flex items-center justify-center text-xs text-neutral-500 font-bold">
                                {{ $item->quantity }}
                            </div>
                            <div>
                                <p class="text-white font-medium text-sm">{{ $item->product->name }}</p>
                                <p class="text-neutral-500 text-xs">@ ₦{{ number_format($item->product->price, 0) }}</p>
                            </div>
                        </div>
                        <span class="text-white font-semibold">₦{{ number_format($item->product->price * $item->quantity, 0) }}</span>
                    </div>
                    @endforeach
                </div>

                <hr class="divider">

                {{-- Totals --}}
                <div class="space-y-2.5">
                    <div class="flex justify-between text-sm">
                        <span class="text-neutral-500">Subtotal</span>
                        <span class="text-white">₦{{ number_format($total, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-neutral-500">Shipping</span>
                        <span class="text-amber-400/60 text-xs font-medium tracking-wider">Calculated at checkout</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-neutral-500">Tax</span>
                        <span class="text-white">₦0</span>
                    </div>
                </div>

                <hr class="divider">

                <div class="flex justify-between items-center">
                    <span class="text-neutral-400 text-sm font-medium uppercase tracking-wider">Total</span>
                    <span class="font-serif text-3xl font-light text-amber-400 tracking-wide">
                        ₦{{ number_format($total, 0) }}
                    </span>
                </div>

                {{-- Trust Badges --}}
                <div class="mt-6 pt-6 border-t border-neutral-800">
                    <div class="grid grid-cols-3 gap-2">
                        <div class="text-center">
                            <div class="w-8 h-8 mx-auto rounded-full bg-neutral-800 flex items-center justify-center mb-1.5">
                                <svg width="16" height="16" fill="none" stroke="#fbbf24" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                </svg>
                            </div>
                            <p class="text-[10px] text-neutral-500 tracking-wider uppercase">Secure</p>
                        </div>
                        <div class="text-center">
                            <div class="w-8 h-8 mx-auto rounded-full bg-neutral-800 flex items-center justify-center mb-1.5">
                                <svg width="16" height="16" fill="none" stroke="#fbbf24" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                    <path d="M2 17l10 5 10-5"/>
                                    <path d="M2 12l10 5 10-5"/>
                                </svg>
                            </div>
                            <p class="text-[10px] text-neutral-500 tracking-wider uppercase">Authentic</p>
                        </div>
                        <div class="text-center">
                            <div class="w-8 h-8 mx-auto rounded-full bg-neutral-800 flex items-center justify-center mb-1.5">
                                <svg width="16" height="16" fill="none" stroke="#fbbf24" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                            <p class="text-[10px] text-neutral-500 tracking-wider uppercase">On Time</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Custom Scrollbar --}}
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #2a2a2a;
        border-radius: 999px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #3a3a3a;
    }
</style>

@endsection