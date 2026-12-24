{{--
    HYST — 4-Slide Auto-Scrolling Discount Banner Popup
    Settings managed in config/promo_popup.php
--}}
@php
    $promo = config('promo_popup.discount', []);
    $currency = $promo['currency'] ?? '£';
    $minOrder = $promo['min_order'] ?? 20;
    $discountAmount = $promo['discount_amount'] ?? 5;
    $ctaText = $promo['cta_text'] ?? 'Explore the Menu';
    $termsText = $promo['terms_text'] ?? "Valid on orders over {$currency}{$minOrder}. T&Cs apply.";
    $couponCode = $promo['coupon_code'] ?? null;
    $dismissHours = (int) ($promo['dismiss_hours'] ?? 24);
    $delayMs = (int) ($promo['delay_ms'] ?? 600);
    $autoplayMs = (int) ($promo['autoplay_ms'] ?? 4000);
    $version = $promo['version'] ?? 'v1';
@endphp

<div id="hyst-discount-popup-root"
     class="fixed inset-0 z-[100000] flex items-center justify-center p-3 sm:p-4 overflow-y-auto"
     role="dialog"
     aria-modal="true"
     aria-label="Hyst Discount Offer"
     style="display: none;">

    <!-- Ambient Backdrop -->
    <div id="hyst-discount-backdrop"
         class="fixed inset-0 bg-stone-900/65 backdrop-blur-sm transition-opacity duration-300 ease-out opacity-0"
         onclick="closeHystDiscountModal()"></div>

    <!-- Modal Shell -->
    <div id="hyst-discount-card"
         class="relative w-full max-w-[740px] bg-white rounded-3xl shadow-2xl overflow-hidden transform scale-95 translate-y-2 opacity-0 transition-all duration-300 ease-out z-10 my-auto"
         onmouseenter="pauseHystPromoAutoplay()"
         onmouseleave="resumeHystPromoAutoplay()">

        <!-- Floating Close (X) Button matching all 4 designs -->
        <button id="hyst-discount-close-btn"
                type="button"
                onclick="closeHystDiscountModal()"
                class="absolute top-3.5 right-3.5 sm:top-4 sm:right-4 z-40 w-9 h-9 rounded-full bg-white hover:bg-stone-100 active:scale-95 shadow-lg border border-stone-200/80 flex items-center justify-center text-stone-800 hover:text-black transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-[#FF4D00]/40 cursor-pointer"
                aria-label="Close discount offer">
            <svg class="w-4 h-4 transition-transform duration-150 hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <!-- Carousel Viewport -->
        <div id="hyst-promo-viewport" class="relative w-full overflow-hidden">
            <div id="hyst-promo-track" class="flex transition-transform duration-500 ease-out will-change-transform">

                {{-- ==================== SLIDE 1: White & Orange (Burger + Fries + Cola) ==================== --}}
                <div class="w-full flex-shrink-0 relative bg-white text-stone-900 overflow-hidden select-none">
                    <!-- Soft peach glow behind food -->
                    <div class="hidden sm:block absolute -top-10 -right-10 w-[340px] h-[340px] rounded-full bg-[#FFE8D6]/80 pointer-events-none"></div>

                    <div class="relative z-10 p-5 sm:p-8 pb-4 sm:pb-6 flex flex-col justify-between min-h-[340px] sm:min-h-[410px]">
                        <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-4">
                            <!-- Left Content -->
                            <div class="sm:col-span-7 relative z-20">
                                <!-- HYST Brand -->
                                <div class="flex items-center gap-2.5 mb-4 sm:mb-6">
                                    <div class="w-9 h-9 rounded-xl bg-[#FF4D00] flex items-center justify-center text-white font-black text-lg shadow-sm">H</div>
                                    <span class="font-extrabold tracking-wide text-lg text-stone-900 font-['Plus Jakarta Sans']">HYST</span>
                                </div>

                                <!-- £5 OFF with orange burst -->
                                <div class="relative inline-block mb-1.5">
                                    <svg class="hidden sm:block absolute -top-4 -left-5 w-7 h-7 text-[#FF4D00]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                        <path d="M12 2v4M4.5 6.5l3 3M2 14h4"/>
                                    </svg>
                                    <div class="text-5xl sm:text-[64px] font-black leading-none tracking-tight font-['Plus Jakarta Sans']">
                                        <span class="text-[#FF4D00]">{{ $currency }}{{ $discountAmount }}</span>
                                        <span class="text-stone-900">OFF</span>
                                    </div>
                                </div>

                                <p class="text-base sm:text-xl font-extrabold text-stone-900 mb-5">
                                    When you order more than <span class="text-[#FF4D00]">{{ $currency }}{{ $minOrder }}</span>
                                </p>

                                @if(!empty($couponCode))
                                    <div class="inline-flex items-center gap-2 mb-4 px-3 py-1.5 rounded-lg bg-orange-50 border border-dashed border-[#FF4D00]/40 text-xs">
                                        <span class="text-stone-600">Code: <strong class="text-[#FF4D00] uppercase">{{ $couponCode }}</strong></span>
                                    </div>
                                @endif

                                <div>
                                    <a href="{{ route('front.restaurants') }}"
                                       onclick="handleHystDiscountCta(event)"
                                       class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-[#FF4D00] hover:bg-[#E04300] active:scale-[0.98] text-white font-bold text-sm sm:text-base shadow-lg shadow-[#FF4D00]/30 transition-all">
                                        <span>{{ $ctaText }}</span>
                                        <span>→</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Right Food Illustration -->
                            <div class="sm:col-span-5 flex items-center justify-center sm:justify-end relative">
                                <img src="/images/promo/art-1-burger.jpg"
                                     alt="Burger, fries and cola"
                                     class="w-48 sm:w-full max-w-[280px] h-auto object-contain rounded-2xl pointer-events-none"
                                     style="-webkit-mask-image: radial-gradient(ellipse 92% 92% at 55% 50%, #000 72%, transparent 100%); mask-image: radial-gradient(ellipse 92% 92% at 55% 50%, #000 72%, transparent 100%);">
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="mt-5 pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-600">
                            <div class="flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-stone-800 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <span>{{ $termsText }}</span>
                            </div>
                            <button type="button" onclick="closeHystDiscountModal()" class="font-semibold text-stone-800 hover:text-black underline underline-offset-4 cursor-pointer">
                                Continue browsing →
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ==================== SLIDE 2: Dark Chalkboard & Yellow Coupon (Pizza) ==================== --}}
                <div class="w-full flex-shrink-0 relative bg-[#151618] text-white overflow-hidden select-none">
                    <div class="relative z-10 p-5 sm:p-8 pb-4 sm:pb-6 flex flex-col justify-between min-h-[340px] sm:min-h-[410px]">
                        <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-4">
                            <!-- Left Content -->
                            <div class="sm:col-span-7 relative z-20">
                                <!-- HYST Brand -->
                                <div class="flex items-center gap-2.5 mb-4">
                                    <div class="w-9 h-9 rounded-xl bg-[#FF4D00] flex items-center justify-center text-white font-black text-lg shadow-sm">H</div>
                                    <span class="font-extrabold tracking-wide text-lg text-white font-['Plus Jakarta Sans']">HYST</span>
                                </div>

                                <!-- Dashed Yellow Coupon Box with Scissors -->
                                <div class="relative rounded-2xl border-2 border-dashed border-[#FBBF24] px-5 py-4 mb-5 bg-white/[0.02]">
                                    <!-- Scissors Icon -->
                                    <div class="absolute -top-3.5 right-6 bg-[#151618] px-1.5 text-[#FBBF24]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/>
                                            <path stroke-linecap="round" d="M20 4L8.12 15.88M14.47 14.48L20 20M8.12 8.12L12 12"/>
                                        </svg>
                                    </div>
                                    <div class="text-5xl sm:text-[60px] font-black leading-none tracking-tight font-['Plus Jakarta Sans'] mb-1.5">
                                        <span class="text-white">{{ $currency }}{{ $discountAmount }}</span>
                                        <span class="text-[#FBBF24]">OFF</span>
                                    </div>
                                    <p class="text-base sm:text-xl font-extrabold text-white leading-snug">
                                        When you order <br class="hidden sm:inline">more than <span class="text-[#FBBF24]">{{ $currency }}{{ $minOrder }}</span>
                                    </p>
                                    <div class="mt-2 h-1 w-32 rounded-full bg-gradient-to-r from-[#FBBF24] to-transparent"></div>
                                </div>

                                <div>
                                    <a href="{{ route('front.restaurants') }}"
                                       onclick="handleHystDiscountCta(event)"
                                       class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-[#FF4D00] hover:bg-[#E04300] active:scale-[0.98] text-white font-bold text-sm sm:text-base shadow-lg shadow-[#FF4D00]/30 transition-all">
                                        <span>{{ $ctaText }}</span>
                                        <span>→</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Right Pizza Illustration ("Treat Yourself!") -->
                            <div class="sm:col-span-5 flex items-center justify-center sm:justify-end relative">
                                <img src="/images/promo/art-2-pizza.jpg"
                                     alt="Cheesy pizza slice - Treat Yourself!"
                                     class="w-48 sm:w-full max-w-[290px] h-auto object-contain rounded-2xl pointer-events-none"
                                     style="-webkit-mask-image: radial-gradient(ellipse 92% 92% at 55% 50%, #000 72%, transparent 100%); mask-image: radial-gradient(ellipse 92% 92% at 55% 50%, #000 72%, transparent 100%);">
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="mt-5 pt-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-300">
                            <div class="flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-white flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <span>{{ $termsText }}</span>
                            </div>
                            <button type="button" onclick="closeHystDiscountModal()" class="font-semibold text-white hover:text-amber-300 underline underline-offset-4 cursor-pointer">
                                Continue browsing →
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ==================== SLIDE 3: Mint & Dark Green (HYST Shopping Bag) ==================== --}}
                <div class="w-full flex-shrink-0 relative bg-white text-stone-900 overflow-hidden select-none">
                    <!-- Soft mint blob behind bag -->
                    <div class="hidden sm:block absolute -top-6 -left-10 w-[280px] h-[340px] rounded-full bg-[#E8F7F0] pointer-events-none"></div>

                    <div class="relative z-10 p-5 sm:p-8 pb-4 sm:pb-6 flex flex-col justify-between min-h-[340px] sm:min-h-[410px]">
                        <div>
                            <!-- HYST Brand -->
                            <div class="flex items-center gap-2.5 mb-3">
                                <div class="w-9 h-9 rounded-xl bg-[#FF4D00] flex items-center justify-center text-white font-black text-lg shadow-sm">H</div>
                                <span class="font-extrabold tracking-wide text-lg text-stone-900 font-['Plus Jakarta Sans']">HYST</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-4">
                                <!-- Left Shopping Bag Illustration -->
                                <div class="sm:col-span-5 flex items-center justify-center">
                                    <img src="/images/promo/art-3-bag.jpg"
                                         alt="Hyst shopping bag"
                                         class="w-36 sm:w-full max-w-[220px] h-auto object-contain rounded-2xl pointer-events-none"
                                         style="-webkit-mask-image: radial-gradient(ellipse 92% 92% at 50% 50%, #000 72%, transparent 100%); mask-image: radial-gradient(ellipse 92% 92% at 50% 50%, #000 72%, transparent 100%);">
                                </div>

                                <!-- Right Content -->
                                <div class="sm:col-span-7 text-center sm:text-left">
                                    <div class="text-5xl sm:text-[62px] font-black leading-none tracking-tight text-[#113C2E] font-['Plus Jakarta Sans'] mb-1.5">
                                        {{ $currency }}{{ $discountAmount }} OFF
                                    </div>
                                    <p class="text-base sm:text-xl font-extrabold text-stone-900 mb-3">
                                        When you order more than <span class="text-[#113C2E]">{{ $currency }}{{ $minOrder }}</span>
                                    </p>

                                    <!-- 3 Mini Value Icons -->
                                    <div class="grid grid-cols-3 gap-2 py-3 border-t border-stone-200/80 mb-4 text-center">
                                        <div>
                                            <div class="text-[#113C2E] text-base mb-0.5">🍴</div>
                                            <div class="text-[11px] font-bold text-stone-800 leading-tight">Your Favourite Food</div>
                                        </div>
                                        <div class="border-x border-stone-200/80 px-1">
                                            <div class="text-[#113C2E] text-base mb-0.5">⚡</div>
                                            <div class="text-[11px] font-bold text-stone-800 leading-tight">Quick Delivery</div>
                                        </div>
                                        <div>
                                            <div class="text-[#113C2E] text-base mb-0.5">💚</div>
                                            <div class="text-[11px] font-bold text-stone-800 leading-tight">Great Taste</div>
                                        </div>
                                    </div>

                                    <a href="{{ route('front.restaurants') }}"
                                       onclick="handleHystDiscountCta(event)"
                                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-3.5 rounded-full bg-[#113C2E] hover:bg-[#0B291F] active:scale-[0.98] text-white font-bold text-sm sm:text-base shadow-lg shadow-[#113C2E]/25 transition-all">
                                        <span>{{ $ctaText }}</span>
                                        <span>→</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="mt-4 pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-600">
                            <div class="flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-stone-800 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <span>{{ $termsText }}</span>
                            </div>
                            <button type="button" onclick="closeHystDiscountModal()" class="font-semibold text-stone-800 hover:text-black underline underline-offset-4 cursor-pointer">
                                Continue browsing →
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ==================== SLIDE 4: Vibrant Orange/Red & Yellow (Chicken Bucket) ==================== --}}
                <div class="w-full flex-shrink-0 relative bg-white overflow-hidden select-none flex flex-col justify-between min-h-[340px] sm:min-h-[410px]">
                    <!-- Vibrant Orange-Red Top Area -->
                    <div class="relative flex-1 p-5 sm:p-8 pb-5 text-white overflow-hidden"
                         style="background: linear-gradient(135deg, #FF3B00 0%, #FF6B00 100%);">
                        <div class="relative z-10 grid grid-cols-1 sm:grid-cols-12 items-center gap-4">
                            <!-- Left Content -->
                            <div class="sm:col-span-7">
                                <!-- White HYST Badge -->
                                <div class="flex items-center gap-2.5 mb-4 sm:mb-5">
                                    <div class="w-9 h-9 rounded-xl bg-white flex items-center justify-center text-[#FF3B00] font-black text-lg shadow-sm">H</div>
                                    <span class="font-extrabold tracking-wide text-lg text-white font-['Plus Jakarta Sans']">HYST</span>
                                </div>

                                <!-- Bold Yellow £5 + White OFF -->
                                <div class="text-5xl sm:text-[64px] font-black leading-none tracking-tight font-['Plus Jakarta Sans'] mb-3 drop-shadow-sm">
                                    <span class="text-[#FDE047]">{{ $currency }}{{ $discountAmount }}</span>
                                    <span class="text-white">OFF</span>
                                </div>

                                <!-- White Pill Subtext -->
                                <div class="inline-block bg-white text-stone-900 font-extrabold text-sm sm:text-base px-4 py-1.5 rounded-full shadow-md mb-5">
                                    When you order more than <span class="text-[#DC2626]">{{ $currency }}{{ $minOrder }}</span>
                                </div>

                                <div>
                                    <a href="{{ route('front.restaurants') }}"
                                       onclick="handleHystDiscountCta(event)"
                                       class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-[#DC2626] hover:bg-[#B91C1C] active:scale-[0.98] text-white font-bold text-sm sm:text-base shadow-lg shadow-black/20 transition-all">
                                        <span>{{ $ctaText }}</span>
                                        <span>→</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Right Chicken Bucket Illustration -->
                            <div class="sm:col-span-5 flex items-center justify-center sm:justify-end">
                                <img src="/images/promo/art-4-chicken.jpg"
                                     alt="Crispy chicken bucket and fries"
                                     class="w-48 sm:w-full max-w-[270px] h-auto object-contain rounded-2xl pointer-events-none"
                                     style="-webkit-mask-image: radial-gradient(ellipse 92% 92% at 55% 50%, #000 72%, transparent 100%); mask-image: radial-gradient(ellipse 92% 92% at 55% 50%, #000 72%, transparent 100%);">
                            </div>
                        </div>
                    </div>

                    <!-- Clean White Footer Strip -->
                    <div class="bg-white px-5 sm:px-8 py-3.5 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-600">
                        <div class="flex items-center gap-1.5 font-medium">
                            <svg class="w-4 h-4 text-stone-800 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>{{ $termsText }}</span>
                        </div>
                        <button type="button" onclick="closeHystDiscountModal()" class="font-semibold text-stone-800 hover:text-black underline underline-offset-4 cursor-pointer">
                            Continue browsing →
                        </button>
                    </div>
                </div>

            </div>

            <!-- Carousel Dots Overlay (Bottom Center) -->
            <div class="absolute bottom-2.5 left-1/2 -translate-x-1/2 z-30 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/20 backdrop-blur-sm">
                @for($i = 0; $i < 4; $i++)
                    <button type="button"
                            onclick="goToHystPromoSlide({{ $i }})"
                            class="hyst-promo-dot h-2 rounded-full transition-all duration-300 cursor-pointer {{ $i === 0 ? 'w-5 bg-[#FF4D00]' : 'w-2 bg-white/70 hover:bg-white' }}"
                            aria-label="Go to offer slide {{ $i + 1 }}"></button>
                @endfor
            </div>
        </div>
    </div>
</div>

<style>
    @media (prefers-reduced-motion: reduce) {
        #hyst-discount-popup-root,
        #hyst-discount-backdrop,
        #hyst-discount-card,
        #hyst-promo-track {
            transition: none !important;
            animation: none !important;
        }
    }
