<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.google-tag')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @if(env('BING_SITE_VERIFICATION'))
        <meta name="msvalidate.01" content="{{ env('BING_SITE_VERIFICATION') }}">
    @endif
    @if(env('GOOGLE_SITE_VERIFICATION'))
        <meta name="google-site-verification" content="{{ env('GOOGLE_SITE_VERIFICATION') }}">
    @endif
    @yield('verification_meta')

    <title>{{ $seo['title'] ?? View::yieldContent('title', 'HYST | Restaurants & Food Delivery in Hounslow, London') }}</title>

    <meta name="description" content="{{ $seo['description'] ?? View::yieldContent('meta_description', 'Discover local restaurants, takeaway & food delivery in Hounslow, London. Order directly at genuine menu prices on HYST.') }}">

    <meta name="keywords" content="{{ $seo['keywords'] ?? $seo['meta_keywords'] ?? View::yieldContent('meta_keywords', 'Hounslow restaurants, food delivery Hounslow, takeaway Hounslow, Indian restaurants Hounslow, biryani Hounslow, pizza Hounslow, West London food, HYST') }}">
    <meta name="author" content="{{ $seo['author'] ?? 'HYST' }}">
    <meta name="robots" content="{{ $seo['robots'] ?? View::yieldContent('robots', 'index, follow') }}">
    <meta name="language" content="English">

    <link rel="canonical" href="{{ $seo['canonical'] ?? View::yieldContent('canonical', url()->current()) }}">

    <!-- Geo -->
    <meta name="geo.region" content="GB-LND">
    <meta name="geo.placename" content="Hounslow">
    <meta name="geo.position" content="51.4686;-0.3618">
    <meta name="ICBM" content="51.4686,-0.3618">

    <!-- Open Graph -->
    <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
    <meta property="og:url" content="{{ $seo['og_url'] ?? View::yieldContent('canonical', url()->current()) }}">
    <meta property="og:site_name" content="HYST">
    <meta property="og:locale" content="en_GB">
    <meta property="og:title" content="{{ $seo['og_title'] ?? $seo['title'] ?? 'HYST | Restaurants & Food Delivery in Hounslow' }}">
    <meta property="og:description" content="{{ $seo['og_description'] ?? $seo['description'] ?? 'Discover local restaurants, takeaway & food delivery in Hounslow, London.' }}">
    <meta property="og:image" content="{{ $seo['og_image'] ?? asset('twitter.jpeg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $seo['title'] ?? 'HYST Restaurant Discovery' }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="{{ $seo['twitter_card'] ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $seo['twitter_title'] ?? $seo['title'] ?? 'HYST | Restaurants & Food Delivery in Hounslow' }}">
    <meta name="twitter:description" content="{{ $seo['twitter_description'] ?? $seo['description'] ?? 'Discover local restaurants, takeaway & food delivery in Hounslow, London.' }}">
    <meta name="twitter:image" content="{{ $seo['twitter_image'] ?? asset('twitter.jpeg') }}">
    <meta name="twitter:image:alt" content="{{ $seo['title'] ?? 'HYST Restaurant Discovery' }}">

    <!-- JSON-LD Structured Data -->
    @if(isset($seo['schema_json_ld']) && is_array($seo['schema_json_ld']))
        @foreach($seo['schema_json_ld'] as $schemaItem)
            <script type="application/ld+json">
                {!! json_encode($schemaItem, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
            </script>
        @endforeach
    @else
        <script type="application/ld+json">
            {
                "@context":"https://schema.org",
                "@type":"Organization",
                "name":"HYST",
                "url":"https://hyst.uk",
                "logo":"https://hyst.uk/twitter.jpeg",
                "email":"info@hyst.uk",
                "telephone":"+44 7879 175585",
                "address":{
                    "@type":"PostalAddress",
                    "streetAddress":"Hounslow",
                    "addressLocality":"London",
                    "postalCode":"TW3 2DX",
                    "addressCountry":"GB"
                }
            }
        </script>
        <script type="application/ld+json">
            {
                "@context":"https://schema.org",
                "@type":"WebSite",
                "name":"HYST",
                "url":"https://hyst.uk",
                "potentialAction":{
                    "@type":"SearchAction",
                    "target":"https://hyst.uk/restaurants?search={search_term_string}",
                    "query-input":"required name=search_term_string"
                }
            }
        </script>
        @yield('ld_json')
    @endif

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('social-share.jpeg') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('social-share.jpeg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('social-share.jpeg') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('social-share.jpeg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('social-share.jpeg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/notification-sound.js') }}"></script>

    <link
    rel="stylesheet"
    href="https://unpkg.com/leaflet/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @laravelPWA


    <style>
        :root {
            --brand: #D9582B;
            --brand-d: #B8431B;
            --brand-t: #FBE9E1;
            --ink: #1A1411;
            --ink2: #4A403A;
            --mute: #8A7F77;
            --bg: #FAF6EF;
            --sand: #F2EADD;
            --hero: #F5EFE4;
            --white: #FFFFFF;
            --line: #E8DFD2;
            --green: #1F7A4D;
            --green-t: #E3F3EA;
            --gold: #B7791F;
            --gold-t: #FDF1D6;
            --font: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;

            --primary: #D9582B;
            --primary-dark: #B8431B;
            --primary-light: #FBE9E1;
            --black: #1A1411;
            --gray-mid: #8A7F77;
            --gray-light: #FAF6EF;
            --success: #1F7A4D;
            --success-light: #E3F3EA;
            color-scheme: light;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--ink);
            font-size: 15px;
            line-height: 1.5;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: var(--font);
            font-weight: 700;
        }

        .btn-primary {
            background: var(--brand);
            color: #fff;
            font-family: var(--font);
            font-weight: 700;
            border-radius: 12px;
            transition: all .15s;
            display: inline-block;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: var(--brand-d);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(217, 88, 43, .28);
        }

        .btn-black {
            background: var(--ink);
            color: #fff;
            font-family: var(--font);
            font-weight: 700;
            border-radius: 12px;
            transition: all .15s;
            display: inline-block;
        }

        .btn-black:hover {
            background: #2E2520;
            transform: translateY(-1px);
        }

        .card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--line);
            box-shadow: 0 2px 10px rgba(26, 20, 17, .06);
        }

        .badge-primary {
            background: var(--brand);
            color: #fff;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 12px;
            font-family: var(--font);
            letter-spacing: .03em;
        }

        .badge-success {
            background: var(--green-t);
            color: var(--green);
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            padding: 4px 14px;
        }

        .sidebar-link {
            display: block;
            padding: 13px 18px;
            border-radius: 12px;
            font-weight: 500;
            transition: all .18s;
            color: var(--ink);
            text-decoration: none;
        }

        .sidebar-link:hover {
            background: var(--bg);
        }

        .sidebar-link.active {
            background: var(--brand);
            color: #fff;
            font-weight: 700;
        }

        input,
        select,
        textarea {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 13px 16px;
            font-family: var(--font);
            font-size: 15px;
            width: 100%;
            outline: none;
            transition: border .18s;
            background: var(--white);
            color: var(--ink);
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--brand);
        }

        label {
            font-weight: 600;
            font-size: 13px;
            display: block;
            margin-bottom: 7px;
            font-family: var(--font);
        }

        th {
            font-family: var(--font);
            font-size: 11px;
            font-weight: 700;
            color: var(--mute);
            text-transform: uppercase;
            letter-spacing: .07em;
            padding: 14px 18px;
            text-align: left;
            background: var(--bg);
        }

        td {
            padding: 16px 18px;
            border-bottom: 1px solid var(--line);
            font-size: 14px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .avatar {
            width: 44px;
            height: 44px;
            background: var(--brand);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-family: var(--font);
            font-weight: 800;
            font-size: 18px;
            flex-shrink: 0;
        }

        /* ── HEADER RESPONSIVE ── */
        .desktop-nav {
            display: flex;
        }

        .mobile-toggle {
            display: none;
        }

        

        .mobile-menu {
            display: none;
        }

        @media(max-width:992px) {
            .desktop-nav {
                display: none !important;
            }

            

            .mobile-toggle {
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                border: 1px solid var(--line);
                background: var(--white);
                color: var(--ink);
                border-radius: 10px;
                cursor: pointer;
            }

            .mobile-menu {
                display: none;
                background: var(--white);
                border-top: 1px solid var(--line);
                padding: 16px 20px 20px;
            }

            .mobile-menu.active {
                display: block;
            }

            .mobile-menu a {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 13px 0;
                text-decoration: none;
                color: var(--ink);
                border-bottom: 1px solid var(--line);
                font-weight: 500;
                font-size: 14px;
            }

            .mobile-menu a:last-child {
                border-bottom: none;
            }
        }

        /* ── FOOTER RESPONSIVE ── */
        @media(max-width:900px) {
            .footer-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 36px !important;
            }
        }

        @media(max-width:560px) {
            .footer-grid {
                grid-template-columns: 1fr !important;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
        }

        /* ── HOME PAGE RESPONSIVE ── */
        @media(max-width:900px) {
            .hero-title {
                font-size: 36px !important;
            }

            .hero-stats {
                gap: 20px !important;
            }

            .categories-grid {
                grid-template-columns: repeat(3, 1fr) !important;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .offer-grid {
                grid-template-columns: 1fr !important;
            }

            .offer-img {
                display: none !important;
            }

            .qr-wrapper {
                grid-template-columns: 1fr !important;
                text-align: center;
            }

            .qr-title {
                font-size: 30px !important;
            }
        }

        @media(max-width:600px) {
            .hero-title {
                font-size: 26px !important;
            }

            .section-title {
                font-size: 26px !important;
            }

            .categories-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .products-grid {
                grid-template-columns: 1fr !important;
            }

            .features-grid {
                grid-template-columns: 1fr !important;
            }

            .hero-stats {
                flex-wrap: wrap;
                gap: 16px !important;
            }

            .hero-cta {
                flex-direction: column !important;
            }

            .offer-title {
                font-size: 32px !important;
            }
        }
    </style>
</head>

<body>
    @include('partials.global_loader')
    @include('front.layouts.header')
    @yield('content')
    @include('front.layouts.footer')

    <!-- Notification Permission Banner -->
    <style>
        #notification-banner{
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 350px;
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
            border: 1px solid #ddd;
            z-index: 2147483647;
            display: none;
        }

        #notification-banner h4{
            margin: 0 0 10px;
            font-size: 18px;
            font-weight: 600;
        }

        #notification-banner p{
            margin: 0 0 15px;
            color: #666;
            line-height: 1.5;
        }

        #notification-banner .btn-enable{
            background: #D9582B;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 8px;
        }

        #notification-banner .btn-later{
            background: #eee;
            color: #333;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>

    {{-- <div id="notification-banner">
        <h4>🔔 Enable Notifications</h4>

        <p>
            Stay updated with instant alerts for new orders and important updates.
        </p>

        <button
            id="enableNotifications"
            class="btn-enable"
        >
            Enable
        </button>

        <button
            id="closeNotificationBanner"
            class="btn-later"
        >
            Later
        </button>
    </div> --}}

    {{-- <script>
        window.onload = function () {

            if (!('Notification' in window)) {
                console.log('Notifications not supported');
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | Already Granted
            |--------------------------------------------------------------------------
            */

            if (Notification.permission === 'granted') {

                document.getElementById(
                    'notification-banner'
                ).style.display = 'none';

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | Show Popup After 3 Seconds
            |--------------------------------------------------------------------------
            */

            setTimeout(() => {

                document.getElementById(
                    'notification-banner'
                ).style.display = 'block';

            }, 3000);

            /*
            |--------------------------------------------------------------------------
            | Enable Notification
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('enableNotifications')
                .onclick = async function () {

                    try {

                        const permission =
                            await Notification.requestPermission();

                        if (permission === 'granted') {

                            document.getElementById(
                                'notification-banner'
                            ).style.display = 'none';

                            alert(
                                'Notifications enabled successfully.'
                            );

                            /*
                            ====================================
                            GENERATE FCM TOKEN HERE
                            ====================================

                            Example:

                            const token = await getToken(
                                messaging,
                                {
                                    vapidKey: 'YOUR_VAPID_KEY'
                                }
                            );

                            save token to Laravel
                            */

                        } else if (permission === 'denied') {

                            alert(
                                'Notifications are blocked. Please enable them from browser settings.'
                            );

                        } else {

                            alert(
                                'Notification permission dismissed.'
                            );

                        }

                    } catch (error) {

                        console.error(error);

                    }
                };

            /*
            |--------------------------------------------------------------------------
            | Later Button
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('closeNotificationBanner')
                .onclick = function () {

                    document.getElementById(
                        'notification-banner'
                    ).style.display = 'none';

                };
        };
    </script> --}}

    <script>lucide.createIcons();</script>


    <!-- FCM NOTIFICATION PERMISSION BANNER -->
    <div id="fcmPermissionBanner" style="display:none; position:fixed; bottom:20px; left:50%; transform:translateX(-50%); z-index:99999; background:#111827; color:#fff; padding:16px 20px; border-radius:16px; box-shadow:0 10px 35px rgba(0,0,0,0.35); max-width:440px; width:calc(100% - 32px); align-items:center; justify-content:space-between; gap:12px; font-family:'Plus Jakarta Sans',sans-serif;">
        <div style="display:flex; align-items:center; gap:12px;">
            <span style="font-size:26px; line-height:1;">🔔</span>
            <div>
                <div style="font-size:14px; font-weight:700; color:#fff; margin-bottom:2px;">Enable Order Updates</div>
                <div style="font-size:12px; color:#9CA3AF; line-height:1.3;">Get real-time notifications for order placement, status & delivery.</div>
            </div>
        </div>
        <div style="display:flex; gap:8px; flex-shrink:0;">
            <button id="btnAllowFcm" style="background:#D9582B; color:#fff; font-weight:700; border:none; padding:9px 16px; border-radius:10px; font-size:13px; cursor:pointer; box-shadow:0 4px 12px rgba(194,90,42,0.4);">Enable</button>
            <button id="btnCloseFcm" style="background:transparent; color:#9CA3AF; border:none; padding:8px; font-size:13px; cursor:pointer;">Later</button>
        </div>
    </div>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
        import { getMessaging, getToken, onMessage } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging.js";

        const firebaseConfig = {
            apiKey: "{{ config('services.firebase.api_key') }}",
            authDomain: "{{ config('services.firebase.auth_domain') }}",
            projectId: "{{ config('services.firebase.project_id') }}",
            storageBucket: "{{ config('services.firebase.storage_bucket') }}",
            messagingSenderId: "{{ config('services.firebase.sender_id') }}",
            appId: "{{ config('services.firebase.app_id') }}",
            measurementId: "{{ config('services.firebase.measurement_id') }}"
        };

        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);
        const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
        const isStandalone = (window.navigator.standalone === true) || window.matchMedia('(display-mode: standalone)').matches;

        function checkShouldPromptPermission() {
            if ('Notification' in window && (Notification.permission === 'granted' || Notification.permission === 'denied')) {
                if (Notification.permission === 'granted') {
                    localStorage.setItem('fcm_permission_granted', 'true');
                    document.cookie = "fcm_permission_granted=true; max-age=31536000; path=/; SameSite=Lax";
                }
                return false; // Notifications already enabled or denied! Never prompt!
            }
            if (localStorage.getItem('fcm_permission_granted') === 'true' ||
                localStorage.getItem('fcm_token_saved') ||
                document.cookie.indexOf('fcm_permission_granted=true') !== -1) {
                return false; // Notifications already granted/saved! Never prompt!
            }
            const lastClosed = localStorage.getItem('fcm_permission_closed');
            if (lastClosed) {
                const thirtyMins = 30 * 60 * 1000;
                if (Date.now() - parseInt(lastClosed) < thirtyMins) {
                    return false;
                }
            }
            return true;
        }

        function snoozePermissionPrompt() {
            localStorage.setItem('fcm_permission_closed', Date.now());
            const banner = document.getElementById('fcmPermissionBanner');
            if (banner) banner.style.display = 'none';
        }

        async function registerAndSaveToken() {
            try {
                if (!('serviceWorker' in navigator)) return;

                const swUrl = '/firebase-messaging-sw.js?apiKey=' + encodeURIComponent(firebaseConfig.apiKey || '') +
                              '&projectId=' + encodeURIComponent(firebaseConfig.projectId || '') +
                              '&messagingSenderId=' + encodeURIComponent(firebaseConfig.messagingSenderId || '') +
                              '&appId=' + encodeURIComponent(firebaseConfig.appId || '');

                const registration = await navigator.serviceWorker.register(swUrl, { scope: '/' });
                const token = await getToken(messaging, {
                    vapidKey: "{{ config('services.firebase.vapid_key') }}",
                    serviceWorkerRegistration: registration
                });

                if (token) {
                    console.log('FCM TOKEN OBTAINED:', token);
                    localStorage.setItem('fcm_token_saved', token);
                    localStorage.setItem('fcm_permission_granted', 'true');
                    document.cookie = "fcm_permission_granted=true; max-age=31536000; path=/; SameSite=Lax";
                    fetch('/save-fcm-token', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ token: token })
                    });
                }
            } catch (err) {
                console.error('FCM Token Generation Error:', err);
            }
        }

        window.registerAndSaveToken = registerAndSaveToken;

        window.enablePushNotifications = async function(btn) {
            try {
                if (!('Notification' in window)) {
                    alert('Notifications are not supported on this browser.');
                    return;
                }
                const permission = await Notification.requestPermission();
                if (permission === 'granted') {
                    localStorage.setItem('fcm_permission_granted', 'true');
                    await registerAndSaveToken();
                    if (btn) {
                        btn.innerHTML = '✓ Alerts Active';
                        btn.style.background = '#1F7A4D';
                        btn.disabled = true;
                    }
                    if (typeof window.playNotificationSound === 'function') {
                        window.playNotificationSound();
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Notifications Enabled! 🔔',
                            text: 'You will now receive instant order updates & sound alerts.',
                            confirmButtonColor: '#D9582B'
                        });
                    }
                } else {
                    alert('Notification permission was blocked in browser settings.');
                }
            } catch(e) {
                console.error('Error enabling notifications:', e);
            }
        };

        window.refreshAndSaveNotificationToken = async function(btn) {
            try {
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = 'Refreshing Token...';
                }

                if (!('Notification' in window)) {
                    alert('Notifications are not supported on this browser.');
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = 'Enable Notifications & Refresh Token';
                    }
                    return;
                }

                const permission = await Notification.requestPermission();
                if (permission === 'granted') {
                    localStorage.setItem('fcm_permission_granted', 'true');
                    await registerAndSaveToken();

                    if (btn) {
                        btn.innerHTML = '✓ Notifications Active & Token Saved';
                        btn.style.background = '#1F7A4D';
                        btn.disabled = false;
                    }

                    if (typeof window.playNotificationSound === 'function') {
                        window.playNotificationSound();
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Token Refreshed & Saved! 🔔',
                            text: 'Your device FCM token has been updated and saved to your account.',
                            confirmButtonColor: '#D9582B'
                        });
                    } else {
                        alert('Notifications enabled and token refreshed successfully!');
                    }
                } else {
                    alert('Notification permission was blocked in browser settings. Please allow notifications in browser URL bar.');
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = 'Enable Notifications & Refresh Token';
                    }
                }
            } catch (e) {
                console.error('Error refreshing token:', e);
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = 'Enable Notifications & Refresh Token';
                }
            }
        };

        // Initialize Notification logic
        if ('Notification' in window && Notification.permission === 'granted') {
            registerAndSaveToken();
        }
        if (!checkShouldPromptPermission()) {
            const banner = document.getElementById('fcmPermissionBanner');
            if (banner) banner.style.display = 'none';
            if ('Notification' in window && Notification.permission === 'granted') {
                registerAndSaveToken();
            }
        } else if ('Notification' in window) {
            if (Notification.permission === 'granted') {
                localStorage.setItem('fcm_permission_granted', 'true');
                document.cookie = "fcm_permission_granted=true; max-age=31536000; path=/; SameSite=Lax";
                const banner = document.getElementById('fcmPermissionBanner');
                if (banner) banner.style.display = 'none';
                registerAndSaveToken();
            } else if (checkShouldPromptPermission()) {
                setTimeout(() => {
                    const banner = document.getElementById('fcmPermissionBanner');
                    if (banner && Notification.permission !== 'granted' && checkShouldPromptPermission()) {
                        banner.style.display = 'flex';
                    }
                }, 3000);
            }
        } else if (isIOS && !isStandalone) {
            // iOS Safari outside standalone PWA mode
            if (checkShouldPromptPermission()) {
                setTimeout(() => {
                    const banner = document.getElementById('fcmPermissionBanner');
                    if (banner && checkShouldPromptPermission()) banner.style.display = 'flex';
                }, 3000);
            }
        }

        // Handle Allow button click (Required explicit user gesture for iOS Safari)
        const btnAllow = document.getElementById('btnAllowFcm');
        if (btnAllow) {
            btnAllow.addEventListener('click', async () => {
                const banner = document.getElementById('fcmPermissionBanner');
                if (banner) banner.style.display = 'none';
                localStorage.setItem('fcm_permission_granted', 'true');
                document.cookie = "fcm_permission_granted=true; max-age=31536000; path=/; SameSite=Lax";

                if ('Notification' in window) {
                    try {
                        const permission = await Notification.requestPermission();
                        if (permission === 'granted') {
                            registerAndSaveToken();
                        } else {
                            snoozePermissionPrompt();
                        }
                    } catch (e) {
                        console.error('Error requesting notification permission:', e);
                        snoozePermissionPrompt();
                    }
                } else if (isIOS && !isStandalone) {
                    const guide = document.getElementById('iosInstallGuide');
                    if (guide && checkShowInstallPopup()) guide.style.display = 'flex';
                    snoozePermissionPrompt();
                }
            });
        }

        // Handle Later button click
        const btnClose = document.getElementById('btnCloseFcm');
        if (btnClose) {
            btnClose.addEventListener('click', () => {
                snoozePermissionPrompt();
            });
        }

        onMessage(messaging, (payload) => {
            console.log('FCM FOREGROUND NOTIFICATION:', payload);
            if (typeof window.playNotificationSound === 'function') {
                window.playNotificationSound();
            }
            const title = payload.notification?.title || payload.data?.title || 'HYST Order Update';
            const body = payload.notification?.body || payload.data?.body || '';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: title,
                    text: body,
                    showConfirmButton: true,
                    confirmButtonText: 'View',
                    confirmButtonColor: '#D9582B',
                    timer: 8000
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/my-orders';
                    }
                });
            }
        });
    </script>

    <!-- INSTALL POPUP -->

    <div id="installPopup" style="
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.6);
        z-index:999999;
        justify-content:center;
        align-items:center;
        ">

        <div style="
            width:350px;
            background:white;
            padding:30px;
            border-radius:20px;
            text-align:center;
            ">

            <h2>

                Install HYST

            </h2>

            <p>

                Install Web App for better experience.

            </p>

            <button id="installBtn" style="
                background:#D9582B;
                color:white;
                padding:14px 30px;
                border:none;
                border-radius:10px;
                margin-top:20px;
                cursor:pointer;
                ">

                Install

            </button>

            <br>

            <button onclick="closeInstall()" style="
                margin-top:12px;
                ">

                Later

            </button>
        </div>
    </div>

    <!-- iOS INSTALLATION GUIDE MODAL -->
    <div id="iosInstallGuide" style="display:none; position:fixed; inset:0; z-index:999999; background:rgba(0,0,0,0.7); backdrop-filter:blur(6px); align-items:center; justify-content:center; padding:20px;">
        <div style="background:#fff; border-radius:24px; padding:30px; max-width:400px; width:100%; text-align:center; position:relative; font-family:'Plus Jakarta Sans',sans-serif; box-shadow:0 20px 50px rgba(0,0,0,0.25);">
            <button onclick="document.getElementById('iosInstallGuide').style.display='none'" style="position:absolute; top:16px; right:16px; border:none; background:#F3F4F6; width:32px; height:32px; border-radius:50%; font-size:16px; cursor:pointer; display:flex; align-items:center; justify-content:center;">✕</button>
            <div style="font-size:42px; margin-bottom:10px;">📲</div>
            <h3 style="font-size:20px; font-weight:800; color:#111827; margin-bottom:8px;">Install HYST App on iPhone</h3>
            <p style="font-size:13px; color:#8A7F77; margin-bottom:20px; line-height:1.5;">Install HYST on your home screen for a fast, app-like experience:</p>
            
            <div style="background:#FFF7F3; border:1.5px solid #FFD8C9; border-radius:16px; padding:16px; text-align:left; margin-bottom:12px; display:flex; align-items:center; gap:14px;">
                <div style="width:36px; height:36px; border-radius:10px; background:#D9582B; color:#fff; font-weight:800; font-size:16px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">1</div>
                <div style="font-size:13px; color:#1F2937; line-height:1.4;">
                    Tap the <strong>Share button</strong> <span style="font-size:18px;">⎋</span> at the bottom of Safari
                </div>
            </div>

            <div style="background:#FFF7F3; border:1.5px solid #FFD8C9; border-radius:16px; padding:16px; text-align:left; margin-bottom:20px; display:flex; align-items:center; gap:14px;">
                <div style="width:36px; height:36px; border-radius:10px; background:#D9582B; color:#fff; font-weight:800; font-size:16px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">2</div>
                <div style="font-size:13px; color:#1F2937; line-height:1.4;">
                    Scroll down & tap <strong>"Add to Home Screen"</strong> <span style="font-size:18px;">⊕</span>
                </div>
            </div>

            <button onclick="document.getElementById('iosInstallGuide').style.display='none'; markPwaInstalled();" style="width:100%; background:#D9582B; color:#fff; font-weight:700; padding:13px; border:none; border-radius:12px; font-size:15px; cursor:pointer; box-shadow:0 8px 20px rgba(194,90,42,0.35);">
                Got It
            </button>
        </div>
    </div>

    <script>
        let deferredPrompt;
        const isIOSApp = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
        const isStandaloneApp = (window.navigator.standalone === true) || window.matchMedia('(display-mode: standalone)').matches;

        if (isStandaloneApp) {
            localStorage.setItem('pwa_installed', 'true');
            document.cookie = "pwa_installed=true; max-age=31536000; path=/; SameSite=Lax";
        }

        function markPwaInstalled() {
            localStorage.setItem('pwa_installed', 'true');
            document.cookie = "pwa_installed=true; max-age=31536000; path=/; SameSite=Lax";
            closeInstall();
        }

        function closeInstall() {
            localStorage.setItem('install_popup_closed', Date.now());
            const popup = document.getElementById('installPopup');
            if (popup) popup.style.display = 'none';
        }

        function checkShowInstallPopup() {
            if (isStandaloneApp || localStorage.getItem('pwa_installed') === 'true' || document.cookie.indexOf('pwa_installed=true') !== -1) {
                localStorage.setItem('pwa_installed', 'true');
                document.cookie = "pwa_installed=true; max-age=31536000; path=/; SameSite=Lax";
                return false; // App is ALREADY INSTALLED! Never show install popup!
            }
            const lastClosed = localStorage.getItem('install_popup_closed');
            if (lastClosed) {
                const thirtyMins = 30 * 60 * 1000;
                if (Date.now() - parseInt(lastClosed) < thirtyMins) {
                    return false;
                }
            }
            return true;
        }

        // Show installation popup on iOS Safari only if not standalone PWA and not already installed
        if (isIOSApp && !isStandaloneApp && checkShowInstallPopup()) {
            setTimeout(() => {
                const popup = document.getElementById('installPopup');
                if (popup && checkShowInstallPopup()) popup.style.display = 'flex';
            }, 3000);
        }

        window.addEventListener('beforeinstallprompt', (e) => {
            console.log('INSTALL READY');
            e.preventDefault();
            deferredPrompt = e;

            if (checkShowInstallPopup()) {
                setTimeout(() => {
                    const popup = document.getElementById('installPopup');
                    if (popup && checkShowInstallPopup()) popup.style.display = 'flex';
                }, 3000);
            }
        });

        const installBtn = document.getElementById('installBtn');
        if (installBtn) {
            installBtn.addEventListener('click', async () => {
                if (isIOSApp) {
                    const guide = document.getElementById('iosInstallGuide');
                    if (guide) guide.style.display = 'flex';
                    closeInstall();
                    return;
                }

                if (!deferredPrompt) {
                    alert('To install HYST, use Safari share menu on iOS or Chrome menu on Android.');
                    return;
                }

                deferredPrompt.prompt();
                const choice = await deferredPrompt.userChoice;
                if (choice && choice.outcome === 'accepted') {
                    markPwaInstalled();
                } else {
                    closeInstall();
                }
            });
        }

        window.addEventListener('appinstalled', () => {
            markPwaInstalled();
        });
    </script>

    @if(session('message'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: @json(session('type', 'success')),
                    title: @json(ucfirst(session('type', 'success'))),
                    text: @json(session('message')),
                    confirmButtonColor: '#111827'
                });
            });
        </script>
    @endif
    @if(session('success'))
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: @json(session('success')),
            confirmButtonColor: '#1F7A4D'
        });
        </script>
    @endif

    @if(session('error'))
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: @json(session('error')),
            confirmButtonColor: '#d33'
        });
        </script>
    @endif

    @if(session('warning'))
        <script>
        Swal.fire({
            icon: 'warning',
            title: 'Warning',
            text: @json(session('warning')),
            confirmButtonColor: '#F59E0B'
        });
        </script>
    @endif

    @if(session('info'))
        <script>
        Swal.fire({
            icon: 'info',
            title: 'Information',
            text: @json(session('info')),
            confirmButtonColor: '#3B82F6'
        });
        </script>
    @endif

    @if(request()->is('/') || request()->is('home'))
        @include('front.partials.chatbot')
    @endif

    @php
        $promoMode = config('promo_popup.mode', 'discount');
        $promoOnlyHome = config('promo_popup.only_home', true);
        $promoAllowedPage = $promoOnlyHome
            ? (request()->is('/') || request()->is('home'))
            : (!request()->is('checkout*') && !request()->is('admin*') && !request()->is('restaurant*'));
    @endphp

    @if($promoAllowedPage)
        @if($promoMode === 'discount')
            @include('front.partials.discount_popup')
        @elseif($promoMode === 'welcome')
            {{-- Temporarily replaced by discount_popup; set promo_popup.mode = 'welcome' to restore --}}
            @include('front.partials.welcome_popup')
        @endif
    @endif

    <script>
        window.showElegantCartToast = function(itemName) {
            const compliments = [
                "✨ Excellent choice! Prepared fresh with authentic passion.",
                "🎉 Great pick! Handcrafted with love just for you.",
                "🍽️ Delicious selection! Made to order with genuine ingredients.",
                "🌟 Wonderful choice! Fresh, flavoursome, and top quality.",
                "👌 Splendid pick! You are in for a truly delightful meal."
            ];
            const phrase = compliments[Math.floor(Math.random() * compliments.length)];
            const titleText = itemName ? "Added to your feast!" : "Added to your cart!";
            const itemHighlight = itemName 
                ? `<div style="font-size:13.5px; font-weight:700; color:#D9582B; margin-bottom:3px;">${String(itemName).replace(/[&<>"']/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' })[m])}</div>` 
                : '';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    iconColor: '#D9582B',
                    html: `
                        <div style="text-align:left; font-family:'DM Sans','Plus Jakarta Sans',sans-serif; padding-right:6px;">
                            <div style="font-size:14px; font-weight:800; color:#111827; margin-bottom:2px; display:flex; align-items:center; gap:5px;">
                                <span>🛒</span> <span>${titleText}</span>
                            </div>
                            ${itemHighlight}
                            <div style="font-size:12px; color:#4A403A; line-height:1.45;">
                                ${phrase}
                            </div>
                        </div>
                    `,
                    showConfirmButton: false,
                    timer: 3200,
                    timerProgressBar: true,
                    background: '#FFFDF9',
                    customClass: {
                        popup: 'hyst-cart-toast'
                    }
                });
            }
        };
    </script>
</body>

</html>