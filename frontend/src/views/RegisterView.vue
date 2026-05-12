<template>
    <div class="mx-auto flex min-h-screen max-w-lg flex-col justify-center px-4 py-12">
        <RouterLink to="/" class="mb-8 text-center text-2xl font-bold text-slate-900 dark:text-white">DropH</RouterLink>
        <div class="rounded-3xl border border-slate-200 bg-[var(--dh-surface)] p-8 shadow-sm dark:border-slate-700">
            <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Create your patient account</h1>
            <p class="mt-2 text-base text-slate-600 dark:text-slate-300">Large fields, plain language, and optional senior flag.</p>
            <form class="mt-8 grid gap-4" @submit.prevent="submit">
                <div>
                    <label class="mb-1 block text-sm font-medium">Full name</label>
                    <input v-model="form.name" required class="dh-input" />
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input v-model="form.email" type="email" required class="dh-input" />
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Phone (optional)</label>
                    <input v-model="form.phone_number" class="dh-input" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Password</label>
                        <input v-model="form.password" type="password" required class="dh-input" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Confirm</label>
                        <input v-model="form.password_confirmation" type="password" required class="dh-input" />
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Birthdate (optional)</label>
                    <input v-model="form.birthdate" type="date" class="dh-input" />
                </div>
                <label class="flex items-start gap-3 text-base text-slate-700 dark:text-slate-200">
                    <input v-model="form.is_senior" type="checkbox" class="mt-1 h-5 w-5 rounded border-slate-400" />
                    I am a senior citizen (60+) or need priority assistance
                </label>
                <p v-if="error" class="text-base text-rose-600">{{ error }}</p>
                <button type="submit" class="dh-btn-primary w-full" :disabled="loading">
                    {{ loading ? 'Creating…' : 'Register' }}
                </button>
            </form>
            <p class="mt-6 text-center text-base text-slate-600">
                Already registered?
                <RouterLink class="font-semibold text-blue-600 hover:underline" to="/login">Sign in</RouterLink>
            </p>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { RouterLink, useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const form = reactive({
    name: '',
    email: '',
    phone_number: '',
    password: '',
    password_confirmation: '',
    birthdate: '',
    is_senior: false,
});

const loading = ref(false);
const error = ref('');

async function submit() {
    error.value = '';
    loading.value = true;
    try {
        await auth.register({ ...form, device_name: 'web' });
        router.push('/app/dashboard');
    } catch (e) {
        const msg = e.response?.data?.errors;
        error.value = msg ? Object.values(msg).flat().join(' ') : e.response?.data?.message || 'Registration failed.';
    } finally {
        loading.value = false;
    }
}
</script>
