<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function payments(Request $request): JsonResponse
    {
        $query = Order::with('items')->latest();

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->string('payment_method')->toString());
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->string('payment_status')->toString());
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->string('from')->toString());
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->string('to')->toString());
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('razorpay_payment_id', 'like', "%{$search}%")
                    ->orWhere('razorpay_order_id', 'like', "%{$search}%");
            });
        }

        $orders = $query->limit(300)->get();

        $nonRejected = $orders->filter(fn (Order $o) => $o->status !== OrderStatus::Rejected);
        $paidOrders = $nonRejected->filter(fn (Order $o) => $o->payment_status === PaymentStatus::Paid);
        $pendingOrders = $nonRejected->filter(fn (Order $o) => $o->payment_status === PaymentStatus::Pending);

        return response()->json([
            'summary' => [
                'total_collected' => round((float) $paidOrders->sum('total'), 2),
                'online_collected' => round((float) $paidOrders->where('payment_method', 'online')->sum('total'), 2),
                'counter_collected' => round((float) $paidOrders->where('payment_method', 'counter')->sum('total'), 2),
                'pending_collection' => round((float) $pendingOrders->sum('total'), 2),
                'total_tax_collected' => round((float) $paidOrders->sum('tax'), 2),
                'paid_count' => $paidOrders->count(),
                'pending_count' => $pendingOrders->count(),
                'total_transactions' => $orders->count(),
            ],
            'transactions' => OrderResource::collection($orders),
        ]);
    }
}
