import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useToastStore = defineStore('toast', () => {
    const items = ref([]);

    function push(message, type = 'info') {
        const id = crypto.randomUUID();
        items.value.push({ id, message, type });
        setTimeout(() => dismiss(id), 5000);
    }

    function dismiss(id) {
        items.value = items.value.filter((t) => t.id !== id);
    }

    return { items, push, dismiss };
});
