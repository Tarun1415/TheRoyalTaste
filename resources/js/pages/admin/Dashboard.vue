<template>
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                Today's Performance Overview
            </p>
            <RouterLink to="/admin/payments">
                <BaseButton size="sm" variant="outline">
                    <ReceiptIndianRupee class="w-4 h-4" />
                    Payment Report
                </BaseButton>
            </RouterLink>
        </div>
            <!-- Stats Skeleton -->
            <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <Skeleton v-for="n in 4" :key="n" custom-class="h-28 w-full" rounded="2xl" />
            </div>

            <!-- KPI Stat Cards -->
            <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <StatCard
                    title="Today's Orders"
                    :value="stats.today_orders"
                    :subtitle="`${stats.pending_orders} currently active in kitchen`"
                    icon-bg-class="bg-orange-100 text-orange-600 dark:bg-orange-950/60 dark:text-orange-400"
                >
                    <template #icon><ShoppingBag class="w-5 h-5" /></template>
                </StatCard>

                <StatCard
                    title="Today's Revenue"
                    :value="formatCurrency(stats.today_revenue)"
                    :subtitle="`Online: ${formatCurrency(stats.today_online_revenue)} · Counter: ${formatCurrency(stats.today_counter_revenue)}`"
                    icon-bg-class="bg-emerald-100 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400"
                >
                    <template #icon><IndianRupee class="w-5 h-5" /></template>
                </StatCard>

                <StatCard
                    title="Avg. Order Value"
                    :value="formatCurrency(stats.avg_order_value)"
                    subtitle="Per non-rejected order today"
                    icon-bg-class="bg-sky-100 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400"
                >
                    <template #icon><TrendingUp class="w-5 h-5" /></template>
                </StatCard>

                <StatCard
                    title="Active Kitchen Queue"
                    :value="stats.pending_orders"
                    :subtitle="`${stats.active_menu_items} menu dishes available`"
                    icon-bg-class="bg-amber-100 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400"
                >
                    <template #icon><Clock class="w-5 h-5" /></template>
                </StatCard>
            </div>

            <!-- Analytics Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- 7-Day Revenue Trend -->
                <div class="lg:col-span-8 rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-bold text-stone-900 dark:text-white">
                                7-Day Revenue Trend
                            </h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400">
                                Daily gross sales (excluding rejected orders)
                            </p>
                        </div>
                    </div>
                    <div class="h-68">
                        <Line :data="trendChartData" :options="trendChartOptions" />
                    </div>
                </div>

                <!-- Payment Channel Split -->
                <div class="lg:col-span-4 rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 shadow-xs flex flex-col">
                    <h2 class="text-base font-bold text-stone-900 dark:text-white">Payment Channels</h2>
                    <p class="text-xs text-stone-500 dark:text-stone-400 mb-4">
                        Online Razorpay vs Pay at Counter
                    </p>

                    <div v-if="paymentTotalCount === 0" class="flex-1 flex items-center justify-center text-xs text-stone-400">
                        No payment data yet.
                    </div>
                    <div v-else class="flex-1 flex flex-col justify-between gap-4">
                        <div class="h-48">
                            <Doughnut :data="paymentChartData" :options="doughnutOptions" />
                        </div>
                        <div class="grid grid-cols-2 gap-2.5 text-xs">
                            <div class="rounded-xl bg-orange-50 dark:bg-orange-950/40 p-3">
                                <span class="text-stone-500 dark:text-stone-400 block">Online (Razorpay)</span>
                                <span class="font-extrabold text-orange-700 dark:text-orange-300 text-sm tabular-nums">
                                    {{ formatCurrency(paymentBreakdown.online?.amount || 0) }}
                                </span>
                                <span class="block text-[10px] text-stone-400">{{ paymentBreakdown.online?.count || 0 }} orders</span>
                            </div>
                            <div class="rounded-xl bg-stone-100 dark:bg-stone-800/70 p-3">
                                <span class="text-stone-500 dark:text-stone-400 block">Pay at Counter</span>
                                <span class="font-extrabold text-stone-900 dark:text-white text-sm tabular-nums">
                                    {{ formatCurrency(paymentBreakdown.counter?.amount || 0) }}
                                </span>
                                <span class="block text-[10px] text-stone-400">{{ paymentBreakdown.counter?.count || 0 }} orders</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top-Selling Dishes + Recent Orders with Invoice -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-bold text-stone-900 dark:text-white">
                                Top-Selling Items
                            </h2>
                            <p class="text-xs text-stone-500 dark:text-stone-400">
                                Quantity sold across all completed & active orders
                            </p>
                        </div>
                    </div>

                    <div v-if="topItems.length === 0" class="py-16 text-center text-sm text-stone-400">
                        No order data yet. Place an order to populate the chart!
                    </div>
                    <div v-else class="h-72">
                        <Bar :data="chartData" :options="chartOptions" />
                    </div>
                </div>

                <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 shadow-xs flex flex-col">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-stone-900 dark:text-white">Recent Orders</h2>
                        <RouterLink
                            to="/admin/history"
                            class="text-xs font-semibold text-orange-600 hover:text-orange-700"
                        >
                            View All →
                        </RouterLink>
                    </div>

                    <div v-if="recentOrders.length === 0" class="py-12 text-center text-sm text-stone-400">
                        No orders yet.
                    </div>
                    <ul v-else class="divide-y divide-stone-100 dark:divide-stone-800">
                        <li
                            v-for="order in recentOrders"
                            :key="order.id"
                            class="py-3 flex items-center justify-between gap-2"
                        >
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-stone-900 dark:text-white truncate">
                                    {{ order.order_number }} · Table {{ order.table_number }}
                                </p>
                                <p class="text-xs text-stone-500 dark:text-stone-400">
                                    {{ order.customer_name }} · {{ formatTime(order.created_at) }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2.5 shrink-0">
                                <div class="text-right space-y-1">
                                    <p class="text-xs font-bold text-stone-900 dark:text-white tabular-nums">
                                        {{ formatCurrency(order.total) }}
                                    </p>
                                    <StatusBadge :status="order.status" />
                                </div>
                                <button
                                    type="button"
                                    class="p-2 rounded-xl border border-stone-200 dark:border-stone-700 text-stone-500 hover:text-orange-600 hover:border-orange-300 transition cursor-pointer"
                                    title="View / Download Invoice"
                                    @click="openInvoice(order)"
                                >
                                    <FileText class="w-4 h-4" />
                                </button>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

        <InvoiceModal v-model="invoiceOpen" :order="invoiceOrder" />
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import { Bar, Doughnut, Line } from 'vue-chartjs';
import {
    ArcElement,
    BarElement,
    CategoryScale,
    Chart as ChartJS,
    Filler,
    Legend,
    LineElement,
    LinearScale,
    PointElement,
    Title,
    Tooltip,
} from 'chart.js';
import {
    Clock,
    FileText,
    IndianRupee,
    ReceiptIndianRupee,
    ShoppingBag,
    TrendingUp,
} from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import StatCard from '../../components/admin/StatCard.vue';
import StatusBadge from '../../components/common/StatusBadge.vue';
import Skeleton from '../../components/common/Skeleton.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import InvoiceModal from '../../components/common/InvoiceModal.vue';
import { fetchDashboard } from '../../api/admin';
import { extractErrorMessage } from '../../api/axios';
import { formatCurrency } from '../../utils/formatCurrency';
import { formatTime } from '../../utils/formatTime';

ChartJS.register(
    CategoryScale,
    LinearScale,
    BarElement,
    LineElement,
    PointElement,
    ArcElement,
    Filler,
    Title,
    Tooltip,
    Legend
);

const toast = useToast();
const loading = ref(true);
const stats = reactive({
    today_orders: 0,
    today_revenue: 0,
    avg_order_value: 0,
    today_online_revenue: 0,
    today_counter_revenue: 0,
    pending_orders: 0,
    active_menu_items: 0,
});
const revenueTrend = ref([]);
const paymentBreakdown = ref({ online: { count: 0, amount: 0 }, counter: { count: 0, amount: 0 } });
const topItems = ref([]);
const recentOrders = ref([]);
const invoiceOpen = ref(false);
const invoiceOrder = ref(null);

const paymentTotalCount = computed(
    () => (paymentBreakdown.value.online?.count || 0) + (paymentBreakdown.value.counter?.count || 0)
);

const trendChartData = computed(() => ({
    labels: revenueTrend.value.map((d) => d.date),
    datasets: [
        {
            label: 'Revenue (₹)',
            data: revenueTrend.value.map((d) => d.revenue),
            borderColor: '#EA580C',
            backgroundColor: 'rgba(234, 88, 12, 0.14)',
            tension: 0.35,
            fill: true,
            pointBackgroundColor: '#EA580C',
            pointRadius: 4,
        },
    ],
}));

const trendChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        y: { beginAtZero: true, grid: { color: 'rgba(120, 113, 108, 0.12)' } },
        x: { grid: { display: false } },
    },
};

