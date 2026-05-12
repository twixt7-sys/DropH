<template>
    <div class="space-y-8">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Hospital pulse</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">Snapshot of DropH scheduling activity.</p>
        </header>

        <div v-if="stats" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="dh-card">
                <p class="text-sm font-semibold uppercase text-slate-500">Appointments</p>
                <p class="mt-2 text-4xl font-bold text-slate-900 dark:text-white">{{ stats.appointments_total }}</p>
            </div>
            <div class="dh-card">
                <p class="text-sm font-semibold uppercase text-slate-500">Today</p>
                <p class="mt-2 text-4xl font-bold text-blue-600">{{ stats.appointments_today }}</p>
            </div>
            <div class="dh-card">
                <p class="text-sm font-semibold uppercase text-slate-500">Senior patients</p>
                <p class="mt-2 text-4xl font-bold text-teal-600">{{ stats.senior_patients }}</p>
            </div>
            <div class="dh-card">
                <p class="text-sm font-semibold uppercase text-slate-500">Patients</p>
                <p class="mt-2 text-4xl font-bold text-slate-900 dark:text-white">{{ stats.patients_total }}</p>
            </div>
            <div class="dh-card">
                <p class="text-sm font-semibold uppercase text-slate-500">Active doctors</p>
                <p class="mt-2 text-4xl font-bold text-slate-900 dark:text-white">{{ stats.doctors_active }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '@/services/api';

const stats = ref(null);

onMounted(async () => {
    const { data } = await api.get('/admin/reports');
    stats.value = data;
});
</script>
