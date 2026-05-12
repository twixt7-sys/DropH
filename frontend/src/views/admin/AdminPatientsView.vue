<template>
    <div class="space-y-6">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Patients</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">Directory view for care coordination.</p>
        </header>
        <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-[var(--dh-surface)] dark:border-slate-700">
            <table class="min-w-full text-left text-base">
                <thead class="bg-slate-50 text-sm font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Senior</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in patients" :key="p.id" class="border-t border-slate-100 dark:border-slate-700">
                        <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">{{ p.name }}</td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ p.email }}</td>
                        <td class="px-4 py-3">
                            <span v-if="p.is_senior" class="rounded-full bg-teal-100 px-3 py-1 text-sm font-semibold text-teal-800">Yes</span>
                            <span v-else class="text-slate-500">No</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '@/services/api';

const patients = ref([]);

onMounted(async () => {
    const { data } = await api.get('/admin/patients');
    patients.value = data.data ?? [];
});
</script>
