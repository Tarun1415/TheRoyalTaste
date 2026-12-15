<template>
    <div class="min-h-screen bg-[#1C1917] flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-3xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 p-7 sm:p-8 shadow-2xl">
            <div class="text-center mb-6">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-orange-600 to-amber-500 text-white flex items-center justify-center shadow-lg shadow-orange-600/25 mb-3">
                    <Crown class="w-7 h-7" />
                </div>
                <h1 class="text-2xl font-extrabold text-stone-900 dark:text-white">
                    The Royal Taste
                </h1>
                <p class="text-xs font-medium text-stone-500 dark:text-stone-400 mt-1">
                    Sign in to Kitchen & Restaurant Console
                </p>
            </div>

            <form class="space-y-4" @submit.prevent="handleLogin">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1.5">
                        Admin Email
                    </label>
                    <input
                        v-model="email"
                        type="email"
                        required
                        autocomplete="email"
                        placeholder="admin@restaurant.com"
                        class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-4 py-2.5 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                    />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-600 dark:text-stone-300 mb-1.5">
                        Password
                    </label>
                    <input
                        v-model="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-4 py-2.5 text-sm text-stone-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                    />
                </div>

                <BaseButton type="submit" size="lg" class="w-full" :loading="authStore.loading">
                    Sign In to Dashboard
                </BaseButton>
            </form>

            <div class="mt-5 pt-4 border-t border-stone-100 dark:border-stone-800 flex items-center justify-between text-xs text-stone-500">
                <RouterLink to="/" class="hover:text-orange-600 transition">
                    ← Back to Customer Site
                </RouterLink>
                <span>admin@restaurant.com</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { Crown } from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import BaseButton from '../../components/common/BaseButton.vue';
import { useAuthStore } from '../../stores/auth';
import { extractErrorMessage } from '../../api/axios';

const router = useRouter();
const toast = useToast();
const authStore = useAuthStore();

const email = ref('admin@restaurant.com');
const password = ref('');

async function handleLogin() {
    try {
        await authStore.login(email.value.trim(), password.value);
        toast.success('Welcome back!');
        router.push('/admin/orders');
    } catch (err) {
        toast.error(extractErrorMessage(err, 'Invalid credentials.'));
    }
}
</script>
