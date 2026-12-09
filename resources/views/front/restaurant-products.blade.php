@extends('front.layouts.app')

@section('title', $restaurant->name . ' | Order Online Direct | HYST')
@section('meta_description', 'Order direct from ' . $restaurant->name . ' on HYST. Genuine menu prices, fast delivery, zero markups. Located at ' . ($restaurant->location ?? 'UK') . '.')
@if($restaurant->image)
    @section('og_image', asset('storage/' . $restaurant->image))
@endif

@section('ld_json')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Restaurant",
            "name": @json($restaurant->name),
            "image": @json($restaurant->image ? asset('storage/' . $restaurant->image) : asset('social-share.jpeg')),
            "description": @json($restaurant->description ?? ($restaurant->name . ' - Order direct with zero markup on HYST.')),
            "telephone": @json($restaurant->phone ?? ''),
            "address": {
                "@type": "PostalAddress",
                "streetAddress": @json($restaurant->address ?? $restaurant->location ?? ''),
                "addressLocality": @json($restaurant->city ?? 'London'),
                "postalCode": @json($restaurant->postcode ?? ''),
                "addressCountry": "GB"
            },
            "geo": {
                "@type": "GeoCoordinates",
                "latitude": @json($restaurant->latitude ?? 51.4686),
                "longitude": @json($restaurant->longitude ?? -0.3618)
            },
            "url": @json(url()->current()),
            "priceRange": "££",
            "servesCuisine": "Takeaway, Delivery"
        }
    </script>
@endsection

