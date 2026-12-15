<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $todayOrdersQuery = Order::whereBetween('created_at', [$todayStart, $todayEnd]);

        $todayOrdersCount = (clone $todayOrdersQuery)->count();
        $todayValidQuery = (clone $todayOrdersQuery)->where('status', '!=', OrderStatus::Rejected->value);
        $todayRevenue = (float) (clone $todayValidQuery)->sum('total');
        $todayValidCount = (clone $todayValidQuery)->count();
        $avgOrderValue = $todayValidCount > 0 ? round($todayRevenue / $todayValidCount, 2) : 0.0;

        $todayOnlineRevenue = (float) (clone $todayValidQuery)
            ->where('payment_method', 'online')
            ->where('payment_status', PaymentStatus::Paid->value)
            ->sum('total');

        $todayCounterRevenue = (float) (clone $todayValidQuery)
            ->where('payment_method', 'counter')
            ->sum('total');

        $pendingOrdersCount = Order::whereIn('status', [
            OrderStatus::Placed->value,
            OrderStatus::Accepted->value,
            OrderStatus::Preparing->value,
            OrderStatus::Ready->value,
        ])->count();

        $activeMenuItemsCount = MenuItem::where('is_available', true)->count();

        // Last 7 days revenue & order count
        $revenueTrend = collect(range(6, 0))->map(function (int $daysAgo) {
            $date = now()->subDays($daysAgo);
            $dayQuery = Order::whereDate('created_at', $date->toDateString())
                ->where('status', '!=', OrderStatus::Rejected->value);

            return [
                'date' => $date->format('d M'),
                'orders' => (clone $dayQuery)->count(),
                'revenue' => round((float) (clone $dayQuery)->sum('total'), 2),
            ];
        })->values();

        $paymentBreakdown = [
            'online' => [
                'count' => Order::where('payment_method', 'online')
                    ->where('status', '!=', OrderStatus::Rejected->value)
                    ->count(),
                'amount' => round((float) Order::where('payment_method', 'online')
                    ->where('status', '!=', OrderStatus::Rejected->value)
                    ->sum('total'), 2),
            ],
            'counter' => [
                'count' => Order::where('payment_method', 'counter')
                    ->where('status', '!=', OrderStatus::Rejected->value)
                    ->count(),
                'amount' => round((float) Order::where('payment_method', 'counter')
                    ->where('status', '!=', OrderStatus::Rejected->value)
                    ->sum('total'), 2),
            ],
        ];

        $topSellingItems = OrderItem::query()
            ->select(
                'name',
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(price * quantity) as total_revenue')
            )
            ->whereHas('order', fn ($q) => $q->where('status', '!=', OrderStatus::Rejected->value))
            ->groupBy('name')
            ->orderByDesc('total_quantity')
            ->limit(6)
            ->get()
            ->map(fn ($row) => [
                'name' => $row->name,
                'total_quantity' => (int) $row->total_quantity,
                'total_revenue' => round((float) $row->total_revenue, 2),
            ])
            ->values();

        $recentOrders = Order::with('items')
            ->latest()
            ->limit(6)
            ->get();

        return response()->json([
            'stats' => [
                'today_orders' => $todayOrdersCount,
                'today_revenue' => round($todayRevenue, 2),
                'avg_order_value' => $avgOrderValue,
                'today_online_revenue' => round($todayOnlineRevenue, 2),
                'today_counter_revenue' => round($todayCounterRevenue, 2),
                'pending_orders' => $pendingOrdersCount,
                'active_menu_items' => $activeMenuItemsCount,
            ],
            'revenue_trend' => $revenueTrend,
            'payment_breakdown' => $paymentBreakdown,
            'top_selling_items' => $topSellingItems,
            'recent_orders' => OrderResource::collection($recentOrders),
        ]);
    }
}
