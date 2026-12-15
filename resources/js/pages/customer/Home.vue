<template>
    <CustomerLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-12 pb-24 lg:pb-12">
            <!-- Hero Section (Desktop Split + Mobile Editorial) -->
            <section
                v-motion
                :initial="{ opacity: 0, y: 18 }"
                :enter="{ opacity: 1, y: 0, transition: { duration: 450 } }"
                class="relative overflow-hidden rounded-3xl bg-[#1C1917] text-white p-6 sm:p-10 lg:p-12 shadow-2xl shadow-stone-900/20"
            >
                <div
                    class="absolute inset-0 opacity-20 bg-cover bg-center"
                    style="background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=80');"
                />
                <div class="absolute inset-0 bg-gradient-to-r from-[#1C1917] via-[#1C1917]/95 to-[#1C1917]/65" />

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <!-- Left Copy & CTAs -->
                    <div class="lg:col-span-7 space-y-5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-400/30 text-xs font-semibold">
                                <Sparkles class="w-3.5 h-3.5" />
                                Royal Indian & Modern Tandoor
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold">
                                <Star class="w-3.5 h-3.5 fill-emerald-400 text-emerald-400" />
                                4.9 Dining Rating
                            </span>
                        </div>

                        <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold tracking-tight leading-[1.08]">
                            Crafted in Smoke, Saffron & <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-amber-300">Royal Spice</span>
                        </h1>

                        <p class="text-sm sm:text-base text-stone-300 leading-relaxed max-w-xl">
                            Whether you scanned a QR code at your table or are exploring our kitchen from desktop, browse our curated menu, customize spice levels, and track every dish live from the tandoor to your table.
                        </p>

                        <div class="pt-1 flex flex-wrap items-center gap-3">
                            <RouterLink :to="menuRoute">
                                <BaseButton size="lg" class="shadow-lg shadow-orange-600/30">
                                    Explore Full Menu
                                    <ArrowRight class="w-4 h-4" />
                                </BaseButton>
                            </RouterLink>

                            <RouterLink
                                v-if="ordersStore.lastOrderId"
                                :to="`/order/${ordersStore.lastOrderId}`"
                                class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-sm font-semibold text-white border border-white/15 transition"
                            >
                                <Clock class="w-4 h-4 text-amber-300" />
                                Track Active Order
                            </RouterLink>
                        </div>

                        <!-- Quick Stats / Table Status -->
                        <div class="pt-3 flex flex-wrap items-center gap-5 text-xs text-stone-300">
                            <div class="flex items-center gap-2">
                                <Flame class="w-4 h-4 text-orange-400" />
                                <span>15–20 min Avg Prep</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <ShieldCheck class="w-4 h-4 text-emerald-400" />
                                <span>UPI, Cards & Pay at Counter</span>
                            </div>
                            <div v-if="tableStore.hasTable" class="flex items-center gap-1.5 text-emerald-300 font-semibold">
                                <CheckCircle2 class="w-4 h-4" />
                                Seated at Table {{ tableStore.tableNumber }}
                            </div>
                        </div>
                    </div>

                    <!-- Right Visual Food Collage (Desktop & Tablet) -->
                    <div class="hidden sm:grid lg:col-span-5 grid-cols-2 gap-3.5">
                        <div class="space-y-3.5">
                            <div class="relative rounded-2xl overflow-hidden aspect-[4/3] border border-white/10 shadow-xl">
                                <img
                                    src="https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?auto=format&fit=crop&w=700&q=80"
                                    alt="Old Delhi Butter Chicken"
                                    class="w-full h-full object-cover"
                                />
                                <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-black/80 to-transparent">
                                    <p class="text-xs font-bold text-white">Butter Chicken</p>
                                    <p class="text-[10px] text-amber-300">Chef's #1 Bestseller</p>
                                </div>
                            </div>
                            <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-3.5 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-orange-500/20 text-orange-300 flex items-center justify-center shrink-0">
                                    <QrCode class="w-5 h-5" />
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-white">QR Dine-In Ready</p>
                                    <p class="text-[11px] text-stone-300">Zero wait for menus or bills</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3.5 pt-6">
                            <div class="relative rounded-2xl overflow-hidden aspect-[3/4] border border-white/10 shadow-xl">
                                <img
                                    src="https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=700&q=80"
                                    alt="Hyderabadi Dum Biryani"
                                    class="w-full h-full object-cover"
                                />
                                <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-black/85 to-transparent">
                                    <p class="text-xs font-bold text-white">Hyderabadi Dum Biryani</p>
                                    <p class="text-[10px] text-amber-300">Saffron & aged basmati</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- What's on Your Mind? (Zomato/Swiggy Visual Category Strip) -->
            <section class="space-y-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-orange-600 dark:text-orange-400">Browse Categories</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-stone-900 dark:text-white mt-0.5">
                            What are you craving today?
                        </h2>
                    </div>
                    <RouterLink
                        :to="menuRoute"
                        class="text-xs sm:text-sm font-bold text-orange-600 dark:text-orange-400 hover:text-orange-700 inline-flex items-center gap-1 shrink-0"
                    >
                        Full Menu <ArrowRight class="w-4 h-4" />
                    </RouterLink>
                </div>

                <div v-if="menuStore.loading" class="grid grid-cols-3 sm:grid-cols-6 gap-4">
                    <Skeleton v-for="n in 6" :key="n" custom-class="h-32 w-full" rounded="2xl" />
                </div>

                <div v-else class="flex sm:grid sm:grid-cols-3 lg:grid-cols-6 gap-3.5 overflow-x-auto no-scrollbar pb-2">
                    <button
                        v-for="cat in menuStore.categoryCards"
                        :key="cat.name"
                        type="button"
                        class="group shrink-0 w-32 sm:w-auto flex flex-col items-center text-center p-3 rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/75 dark:border-stone-800 hover:border-orange-300 dark:hover:border-orange-500/60 hover:shadow-md transition-all cursor-pointer"
                        @click="goToCategory(cat.name)"
                    >
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full overflow-hidden border-2 border-orange-100 dark:border-stone-700 group-hover:border-orange-400 transition shadow-sm">
                            <img
                                :src="cat.image_url"
                                :alt="cat.name"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            />
                        </div>
                        <h3 class="mt-3 text-xs sm:text-sm font-bold text-stone-900 dark:text-stone-100 group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors">
                            {{ cat.name }}
                        </h3>
                        <p class="text-[11px] text-stone-400 dark:text-stone-500 mt-0.5">{{ cat.count }} dishes</p>
                    </button>
                </div>
            </section>

            <!-- Chef's Signature Dishes (Order directly from Home!) -->
            <section v-if="featuredItems.length > 0" class="space-y-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-orange-600 dark:text-orange-400">Handpicked Favorites</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-stone-900 dark:text-white mt-0.5">
                            Chef's Signature Dishes
                        </h2>
                    </div>
                    <RouterLink
                        :to="menuRoute"
                        class="text-xs sm:text-sm font-bold text-orange-600 dark:text-orange-400 hover:text-orange-700 inline-flex items-center gap-1 shrink-0"
                    >
                        See All {{ menuStore.items.length }} Dishes <ArrowRight class="w-4 h-4" />
                    </RouterLink>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <MenuItemCard
                        v-for="item in featuredItems"
                        :key="item.id"
                        :item="item"
                        :quantity="cartStore.getQuantity(item.id)"
                        @add="handleAdd"
                        @increment="cartStore.increment"
                        @decrement="cartStore.decrement"
                    />
                </div>
            </section>

            <!-- 3-Step Experience Cards -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/75 dark:border-stone-800 p-6 shadow-xs">
                    <div class="w-11 h-11 rounded-2xl bg-orange-50 dark:bg-orange-950/60 text-orange-600 dark:text-orange-400 flex items-center justify-center mb-4">
                        <QrCode class="w-5 h-5" />
                    </div>
                    <h3 class="text-base font-bold text-stone-900 dark:text-white">1. Scan Table QR or Select Table</h3>
                    <p class="mt-1.5 text-xs sm:text-sm text-stone-500 dark:text-stone-400 leading-relaxed">
                        Scan the QR code at your dining table or pick your table right from the top bar—no app download or signup needed.
                    </p>
                </div>

                <div class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/75 dark:border-stone-800 p-6 shadow-xs">
                    <div class="w-11 h-11 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center mb-4">
                        <Timer class="w-5 h-5" />
                    </div>
                    <h3 class="text-base font-bold text-stone-900 dark:text-white">2. Customize & Track Live</h3>
                    <p class="mt-1.5 text-xs sm:text-sm text-stone-500 dark:text-stone-400 leading-relaxed">
                        Add cooking notes per dish and follow real-time kitchen updates with an estimated prep-time countdown.
                    </p>
                </div>

                <div class="rounded-2xl bg-white dark:bg-stone-900 border border-stone-200/75 dark:border-stone-800 p-6 shadow-xs">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-4">
                        <ShieldCheck class="w-5 h-5" />
                    </div>
                    <h3 class="text-base font-bold text-stone-900 dark:text-white">3. Pay Your Way</h3>
                    <p class="mt-1.5 text-xs sm:text-sm text-stone-500 dark:text-stone-400 leading-relaxed">
                        Settle instantly via UPI, Credit/Debit Card, or Netbanking with Razorpay, or choose Pay at Counter.
                    </p>
                </div>
            </section>
        </div>

        <CartBar :total-items="cartStore.totalItems" :subtotal="cartStore.subtotal" />
    </CustomerLayout>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
    ArrowRight,
    CheckCircle2,
    Clock,
    Flame,
    QrCode,
    ShieldCheck,
    Sparkles,
    Star,
    Timer,
} from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import CustomerLayout from '../../layouts/CustomerLayout.vue';
import MenuItemCard from '../../components/customer/MenuItemCard.vue';
import CartBar from '../../components/customer/CartBar.vue';
import BaseButton from '../../components/common/BaseButton.vue';
import Skeleton from '../../components/common/Skeleton.vue';
import { useTableStore } from '../../stores/table';
import { useOrdersStore } from '../../stores/orders';
import { useMenuStore } from '../../stores/menu';
import { useCartStore } from '../../stores/cart';

const route = useRoute();
const router = useRouter();
const toast = useToast();
const tableStore = useTableStore();
const ordersStore = useOrdersStore();
const menuStore = useMenuStore();
const cartStore = useCartStore();

onMounted(() => {
    if (route.query.table) {
        tableStore.setTable(route.query.table);
    }
    if (menuStore.items.length === 0) {
        menuStore.loadMenu(tableStore.tableNumber);
    }
});

const menuRoute = computed(() =>
    tableStore.hasTable ? `/menu?table=${tableStore.tableNumber}` : '/menu'
);

const featuredItems = computed(() => {
    const picks = [];
    for (const cat of menuStore.orderedCategories) {
        const firstInCat = menuStore.items.find((i) => i.category === cat && i.is_available);
        if (firstInCat) picks.push(firstInCat);
    }
    return picks.slice(0, 6);
});

function goToCategory(categoryName) {
    menuStore.selectedCategory = categoryName;
    router.push(menuRoute.value);
}

function handleAdd(item) {
    cartStore.addItem(item);
    toast.success(`Added ${item.name} to cart`, { timeout: 1800 });
}
</script>
