<template>
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                Payment Ledger & Razorpay Transactions
            </p>
            <BaseButton size="sm" variant="outline" :disabled="transactions.length === 0" @click="exportCsv">
                <Download class="w-4 h-4" />
                Export CSV
            </BaseButton>
        </div>
            <!-- Summary Cards -->
            <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <Skeleton v-for="n in 4" :key="n" custom-class="h-28 w-full" rounded="2xl" />
            </div>

            <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <StatCard
                    title="Total Collected"
                    :value="formatCurrency(summary.total_collected)"
                    :subtitle="`${summary.paid_count} settled payments`"
                    icon-bg-class="bg-emerald-100 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400"
                >
                    <template #icon><IndianRupee class="w-5 h-5" /></template>
                </StatCard>

                <StatCard
                    title="Online (Razorpay)"
                    :value="formatCurrency(summary.online_collected)"
                    subtitle="Verified UPI / Card / Netbanking"
                    icon-bg-class="bg-orange-100 text-orange-600 dark:bg-orange-950/60 dark:text-orange-400"
                >
                    <template #icon><CreditCard class="w-5 h-5" /></template>
                </StatCard>

                <StatCard
                    title="Counter Collected"
                    :value="formatCurrency(summary.counter_collected)"
                    :subtitle="`Pending Counter: ${formatCurrency(summary.pending_collection)}`"
                    icon-bg-class="bg-sky-100 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400"
                >
                    <template #icon><Store class="w-5 h-5" /></template>
                </StatCard>

                <StatCard
                    title="GST Collected (5%)"
                    :value="formatCurrency(summary.total_tax_collected)"
                    :subtitle="`${summary.pending_count} pending settlements`"
                    icon-bg-class="bg-amber-100 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400"
                >
                    <template #icon><ReceiptIndianRupee class="w-5 h-5" /></template>
                </StatCard>
            </div>

            <!-- Filters Bar -->
            <div class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-4 shadow-xs flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[220px]">
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">
                        Search Customer / Order / Transaction ID
                    </label>
                    <div class="relative">
                        <Search class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="filters.search"
                            type="search"
                            placeholder="pay_..., ORD-1001, name or phone..."
                            class="w-full pl-9 pr-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                            @keyup.enter="loadPayments"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">Method</label>
                    <select
                        v-model="filters.payment_method"
                        class="rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                        @change="loadPayments"
                    >
                        <option value="">All Methods</option>
                        <option value="online">Online (Razorpay)</option>
                        <option value="counter">Pay at Counter</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">Status</label>
                    <select
                        v-model="filters.payment_status"
                        class="rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                        @change="loadPayments"
                    >
                        <option value="">All Statuses</option>
                        <option value="paid">Paid</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">From</label>
                    <input
                        v-model="filters.from"
                        type="date"
                        class="rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                        @change="loadPayments"
                    />
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">To</label>
                    <input
                        v-model="filters.to"
                        type="date"
                        class="rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
                        @change="loadPayments"
                    />
                </div>

                <BaseButton size="sm" @click="loadPayments">Apply</BaseButton>
                <BaseButton size="sm" variant="ghost" @click="resetFilters">Reset</BaseButton>
            </div>

            <!-- Transactions Table -->
            <EmptyState
                v-if="!loading && transactions.length === 0"
                title="No transactions found"
                description="Try adjusting your date range, payment method, or search query."
            />

            <div
                v-else
                class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 shadow-xs overflow-hidden"
            >
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-stone-50 dark:bg-stone-950/60 border-b border-stone-200 dark:border-stone-800 text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <tr>
                                <th class="px-4 py-3.5">Order / Table</th>
                                <th class="px-4 py-3.5">Customer</th>
                                <th class="px-4 py-3.5">Method</th>
                                <th class="px-4 py-3.5">Transaction ID</th>
                                <th class="px-4 py-3.5 text-right">GST (5%)</th>
                                <th class="px-4 py-3.5 text-right">Amount</th>
                                <th class="px-4 py-3.5">Payment</th>
                                <th class="px-4 py-3.5">Date & Time</th>
                                <th class="px-4 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                            <tr
                                v-for="txn in transactions"
                                :key="txn.id"
                                class="hover:bg-stone-50/80 dark:hover:bg-stone-800/40 transition-colors"
                            >
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <p class="font-bold text-stone-900 dark:text-white">{{ txn.order_number }}</p>
                                    <span class="text-[11px] font-semibold text-orange-600 dark:text-amber-400">
                                        Table {{ txn.table_number }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-stone-900 dark:text-stone-100">{{ txn.customer_name }}</p>
                                    <p class="text-xs text-stone-500 dark:text-stone-400">{{ txn.phone }}</p>
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold"
                                        :class="
                                            txn.payment_method === 'online'
                                                ? 'bg-orange-50 text-orange-700 dark:bg-orange-950/50 dark:text-orange-300'
                                                : 'bg-stone-100 text-stone-700 dark:bg-stone-800 dark:text-stone-300'
                                        "
                                    >
                                        <CreditCard v-if="txn.payment_method === 'online'" class="w-3.5 h-3.5" />
                                        <Store v-else class="w-3.5 h-3.5" />
                                        {{ txn.payment_method === 'online' ? 'Razorpay' : 'Counter' }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5">
                                    <div v-if="txn.razorpay_payment_id" class="space-y-0.5">
                                        <div class="flex items-center gap-1.5">
                                            <code class="font-mono text-xs text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/50 px-2 py-0.5 rounded">
                                                {{ txn.razorpay_payment_id }}
                                            </code>
                                            <button
                                                type="button"
                                                class="p-1 text-stone-400 hover:text-orange-600 cursor-pointer"
                                                title="Copy Transaction ID"
                                                @click="copyTxnId(txn.razorpay_payment_id)"
                                            >
                                                <Copy class="w-3.5 h-3.5" />
                                            </button>
                                        </div>
                                        <p v-if="txn.razorpay_order_id" class="text-[10px] font-mono text-stone-400">
                                            {{ txn.razorpay_order_id }}
                                        </p>
                                    </div>
                                    <span v-else class="text-xs text-stone-400 italic">Counter Settlement</span>
                                </td>

                                <td class="px-4 py-3.5 text-right text-xs text-stone-500 dark:text-stone-400 tabular-nums whitespace-nowrap">
                                    {{ formatCurrency(txn.tax) }}
                                </td>

                                <td class="px-4 py-3.5 text-right font-extrabold text-stone-900 dark:text-white tabular-nums whitespace-nowrap">
                                    {{ formatCurrency(txn.total) }}
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <StatusBadge :status="txn.payment_status" />
                                </td>

                                <td class="px-4 py-3.5 text-xs text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                    {{ formatDateTime(txn.created_at) }}
                                </td>

                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <BaseButton
                                            v-if="txn.payment_status === 'pending' && txn.status !== 'rejected'"
                                            size="sm"
                                            variant="success"
                                            :loading="markingId === txn.id"
                                            @click="markAsPaid(txn)"
                                        >
                                            Mark Paid
                                        </BaseButton>
                                        <button
                                            type="button"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-stone-200 dark:border-stone-700 text-xs font-semibold text-stone-700 dark:text-stone-200 hover:border-orange-400 hover:text-orange-600 transition cursor-pointer"
                                            @click="openInvoice(txn)"
                                        >
                                            <FileText class="w-3.5 h-3.5" />
                                            Invoice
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
import {
    Copy,
    CreditCard,
    Download,
    FileText,
    IndianRupee,
    ReceiptIndianRupee,
    Search,
    Store,
} from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import StatCard from '../../components/admin/StatCard.vue';
import StatusBadge from '../../components/common/StatusBadge.vue';
import Skeleton from '../../components/common/Skeleton.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import InvoiceModal from '../../components/common/InvoiceModal.vue';
import { fetchAdminPayments, markAdminOrderPaid } from '../../api/admin';
import { extractErrorMessage } from '../../api/axios';
import { formatCurrency } from '../../utils/formatCurrency';
import { formatDateTime } from '../../utils/formatTime';

const toast = useToast();
const loading = ref(true);
const markingId = ref(null);
const transactions = ref([]);
const invoiceOpen = ref(false);
const invoiceOrder = ref(null);

const summary = reactive({
    total_collected: 0,
    online_collected: 0,
    counter_collected: 0,
    pending_collection: 0,
    total_tax_collected: 0,
    paid_count: 0,
    pending_count: 0,
});

const filters = reactive({
    search: '',
    payment_method: '',
    payment_status: '',
    from: '',
    to: '',
});

async function loadPayments() {
    loading.value = true;
    try {
        const params = {};
        if (filters.search.trim()) params.search = filters.search.trim();
        if (filters.payment_method) params.payment_method = filters.payment_method;
        if (filters.payment_status) params.payment_status = filters.payment_status;
        if (filters.from) params.from = filters.from;
        if (filters.to) params.to = filters.to;

        const { data } = await fetchAdminPayments(params);
        Object.assign(summary, data.summary || {});
        transactions.value = data.transactions || [];
    } catch (err) {
        toast.error(extractErrorMessage(err, 'Failed to load payment report.'));
    } finally {
        loading.value = false;
    }
}

function resetFilters() {
    filters.search = '';
    filters.payment_method = '';
    filters.payment_status = '';
    filters.from = '';
    filters.to = '';
    loadPayments();
}

async function markAsPaid(txn) {
    markingId.value = txn.id;
    try {
        await markAdminOrderPaid(txn.id);
        toast.success(`Marked ${txn.order_number} as Paid`);
        await loadPayments();
    } catch (err) {
        toast.error(extractErrorMessage(err));
    } finally {
        markingId.value = null;
    }
}

function copyTxnId(id) {
    navigator.clipboard?.writeText(id);
    toast.info(`Copied ${id}`);
}

function openInvoice(order) {
    invoiceOrder.value = order;
    invoiceOpen.value = true;
}

function exportCsv() {
    const headers = [
        'Order Number',
        'Table',
        'Customer Name',
        'Phone',
        'Payment Method',
        'Payment Status',
        'Razorpay Payment ID',
        'Razorpay Order ID',
        'Subtotal',
        'GST 5%',
        'Total',
        'Order Status',
        'Created At',
    ];

    const rows = transactions.value.map((t) => [
        t.order_number,
        t.table_number,
        t.customer_name,
        t.phone,
        t.payment_method,
        t.payment_status,
        t.razorpay_payment_id || '',
        t.razorpay_order_id || '',
        t.subtotal,
        t.tax,
        t.total,
        t.status,
        t.created_at,
    ]);

    const csv = [headers, ...rows]
        .map((row) => row.map((v) => `"${String(v ?? '').replace(/"/g, '""')}"`).join(','))
        .join('\n');

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `the-royal-taste-payments-${new Date().toISOString().slice(0, 10)}.csv`;
    link.click();
    URL.revokeObjectURL(url);
}

onMounted(loadPayments);
</script>
