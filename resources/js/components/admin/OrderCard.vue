<template>
    <div class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-4 shadow-sm hover:shadow-md transition-all">
        <!-- Header: BIG Table Badge + Order Info -->
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <div class="px-3 py-1.5 rounded-xl bg-stone-900 dark:bg-orange-600 text-amber-300 dark:text-white font-heading font-extrabold text-sm tracking-wide shadow-sm">
                    TABLE {{ order.table_number }}
                </div>
                <div>
                    <p class="text-xs font-bold text-stone-900 dark:text-stone-100">
                        {{ order.order_number }}
                    </p>
                    <p class="text-[11px] text-stone-500 dark:text-stone-400">
                        {{ formatTime(order.created_at) }} · {{ timeAgo(order.created_at) }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-1.5">
                <StatusBadge :status="order.payment_status" />
                <button
                    type="button"
                    class="p-1.5 rounded-lg border border-stone-200 dark:border-stone-700 text-stone-500 hover:text-orange-600 hover:border-orange-300 transition cursor-pointer"
                    title="View / Download Invoice"
                    @click="$emit('invoice', order)"
                >
                    <FileText class="w-3.5 h-3.5" />
                </button>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="mt-3 pt-3 border-t border-stone-100 dark:border-stone-800 flex items-center justify-between text-xs">
            <div class="font-semibold text-stone-800 dark:text-stone-200 truncate">
                {{ order.customer_name }}
            </div>
            <a
                :href="`tel:${order.phone}`"
                class="inline-flex items-center gap-1 text-stone-500 dark:text-stone-400 hover:text-orange-600"
            >
                <Phone class="w-3 h-3" />
                {{ order.phone }}
            </a>
        </div>

        <!-- Items List -->
        <ul class="mt-3 space-y-1.5 text-xs">
            <li
                v-for="item in order.items"
                :key="item.id"
                class="rounded-lg bg-stone-50 dark:bg-stone-950/60 px-2.5 py-1.5"
            >
                <div class="flex items-center justify-between gap-2">
                    <span class="font-semibold text-stone-800 dark:text-stone-200">
                        {{ item.quantity }}× {{ item.name }}
                    </span>
                    <span class="text-stone-500 dark:text-stone-400 tabular-nums">
                        {{ formatCurrency(item.line_total) }}
                    </span>
                </div>
                <p v-if="item.instructions" class="mt-0.5 text-[11px] text-orange-600 dark:text-orange-400 italic">
                    Note: {{ item.instructions }}
                </p>
            </li>
        </ul>

        <!-- Order-level notes -->
        <p
            v-if="order.notes"
            class="mt-2.5 text-[11px] text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 rounded-lg px-2.5 py-1.5"
        >
            Kitchen Note: {{ order.notes }}
        </p>

        <!-- Estimated Time / Rejection Info -->
        <div
            v-if="order.estimated_minutes && ['accepted', 'preparing', 'ready'].includes(order.status)"
            class="mt-2.5 flex items-center gap-1.5 text-[11px] font-semibold text-sky-700 dark:text-sky-300"
        >
            <Clock class="w-3.5 h-3.5" />
            Est. {{ order.estimated_minutes }} min (Accepted {{ formatTime(order.accepted_at) }})
        </div>

        <p
            v-if="order.status === 'rejected' && order.rejection_reason"
            class="mt-2.5 text-[11px] text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-950/40 rounded-lg px-2.5 py-1.5"
        >
            Rejected: {{ order.rejection_reason }}
        </p>

        <!-- Footer: Total + Action Buttons -->
        <div class="mt-3.5 pt-3 border-t border-stone-100 dark:border-stone-800 flex items-center justify-between gap-2">
            <div>
                <span class="text-[10px] uppercase tracking-wider text-stone-400 block">
                    {{ order.payment_method === 'online' ? 'Online' : 'Counter' }}
                </span>
                <span class="text-sm font-extrabold text-stone-900 dark:text-white tabular-nums">
                    {{ formatCurrency(order.total) }}
                </span>
            </div>

            <div class="flex items-center gap-1.5 flex-wrap justify-end">
                <template v-if="order.status === 'placed'">
                    <BaseButton size="sm" variant="danger" @click="$emit('reject', order)">
                        Reject
                    </BaseButton>
                    <BaseButton size="sm" variant="success" @click="$emit('accept', order)">
                        Accept
                    </BaseButton>
                </template>

                <template v-else-if="order.status === 'accepted'">
                    <BaseButton size="sm" variant="outline" @click="$emit('reject', order)">
                        Reject
                    </BaseButton>
                    <BaseButton
                        size="sm"
                        :loading="busy"
                        @click="$emit('status', { order, status: 'preparing' })"
                    >
                        Start Preparing
                    </BaseButton>
                </template>

                <template v-else-if="order.status === 'preparing'">
                    <BaseButton
                        size="sm"
                        variant="success"
                        :loading="busy"
                        @click="$emit('status', { order, status: 'ready' })"
                    >
                        Mark Ready
                    </BaseButton>
                </template>

                <template v-else-if="order.status === 'ready'">
                    <BaseButton
                        size="sm"
                        variant="secondary"
                        :loading="busy"
                        @click="$emit('status', { order, status: 'served' })"
                    >
                        Mark Served
                    </BaseButton>
                </template>

                <StatusBadge v-else :status="order.status" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { Clock, FileText, Phone } from 'lucide-vue-next';
import BaseButton from '../common/BaseButton.vue';
import StatusBadge from '../common/StatusBadge.vue';
import { formatCurrency } from '../../utils/formatCurrency';
import { formatTime, timeAgo } from '../../utils/formatTime';

defineProps({
    order: { type: Object, required: true },
    busy: { type: Boolean, default: false },
});

defineEmits(['accept', 'reject', 'status', 'invoice']);
</script>
