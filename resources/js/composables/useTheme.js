import { ref, watchEffect } from 'vue';

const THEME_KEY = 'trt_theme';
const isDark = ref(localStorage.getItem(THEME_KEY) === 'dark');

export function useTheme() {
    watchEffect(() => {
        const root = document.documentElement;
        if (isDark.value) {
            root.classList.add('dark');
            localStorage.setItem(THEME_KEY, 'dark');
        } else {
            root.classList.remove('dark');
            localStorage.setItem(THEME_KEY, 'light');
        }
    });

    function toggleTheme() {
        isDark.value = !isDark.value;
    }

    return {
        isDark,
        toggleTheme,
    };
}
