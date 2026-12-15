import { computed, ref } from 'vue';
import { defineStore } from 'pinia';
import { fetchPublicMenu } from '../api/menu';
import { extractErrorMessage } from '../api/axios';

const CATEGORY_ORDER = [
    'Starters',
    'Mains',
    'Biryani & Rice',
    'Breads',
    'Beverages',
    'Desserts',
];

const CATEGORY_SUBTITLES = {
    Starters: 'Char-grilled kebabs & crispy bites',
    Mains: 'Slow-simmered royal curries',
    'Biryani & Rice': 'Saffron-infused dum classics',
    Breads: 'Blistered tandoor naans & parathas',
    Beverages: 'Handcrafted lassis & coolers',
    Desserts: 'Warm & chilled Indian sweets',
};

function sortCategoryNames(list) {
    return [...list].sort((a, b) => {
        const idxA = CATEGORY_ORDER.indexOf(a);
        const idxB = CATEGORY_ORDER.indexOf(b);
        if (idxA !== -1 && idxB !== -1) return idxA - idxB;
        if (idxA !== -1) return -1;
        if (idxB !== -1) return 1;
        return a.localeCompare(b);
    });
}

export const useMenuStore = defineStore('menu', () => {
    const items = ref([]);
    const categories = ref([]);
    const loading = ref(false);
    const error = ref(null);
    const tableValid = ref(null);

    const selectedCategory = ref('All');
    const vegFilter = ref('all'); // 'all' | 'veg' | 'non-veg'
    const searchQuery = ref('');

    const orderedCategories = computed(() => sortCategoryNames(categories.value));
    const categoryTabs = computed(() => ['All', ...orderedCategories.value]);

    const categoryCards = computed(() =>
        orderedCategories.value.map((category) => {
            const matching = items.value.filter((item) => item.category === category);
            return {
                name: category,
                count: matching.length,
                subtitle: CATEGORY_SUBTITLES[category] || 'Chef curated selection',
                image_url:
                    matching[0]?.image_url ||
                    'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80',
            };
        })
    );

    const baseFilteredItems = computed(() => {
        const query = searchQuery.value.trim().toLowerCase();

        return items.value.filter((item) => {
            if (vegFilter.value === 'veg' && !item.is_veg) {
                return false;
            }
            if (vegFilter.value === 'non-veg' && item.is_veg) {
                return false;
            }
            if (query) {
                const matchesName = item.name?.toLowerCase().includes(query);
                const matchesDesc = item.description?.toLowerCase().includes(query);
                const matchesCat = item.category?.toLowerCase().includes(query);
                if (!matchesName && !matchesDesc && !matchesCat) {
                    return false;
                }
            }
            return true;
        });
    });

    const filteredItems = computed(() => {
        if (selectedCategory.value === 'All') {
            return baseFilteredItems.value;
        }
        return baseFilteredItems.value.filter((item) => item.category === selectedCategory.value);
    });

    const groupedFilteredItems = computed(() => {
        const groups = new Map();

        for (const item of filteredItems.value) {
            if (!groups.has(item.category)) {
                groups.set(item.category, []);
            }
            groups.get(item.category).push(item);
        }

        return sortCategoryNames([...groups.keys()]).map((category) => ({
            category,
            subtitle: CATEGORY_SUBTITLES[category] || 'Freshly prepared to order',
            items: groups.get(category),
        }));
    });

    const categoryCounts = computed(() => {
        const counts = { All: baseFilteredItems.value.length };
        for (const cat of orderedCategories.value) {
            counts[cat] = baseFilteredItems.value.filter((i) => i.category === cat).length;
        }
        return counts;
    });

    async function loadMenu(tableNumber = null) {
        loading.value = true;
        error.value = null;
        try {
            const params = tableNumber ? { table: tableNumber } : {};
            const { data } = await fetchPublicMenu(params);
            items.value = data.items || [];
            categories.value = data.categories || [];
            tableValid.value = data.table_valid;
        } catch (err) {
            error.value = extractErrorMessage(err, 'Failed to load menu.');
        } finally {
            loading.value = false;
        }
    }

    function resetFilters() {
        selectedCategory.value = 'All';
        vegFilter.value = 'all';
        searchQuery.value = '';
    }

    return {
        items,
        categories,
        orderedCategories,
        categoryTabs,
        categoryCards,
        loading,
        error,
        tableValid,
        selectedCategory,
        vegFilter,
        searchQuery,
        filteredItems,
        groupedFilteredItems,
        categoryCounts,
        loadMenu,
        resetFilters,
    };
});
