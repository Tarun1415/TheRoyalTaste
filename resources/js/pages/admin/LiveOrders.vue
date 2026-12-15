<template>
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold"
                    :class="
                        mode === 'realtime'
                            ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300'
                            : 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300'
                    "
                >
                    <span
                        class="w-2 h-2 rounded-full"
                        :class="mode === 'realtime' ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500'"
                    />
                    {{ mode === 'realtime' ? 'WebSocket Live' : 'Auto-refresh (5s)' }}
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    class="p-2.5 rounded-xl border border-stone-200 dark:border-stone-700 bg-white dark:bg-stone-800 text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-stone-700 transition cursor-pointer"
                    :title="soundEnabled ? 'Mute new order sound' : 'Enable new order sound'"
                    @click="soundEnabled = !soundEnabled"
                >
                    <Volume2 v-if="soundEnabled" class="w-4 h-4 text-orange-600" />
                    <VolumeX v-else class="w-4 h-4 text-stone-400" />
                </button>

                <BaseButton size="sm" variant="outline" @click="refreshOrders">
                    <RefreshCw class="w-3.5 h-3.5" :class="{ 'animate-spin': ordersStore.loadingAdminOrders }" />
                    Refresh
                </BaseButton>
            </div>
        </div>

        <!-- Kanban Grid -->
        <div v-if="ordersStore.loadingAdminOrders && ordersStore.adminOrders.length === 0" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            <Skeleton v-for="n in 5" :key="n" custom-class="h-[460px] w-full" rounded="2xl" />
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4 items-start">
            <OrderKanbanColumn
                title="New"
                dot-color="bg-amber-500"
                :orders="columns.placed"
                :busy-order-id="busyOrderId"
                @accept="openAcceptModal"
                @reject="openRejectModal"
                @status="handleStatusChange"
                @invoice="openInvoiceModal"
            />
            <OrderKanbanColumn
                title="Accepted"
                dot-color="bg-sky-500"
                :orders="columns.accepted"
                :busy-order-id="busyOrderId"
                @accept="openAcceptModal"
                @reject="openRejectModal"
                @status="handleStatusChange"
                @invoice="openInvoiceModal"
            />
            <OrderKanbanColumn
                title="Preparing"
                dot-color="bg-orange-500"
                :orders="columns.preparing"
                :busy-order-id="busyOrderId"
                @status="handleStatusChange"
                @invoice="openInvoiceModal"
            />
            <OrderKanbanColumn
                title="Ready"
                dot-color="bg-emerald-500"
                :orders="columns.ready"
                :busy-order-id="busyOrderId"
                @status="handleStatusChange"
                @invoice="openInvoiceModal"
            />
            <OrderKanbanColumn
                title="Completed"
                dot-color="bg-stone-500"
                :orders="columns.completed"
                :busy-order-id="busyOrderId"
                @invoice="openInvoiceModal"
            />
        </div>

        <AcceptOrderModal
            v-model="acceptModalOpen"
            :order="selectedOrder"
            :loading="modalSubmitting"
            @confirm="confirmAccept"
        />

        <RejectOrderModal
            v-model="rejectModalOpen"
            :order="selectedOrder"
            :loading="modalSubmitting"
            @confirm="confirmReject"
        />

        <InvoiceModal v-model="invoiceModalOpen" :order="invoiceOrder" />
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { RefreshCw, Volume2, VolumeX } from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import OrderKanbanColumn from '../../components/admin/OrderKanbanColumn.vue';
import AcceptOrderModal from '../../components/admin/AcceptOrderModal.vue';
import RejectOrderModal from '../../components/admin/RejectOrderModal.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import Skeleton from '../../components/common/Skeleton.vue';
import InvoiceModal from '../../components/common/InvoiceModal.vue';
import { useOrdersStore } from '../../stores/orders';
import { useRealtime } from '../../composables/useRealtime';
import { extractErrorMessage } from '../../api/axios';

const toast = useToast();
const ordersStore = useOrdersStore();

const soundEnabled = ref(true);
const busyOrderId = ref(null);
const acceptModalOpen = ref(false);
const rejectModalOpen = ref(false);
const selectedOrder = ref(null);
const modalSubmitting = ref(false);
const invoiceModalOpen = ref(false);
const invoiceOrder = ref(null);
const knownIds = ref(new Set());

