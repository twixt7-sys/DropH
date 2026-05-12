<template>
    <div class="relative overflow-hidden bg-[var(--dh-bg)]">
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(37,99,235,0.12),_transparent_55%)] dark:bg-[radial-gradient(circle_at_top,_rgba(37,99,235,0.2),_transparent_50%)]"
        />
        <header class="relative mx-auto flex max-w-6xl items-center justify-between px-4 py-6">
            <RouterLink to="/" class="flex items-center gap-2">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-lg font-bold text-white">D</span>
                <span class="text-xl font-semibold text-slate-900 dark:text-white">DropH</span>
            </RouterLink>
            <div class="flex items-center gap-3 text-base">
                <RouterLink class="rounded-xl px-4 py-2 font-medium text-slate-700 hover:bg-white/70 dark:text-slate-200" to="/doctors"
                    >Doctors</RouterLink
                >
                <RouterLink
                    class="rounded-xl bg-blue-600 px-5 py-2.5 font-semibold text-white shadow-sm hover:bg-blue-700"
                    to="/login"
                    >Sign in</RouterLink
                >
            </div>
        </header>

        <main class="relative mx-auto grid max-w-6xl gap-12 px-4 pb-24 pt-10 md:grid-cols-2 md:items-center md:pt-16">
            <div>
                <p class="mb-3 inline-flex rounded-full bg-teal-500/15 px-3 py-1 text-sm font-semibold text-teal-700 dark:text-teal-300">
                    Senior-friendly scheduling
                </p>
                <h1 class="text-4xl font-bold tracking-tight text-slate-900 dark:text-white md:text-5xl md:leading-tight">
                    Hospital visits, without the hassle.
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600 dark:text-slate-300">
                    Book appointments online with clear steps, larger text, and priority support for senior citizens in Philippine healthcare
                    settings.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <RouterLink
                        to="/register"
                        class="rounded-2xl bg-blue-600 px-6 py-3 text-lg font-semibold text-white shadow-md hover:bg-blue-700"
                        >Create account</RouterLink
                    >
                    <RouterLink
                        to="/doctors"
                        class="rounded-2xl border border-slate-300 bg-white px-6 py-3 text-lg font-semibold text-slate-800 hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:hover:bg-slate-800"
                        >Browse doctors</RouterLink
                    >
                </div>
            </div>
            <div class="rounded-3xl border border-slate-200/80 bg-[var(--dh-surface)] p-8 shadow-xl dark:border-slate-700/80">
                <h2 class="text-2xl font-semibold text-slate-900 dark:text-white">Why DropH</h2>
                <ul class="mt-5 space-y-4 text-lg text-slate-600 dark:text-slate-300">
                    <li class="flex gap-3">
                        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-teal-500" />
                        Priority queue awareness for senior patients
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-blue-500" />
                        Simple dashboards for patients, doctors, and staff
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-indigo-500" />
                        Secure sign-in and appointment history in one place
                    </li>
                </ul>
            </div>
        </main>
    </div>
</template>

<script setup>
import { RouterLink } from 'vue-router';
</script>
