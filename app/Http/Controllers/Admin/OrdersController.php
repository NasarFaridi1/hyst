<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Complaint;
use App\Models\Message;
use App\Models\OrderCompletionEvidence;
use App\Models\ComplaintMessage;
use App\Services\UberService;
use Illuminate\Support\Facades\Log;


class OrdersController extends Controller
{
    // public function index()
    // {
    //     $orders = Order::latest()->get();

    //     return view('admin.orders.index',
    //         compact('orders'));
    // }

    public function index(Request $request)
    {
        $search = $request->search;

        $orders = Order::with(['user', 'restaurant'])
            ->when($search, function ($query) use ($search) {
                $query->where('id', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('restaurant', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'search'));
    }

    public function show($id)
    {
        $order = Order::with([
            'user',
            'restaurant',
            'items.product',
            'items.addons',
            'payment',
            'review',
            'invoice',
            'loyaltyReward',
            'earnedLoyaltyReward'
        ])->findOrFail($id);

        $complaints = Complaint::with([
            'user',
            'messages.sender'
        ])
        ->where('order_id',$order->id)
        ->latest()
        ->get();

        $restaurantEvidence = OrderCompletionEvidence::where(
            'order_id',
            $order->id
        )->where(
            'uploader_type',
            'restaurant'
        )->first();
        
        $customerEvidence = OrderCompletionEvidence::where(
                'order_id',
                $order->id
            )->where(
                'uploader_type',
                'customer'
            )->first();

        return view(
            'admin.orders.show',
            compact(
                'order',
                'complaints',
                'restaurantEvidence',
                'customerEvidence'
            )
        );
    }
	
	public function complaintReply(Request $request,$id)
    {
        $request->validate([
            'message'=>'required'
        ]);

        $complaint=Complaint::findOrFail($id);

        ComplaintMessage::create([

            'complaint_id'=>$complaint->id,

            'sender_id'=>auth()->id(),

            'sender_type'=>'admin',

            'message'=>$request->message

        ]);

        sendNotification(

            $complaint->user_id,

            'complaint_reply',

            'Admin Reply',

            'Admin replied to your complaint.',

            'complaint',

            $complaint->id,

            $complaint->order_id

        );

        return back()->with(
            'success',
            'Reply Sent Successfully'
        );
    }
	public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required'
        ]);

        $order = Order::findOrFail($id);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $order->user_id,
            'order_id'    => $order->id,
            'message'     => $request->message,
            'is_read'     => 0,
        ]);

        if ($order->user_id) {
            sendNotification(
                $order->user_id,
                'new_message',
                'New Message From Admin',
                'You received a new message regarding Order #'.$order->id,
                'order',
                $order->id,
                $order->id
            );
        }

        return back()->with('success','Message Sent Successfully');
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $updateData = [
            'status' => $request->status
        ];

        if ($request->status === 'cancelled') {
            $updateData['delivery_status'] = 'canceled';
            $updateData['uber_delivery_status'] = 'canceled';

            if (!empty($order->uber_delivery_id) && $order->uber_delivery_status !== 'canceled') {
                try {
                    $uber = new UberService();
                    $uber->cancelDelivery($order->uber_delivery_id, 'Admin cancelled order');
                } catch (\Throwable $e) {
                    Log::error('Uber Cancel Delivery Failed in Admin OrdersController', [
                        'order_id' => $order->id,
                        'uber_delivery_id' => $order->uber_delivery_id,
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }

        $order->update($updateData);

        $referralService = app(\App\Services\ReferralService::class);
        if ($request->status === 'completed') {
            $referralService->processOrderCompletion($order);
            if ($order->user) {
                $referralService->getOrCreateCodeForUser($order->user, $order->restaurant_id);
            }
            /* Temporarily commented out Football / Matchday hook
            try {
                app(\App\Services\MatchdayService::class)->processOrderCompletion($order);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Matchday hook failed: ' . $e->getMessage());
            }
            */
        } elseif ($request->status === 'cancelled') {
            $referralService->processOrderCancellation($order);
        }

        return back()->with(
            'success',
            'Order Status Updated'
        );
    }
}