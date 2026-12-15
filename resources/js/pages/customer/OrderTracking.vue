<template>
    <CustomerLayout>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- Loading -->
            <div v-if="ordersStore.loadingOrder && !order" class="space-y-4">
                <Skeleton custom-class="h-24 w-full" rounded="2xl" />
                <Skeleton custom-class="h-72 w-full" rounded="2xl" />
                <Skeleton custom-class="h-44 w-full" rounded="2xl" />
            </div>

            <!-- Error -->
            <EmptyState
                v-else-if="ordersStore.orderError && !order"
                title="Order not found"
                :description="ordersStore.orderError"
            >
                <template #action>
                    <RouterLink to="/menu">
                        <BaseButton>Back to Menu</BaseButton>
                    </RouterLink>
                </template>
            </EmptyState>

            <!-- Order Details -->
            <template v-else-if="order">
                <!-- Summary Header Card -->
                <section class="rounded-2xl bg-[#1C1917] text-white p-5 sm:p-6 shadow-lg">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-orange-500/20 text-amber-300 text-xs font-bold border border-orange-500/30">
                                    Table {{ order.table_number }}
                                </span>
                                <StatusBadge :status="order.payment_status" />
                            </div>
                            <h1 class="mt-2.5 text-xl sm:text-2xl font-extrabold tracking-tight">
                                Order {{ order.order_number }}
                            </h1>
                            <p class="text-xs text-stone-400 mt-0.5">
                                Placed at {{ formatTime(order.created_at) }} · {{ order.customer_name }}
                            </p>
                        </div>

                        <div class="text-right flex flex-col items-end gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold"
                                :class="
                                    mode === 'realtime'
                                        ? 'bg-emerald-500/20 text-emerald-300'
                                        : 'bg-stone-800 text-stone-300'
                                "
                            >
                                <span
                                    class="w-1.5 h-1.5 rounded-full"
                                    :class="mode === 'realtime' ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400'"
                                />
                                {{ mode === 'realtime' ? 'Live Updates' : 'Auto-refreshing' }}
                            </span>
                            <p class="text-lg font-extrabold text-amber-300 tabular-nums">
                                {{ formatCurrency(order.total) }}
                            </p>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 hover:from-orange-500 hover:to-amber-400 text-white text-xs font-bold shadow-md shadow-orange-600/25 transition cursor-pointer"
                                @click="downloadOrderInvoicePdf(order)"
                            >
                                <Download class="w-3.5 h-3.5" />
                                Download Invoice
                            </button>
                        </div>
                    </div>
                </section>

                <!-- Desktop Two-Column / Mobile Stacked Tracking -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <div class="lg:col-span-7">
                        <OrderTimeline :order="order" />
                    </div>

                    <div class="lg:col-span-5 space-y-5">
                        <!-- Ordered Items -->
                        <section class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 shadow-sm">
                            <h3 class="text-sm font-bold text-stone-900 dark:text-white uppercase tracking-wider mb-3">
                                Your Items
                            </h3>
                            <ul class="divide-y divide-stone-100 dark:divide-stone-800">
                                <li
                                    v-for="item in order.items"
                                    :key="item.id"
                                    class="py-2.5 flex items-start justify-between gap-3 text-sm"
                                >
                                    <div>
                                        <p class="font-semibold text-stone-900 dark:text-stone-100">
                                            {{ item.quantity }}× {{ item.name }}
                                        </p>
                                        <p v-if="item.instructions" class="text-xs text-orange-600 dark:text-orange-400 italic mt-0.5">
                                            Note: {{ item.instructions }}
                                        </p>
                                    </div>
                                    <span class="font-semibold text-stone-800 dark:text-stone-200 tabular-nums">
                                        {{ formatCurrency(item.line_total) }}
                                    </span>
                                </li>
                            </ul>
                        </section>

                        <!-- Bill Summary -->
                        <BillSummary
                            :subtotal="order.subtotal"
                            :tax="order.tax"
                            :total="order.total"
                        />

                        <!-- Transaction Reference (if paid online) -->
                        <div
                            v-if="order.razorpay_payment_id"
                            class="rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/80 dark:border-emerald-800/60 px-4 py-3 text-xs flex items-center justify-between gap-2"
                        >
                            <span class="text-emerald-800 dark:text-emerald-300 font-semibold">Transaction ID</span>
                            <code class="font-mono text-emerald-900 dark:text-emerald-200 font-bold">{{ order.razorpay_payment_id }}</code>
                        </div>

                        <!-- Invoice & Order More Actions -->
                        <div class="pb-6 lg:pb-0 flex flex-wrap items-center gap-2.5">
                            <BaseButton
                                class="flex-1 sm:flex-none"
                                @click="downloadOrderInvoicePdf(order)"
                            >
                                <Download class="w-4 h-4" />
                                Download Invoice
                            </BaseButton>

                            <BaseButton
                                variant="outline"
                                @click="invoiceModalOpen = true"
                            >
                                <FileText class="w-4 h-4" />
                                View Bill
                            </BaseButton>

                            <RouterLink :to="`/menu?table=${order.table_number}`" class="w-full sm:w-auto">
                                <BaseButton variant="secondary" class="w-full sm:w-auto">
                                    <Utensils class="w-4 h-4" />
                                    Order More
                                </BaseButton>
                            </RouterLink>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <InvoiceModal v-model="invoiceModalOpen" :order="order" />
    </CustomerLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { Download, FileText, Utensils } from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import CustomerLayout from '../../layouts/CustomerLayout.vue';
import OrderTimeline from '../../components/customer/OrderTimeline.vue';
import BillSummary from '../../components/customer/BillSummary.vue';
import StatusBadge from '../../components/common/StatusBadge.vue';
import Skeleton from '../../components/common/Skeleton.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import InvoiceModal from '../../components/common/InvoiceModal.vue';
import { useOrdersStore } from '../../stores/orders';
import { useRealtime } from '../../composables/useRealtime';
import { formatCurrency } from '../../utils/formatCurrency';
import { formatTime } from '../../utils/formatTime';
import { downloadOrderInvoicePdf } from '../../utils/invoice';

const route = useRoute();
const toast = useToast();
const ordersStore = useOrdersStore();

const invoiceModalOpen = ref(false);
const orderId = computed(() => route.params.id);
const order = computed(() => ordersStore.currentOrder);

onMounted(() => {
    ordersStore.loadOrder(orderId.value);
});

const { mode } = useRealtime({
    channel: `order.${route.params.id}`,
    isPrivate: false,
    events: {
        OrderStatusUpdated: (payload) => {
            if (payload?.order) {
                ordersStore.setOrder(payload.order);
                toast.info(`Order update: ${payload.order.status_label}`);
            }
        },
    },
    onPoll: () => {
        if (order.value && ['served', 'rejected'].includes(order.value.status)) {
            return;
        }
        ordersStore.loadOrder(orderId.value, { silent: true });
    },
    intervalMs: 5000,
});
</script>
