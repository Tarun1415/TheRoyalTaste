<template>
    <span
        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold tracking-wide"
        :class="badgeClass"
    >
        <span class="w-1.5 h-1.5 rounded-full" :class="dotClass" />
        {{ label }}
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: { type: String, required: true },
});

const meta = computed(() => {
    switch (props.status) {
        case 'placed':
            return {
                label: 'New Order',
                badge: 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300',
                dot: 'bg-amber-500 animate-pulse',
            };
        case 'accepted':
            return {
                label: 'Accepted',
                badge: 'bg-sky-100 text-sky-800 dark:bg-sky-950/60 dark:text-sky-300',
                dot: 'bg-sky-500',
            };
        case 'preparing':
            return {
                label: 'Preparing',
                badge: 'bg-orange-100 text-orange-800 dark:bg-orange-950/60 dark:text-orange-300',
                dot: 'bg-orange-500 animate-pulse',
            };
        case 'ready':
            return {
                label: 'Ready',
                badge: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
                dot: 'bg-emerald-500',
            };
        case 'served':
            return {
                label: 'Served',
                badge: 'bg-stone-200 text-stone-700 dark:bg-stone-800 dark:text-stone-300',
                dot: 'bg-stone-500',
            };
        case 'rejected':
            return {
                label: 'Rejected',
                badge: 'bg-red-100 text-red-800 dark:bg-red-950/60 dark:text-red-300',
                dot: 'bg-red-500',
            };
        case 'paid':
            return {
                label: 'Paid',
                badge: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
                dot: 'bg-emerald-500',
            };
        case 'pending':
            return {
                label: 'Pay at Counter',
                badge: 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300',
                dot: 'bg-amber-500',
            };
        case 'failed':
            return {
                label: 'Payment Failed',
                badge: 'bg-red-100 text-red-800 dark:bg-red-950/60 dark:text-red-300',
                dot: 'bg-red-500',
            };
        default:
            return {
                label: props.status,
                badge: 'bg-stone-100 text-stone-700 dark:bg-stone-800 dark:text-stone-300',
                dot: 'bg-stone-400',
            };
    }
});

const label = computed(() => meta.value.label);
const badgeClass = computed(() => meta.value.badge);
const dotClass = computed(() => meta.value.dot);
</script>
