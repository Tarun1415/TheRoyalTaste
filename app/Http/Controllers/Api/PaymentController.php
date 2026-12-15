<?php

namespace App\Http\Controllers\Api;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\VerifyPaymentRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly RazorpayService $razorpayService,
    ) {
    }

    public function create(StoreOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $totals = $this->orderService->calculateTotals($validated['items']);

        $receipt = 'TRT-' . Str::upper(Str::random(8));

        $razorpayOrder = $this->razorpayService->createOrder(
            amountInInr: $totals['total'],
            receipt: $receipt,
            notes: [
                'table_number' => (string) $validated['table_number'],
                'customer_name' => $validated['customer_name'],
            ]
        );

        Cache::put(
            'razorpay_pending_' . $razorpayOrder['razorpay_order_id'],
            [
                'payload' => $validated,
                'expected_total' => $totals['total'],
            ],
            now()->addHours(2)
        );

        return response()->json([
            'razorpay_order_id' => $razorpayOrder['razorpay_order_id'],
            'amount' => $razorpayOrder['amount'],
            'currency' => $razorpayOrder['currency'],
            'key' => $razorpayOrder['key'],
            'subtotal' => $totals['subtotal'],
            'tax' => $totals['tax'],
            'total' => $totals['total'],
        ]);
    }

    public function verify(VerifyPaymentRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $isValid = $this->razorpayService->verifySignature(
            orderId: $validated['razorpay_order_id'],
            paymentId: $validated['razorpay_payment_id'],
            signature: $validated['razorpay_signature'],
        );

        if (!$isValid) {
            return response()->json([
                'message' => 'Payment signature verification failed. Please contact staff if amount was deducted.',
            ], 422);
        }

        $cacheKey = 'razorpay_pending_' . $validated['razorpay_order_id'];
        $cached = Cache::pull($cacheKey);

        $orderPayload = $cached['payload'] ?? $request->only([
            'table_number',
            'customer_name',
            'phone',
            'notes',
            'items',
        ]);

        if (empty($orderPayload['items']) || empty($orderPayload['table_number'])) {
            return response()->json([
                'message' => 'Order session expired. Please try placing your order again.',
            ], 422);
        }

        if (isset($cached['expected_total'])) {
            $recalculated = $this->orderService->calculateTotals($orderPayload['items']);
            if (abs($recalculated['total'] - (float) $cached['expected_total']) > 0.01) {
                return response()->json([
                    'message' => 'Order total mismatch detected during verification.',
                ], 422);
            }
        }

        $order = $this->orderService->createOrder(
            payload: $orderPayload,
            paymentMethod: 'online',
            paymentStatus: PaymentStatus::Paid,
            razorpayOrderId: $validated['razorpay_order_id'],
            razorpayPaymentId: $validated['razorpay_payment_id'],
        );

        return response()->json([
            'message' => 'Payment verified and order placed successfully.',
            'order' => new OrderResource($order),
        ], 201);
    }
}
