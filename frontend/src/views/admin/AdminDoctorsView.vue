<template>
    <div class="space-y-8">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Doctors</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">Maintain your medical staff directory.</p>
        </header>

        <form class="dh-card grid gap-4 md:grid-cols-2" @submit.prevent="create">
            <h2 class="md:col-span-2 text-xl font-semibold text-slate-900 dark:text-white">Add doctor</h2>
            <input v-model="form.name" placeholder="Name" required class="dh-input" />
            <input v-model="form.specialization" placeholder="Specialization" required class="dh-input" />
            <input v-model="form.email" type="email" placeholder="Email" required class="dh-input md:col-span-2" />
            <input v-model="form.phone_number" placeholder="Phone" class="dh-input md:col-span-2" />
            <button type="submit" class="dh-btn-primary md:col-span-2" :disabled="creating">{{ creating ? 'Saving…' : 'Add doctor' }}</button>
        </form>

        <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-[var(--dh-surface)] dark:border-slate-700">
            <table class="min-w-full text-left text-base">
                <thead class="bg-slate-50 text-sm font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Specialization</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="d in doctors" :key="d.id" class="border-t border-slate-100 dark:border-slate-700">
                        <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">{{ d.name }}</td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ d.specialization }}</td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ d.email }}</td>
                        <td class="px-4 py-3 text-right">
                            <button type="button" class="text-rose-600 hover:underline" @click="remove(d.id)">Remove</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import api from '@/services/api';
import { useToastStore } from '@/stores/toast';

const doctors = ref([]);
const creating = ref(false);
const toast = useToastStore();

const form = reactive({
    name: '',
    specialization: '',
    email: '',
    phone_number: '',
});

async function load() {
    const { data } = await api.get('/admin/doctors');
    doctors.value = data.data ?? [];
}

async function create() {
    creating.value = true;
    try {
        await api.post('/admin/doctors', { ...form });
        toast.push('Doctor added.', 'success');
        Object.assign(form, { name: '', specialization: '', email: '', phone_number: '' });
        await load();
    } catch (e) {
        toast.push(e.response?.data?.message || 'Unable to add doctor.', 'error');
    } finally {
        creating.value = false;
    }
}

async function remove(id) {
    if (! confirm('Remove this doctor?')) {
        return;
    }
    await api.delete(`/admin/doctors/${id}`);
    toast.push('Doctor removed.', 'info');
    await load();
}

onMounted(load);
</script>
