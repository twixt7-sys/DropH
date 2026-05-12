import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            name: 'home',
            component: () => import('@/views/LandingView.vue'),
        },
        {
            path: '/login',
            name: 'login',
            component: () => import('@/views/LoginView.vue'),
            meta: { guest: true },
        },
        {
            path: '/register',
            name: 'register',
            component: () => import('@/views/RegisterView.vue'),
            meta: { guest: true },
        },
        {
            path: '/forgot-password',
            name: 'forgot-password',
            component: () => import('@/views/ForgotPasswordView.vue'),
            meta: { guest: true },
        },
        {
            path: '/doctors',
            name: 'doctors',
            component: () => import('@/views/PublicDoctorsView.vue'),
        },
        {
            path: '/app',
            component: () => import('@/layouts/MainLayout.vue'),
            meta: { requiresAuth: true },
            children: [
                { path: '', redirect: { name: 'dashboard' } },
                {
                    path: 'dashboard',
                    name: 'dashboard',
                    component: () => import('@/views/DashboardView.vue'),
                },
                {
                    path: 'book',
                    name: 'book',
                    component: () => import('@/views/BookAppointmentView.vue'),
                    meta: { roles: ['patient'] },
                },
                {
                    path: 'history',
                    name: 'history',
                    component: () => import('@/views/AppointmentHistoryView.vue'),
                    meta: { roles: ['patient'] },
                },
                {
                    path: 'profile',
                    name: 'profile',
                    component: () => import('@/views/ProfileView.vue'),
                },
                {
                    path: 'notifications',
                    name: 'notifications',
                    component: () => import('@/views/NotificationsView.vue'),
                },
                {
                    path: 'doctor/appointments',
                    name: 'doctor-appointments',
                    component: () => import('@/views/doctor/DoctorAppointmentsView.vue'),
                    meta: { roles: ['doctor'] },
                },
                {
                    path: 'doctor/schedules',
                    name: 'doctor-schedules',
                    component: () => import('@/views/doctor/DoctorSchedulesView.vue'),
                    meta: { roles: ['doctor'] },
                },
                {
                    path: 'admin',
                    name: 'admin-dashboard',
                    component: () => import('@/views/admin/AdminDashboardView.vue'),
                    meta: { roles: ['admin', 'staff'] },
                },
                {
                    path: 'admin/doctors',
                    name: 'admin-doctors',
                    component: () => import('@/views/admin/AdminDoctorsView.vue'),
                    meta: { roles: ['admin', 'staff'] },
                },
                {
                    path: 'admin/patients',
                    name: 'admin-patients',
                    component: () => import('@/views/admin/AdminPatientsView.vue'),
                    meta: { roles: ['admin', 'staff'] },
                },
                {
                    path: 'admin/appointments',
                    name: 'admin-appointments',
                    component: () => import('@/views/admin/AdminAppointmentsView.vue'),
                    meta: { roles: ['admin', 'staff'] },
                },
            ],
        },
        // Catch unknown paths (not `/` — use `.+` so we never redirect `/` in a loop)
        { path: '/:pathMatch(.+)', redirect: '/' },
    ],
});

router.beforeEach(async (to) => {
    const auth = useAuthStore();

    if (to.meta.requiresAuth) {
        if (! auth.isAuthenticated) {
            return { name: 'login', query: { redirect: to.fullPath } };
        }
        if (! auth.user) {
            await auth.fetchUser();
        }
        if (! auth.user) {
            return { name: 'login', query: { redirect: to.fullPath } };
        }
    }

    if (to.meta.guest && auth.isAuthenticated) {
        if (! auth.user) {
            await auth.fetchUser();
        }
        if (auth.user) {
            return { name: 'dashboard' };
        }
    }

    if (to.meta.roles?.length) {
        const ok = to.meta.roles.some((r) => auth.hasRole(r));
        if (! ok) {
            return { name: 'dashboard' };
        }
    }

    return true;
});

export default router;
