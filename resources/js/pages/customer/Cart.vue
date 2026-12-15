<template>
    <CustomerLayout>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <RouterLink
                        to="/menu"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-stone-600 dark:text-stone-400 hover:text-orange-600 dark:hover:text-orange-400 transition"
                    >
                        <ArrowLeft class="w-4 h-4" />
                        Back to Menu
                    </RouterLink>
                    <h1 class="mt-1 text-xl sm:text-2xl font-extrabold text-stone-900 dark:text-white">Review & Checkout</h1>
                </div>
                <TableBadge :table-number="tableStore.tableNumber" />
            </div>

            <!-- Empty Cart -->
            <EmptyState
                v-if="cartStore.isEmpty"
                title="Your cart is empty"
                description="Explore our tandoor starters, signature curries, and biryanis to start your order."
            >
                <template #action>
                    <RouterLink to="/menu">
                        <BaseButton>Browse Menu</BaseButton>
                    </RouterLink>
                </template>
            </EmptyState>

            <template v-else>
                <!-- Missing Table Blocker -->
                <div
                    v-if="!tableStore.hasTable"
                    class="rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 p-4 flex items-start gap-3"
                >
                    <QrCode class="w-5 h-5 text-amber-700 dark:text-amber-400 shrink-0 mt-0.5" />
                    <div>
                        <h3 class="text-sm font-bold text-amber-950 dark:text-amber-200">Please scan the QR code on your table</h3>
                        <p class="mt-0.5 text-xs text-amber-800 dark:text-amber-300/80">
                            A valid table number is required before placing your order. Scan the QR code placed on your dining table or select one from the header.
                        </p>
                    </div>
                </div>

                <!-- Desktop Two-Column / Mobile Stacked Checkout -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <!-- Left: Items + Guest Form -->
                    <div class="lg:col-span-7 space-y-5">
                        <!-- Cart Items List -->
                        <section class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 divide-y divide-stone-100 dark:divide-stone-800 shadow-sm overflow-hidden">
                            <div
                                v-for="item in cartStore.items"
                                :key="item.menu_item_id"
                                class="p-4 sm:p-5 space-y-2.5"
                            >
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-2.5 min-w-0">
                                        <span
                                            class="mt-1 w-4 h-4 rounded-sm border flex items-center justify-center shrink-0"
                                            :class="item.is_veg ? 'border-emerald-600' : 'border-red-600'"
                                        >
                                            <span
                                                class="w-2 h-2 rounded-full"
                                                :class="item.is_veg ? 'bg-emerald-600' : 'bg-red-600'"
                                            />
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="text-sm font-bold text-stone-900 dark:text-white truncate">{{ item.name }}</h3>
                                            <p class="text-xs text-stone-500 dark:text-stone-400">{{ formatCurrency(item.price) }} each</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3 shrink-0">
                                        <QuantityStepper
                                            :quantity="item.quantity"
                                            @increment="cartStore.increment(item.menu_item_id)"
                                            @decrement="cartStore.decrement(item.menu_item_id)"
                                        />
                                        <span class="w-16 text-right text-sm font-bold text-stone-900 dark:text-white tabular-nums">
                                            {{ formatCurrency(item.price * item.quantity) }}
                                        </span>
                                    </div>
                                </div>

                                <input
                                    :value="item.instructions"
                                    type="text"
                                    maxlength="255"
                                    placeholder="Cooking instructions (e.g., less spicy, no onions)..."
                                    class="w-full rounded-xl bg-stone-50 dark:bg-stone-800/80 border border-stone-200/80 dark:border-stone-700 px-3 py-2 text-xs text-stone-800 dark:text-stone-200 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-400"
                                    @input="cartStore.updateInstructions(item.menu_item_id, $event.target.value)"
                                />
                            </div>
                        </section>

                        <!-- Guest Details -->
                        <section class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 shadow-sm space-y-4">
                            <h2 class="text-sm font-bold text-stone-900 dark:text-white uppercase tracking-wider">
                                Guest Details
                            </h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1">
                                        Your Name *
                                    </label>
                                    <input
                                        v-model="customerName"
                                        type="text"
                                        required
                                        placeholder="e.g., Aarav Sharma"
                                        class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2.5 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500/40 focus:border-orange-500"
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1">
                                        Phone Number *
                                    </label>
                                    <input
                                        v-model="phone"
                                        type="tel"
                                        required
                                        placeholder="e.g., 9876543210"
                                        class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2.5 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500/40 focus:border-orange-500"
                                    />
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1">
                                    Order Notes (optional)
                                </label>
                                <textarea
                                    v-model="notes"
                                    rows="2"
                                    placeholder="Any allergy note or serving preference..."
                                    class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500/40 focus:border-orange-500"
                                />
                            </div>
                        </section>
                    </div>

                    <!-- Right: Sticky Summary & Payment -->
                    <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-4">
                        <BillSummary
                            :subtotal="cartStore.subtotal"
                            :tax="cartStore.tax"
                            :total="cartStore.total"
                        />

                        <div class="rounded-2xl bg-sky-50 dark:bg-sky-950/40 border border-sky-200/80 dark:border-sky-800/60 px-4 py-3 flex items-center gap-2.5 text-xs text-sky-900 dark:text-sky-200">
                            <CreditCard class="w-4 h-4 text-sky-600 dark:text-sky-400 shrink-0" />
                            <span>Test mode – use test card <strong>4111 1111 1111 1111</strong></span>
                        </div>

                        <div class="space-y-3 pb-6 lg:pb-0">
                            <BaseButton
                                size="lg"
                                class="w-full"
                                :loading="submittingOnline || razorpayProcessing"
                                :disabled="!tableStore.hasTable || submittingCounter"
                                @click="handleOnlinePayment"
                            >
                                <CreditCard class="w-4 h-4" />
                                Pay Online · {{ formatCurrency(cartStore.total) }}
                            </BaseButton>

                            <BaseButton
                                size="lg"
                                variant="secondary"
                                class="w-full"
                                :loading="submittingCounter"
                                :disabled="!tableStore.hasTable || submittingOnline || razorpayProcessing"
                                @click="handleCounterOrder"
                            >
                                <Store class="w-4 h-4" />
                                Pay at Counter
                            </BaseButton>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </CustomerLayout>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { ArrowLeft, CreditCard, QrCode, Store } from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import CustomerLayout from '../../layouts/CustomerLayout.vue';
