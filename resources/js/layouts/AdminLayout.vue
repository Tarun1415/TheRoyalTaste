<template>
    <div class="min-h-screen bg-stone-100/70 dark:bg-stone-950 text-stone-900 dark:text-stone-100 flex transition-colors">
        <!-- Mobile Backdrop -->
        <div
            v-if="mobileMenuOpen"
            class="fixed inset-0 z-40 bg-stone-950/60 backdrop-blur-xs lg:hidden no-print"
            @click="mobileMenuOpen = false"
        />

        <!-- Sidebar -->
        <aside
            class="fixed lg:sticky lg:top-0 lg:h-screen inset-y-0 left-0 z-50 w-68 bg-[#141210] text-stone-200 flex flex-col border-r border-stone-800/80 transition-transform duration-200 no-print shrink-0"
            :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        >
            <div class="h-17 px-5 flex items-center justify-between border-b border-stone-800/80">
                <RouterLink to="/admin/dashboard" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 text-white flex items-center justify-center shadow-lg shadow-orange-500/25">
                        <Crown class="w-5 h-5" />
                    </div>
                    <div>
                        <span class="font-heading font-bold text-sm text-white block leading-tight">
                            The Royal Taste
                        </span>
                        <span class="text-[10px] text-amber-400 font-semibold uppercase tracking-widest">
                            POS & Kitchen Hub
                        </span>
                    </div>
                </RouterLink>
                <button
                    type="button"
                    class="lg:hidden p-1.5 rounded-lg text-stone-400 hover:text-white cursor-pointer"
                    @click="mobileMenuOpen = false"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>

            <nav class="flex-1 p-4 space-y-6 overflow-y-auto">
                <div v-for="group in navGroups" :key="group.title" class="space-y-1.5">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-stone-500">
                        {{ group.title }}
                    </p>
                    <RouterLink
                        v-for="link in group.links"
                        :key="link.to"
                        :to="link.to"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all"
                        :class="
                            isActive(link.to)
                                ? 'bg-gradient-to-r from-orange-600 to-amber-500 text-white shadow-md shadow-orange-600/25'
                                : 'text-stone-400 hover:text-white hover:bg-stone-800/70'
                        "
                        @click="mobileMenuOpen = false"
                    >
                        <span class="flex items-center gap-3">
                            <component :is="link.icon" class="w-4 h-4 shrink-0" />
                            <span>{{ link.label }}</span>
                        </span>
                        <span
                            v-if="link.to === '/admin/orders' && activeOrdersBadge > 0"
                            class="px-2 py-0.5 rounded-full text-[10px] font-extrabold tabular-nums"
                            :class="isActive(link.to) ? 'bg-white/25 text-white' : 'bg-orange-500/20 text-amber-300'"
                        >
                            {{ activeOrdersBadge }}
                        </span>
                    </RouterLink>
                </div>
            </nav>

            <div class="p-4 border-t border-stone-800/80 space-y-3 bg-stone-950/40">
                <RouterLink
                    to="/menu?table=1"
                    target="_blank"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-stone-800/80 border border-stone-700/60 text-xs font-semibold text-stone-200 hover:text-white hover:border-orange-500/50 transition"
                >
                    <span>Open Customer Storefront</span>
                    <ExternalLink class="w-3.5 h-3.5 text-amber-400" />
                </RouterLink>

                <div class="flex items-center justify-between px-2 pt-1">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-orange-600/20 border border-orange-500/40 text-amber-300 flex items-center justify-center text-xs font-bold shrink-0">
                            {{ (authStore.user?.name || 'A').charAt(0).toUpperCase() }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-white truncate">
                                {{ authStore.user?.name || 'Admin' }}
                            </p>
                            <p class="text-[10px] text-stone-400 truncate">
                                {{ authStore.user?.email }}
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="p-2 rounded-xl text-stone-400 hover:text-red-400 hover:bg-stone-800 transition cursor-pointer"
                        title="Logout"
                        @click="handleLogout"
                    >
                        <LogOut class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-20 h-17 px-4 sm:px-6 bg-white/85 dark:bg-stone-900/85 backdrop-blur-xl border-b border-stone-200/80 dark:border-stone-800 flex items-center justify-between gap-4 no-print">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        class="lg:hidden p-2 rounded-xl border border-stone-200 dark:border-stone-700 text-stone-700 dark:text-stone-200 cursor-pointer"
                        @click="mobileMenuOpen = true"
                    >
                        <Menu class="w-5 h-5" />
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-extrabold text-stone-900 dark:text-white leading-tight">
                            {{ currentPageMeta.title }}
                        </h1>
                        <p class="hidden sm:block text-[11px] text-stone-500 dark:text-stone-400">
                            {{ currentPageMeta.subtitle }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <button
                        type="button"
                        class="p-2.5 rounded-xl border border-stone-200 dark:border-stone-700 bg-white dark:bg-stone-800 text-stone-700 dark:text-amber-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition cursor-pointer shadow-2xs"
                        :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                        @click="toggleTheme"
                    >
                        <Sun v-if="isDark" class="w-4 h-4" />
                        <Moon v-else class="w-4 h-4" />
                    </button>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-7 max-w-[1600px] w-full mx-auto">
                <RouterView />
            </main>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
    Crown,
    ExternalLink,
    History,
    Kanban,
    LayoutDashboard,
    LogOut,
    Menu,
    Moon,
    QrCode,
    ReceiptIndianRupee,
    Sun,
    UtensilsCrossed,
    X,
} from 'lucide-vue-next';
import { useAuthStore } from '../stores/auth';
import { useOrdersStore } from '../stores/orders';
import { useTheme } from '../composables/useTheme';
import { useToast } from 'vue-toastification';

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const ordersStore = useOrdersStore();
const toast = useToast();
const { isDark, toggleTheme } = useTheme();

const mobileMenuOpen = ref(false);

const navGroups = [
    {
        title: 'Operations',
        links: [
            {
                to: '/admin/dashboard',
                label: 'Dashboard',
                subtitle: 'Revenue, top dishes & daily insights',
                icon: LayoutDashboard,
            },
            {
                to: '/admin/orders',
                label: 'Live Orders',
                subtitle: 'Real-time kitchen Kanban & prep timers',
                icon: Kanban,
            },
            {
                to: '/admin/history',
                label: 'Order History',
                subtitle: 'Complete searchable order archive & invoices',
                icon: History,
            },
        ],
    },
    {
        title: 'Finance & Reports',
        links: [
            {
                to: '/admin/payments',
                label: 'Payments & Txns',
                subtitle: 'Razorpay transaction IDs, GST & settlements',
                icon: ReceiptIndianRupee,
            },
        ],
    },
    {
        title: 'Catalog & Floor',
        links: [
            {
                to: '/admin/menu',
                label: 'Menu Management',
                subtitle: 'Dishes, pricing, photos & availability',
                icon: UtensilsCrossed,
            },
            {
                to: '/admin/tables',
                label: 'Tables & QR Codes',
                subtitle: 'Generate & print A4 table QR sheets',
                icon: QrCode,
            },
        ],
    },
];

const allLinks = navGroups.flatMap((g) => g.links);

const currentPageMeta = computed(() => {
    const match = allLinks.find((l) => route.path.startsWith(l.to));
    return match
        ? { title: match.label, subtitle: match.subtitle }
        : { title: 'Admin Panel', subtitle: 'The Royal Taste Console' };
});

const activeOrdersBadge = computed(() =>
    ordersStore.adminOrders.filter((o) => ['placed', 'accepted', 'preparing', 'ready'].includes(o.status)).length
);

function isActive(path) {
    return route.path.startsWith(path);
}

async function handleLogout() {
    await authStore.logout();
    toast.info('Signed out successfully');
    router.push('/admin/login');
}
</script>
