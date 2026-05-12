import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '@/services/api';

function unwrapResource(payload) {
    if (! payload || typeof payload !== 'object') {
        return payload;
    }

    return payload.data ?? payload;
}

const TOKEN_KEY = 'droph_token';

export const useAuthStore = defineStore('auth', () => {
    const token = ref(localStorage.getItem(TOKEN_KEY) || '');
    const user = ref(null);
    const loading = ref(false);

    const isAuthenticated = computed(() => Boolean(token.value));

    function setSession(newToken, newUser) {
        token.value = newToken;
        user.value = newUser;
        if (newToken) {
            localStorage.setItem(TOKEN_KEY, newToken);
        } else {
            localStorage.removeItem(TOKEN_KEY);
        }
    }

    async function fetchUser() {
        if (! token.value) {
            return null;
        }
        loading.value = true;
        try {
            const { data } = await api.get('/auth/user');
            user.value = unwrapResource(data);
            return user.value;
        } catch {
            setSession('', null);
            return null;
        } finally {
            loading.value = false;
        }
    }

    async function login(payload) {
        const { data } = await api.post('/auth/login', payload);
        setSession(data.token, unwrapResource(data.user));
        return data;
    }

    async function register(payload) {
        const { data } = await api.post('/auth/register', payload);
        setSession(data.token, unwrapResource(data.user));
        return data;
    }

    async function logout() {
        try {
            await api.post('/auth/logout');
        } catch {
            /* ignore */
        }
        setSession('', null);
    }

    function hasRole(...roles) {
        const r = user.value?.role;
        if (! r) {
            return false;
        }

        return roles.includes(r);
    }

    return {
        token,
        user,
        loading,
        isAuthenticated,
        setSession,
        fetchUser,
        login,
        register,
        logout,
        hasRole,
    };
});
