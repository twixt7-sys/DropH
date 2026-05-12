<template>
    <div
        class="pointer-events-none fixed inset-x-0 bottom-4 z-50 flex flex-col items-center gap-2 px-4 sm:items-end sm:px-8"
        aria-live="polite"
    >
        <div
            v-for="t in toast.items"
            :key="t.id"
            class="pointer-events-auto max-w-lg rounded-2xl px-5 py-3 text-base font-medium shadow-lg ring-1 ring-black/5"
            :class="{
                'bg-teal-600 text-white': t.type === 'success',
                'bg-rose-600 text-white': t.type === 'error',
                'bg-slate-800 text-white dark:bg-slate-100 dark:text-slate-900': t.type === 'info',
            }"
        >
            {{ t.message }}
        </div>
    </div>
</template>

<script setup>
import { useToastStore } from '@/stores/toast';

const toast = useToastStore();
</script>
