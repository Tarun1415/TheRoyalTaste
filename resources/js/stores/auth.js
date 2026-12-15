import { computed, ref } from 'vue';
import { defineStore } from 'pinia';
import { adminLogin, adminLogout, fetchAdminMe } from '../api/admin';

const TOKEN_KEY = 'trt_admin_token';
const USER_KEY = 'trt_admin_user';

function loadUser() {
    try {
        const raw = localStorage.getItem(USER_KEY);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

export const useAuthStore = defineStore('auth', () => {
    const token = ref(localStorage.getItem(TOKEN_KEY) || null);
    const user = ref(loadUser());
    const loading = ref(false);

    const isAuthenticated = computed(() => Boolean(token.value));

    async function login(email, password) {
        loading.value = true;
        try {
            const { data } = await adminLogin({ email, password });
            token.value = data.token;
            user.value = data.user;
            localStorage.setItem(TOKEN_KEY, data.token);
            localStorage.setItem(USER_KEY, JSON.stringify(data.user));
            return data.user;
        } finally {
            loading.value = false;
        }
    }

    async function fetchMe() {
        if (!token.value) return null;
        try {
            const { data } = await fetchAdminMe();
            user.value = data.user;
            localStorage.setItem(USER_KEY, JSON.stringify(data.user));
            return data.user;
        } catch {
            clearSession();
            return null;
        }
    }

    async function logout() {
        try {
            if (token.value) {
                await adminLogout();
            }
        } finally {
            clearSession();
        }
    }

    function clearSession() {
        token.value = null;
        user.value = null;
        localStorage.removeItem(TOKEN_KEY);
        localStorage.removeItem(USER_KEY);
    }

    return {
        token,
        user,
        loading,
        isAuthenticated,
        login,
        fetchMe,
        logout,
        clearSession,
    };
});
