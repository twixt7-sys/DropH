import { defineStore } from 'pinia';
import { ref, watch } from 'vue';

export const useUiStore = defineStore('ui', () => {
    const darkMode = ref(localStorage.getItem('droph_dark') === '1');
    const highContrast = ref(localStorage.getItem('droph_hc') === '1');

    watch([darkMode, highContrast], () => {
        localStorage.setItem('droph_dark', darkMode.value ? '1' : '0');
        localStorage.setItem('droph_hc', highContrast.value ? '1' : '0');
        applyDomClasses();
    });

    function applyDomClasses() {
        const root = document.documentElement;
        root.classList.toggle('dark', darkMode.value);
        root.classList.toggle('high-contrast', highContrast.value);
    }

    function toggleDark() {
        darkMode.value = ! darkMode.value;
    }

    function toggleHighContrast() {
        highContrast.value = ! highContrast.value;
    }

    return { darkMode, highContrast, applyDomClasses, toggleDark, toggleHighContrast };
});
