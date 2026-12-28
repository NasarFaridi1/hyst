<?php

namespace App\Http\Controllers;

use App\Models\Order;

class RestaurantInvoiceController extends Controller
{
    public function show($id)
    {
        $restaurant = auth()->user()->restaurant;
        $visibleIds = $restaurant ? $restaurant->getVisibleRestaurantIds() : [(int) auth()->user()->restaurant_id];

        $order = Order::with([
            'user',
            'restaurant',
            'items.product',
            'payment',
            'invoice'
        ])
        ->whereIn(
            'restaurant_id',
            $visibleIds
        )
        ->findOrFail($id);

        if (!in_array((int) $order->restaurant_id, $visibleIds, true)) {
            abort(403, 'Unauthorized');
        }

        return view(
            'restaurant.invoices.show',
            compact('order')
        );
    }
}