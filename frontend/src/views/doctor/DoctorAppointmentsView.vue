<template>
    <div class="space-y-6">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Patient appointments</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">Update status as the visit progresses.</p>
        </header>
        <div class="space-y-4">
            <article v-for="a in items" :key="a.id" class="dh-card flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xl font-semibold text-slate-900 dark:text-white">{{ a.patient?.name }}</p>
                    <p class="text-lg text-slate-600 dark:text-slate-300">{{ a.appointment_date }} · {{ a.schedule?.start_time }}–{{ a.schedule?.end_time }}</p>
                    <p class="mt-1 text-base text-slate-500">Status: {{ a.status }}</p>
                </div>
                <select class="dh-input md:max-w-xs" :value="a.status" @change="updateStatus(a.id, $event.target.value)">
                    <option value="pending">pending</option>
                    <option value="confirmed">confirmed</option>
                    <option value="completed">completed</option>
                    <option value="cancelled">cancelled</option>
                    <option value="no_show">no_show</option>
                </select>
            </article>
            <p v-if="!items.length" class="text-lg text-slate-600">No appointments.</p>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '@/services/api';
import { useToastStore } from '@/stores/toast';

const items = ref([]);
const toast = useToastStore();

async function load() {
    const { data } = await api.get('/doctor/appointments');
    items.value = data.data ?? [];
}

async function updateStatus(id, status) {
    try {
        await api.patch(`/doctor/appointments/${id}/status`, { status });
        toast.push('Status updated.', 'success');
        await load();
    } catch (e) {
        toast.push(e.response?.data?.message || 'Update failed.', 'error');
    }
}

onMounted(load);
</script>
