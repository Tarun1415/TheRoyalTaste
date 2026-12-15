<template>
    <div class="min-h-screen bg-[#FDFBF7] dark:bg-stone-950 text-[#1C1917] dark:text-stone-100 flex flex-col transition-colors">
        <!-- Sticky Glassmorphic Navbar -->
        <header class="sticky top-0 z-30 bg-[#FDFBF7]/90 dark:bg-stone-950/90 backdrop-blur-xl border-b border-stone-200/70 dark:border-stone-800/80 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-18 flex items-center justify-between gap-3">
                <!-- Left: Brand & Nav -->
                <div class="flex items-center gap-6">
                    <RouterLink to="/" class="flex items-center gap-2.5 group shrink-0">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-600 via-orange-500 to-amber-500 text-white flex items-center justify-center shadow-md shadow-orange-600/20 group-hover:scale-105 transition-transform">
                            <Crown class="w-5 h-5" />
                        </div>
                        <div>
                            <span class="font-heading font-extrabold text-base sm:text-lg tracking-tight text-stone-900 dark:text-white block leading-none">
                                The Royal Taste
                            </span>
                            <span class="text-[10px] font-semibold text-orange-600 dark:text-amber-400 tracking-widest uppercase">
                                Fine Indian Dining
                            </span>
                        </div>
                    </RouterLink>

                    <!-- Desktop Nav Links -->
                    <nav class="hidden md:flex items-center gap-1">
                        <RouterLink
                            to="/"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition"
                            :class="
                                route.path === '/'
                                    ? 'bg-stone-900 text-white dark:bg-orange-600 shadow-xs'
                                    : 'text-stone-600 dark:text-stone-300 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-stone-800'
                            "
                        >
                            Home
                        </RouterLink>
                        <RouterLink
                            :to="menuLink"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition"
                            :class="
                                route.path === '/menu'
                                    ? 'bg-stone-900 text-white dark:bg-orange-600 shadow-xs'
                                    : 'text-stone-600 dark:text-stone-300 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-stone-800'
                            "
                        >
                            Explore Menu
                        </RouterLink>
                        <RouterLink
                            v-if="ordersStore.lastOrderId"
                            :to="`/order/${ordersStore.lastOrderId}`"
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-1.5"
                            :class="
                                route.path.startsWith('/order')
                                    ? 'bg-orange-600 text-white shadow-xs'
                                    : 'text-orange-700 dark:text-amber-300 bg-orange-50 dark:bg-orange-950/50 hover:bg-orange-100 dark:hover:bg-orange-900/50'
                            "
                        >
                            <Receipt class="w-4 h-4" />
                            Track Order
                        </RouterLink>
                    </nav>
                </div>

                <!-- Right: Table Badge + Theme Toggle + Cart -->
                <div class="flex items-center gap-2 sm:gap-2.5">
                    <TableBadge
                        :table-number="tableStore.tableNumber"
                        interactive
                        @click="tableModalOpen = true"
                    />

                    <RouterLink
                        v-if="ordersStore.lastOrderId"
                        :to="`/order/${ordersStore.lastOrderId}`"
                        class="md:hidden p-2.5 rounded-xl bg-orange-50 dark:bg-orange-950/60 text-orange-700 dark:text-amber-300 border border-orange-200 dark:border-orange-800/60 hover:bg-orange-100 transition"
                        aria-label="Track recent order"
                    >
                        <Receipt class="w-4 h-4" />
                    </RouterLink>

                    <button
                        type="button"
                        class="p-2.5 rounded-xl border border-stone-200/90 dark:border-stone-700 bg-white dark:bg-stone-900 text-stone-700 dark:text-amber-300 hover:bg-stone-100 dark:hover:bg-stone-800 transition cursor-pointer shadow-2xs"
                        :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                        :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                        @click="toggleTheme"
                    >
                        <Sun v-if="isDark" class="w-4 h-4" />
                        <Moon v-else class="w-4 h-4" />
                    </button>

                    <RouterLink
                        to="/cart"
                        class="relative inline-flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl bg-white dark:bg-stone-900 border border-stone-200/90 dark:border-stone-700 text-stone-900 dark:text-white hover:border-orange-400 dark:hover:border-orange-500 hover:text-orange-600 transition shadow-2xs"
                        aria-label="Open cart"
                    >
                        <ShoppingBag class="w-4 h-4 text-orange-600 dark:text-orange-400" />
                        <span class="hidden sm:inline text-xs font-bold">
                            {{ cartStore.totalItems > 0 ? formatCurrency(cartStore.subtotal) : 'Cart' }}
                        </span>
                        <span
                            v-if="cartStore.totalItems > 0"
                            class="min-w-[20px] h-[20px] px-1.5 rounded-full bg-gradient-to-r from-orange-600 to-amber-500 text-white text-[11px] font-bold flex items-center justify-center shadow-xs"
                        >
                            {{ cartStore.totalItems }}
                        </span>
                    </RouterLink>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Rich Modern Footer -->
        <footer class="mt-16 border-t border-stone-200/80 dark:border-stone-800 bg-[#1C1917] dark:bg-stone-900/90 text-stone-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-600 to-amber-500 text-white flex items-center justify-center">
                            <Crown class="w-5 h-5" />
                        </div>
                        <span class="font-heading font-bold text-lg text-white">The Royal Taste</span>
                    </div>
                    <p class="mt-3 text-xs text-stone-400 leading-relaxed max-w-xs">
                        Authentic tandoor grills, slow-cooked curries, and saffron biryanis served fresh to your table with instant QR ordering.
                    </p>
                </div>

                <div class="text-xs space-y-2">
                    <p class="font-bold text-white uppercase tracking-wider text-[11px]">Dining Hours & Location</p>
                    <p class="text-stone-400 flex items-center gap-2">
                        <Clock class="w-3.5 h-3.5 text-orange-400" />
                        Daily: 11:30 AM – 11:30 PM
                    </p>
                    <p class="text-stone-400 flex items-center gap-2">
                        <MapPin class="w-3.5 h-3.5 text-orange-400" />
                        Connaught Courtyard · Table QR Dine-In
                    </p>
                </div>

                <div class="text-xs space-y-2 md:text-right">
                    <p class="font-bold text-white uppercase tracking-wider text-[11px]">Quick Links</p>
                    <div class="flex flex-wrap md:justify-end gap-4 pt-1">
                        <RouterLink to="/" class="hover:text-amber-300 transition">Home</RouterLink>
                        <RouterLink :to="menuLink" class="hover:text-amber-300 transition">Full Menu</RouterLink>
                        <RouterLink to="/cart" class="hover:text-amber-300 transition">Checkout</RouterLink>
                        <RouterLink to="/admin/login" class="text-amber-400 hover:text-amber-300 transition font-semibold">
                            Staff Console
                        </RouterLink>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Quick Table Selector Modal -->
        <BaseModal v-model="tableModalOpen" title="Select Your Dining Table" size="sm">
            <div class="space-y-4">
                <p class="text-xs text-stone-500 dark:text-stone-400 leading-relaxed">
                    Normally your table is detected automatically when you scan the QR code on your table. You can also pick your table number below:
                </p>

                <div class="grid grid-cols-5 gap-2">
                    <button
                        v-for="num in 10"
                        :key="num"
                        type="button"
                        class="py-2.5 rounded-xl text-sm font-bold border transition cursor-pointer"
                        :class="
                            tableStore.tableNumber === num
                                ? 'bg-orange-600 text-white border-orange-600 shadow-sm'
                                : 'bg-stone-50 dark:bg-stone-800 text-stone-800 dark:text-stone-200 border-stone-200 dark:border-stone-700 hover:border-orange-400 hover:bg-orange-50 dark:hover:bg-stone-700'
                        "
                        @click="chooseTable(num)"
                    >
                        T{{ num }}
                    </button>
                </div>

                <form class="flex items-center gap-2 pt-2 border-t border-stone-100 dark:border-stone-800" @submit.prevent="chooseCustomTable">
                    <input
                        v-model.number="customTableInput"
                        type="number"
                        min="1"
                        max="500"
                        placeholder="Custom table #"
                        class="flex-1 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                    />
                    <BaseButton type="submit" size="sm">Apply</BaseButton>
                </form>
            </div>
        </BaseModal>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { Clock, Crown, MapPin, Moon, Receipt, ShoppingBag, Sun } from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import TableBadge from '../components/customer/TableBadge.vue';
