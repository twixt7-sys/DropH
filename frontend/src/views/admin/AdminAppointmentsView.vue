<template>
    <div class="space-y-6">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">All appointments</h1>
        </header>
        <div class="space-y-3">
            <article v-for="a in items" :key="a.id" class="dh-card">
                <p class="text-lg font-semibold text-slate-900 dark:text-white">{{ a.patient?.name }} → {{ a.doctor?.name }}</p>
                <p class="text-base text-slate-600 dark:text-slate-300">{{ a.appointment_date }} · {{ a.status }}</p>
            </article>
            <p v-if="!items.length" class="text-lg text-slate-600">No records.</p>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '@/services/api';

const items = ref([]);

onMounted(async () => {
    const { data } = await api.get('/admin/appointments');
    items.value = data.data ?? [];
});
</script>
