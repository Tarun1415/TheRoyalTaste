<template>
    <div class="space-y-6">
        <div class="no-print flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                Dining Tables & Printable QR Cards ({{ tables.length }} tables)
            </p>
            <BaseButton size="sm" variant="secondary" @click="printAll">
                <Printer class="w-4 h-4" />
                Print All (A4)
            </BaseButton>
        </div>
            <!-- Table Generator Bar -->
            <div class="no-print rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/80 dark:border-stone-800 p-5 shadow-sm flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-stone-900 dark:text-white">
                        Generate Dining Table QR Codes
                    </h2>
                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                        Enter total tables in your restaurant. Each QR directs guests to <code class="px-1.5 py-0.5 rounded bg-stone-100 dark:bg-stone-800 font-mono">/menu?table=N</code>.
                    </p>
                </div>

                <form class="flex items-center gap-2.5" @submit.prevent="generateTables">
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-500 dark:text-stone-400 mb-1">
                            Number of Tables
                        </label>
                        <input
                            v-model.number="tableCount"
                            type="number"
                            min="1"
                            max="200"
                            required
                            class="w-32 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3.5 py-2 text-sm font-bold text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                        />
                    </div>
                    <BaseButton type="submit" class="mt-5" :loading="creating">
                        Create / Sync Tables
                    </BaseButton>
                </form>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <Skeleton v-for="n in 8" :key="n" custom-class="h-72 w-full" rounded="2xl" />
            </div>

            <!-- Empty -->
            <EmptyState
                v-else-if="tables.length === 0"
                title="No tables configured"
                description="Enter the number of tables above to create table records and printable QR codes."
            />

            <!-- Print Heading (only visible on print) -->
            <div class="hidden print:block text-center mb-4">
                <h1 class="text-2xl font-extrabold">The Royal Taste — Table QR Codes</h1>
                <p class="text-xs text-stone-500">Scan the QR code on your table to browse the menu & place your order</p>
            </div>

            <!-- QR Cards Grid -->
            <div v-if="tables.length > 0" class="print-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <QrCard
                    v-for="table in tables"
                    :key="table.id"
                    :table="table"
                    @toggle="toggleTable"
                />
            </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { Printer } from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import QrCard from '../../components/admin/QrCard.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import Skeleton from '../../components/common/Skeleton.vue';
import EmptyState from '../../components/common/EmptyState.vue';
import { createAdminTables, fetchAdminTables, updateAdminTable } from '../../api/admin';
import { extractErrorMessage } from '../../api/axios';

const toast = useToast();
const tables = ref([]);
const loading = ref(true);
const creating = ref(false);
const tableCount = ref(10);

async function loadTables() {
    loading.value = true;
    try {
        const { data } = await fetchAdminTables();
        tables.value = data.tables || [];
        if (tables.value.length > 0) {
            tableCount.value = tables.value.length;
        }
    } catch (err) {
        toast.error(extractErrorMessage(err));
    } finally {
        loading.value = false;
    }
}

onMounted(loadTables);

async function generateTables() {
    creating.value = true;
    try {
        const { data } = await createAdminTables({ count: tableCount.value });
        tables.value = data.tables || [];
        toast.success(`Tables 1–${tableCount.value} ready!`);
    } catch (err) {
        toast.error(extractErrorMessage(err));
    } finally {
        creating.value = false;
    }
}

async function toggleTable(table) {
    try {
        const { data } = await updateAdminTable(table.id, { is_active: !table.is_active });
        const idx = tables.value.findIndex((t) => t.id === table.id);
        if (idx !== -1) tables.value[idx] = data.table;
        toast.info(`Table ${table.table_number} ${data.table.is_active ? 'enabled' : 'disabled'}`);
    } catch (err) {
        toast.error(extractErrorMessage(err));
    }
}

function printAll() {
    window.print();
}
</script>
