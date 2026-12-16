@extends('front.layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

    .cart-page {
        background: #FAF6EF;
        min-height: 100vh;
        padding: 40px 16px 100px;
    }

    .cart-wrap {
        max-width: 1280px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 260px 1fr 360px;
        gap: 24px;
        align-items: start;
    }

    /* ── Eyebrow + Title ── */
    .cart-eyebrow {
        color: #D9582B;
        font-weight: 700;
        font-size: 12px;
        letter-spacing: .1em;
        text-transform: uppercase;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .cart-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -.4px;
        color: #1A1411;
        margin: 0 0 4px;
    }
    .cart-subtitle {
        color: #8A7F77;
        font-size: 14px;
        margin-bottom: 24px;
    }

    /* ── Main card ── */
    .cart-card {
        background: #fff;
        border-radius: 22px;
        border: 1px solid #E8DFD2;
        box-shadow: 0 2px 10px rgba(13,13,13,0.03);
        padding: 8px 24px;
    }

    /* ── Cart item ── */
    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: start;
        gap: 16px;
        padding: 20px 0;
        border-bottom: 1px solid #E8DFD2;
        transition: background .15s;
    }
    .cart-item:last-of-type { border-bottom: none; }

    .cart-item-img-wrap {
        position: relative;
        flex-shrink: 0;
    }
    .cart-item-img {
        width: 84px; height: 84px;
        border-radius: 16px;
        object-fit: cover;
        border: 1px solid #E8DFD2;
    }

    /* veg/non-veg indicator dot on image */
    .product-type-badge {
        position: absolute;
        top: -6px;
        left: -6px;
        width: 18px; height: 18px;
        border-radius: 4px;
        background: #fff;
        border: 1.5px solid #1F7A4D;
        display: flex; align-items: center; justify-content: center;
    }
    .product-type-badge.nonveg { border-color: #C0392B; }
    .product-type-badge.bev { border-color: #D9582B; }
    .product-type-badge .dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: #1F7A4D;
    }
    .product-type-badge.nonveg .dot { background: #C0392B; }
    .product-type-badge.bev .dot { background: #D9582B; }

    .cart-item-name {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #1A1411;
        margin-bottom: 4px;
        letter-spacing: -.2px;
    }
    .cart-item-variant {
        font-size: 12.5px;
        color: #9CA3AF;
        font-weight: 500;
        margin-bottom: 10px;
    }

    /* qty stepper — matches design system tokens */
    .qty-row {
        display: flex;
        align-items: center;
        gap: 0;
        border: 1.5px solid #E8DFD2;
        border-radius: 12px;
        overflow: hidden;
        width: fit-content;
        background: #fff;
    }
    .qty-btn {
        width: 32px; height: 32px;
        display: flex; align-items: center; justify-content: center;
        text-decoration: none;
        font-size: 17px; font-weight: 700;
        transition: background .15s, color .15s;
    }
    .qty-btn.minus { background: #FAF6EF; color: #1A1411; }
    .qty-btn.minus:hover { background: #ECEAE3; }
    .qty-btn.plus  { background: #D9582B; color: #fff; }
    .qty-btn.plus:hover  { background: #c42d0b; }
    .qty-num {
        min-width: 38px;
        text-align: center;
        font-size: 14px; font-weight: 700;
        color: #1A1411;
        height: 32px; line-height: 32px;
        background: #fff;
    }

    .cart-item-price {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: #D9582B;
        white-space: nowrap;
        text-align: right;
    }
    .cart-item-each {
        font-size: 12px;
        color: #9CA3AF;
        margin-top: 2px;
    }
    .cart-remove {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 10px;
        color: #9CA3AF;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: color .15s;
    }
    .cart-remove:hover { color: #C0392B; }
    .cart-remove svg { width: 12px; height: 12px; }

    /* ── Order summary sidebar (sticky) ── */
    .summary-card {
        background: #fff;
        border-radius: 22px;
        border: 1px solid #E8DFD2;
        box-shadow: 0 2px 10px rgba(13,13,13,0.03);
        padding: 28px;
        position: sticky;
        top: 90px;
    }
    .summary-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: #1A1411;
        margin-bottom: 18px;
        letter-spacing: -.2px;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 9px 0;
        font-size: 14px;
        color: #8A7F77;
    }
    .summary-row span:last-child {
        font-weight: 600;
        color: #1A1411;
    }
    .summary-row.discount span:last-child { color: #1F7A4D; }

    .summary-divider {
        border-top: 1px dashed #E5E7EB;
        margin: 14px 0;
    }

    .summary-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 4px;
    }
    .summary-total-label {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #1A1411;
    }
    .summary-total-value {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #D9582B;
        letter-spacing: -.3px;
    }

    .zero-commission-strip {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #FAF6EF;
        border: 1px solid #F0E4D8;
        border-radius: 14px;
        padding: 12px 14px;
        margin: 18px 0;
    }
    .zero-commission-strip svg { flex-shrink: 0; color: #D9582B; width: 20px; height: 20px; }
    .zero-commission-strip p {
        font-size: 12px;
        color: #8A7F77;
        line-height: 1.4;
        margin: 0;
    }
    .zero-commission-strip strong { color: #1A1411; }

    .btn-primary {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: #D9582B;
        color: #fff;
        border-radius: 14px;
        padding: 16px 20px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        width: 100%;
        border: none;
        cursor: pointer;
        transition: background .2s, transform .15s;
        margin-top: 4px;
    }
    .btn-primary:hover { background: #c42d0b; transform: translateY(-1px); color: #fff; }
    .btn-primary svg { width: 18px; height: 18px; }

    .secure-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 11.5px;
        color: #9CA3AF;
        margin-top: 14px;
    }
    .secure-note svg { width: 13px; height: 13px; }

    /* ── Empty state ── */
    .cart-empty {
        text-align: center;
        padding: 70px 20px;
    }
    .cart-empty-icon-wrap {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: #FAF6EF;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
    }
    .cart-empty-icon-wrap svg { width: 36px; height: 36px; color: #D9582B; }
    .cart-empty h3 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 20px; font-weight: 700; color: #1A1411; margin-bottom: 6px;
    }
    .cart-empty p { color: #9CA3AF; font-size: 14px; margin-bottom: 22px; }
    .cart-empty .btn-black {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #1A1411;
        color: #fff;
        border-radius: 12px;
        padding: 13px 26px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: background .2s;
    }
    .cart-empty .btn-black:hover { background: #2a2a2a; color: #fff; }

    .mob-page-title {
        display: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #1A1411;
        margin-bottom: 18px;
        letter-spacing: -.3px;
    }

    @media(max-width: 1100px) {
        .cart-wrap { grid-template-columns: 240px 1fr; }
        .summary-card { grid-column: 1 / -1; position: static; }
    }
    @media(max-width: 900px) {
        .cart-wrap { grid-template-columns: 1fr; }
    }
    @media(max-width: 640px) {
        .cart-page { padding: 20px 14px 100px; }
        .mob-page-title { display: block; }
        .cart-title { display: none; }
        .cart-subtitle { display: none; }
        .cart-card { padding: 6px 16px; }
        .cart-item { flex-wrap: wrap; }
        .cart-item-img { width: 68px; height: 68px; }
        .summary-card { padding: 20px; }
    }
</style>



<div class="cart-page">
    <div class="cart-wrap">

        {{-- SIDEBAR --}}
        
        <div>
            @auth
            @include('front.layouts.user-sidebar')
            @endauth
        </div>
        

        {{-- CONTENT --}}
        <div>
            <div class="mob-page-title">My Cart</div>

            <div class="cart-eyebrow" style="display:none;" id="desktopEyebrow">
                <i data-lucide="shopping-bag" style="width:14px;height:14px;"></i>
                YOUR ORDER
            </div>

            <div class="cart-card">

                {{-- @php $total = 0; @endphp --}}
                @php
                $subtotal = 0;
                $delivery = 0;
                @endphp

                

                @if(count($cart) > 0)
                    <h1 class="cart-title" style="padding-top:20px;">My Cart</h1>
                    <p class="cart-subtitle">{{ count($cart) }} {{ count($cart) == 1 ? 'item' : 'items' }} in your cart, ready when you are.</p>
                @endif

                @forelse($cart as $cartKey => $item)
                    {{-- @php $total += $item['price'] * $item['quantity']; @endphp --}}
                    @php
                    $unitPrice = ($item['base_price'] ?? 0) + ($item['hyst_charge_per_unit'] ?? 0) + ($item['addon_total'] ?? 0);
                    $itemTotal = $unitPrice * $item['quantity'];

                    $subtotal += $itemTotal;
                    @endphp

                    <div class="cart-item" id="cart-item-row-{{ $cartKey }}">
                        <div style="display:flex; align-items:start; gap:14px; flex:1; min-width:0;">
                            <div class="cart-item-img-wrap">
                                <img
                                    src="{{ $item['image'] ? config('services.google_drive.image_url') . $item['image'] : asset('default.png') }}"
                                    class="cart-item-img" alt="{{ $item['name'] }}">
                                @if(isset($item['product_type']))
                                    <span class="product-type-badge {{ $item['product_type'] == 'non-veg' ? 'nonveg' : ($item['product_type'] == 'beverage' ? 'bev' : '') }}">
                                        <span class="dot"></span>
                                    </span>
                                @endif
                            </div>
                            <div style="flex:1; min-width:0;">
                                <div class="cart-item-name">{{ $item['name'] }}</div>
                                {{-- @if(!empty($item['variant_name']))
                                    <div class="cart-item-variant">{{ $item['variant_name'] }}</div>
                                @endif --}}

                                @if(!empty($item['variant_name']))
                                    <span style="
                                        display:block;
                                        font-size:13px;
                                        color:#8A7F77;
                                        margin-top:3px;
                                        font-weight:500;
                                    ">
                                        {{ $item['variant_name'] }}
                                    </span>
                                @endif

                                @if(!empty($item['addons']))

                                    @php
                                        $groupedAddons = collect($item['addons'])->groupBy('category_name');
                                    @endphp

                                    <div style="margin:14px 0 16px;">

                                        @foreach($groupedAddons as $category => $addons)

                                            <div style="
                                                font-size:13px;
                                                font-weight:700;
                                                color:#111827;
                                                margin-bottom:8px;
                                                margin-top:10px;
                                            ">
                                                {{ $category }}
                                            </div>

                                            <div style="
                                                display:flex;
                                                flex-wrap:wrap;
                                                gap:8px;
                                            ">

                                                @foreach($addons as $addon)

                                                    <div style="
                                                        display:flex;
                                                        align-items:center;
                                                        justify-content:space-between;
                                                        gap:12px;
                                                        background:#FAFAFA;
                                                        border:1px solid #E5E7EB;
                                                        border-radius:999px;
                                                        padding:7px 8px 7px 12px;
                                                    ">

                                                        <div style="
                                                            display:flex;
                                                            align-items:center;
                                                            gap:6px;
                                                        ">

                                                            <span style="
                                                                width:8px;
                                                                height:8px;
                                                                border-radius:50%;
                                                                background:#D9582B;
                                                                display:inline-block;
                                                            "></span>

                                                            <span style="
                                                                font-size:13px;
                                                                font-weight:600;
                                                                color:#222;
                                                            ">
                                                                {{ $addon['addon_name'] }}
                                                            </span>

                                                            <span style="
                                                                font-size:12px;
                                                                color:#D9582B;
                                                                font-weight:700;
                                                            ">
                                                                +£{{ number_format($addon['price'],2) }}
                                                            </span>

                                                        </div>

                                                        <a href="{{ route('cart.removeAddon',[$cartKey,$addon['id']]) }}"
                                                        title="Remove Addon"
                                                        style="
                                                                width:20px;
                                                                height:20px;
                                                                border-radius:50%;
                                                                background:#FFE7E7;
                                                                color:#DC2626;
                                                                display:flex;
                                                                align-items:center;
                                                                justify-content:center;
                                                                text-decoration:none;
                                                                font-size:12px;
                                                                font-weight:bold;
                                                                transition:.2s;
                                                                flex-shrink:0;
                                                        "
                                                        onmouseover="this.style.background='#DC2626';this.style.color='#fff';"
                                                        onmouseout="this.style.background='#FFE7E7';this.style.color='#DC2626';">

                                                            ✕

                                                        </a>

                                                    </div>

                                                @endforeach

                                            </div>

                                        @endforeach

                                    </div>

                                @endif

                               
                                <div class="qty-row">
                                    <a href="{{ url('/cart/decrease/'.$cartKey) }}" class="qty-btn minus" data-cart-action="decrease" data-cart-key="{{ $cartKey }}">−</a>
                                    <span class="qty-num" id="qty-val-{{ $cartKey }}">{{ $item['quantity'] }}</span>
                                    <a href="{{ url('/cart/increase/'.$cartKey) }}" class="qty-btn plus" data-cart-action="increase" data-cart-key="{{ $cartKey }}">+</a>
                                </div>
                            </div>
                        </div>
                        <div style="text-align:right; flex-shrink:0;">
                            {{-- <div class="cart-item-price">£{{ number_format($item['price'] * $item['quantity'], 2) }}</div> --}}
                            <div class="cart-item-price" id="item-subtotal-val-{{ $cartKey }}">
                                £{{ number_format($itemTotal,2) }}
                            </div>
                            <div class="cart-item-each">
                                £{{ number_format($unitPrice, 2) }} each
                            </div>
                            <a href="{{ url('/cart/remove/'.$cartKey) }}" class="cart-remove" data-cart-action="remove" data-cart-key="{{ $cartKey }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M18 6L6 18M6 6l12 12"/></svg>
                                Remove
                            </a>
                        </div>
                    </div>

                @empty
                    <div class="cart-empty">
                        <div class="cart-empty-icon-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
                            </svg>
                        </div>
                        <h3>Your cart is empty</h3>
                        <p>Add some delicious items to get started!</p>
                        <a href="/" class="btn-black">
                            <i data-lucide="utensils" style="width:16px;height:16px;"></i>
                            Browse Restaurants
                        </a>
                    </div>
                @endforelse

            </div>
        </div>

        {{-- ORDER SUMMARY --}}
        @if(count($cart) > 0)
        <div>
            <div class="summary-card">
                <div class="summary-title">Order Summary</div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="summary-subtotal-val">£{{ number_format($subtotal,2) }}</span>
                </div>
                

                <div class="summary-divider"></div>

                <div class="summary-total-row">
                    <span class="summary-total-label">Total</span>
                    <span class="summary-total-value" id="summary-total-val">
                        £{{ number_format($subtotal + $delivery,2) }}
                    </span>
                </div>

                {{-- <div class="zero-commission-strip">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p><strong>Commission.</strong> Your full payment supports the restaurant directly — no hidden cuts.</p>
                    
                </div> --}}

                @auth
                <a href="/checkout" class="btn-primary">
                    Proceed to Checkout
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
                @else
                <button type="button" class="btn-primary" onclick="openQuickCheckoutModal()">
                    Proceed to Checkout
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
                @endauth

                <div class="secure-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Secure checkout
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

<div id="quickCheckoutModal"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);z-index:99999;align-items:center;justify-content:center;padding:20px;">

    <div style="
        width:480px;
        max-width:100%;
        background:#fff;
        border-radius:24px;
        padding:32px;
        position:relative;
        box-shadow:0 25px 50px -12px rgba(0, 0, 0, 0.25);">

        <button type="button"
                onclick="closeQuickCheckoutModal()"
                style="
                    position:absolute;
                    right:18px;
                    top:18px;
                    width:36px;
                    height:36px;
                    border:none;
                    border-radius:50%;
                    background:#F3F4F6;
                    color:#4A403A;
                    cursor:pointer;
                    font-size:18px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    transition:background 0.2s;">
            ✕
        </button>

        <div style="font-size:24px;font-weight:800;color:#111827;font-family:'Plus Jakarta Sans',sans-serif;margin-bottom:6px;">
            Quick Checkout
        </div>

        <p style="margin:0 0 24px;color:#8A7F77;font-size:14px;line-height:1.4;">
            Please enter your details below to continue with your order.
        </p>

        <div id="quickCheckoutErrorAlert"
             style="{{ session('quick_checkout_error') ? 'display:block;' : 'display:none;' }}background:#FEE2E2;border:1px solid #FCA5A5;color:#991B1B;padding:12px 16px;border-radius:12px;font-size:13.5px;margin-bottom:20px;font-weight:500;">
            {{ session('quick_checkout_error') ?? '' }}
        </div>

        <form id="quickCheckoutForm" method="POST" action="{{ route('cart.quickRegister') }}">
            @csrf

            <div style="position:absolute;left:-9999px;top:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                <label for="quickCheckoutWebsite">Website</label>
                <input type="text" id="quickCheckoutWebsite" name="website" value="" tabindex="-1" autocomplete="off">
            </div>

            <div style="display:flex;flex-direction:column;gap:16px;">

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Full Name *</label>
                    <input type="text"
                           id="quickCheckoutName"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Full Name"
                           required
                           class="guest-input">
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Email Address *</label>
                    <input type="email"
                           id="quickCheckoutEmail"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Email Address"
                           required
                           class="guest-input">
                </div>

                <div id="quickCheckoutPasswordField" style="{{ session('quick_checkout_email_exists') ? 'display:block;' : 'display:none;' }}">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <label style="font-size:13px;font-weight:600;color:#374151;margin:0;">Password *</label>
                        <a href="{{ url('/forgot-password') }}" target="_blank" style="font-size:12px;color:#D9582B;text-decoration:none;font-weight:500;">Forgot Password?</a>
                    </div>
                    <input type="password"
                           id="quickCheckoutPassword"
                           name="password"
                           placeholder="Enter your password"
                           class="guest-input"
                           autocomplete="current-password">
                    <p style="margin:4px 0 0;font-size:12px;color:#8A7F77;">
                        An account exists with this email. Enter password to log in, or change email to use fresh details.
                    </p>
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Phone Number *</label>
                    <input type="tel"
                           id="quickCheckoutPhone"
                           name="phone"
                           value="{{ old('phone') }}"
                           placeholder="Phone Number"
                           required
                           class="guest-input">
                </div>

                {{-- Cloudflare Turnstile --}}
                <div style="display:flex;justify-content:center;margin-top:4px;">
                    <div class="cf-turnstile" data-sitekey="{{ env('TURNSTILE_SITE_KEY') }}"></div>
                </div>

            </div>

            <div style="margin-top:24px;">
                <button type="submit"
                        id="quickCheckoutSubmitBtn"
                        style="
                            width:100%;
                            height:52px;
                            border:none;
                            border-radius:14px;
                            background:#D9582B;
                            color:#fff;
                            font-size:15px;
                            font-weight:700;
                            font-family:'Plus Jakarta Sans',sans-serif;
                            cursor:pointer;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            gap:8px;
                            transition:background .2s, transform .15s;">
                    <span id="quickCheckoutBtnText">
                        {{ session('quick_checkout_email_exists') ? 'Log In & Continue to Checkout →' : 'Continue to Checkout →' }}
                    </span>
                </button>
            </div>
        </form>

        <div style="margin-top:24px;padding-top:20px;border-top:1px solid #E5E7EB;text-align:center;">
            <p style="font-size:13.5px;color:#8A7F77;margin:0 0 10px;">
                Already have an account?
            </p>
            <a href="{{ url('/login?redirect=/checkout') }}"
               style="
                   display:inline-block;
                   width:100%;
                   padding:12px;
                   border:1.5px solid #D1D5DB;
                   border-radius:14px;
                   background:#fff;
                   color:#111827;
                   font-weight:700;
                   font-size:14px;
                   font-family:'Plus Jakarta Sans',sans-serif;
                   text-decoration:none;
                   transition:background 0.2s;">
                Log In To Your Account
            </a>
        </div>

    </div>

</div>

<style>
    .guest-input{
        width:100%;
        height:52px;
        border:1px solid #E5E7EB;
        border-radius:14px;
        padding:0 18px;
        font-size:15px;
        font-family:'DM Sans',sans-serif;
        transition:.2s;
        outline:none;
        background:#fff;
    }

    .guest-input:focus{
        border-color:#D9582B;
        box-shadow:0 0 0 3px rgba(194,90,42,.12);
    }

    .guest-input::placeholder{
        color:#9CA3AF;
    }

    @media(max-width:600px){

        #guestModal > div{
            padding:24px;
        }

        #guestModal form > div:nth-child(2){
            grid-template-columns:1fr !important;
        }

    }

</style>

<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        let btn = e.target.closest('[data-cart-action]');
        if (!btn) return;

        e.preventDefault();
        let action = btn.getAttribute('data-cart-action');
        let key = btn.getAttribute('data-cart-key');
        if (!action || !key) return;

        if (typeof window.showGlobalLoader === 'function') {
            let msg = action === 'remove' ? 'Removing Item...' : 'Updating Cart...';
            window.showGlobalLoader(msg, 'Please wait', 2000);
        }

        btn.style.pointerEvents = 'none';
        btn.style.opacity = '0.5';

        let url = '/cart/' + action + '/' + encodeURIComponent(key);

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(res => {
            btn.style.pointerEvents = '';
            btn.style.opacity = '';

            if (typeof window.hideGlobalLoader === 'function') {
                window.hideGlobalLoader();
            }

            if (!res.success) return;

            if (res.cart_empty) {
                window.location.reload();
                return;
            }

            if (action === 'remove' || res.quantity === 0) {
                let row = document.getElementById('cart-item-row-' + key);
                if (row) row.remove();
            } else {
                let qtyEl = document.getElementById('qty-val-' + key);
                if (qtyEl) qtyEl.textContent = res.quantity;

                let itemSubtotalEl = document.getElementById('item-subtotal-val-' + key);
                if (itemSubtotalEl) itemSubtotalEl.textContent = '£' + res.item_subtotal;
            }

            let subtotalEl = document.getElementById('summary-subtotal-val');
            if (subtotalEl) subtotalEl.textContent = '£' + res.original_total;

            let totalEl = document.getElementById('summary-total-val');
            if (totalEl) totalEl.textContent = '£' + res.original_total;

            let headerCount = document.getElementById('cartCount');
            if (headerCount) headerCount.textContent = res.cart_count;
        })
        .catch(err => {
            btn.style.pointerEvents = '';
            btn.style.opacity = '';
            if (typeof window.hideGlobalLoader === 'function') {
                window.hideGlobalLoader();
            }
        });
    });
});

if (window.lucide) { lucide.createIcons(); }

function clearQuickCheckoutError() {
    const alertEl = document.getElementById('quickCheckoutErrorAlert');
    if (alertEl) {
        alertEl.style.display = 'none';
        alertEl.textContent = '';
    }
}

function openQuickCheckoutModal() {
    const modal = document.getElementById('quickCheckoutModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeQuickCheckoutModal() {
    const modal = document.getElementById('quickCheckoutModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
        clearQuickCheckoutError();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('quickCheckoutForm');
    const nameInput = document.getElementById('quickCheckoutName');
    const emailInput = document.getElementById('quickCheckoutEmail');
    const phoneInput = document.getElementById('quickCheckoutPhone');
    const passwordInput = document.getElementById('quickCheckoutPassword');
    const passwordField = document.getElementById('quickCheckoutPasswordField');
    const submitBtn = document.getElementById('quickCheckoutSubmitBtn');
    const btnText = document.getElementById('quickCheckoutBtnText');
    const alertEl = document.getElementById('quickCheckoutErrorAlert');

    // Clear error message when user modifies any field
    [nameInput, emailInput, phoneInput, passwordInput].forEach(function(input) {
        if (!input) return;
        input.addEventListener('input', function() {
            clearQuickCheckoutError();
        });
    });

    // Live email check: automatically detects if email exists or is fresh
    let emailDebounceTimer = null;
    if (emailInput) {
        emailInput.addEventListener('input', function() {
            clearTimeout(emailDebounceTimer);
            const val = this.value.trim().toLowerCase();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!val || !emailRegex.test(val)) {
                if (passwordField) passwordField.style.display = 'none';
                if (passwordInput) passwordInput.value = '';
                if (btnText) btnText.textContent = 'Continue to Checkout →';
                return;
            }

            emailDebounceTimer = setTimeout(function() {
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '{{ csrf_token() }}';

                fetch('{{ route("check.email") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ email: val })
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data && data.exists) {
                        if (passwordField) passwordField.style.display = 'block';
                        if (btnText) btnText.textContent = 'Log In & Continue to Checkout →';
                    } else {
                        if (passwordField) passwordField.style.display = 'none';
                        if (passwordInput) passwordInput.value = '';
                        if (btnText) btnText.textContent = 'Continue to Checkout →';
                        clearQuickCheckoutError();
                    }
                })
                .catch(function(err) {
                    // Silently ignore background check failures
                });
            }, 400);
        });
    }

    // Handle Quick Checkout submission smoothly via AJAX to prevent jarring page reloads and stuck errors
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const name = nameInput ? nameInput.value.trim() : '';
            const email = emailInput ? emailInput.value.trim() : '';
            const phone = phoneInput ? phoneInput.value.trim() : '';
            const password = passwordInput ? passwordInput.value : '';

            if (!name || !email || !phone) {
                if (alertEl) {
                    alertEl.textContent = 'Please fill in all required fields.';
                    alertEl.style.display = 'block';
                }
                return;
            }

            const isPasswordVisible = passwordField && passwordField.style.display !== 'none';
            if (isPasswordVisible && !password) {
                if (alertEl) {
                    alertEl.textContent = 'Please enter your password to log in, or change the email address to use fresh details.';
                    alertEl.style.display = 'block';
                }
                if (passwordInput) passwordInput.focus();
                return;
            }

            const turnstileInput = form.querySelector('input[name="cf-turnstile-response"]');
            const turnstileToken = turnstileInput ? turnstileInput.value.trim() : '';
            if (!turnstileToken) {
                if (alertEl) {
                    alertEl.textContent = 'Please verify that you are human.';
                    alertEl.style.display = 'block';
                }
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.7';
            }
            if (btnText) {
                btnText.textContent = 'Please wait...';
            }
            clearQuickCheckoutError();

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const formTokenInput = form.querySelector('input[name="_token"]');
            const csrfToken = (formTokenInput && formTokenInput.value) || (csrfMeta && csrfMeta.getAttribute('content')) || '{{ csrf_token() }}';

            fetch(form.action, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    _token: csrfToken,
                    name: name,
                    email: email,
                    phone: phone,
                    password: password,
                    'cf-turnstile-response': turnstileToken
                })
            })
            .then(function(res) {
                return res.json().then(function(data) {
                    return { status: res.status, ok: res.ok, data: data };
                });
            })
            .then(function(result) {
                if (result.status === 419) {
                    if (alertEl) {
                        alertEl.textContent = 'Your session expired. Refreshing page...';
                        alertEl.style.display = 'block';
                    }
                    setTimeout(function() { window.location.reload(); }, 800);
                    return;
                }

                if (result.ok && result.data && result.data.success) {
                    window.location.href = result.data.redirect || '/checkout';
                    return;
                }

                if (window.turnstile) {
                    window.turnstile.reset();
                }

                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                }

                const msg = (result.data && result.data.message) ? result.data.message : 'An error occurred. Please try again.';
                if (alertEl) {
                    alertEl.textContent = msg;
                    alertEl.style.display = 'block';
                }

                if (result.data && result.data.email_exists) {
                    if (passwordField) passwordField.style.display = 'block';
                    if (btnText) btnText.textContent = 'Log In & Continue to Checkout →';
                    if (passwordInput) passwordInput.focus();
                } else {
                    if (btnText) btnText.textContent = 'Continue to Checkout →';
                }
            })
            .catch(function(err) {
                // Network or parse error fallback: submit standard form
                form.submit();
            });
        });
    }

    @if(session('quick_checkout_error') || $errors->any())
    openQuickCheckoutModal();
    @endif
});
</script>

@endsection