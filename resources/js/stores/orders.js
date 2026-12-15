import { ref } from 'vue';
import { defineStore } from 'pinia';
import { fetchOrderById } from '../api/orders';
import {
    acceptAdminOrder,
    fetchAdminOrders,
    rejectAdminOrder,
    updateAdminOrderStatus,
} from '../api/admin';
import { extractErrorMessage } from '../api/axios';

const RECENT_ORDER_KEY = 'trt_last_order_id';

export const useOrdersStore = defineStore('orders', () => {
    const currentOrder = ref(null);
    const loadingOrder = ref(false);
    const orderError = ref(null);
    const lastOrderId = ref(localStorage.getItem(RECENT_ORDER_KEY) || null);

    const adminOrders = ref([]);
    const loadingAdminOrders = ref(false);

    function setOrder(order) {
        currentOrder.value = order;
        if (order?.id) {
            lastOrderId.value = String(order.id);
            localStorage.setItem(RECENT_ORDER_KEY, String(order.id));
        }
    }

    async function loadOrder(id, { silent = false } = {}) {
        if (!silent) {
            loadingOrder.value = true;
        }
        orderError.value = null;
        try {
            const { data } = await fetchOrderById(id);
            setOrder(data.order);
            return data.order;
        } catch (err) {
            orderError.value = extractErrorMessage(err, 'Could not load order details.');
            return null;
        } finally {
            loadingOrder.value = false;
        }
    }

    async function loadAdminOrders({ silent = false } = {}) {
        if (!silent) {
            loadingAdminOrders.value = true;
        }
        try {
            const { data } = await fetchAdminOrders();
            adminOrders.value = data.orders || [];
        } finally {
            loadingAdminOrders.value = false;
        }
    }

    function upsertAdminOrder(order) {
        if (!order?.id) return null;
        const index = adminOrders.value.findIndex((o) => o.id === order.id);
        if (index === -1) {
            adminOrders.value.unshift(order);
            return 'inserted';
        }
        adminOrders.value[index] = order;
        return 'updated';
    }

    async function acceptOrder(orderId, estimatedMinutes) {
        const { data } = await acceptAdminOrder(orderId, estimatedMinutes);
        upsertAdminOrder(data.order);
        return data.order;
    }

    async function rejectOrder(orderId, reason) {
        const { data } = await rejectAdminOrder(orderId, reason);
        upsertAdminOrder(data.order);
        return data.order;
    }

    async function changeOrderStatus(orderId, status) {
        const { data } = await updateAdminOrderStatus(orderId, status);
        upsertAdminOrder(data.order);
        return data.order;
    }

    return {
        currentOrder,
        loadingOrder,
        orderError,
        lastOrderId,
        adminOrders,
        loadingAdminOrders,
        setOrder,
        loadOrder,
        loadAdminOrders,
        upsertAdminOrder,
        acceptOrder,
        rejectOrder,
        changeOrderStatus,
    };
});
