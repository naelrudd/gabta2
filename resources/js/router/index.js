import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const routes = [
  {
    path: '/',
    name: 'home',
    component: () => import('@/views/Home.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/auth/Login.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('@/views/auth/Register.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: '/check-email',
    name: 'check-email',
    component: () => import('@/views/auth/CheckEmail.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: '/verify-email',
    name: 'verify-email',
    component: () => import('@/views/auth/VerifyEmail.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: () => import('@/views/Dashboard.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/classes',
    name: 'classes',
    component: () => import('@/views/classes/Index.vue'),
    meta: { requiresAuth: true, requiresTeacher: true },
  },
  {
    path: '/sessions',
    name: 'sessions',
    component: () => import('@/views/sessions/Index.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/sessions/create',
    name: 'sessions.create',
    component: () => import('@/views/sessions/Create.vue'),
    meta: { requiresAuth: true, requiresTeacher: true },
  },
  {
    path: '/sessions/:id/edit',
    name: 'sessions.edit',
    component: () => import('@/views/sessions/Edit.vue'),
    meta: { requiresAuth: true, requiresTeacher: true },
  },
  {
    path: '/sessions/:id',
    name: 'sessions.show',
    component: () => import('@/views/sessions/Show.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/attendance',
    name: 'attendance',
    component: () => import('@/views/attendance/Index.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/attendance/submit',
    name: 'attendance.submit',
    component: () => import('@/views/attendance/Submit.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/users',
    name: 'users',
    component: () => import('@/views/users/Index.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/admin/users',
    name: 'admin.users',
    component: () => import('@/views/admin/Users.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/dev-tools',
    name: 'dev-tools',
    component: () => import('@/views/DevTools.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  const authStore = useAuthStore();

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next({ name: 'login' });
  } else if (to.meta.requiresAdmin && !authStore.isAdmin) {
    next({ name: 'dashboard' });
  } else if (to.meta.requiresTeacher && !authStore.canManageSessions) {
    next({ name: 'dashboard' });
  } else if ((to.name === 'login' || to.name === 'register') && authStore.isAuthenticated) {
    next({ name: 'dashboard' });
  } else {
    next();
  }
});

export default router;
