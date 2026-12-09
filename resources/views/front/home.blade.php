@extends('front.layouts.app')

@section('content')
<style>
    /* Homepage Layout & Components (from HYST Design System) */
    .hyst-main h1, .hyst-main h2, .hyst-main h3, .hyst-main p { margin: 0; }
    .hyst-main h2 {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.2;
        text-wrap: balance;
    }
    .hyst-main img { display: block; max-width: 100%; }
    .hyst-main a { color: inherit; text-decoration: none; }

    /* Hero */
    .hero { background: var(--hero); }
    .hero .w {
        display: grid;
        grid-template-columns: 1fr 1.05fr;
        gap: 56px;
        align-items: center;
        padding-top: 48px;
        padding-bottom: 56px;
    }
    .hero h1 {
        font-size: 54px;
        font-weight: 800;
        line-height: 1.07;
        letter-spacing: -0.04em;
        text-wrap: balance;
        color: var(--ink);
    }
    .hero p.lead {
        font-size: 17px;
        color: var(--ink2);
        font-weight: 500;
        margin: 18px 0 22px;
        max-width: 520px;
    }
    .tabs {
        display: inline-flex;
        background: #EDE4D4;
        border-radius: 10px;
        padding: 3px;
        margin-bottom: 14px;
    }
    .tabs button {
        border: 0;
        background: none;
        padding: 8px 18px;
        border-radius: 8px;
        font: 500 13px var(--font);
        color: var(--mute);
        cursor: pointer;
        transition: all 0.15s;
    }
    .tabs button[aria-pressed="true"] {
        background: var(--white);
        color: var(--ink);
        font-weight: 700;
        box-shadow: 0 1px 3px rgba(26, 20, 17, 0.12);
    }
    .srch {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .srch label {
        flex: 1 1 240px;
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 0 16px;
        color: var(--brand);
        min-height: 52px;
        margin-bottom: 0;
    }
    .srch input {
        border: 0 !important;
        outline: 0 !important;
        box-shadow: none !important;
        font: 500 14px var(--font);
        color: var(--ink);
        width: 100%;
        background: none !important;
        padding: 0 !important;
    }
    .srch input::placeholder { color: var(--mute); }
    .pop {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin-top: 16px;
        font-size: 13px;
        color: var(--ink2);
    }
    .pop b { color: var(--ink); }
    .pop button, .pop a {
        background: none;
        border: none;
        padding: 0;
        font: 600 13px var(--font);
        color: var(--ink2);
        cursor: pointer;
        text-decoration: none;
    }
    .pop button:hover, .pop a:hover { color: var(--brand); }

    .hv { position: relative; }
    .hv img.main {
        width: 100%;
        aspect-ratio: 584/340;
        object-fit: cover;
        border-radius: 24px;
        box-shadow: 0 18px 44px rgba(26, 20, 17, 0.2);
    }
    .badge-float {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 7px;
        background: var(--white);
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 12px;
        font-weight: 700;
        color: var(--ink);
        box-shadow: 0 8px 24px rgba(26, 20, 17, 0.16);
    }
    .badge-float svg { color: var(--green); }
    .badge-float.a { right: -12px; bottom: 68px; }
    .badge-float.b { right: 24px; bottom: 16px; }
    .badge-float.b svg { color: var(--brand); }

    /* Sections */
    .hyst-sec { padding-top: 36px; }
    .sh {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }
    .arrows { display: flex; gap: 8px; }
    .arrows button {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid var(--line);
        background: var(--white);
        color: var(--ink);
        cursor: pointer;
        display: grid;
        place-items: center;
        font-size: 16px;
        transition: border-color 0.15s, color 0.15s;
    }
    .arrows button:hover {
        border-color: var(--brand);
        color: var(--brand);
    }

    /* Categories */
    .cats {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        scroll-behavior: smooth;
        padding-bottom: 8px;
        scrollbar-width: none;
    }
    .cats::-webkit-scrollbar { display: none; }
    .cat {
        flex: 0 0 108px;
        display: block;
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
        text-align: center;
        font-weight: 700;
        font-size: 12.5px;
        color: var(--ink);
        box-shadow: 0 2px 8px rgba(26, 20, 17, 0.06);
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        cursor: pointer;
    }
    .cat:hover, .cat.active-cat {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(26, 20, 17, 0.12);
        border-color: var(--brand);
        color: var(--brand);
    }
    .cat img {
        width: 100%;
        aspect-ratio: 1.18;
        object-fit: cover;
        background: var(--sand);
    }
    .cat span {
        display: block;
        padding: 10px 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Restaurants Grid 3 */
    .grid3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    .rc {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(26, 20, 17, 0.07);
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex;
        flex-direction: column;
    }
    .rc:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px rgba(26, 20, 17, 0.13);
    }
    .cov { position: relative; }
    .cov img {
        width: 100%;
        aspect-ratio: 384/150;
        object-fit: cover;
        background: var(--sand);
    }
    .heart {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--white);
        border: 0;
        display: grid;
        place-items: center;
        cursor: pointer;
        color: var(--ink);
        box-shadow: 0 2px 8px rgba(26, 20, 17, 0.14);
        z-index: 2;
    }
    .heart[aria-pressed="true"] { color: var(--brand); }
    .heart[aria-pressed="true"] svg { fill: var(--brand); }
    .lgo {
        position: absolute;
        left: 16px;
        bottom: -24px;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: var(--white);
        border: 3px solid var(--white);
        box-shadow: 0 2px 8px rgba(26, 20, 17, 0.15);
        display: grid;
        place-items: center;
        font-weight: 800;
        color: var(--brand);
        font-size: 18px;
    }
    .rb {
        padding: 14px 16px 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
    }
    .st {
        align-self: flex-end;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--green-t);
        color: var(--green);
    }
    .st.closed {
        background: #FEE2E2;
        color: #B91C1C;
    }
    .rb h3 {
        font-size: 17px;
        font-weight: 700;
        margin-top: -4px;
        color: var(--ink);
    }
    .rb h3 a:hover { color: var(--brand); }
    .rt {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 13px;
        font-weight: 700;
        color: var(--ink);
    }
    .rt svg { color: #F2B134; fill: #F2B134; stroke: #F2B134; }
    .mt {
        font-size: 13px;
        color: var(--mute);
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .mt2 {
        font-size: 13px;
        color: var(--ink2);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .off {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--gold-t);
        color: var(--gold);
        font-size: 12px;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 8px;
        align-self: flex-start;
        margin-top: auto;
    }

    /* Popular Near You Grid 4 */
    .grid4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }
    .nc {
        display: flex;
        gap: 12px;
        align-items: center;
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 10px;
        box-shadow: 0 2px 8px rgba(26, 20, 17, 0.06);
        transition: transform 0.2s;
    }
    .nc:hover { transform: translateY(-3px); border-color: var(--brand); }
    .nc img {
        width: 64px;
        height: 64px;
        border-radius: 10px;
        object-fit: cover;
        flex: none;
        background: var(--sand);
    }
    .nc > div { min-width: 0; flex: 1; }
    .nc .r1 {
        display: flex;
        justify-content: space-between;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: var(--ink);
    }
    .nc .r1 span:first-child {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .nc p { font-size: 12px; color: var(--ink2); font-weight: 500; }
    .nc p.m { color: var(--mute); font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    /* The HYST Difference */
    .diff {
        display: grid;
        grid-template-columns: 260px repeat(3, 1fr);
        gap: 24px;
        align-items: center;
    }
    .diff h2 { font-size: 30px; line-height: 1.2; margin-top: 6px; }
    .fc {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(26, 20, 17, 0.06);
        transition: transform 0.25s;
    }
    .fc:hover { transform: translateY(-4px); }
    .fc .ic {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--brand-t);
        color: var(--brand);
        font-size: 24px;
        margin-bottom: 12px;
    }
    .fc .ic.g { background: var(--gold-t); color: var(--gold); }
    .fc h3 { font-size: 15px; font-weight: 700; margin-bottom: 6px; color: var(--ink); }
    .fc p { font-size: 13px; color: var(--ink2); font-weight: 500; line-height: 1.5; }

    /* Foodie Circle */
    .circle {
        background: var(--sand);
        margin-top: 48px;
        padding: 56px 0;
    }
    .circle .w {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 64px;
        align-items: center;
    }
    .cv {
        position: relative;
        max-width: 420px;
        margin: 0 auto;
        padding: 16px 40px;
    }
    .cv img {
        width: 100%;
        aspect-ratio: 340/300;
        object-fit: cover;
        border-radius: 24px;
        box-shadow: 0 14px 36px rgba(26, 20, 17, 0.18);
    }
    .cv .badge-float.c { top: 24px; right: 0; }
    .cv .badge-float.d { bottom: 0; left: 0; }
    .cv .badge-float.c svg { color: var(--brand); fill: var(--brand); }
    .circle h2 {
        font-size: 38px;
        letter-spacing: -0.03em;
        margin: 10px 0 14px;
    }
    .circle p {
        font-size: 16px;
        color: var(--ink2);
        font-weight: 500;
        max-width: 500px;
        margin-bottom: 22px;
    }

    /* Special Offers */
    .offers { display: flex; align-items: center; gap: 28px; }
    .offers h2 { white-space: nowrap; }
    .ob {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: linear-gradient(90deg, #E8714A, #F0A94A);
        color: #fff;
        border-radius: 14px;
        padding: 16px 24px;
        font-weight: 700;
        font-size: 17px;
        box-shadow: 0 8px 22px rgba(232, 113, 74, 0.3);
    }
    .ob span { display: flex; align-items: center; gap: 12px; }
    .ob .btn {
        background: #fff;
        color: var(--ink);
        padding: 9px 16px;
        font-size: 13px;
        border-radius: 8px;
    }

    /* Partner & App */
    .pa {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        padding-bottom: 24px;
    }
    .pc, .ap {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        align-items: stretch;
        box-shadow: 0 2px 10px rgba(26, 20, 17, 0.06);
    }
    .pc img { width: 42%; object-fit: cover; flex: none; }
    .pc > div, .ap .at {
        padding: 26px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        justify-content: center;
        min-width: 0;
    }
    .pc h3, .ap h3 {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.25;
        color: var(--ink);
    }
    .pc p { font-size: 13px; color: var(--ink2); font-weight: 500; }
    .pc .cta { display: flex; gap: 10px; flex-wrap: wrap; }
    .ap { background: var(--brand-t); gap: 20px; padding-left: 24px; }
    .phones { position: relative; width: 170px; flex: none; min-height: 210px; }
    .ph1 {
        position: absolute;
        left: 0;
        top: 20px;
        width: 100px;
        height: 190px;
        border-radius: 22px;
        background: var(--brand);
        display: grid;
        place-items: center;
    }
    .ph1 i {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #fff;
        color: var(--brand);
        font-size: 28px;
    }
    .ph1 i svg { fill: var(--brand); }
    .ph2 {
        position: absolute;
        left: 58px;
        top: 36px;
        width: 110px;
        height: 180px;
        border-radius: 22px;
        background: #fff;
        border: 3px solid var(--ink);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 9px;
        font-weight: 600;
        color: var(--ink2);
        text-align: center;
        padding: 6px;
    }
    .qr-box svg { width: 72px !important; height: 72px !important; display: block; }
    .stores { display: flex; gap: 8px; flex-wrap: wrap; }
    .store {
        background: var(--ink);
        color: #fff;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 8px;
        line-height: 1.1;
        display: inline-block;
    }
    .store b { display: block; font-size: 13px; }
    .ap ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 5px;
        font-size: 12px;
        font-weight: 500;
        color: var(--ink2);
    }
    .ap li { display: flex; gap: 6px; align-items: center; }
    .ap li svg { color: var(--green); }

    /* Filter status pill */
    .filter-active-bar {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: var(--brand-t);
        border: 1px solid #F2C4B1;
        border-radius: 12px;
        padding: 10px 16px;
        margin-bottom: 18px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
    }
    .filter-active-bar button {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 8px;
        padding: 5px 12px;
        font: 700 12px var(--font);
        color: var(--brand);
        cursor: pointer;
    }

    @media (prefers-reduced-motion: no-preference) {
        .rc, .fc, .cat, .nc { animation: hystUp 0.45s both; }
        @keyframes hystUp {
            from { opacity: 0.001; transform: translateY(12px); }
            to { opacity: 1; transform: none; }
        }
    }

    /* Tablet */
    @media (max-width: 1100px) {
        .grid4 { grid-template-columns: repeat(2, 1fr); }
        .diff { grid-template-columns: 1fr 1fr 1fr; }
        .diff > div:first-child { grid-column: 1 / -1; }
        .pa { grid-template-columns: 1fr; }
        .hero .w { gap: 32px; }
        .hero h1 { font-size: 44px; }
        .offers { flex-direction: column; align-items: stretch; gap: 14px; }
        .offers h2 { white-space: normal; }
    }

    /* Mobile */
    @media (max-width: 760px) {
        .hero .w { grid-template-columns: 1fr; padding-top: 28px; padding-bottom: 36px; }
        .hero h1 { font-size: 36px; }
        .hv { order: -1; }
        .badge-float.a { right: 8px; bottom: 60px; }
        .badge-float.b { right: 8px; }
        .cat { flex: 0 0 96px; }
        .arrows { display: none; }
        .grid3 { grid-template-columns: 1fr; }
        .grid4 { grid-template-columns: 1fr; }
        .diff { grid-template-columns: 1fr; }
        .circle .w { grid-template-columns: 1fr; gap: 28px; }
        .circle h2 { font-size: 30px; }
        .pc { flex-direction: column; }
        .pc img { width: 100%; height: 180px; }
        .ap { flex-direction: column; align-items: flex-start; padding-top: 20px; }
        .ob { flex-direction: column; align-items: flex-start; }
        .hyst-main h2 { font-size: 23px; }
        .srch .btn { flex: 1; }
    }
</style>

<main class="hyst-main">
    <!-- HERO -->
    <div class="hero">
        <div class="w">
            <div>
                <h1>Your Favourite Food. Your Local Restaurants. Your HYST.</h1>
                <p class="lead">Discover amazing local restaurants, explore delicious food and enjoy convenient delivery straight to your door.</p>

                <div class="tabs" role="group" aria-label="Order type">
                    <button type="button" data-order-type="delivery" aria-pressed="true">Delivery</button>
                    <button type="button" data-order-type="collection" aria-pressed="false">Collection</button>
                </div>

                <form class="srch" id="heroSearchForm">
                    <label>
                        <svg class="i" viewBox="0 0 24 24" style="width:18px;height:18px"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <input id="pc" type="text" placeholder="Enter postcode, address or restaurant name" aria-label="Postcode or delivery address">
                    </label>
                    <button type="submit" class="btn btn-p">
                        <svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                        Search
                    </button>
                    <a class="btn btn-o" href="{{ url('/restaurants') }}">Explore Restaurants</a>
                </form>

                <div class="pop">
                    <b>Popular:</b>
                    <button type="button" class="pop-tag" data-query="pizza">Pizza</button>
                    <button type="button" class="pop-tag" data-query="indian">Indian</button>
                    <button type="button" class="pop-tag" data-query="burger">Burgers</button>
                    <button type="button" class="pop-tag" data-query="halal">Halal</button>
                </div>
            </div>

            <div class="hv">
                <img class="main"
                     src="{{ file_exists(public_path('images/desktopb1.jpg')) ? asset('images/desktopb1.jpg') : 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200&auto=format&fit=crop' }}"
                     alt="Selection of biryani, burgers, pizza and local dishes">
                <div class="badge-float a">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    0% Commission · True Local Prices
                </div>
                <div class="badge-float b">
                    <svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    Fast Delivery via Uber Direct
                </div>
            </div>
        </div>
    </div>

    <!-- CUISINES / CATEGORIES -->
    <section id="cuisines" class="hyst-sec">
        <div class="w">
            <div class="sh">
                <h2>What are you craving today?</h2>
                <div class="arrows">
                    <button type="button" aria-label="Previous" id="cp">‹</button>
                    <button type="button" aria-label="Next" id="cn">›</button>
                </div>
            </div>

            <div class="cats" id="cats">
                @foreach($categories as $category)
                    @php
                        $catImg = file_exists(public_path($category->image))
                            ? asset($category->image)
                            : asset('restaurant/' . $category->image);
                    @endphp
                    <button type="button" class="cat" data-cat-id="{{ $category->id }}" data-cat-name="{{ $category->name }}">
                        <img src="{{ $catImg }}" alt="{{ $category->name }}" loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset('default.png') }}';">
                        <span>{{ $category->name }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- RESTAURANTS YOU'LL LOVE -->
    <section id="restaurants" class="hyst-sec">
        <div class="w">
            <div class="sh">
                <div>
                    <h2>Restaurants You'll Love</h2>
                    <p class="sub">Discover the best food from restaurants around you.</p>
                </div>
                <a class="eyebrow" style="letter-spacing:0;text-transform:none;font-size:14px" href="{{ url('/restaurants') }}">View all →</a>
            </div>

            <div id="filterActiveBar" class="filter-active-bar">
                <span id="filterSummaryText">Showing filtered restaurants</span>
                <button type="button" id="clearFiltersBtn">Clear filters</button>
            </div>

            <div class="grid3" id="homeRestaurantGrid">
                @forelse($restaurants as $restaurant)
                    @php
                        $avgRating = $restaurant->reviews->avg('rating') ?? 0;
                        $catNames = collect($restaurant->category_ids ?? [])
                            ->map(fn($cid) => $categoriesById[$cid]->name ?? null)
                            ->filter()
                            ->take(3)
                            ->values();
                        $dietaryList = collect($restaurant->dietary_categories ?? [])
                            ->map(fn($d) => ucfirst($d))
                            ->take(2)
                            ->values();
                        $metaTags = $catNames->merge($dietaryList)->unique()->take(3)->implode(' · ');
                        if (empty($metaTags)) {
                            $metaTags = $restaurant->location ?? 'Local Restaurant';
                        }

                        $minDeliveryCharge = $restaurant->deliveryCharges->min('charge');
                        $deliveryText = $minDeliveryCharge !== null
                            ? ($minDeliveryCharge > 0 ? '£' . number_format($minDeliveryCharge, 2) . ' delivery' : 'Free delivery')
                            : ($restaurant->home_delivery ? 'Fast delivery' : 'Collection available');

                        $isFav = in_array($restaurant->id, $favoriteIds ?? []);
                        $coverImg = $restaurant->image
                            ? asset('storage/' . $restaurant->image)
                            : 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=900&auto=format&fit=crop';
                    @endphp

                    <article class="rc home-rc"
                             data-name="{{ strtolower($restaurant->name) }}"
                             data-location="{{ strtolower(($restaurant->location ?? '') . ' ' . ($restaurant->postcode ?? '') . ' ' . ($restaurant->city ?? '')) }}"
                             data-categories="{{ implode(',', $restaurant->category_ids ?? []) }}"
                             data-dietary="{{ strtolower(implode(',', $restaurant->dietary_categories ?? [])) }}"
                             data-meta="{{ strtolower($metaTags) }}"
                             data-delivery="{{ $restaurant->home_delivery ? '1' : '0' }}"
                             data-collection="{{ $restaurant->takeaway ? '1' : '0' }}">
                        <div class="cov">
                            <a href="{{ url('/restaurant/' . $restaurant->slug) }}">
                                <img src="{{ $coverImg }}" alt="{{ $restaurant->name }}" loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ asset('default.png') }}';">
                            </a>
                            <button type="button"
                                    class="heart"
                                    aria-pressed="{{ $isFav ? 'true' : 'false' }}"
                                    aria-label="Favourite {{ $restaurant->name }}"
                                    onclick="toggleHomeFavorite(event, {{ $restaurant->id }}, this)">
                                <svg class="i" viewBox="0 0 24 24" style="width:16px;height:16px"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                            </button>
                            <div class="lgo">{{ strtoupper(substr($restaurant->name, 0, 1)) }}</div>
                        </div>

                        <div class="rb">
                            <span class="st {{ $restaurant->is_open ? '' : 'closed' }}">
                                {{ $restaurant->is_open ? 'Open' : 'Closed' }}
                            </span>
                            <h3>
                                <a href="{{ url('/restaurant/' . $restaurant->slug) }}">{{ $restaurant->name }}</a>
                            </h3>
                            <div class="rt">
                                <svg class="i" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>
                                {{ $avgRating > 0 ? number_format($avgRating, 1) : 'New' }}
                            </div>
                            <div class="mt">{{ $metaTags }}</div>
                            <div class="mt2">
                                <svg class="i" viewBox="0 0 24 24" style="width:14px;height:14px"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                20–35 min · {{ $deliveryText }}
                            </div>

                            @if($restaurant->featuredOffer)
                                <span class="off">
                                    <svg class="i" viewBox="0 0 24 24" style="width:13px;height:13px"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8Z"/><circle cx="7" cy="7" r="1"/></svg>
                                    @if($restaurant->featuredOffer->value_type == 'percent')
                                        {{ $restaurant->featuredOffer->value }}% OFF
                                    @else
                                        £{{ $restaurant->featuredOffer->value }} OFF
                                    @endif
                                    · {{ Str::limit($restaurant->featuredOffer->title, 26) }}
                                </span>
                            @endif
                        </div>
                    </article>
                @empty
                    <div style="grid-column:1/-1;text-align:center;background:var(--white);border:1px solid var(--line);border-radius:16px;padding:48px 20px;">
                        <h3 style="font-size:18px;font-weight:700;margin-bottom:6px;">No restaurants available right now</h3>
                        <p class="sub">Please check back shortly or try another postcode.</p>
                    </div>
                @endforelse
            </div>

            <div id="homeNoMatch" style="display:none;text-align:center;background:var(--white);border:1px solid var(--line);border-radius:16px;padding:48px 20px;margin-top:16px;">
                <h3 style="font-size:18px;font-weight:700;margin-bottom:6px;">No matching restaurants found</h3>
                <p class="sub">Try clearing your search or selecting another cuisine.</p>
            </div>

            <div id="homeShowMoreWrap" style="text-align:center;margin-top:24px;display:none;">
                <button type="button" id="homeShowMoreBtn" class="btn btn-o">View More Restaurants</button>
            </div>
        </div>
    </section>

    <!-- POPULAR NEAR YOU -->
    <section class="hyst-sec">
        <div class="w">
            <div class="sh">
                <h2>Popular Near You</h2>
                <a style="color:var(--brand);font-weight:700;font-size:14px" href="{{ url('/restaurants') }}">View All</a>
            </div>
            <div class="grid4">
                @foreach($restaurants->take(8) as $near)
                    @php
                        $nearRating = $near->reviews->avg('rating') ?? 0;
                        $nearCats = collect($near->category_ids ?? [])
                            ->map(fn($cid) => $categoriesById[$cid]->name ?? null)
                            ->filter()
                            ->take(3)
                            ->implode(' · ');
                        if (empty($nearCats)) {
                            $nearCats = $near->location ?? 'Local Kitchen';
                        }
                        $nearMinCharge = $near->deliveryCharges->min('charge');
                        $nearFee = $nearMinCharge !== null
                            ? ($nearMinCharge > 0 ? '£' . number_format($nearMinCharge, 2) : 'Free')
                            : '£1.99';
                        $nearImg = $near->image
                            ? asset('storage/' . $near->image)
                            : 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=300&auto=format&fit=crop';
                    @endphp
                    <a class="nc" href="{{ url('/restaurant/' . $near->slug) }}">
                        <img src="{{ $nearImg }}" alt="{{ $near->name }}" loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset('default.png') }}';">
                        <div>
                            <div class="r1">
                                <span>{{ $near->name }}</span>
                                <span class="rt">
                                    <svg class="i" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>
                                    {{ $nearRating > 0 ? number_format($nearRating, 1) : 'New' }}
                                </span>
                            </div>
                            <p>20–35 min · {{ $nearFee }}</p>
                            <p class="m">{{ $nearCats }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- THE HYST DIFFERENCE -->
    <section class="hyst-sec">
        <div class="w diff">
            <div>
                <span class="eyebrow">The HYST Difference</span>
                <h2>Food Ordering Should Be Better.</h2>
            </div>
            <div class="fc">
                <div class="ic">
                    <svg class="i" viewBox="0 0 24 24"><path d="M3 9l1-5h16l1 5M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M5 12v8h14v-8"/></svg>
                </div>
                <h3>Supporting Local Restaurants</h3>
                <p>Discover independent restaurants and support local food businesses with zero commission.</p>
            </div>
            <div class="fc">
                <div class="ic g">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8Z"/><circle cx="7" cy="7" r="1"/></svg>
                </div>
                <h3>Transparent Pricing</h3>
                <p>Enjoy clear and transparent pricing throughout the ordering journey — genuine menu prices.</p>
            </div>
            <div class="fc">
                <div class="ic">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                </div>
                <h3>Food You'll Love</h3>
                <p>Explore delicious meals and discover new local favourites in Hounslow &amp; across the UK.</p>
            </div>
        </div>
    </section>

    <!-- FOODIE CIRCLE -->
    <div class="circle" id="circle">
        <div class="w">
            <div class="cv">
                <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=900&auto=format&fit=crop"
                     alt="Friends enjoying a meal together" loading="lazy">
                <div class="badge-float c">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                    Share your finds
                </div>
                <div class="badge-float d">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    Private circles
                </div>
            </div>
            <div>
                <span class="eyebrow">Foodie Circle</span>
                <h2>More Than Food. It's a Community.</h2>
                <p>Share honest dining thoughts, discover secret menu items, and connect with fellow foodies. Real recommendations from real people.</p>
                <a class="btn btn-p" href="{{ route('front.community.index') }}">Explore Foodie Circle →</a>
            </div>
        </div>
    </div>

    <!-- SPECIAL OFFERS -->
    <section class="hyst-sec">
        <div class="w offers">
            <div>
                <span class="eyebrow">Special Offers</span>
                <h2>Something Delicious Is Waiting.</h2>
            </div>
            <div class="ob">
                <span>
                    <svg class="i" viewBox="0 0 24 24" style="font-size:22px"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8Z"/><circle cx="7" cy="7" r="1"/></svg>
                    @if(!empty($liveOffer))
                        @if($liveOffer->value_type == 'percent')
                            {{ $liveOffer->value }}% OFF
                        @else
                            £{{ $liveOffer->value }} OFF
                        @endif
                        — {{ $liveOffer->title }}
                        @if($liveOffer->restaurant)
                            at {{ $liveOffer->restaurant->name }}
                        @endif
                    @else
                        Save on your next local order — zero commission deals live now
                    @endif
                </span>
                <a class="btn" href="{{ url('/offers') }}">View Offers</a>
            </div>
        </div>
    </section>

    <!-- PARTNER & APP PROMOTION -->
    <section id="partner" class="hyst-sec">
        <div class="w pa">
            <div class="pc">
                <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?q=80&w=800&auto=format&fit=crop"
                     alt="Chef plating a dish in a restaurant kitchen" loading="lazy">
                <div>
                    <h3>Your Restaurant Deserves More.</h3>
                    <p>Join HYST and connect with more customers while keeping 100% of your menu revenue.</p>
                    <div class="cta">
                        <button type="button" class="btn btn-p btn-s" onclick="openPartnerModal()">Become a HYST Partner</button>
                        <a class="btn btn-o btn-s" href="{{ route('marketing.commission-free-restaurant-ordering') }}">Learn More</a>
                    </div>
                </div>
            </div>

            <div class="ap">
                <div class="phones">
                    <div class="ph1">
                        <i>
                            <svg class="i" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/></svg>
                        </i>
                    </div>
                    <div class="ph2">
                        <div class="qr-box">{!! $qrCode !!}</div>
                        Scan to get the app
                    </div>
                </div>
                <div class="at">
                    <h3>Your Favourite Food, Just a Tap Away.</h3>
                    <div class="stores">
                        <a href="{{ url('/restaurants') }}" class="store">Download on the<b>App Store</b></a>
                        <a href="{{ url('/restaurants') }}" class="store">GET IT ON<b>Google Play</b></a>
                    </div>
                    <ul>
                        <li><svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Order faster on mobile</li>
                        <li><svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Live order tracking</li>
                        <li><svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Offers from local restaurants</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    const catsEl = document.getElementById('cats');
    const cp = document.getElementById('cp');
    const cn = document.getElementById('cn');
    if (cp && catsEl) cp.onclick = () => catsEl.scrollBy({ left: -300, behavior: 'smooth' });
    if (cn && catsEl) cn.onclick = () => catsEl.scrollBy({ left: 300, behavior: 'smooth' });

    const cards = Array.from(document.querySelectorAll('.home-rc'));
    const searchInput = document.getElementById('pc');
    const searchForm = document.getElementById('heroSearchForm');
    const orderTabs = document.querySelectorAll('.tabs button');
    const catButtons = document.querySelectorAll('.cat[data-cat-id]');
    const popTags = document.querySelectorAll('.pop-tag');
    const filterBar = document.getElementById('filterActiveBar');
    const filterSummaryText = document.getElementById('filterSummaryText');
    const clearFiltersBtn = document.getElementById('clearFiltersBtn');
    const noMatchEl = document.getElementById('homeNoMatch');
    const showMoreWrap = document.getElementById('homeShowMoreWrap');
    const showMoreBtn = document.getElementById('homeShowMoreBtn');

    const INITIAL_SHOW = 6;
    let showAll = false;
    let state = {
        orderType: 'delivery',
        query: '',
        categoryId: null,
        categoryName: ''
    };

    function applyHomeFilters() {
        let matched = 0;
        const hasActiveFilter = Boolean(state.query || state.categoryId);

        cards.forEach(card => {
            const name = card.dataset.name || '';
            const location = card.dataset.location || '';
            const categories = (card.dataset.categories || '').split(',').map(s => s.trim());
            const dietary = card.dataset.dietary || '';
            const meta = card.dataset.meta || '';

            let ok = true;

            if (state.orderType === 'collection' && card.dataset.collection === '0') {
                // Only hide if explicitly disabled; if neither flag set, keep visible
                if (card.dataset.delivery === '1') ok = false;
            }

            if (state.categoryId && !categories.includes(String(state.categoryId))) {
                ok = false;
            }

            if (state.query) {
                const q = state.query.toLowerCase();
                if (!name.includes(q) && !location.includes(q) && !dietary.includes(q) && !meta.includes(q)) {
                    ok = false;
                }
            }

            if (ok) {
                matched++;
                if (!hasActiveFilter && !showAll && matched > INITIAL_SHOW) {
                    card.style.display = 'none';
                } else {
                    card.style.display = 'flex';
                }
            } else {
                card.style.display = 'none';
            }
        });

        if (noMatchEl) {
            noMatchEl.style.display = matched === 0 && cards.length > 0 ? 'block' : 'none';
        }

        if (showMoreWrap) {
            if (!hasActiveFilter && !showAll && matched > INITIAL_SHOW) {
                showMoreWrap.style.display = 'block';
                if (showMoreBtn) showMoreBtn.textContent = `View More Restaurants (${matched - INITIAL_SHOW} more)`;
            } else {
                showMoreWrap.style.display = 'none';
            }
        }

        if (filterBar && filterSummaryText) {
            if (hasActiveFilter) {
                const parts = [];
                if (state.categoryName) parts.push(`Cuisine: ${state.categoryName}`);
                if (state.query) parts.push(`Search: "${state.query}"`);
                filterSummaryText.textContent = `${matched} restaurant${matched === 1 ? '' : 's'} found (${parts.join(' · ')})`;
                filterBar.style.display = 'flex';
            } else {
                filterBar.style.display = 'none';
            }
        }
    }

    orderTabs.forEach(btn => {
        btn.addEventListener('click', () => {
            orderTabs.forEach(b => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
            state.orderType = btn.dataset.orderType || 'delivery';
            applyHomeFilters();
        });
    });

    catButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.catId;
            if (state.categoryId === id) {
                state.categoryId = null;
                state.categoryName = '';
                btn.classList.remove('active-cat');
            } else {
                catButtons.forEach(b => b.classList.remove('active-cat'));
                btn.classList.add('active-cat');
                state.categoryId = id;
                state.categoryName = btn.dataset.catName || '';
            }
            applyHomeFilters();
            document.getElementById('restaurants')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    popTags.forEach(tag => {
        tag.addEventListener('click', () => {
            const q = tag.dataset.query || '';
            if (searchInput) searchInput.value = q;
            state.query = q;
            applyHomeFilters();
            document.getElementById('restaurants')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            state.query = (searchInput?.value || '').trim();
            applyHomeFilters();
            document.getElementById('restaurants')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            state.query = searchInput.value.trim();
            applyHomeFilters();
        });
    }

    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', () => {
            state.query = '';
            state.categoryId = null;
            state.categoryName = '';
            if (searchInput) searchInput.value = '';
            catButtons.forEach(b => b.classList.remove('active-cat'));
            applyHomeFilters();
        });
    }

    if (showMoreBtn) {
        showMoreBtn.addEventListener('click', () => {
            showAll = true;
            applyHomeFilters();
        });
    }

    applyHomeFilters();
})();

function toggleHomeFavorite(event, restaurantId, btn) {
    event.preventDefault();
    event.stopPropagation();

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    fetch(`/restaurant/${restaurantId}/favorite`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(res => {
        if (res.status === 401) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    title: 'Sign in required',
                    text: 'Please sign in to save your favourite restaurants.',
                    confirmButtonColor: '#D9582B',
                    confirmButtonText: 'Sign In'
                }).then((r) => {
                    if (r.isConfirmed) window.location.href = '{{ route("login") }}';
                });
            } else {
                window.location.href = '{{ route("login") }}';
            }
            return null;
        }
        return res.json();
    })
    .then(data => {
        if (!data) return;
        const pressed = btn.getAttribute('aria-pressed') === 'true';
        btn.setAttribute('aria-pressed', (!pressed).toString());
    })
    .catch(err => console.error('Favorite toggle error:', err));
}
</script>
@endsection
