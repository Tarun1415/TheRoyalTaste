import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

import Home from '../pages/customer/Home.vue';
import Menu from '../pages/customer/Menu.vue';
import Cart from '../pages/customer/Cart.vue';
import OrderTracking from '../pages/customer/OrderTracking.vue';

import AdminLayout from '../layouts/AdminLayout.vue';
import AdminLogin from '../pages/admin/Login.vue';
import AdminDashboard from '../pages/admin/Dashboard.vue';
import AdminLiveOrders from '../pages/admin/LiveOrders.vue';
import AdminOrderHistory from '../pages/admin/OrderHistory.vue';
import AdminPaymentsReport from '../pages/admin/PaymentsReport.vue';
import AdminMenuManagement from '../pages/admin/MenuManagement.vue';
import AdminTablesQr from '../pages/admin/TablesQr.vue';

const routes = [
    { path: '/', name: 'home', component: Home },
    { path: '/menu', name: 'menu', component: Menu },
    { path: '/cart', name: 'cart', component: Cart },
    { path: '/order/:id', name: 'order-tracking', component: OrderTracking },

    {
        path: '/admin/login',
        name: 'admin-login',
        component: AdminLogin,
        meta: { guestOnly: true },
    },
    {
        path: '/admin',
        component: AdminLayout,
        meta: { requiresAuth: true },
        children: [
            { path: '', redirect: '/admin/orders' },
            {
                path: 'dashboard',
                name: 'admin-dashboard',
                component: AdminDashboard,
            },
            {
                path: 'orders',
                name: 'admin-orders',
                component: AdminLiveOrders,
            },
            {
                path: 'history',
                name: 'admin-history',
                component: AdminOrderHistory,
            },
            {
                path: 'payments',
                name: 'admin-payments',
                component: AdminPaymentsReport,
            },
            {
                path: 'menu',
                name: 'admin-menu',
                component: AdminMenuManagement,
            },
            {
                path: 'tables',
                name: 'admin-tables',
                component: AdminTablesQr,
            },
        ],
    },
    {
        path: '/:pathMatch(.*)*',
        redirect: '/',
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 };
    },
});

router.beforeEach((to) => {
    const authStore = useAuthStore();

    if (to.matched.some((r) => r.meta.requiresAuth) && !authStore.isAuthenticated) {
        return { name: 'admin-login' };
    }

    if (to.matched.some((r) => r.meta.guestOnly) && authStore.isAuthenticated) {
        return { name: 'admin-orders' };
    }

    return true;
});

export default router;