</style>

<script>
(function() {
    const STORAGE_KEY = 'hyst_discount_popup_{{ $version }}';
    const DISMISS_MS = {{ $dismissHours }} * 60 * 60 * 1000;
    const AUTOPLAY_MS = {{ $autoplayMs }};
    const TOTAL_SLIDES = 4;

    const root = document.getElementById('hyst-discount-popup-root');
    const backdrop = document.getElementById('hyst-discount-backdrop');
    const card = document.getElementById('hyst-discount-card');
    const closeBtn = document.getElementById('hyst-discount-close-btn');
    const track = document.getElementById('hyst-promo-track');
    const viewport = document.getElementById('hyst-promo-viewport');
    const dots = document.querySelectorAll('.hyst-promo-dot');

    if (!root || !backdrop || !card || !track) return;

    const urlParams = new URLSearchParams(window.location.search);
    const isPreview = urlParams.has('promo_preview') || urlParams.has('welcome_preview');

    if (!isPreview && DISMISS_MS > 0) {
        try {
            const dismissedAt = localStorage.getItem(STORAGE_KEY) || sessionStorage.getItem(STORAGE_KEY);
            if (dismissedAt) {
                const lastTime = parseInt(dismissedAt, 10);
                if (!isNaN(lastTime) && (Date.now() - lastTime < DISMISS_MS)) {
                    return;
                }
            }
        } catch (e) {}
    }

    let currentSlide = 0;
    let autoplayTimer = null;
    let previousActiveElement = null;

    function updateSlideUI() {
        track.style.transform = 'translateX(-' + (currentSlide * 100) + '%)';
        dots.forEach((dot, idx) => {
            if (idx === currentSlide) {
                dot.className = 'hyst-promo-dot h-2 w-5 rounded-full transition-all duration-300 cursor-pointer bg-[#FF4D00]';
            } else {
                dot.className = 'hyst-promo-dot h-2 w-2 rounded-full transition-all duration-300 cursor-pointer bg-white/70 hover:bg-white';
            }
        });
    }

    window.goToHystPromoSlide = function(index) {
        currentSlide = (index + TOTAL_SLIDES) % TOTAL_SLIDES;
        updateSlideUI();
        restartAutoplay();
    };

    function startAutoplay() {
        stopAutoplay();
        if (AUTOPLAY_MS > 0) {
            autoplayTimer = setInterval(() => {
                currentSlide = (currentSlide + 1) % TOTAL_SLIDES;
                updateSlideUI();
            }, AUTOPLAY_MS);
        }
    }

    function stopAutoplay() {
        if (autoplayTimer) {
            clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    }

    function restartAutoplay() {
        if (root.style.display === 'flex') {
            startAutoplay();
        }
    }

    window.pauseHystPromoAutoplay = stopAutoplay;
    window.resumeHystPromoAutoplay = restartAutoplay;

    // Touch swipe support for mobile
    if (viewport) {
        let touchStartX = 0;
        viewport.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            stopAutoplay();
        }, { passive: true });
        viewport.addEventListener('touchend', (e) => {
            const diff = touchStartX - e.changedTouches[0].screenX;
            if (Math.abs(diff) > 40) {
                window.goToHystPromoSlide(diff > 0 ? currentSlide + 1 : currentSlide - 1);
            } else {
                restartAutoplay();
            }
        }, { passive: true });
    }

    function showModal() {
        previousActiveElement = document.activeElement;
        root.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100');

            card.classList.remove('scale-95', 'translate-y-2', 'opacity-0');
            card.classList.add('scale-100', 'translate-y-0', 'opacity-100');

            if (closeBtn) closeBtn.focus({ preventScroll: true });
            startAutoplay();
        });
    }

    window.closeHystDiscountModal = function() {
        stopAutoplay();
        try {
            localStorage.setItem(STORAGE_KEY, Date.now().toString());
            sessionStorage.setItem(STORAGE_KEY, Date.now().toString());
        } catch (e) {}

        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0');

        card.classList.remove('scale-100', 'translate-y-0', 'opacity-100');
        card.classList.add('scale-95', 'translate-y-2', 'opacity-0');

        setTimeout(() => {
            root.style.display = 'none';
            document.body.style.overflow = '';
            if (previousActiveElement && typeof previousActiveElement.focus === 'function') {
                previousActiveElement.focus({ preventScroll: true });
            }
        }, 300);
    };

    window.handleHystDiscountCta = function(event) {
        const restaurantSection = document.getElementById('restaurants');
        if (restaurantSection && (window.location.pathname === '/' || window.location.pathname === '')) {
            event.preventDefault();
            closeHystDiscountModal();
            setTimeout(() => {
                restaurantSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 320);
        } else {
            closeHystDiscountModal();
        }
    };

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && root.style.display === 'flex') {
            closeHystDiscountModal();
        }
    });

    setTimeout(showModal, {{ $delayMs }});
})();
</script>
