import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: () => import('../views/Home.vue'),
  },
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/Login.vue'),
    meta: { guest: true },
  },
  {
    path: '/register',
    name: 'Register',
    component: () => import('../views/Register.vue'),
    meta: { guest: true },
  },
  {
    path: '/dashboard',
    name: 'Dashboard',
    component: () => import('../views/Dashboard.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/admin',
    name: 'AdminDashboard',
    component: () => import('../views/admin/AdminDashboard.vue'),
    meta: { requiresAuth: true, role: 'admin' },
  },
  {
    path: '/supervisor',
    name: 'SupervisorDashboard',
    component: () => import('../views/supervisor/SupervisorDashboard.vue'),
    meta: { requiresAuth: true, role: 'supervisor' },
  },
  {
    path: '/my-exams',
    name: 'MyExams',
    component: () => import('../views/user/MyExams.vue'),
    meta: { requiresAuth: true, role: 'user' },
  },
  {
    path: '/exams',
    name: 'PublicExams',
    component: () => import('../views/PublicExams.vue'),
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: () => import('../views/NotFound.vue'),
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Navigation guards
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  // Check if route requires authentication
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
    return
  }

  // Check if route is for guests only
  if (to.meta.guest && authStore.isAuthenticated) {
    next('/dashboard')
    return
  }

  // Check role-based access
  if (to.meta.role && authStore.userRole !== to.meta.role) {
    next('/dashboard')
    return
  }

  next()
})

export default router