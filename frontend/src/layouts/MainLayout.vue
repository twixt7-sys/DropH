<template>
    <div class="flex min-h-screen flex-col md:flex-row">
        <aside
            class="flex shrink-0 flex-col border-b border-slate-200/80 bg-[var(--dh-surface)] px-4 py-6 md:w-64 md:border-b-0 md:border-r dark:border-slate-700/80"
        >
            <RouterLink to="/app/dashboard" class="mb-8 flex items-center gap-2 px-2">
                <span
                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-lg font-bold text-white shadow-sm"
                    >D</span
                >
                <div>
                    <p class="text-lg font-semibold leading-tight text-slate-900 dark:text-white">DropH</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Care, simplified</p>
                </div>
            </RouterLink>

            <nav class="flex flex-1 flex-col gap-1 text-base" aria-label="Main">
                <RouterLink
                    v-for="link in links"
                    :key="link.to"
                    :to="link.to"
                    class="rounded-xl px-3 py-3 font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800"
                    active-class="bg-blue-600 text-white hover:bg-blue-600 dark:hover:bg-blue-600"
                >
                    {{ link.label }}
                </RouterLink>
            </nav>

            <div class="mt-8 space-y-2 border-t border-slate-200 pt-4 dark:border-slate-700">
                <button
                    type="button"
                    class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-left text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                    @click="ui.toggleDark()"
                >
                    <span>Dark mode</span>
                    <span class="text-xs">{{ ui.darkMode ? 'On' : 'Off' }}</span>
                </button>
                <button
                    type="button"
                    class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-left text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                    @click="ui.toggleHighContrast()"
                >
                    <span>High contrast</span>
                    <span class="text-xs">{{ ui.highContrast ? 'On' : 'Off' }}</span>
                </button>
                <button
                    type="button"
                    class="mt-2 w-full rounded-xl bg-slate-900 px-3 py-3 text-base font-semibold text-white dark:bg-white dark:text-slate-900"
                    @click="signOut"
                >
                    Sign out
                </button>
            </div>
        </aside>

        <main class="min-h-screen flex-1 bg-[var(--dh-bg)] px-4 py-8 md:px-10">
            <RouterView />
        </main>

        <ToastStack />
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink, RouterView, useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import { useUiStore } from '@/stores/ui';
import ToastStack from '@/components/ToastStack.vue';

const auth = useAuthStore();
const ui = useUiStore();
const router = useRouter();

const links = computed(() => {
    const role = auth.user?.role;

    if (role === 'patient') {
        return [
            { to: '/app/dashboard', label: 'Home' },
            { to: '/app/book', label: 'Book visit' },
            { to: '/app/history', label: 'My appointments' },
            { to: '/app/profile', label: 'Profile' },
            { to: '/app/notifications', label: 'Notifications' },
        ];
    }

    if (role === 'doctor') {
        return [
            { to: '/app/dashboard', label: 'Home' },
            { to: '/app/doctor/appointments', label: 'Patients' },
            { to: '/app/doctor/schedules', label: 'My schedule' },
            { to: '/app/profile', label: 'Profile' },
            { to: '/app/notifications', label: 'Notifications' },
        ];
    }

    if (role === 'admin' || role === 'staff') {
        return [
            { to: '/app/dashboard', label: 'Home' },
            { to: '/app/admin', label: 'Reports' },
            { to: '/app/admin/doctors', label: 'Doctors' },
            { to: '/app/admin/patients', label: 'Patients' },
            { to: '/app/admin/appointments', label: 'Appointments' },
            { to: '/app/profile', label: 'Profile' },
            { to: '/app/notifications', label: 'Notifications' },
        ];
    }

    return [
        { to: '/app/dashboard', label: 'Home' },
        { to: '/app/profile', label: 'Profile' },
        { to: '/app/notifications', label: 'Notifications' },
    ];
});

async function signOut() {
    await auth.logout();
    router.push({ name: 'login' });
}
</script>
