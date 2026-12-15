<template>
    <div class="flex flex-col rounded-2xl bg-stone-100/80 dark:bg-stone-900/60 border border-stone-200/80 dark:border-stone-800 min-h-[420px]">
        <div class="px-4 py-3 border-b border-stone-200/80 dark:border-stone-800 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full" :class="dotColor" />
                <h3 class="text-sm font-bold text-stone-900 dark:text-stone-100">{{ title }}</h3>
            </div>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-white dark:bg-stone-800 text-stone-700 dark:text-stone-300 shadow-2xs tabular-nums">
                {{ orders.length }}
            </span>
        </div>

        <div class="p-3 space-y-3 flex-1 overflow-y-auto max-h-[70vh]">
            <OrderCard
                v-for="order in orders"
                :key="order.id"
                :order="order"
                :busy="busyOrderId === order.id"
                @accept="$emit('accept', $event)"
                @reject="$emit('reject', $event)"
                @status="$emit('status', $event)"
                @invoice="$emit('invoice', $event)"
            />

            <div
                v-if="orders.length === 0"
                class="py-10 text-center text-xs text-stone-400 dark:text-stone-500"
            >
                No orders in {{ title.toLowerCase() }}
            </div>
        </div>
    </div>
</template>

<script setup>
import OrderCard from './OrderCard.vue';

defineProps({
    title: { type: String, required: true },
    dotColor: { type: String, default: 'bg-orange-500' },
    orders: { type: Array, required: true },
    busyOrderId: { type: Number, default: null },
});

defineEmits(['accept', 'reject', 'status', 'invoice']);
</script>
