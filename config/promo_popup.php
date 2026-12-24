<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Active Promo Popup Mode
    |--------------------------------------------------------------------------
    |
    | Supported modes:
    | - 'discount' : Shows the Discount Banner popup (front.partials.discount_popup)
    | - 'welcome'  : Restores the original Welcome popup (front.partials.welcome_popup)
    | - 'none'     : Disables the popup completely
    |
    */
    'mode' => env('PROMO_POPUP_MODE', 'discount'),

    /*
    |--------------------------------------------------------------------------
    | Page Visibility
    |--------------------------------------------------------------------------
    |
    | When true, the popup only renders on the home page ('/' or 'home').
    | Set to false to show across all public front pages (excluding checkout/admin).
    |
    */
    'only_home' => true,

    /*
    |--------------------------------------------------------------------------
    | Discount Banner Configuration
    |--------------------------------------------------------------------------
    |
    | Easily update amounts, text, coupon code, or bump 'version' to re-show
    | the updated offer to visitors who dismissed a previous version.
    |
    */
    'discount' => [
        'version' => 'v1',
        'dismiss_hours' => 24,
        'delay_ms' => 600,
        'autoplay_ms' => 4000,

        'currency' => '£',
        'min_order' => 20,
        'discount_amount' => 5,

        // Checkout & Worldpay 50/50 Split Settings
        'apply_in_checkout' => true,
        'order_types' => ['delivery'], // Apply only on delivery orders
        'disbursement_deduction' => 2.50, // £2.50 absorbed from HYST Worldpay disbursement; £2.50 from restaurant
        'title' => 'HYST £5 Off Delivery Promo',

        'badge_text' => 'Special Offer',
        'headline' => null, // Leave null to auto-generate "Get £5 Off Your Order", or set custom text
        'subtext' => 'Order more than £20 from your favourite local kitchens and enjoy £5 off — with genuine menu prices.',
        'terms_text' => 'Valid on orders over £20. T&Cs apply.',

        // Optional: set a code like 'HYST5' to show a copyable code box, or null to hide
        'coupon_code' => null,

        'cta_text' => 'Explore the Menu',
    ],

];
