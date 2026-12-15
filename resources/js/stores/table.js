import { computed, ref } from 'vue';
import { defineStore } from 'pinia';

const STORAGE_KEY = 'trt_table_number';

export const useTableStore = defineStore('table', () => {
    const saved = localStorage.getItem(STORAGE_KEY);
    const parsed = saved ? Number.parseInt(saved, 10) : null;
    const tableNumber = ref(Number.isInteger(parsed) && parsed > 0 ? parsed : null);

    const hasTable = computed(() => Number.isInteger(tableNumber.value) && tableNumber.value > 0);

    function setTable(value) {
        const num = Number.parseInt(String(value), 10);
        if (Number.isInteger(num) && num > 0) {
            tableNumber.value = num;
            localStorage.setItem(STORAGE_KEY, String(num));
            return true;
        }
        return false;
    }

    function clearTable() {
        tableNumber.value = null;
        localStorage.removeItem(STORAGE_KEY);
    }

    return {
        tableNumber,
        hasTable,
        setTable,
        clearTable,
    };
});
