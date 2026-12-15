<template>
    <BaseModal
        :model-value="modelValue"
        title="Tax Invoice Preview"
        size="lg"
        @update:model-value="$emit('update:modelValue', $event)"
    >
        <div v-if="order" class="space-y-5 text-sm">
            <!-- Invoice Header -->
            <div class="rounded-2xl bg-[#1C1917] text-white p-5 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-400">The Royal Taste</p>
                    <h3 class="text-lg font-extrabold mt-0.5">Tax Invoice · INV-{{ order.order_number }}</h3>
                    <p class="text-[11px] text-stone-400 mt-1">
                        GSTIN: 07AABCT1234F1Z5 · FSSAI: 13324001001234
                    </p>
                </div>
                <div class="text-right text-xs">
                    <p class="font-bold text-amber-300">Table {{ order.table_number }}</p>
                    <p class="text-stone-300 mt-0.5">{{ formatDateTime(order.created_at) }}</p>
                    <div class="mt-1.5">
                        <StatusBadge :status="order.payment_status" />
                    </div>
                </div>
            </div>

            <!-- Guest & Transaction Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-2xl bg-stone-50 dark:bg-stone-800/60 border border-stone-200/80 dark:border-stone-800 p-4 text-xs">
                <div class="space-y-1">
                    <p class="font-bold uppercase tracking-wider text-stone-400 text-[10px]">Guest Info</p>
                    <p class="font-bold text-stone-900 dark:text-white text-sm">{{ order.customer_name }}</p>
                    <p class="text-stone-600 dark:text-stone-300">Phone: {{ order.phone }}</p>
                </div>
                <div class="space-y-1">
                    <p class="font-bold uppercase tracking-wider text-stone-400 text-[10px]">Payment & Transaction</p>
                    <p class="font-semibold text-stone-900 dark:text-white">
                        {{ order.payment_method === 'online' ? 'Online (Razorpay)' : 'Pay at Counter' }}
                    </p>
                    <p v-if="order.razorpay_payment_id" class="font-mono text-[11px] text-emerald-700 dark:text-emerald-300 break-all">
                        Txn ID: {{ order.razorpay_payment_id }}
                    </p>
                    <p v-else class="text-stone-500 dark:text-stone-400">
                        {{ order.payment_status === 'paid' ? 'Settled at Counter' : 'Pending Counter Payment' }}
                    </p>
                </div>
            </div>

            <!-- Line Items Table -->
            <div class="rounded-2xl border border-stone-200 dark:border-stone-800 overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-stone-100 dark:bg-stone-800 text-stone-600 dark:text-stone-300 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="px-4 py-2.5">Dish</th>
                            <th class="px-3 py-2.5 text-center">Qty</th>
                            <th class="px-3 py-2.5 text-right">Rate</th>
                            <th class="px-4 py-2.5 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                        <tr v-for="item in order.items" :key="item.id">
                            <td class="px-4 py-2.5">
                                <p class="font-semibold text-stone-900 dark:text-white">{{ item.name }}</p>
                                <p v-if="item.instructions" class="text-[11px] text-orange-600 dark:text-orange-400 italic">
                                    {{ item.instructions }}
                                </p>
                            </td>
                            <td class="px-3 py-2.5 text-center tabular-nums">{{ item.quantity }}</td>
                            <td class="px-3 py-2.5 text-right tabular-nums">{{ formatCurrency(item.price) }}</td>
                            <td class="px-4 py-2.5 text-right font-bold text-stone-900 dark:text-white tabular-nums">
                                {{ formatCurrency(item.line_total ?? item.price * item.quantity) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- GST Totals -->
            <div class="flex justify-end">
                <div class="w-full sm:w-72 rounded-2xl bg-stone-50 dark:bg-stone-800/60 border border-stone-200 dark:border-stone-800 p-4 space-y-2 text-xs">
                    <div class="flex justify-between text-stone-600 dark:text-stone-300">
                        <span>Subtotal</span>
                        <span class="tabular-nums">{{ formatCurrency(order.subtotal) }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600 dark:text-stone-300">
                        <span>CGST (2.5%)</span>
                        <span class="tabular-nums">{{ formatCurrency(Number(order.tax) / 2) }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600 dark:text-stone-300">
                        <span>SGST (2.5%)</span>
                        <span class="tabular-nums">{{ formatCurrency(Number(order.tax) / 2) }}</span>
                    </div>
                    <div class="pt-2 border-t border-dashed border-stone-300 dark:border-stone-700 flex justify-between text-sm font-extrabold text-stone-900 dark:text-white">
                        <span>Grand Total</span>
                        <span class="text-orange-600 dark:text-orange-400 tabular-nums">{{ formatCurrency(order.total) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <template #footer>
            <BaseButton variant="ghost" @click="$emit('update:modelValue', false)">Close</BaseButton>
            <BaseButton @click="downloadPdf">
                <Download class="w-4 h-4" />
                Download PDF Invoice
            </BaseButton>
        </template>
    </BaseModal>
</template>

<script setup>
import { Download } from 'lucide-vue-next';
import BaseModal from './BaseModal.vue';
import BaseButton from './BaseButton.vue';
import StatusBadge from './StatusBadge.vue';
import { formatCurrency } from '../../utils/formatCurrency';
import { formatDateTime } from '../../utils/formatTime';
import { downloadOrderInvoicePdf } from '../../utils/invoice';

const props = defineProps({
    modelValue: { type: Boolean, default: false },
    order: { type: Object, default: null },
});

defineEmits(['update:modelValue']);

function downloadPdf() {
    if (props.order) {
        downloadOrderInvoicePdf(props.order);
    }
}
</script>
