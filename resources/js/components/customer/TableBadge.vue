<template>
    <button
        type="button"
        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold shadow-xs transition cursor-pointer"
        :class="
            tableNumber
                ? 'bg-stone-900 dark:bg-orange-600/20 text-amber-300 border border-stone-800 dark:border-orange-500/40 hover:bg-stone-800 dark:hover:bg-orange-600/30'
                : 'bg-amber-100 dark:bg-amber-950/60 text-amber-900 dark:text-amber-300 border border-amber-300/80 dark:border-amber-700/60 hover:bg-amber-200/80 dark:hover:bg-amber-900/60'
        "
        @click="$emit('click')"
    >
        <MapPin v-if="tableNumber" class="w-3.5 h-3.5 text-orange-400" />
        <QrCode v-else class="w-3.5 h-3.5 text-amber-700" />
        <span>{{ tableNumber ? `Table ${tableNumber}` : 'Select Table / Scan QR' }}</span>
        <ChevronDown v-if="interactive" class="w-3 h-3 opacity-70" />
    </button>
</template>

<script setup>
import { ChevronDown, MapPin, QrCode } from 'lucide-vue-next';

defineProps({
    tableNumber: { type: Number, default: null },
    interactive: { type: Boolean, default: false },
});

defineEmits(['click']);
</script>
