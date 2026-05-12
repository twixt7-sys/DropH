<template>
    <div class="space-y-8">
        <header>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Hello, {{ auth.user?.name }}</h1>
            <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">{{ subtitle }}</p>
        </header>

        <div v-if="auth.user?.role === 'patient'" class="grid gap-4 md:grid-cols-3">
            <RouterLink to="/app/book" class="dh-card hover:border-blue-400">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Next step</p>
                <p class="mt-2 text-xl font-semibold text-slate-900 dark:text-white">Book a visit</p>
                <p class="mt-2 text-base text-slate-600 dark:text-slate-300">Choose a doctor and open slot.</p>
            </RouterLink>
            <div class="dh-card">
                <p class="text-sm font-semibold uppercase tracking-wide text-teal-600">Profile</p>
                <p class="mt-2 text-xl font-semibold text-slate-900 dark:text-white">Senior priority</p>
                <p class="mt-2 text-base text-slate-600 dark:text-slate-300">
                    {{ auth.user?.patient?.is_senior ? 'You are marked for priority scheduling.' : 'Update birthdate to auto-detect senior status.' }}
                </p>
            </div>
            <RouterLink to="/app/history" class="dh-card hover:border-blue-400">
                <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">History</p>
                <p class="mt-2 text-xl font-semibold text-slate-900 dark:text-white">Appointments</p>
                <p class="mt-2 text-base text-slate-600 dark:text-slate-300">Reschedule or cancel when plans change.</p>
            </RouterLink>
        </div>

        <div v-else-if="auth.user?.role === 'doctor'" class="grid gap-4 md:grid-cols-2">
            <RouterLink to="/app/doctor/appointments" class="dh-card hover:border-blue-400">
                <p class="text-xl font-semibold text-slate-900 dark:text-white">Today’s patients</p>
                <p class="mt-2 text-base text-slate-600 dark:text-slate-300">Review requests and confirm visits.</p>
            </RouterLink>
            <RouterLink to="/app/doctor/schedules" class="dh-card hover:border-blue-400">
                <p class="text-xl font-semibold text-slate-900 dark:text-white">Clinic hours</p>
                <p class="mt-2 text-base text-slate-600 dark:text-slate-300">Publish availability for booking.</p>
            </RouterLink>
        </div>

        <div v-else-if="auth.user?.role === 'admin' || auth.user?.role === 'staff'" class="grid gap-4 md:grid-cols-2">
            <RouterLink to="/app/admin" class="dh-card hover:border-blue-400">
                <p class="text-xl font-semibold text-slate-900 dark:text-white">Operations overview</p>
                <p class="mt-2 text-base text-slate-600 dark:text-slate-300">Live counts and status mix.</p>
            </RouterLink>
            <RouterLink to="/app/admin/appointments" class="dh-card hover:border-blue-400">
                <p class="text-xl font-semibold text-slate-900 dark:text-white">Appointment monitor</p>
                <p class="mt-2 text-base text-slate-600 dark:text-slate-300">Hospital-wide schedule visibility.</p>
            </RouterLink>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();

const subtitle = computed(() => {
    const role = auth.user?.role;
    if (role === 'patient') {
        return 'Your care journey stays organized here.';
    }
    if (role === 'doctor') {
        return 'Manage visits with clarity for you and your patients.';
    }
    if (role === 'admin' || role === 'staff') {
        return 'Keep the hospital schedule healthy and transparent.';
    }

    return 'Welcome to DropH.';
});
</script>
