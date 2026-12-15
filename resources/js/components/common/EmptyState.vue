<template>
    <div class="flex flex-col items-center justify-center text-center py-12 px-6 rounded-2xl border border-dashed border-stone-200 dark:border-stone-800 bg-white/70 dark:bg-stone-900/50">
        <div class="w-14 h-14 rounded-2xl bg-orange-50 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 flex items-center justify-center mb-4">
            <slot name="icon">
                <UtensilsCrossed class="w-7 h-7" />
            </slot>
        </div>
        <h3 class="text-lg font-bold text-stone-900 dark:text-stone-100">{{ title }}</h3>
        <p v-if="description" class="mt-1.5 text-sm text-stone-500 dark:text-stone-400 max-w-sm">
            {{ description }}
        </p>
        <div v-if="$slots.action" class="mt-5">
            <slot name="action" />
        </div>
    </div>
</template>

<script setup>
import { UtensilsCrossed } from 'lucide-vue-next';

defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
});
</script>
