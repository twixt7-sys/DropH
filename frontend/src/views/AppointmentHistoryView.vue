<template>
    <div class="space-y-6">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">My appointments</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">Senior-friendly priority is shown when applicable.</p>
        </header>

        <div v-if="loading" class="text-lg text-slate-600">Loading…</div>
        <div v-else class="space-y-4">
            <article v-for="a in items" :key="a.id" class="dh-card flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xl font-semibold text-slate-900 dark:text-white">{{ a.doctor?.name }}</p>
                    <p class="text-lg text-slate-600 dark:text-slate-300">{{ a.appointment_date }} · {{ a.schedule?.start_time }}–{{ a.schedule?.end_time }}</p>
                    <p class="mt-1 text-base">
                        <span class="rounded-full bg-slate-100 px-3 py-1 font-medium text-slate-800 dark:bg-slate-800 dark:text-slate-100">{{ a.status }}</span>
                        <span v-if="a.priority_level" class="ml-2 rounded-full bg-teal-100 px-3 py-1 font-medium text-teal-800 dark:bg-teal-900/40 dark:text-teal-200"
                            >Priority</span
                        >
                    </p>
                </div>
                <button
                    v-if="a.status !== 'cancelled'"
                    type="button"
                    class="dh-btn-ghost border-rose-200 text-rose-700 hover:bg-rose-50 dark:border-rose-500/40 dark:text-rose-200"
                    @click="cancel(a.id)"
                >
                    Cancel
                </button>
            </article>
            <p v-if="!items.length" class="text-lg text-slate-600 dark:text-slate-300">No appointments yet.</p>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '@/services/api';
import { useToastStore } from '@/stores/toast';

const items = ref([]);
const loading = ref(true);
const toast = useToastStore();

async function load() {
    loading.value = true;
    try {
        const { data } = await api.get('/appointments');
        items.value = data.data ?? [];
    } finally {
        loading.value = false;
    }
}

async function cancel(id) {
    if (! confirm('Cancel this appointment?')) {
        return;
    }
    try {
        await api.delete(`/appointments/${id}`);
        toast.push('Appointment cancelled.', 'success');
        await load();
    } catch (e) {
        toast.push(e.response?.data?.message || 'Unable to cancel.', 'error');
    }
}

onMounted(load);
</script>
