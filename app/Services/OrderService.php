<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\OrderPlaced;
use App\Events\OrderStatusUpdated;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public const GST_RATE = 0.05;

    /**
     * Calculate authoritative line items and bill totals from DB prices.
     *
     * @param array<int, array{menu_item_id: int, quantity: int, instructions?: ?string}> $requestedItems
     */
    public function calculateTotals(array $requestedItems): array
    {
        $itemIds = collect($requestedItems)->pluck('menu_item_id')->unique()->values();
        $menuItems = MenuItem::whereIn('id', $itemIds)->get()->keyBy('id');

        $lineItems = [];
        $subtotal = 0.0;

        foreach ($requestedItems as $entry) {
            $menuItem = $menuItems->get($entry['menu_item_id']);

            if (!$menuItem) {
                throw ValidationException::withMessages([
                    'items' => ['One or more selected menu items could not be found.'],
                ]);
            }

            if (!$menuItem->is_available) {
                throw ValidationException::withMessages([
                    'items' => ["{$menuItem->name} is currently out of stock."],
                ]);
            }

            $quantity = (int) $entry['quantity'];
            $unitPrice = (float) $menuItem->price;
            $subtotal += $unitPrice * $quantity;

            $lineItems[] = [
                'menu_item_id' => $menuItem->id,
                'name' => $menuItem->name,
                'price' => $unitPrice,
                'quantity' => $quantity,
                'instructions' => $entry['instructions'] ?? null,
            ];
        }

        $subtotal = round($subtotal, 2);
        $tax = round($subtotal * self::GST_RATE, 2);
        $total = round($subtotal + $tax, 2);

        return [
            'items' => $lineItems,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
        ];
    }

    public function createOrder(
        array $payload,
        string $paymentMethod,
        PaymentStatus $paymentStatus,
        ?string $razorpayOrderId = null,
        ?string $razorpayPaymentId = null,
    ): Order {
        $totals = $this->calculateTotals($payload['items']);

        $order = DB::transaction(function () use (
            $payload,
            $totals,
            $paymentMethod,
            $paymentStatus,
            $razorpayOrderId,
            $razorpayPaymentId
        ) {
            if ($razorpayOrderId) {
                $existing = Order::where('razorpay_order_id', $razorpayOrderId)->with('items')->first();
                if ($existing) {
                    return $existing;
                }
            }

            $order = Order::create([
                'order_number' => $this->nextOrderNumber(),
                'table_number' => (int) $payload['table_number'],
                'customer_name' => trim($payload['customer_name']),
                'phone' => trim($payload['phone']),
                'subtotal' => $totals['subtotal'],
                'tax' => $totals['tax'],
                'total' => $totals['total'],
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'razorpay_order_id' => $razorpayOrderId,
                'razorpay_payment_id' => $razorpayPaymentId,
                'status' => OrderStatus::Placed,
                'notes' => $payload['notes'] ?? null,
            ]);

            $order->items()->createMany($totals['items']);

            return $order->load('items');
        });

        $this->safeBroadcast(new OrderPlaced($order));

        return $order;
    }

    public function acceptOrder(Order $order, int $estimatedMinutes): Order
    {
        if (!$order->status->canTransitionTo(OrderStatus::Accepted)) {
            throw ValidationException::withMessages([
                'status' => ["Order {$order->order_number} cannot be accepted from status '{$order->status->value}'."],
            ]);
        }

        $order->update([
            'status' => OrderStatus::Accepted,
            'estimated_minutes' => $estimatedMinutes,
            'accepted_at' => now(),
        ]);

        $order->refresh()->load('items');
        $this->safeBroadcast(new OrderStatusUpdated($order));

        return $order;
    }

    public function rejectOrder(Order $order, string $reason): Order
    {
        if (!$order->status->canTransitionTo(OrderStatus::Rejected)) {
            throw ValidationException::withMessages([
                'status' => ["Order {$order->order_number} cannot be rejected from status '{$order->status->value}'."],
            ]);
        }

        $order->update([
            'status' => OrderStatus::Rejected,
            'rejection_reason' => trim($reason),
        ]);

        $order->refresh()->load('items');
        $this->safeBroadcast(new OrderStatusUpdated($order));

        return $order;
    }

    public function updateStatus(Order $order, OrderStatus $nextStatus): Order
    {
        if (!$order->status->canTransitionTo($nextStatus)) {
            throw ValidationException::withMessages([
                'status' => ["Cannot transition order {$order->order_number} from '{$order->status->value}' to '{$nextStatus->value}'."],
            ]);
        }

        $attributes = ['status' => $nextStatus];

        // When a pay-at-counter order is served, mark payment settled if still pending
        if ($nextStatus === OrderStatus::Served && $order->payment_status === PaymentStatus::Pending) {
            $attributes['payment_status'] = PaymentStatus::Paid;
        }

        $order->update($attributes);

        $order->refresh()->load('items');
        $this->safeBroadcast(new OrderStatusUpdated($order));

        return $order;
    }

    public function markPaymentPaid(Order $order): Order
    {
        if ($order->payment_status === PaymentStatus::Paid) {
            return $order->load('items');
        }

        $order->update(['payment_status' => PaymentStatus::Paid]);
        $order->refresh()->load('items');
        $this->safeBroadcast(new OrderStatusUpdated($order));

        return $order;
    }

    private function nextOrderNumber(): string
    {
        $latestNumber = Order::lockForUpdate()
            ->orderByDesc('id')
            ->value('order_number');

        if ($latestNumber && preg_match('/ORD-(\d+)/', $latestNumber, $matches)) {
            $next = ((int) $matches[1]) + 1;
        } else {
            $next = 1001;
        }

        return 'ORD-' . $next;
    }

    private function safeBroadcast(object $event): void
    {
        try {
            broadcast($event);
        } catch (\Throwable $e) {
            Log::warning('Broadcast skipped (Reverb may not be running): ' . $e->getMessage());
        }
    }
}
