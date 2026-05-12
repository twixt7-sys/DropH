<template>
    <div class="mx-auto max-w-xl space-y-8">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Profile</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">Keep your contact details current.</p>
        </header>

        <form class="dh-card space-y-4" @submit.prevent="save">
            <div>
                <label class="mb-1 block text-sm font-medium">Name</label>
                <input v-model="form.name" class="dh-input" required />
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Phone</label>
                <input v-model="form.phone_number" class="dh-input" />
            </div>
            <template v-if="auth.user?.patient">
                <div>
                    <label class="mb-1 block text-sm font-medium">Birthdate</label>
                    <input v-model="form.birthdate" type="date" class="dh-input" />
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Gender</label>
                    <input v-model="form.gender" class="dh-input" />
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Address</label>
                    <textarea v-model="form.address" rows="3" class="dh-input"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Emergency contact</label>
                    <input v-model="form.emergency_contact" class="dh-input" />
                </div>
            </template>
            <p v-if="message" class="text-base text-teal-700">{{ message }}</p>
            <button type="submit" class="dh-btn-primary" :disabled="saving">{{ saving ? 'Saving…' : 'Save changes' }}</button>
        </form>

        <form class="dh-card space-y-4" @submit.prevent="savePassword">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">Change password</h2>
            <div>
                <label class="mb-1 block text-sm font-medium">Current password</label>
                <input v-model="pw.current_password" type="password" class="dh-input" required />
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">New password</label>
                <input v-model="pw.password" type="password" class="dh-input" required />
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Confirm new password</label>
                <input v-model="pw.password_confirmation" type="password" class="dh-input" required />
            </div>
            <p v-if="pwMessage" class="text-base text-teal-700">{{ pwMessage }}</p>
            <button type="submit" class="dh-btn-ghost w-full" :disabled="pwSaving">{{ pwSaving ? 'Updating…' : 'Update password' }}</button>
        </form>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { useAuthStore } from '@/stores/auth';
import api from '@/services/api';

const auth = useAuthStore();

const form = reactive({
    name: '',
    phone_number: '',
    birthdate: '',
    gender: '',
    address: '',
    emergency_contact: '',
});

const pw = reactive({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const saving = ref(false);
const message = ref('');
const pwSaving = ref(false);
const pwMessage = ref('');

onMounted(() => {
    syncForm();
});

function syncForm() {
    const u = auth.user;
    if (! u) {
        return;
    }
    form.name = u.name || '';
    form.phone_number = u.phone_number || '';
    if (u.patient) {
        form.birthdate = u.patient.birthdate || '';
        form.gender = u.patient.gender || '';
        form.address = u.patient.address || '';
        form.emergency_contact = u.patient.emergency_contact || '';
    }
}

async function save() {
    message.value = '';
    saving.value = true;
    try {
        const { data } = await api.put('/profile', { ...form });
        auth.user = data.data ?? data;
        syncForm();
        message.value = 'Profile updated.';
    } finally {
        saving.value = false;
    }
}

async function savePassword() {
    pwMessage.value = '';
    pwSaving.value = true;
    try {
        await api.put('/profile/password', { ...pw });
        pw.current_password = '';
        pw.password = '';
        pw.password_confirmation = '';
        pwMessage.value = 'Password updated.';
    } catch (e) {
        pwMessage.value = e.response?.data?.message || 'Unable to update password.';
    } finally {
        pwSaving.value = false;
    }
}
</script>
