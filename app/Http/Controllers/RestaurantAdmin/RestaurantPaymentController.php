<?php

namespace App\Http\Controllers\RestaurantAdmin;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class RestaurantPaymentController extends Controller
{
    public function index()
    {
        $restaurant = auth()->user()->restaurant;
        $visibleIds = $restaurant ? $restaurant->getVisibleRestaurantIds() : [(int) auth()->user()->restaurant_id];
        $payments = Payment::with([
            'order',
            'order.user',
            'restaurant'
        ])
            ->whereIn(
                'restaurant_id',
                $visibleIds
            )
            ->whereDate(
                'created_at',
                today()
            )
            ->latest()
            ->get();

        return view(
            'restaurant.payments.index',
            compact('payments','restaurant')
        );
    }

    /*
|--------------------------------------------------------------------------
| ALL PAYMENTS
|--------------------------------------------------------------------------
*/

public function allPayments()
{
    $restaurant = auth()->user()->restaurant;
    $visibleIds = $restaurant ? $restaurant->getVisibleRestaurantIds() : [(int) auth()->user()->restaurant_id];
    $payments = Payment::with([
        'order',
        'order.user',
        'restaurant'
    ])
    ->whereIn(
        'restaurant_id',
        $visibleIds
    )
    ->latest()
    ->get();

    return view(
        'restaurant.payments.allpayment',
        compact('payments')
    );
}
}