import TableBadge from '../../components/customer/TableBadge.vue';
import QuantityStepper from '../../components/customer/QuantityStepper.vue';
import BillSummary from '../../components/customer/BillSummary.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import { useTableStore } from '../../stores/table';
import { useCartStore } from '../../stores/cart';
import { useOrdersStore } from '../../stores/orders';
import { createCounterOrder } from '../../api/orders';
import { createRazorpayOrder, verifyRazorpayPayment } from '../../api/payment';
import { extractErrorMessage } from '../../api/axios';
import { useRazorpay } from '../../composables/useRazorpay';
import { formatCurrency } from '../../utils/formatCurrency';

const router = useRouter();
const toast = useToast();
const tableStore = useTableStore();
const cartStore = useCartStore();
const ordersStore = useOrdersStore();
const { processing: razorpayProcessing, openCheckout } = useRazorpay();

const customerName = ref(localStorage.getItem('trt_guest_name') || '');
const phone = ref(localStorage.getItem('trt_guest_phone') || '');
const notes = ref('');
const submittingCounter = ref(false);
const submittingOnline = ref(false);

function buildPayload() {
    localStorage.setItem('trt_guest_name', customerName.value.trim());
    localStorage.setItem('trt_guest_phone', phone.value.trim());

    return {
        table_number: tableStore.tableNumber,
        customer_name: customerName.value.trim(),
        phone: phone.value.trim(),
        notes: notes.value.trim() || null,
        items: cartStore.items.map((i) => ({
            menu_item_id: i.menu_item_id,
            quantity: i.quantity,
            instructions: i.instructions?.trim() || null,
        })),
    };
}

function validateForm() {
    if (!tableStore.hasTable) {
        toast.error('Please scan the QR code on your table first.');
        return false;
    }
    if (customerName.value.trim().length < 2) {
        toast.warning('Please enter your name.');
        return false;
    }
    if (!/^[0-9+\-\s]{8,16}$/.test(phone.value.trim())) {
        toast.warning('Please enter a valid phone number (8–16 digits).');
        return false;
    }
    return true;
}

async function handleCounterOrder() {
    if (!validateForm()) return;

    submittingCounter.value = true;
    try {
        const { data } = await createCounterOrder(buildPayload());
        ordersStore.setOrder(data.order);
        cartStore.clearCart();
        toast.success('Order sent to the kitchen!');
        router.push(`/order/${data.order.id}`);
    } catch (err) {
        toast.error(extractErrorMessage(err));
    } finally {
        submittingCounter.value = false;
    }
}

async function handleOnlinePayment() {
    if (!validateForm()) return;

    const payload = buildPayload();
    submittingOnline.value = true;

    try {
        const { data } = await createRazorpayOrder(payload);
        submittingOnline.value = false;

        await openCheckout({
            key: data.key,
            amount: data.amount,
            currency: data.currency,
            razorpayOrderId: data.razorpay_order_id,
            customerName: payload.customer_name,
            phone: payload.phone,
            tableNumber: payload.table_number,
            onSuccess: async (rzpResponse) => {
                try {
                    const verifyRes = await verifyRazorpayPayment({
                        razorpay_order_id: rzpResponse.razorpay_order_id,
                        razorpay_payment_id: rzpResponse.razorpay_payment_id,
                        razorpay_signature: rzpResponse.razorpay_signature,
                        ...payload,
                    });
                    ordersStore.setOrder(verifyRes.data.order);
                    cartStore.clearCart();
                    toast.success('Payment verified! Your order is placed.');
                    router.push(`/order/${verifyRes.data.order.id}`);
                } catch (err) {
                    toast.error(extractErrorMessage(err, 'Payment verification failed.'));
                }
            },
            onDismiss: () => {
                toast.info('Payment cancelled.');
            },
            onError: (msg) => {
                toast.error(msg);
            },
        });
    } catch (err) {
        submittingOnline.value = false;
        toast.error(extractErrorMessage(err, 'Failed to initiate payment.'));
    }
}
</script>
