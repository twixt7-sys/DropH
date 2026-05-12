<template>
    <div class="mx-auto max-w-5xl px-4 py-10">
        <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Our doctors</h1>
                <p class="mt-2 max-w-2xl text-lg text-slate-600 dark:text-slate-300">Browse active physicians and their specializations.</p>
            </div>
            <RouterLink class="dh-btn-primary self-start" to="/register">Book as patient</RouterLink>
        </header>
        <div class="grid gap-4 md:grid-cols-2">
            <article v-for="d in doctors" :key="d.id" class="dh-card flex flex-col gap-2">
                <h2 class="text-xl font-semibold text-slate-900 dark:text-white">{{ d.name }}</h2>
                <p class="text-lg text-teal-700 dark:text-teal-300">{{ d.specialization }}</p>
                <p class="text-base text-slate-600 dark:text-slate-300">{{ d.email }}</p>
            </article>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import api from '@/services/api';

const doctors = ref([]);

onMounted(async () => {
    const { data } = await api.get('/doctors');
    doctors.value = data.data ?? [];
});
</script>
