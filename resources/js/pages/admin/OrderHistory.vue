<template>
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                Complete Order Archive ({{ orders.length }} orders)
            </p>
            <BaseButton size="sm" variant="outline" :disabled="orders.length === 0" @click="exportCsv">
                <Download class="w-4 h-4" />
                Export CSV
            </BaseButton>
        </div>
            <!-- Filters -->
            <div class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-4 shadow-xs flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">
                        Search Order # / Customer / Phone
                    </label>
                    <div class="relative">
                        <Search class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="filters.search"
                            type="search"
                            placeholder="ORD-1001, Aarav, phone..."
                            class="w-full pl-9 pr-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                            @keyup.enter="loadOrders"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">Status</label>
                    <select
                        v-model="filters.status"
                        class="rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                        @change="loadOrders"
                    >
                        <option value="">All Statuses</option>
                        <option value="placed">Placed</option>
                        <option value="accepted">Accepted</option>
                        <option value="preparing">Preparing</option>
                        <option value="ready">Ready</option>
                        <option value="served">Served</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">Table #</label>
                    <input
                        v-model.number="filters.table_number"
                        type="number"
                        min="1"
                        placeholder="All"
                        class="w-24 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                    />
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">From</label>
                    <input
                        v-model="filters.from"
                        type="date"
                        class="rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                        @change="loadOrders"
                    />
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">To</label>
                    <input
                        v-model="filters.to"
                        type="date"
                        class="rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                        @change="loadOrders"
                    />
                </div>

                <BaseButton size="sm" @click="loadOrders">Filter</BaseButton>
                <BaseButton size="sm" variant="ghost" @click="resetFilters">Reset</BaseButton>
            </div>

            <!-- Loading -->
            <Skeleton v-if="loading" custom-class="h-80 w-full" rounded="2xl" />

            <!-- Empty -->
            <EmptyState
                v-else-if="orders.length === 0"
                title="No orders match your filters"
                description="Try clearing the date range or status filter."
            />

            <!-- Orders Archive Table -->
            <div
                v-else
                class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 shadow-xs overflow-hidden"
            >
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-stone-50 dark:bg-stone-950/60 border-b border-stone-200 dark:border-stone-800 text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <tr>
                                <th class="px-4 py-3.5">Order / Table</th>
                                <th class="px-4 py-3.5">Guest</th>
                                <th class="px-4 py-3.5">Items</th>
                                <th class="px-4 py-3.5">Order Status</th>
                                <th class="px-4 py-3.5">Payment</th>
                                <th class="px-4 py-3.5 text-right">Total</th>
                                <th class="px-4 py-3.5">Date & Time</th>
                                <th class="px-4 py-3.5 text-right">Invoice</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                            <tr
                                v-for="order in orders"
                                :key="order.id"
                                class="hover:bg-stone-50/80 dark:hover:bg-stone-800/40 transition-colors"
                            >
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <p class="font-bold text-stone-900 dark:text-white">{{ order.order_number }}</p>
                                    <span class="text-[11px] font-semibold text-orange-600 dark:text-amber-400">
                                        Table {{ order.table_number }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-stone-900 dark:text-stone-100">{{ order.customer_name }}</p>
                                    <p class="text-xs text-stone-500 dark:text-stone-400">{{ order.phone }}</p>
                                </td>

                                <td class="px-4 py-3.5 max-w-xs">
                                    <p class="text-xs text-stone-700 dark:text-stone-300 line-clamp-2">
                                        {{ summarizeItems(order.items) }}
                                    </p>
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <StatusBadge :status="order.status" />
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="space-y-1">
                                        <StatusBadge :status="order.payment_status" />
                                        <p class="text-[10px] text-stone-400 uppercase tracking-wider">
                                            {{ order.payment_method === 'online' ? 'Razorpay' : 'Counter' }}
                                        </p>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5 text-right font-extrabold text-stone-900 dark:text-white tabular-nums whitespace-nowrap">
                                    {{ formatCurrency(order.total) }}
                                </td>

                                <td class="px-4 py-3.5 text-xs text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                    {{ formatDateTime(order.created_at) }}
                                </td>

                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-stone-200 dark:border-stone-700 text-xs font-semibold text-stone-700 dark:text-stone-200 hover:border-orange-400 hover:text-orange-600 transition cursor-pointer"
                                            @click="openInvoice(order)"
                                        >
                                            <FileText class="w-3.5 h-3.5" />
                                            View
                                        </button>
                                        <button
                                            type="button"
                                            class="p-1.5 rounded-xl bg-orange-50 dark:bg-orange-950/60 text-orange-600 dark:text-orange-400 hover:bg-orange-100 transition cursor-pointer"
                                            title="Download PDF Invoice"
                                            @click="downloadOrderInvoicePdf(order)"
                                        >
                                            <Download class="w-3.5 h-3.5" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        <InvoiceModal v-model="invoiceOpen" :order="invoiceOrder" />
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { Download, FileText, Search } from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import StatusBadge from '../../components/common/StatusBadge.vue';
import Skeleton from '../../components/common/Skeleton.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import InvoiceModal from '../../components/common/InvoiceModal.vue';
import { fetchAdminOrders } from '../../api/admin';
import { extractErrorMessage } from '../../api/axios';
import { formatCurrency } from '../../utils/formatCurrency';
import { formatDateTime } from '../../utils/formatTime';
import { downloadOrderInvoicePdf } from '../../utils/invoice';

const toast = useToast();
const loading = ref(true);
const orders = ref([]);
const invoiceOpen = ref(false);
const invoiceOrder = ref(null);

const filters = reactive({
    search: '',
    status: '',
    table_number: '',
    from: '',
    to: '',
});

function summarizeItems(items = []) {
    return items.map((i) => `${i.quantity}× ${i.name}`).join(', ');
}

async function loadOrders() {
    loading.value = true;
    try {
        const params = {};
        if (filters.search.trim()) params.search = filters.search.trim();
        if (filters.status) params.status = filters.status;
        if (filters.table_number) params.table_number = filters.table_number;
        if (filters.from) params.from = filters.from;
        if (filters.to) params.to = filters.to;

        const { data } = await fetchAdminOrders(params);
        orders.value = data.orders || [];
    } catch (err) {
        toast.error(extractErrorMessage(err, 'Failed to load order history.'));
    } finally {
        loading.value = false;
    }
}

function resetFilters() {
    filters.search = '';
    filters.status = '';
    filters.table_number = '';
    filters.from = '';
    filters.to = '';
    loadOrders();
}

function openInvoice(order) {
    invoiceOrder.value = order;
    invoiceOpen.value = true;
}

function exportCsv() {
    const headers = ['Order Number', 'Table', 'Customer', 'Phone', 'Items', 'Status', 'Method', 'Payment Status', 'Total', 'Date'];
    const rows = orders.value.map((o) => [
        o.order_number,
        o.table_number,
        o.customer_name,
        o.phone,
        summarizeItems(o.items),
        o.status,
        o.payment_method,
        o.payment_status,
        o.total,
        o.created_at,
    ]);

    const csv = [headers, ...rows]
        .map((row) => row.map((v) => `"${String(v ?? '').replace(/"/g, '""')}"`).join(','))
        .join('\n');

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `the-royal-taste-orders-${new Date().toISOString().slice(0, 10)}.csv`;
    link.click();
    URL.revokeObjectURL(url);
}

onMounted(loadOrders);
</script>
