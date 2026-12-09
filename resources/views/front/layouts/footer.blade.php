<style>
    .ft {
        background: var(--white, #FFFFFF);
        border-top: 1px solid var(--line, #E8DFD2);
        color: var(--ink, #1A1411);
        margin-top: 48px;
    }
    .ft .w {
        display: grid;
        grid-template-columns: 1.6fr repeat(4, 1fr) 1.2fr;
        gap: 36px;
        padding-top: 48px;
        padding-bottom: 40px;
    }
    .ft h4 {
        margin: 0 0 12px;
        font-size: 14px;
        font-weight: 700;
        color: var(--ink, #1A1411);
    }
    .ft ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 9px;
        font-size: 13px;
        color: var(--ink2, #4A403A);
        font-weight: 500;
    }
    .ft a {
        color: inherit;
        text-decoration: none;
        transition: color 0.15s;
    }
    .ft a:hover {
        color: var(--brand, #D9582B);
    }
    .ft .ab p {
        font-size: 13px;
        color: var(--ink2, #4A403A);
        font-weight: 500;
        margin: 12px 0;
        line-height: 1.6;
    }
    .ft .soc {
        display: flex;
        gap: 8px;
        margin-bottom: 14px;
    }
    .ft .soc a {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--sand, #F2EADD);
        display: grid;
        place-items: center;
        font-size: 12px;
        font-weight: 700;
        color: var(--ink2, #4A403A);
        transition: background 0.15s, color 0.15s;
    }
    .ft .soc a:hover {
        background: var(--brand-t, #FBE9E1);
        color: var(--brand, #D9582B);
    }
    .ft .pay {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }
    .ft .pay span {
        background: var(--sand, #F2EADD);
        color: var(--ink, #1A1411);
        border-radius: 6px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 700;
    }
    .ft .copy {
        font-size: 11.5px;
        color: var(--mute, #8A7F77);
        font-weight: 500;
        line-height: 1.5;
    }
    .ft-notify-btn {
        background: var(--brand-t, #FBE9E1);
        color: var(--brand, #D9582B);
        border: 1px solid #F2C4B1;
        border-radius: 10px;
        padding: 8px 13px;
        font-family: var(--font, 'Plus Jakarta Sans', sans-serif);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s, color 0.15s;
    }
    .ft-notify-btn:hover {
        background: var(--brand, #D9582B);
        color: #fff;
    }
    @media (max-width: 1100px) {
        .ft .w { grid-template-columns: repeat(3, 1fr); }
        .ft .ab { grid-column: 1 / -1; }
    }
    @media (max-width: 760px) {
        .ft .w { grid-template-columns: 1fr 1fr; gap: 24px; }
    }
</style>

@php
    $restaurantSlug = (isset($restaurant) && !empty($restaurant->slug))
        ? $restaurant->slug
        : (request()->routeIs(['restaurant.*', 'policy']) ? request()->route('slug') : null);
@endphp

<footer class="ft">
    <div class="w">
        <div class="ab">
            <a class="lg" href="{{ url('/') }}" style="font-size:22px;">
                <svg class="i" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3" fill="#fff" stroke="#fff"/></svg>
                HYST
            </a>
            <p>Order directly from your local restaurants at true menu prices. A marketplace built to help independent food businesses grow.</p>
            <div class="soc">
                <a href="https://www.facebook.com/profile.php?id=61592088563196" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a>
                <a href="https://www.tiktok.com/@hyst829" target="_blank" rel="noopener noreferrer" aria-label="TikTok">tk</a>
                <a href="https://www.instagram.com/hyst722/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">ig</a>
                <a href="https://linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a>
            </div>
            <button id="btnFooterPushRefresh" type="button" class="ft-notify-btn" onclick="if(typeof refreshAndSaveNotificationToken==='function'){refreshAndSaveNotificationToken(this);}">
                <svg class="i" viewBox="0 0 24 24" style="width:14px;height:14px;"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                <span>Enable Notifications</span>
            </button>
        </div>

        <div>
            <h4>Discover</h4>
            <ul>
                <li><a href="{{ url('/restaurants') }}">Restaurants</a></li>
                <li><a href="{{ url('/cuisine') }}">Cuisines</a></li>
                <li><a href="{{ route('front.community.index') }}">Foodie Circle</a></li>
                <li><a href="{{ url('/locations/hounslow') }}">Hounslow</a></li>
                <li><a href="{{ route('front.blogs.index') }}">Blogs</a></li>
            </ul>
        </div>

        <div>
            <h4>Business</h4>
            <ul>
                <li><a href="{{ route('front.become.partner.page') }}">Become a Restaurant Partner</a></li>
                <li><a href="{{ route('front.become.ambassador') }}">Ambassador Programme</a></li>
                <li><a href="{{ route('login') }}">Partner Login</a></li>
                <li><a href="{{ url('/offers') }}">Special Offers</a></li>
            </ul>
        </div>

        <div>
            <h4>Support</h4>
            <ul>
                <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                <li><a href="{{ route('faqs') }}">FAQs</a></li>
                <li><a href="{{ url('/about') }}">About HYST</a></li>
                <li><a href="tel:+447879175585">+44 7879 175585</a></li>
            </ul>
        </div>

        <div>
            <h4>Legal</h4>
            <ul>
                <li><a href="{{ url('/privacy-policy') }}">Privacy Policy</a></li>
                <li><a href="{{ url('/terms-and-conditions') }}">Terms &amp; Conditions</a></li>
                <li><a href="{{ url('/refund-and-cancellation-policy') }}">Refund Policy</a></li>
                @if($restaurantSlug)
                    <li><a href="{{ route('policy', $restaurantSlug) }}">Restaurant Privacy</a></li>
                    <li><a href="{{ route('restaurant.terms', $restaurantSlug) }}">Restaurant Terms</a></li>
                @endif
            </ul>
        </div>

        <div>
            <h4>Secure payments</h4>
            <div class="pay">
                <span>Worldpay</span>
                <span>Visa</span>
                <span>Mastercard</span>
            </div>
            <p class="copy">© {{ date('Y') }} HYST. All rights reserved.</p>
            <p class="copy" style="margin-top:4px;">Hounslow, London TW3 2DX</p>
        </div>
    </div>
</footer>
