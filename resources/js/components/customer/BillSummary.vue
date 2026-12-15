<template>
    <div class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 shadow-sm">
        <h3 class="text-sm font-bold text-stone-900 dark:text-white uppercase tracking-wider mb-3">
            Bill Summary
        </h3>
        <div class="space-y-2.5 text-sm">
            <div class="flex items-center justify-between text-stone-600 dark:text-stone-400">
                <span>Item Subtotal</span>
                <span class="font-medium text-stone-900 dark:text-stone-100 tabular-nums">{{ formatCurrency(subtotal) }}</span>
            </div>
            <div class="flex items-center justify-between text-stone-600 dark:text-stone-400">
                <span>GST (5%)</span>
                <span class="font-medium text-stone-900 dark:text-stone-100 tabular-nums">{{ formatCurrency(tax) }}</span>
            </div>
            <div class="pt-3 border-t border-dashed border-stone-200 dark:border-stone-700 flex items-center justify-between">
                <span class="text-base font-bold text-stone-900 dark:text-white">Grand Total</span>
                <span class="text-lg font-extrabold text-orange-600 dark:text-orange-400 tabular-nums">{{ formatCurrency(total) }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { formatCurrency } from '../../utils/formatCurrency';

defineProps({
    subtotal: { type: Number, required: true },
    tax: { type: Number, required: true },
    total: { type: Number, required: true },
});
</script>
