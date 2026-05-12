<template>
    <div class="mx-auto max-w-3xl space-y-8">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Book an appointment</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">Pick a doctor, then choose an open slot.</p>
        </header>

        <div class="dh-card space-y-4">
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Doctor</label>
            <select v-model="doctorId" class="dh-input">
                <option disabled value="">Select a doctor</option>
                <option v-for="d in doctors" :key="d.id" :value="d.id">{{ d.name }} — {{ d.specialization }}</option>
            </select>

            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Available slot</label>
            <select v-model="scheduleId" class="dh-input" :disabled="!schedules.length">
                <option disabled value="">Select a schedule</option>
                <option v-for="s in schedules" :key="s.id" :value="s.id">
                    {{ s.available_date }} · {{ s.start_time }}–{{ s.end_time }} · {{ s.booked_count ?? 0 }}/{{ s.max_patients }} booked
                </option>
            </select>

            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Notes (optional)</label>
            <textarea v-model="notes" rows="3" class="dh-input" placeholder="Symptoms or requests"></textarea>

            <p v-if="error" class="text-base text-rose-600">{{ error }}</p>
            <button type="button" class="dh-btn-primary" :disabled="submitting" @click="book">Confirm booking</button>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import api from '@/services/api';
import { useToastStore } from '@/stores/toast';

const router = useRouter();
const toast = useToastStore();

const doctors = ref([]);
const schedules = ref([]);
const doctorId = ref('');
const scheduleId = ref('');
const notes = ref('');
const submitting = ref(false);
const error = ref('');

onMounted(async () => {
    const { data } = await api.get('/doctors');
    doctors.value = data.data ?? [];
});

watch(doctorId, () => {
    scheduleId.value = '';
    schedules.value = [];
    loadSchedules();
});

async function loadSchedules() {
    if (! doctorId.value) {
        return;
    }
    const { data } = await api.get('/doctors/schedules', { params: { doctor_id: doctorId.value } });
    schedules.value = data.data ?? [];
}

async function book() {
    error.value = '';
    if (! doctorId.value || ! scheduleId.value) {
        error.value = 'Please select a doctor and schedule.';
        return;
    }
    submitting.value = true;
    try {
        await api.post('/appointments/book', {
            doctor_id: Number(doctorId.value),
            schedule_id: Number(scheduleId.value),
            notes: notes.value || null,
        });
        toast.push('Appointment requested.', 'success');
        router.push({ name: 'history' });
    } catch (e) {
        error.value = e.response?.data?.message || 'Could not book.';
        toast.push(error.value, 'error');
    } finally {
        submitting.value = false;
    }
}
</script>