import BaseModal from '../components/common/BaseModal.vue';
import BaseButton from '../components/common/BaseButton.vue';
import { useTableStore } from '../stores/table';
import { useCartStore } from '../stores/cart';
import { useOrdersStore } from '../stores/orders';
import { useMenuStore } from '../stores/menu';
import { useTheme } from '../composables/useTheme';
import { formatCurrency } from '../utils/formatCurrency';

const route = useRoute();
const router = useRouter();
const toast = useToast();
const tableStore = useTableStore();
const cartStore = useCartStore();
const ordersStore = useOrdersStore();
const menuStore = useMenuStore();
const { isDark, toggleTheme } = useTheme();

const tableModalOpen = ref(false);
const customTableInput = ref(tableStore.tableNumber || '');

const menuLink = computed(() =>
    tableStore.hasTable ? `/menu?table=${tableStore.tableNumber}` : '/menu'
);

function chooseTable(num) {
    tableStore.setTable(num);
    menuStore.loadMenu(num);
    tableModalOpen.value = false;
    toast.success(`Linked to Table ${num}`);
    if (route.path === '/menu') {
        router.replace({ path: '/menu', query: { ...route.query, table: String(num) } });
    }
}

function chooseCustomTable() {
    if (!customTableInput.value || customTableInput.value < 1) return;
    chooseTable(customTableInput.value);
}
</script>
