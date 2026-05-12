<template>
    <div class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-12">
        <RouterLink to="/" class="mb-10 text-center text-2xl font-bold text-slate-900 dark:text-white">DropH</RouterLink>
        <div class="rounded-3xl border border-slate-200 bg-[var(--dh-surface)] p-8 shadow-sm dark:border-slate-700">
            <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Welcome back</h1>
            <p class="mt-2 text-base text-slate-600 dark:text-slate-300">Sign in to manage your appointments.</p>
            <form class="mt-8 space-y-5" @submit.prevent="submit">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-200" for="email">Email</label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        autocomplete="username"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-lg outline-none ring-blue-500/30 focus:ring-4 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                    />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-200" for="password">Password</label>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-lg outline-none ring-blue-500/30 focus:ring-4 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                    />
                </div>
                <p v-if="error" class="text-base text-rose-600">{{ error }}</p>
                <button
                    type="submit"
                    class="w-full rounded-2xl bg-blue-600 py-3.5 text-lg font-semibold text-white shadow hover:bg-blue-700 disabled:opacity-50"
                    :disabled="loading"
                >
                    {{ loading ? 'Signing in…' : 'Sign in' }}
                </button>
            </form>
            <p class="mt-6 text-center text-base text-slate-600 dark:text-slate-300">
                <RouterLink class="font-semibold text-blue-600 hover:underline" to="/forgot-password">Forgot password?</RouterLink>
            </p>
            <p class="mt-4 text-center text-base text-slate-600 dark:text-slate-300">
                New here?
                <RouterLink class="font-semibold text-blue-600 hover:underline" to="/register">Create an account</RouterLink>
            </p>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();
const route = useRoute();

const form = reactive({
    email: '',
    password: '',
});

const loading = ref(false);
const error = ref('');

async function submit() {
    error.value = '';
    loading.value = true;
    try {
        await auth.login({ ...form, device_name: 'web' });
        const redirect = route.query.redirect || '/app/dashboard';
        router.push(typeof redirect === 'string' ? redirect : '/app/dashboard');
    } catch (e) {
        error.value = e.response?.data?.message || 'Unable to sign in.';
    } finally {
        loading.value = false;
    }
}
</script>