@section('content')

    <style>
        * {
            box-sizing: border-box;
        }

        /* ---- RESTAURANT WELCOME MARQUEE ---- */
        .res-welcome-marquee-wrapper {
            background: linear-gradient(90deg, #FFF7ED 0%, #FFFDF7 50%, #FFF7ED 100%);
            border-top: 1px solid #FFE7D6;
            border-bottom: 1.5px solid #FED7AA;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(194, 90, 42, 0.05);
        }

        .res-welcome-marquee-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, #D9582B 0%, #EA580C 100%);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 5px 12px;
            border-radius: 999px;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(194, 90, 42, 0.25);
            z-index: 2;
        }

        .res-welcome-marquee-track-container {
            flex: 1;
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            mask-image: linear-gradient(to right, transparent 0%, black 2%, black 98%, transparent 100%);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, black 2%, black 98%, transparent 100%);
        }

        .res-welcome-marquee-content {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            animation: hystMarqueeScroll 28s linear infinite;
            will-change: transform;
        }

        .res-welcome-marquee-wrapper:hover .res-welcome-marquee-content {
            animation-play-state: paused;
        }

        .res-welcome-marquee-item {
            display: inline-flex;
            align-items: center;
            font-family: 'Plus Jakarta Sans', 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            color: #7C2D12;
            padding-right: 48px;
        }

        .marquee-sparkle {
            margin-right: 6px;
            font-size: 14px;
        }

        @keyframes hystMarqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        @media (max-width: 640px) {
            .res-welcome-marquee-wrapper {
                padding: 8px 12px !important;
                gap: 10px !important;
            }
            .res-welcome-marquee-badge {
                font-size: 10px !important;
                padding: 4px 9px !important;
            }
            .res-welcome-marquee-item {
                font-size: 12px !important;
                padding-right: 32px !important;
            }
        }

        /* ---- OFFER SLIDER ---- */
        .res-offer-slider-wrap {
            overflow: hidden;
        }

        .res-offer-track {
            display: flex;
            gap: 16px;
            transition: transform 0.4s cubic-bezier(.4, 0, .2, 1);
            will-change: transform;
        }

        .res-offer-slide {
            min-width: calc(33.333% - 11px);
            flex-shrink: 0;
        }

        .res-offer-card {
            border-radius: 16px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            height: 110px;
            position: relative;
            overflow: hidden;
        }

        .res-offer-card.type-offer {
            background: #FFF7ED;
            border: 1.5px solid #FED7AA;
        }

        .res-offer-card.type-discount {
            background: #F0FDF4;
            border: 1.5px solid #BBF7D0;
        }

        .res-offer-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .type-offer .res-offer-icon {
            background: #FFEDD5;
        }

        .type-discount .res-offer-icon {
            background: #DCFCE7;
        }

        .res-slide-btn {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #E5E7EB;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .res-slide-btn:hover {
            background: #D9582B;
            border-color: #D9582B;
            color: #fff;
        }

        .res-dots {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 12px;
        }

        .res-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #D1D5DB;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .res-dot.active {
            background: #D9582B;
            width: 20px;
            border-radius: 4px;
        }

        /* ---- PRODUCT GRID ---- */
        .res-products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .badge-primary {
            background: #D9582B;
            color: #fff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-black {
            display: block;
            background: #1A1411;
            color: #fff;
            padding: 10px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: background 0.2s;
            cursor: pointer;
            text-align: center;
        }

        .btn-black:hover {
            background: #2a2a2a;
        }

        /* ---- VEG / NON-VEG INDICATOR ---- */
        .product-type-badge {
            width: 20px;
            height: 20px;
            border: 2px solid;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
        }

        .product-type-badge.veg { border-color: #16A34A; }
        .product-type-badge.non-veg { border-color: #C0392B; }
        .product-type-badge.bev { border-color: #D9582B; }

        .product-type-badge span {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .product-type-badge.veg span { background: #16A34A; }
        .product-type-badge.non-veg span { background: #C0392B; }
        .product-type-badge.bev span { background: #D9582B; }

        /* ---- STICKY CATEGORY NAV ---- */
        .res-category-bar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(245, 240, 232, 0.92);
            backdrop-filter: blur(8px);
            padding: 14px 0 4px;
            margin: 0 -24px 28px;
        }
        .res-category-bar > div {
            padding: 0 24px;
        }

        .btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #D9582B;
            color: #fff;
            padding: 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            transition: background 0.2s;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .btn-primary:hover {
            background: #c42d0b;
        }

        @media(max-width:900px) {
            .res-products-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .res-offer-slide {
                min-width: calc(50% - 8px);
            }
        }

        @media(max-width:560px) {
            .res-products-grid {
                grid-template-columns: 1fr !important;
            }

            .res-offer-slide {
                min-width: 100%;
            }
        }


        .info-tooltip {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .details-link {
            font-size: 12px;
            color: #D9582B;
            font-weight: 600;
            border-bottom: 1px dotted #D9582B;
            line-height: 1;
            white-space: nowrap;
        }

        .details-link:hover {
            color: #a6481f;
            border-bottom-color: #a6481f;
        }

        
        .tooltip-content {
            position: absolute;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            width: 260px;
            max-width: calc(100vw - 20px);

            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 12px;

            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);

            z-index: 99999;
            display: none;
            text-align: left;
        }

        .info-tooltip:hover .tooltip-content {
            display: block;
        }

        .tooltip-content h6 {
            margin: 0 0 4px;
            font-size: 12px;
            font-weight: 700;
            color: #111827;
        }

        .tooltip-content p {
            margin: 0 0 8px;
            font-size: 12px;
            color: #8A7F77;
            line-height: 1.4;
        }

        .tooltip-content p:last-child {
            margin-bottom: 0;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .tooltip-content {
                width: 220px;
                left: 0;
                bottom: 32px;
                transform: none;
            }

            .details-link {
                font-size: 11px;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .tooltip-content {
                width: 200px;
                left: -20px;
                bottom: 32px;
            }
        }
    </style>
<style>
    .mobile-cart-bar { display: none; }   /* always hidden on desktop */
    @media (max-width: 700px) {
        .mobile-cart-bar { display: block; }  /* only visible on mobile, controlled by JS */
    }
</style>

@php
    $isAdmin = auth()->check() &&
        in_array(auth()->user()->role, ['super_admin', 'restaurant_admin']);
    
@endphp

        {{-- bottom bar --}}
        {{-- <div>
            @include('front.layouts.bottombars')
        </div> --}}
        
    {{-- Celebration & Choice Reassurance Experience --}}
    @include('front.partials.restaurant-celebration')

    {{-- ======== RESTAURANT HEADER ======== --}}
    <section style="position:relative;  border-bottom:3px solid #D9582B; overflow:hidden;">
       
        <style>
            .hero-slider{
                position:absolute;
                inset:0;
                overflow:hidden;
                z-index:0;
            }

            .hero-slide{
                position:absolute;
                inset:0;
                opacity:0;
                visibility:hidden;
                transition:opacity .8s ease;
            }

            .hero-slide.active{
                opacity:1;
                visibility:visible;
            }

            .hero-slide img{
                width:100%;
                height:100%;
                object-fit:cover;
                transform:scale(1);
                transition:transform 8s linear;
            }

            .hero-slide.active img{
                transform:scale(1.08);
            }

            .hero-overlay{
                position:absolute;
                inset:0;
                background:linear-gradient(
                    135deg,
                    rgba(13,13,13,.75),
                    rgba(13,13,13,.45)
                );
            }

            .default-bg{
                background:linear-gradient(135deg,#1A1411,#222);
            }
        </style>

        @if($restaurant->banners->count())

        <div class="hero-slider">

            @foreach($restaurant->banners as $banner)

                <div class="hero-slide">
                    <picture style="position:absolute; inset:0; width:100%; height:100%; display:block;">
                        @if($banner->mobile_img && file_exists(public_path($banner->mobile_img)))
                            <source media="(max-width: 767px)" srcset="{{ asset($banner->mobile_img) }}">
                        @endif
                        <img
                            src="{{ asset($banner->image) }}"
                            alt="{{ $restaurant->name }}"
                            style="width:100%; height:100%; object-fit:cover; opacity:1;">
                    </picture>

                    <div style="position:absolute; inset:0; background:linear-gradient(135deg,#1A1411 10%,rgba(13, 13, 13, 0.26) 100%);"></div>
                </div>

            @endforeach

        </div>

        @elseif($restaurant->image)

            <img
                src="{{ asset('storage/'.$restaurant->image) }}"
                style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:.28;">

            <div style="position:absolute; inset:0; background:linear-gradient(135deg,#1A1411 10%,rgba(13,13,13,.55) 100%);"></div>

        @else

            <div style="position:absolute; inset:0; background:linear-gradient(135deg,#1A1411 0%,#1a1a1a 100%);"></div>

        @endif

        <script>
            document.addEventListener("DOMContentLoaded", function () {

                const slides = document.querySelectorAll(".hero-slide");

                if(slides.length <= 1) return;

                let current = 0;

                slides[current].classList.add("active");

                setInterval(function(){

                    slides[current].classList.remove("active");

                    current++;

                    if(current >= slides.length){
                        current = 0;
                    }

                    slides[current].classList.add("active");

                },4000);

            });
        </script>

        <div style="position:relative; max-width:1280px; margin:0 auto; padding:44px 24px;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:20px; flex-wrap:wrap;">

                <div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
                    <div
                        style="width:68px; height:68px; background:#D9582B; border-radius:18px; display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 8px 24px rgba(194,90,42,.4);">
                        <svg width="32" height="32" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                            <path
                                d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 002-2V2M7 2v20M21 15V2a5 5 0 00-5 5v6c0 1.1.9 2 2 2h3zm0 0v7" />
                        </svg>
                    </div>
                    <div>
                        <p
                            style="color:#D9582B; font-weight:700; font-size:11px; letter-spacing:.12em; text-transform:uppercase; margin:0 0 4px;">
                            Restaurant</p>
                        <h1
                            style="font-size:30px; font-weight:800; color:#fff; margin:0; letter-spacing:-.4px; font-family:'Plus Jakarta Sans',sans-serif;">
                            {{ $restaurant->name }}
                        </h1>
                        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-top:10px;">
                            <span style="display:flex; align-items:center; gap:5px; color:#9CA3AF; font-size:13px;">
                                📍 {{ $restaurant->location }}
                            </span>
                            <span style="background:rgba(194,90,42,.18); border:1px solid rgba(194,90,42,.4); color:#fff; padding:4px 12px; border-radius:999px; font-size:12px; font-weight:700;">
                                ⭐ {{ number_format($restaurant->reviews->avg('rating') ?? 0, 1) }} ({{ $restaurant->reviews->count() }} reviews)
                            </span>
                            @if($restaurant->hygiene_rating)
                                <span style="background:rgba(22,163,74,.18); border:1px solid rgba(22,163,74,.4); color:#fff; padding:4px 12px; border-radius:999px; font-size:12px; font-weight:700;">
                                    🛡 Hygiene {{ number_format($restaurant->hygiene_rating, 1) }}/5
                                </span>
                            @endif
                            <span class="hyst-choice-pill">
                                <span>✨</span> Top Choice • Direct Menu
                            </span>
                        </div>
                    </div>
                </div>

                @auth
                    <button onclick="saveFavorite()" id="favoriteToggleBtn"
                        style="display:flex; align-items:center; gap:8px; background:rgba(255,255,255,0.08); border:1.5px solid rgba(255,255,255,0.25); color:#fff; padding:11px 20px; border-radius:14px; font-family:'Plus Jakarta Sans',sans-serif; font-weight:600; font-size:13px; cursor:pointer; flex-shrink:0;">
                        <span id="favoriteToggleIcon">{{ (auth()->check() && \App\Models\RestaurantFavorite::where('restaurant_id', $restaurant->id)->where('user_id', auth()->id())->exists()) ? '★' : '☆' }}</span>
                        <span id="favoriteToggleLabel">{{ (auth()->check() && \App\Models\RestaurantFavorite::where('restaurant_id', $restaurant->id)->where('user_id', auth()->id())->exists()) ? 'Saved' : 'Save' }}</span>
                    </button>
                @endauth

            </div>
        </div>
    </section>

    {{-- ════════════════════════════════════════════════════════════════
         RESTAURANT WELCOME / ANNOUNCEMENT MARQUEE
         ════════════════════════════════════════════════════════════════ --}}
    @php
        $welcomeMsg = trim($restaurant->welcome_message ?? '');
        if (!$welcomeMsg) {
            $welcomeMsg = "Welcome to " . $restaurant->name . "! You are exploring our finest hand-crafted menu, freshly prepared with authentic ingredients and zero markups. Enjoy your delicious food!";
        }
    @endphp

    <div class="res-welcome-marquee-wrapper" title="Chef's Welcome Message">
        <div class="res-welcome-marquee-badge">
            <span class="res-marquee-icon">✨</span>
            <span>Welcome</span>
        </div>
        <div class="res-welcome-marquee-track-container">
            <div class="res-welcome-marquee-content">
                <span class="res-welcome-marquee-item">
                    <span class="marquee-sparkle">👑</span> {{ $welcomeMsg }}
                </span>
                <span class="res-welcome-marquee-item" aria-hidden="true">
                    <span class="marquee-sparkle">👑</span> {{ $welcomeMsg }}
                </span>
            </div>
        </div>
    </div>

    {{-- ======== OFFER & DISCOUNT SLIDER SECTION ======== --}}
    {{-- @if(isset($offers) && $offers->count())
        <section style="background:#fff; padding:30px 0; border-bottom:1px solid #E8DFD2;">
            <div style="max-width:1280px; margin:0 auto; padding:0 24px;">

                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                    <div>
                        <p
                            style="color:#D9582B; font-size:11px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; margin:0 0 3px;">
                            Deals for You</p>
                        <h2 style="font-size:20px; font-weight:800; color:#1A1411; margin:0; font-family:'Plus Jakarta Sans',sans-serif;">
                            Offers &amp; Discounts
                        </h2>
                    </div>
                    <div style="display:flex; gap:8px;">
                        <button class="res-slide-btn" onclick="resSliderPrev()">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button class="res-slide-btn" onclick="resSliderNext()">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="res-offer-slider-wrap">
                    <div class="res-offer-track" id="resOfferTrack">

                        @foreach($offers as $offer)
                            <div class="res-offer-slide">
                                <div class="res-offer-card {{ $offer->type === 'discount' ? 'type-discount' : 'type-offer' }}">

                                    @if($offer->image)
                                        <img src="{{ asset('storage/' . $offer->image) }}"
                                            style="width:54px; height:54px; border-radius:12px; object-fit:cover; flex-shrink:0;">
                                    @else
                                        <div class="res-offer-icon">
                                            @if($offer->type === 'discount')
                                                <svg width="26" height="26" fill="none" stroke="#16A34A" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <circle cx="9" cy="9" r="2" />
                                                    <circle cx="15" cy="15" r="2" />
                                                    <path d="M5 20L20 5" />
                                                </svg>
                                            @else
                                                <svg width="26" height="26" fill="none" stroke="#EA580C" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <path d="M20 12V22H4V12" />
                                                    <path d="M22 7H2v5h20V7z" />
                                                    <path d="M12 22V7" />
                                                    <path d="M12 7H7.5a2.5 2.5 0 010-5C11 2 12 7 12 7z" />
                                                    <path d="M12 7h4.5a2.5 2.5 0 000-5C13 2 12 7 12 7z" />
                                                </svg>
                                            @endif
                                        </div>
                                    @endif

                                    <div style="flex:1; min-width:0;">
                                        <div style="display:flex; align-items:center; gap:6px; margin-bottom:5px;">
                                            <span
                                                style="font-size:10px; font-weight:700; padding:3px 8px; border-radius:10px;
                                                                                                {{ $offer->type === 'discount' ? 'background:#DCFCE7; color:#15803D;' : 'background:#FFEDD5; color:#C2410C;' }}">
                                                {{ strtoupper($offer->type) }}
                                            </span>
                                        </div>
                                        <h3
                                            style="font-size:15px; font-weight:700; margin:0 0 3px; color:#111827; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                            {{ $offer->title }}
                                        </h3>
                                        @if($offer->description)
                                            <p
                                                style="font-size:12px; color:#8A7F77; margin:0 0 7px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                {{ $offer->description }}
                                            </p>
                                        @endif
                                        <span
                                            style="font-size:14px; font-weight:800;
                                                                                            {{ $offer->type === 'discount' ? 'color:#16A34A;' : 'color:#D9582B;' }}">
                                            @if($offer->value_type === 'percent')
                                                {{ $offer->value }}% OFF
                                            @else
                                                £{{ $offer->value }} OFF
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="res-dots" id="resDots"></div>
            </div>
        </section>
    @endif --}}

    

    {{-- ======== MENU SECTION ======== --}}
    <section style="background:rgba(245, 240, 232, 0.95); padding:40px 0 80px;">
        <div style="max-width:1280px; margin:0 auto; padding:0 24px;">

            {{-- Category Filter Tabs --}}
            <div class="res-category-bar">
            <div
                style="display:flex; gap:10px; overflow-x:auto; padding-bottom:4px; scrollbar-width:none;">
                @php $activeCat = request()->segment(3); @endphp

                <a href="{{ url('/restaurant/' . $restaurant->slug) }}"
                    style="padding:10px 22px; border-radius:40px; text-decoration:none; white-space:nowrap; font-weight:600; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif; transition:all .2s; flex-shrink:0;
                                        {{ !$activeCat ? 'background:#D9582B; color:#fff; box-shadow:0 4px 14px rgba(232,55,14,.35);' : 'background:#fff; color:#4A403A; border:1.5px solid #E5E7EB;' }}">
                    All
                </a>

                @foreach($categories as $cat)
                    <a href="{{ url('/restaurant/' . $restaurant->slug . '/' . $cat->slug) }}"
                        style="padding:10px 22px; border-radius:40px; text-decoration:none; white-space:nowrap; font-weight:600; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif; transition:all .2s; flex-shrink:0;
                                                            {{ $activeCat === $cat->slug ? 'background:#D9582B; color:#fff; box-shadow:0 4px 14px rgba(232,55,14,.35);' : 'background:#fff; color:#4A403A; border:1.5px solid #E5E7EB;' }}"
                        @if($activeCat !== $cat->slug)
                            onmouseover="this.style.background='#FBE9E1'; this.style.borderColor='#D9582B'; this.style.color='#D9582B';"
                            onmouseout="this.style.background='#fff'; this.style.borderColor='#E5E7EB'; this.style.color='#4A403A';"
                        @endif>
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
            </div>

            {{-- Section Label --}}
            {{-- <div
                style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:10px;">
                <div>
                    <p
                        style="color:#D9582B; font-weight:700; font-size:11px; letter-spacing:.1em; text-transform:uppercase; margin:0 0 5px;">
                        Today's Pick</p>
                    <h2 style="font-size:26px; font-weight:800; margin:0; color:#1A1411; font-family:'Plus Jakarta Sans',sans-serif;">
                        {{ $activeCat ? ($categories->firstWhere('slug', $activeCat)->name ?? 'Menu') : 'All Items' }}
                    </h2>
                </div>
                <span
                    style="background:#E8DFD2; padding:6px 16px; border-radius:999px; font-size:13px; font-weight:600; color:#8A7F77;">
                    {{ $products->count() }} {{ Str::plural('item', $products->count()) }}
                </span>
            </div> --}}

            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">

            <div>
                <p style="
                    color:#D9582B;
                    font-weight:700;
                    font-size:11px;
                    letter-spacing:.1em;
                    text-transform:uppercase;
                    margin:0 0 5px;
                ">
                    Today's Pick
                </p>

                <h2 style="
                    font-size:26px;
                    font-weight:800;
                    margin:0;
                    color:#1A1411;
                    font-family:'Plus Jakarta Sans',sans-serif;
                ">
                    {{ $activeCat ? ($categories->firstWhere('slug', $activeCat)->name ?? 'Menu') : 'All Items' }}
                </h2>
            </div>

            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">

                    <span style="
                        background:#E8DFD2;
                        padding:6px 16px;
                        border-radius:999px;
                        font-size:13px;
                        font-weight:600;
                        color:#8A7F77;
                    ">
                        {{ $products->count() }} {{ Str::plural('item', $products->count()) }}
                    </span>

                    @if($restaurant->hygiene_rating)

                        <div style="
                            display:flex;
                            align-items:center;
                            gap:10px;
                            background:#ECFDF5;
                            border:1px solid #BBF7D0;
                            padding:8px 14px;
                            border-radius:12px;
                        ">

                            <div style="font-size:20px;">🛡️</div>

                            <div>

                                <div style="
                                    font-size:11px;
                                    color:#16A34A;
                                    font-weight:700;
                                    text-transform:uppercase;
                                ">
                                    Food Hygiene
                                </div>

                                <div style="
                                    font-size:14px;
                                    font-weight:700;
                                    color:#111827;
                                ">
                                    {{ $restaurant->hygiene_rating }}/5
                                </div>

                            </div>

                            @if($restaurant->hygiene_certificate)
                                <a href="{{ asset($restaurant->hygiene_certificate) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                style="
                                        text-decoration:none;
                                        color:#D9582B;
                                        font-size:12px;
                                        font-weight:700;
                                ">
                                    View Certificate
                                </a>
                            @endif

                        </div>

                    @endif

                </div>

            </div>

            @if($eligibleOffer)

                <div style="
                    background:#fff;
                    border:1px solid #E8DFD2;
                    border-left:5px solid #D9582B;
                    border-radius:20px;
                    padding:22px;
                    margin-bottom:28px;
                    box-shadow:0 4px 16px rgba(0,0,0,.05);
                    ">

                    <div style="
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                        gap:20px;
                        flex-wrap:wrap;
                    ">

                        <div>

                            <p style="
                                color:#D9582B;
                                font-size:11px;
                                font-weight:700;
                                letter-spacing:.12em;
                                text-transform:uppercase;
                                margin:0 0 6px;
                            ">
                                Exclusive Offer
                            </p>

                            <h3 style="
                                font-size:22px;
                                font-weight:800;
                                color:#1A1411;
                                margin:0;
                                font-family:'Plus Jakarta Sans',sans-serif;
                            ">
                                🎉 {{ $eligibleOffer->title }}
                            </h3>

                            @if($eligibleOffer->description)
                                <p style="
                                    color:#8A7F77;
                                    margin:8px 0 0;
                                    font-size:14px;
                                    line-height:1.6;
                                ">
                                    {{ $eligibleOffer->description }}
                                </p>
                            @endif

                            <div style="
                                margin-top:10px;
                                display:flex;
                                gap:10px;
                                flex-wrap:wrap;
                            ">

                                <span style="
                                    background:#FBE9E1;
                                    color:#D9582B;
                                    padding:6px 12px;
                                    border-radius:999px;
                                    font-size:12px;
                                    font-weight:700;
                                ">
                                    Min Order £{{ number_format($eligibleOffer->min_order_value, 2) }}
                                </span>

                                <span style="
                                    background:#F3F4F6;
                                    color:#4A403A;
                                    padding:6px 12px;
                                    border-radius:999px;
                                    font-size:12px;
                                    font-weight:600;
                                ">
                                    Valid Until
                                    {{ \Carbon\Carbon::parse($eligibleOffer->end_date)->format('d M Y') }}
                                </span>

                            </div>

                        </div>

                        <div style="
                            background:#D9582B;
                            color:#fff;
                            border-radius:18px;
                            padding:18px 24px;
                            text-align:center;
                            min-width:150px;
                        ">

                            <div style="
                                font-size:12px;
                                font-weight:600;
                                opacity:.9;
                                margin-bottom:4px;
                            ">
                                YOU SAVE
                            </div>

                            <div style="
                                font-size:30px;
                                font-weight:800;
                                line-height:1;
                            ">
                                @if($eligibleOffer->value_type == 'percentage')
                                    {{ rtrim(rtrim($eligibleOffer->value,'0'),'.') }}%
                                @else
                                    £{{ rtrim(rtrim($eligibleOffer->value,'0'),'.') }}
                                @endif
                            </div>

                            <div style="
                                font-size:13px;
                                margin-top:5px;
                                opacity:.9;
                            ">
                                OFF
                            </div>

                        </div>

                    </div>

                </div>

            @endif

            <div style="width:100%; margin:20px 0;">
                <form method="GET" action="{{ route('restaurant.products', $restaurant->slug) }}">
                    <div style="display:flex;gap:10px;align-items:center;">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search food, drinks..."
                            style="
                            width:100%;
                            flex:1 1 auto;
                            min-width:0;
                            height:48px;
                            padding:0 16px;
                            border:1px solid #ddd;
                            border-radius:12px;
                            font-size:15px;
                        ">

                        <button
                            type="submit"
                            class="btn-primary"
                            style="
                                width:120px;
                                flex:0 0 120px;
                                padding:0;
                                height:48px;
                            ">
                            Search
                        </button>

                        @if(request()->filled('search'))
                            <a href="{{ route('restaurant.products', $restaurant->slug) }}"
                                class="btn-black"
                                style="text-decoration:none;padding:11px 18px;">
                                Clear
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Products Grid --}}
            <div class="res-products-grid">

                @forelse($products as $product)
                    <div style="background:#fff; border-radius:20px; overflow:visible; box-shadow:0 2px 16px rgba(0,0,0,.07); border:1px solid #E8DFD2; transition:all .22s;"
                        onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 16px 40px rgba(0,0,0,.12)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 16px rgba(0,0,0,.07)'">

                        <div style="position:relative; overflow:hidden;">
                            <img 
                            {{-- src="{{ $product->image ? asset('storage/' . $product->image) : asset('default.png') }}" --}}
                                src="{{ config('services.google_drive.image_url') . $product->image }}"
                                style="width:100%; height:200px; object-fit:cover; display:block; transition:transform .5s;"
                                onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">

                            <div style="position:absolute; top:12px; left:12px;">
                                @if($product->product_type == 'veg')
                                    <div class="product-type-badge veg" title="Vegetarian"><span></span></div>
                                @elseif($product->product_type == 'non_veg')
                                    <div class="product-type-badge non-veg" title="Non-Vegetarian"><span></span></div>
                                @else
                                    <div class="product-type-badge bev" title="Beverage"><span></span></div>
                                @endif
                            </div>

                            <div
                                style="position:absolute; top:12px; right:12px; background:rgba(255,255,255,0.95); border-radius:999px; padding:4px 12px;">
                                <span style="font-size:14px; font-weight:800; color:#D9582B;">£{{ $product->price }}</span>
                            </div>

                            {{-- If product has an active offer/discount --}}
                            {{-- @if(isset($product->activeOffer) && $product->activeOffer)
                                <div
                                    style="position:absolute; bottom:12px; left:12px; background:{{ $product->activeOffer->type === 'discount' ? '#16A34A' : '#D9582B' }}; color:#fff; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:700;">
                                    {{ $product->activeOffer->type === 'discount' ? '🏷️' : '🎁' }}
                                    @if($product->activeOffer->value_type === 'percent')
                                        {{ $product->activeOffer->value }}% OFF
                                    @else
                                        £{{ $product->activeOffer->value }} OFF
                                    @endif
                                </div>
                            @endif --}}
                        </div>


                        <div style="padding:16px;">
                            <h3
                                style="font-weight:700; font-size:15px; margin:0 0 6px; line-height:1.3; color:#1A1411; font-family:'Plus Jakarta Sans',sans-serif; display:flex; align-items:center; justify-content:space-between; gap:8px;">
                                <span>{{ $product->name }}</span>
                                @if(($product->product_type ?? 'veg') === 'veg')
                                    <span style="display:inline-flex; align-items:center; gap:4px; padding:2px 7px; border-radius:6px; font-size:10.5px; font-weight:700; background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; flex-shrink:0;">
                                        <span style="width:6px; height:6px; border-radius:50%; background:#059669; display:inline-block;"></span> Veg
                                    </span>
                                @else
                                    <span style="display:inline-flex; align-items:center; gap:4px; padding:2px 7px; border-radius:6px; font-size:10.5px; font-weight:700; background:#FFF1F2; color:#B91C1C; border:1px solid #FECDD3; flex-shrink:0;">
                                        <span style="width:6px; height:6px; border-radius:50%; background:#DC2626; display:inline-block;"></span> Non-Veg
                                    </span>
                                @endif
                            </h3>
                            
                            <p style="color:#8A7F77; font-size:13px; line-height:1.55; margin:0 0 14px;">
                                <!-- {{ Str::limit($product->description, 70) }} -->
                                {{ Str::limit(strip_tags($product->description), 80) }}

                            </p>
                            <div style="display:flex; gap:8px; justify-content:space-between; text-align:center; margin-top:2px; margin-bottom:8px;">
                                <div class="info-tooltip">
                                    <span class="details-link">Allergy & Dietary</span>

                                        <div class="tooltip-content">
                                            <h6>Allergy Information</h6>

                                            @if($product->allergies->count())
                                                <ul style="margin:0;padding-left:18px;list-style:disc;">
                                                    @foreach($product->allergies as $allergy)
                                                        <li style="font-size:12px;line-height:1.5;">
                                                            {{ $allergy->allergy }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p style="font-size:12px;">May contain common allergens.</p>
                                            @endif

                                            <h6 style="margin-top:10px;">Dietary Information</h6>

                                            @if($product->dietaries->count())
                                                <ul style="margin:0;padding-left:18px;list-style:disc;">
                                                    @foreach($product->dietaries as $dietary)
                                                        <li style="font-size:12px;line-height:1.5;">
                                                            {{ $dietary->dietary }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p style="font-size:12px;">
                                                    @if($product->product_type == 'veg')
                                                        🟢 Vegetarian
                                                    @elseif($product->product_type == 'non_veg')
                                                        🔴 Non Vegetarian
                                                    @else
                                                        🥤 Beverage
                                                    @endif
                                                </p>
                                            @endif
                                        </div>
                                </div>
                                @php
                                    $arImage = $product->image_3d
                                        ? asset('storage/' . $product->image_3d)
                                        : config('services.google_drive.image_url') . $product->image;
                                @endphp
                                {{-- <a href="{{ url('/product/' . $product->id) }}">
                                    <div class="info-tooltip">
                                        <span class="details-link">Details</span>
                                    </div>
                                </a> --}}
                                <a href="javascript:void(0)" onclick="openAR('{{ $arImage }}')">
                                    <div class="info-tooltip">
                                        <span class="details-link">3D View</span>
                                    </div>
                                </a>
                            </div>
                            {{-- <div style="display:flex; gap:8px;">
                                <a href="javascript:void(0)" class="btn-black"
                                    onclick="openAR('{{ asset('storage/' . $product->image) }}')" style="flex:1;">
                                    3D View
                                </a>
                                <!-- <form method="POST" action="/cart/add" style="flex:1;"> -->
                                <form class="addCartForm" style="flex:1;">
                                    @csrf

                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    <button class="btn-primary" type="submit">

                                        Add

                                    </button>
                                </form>
                            </div> --}}
                           
                            <div style="display:flex; gap:8px; align-items:center;">

                                <a href="{{ url('/product/' . $product->id) }}"
                                    class="btn-black"
                                    {{-- onclick="openAR('{{ asset('storage/' . ($product->image_3d ?: $product->image)) }}')" --}}
                                    {{-- onclick="openAR('{{ $arImage }}')" --}}
                                    style="flex:1;">
                                    Details
                                </a>

                                {{-- <form class="addCartForm"
                                    style="flex:1;"
                                    data-product="{{ $product->id }}"> --}}
                                @if(!$isAdmin)    
                                @auth
                                    <form class="addCartForm"
                                        style="flex:1;"
                                        data-product="{{ $product->id }}"
                                        {{-- data-cart-key="" --}}
                                        data-variants='@json($product->variants)'
                                        data-addons='@json($product->addons)'
                                        {{-- data-qty="{{ session('cart')[$product->id]['quantity'] ?? 0 }}" --}}
                                        {{-- data-qty="0" --}}
                                        >    

                                        @csrf

                                        <input type="hidden"
                                            name="product_id"
                                            value="{{ $product->id }}">
                                        <input
                                            type="hidden"
                                            name="variant_id"
                                            class="variantId">    

                                        <input type="hidden"
                                            name="quantity"
                                            value="1"
                                            class="qtyInput">

                                        {{-- ADD BUTTON --}}
                                        <button class="btn-primary addBtn"
                                            type="submit">

                                            Add

                                        </button>

                                        {{-- QUANTITY BOX --}}
                                        {{-- <div class="qtyBox"
                                            style="
                                                display:none;
                                                align-items:center;
                                                overflow:hidden;
                                                border-radius:14px;
                                                border:1px solid #E5E7EB;
                                                height:42px;
                                            ">

                                            <button type="button"
                                                class="qtyMinus"
                                                style="
                                                    width:42px;
                                                    height:42px;
                                                    border:none;
                                                    background:#FAF6EF;
                                                    font-size:22px;
                                                    font-weight:700;
                                                    cursor:pointer;
                                                ">
                                                −
                                            </button>

                                            <div class="qtyValue"
                                                style="
                                                    width:48px;
                                                    text-align:center;
                                                    font-weight:700;
                                                    font-size:15px;
                                                    background:#fff;
                                                ">
                                                1
                                            </div>

                                            <button type="button"
                                                class="qtyPlus"
                                                style="
                                                    width:42px;
                                                    height:42px;
                                                    border:none;
                                                    background:#D9582B;
                                                    color:#fff;
                                                    font-size:22px;
                                                    font-weight:700;
                                                    cursor:pointer;
                                                ">
                                                +
                                            </button>

                                        </div> --}}

                                    </form>
                                @else
                                @php
                                    session(['login_redirect' => request()->getRequestUri()]);
                                @endphp

                                    <a href="{{ route('login') }}"
                                        class="btn-primary"
                                        style="
                                            flex:1;
                                            display:flex;
                                            justify-content:center;
                                            align-items:center;
                                            text-decoration:none;
                                        ">

                                        Add

                                    </a>

                                @endauth
                                @endif

                            </div>
                        </div>
                    </div>

                @empty
                    <div
                        style="grid-column:1/-1; text-align:center; padding:80px 20px; background:#fff; border-radius:20px; border:1px solid #E8DFD2;">
                        <div
                            style="width:80px; height:80px; background:#FBE9E1; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                            <svg width="36" height="36" fill="none" stroke="#D9582B" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z" />
                                <path d="M12 22V12M3.27 6.96L12 12.01l8.73-5.05" />
                            </svg>
                        </div>
                        <h3 style="font-size:20px; font-weight:700; margin-bottom:8px; color:#1A1411;">No Products Found</h3>
                        <p style="color:#8A7F77; font-size:14px; margin:0 0 20px;">This category has no products right now.</p>
                        <a href="{{ url('/restaurant/' . $restaurant->slug) }}" class="btn-primary"
                            style="display:inline-flex; width:auto; padding:12px 24px; text-decoration:none;">
                            ← View All Items
                        </a>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

    <div id="variantModal"
        style="display:none;
                position:fixed;
                inset:0;
                background:rgba(0,0,0,.6);
                z-index:999999;">

        <div style="
            background:white;
            width:400px;
            max-width:95%;
            margin:80px auto;
            border-radius:20px;
            padding:20px;">

            {{-- <h3>Select Variant</h3> --}}

            <div id="variantOptions"></div>

            <div style="display:flex;gap:10px;margin-top:20px">

                <button
                    onclick="closeVariantModal()"
                    class="btn-black">
                    Cancel
                </button>

                <button
                    onclick="confirmVariant()"
                    class="btn-primary">
                    Add To Cart
                </button>

            </div>

        </div>

    </div>

    {{-- ======== AR / 3D MODAL ======== --}}
    <div id="arModal" style="display:none; position:fixed; inset:0; background:#000; z-index:999999;">
        <span onclick="closeAR()"
            style="position:fixed; top:15px; left:15px; z-index:99999; background:#fff; color:rgba(0,0,0,0.7); width:42px; height:42px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:20px;">✖</span>
        <video id="camera" autoplay playsinline
            style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;"></video>
        <div
            style="position:relative; z-index:10; width:100%; height:100%; display:flex; flex-direction:column; justify-content:center; align-items:center;">
            <div style="width:min(80vw,350px); height:min(80vw,350px); perspective:1000px;">
                <div id="pizza"
                    style="width:100%; height:100%; background-size:contain; background-repeat:no-repeat; background-position:center; transform-style:preserve-3d; transition:transform .2s ease; cursor:grab;">
                </div>
            </div>
            <p
                style="color:#fff; margin-top:15px; font-size:14px; background:rgba(0,0,0,0.6); padding:8px 14px; border-radius:30px;">
                Drag to rotate</p>
        </div>
    </div>

    <div id="favoriteModal"
        class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">

        <div class="bg-white rounded-3xl p-8 max-w-md w-full" style="font-family:'Plus Jakarta Sans',sans-serif;">

            <h2 style="font-size:22px; font-weight:800; margin-bottom:10px; color:#1A1411;">
                ⭐ Add Restaurant To Favorites
            </h2>

            <p style="color:#8A7F77; margin-bottom:24px; font-size:14px;">
                Do you want to add this restaurant to your favorites?
            </p>

            <div class="flex gap-3">

                <button
                    onclick="saveFavorite()"
                    style="flex:1; background:#D9582B; color:#fff; padding:13px; border-radius:14px; font-weight:700; border:none; cursor:pointer;">
                    Yes
                </button>

                <button
                    onclick="closeFavoritePopup()"
                    style="flex:1; background:#fff; color:#4A403A; padding:13px; border-radius:14px; font-weight:700; border:1.5px solid #E5E7EB; cursor:pointer;">
                    No
                </button>

            </div>

        </div>

    </div>

    <div id="cartReplaceModal"
        style="
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.6);
        z-index:999999;
        align-items:center;
        justify-content:center;">

        <div style="
            background:#fff;
            width:420px;
            max-width:95%;
            border-radius:20px;
            padding:25px;">

            <h3 style="
                margin:0 0 10px;
                font-size:22px;
                font-weight:700;">
                Replace Cart?
            </h3>

            <p id="cartReplaceText"
                style="
                    color:#666;
                    line-height:1.6;
                    margin-bottom:25px;">
                Your cart contains items from another restaurant.
            </p>

            <div style="display:flex;gap:12px;">

                <button
                    type="button"
                    onclick="closeCartReplaceModal()"
                    class="btn-black"
                    style="flex:1;">
                    Cancel
                </button>

                <button
                    type="button"
                    id="confirmReplaceCart"
                    class="btn-primary"
                    style="flex:1;">
                    Replace Cart
                </button>

            </div>

        </div>

    </div>

    <script>
        /* ---- AR ---- */
        const video = document.getElementById('camera');
        const pizza = document.getElementById('pizza');
        let rotY = 0, dragging = false, startX = 0;

        async function openAR(img) {
            document.getElementById('arModal').style.display = 'block';
            pizza.style.backgroundImage = `url('${img}')`;
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
                video.srcObject = stream;
            } catch (e) { alert('Please allow camera access'); }
        }
        function closeAR() {
            document.getElementById('arModal').style.display = 'none';
            if (video.srcObject) video.srcObject.getTracks().forEach(t => t.stop());
        }
        pizza.addEventListener('mousedown', e => { dragging = true; startX = e.clientX; });
        document.addEventListener('mouseup', () => dragging = false);
        document.addEventListener('mousemove', e => {
            if (!dragging) return;
            rotY += (e.clientX - startX) * 0.7;
            pizza.style.transform = `rotateY(${rotY}deg)`;
            startX = e.clientX;
        });
        pizza.addEventListener('touchstart', e => { dragging = true; startX = e.touches[0].clientX; });
        pizza.addEventListener('touchend', () => dragging = false);
        pizza.addEventListener('touchmove', e => {
            if (!dragging) return;
            rotY += (e.touches[0].clientX - startX) * 0.7;
            pizza.style.transform = `rotateY(${rotY}deg)`;
            startX = e.touches[0].clientX;
        });

        /* ---- OFFER SLIDER ---- */
        const resTrack = document.getElementById('resOfferTrack');
        const resDots = document.getElementById('resDots');

        if (resTrack) {
            const slides = resTrack.querySelectorAll('.res-offer-slide');
            let cur = 0;
            const total = slides.length;

            const spv = () => window.innerWidth <= 560 ? 1 : window.innerWidth <= 900 ? 2 : 3;
            const max = () => Math.max(0, total - spv());

            function buildDots() {
                if (!resDots) return;
                resDots.innerHTML = '';
                for (let i = 0; i <= max(); i++) {
                    const d = document.createElement('button');
                    d.className = 'res-dot' + (i === cur ? ' active' : '');
                    d.onclick = () => goTo(i);
                    resDots.appendChild(d);
                }
            }

            function goTo(idx) {
                cur = Math.max(0, Math.min(idx, max()));
                const w = slides[0].offsetWidth + 16;
                resTrack.style.transform = `translateX(-${cur * w}px)`;
                buildDots();
            }

            window.resSliderNext = () => goTo(cur + 1);
            window.resSliderPrev = () => goTo(cur - 1);

            buildDots();
            window.addEventListener('resize', () => goTo(Math.min(cur, max())));
            setInterval(() => goTo(cur >= max() ? 0 : cur + 1), 3500);
        }
    </script>
    <script>
        let activeForm = null;

        let pendingCartForm = null;
        let pendingCartData = null;


        function showCartReplaceModal(message, form, formData)
        {
            pendingCartForm = form;
            pendingCartData = formData;

            document.getElementById('cartReplaceText').innerText = message;

            document.getElementById('cartReplaceModal').style.display = 'flex';
        }

        function closeCartReplaceModal()
        {
            document.getElementById('cartReplaceModal').style.display = 'none';
        }

        document.querySelectorAll('.addCartForm').forEach(form => {

            // const addBtn   = form.querySelector('.addBtn');
            // const qtyBox   = form.querySelector('.qtyBox');
            // const qtyValue = form.querySelector('.qtyValue');

            const productId =
                form.querySelector('[name="product_id"]').value;

            // let cartKey = form.dataset.cartKey;    

            // // REAL SESSION QTY
            // let qty = parseInt(
            //     form.dataset.qty || 0
            // );

            // form.dataset.cartKey =
            //             form.dataset.cartKey || '';

            // SHOW EXISTING QTY
            // if(qty > 0){

            //     addBtn.style.display = 'none';

            //     qtyBox.style.display = 'flex';

            //     qtyValue.innerText = qty;

            // }

            form.addEventListener('submit', function(e){

                e.preventDefault();

                const variants =
                    JSON.parse(
                        form.dataset.variants || '[]'
                    );

                // no variants
                // if(variants.length == 0){

                //     if(variants.length){

                //         form.querySelector('.variantId').value =
                //             variants[0].id;
                //     }

                //     submitCart(form);

                //     return;
                // }


                const addons =
                    JSON.parse(
                        form.dataset.addons || '[]'
                    );

                // If there are no variants AND no addons,
                // add directly to cart.
                if(variants.length === 0 && addons.length === 0){

                    submitCart(form);

                    return;
                }

                activeForm = form;

                // let html = '';

                // variants.forEach(v => {

                //     html += `
                //         <label
                //             style="
                //             display:flex;
                //             justify-content:space-between;
                //             border:1px solid #ddd;
                //             padding:12px;
                //             margin-bottom:10px;
                //             border-radius:10px;
                //             cursor:pointer;
                //         ">
                //             <span>${v.name}</span>

                //             <span>£${v.price}</span>

                //             <input
                //                 type="radio"
                //                 name="variantSelect"
                //                 value="${v.id}">
                //         </label>
                //     `;
                // });

                // document.getElementById(
                //     'variantOptions'
                // ).innerHTML = html;

                // document.getElementById(
                //     'variantModal'
                // ).style.display = 'block';

                // const addons =
                //     JSON.parse(
                //         form.dataset.addons || '[]'
                //     );

                let html = '';

                /*
                |--------------------------------------------------------------------------
                | Variants
                |--------------------------------------------------------------------------
                */

                if (variants.length) {

                    html += `
                        <div style="margin-bottom:20px;">

                            <h3 style="
                                margin-bottom:10px;
                                font-size:16px;
                                font-weight:bold;
                            ">
                                Select Variant
                            </h3>

                            <select
                                id="variantSelect"
                                style="
                                    width:100%;
                                    padding:14px 16px;
                                    border:2px solid #E5E7EB;
                                    border-radius:12px;
                                    font-size:14px;
                                    outline:none;
                                    background:#fff;
                                    cursor:pointer;
                                ">
                    `;

                    variants.forEach((v, index) => {

                        const selected =
                            v.name.toLowerCase() === 'regular'
                                ? 'selected'
                                : (
                                    !variants.some(x => x.name.toLowerCase() === 'regular') && index === 0
                                        ? 'selected'
                                        : ''
                                );

                        html += `
                            <option value="${v.id}" ${selected}>
                                ${v.name} - £${v.price}
                            </option>
                        `;
                    });

                    html += `
                            </select>

                        </div>
                    `;
                }

                /*
                |--------------------------------------------------------------------------
                | Addons
                |--------------------------------------------------------------------------
                */

                if(addons.length){

                    const grouped = {};

                    addons.forEach(a => {

                        if(!grouped[a.category_name]){

                            grouped[a.category_name] = [];

                        }

                        grouped[a.category_name].push(a);

                    });

                    Object.keys(grouped).forEach(category => {

                        html += `

                        <h3 style="
                            margin-top:20px;
                            margin-bottom:10px;
                            font-size:16px;
                            font-weight:bold;
                        ">
                            ${category}
                        </h3>

                        <div
                            style="
                                display:grid;
                                grid-template-columns:repeat(2,1fr);
                                gap:10px;
                            ">

                        `;

                        grouped[category].forEach(addon => {

                            html += `

                            <div
                                class="addon-card"
                                data-id="${addon.id}"
                                style="
                                    border:2px solid #E5E7EB;
                                    border-radius:12px;
                                    padding:12px;
                                    cursor:pointer;
                                    transition:.2s;
                                ">

                                <div style="font-weight:600; fonst-size:10px;">

                                    ${addon.addon_name}

                                </div>

                                <div style="
                                    margin-top:6px;
                                    color:#777;
                                    font-size:10px;
                                ">

                                    +£${addon.price}

                                </div>

                            </div>

                            `;

                        });

                        html += `</div>`;

                    });

                }

                document.getElementById(
                    'variantOptions'
                ).innerHTML = html;

                document.getElementById(
                    'variantModal'
                ).style.display = 'block';


                // let selectedVariant = null;

                // window.selectedVariant = null;

                // document.querySelectorAll('.variant-card').forEach(card=>{

                //     card.onclick=function(){

                //         document.querySelectorAll('.variant-card').forEach(c=>{

                //             c.style.borderColor='#E5E7EB';
                //             c.style.background='#fff';

                //         });

                //         this.style.borderColor='#D9582B';
                //         this.style.background='#FBE9E1';

                //         // selectedVariant=this.dataset.id;
                //         window.selectedVariant=this.dataset.id;

                //     };

                // });

                // const selectedAddons=[];
                window.selectedAddons=[];

                document.querySelectorAll('.addon-card').forEach(card=>{

                    card.onclick=function(){

                        const id=this.dataset.id;

                        if(this.classList.contains('selected')){

                            this.classList.remove('selected');

                            this.style.borderColor='#E5E7EB';
                            this.style.background='#fff';

                            // const index=selectedAddons.indexOf(id);
                            const index=window.selectedAddons.indexOf(id);

                            if(index>-1){

                                // selectedAddons.splice(index,1);
                                window.selectedAddons.splice(index,1);

                            }

                        }else{

                            this.classList.add('selected');

                            this.style.borderColor='#D9582B';
                            this.style.background='#FBE9E1';

                            // selectedAddons.push(id);
                            window.selectedAddons.push(id);

                        }

                    };

                });

                // window.selectedVariant=selectedVariant;
                // window.selectedAddons=selectedAddons;
            });


            // PLUS
            // form.querySelector('.qtyPlus')
            // .addEventListener('click', async () => {

            //     try{

            //         // await fetch(
            //         //     `/cart/increase/${productId}`
            //         // );

            //         await fetch(
            //             `/cart/increase/${form.dataset.cartKey}`
            //         );

            //         qty++;

            //         form.dataset.qty = qty;

            //         qtyValue.innerText = qty;

            //         updateCountFromPage();

            //     }catch(err){

            //         console.log(err);

            //     }

            // });


            // MINUS
            // form.querySelector('.qtyMinus')
            // .addEventListener('click', async () => {

            //     try{

            //         if(qty > 1){

            //             // await fetch(
            //             //     `/cart/decrease/${productId}`
            //             // );
            //             await fetch(
            //                 `/cart/decrease/${form.dataset.cartKey}`
            //             );

            //             qty--;

            //             form.dataset.qty = qty;

            //             qtyValue.innerText = qty;

            //         }else{

            //             // await fetch(
            //             //     `/cart/remove/${productId}`
            //             // );

            //             await fetch(
            //                 `/cart/remove/${form.dataset.cartKey}`
            //             );

            //             qty = 0;

            //             form.dataset.qty = qty;

            //             qtyBox.style.display = 'none';

            //             addBtn.style.display = 'flex';

            //         }

            //         updateCountFromPage();

            //     }catch(err){

            //         console.log(err);

            //     }

            // });

        });

        function closeVariantModal()
        {
            document
                .getElementById('variantModal')
                .style.display = 'none';
        }

        // function confirmVariant()
        // {
        //     const selected =
        //         document.querySelector(
        //             'input[name="variantSelect"]:checked'
        //         );

        //     if(!selected){

        //         alert(
        //             'Please select a variant'
        //         );

        //         return;
        //     }

        //     activeForm
        //         .querySelector('.variantId')
        //         .value =
        //         selected.value;

        //     closeVariantModal();

        //     submitCart(activeForm);
        // }

        function confirmVariant()
        {
            // Remove old hidden addon inputs
            activeForm
                .querySelectorAll('.addonInput')
                .forEach(e => e.remove());

            // Variant
            // if(window.selectedVariant){

            //     activeForm
            //         .querySelector('.variantId')
            //         .value =
            //         window.selectedVariant;

            // }

             const variantSelect = document.getElementById('variantSelect');

                if (variantSelect && variantSelect.value) {

                    activeForm
                        .querySelector('.variantId')
                        .value = variantSelect.value;

                }

            // Addons
            if(window.selectedAddons){

                window.selectedAddons.forEach(id=>{

                    const input =
                        document.createElement('input');

                    input.type='hidden';

                    input.name='addons[]';

                    input.value=id;

                    input.className='addonInput';

                    activeForm.appendChild(input);

                });

            }

            closeVariantModal();

            submitCart(activeForm);
        }

        async function submitCart(form)
        {
            const addBtn = form ? form.querySelector('button[type="submit"], .addBtn, .btn-primary') : null;
            let origBtnHtml = '';
            if (addBtn) {
                origBtnHtml = addBtn.innerHTML;
                addBtn.disabled = true;
                addBtn.style.opacity = '0.75';
                addBtn.innerHTML = '<span style="display:inline-block; animation:spin 0.8s linear infinite;">⏳</span> Adding...';
            }

            const fd = new FormData(form);

            try{
                const res = await fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: fd
                });

                const data = await res.json();

                // Different restaurant
                if(data.different_restaurant){
                    showCartReplaceModal(data.message, form, fd);
                    return;
                }

                if(data.success){
                    updateCounts(data.count);
                    closeVariantModal();
                    if (typeof window.showElegantCartToast === 'function') {
                        const cardName = form ? (form.closest('div[style*="border-radius:20px"]')?.querySelector('h3 span')?.textContent || '') : '';
                        window.showElegantCartToast(cardName);
                    }
                }
            }catch(err){
                console.log(err);
            }finally{
                if (addBtn) {
                    addBtn.disabled = false;
                    addBtn.style.opacity = '1';
                    addBtn.innerHTML = origBtnHtml;
                }
            }
        }

        // UPDATE COUNT
        function updateCountFromPage(){

            fetch('/cart-count')

            .then(res => res.json())

            .then(data => {

                updateCounts(data.count);

            });

        }


        function updateCounts(count){

            const cartCount =
                document.getElementById('cartCount');

            if(cartCount){

                cartCount.innerHTML = count;

            }

            const mobile =
                document.getElementById('mobileCartCount');

            if(mobile){

                mobile.innerHTML = count;

            }

        }

        function maybeShowFavoritePopup()
        {
            if(window.isFavorite){
                return;
            }

            const key =
                'favorite_popup_' + window.restaurantId;

            if(localStorage.getItem(key)){
                return;
            }

            document
                .getElementById('favoriteModal')
                .classList.remove('hidden');

            document
                .getElementById('favoriteModal')
                .classList.add('flex');

            localStorage.setItem(key, 'shown');
        }

        function closeFavoritePopup()
        {
            document
                .getElementById('favoriteModal')
                .classList.remove('flex');

            document
                .getElementById('favoriteModal')
                .classList.add('hidden');
        }

        function saveFavorite()
        {
            fetch(
                `/restaurant/${window.restaurantId}/favorite`,
                {
                    method:'POST',
                    headers:{
                        'X-CSRF-TOKEN':
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,

                        'Accept':'application/json'
                    }
                }
            )
            .then(res => res.json())
            .then(data => {

                window.isFavorite = true;

                closeFavoritePopup();

                const icon = document.getElementById('favoriteToggleIcon');
                const label = document.getElementById('favoriteToggleLabel');

                if(icon) icon.innerText = '★';
                if(label) label.innerText = 'Saved';

            });
        }

        document
        .getElementById('confirmReplaceCart')
        .addEventListener('click', async function(){

            closeCartReplaceModal();

            await fetch('/cart/clear',{

                method:'POST',

                headers:{
                    'X-CSRF-TOKEN':
                    document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,

                    'Accept':'application/json'
                }

            });

            submitCart(pendingCartForm);

        });

    </script>
    <script>
        window.restaurantId = @json($restaurant->id);

        window.isFavorite = @json(
            auth()->check()
                ? \App\Models\RestaurantFavorite::where(
                    'restaurant_id',
                    $restaurant->id
                )->where(
                    'user_id',
                    auth()->id()
                )->exists()
                : false
        );
    </script>
@endsection