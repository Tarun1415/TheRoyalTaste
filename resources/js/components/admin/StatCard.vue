<template>
    <div class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                    {{ title }}
                </p>
                <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-stone-900 dark:text-white tabular-nums">
                    {{ value }}
                </p>
                <p v-if="subtitle" class="mt-1 text-xs text-stone-500 dark:text-stone-400">
                    {{ subtitle }}
                </p>
            </div>
            <div
                class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0"
                :class="iconBgClass"
            >
                <slot name="icon" />
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    title: { type: String, required: true },
    value: { type: [String, Number], required: true },
    subtitle: { type: String, default: '' },
    iconBgClass: {
        type: String,
        default: 'bg-orange-100 text-orange-600 dark:bg-orange-950/60 dark:text-orange-400',
    },
});
</script>
