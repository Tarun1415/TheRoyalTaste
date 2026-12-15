<template>
    <div class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 sm:p-6 shadow-sm">
        <!-- Rejected State -->
        <div v-if="order.status === 'rejected'" class="text-center py-4">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-red-100 dark:bg-red-950/60 text-red-600 dark:text-red-400 flex items-center justify-center mb-3">
                <XCircle class="w-8 h-8" />
            </div>
            <h3 class="text-lg font-bold text-stone-900 dark:text-white">Order Could Not Be Accepted</h3>
            <p class="mt-2 text-sm text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-950/40 border border-red-100 dark:border-red-900/50 rounded-xl px-4 py-3">
                <span class="font-semibold">Reason:</span> {{ order.rejection_reason || 'Kitchen is currently unable to fulfill this order.' }}
            </p>
            <p
                v-if="order.payment_method === 'online' && order.payment_status === 'paid'"
                class="mt-3 text-xs text-stone-600 dark:text-stone-300 bg-amber-50 dark:bg-amber-950/40 border border-amber-200/70 dark:border-amber-800/50 rounded-xl px-4 py-2.5"
            >
                Your online payment of <strong>{{ formatCurrency(order.total) }}</strong> will be automatically refunded to your original payment method within 3–5 business days.
            </p>
        </div>

        <!-- Accepted / Active Timeline -->
        <div v-else>
            <!-- Accepted Banner + Live Countdown -->
            <div
                v-if="order.accepted_at && order.estimated_minutes && order.status !== 'served'"
                class="mb-6 rounded-2xl bg-gradient-to-r from-emerald-50 to-amber-50 dark:from-emerald-950/50 dark:to-amber-950/40 border border-emerald-200/80 dark:border-emerald-800/50 p-4"
            >
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-emerald-900 dark:text-emerald-200 flex items-center gap-1.5">
                            Order Accepted ✅
                            <span class="text-emerald-700 dark:text-emerald-300 font-semibold">
                                Estimated time: {{ order.estimated_minutes }} minutes
                            </span>
                        </p>
                        <p class="text-xs text-stone-600 dark:text-stone-400 mt-0.5">
                            Accepted at {{ formatTime(order.accepted_at) }}
                        </p>
                    </div>

                    <div class="text-right">
                        <span class="block text-[10px] uppercase tracking-wider font-semibold text-stone-500 dark:text-stone-400">
                            Prep Countdown
                        </span>
                        <span class="text-xl font-extrabold text-orange-600 dark:text-orange-400 tabular-nums">
                            {{ formattedRemaining }}
                        </span>
                    </div>
                </div>

                <div class="mt-3 h-2 w-full rounded-full bg-white/80 dark:bg-stone-800 overflow-hidden">
                    <div
                        class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-orange-500 transition-all duration-700"
                        :style="{ width: `${progressPercent}%` }"
                    />
                </div>
            </div>

            <!-- 5-Step Progress Timeline -->
            <div class="relative space-y-5">
                <div
                    v-for="(step, idx) in steps"
                    :key="step.key"
                    class="relative flex items-start gap-4"
                >
                    <div
                        v-if="idx < steps.length - 1"
                        class="absolute left-4 top-9 bottom-[-20px] w-0.5 transition-colors duration-300"
                        :class="idx < currentStepIndex ? 'bg-orange-500' : 'bg-stone-200 dark:bg-stone-800'"
                    />

                    <div
                        class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center shrink-0 border-2 transition-all duration-300"
                        :class="stepCircleClass(idx)"
                    >
                        <Check v-if="idx < currentStepIndex || (idx === currentStepIndex && order.status === 'served')" class="w-4 h-4" />
                        <component v-else :is="step.icon" class="w-4 h-4" />
                    </div>

                    <div class="flex-1 pt-0.5">
                        <div class="flex items-center justify-between">
                            <p
                                class="text-sm font-bold"
                                :class="idx <= currentStepIndex ? 'text-stone-900 dark:text-white' : 'text-stone-400 dark:text-stone-500'"
                            >
                                {{ step.title }}
                            </p>
                            <span
                                v-if="idx === currentStepIndex && order.status !== 'served'"
                                class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-orange-100 dark:bg-orange-950/60 text-orange-700 dark:text-orange-300 animate-pulse"
                            >
                                Current
                            </span>
                        </div>
                        <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                            {{ step.subtitle }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, toRef } from 'vue';
import { BellRing, Check, ChefHat, ClipboardCheck, Utensils, XCircle } from 'lucide-vue-next';
import { useCountdown } from '../../composables/useCountdown';
import { formatTime } from '../../utils/formatTime';
import { formatCurrency } from '../../utils/formatCurrency';

const props = defineProps({
    order: { type: Object, required: true },
});

const steps = [
    { key: 'placed', title: 'Placed', subtitle: 'Sent to the kitchen for confirmation', icon: ClipboardCheck },
    { key: 'accepted', title: 'Accepted', subtitle: 'Kitchen confirmed your order', icon: Check },
    { key: 'preparing', title: 'Preparing', subtitle: 'Chef is freshly cooking your dishes', icon: ChefHat },
    { key: 'ready', title: 'Ready', subtitle: 'Plated and ready for table delivery', icon: BellRing },
    { key: 'served', title: 'Served', subtitle: 'Enjoy your meal at The Royal Taste!', icon: Utensils },
];

const currentStepIndex = computed(() => {
    const idx = steps.findIndex((s) => s.key === props.order.status);
    return idx === -1 ? 0 : idx;
});

function stepCircleClass(idx) {
    if (idx < currentStepIndex.value || (idx === currentStepIndex.value && props.order.status === 'served')) {
        return 'bg-orange-600 border-orange-600 text-white shadow-sm';
    }
    if (idx === currentStepIndex.value) {
        return 'bg-orange-50 dark:bg-orange-950/60 border-orange-500 text-orange-600 dark:text-orange-400 ring-4 ring-orange-500/15';
    }
    return 'bg-white dark:bg-stone-900 border-stone-200 dark:border-stone-700 text-stone-300 dark:text-stone-600';
}

const { formattedRemaining, progressPercent } = useCountdown(
    toRef(() => props.order.accepted_at),
    toRef(() => props.order.estimated_minutes)
);
</script>
