<template>
    <div class="mx-auto max-w-md px-4 py-16">
        <RouterLink to="/login" class="text-base font-semibold text-blue-600 hover:underline">← Back to sign in</RouterLink>
        <div class="dh-card mt-8">
            <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Reset password</h1>
            <p class="mt-2 text-base text-slate-600 dark:text-slate-300">We will email you a reset link if the account exists.</p>
            <form class="mt-6 space-y-4" @submit.prevent="submit">
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input v-model="email" type="email" required class="dh-input" />
                </div>
                <p v-if="message" class="text-base text-teal-700 dark:text-teal-300">{{ message }}</p>
                <p v-if="error" class="text-base text-rose-600">{{ error }}</p>
                <button type="submit" class="dh-btn-primary w-full" :disabled="loading">{{ loading ? 'Sending…' : 'Send link' }}</button>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { RouterLink } from 'vue-router';
import api from '@/services/api';

const email = ref('');
const loading = ref(false);
const message = ref('');
const error = ref('');

async function submit() {
    message.value = '';
    error.value = '';
    loading.value = true;
    try {
        const { data } = await api.post('/auth/forgot-password', { email: email.value });
        message.value = data.message || 'Check your email.';
    } catch (e) {
        error.value = e.response?.data?.message || 'Unable to send reset link.';
    } finally {
        loading.value = false;
    }
}
</script>
