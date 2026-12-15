<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AcceptOrderRequest;
use App\Http\Requests\RejectOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $query = Order::with('items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->string('payment_method')->toString());
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->string('payment_status')->toString());
        }

        if ($request->filled('table_number')) {
            $query->where('table_number', (int) $request->input('table_number'));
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
                    ->orWhere('razorpay_payment_id', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('today_only', false)) {
            $query->whereDate('created_at', today());
        }

        $orders = $query->limit(250)->get();

        return response()->json([
            'orders' => OrderResource::collection($orders),
        ]);
    }

    public function accept(AcceptOrderRequest $request, Order $order): JsonResponse
    {
        $updated = $this->orderService->acceptOrder(
            order: $order,
            estimatedMinutes: (int) $request->validated('estimated_minutes'),
        );

        return response()->json([
            'message' => "Order {$updated->order_number} accepted.",
            'order' => new OrderResource($updated),
        ]);
    }

    public function reject(RejectOrderRequest $request, Order $order): JsonResponse
    {
        $updated = $this->orderService->rejectOrder(
            order: $order,
            reason: $request->validated('rejection_reason'),
        );

        return response()->json([
            'message' => "Order {$updated->order_number} rejected.",
            'order' => new OrderResource($updated),
        ]);
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_column(OrderStatus::cases(), 'value'))],
        ]);

        $updated = $this->orderService->updateStatus(
            order: $order,
            nextStatus: OrderStatus::from($validated['status']),
        );

        return response()->json([
            'message' => "Order {$updated->order_number} moved to {$updated->status->label()}.",
            'order' => new OrderResource($updated),
        ]);
    }

    public function markPaid(Order $order): JsonResponse
    {
        $updated = $this->orderService->markPaymentPaid($order);

        return response()->json([
            'message' => "Payment marked as paid for {$updated->order_number}.",
            'order' => new OrderResource($updated),
        ]);
    }
}
