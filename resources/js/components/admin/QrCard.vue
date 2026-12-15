<template>
    <div
        class="print-card rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 flex flex-col items-center text-center shadow-sm"
        :class="{ 'opacity-60': !table.is_active }"
    >
        <div class="w-full flex items-center justify-between mb-2 no-print">
            <span
                class="text-[11px] font-bold px-2 py-0.5 rounded-full"
                :class="table.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-stone-600'"
            >
                {{ table.is_active ? 'Active' : 'Inactive' }}
            </span>

            <button
                type="button"
                class="text-xs font-semibold text-stone-500 hover:text-orange-600 cursor-pointer"
                @click="$emit('toggle', table)"
            >
                {{ table.is_active ? 'Disable' : 'Enable' }}
            </button>
        </div>

        <p class="text-[11px] font-bold uppercase tracking-widest text-orange-600 mb-2">
            The Royal Taste
        </p>

        <div class="p-3 rounded-2xl bg-white border border-stone-200 shadow-2xs">
            <img
                v-if="qrDataUrl"
                :src="qrDataUrl"
                :alt="`QR Code for Table ${table.table_number}`"
                class="w-40 h-40 object-contain"
            />
        </div>

        <h3 class="mt-3 text-xl font-extrabold text-stone-900 dark:text-white tracking-tight">
            Table {{ table.table_number }}
        </h3>
        <p class="mt-0.5 text-[11px] text-stone-500 dark:text-stone-400">
            Scan to view menu & order
        </p>

        <div class="mt-4 flex items-center gap-2 w-full no-print">
            <BaseButton size="sm" variant="outline" class="flex-1" @click="downloadPng">
                <Download class="w-3.5 h-3.5" />
                Download PNG
            </BaseButton>
            <a
                :href="menuPath"
                target="_blank"
                class="p-2 rounded-xl border border-stone-200 dark:border-stone-700 text-stone-600 dark:text-stone-300 hover:text-orange-600 transition"
                title="Open table menu link"
            >
                <ExternalLink class="w-4 h-4" />
            </a>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import QRCode from 'qrcode';
import { Download, ExternalLink } from 'lucide-vue-next';
import BaseButton from '../common/BaseButton.vue';

const props = defineProps({
    table: { type: Object, required: true },
});

defineEmits(['toggle']);

const qrDataUrl = ref('');

const menuPath = computed(() => `/menu?table=${props.table.table_number}`);
const fullUrl = computed(() => `${window.location.origin}${menuPath.value}`);

async function generateQr() {
    qrDataUrl.value = await QRCode.toDataURL(fullUrl.value, {
        width: 480,
        margin: 2,
        color: {
            dark: '#1C1917',
            light: '#FFFFFF',
        },
    });
}

function downloadPng() {
    if (!qrDataUrl.value) return;
    const link = document.createElement('a');
    link.href = qrDataUrl.value;
    link.download = `the-royal-taste-table-${props.table.table_number}.png`;
    link.click();
}

onMounted(generateQr);
watch(() => props.table.table_number, generateQr);
</script>
