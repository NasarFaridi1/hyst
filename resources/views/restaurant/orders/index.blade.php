@extends('layouts.app')

@section('content')

   
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 sm:mb-8">

        <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900">
            Today's All Orders 
        </h1>

        <div class="flex flex-wrap items-center gap-2 sm:gap-3 w-full sm:w-auto">
            <a
                href="{{ route('restaurant.orders.create_direct_delivery') }}"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl font-bold transition shadow text-xs sm:text-sm text-center flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5">
                <span>🚚</span> + Direct Delivery
            </a>

            <a
                href="{{ route('restaurant.orders.create_order') }}"
                class="bg-[#C25A2A] hover:bg-[#A3451E] text-white px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl font-bold transition shadow text-xs sm:text-sm text-center flex-1 sm:flex-initial">
                + POS
            </a>

            <a
                href="/restaurant/all-orders"
                class="bg-black hover:bg-gray-800 text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-xl font-bold text-xs sm:text-sm text-center flex-1 sm:flex-initial transition">
                All Orders view
            </a>
        </div>

    </div>

    <div class="bg-white rounded-2xl shadow overflow-x-auto">

        <table class="w-full min-w-[650px]">

            <thead class="bg-gray-100">

                <tr>

                    <th class="p-5 text-left">
                        Order ID
                    </th>

                    <th class="p-5 text-left">
                        User
                    </th>

                    <th class="p-5 text-left">
                        Amount
                    </th>

                    <th class="p-5 text-left">
                        Type
                    </th>

                    <th class="p-5 text-left">
                        Status
                    </th>
                    <th class="p-5 text-left">
                        View
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($orders as $order)

                    <tr class="border-t">

                        <td class="p-5">

                            #{{ $order->id }}
                            @if((int) $order->restaurant_id !== (int) auth()->user()->restaurant_id)
                                <span class="inline-block ml-1 bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-xs font-semibold">
                                    {{ $order->restaurant->name ?? 'Habba' }} (View Only)
                                </span>
                            @endif

                        </td>

                        <td class="p-5">

                            {{ $order->user->name ?? '' }}

                        </td>

                        <td class="p-5">

                            £{{ $order->total_amount }}

                        </td>

                        <td class="p-5">

                            @if($order->order_type === 'table_book')
                                <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-bold">🪑 Table Book</span>
                            @elseif($order->order_type === 'takeaway')
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">🥡 Takeaway</span>
                            @elseif($order->order_type === 'dine_in')
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">🍽️ Dine In</span>
                            @else
                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold">🚚 Delivery</span>
                            @endif

                        </td>

                        <td class="p-5">

                            @if($order->status == 'pending')

                                <span class="bg-yellow-100 text-yellow-700 px-4 py-1 rounded-full text-sm font-semibold">

                                    Pending

                                </span>
                                @if($order->order_from === 'restaurant_pos' && optional($order->payment)->payment_status === 'pending')
                                    <span class="inline-block ml-1 bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full text-xs font-bold">
                                        ⏳ Pay Later
                                    </span>
                                @endif

                            @elseif($order->status == 'completed')

                                <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-semibold">

                                    Completed

                                </span>

                            @elseif($order->status == 'cancelled')

                                <span class="bg-red-100 text-red-700 px-4 py-1 rounded-full text-sm font-semibold">

                                    Cancelled

                                </span>

                            @elseif($order->status == 'processing')

                                <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-semibold">

                                    Processing

                                </span>

                            @elseif($order->status == 'delivered')

                                <span class="bg-purple-100 text-purple-700 px-4 py-1 rounded-full text-sm font-semibold">

                                    Delivered

                                </span>

                            @else

                                <span class="bg-gray-100 text-gray-700 px-4 py-1 rounded-full text-sm font-semibold">

                                    {{ ucfirst($order->status) }}

                                </span>

                            @endif

                        </td>
                        <td class="p-5">

                            <a href="{{ route('restaurant.orders.show', $order->id) }}"
                                class="bg-black text-white px-4 py-2 rounded-lg text-sm">

                                View

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-20 text-gray-500">

                            No Orders Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

@endsection