function playChime() {
    if (!soundEnabled.value) return;
    try {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        const ctx = new AudioCtx();
        const now = ctx.currentTime;

        [587.33, 880].forEach((freq, idx) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, now + idx * 0.12);
            gain.gain.setValueAtTime(0.16, now + idx * 0.12);
            gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.12 + 0.35);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(now + idx * 0.12);
            osc.stop(now + idx * 0.12 + 0.36);
        });
    } catch {
        // Browser may block audio before user gesture
    }
}

const columns = computed(() => {
    const grouped = {
        placed: [],
        accepted: [],
        preparing: [],
        ready: [],
        completed: [],
    };

    for (const order of ordersStore.adminOrders) {
        if (order.status === 'placed') grouped.placed.push(order);
        else if (order.status === 'accepted') grouped.accepted.push(order);
        else if (order.status === 'preparing') grouped.preparing.push(order);
        else if (order.status === 'ready') grouped.ready.push(order);
        else grouped.completed.push(order);
    }
    return grouped;
});

async function refreshOrders({ silent = false } = {}) {
    const prevIds = new Set(knownIds.value);
    await ordersStore.loadAdminOrders({ silent });
    const currentOrders = ordersStore.adminOrders;

    if (prevIds.size > 0) {
        const newcomers = currentOrders.filter((o) => !prevIds.has(o.id) && o.status === 'placed');
        if (newcomers.length > 0) {
            playChime();
            toast.info(`New order from Table ${newcomers[0].table_number} (${newcomers[0].order_number})!`);
        }
    }

    knownIds.value = new Set(currentOrders.map((o) => o.id));
}

onMounted(() => {
    refreshOrders();
});

const { mode } = useRealtime({
    channel: 'admin.orders',
    isPrivate: true,
    events: {
        OrderPlaced: (payload) => {
            if (payload?.order) {
                const action = ordersStore.upsertAdminOrder(payload.order);
                knownIds.value.add(payload.order.id);
                if (action === 'inserted') {
                    playChime();
                    toast.info(`New order ${payload.order.order_number} · Table ${payload.order.table_number}`);
                }
            }
        },
        OrderStatusUpdated: (payload) => {
            if (payload?.order) {
                ordersStore.upsertAdminOrder(payload.order);
                knownIds.value.add(payload.order.id);
            }
        },
    },
    onPoll: () => refreshOrders({ silent: true }),
    intervalMs: 5000,
});

function openAcceptModal(order) {
    selectedOrder.value = order;
    acceptModalOpen.value = true;
}

function openRejectModal(order) {
    selectedOrder.value = order;
    rejectModalOpen.value = true;
}

function openInvoiceModal(order) {
    invoiceOrder.value = order;
    invoiceModalOpen.value = true;
}

async function confirmAccept(minutes) {
    if (!selectedOrder.value) return;
    modalSubmitting.value = true;
    try {
        await ordersStore.acceptOrder(selectedOrder.value.id, minutes);
        toast.success(`Accepted ${selectedOrder.value.order_number} (${minutes} mins)`);
        acceptModalOpen.value = false;
    } catch (err) {
        toast.error(extractErrorMessage(err));
    } finally {
        modalSubmitting.value = false;
    }
}

async function confirmReject(reason) {
    if (!selectedOrder.value) return;
    modalSubmitting.value = true;
    try {
        await ordersStore.rejectOrder(selectedOrder.value.id, reason);
        toast.info(`Rejected ${selectedOrder.value.order_number}`);
        rejectModalOpen.value = false;
    } catch (err) {
        toast.error(extractErrorMessage(err));
    } finally {
        modalSubmitting.value = false;
    }
}

async function handleStatusChange({ order, status }) {
    busyOrderId.value = order.id;
    try {
        const updated = await ordersStore.changeOrderStatus(order.id, status);
        toast.success(`${updated.order_number} → ${updated.status_label}`);
    } catch (err) {
        toast.error(extractErrorMessage(err));
    } finally {
        busyOrderId.value = null;
    }
}
</script>
