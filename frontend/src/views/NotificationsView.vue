<template>
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Notifications</h1>
                <p class="mt-2 text-lg text-slate-600 dark:text-slate-300">Updates about your care journey.</p>
            </div>
            <button type="button" class="dh-btn-ghost" @click="markAll">Mark all read</button>
        </header>

        <div class="space-y-3">
            <article
                v-for="n in items"
                :key="n.id"
                class="dh-card flex flex-col gap-2 border-l-4 border-l-blue-500"
                :class="{ 'opacity-70': n.is_read }"
            >
                <p class="text-lg text-slate-900 dark:text-white">{{ n.message }}</p>
                <p class="text-sm text-slate-500">{{ n.created_at }}</p>
                <button v-if="!n.is_read" type="button" class="self-start text-base font-semibold text-blue-600 hover:underline" @click="markOne(n.id)">
                    Mark read
                </button>
            </article>
            <p v-if="!items.length" class="text-lg text-slate-600">You are all caught up.</p>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import api from '@/services/api';

const items = ref([]);

async function load() {
    const { data } = await api.get('/notifications');
    items.value = data.data ?? [];
}

async function markOne(id) {
    await api.post(`/notifications/${id}/read`);
    await load();
}

async function markAll() {
    await api.post('/notifications/read-all');
    await load();
}

onMounted(load);
</script>