const paymentChartData = computed(() => ({
    labels: ['Online (Razorpay)', 'Pay at Counter'],
    datasets: [
        {
            data: [
                paymentBreakdown.value.online?.amount || 0,
                paymentBreakdown.value.counter?.amount || 0,
            ],
            backgroundColor: ['#EA580C', '#44403C'],
            borderWidth: 0,
        },
    ],
}));

const doughnutOptions = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '66%',
    plugins: { legend: { position: 'bottom' } },
};

const chartData = computed(() => ({
    labels: topItems.value.map((i) => i.name),
    datasets: [
        {
            label: 'Units Sold',
            data: topItems.value.map((i) => i.total_quantity),
            backgroundColor: '#EA580C',
            borderRadius: 8,
            barThickness: 28,
        },
    ],
}));

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        y: {
            beginAtZero: true,
            ticks: { precision: 0 },
            grid: { color: 'rgba(120, 113, 108, 0.12)' },
        },
        x: { grid: { display: false } },
    },
};

function openInvoice(order) {
    invoiceOrder.value = order;
    invoiceOpen.value = true;
}

onMounted(async () => {
    try {
        const { data } = await fetchDashboard();
        Object.assign(stats, data.stats || {});
        revenueTrend.value = data.revenue_trend || [];
        paymentBreakdown.value = data.payment_breakdown || paymentBreakdown.value;
        topItems.value = data.top_selling_items || [];
        recentOrders.value = data.recent_orders || [];
    } catch (err) {
        toast.error(extractErrorMessage(err, 'Failed to load dashboard metrics.'));
    } finally {
        loading.value = false;
    }
});
</script>
