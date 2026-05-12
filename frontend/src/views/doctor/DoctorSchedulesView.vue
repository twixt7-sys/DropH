<template>
    <div class="space-y-8">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Your published slots</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">Patients book against these windows.</p>
        </header>

        <form class="dh-card grid gap-4 md:grid-cols-2" @submit.prevent="add">
            <h2 class="md:col-span-2 text-xl font-semibold text-slate-900 dark:text-white">Add slot</h2>
            <input v-model="form.available_date" type="date" required class="dh-input" />
            <div class="grid grid-cols-2 gap-3 md:col-span-2">
                <input v-model="form.start_time" type="time" required class="dh-input" />
                <input v-model="form.end_time" type="time" required class="dh-input" />
            </div>
            <input v-model.number="form.max_patients" type="number" min="1" max="50" placeholder="Max patients" class="dh-input md:col-span-2" />
            <button type="submit" class="dh-btn-primary md:col-span-2" :disabled="saving">{{ saving ? 'Saving…' : 'Add slot' }}</button>
        </form>

        <div class="space-y-3">
            <article v-for="s in slots" :key="s.id" class="dh-card flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xl font-semibold text-slate-900 dark:text-white">{{ s.available_date }}</p>
                    <p class="text-lg text-slate-600 dark:text-slate-300">{{ s.start_time }} – {{ s.end_time }} · {{ s.booked_count ?? 0 }}/{{ s.max_patients }} booked</p>
                </div>
                <button type="button" class="text-rose-600 hover:underline" @click="remove(s.id)">Delete</button>
            </article>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import api from '@/services/api';
import { useToastStore } from '@/stores/toast';

const slots = ref([]);
const saving = ref(false);
const toast = useToastStore();

const form = reactive({
    available_date: '',
    start_time: '',
    end_time: '',
    max_patients: 8,
});

async function load() {
    const { data } = await api.get('/doctor/schedules');
    slots.value = data.data ?? [];
}

async function add() {
    saving.value = true;
    try {
        await api.post('/doctor/schedules', {
            available_date: form.available_date,
            start_time: form.start_time,
            end_time: form.end_time,
            max_patients: form.max_patients || 8,
        });
        toast.push('Slot added.', 'success');
        Object.assign(form, { available_date: '', start_time: '', end_time: '', max_patients: 8 });
        await load();
    } catch (e) {
        toast.push(e.response?.data?.message || 'Unable to add slot.', 'error');
    } finally {
        saving.value = false;
    }
}

async function remove(id) {
    if (! confirm('Delete this slot?')) {
        return;
    }
    await api.delete(`/doctor/schedules/${id}`);
    toast.push('Removed.', 'info');
    await load();
}

onMounted(load);
</script>
