import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    // Public routes
    {
      path: '/',
      component: () => import('@/components/layouts/PublicLayout.vue'),
      children: [
        {
          path: '',
          name: 'home',
          component: () => import('@/views/public/HomeView.vue'),
        },
        {
          path: 'posts/:slug',
          name: 'post-detail',
          component: () => import('@/views/public/PostDetailView.vue'),
        },
        {
          path: 'pages/:slug',
          name: 'page-detail',
          component: () => import('@/views/public/PageDetailView.vue'),
        },
        {
          path: 'category/:slug',
          name: 'category',
          component: () => import('@/views/public/CategoryView.vue'),
        },
      ],
    },

    // Auth routes
    {
      path: '/admin/login',
      name: 'login',
      component: () => import('@/views/auth/LoginView.vue'),
      meta: { requiresGuest: true },
    },
    {
      path: '/admin/register',
      name: 'register',
      component: () => import('@/views/auth/RegisterView.vue'),
      meta: { requiresGuest: true },
    },

    // Admin routes
    {
      path: '/admin',
      component: () => import('@/components/layouts/DashboardLayout.vue'),
      meta: { requiresAuth: true },
      children: [
        {
          path: '',
          name: 'dashboard',
          component: () => import('@/views/dashboard/DashboardView.vue'),
        },
        {
          path: 'posts',
          name: 'posts',
          component: () => import('@/views/posts/PostsView.vue'),
        },
        {
          path: 'posts/create',
          name: 'posts-create',
          component: () => import('@/views/posts/PostFormView.vue'),
        },
        {
          path: 'posts/:id/edit',
          name: 'posts-edit',
          component: () => import('@/views/posts/PostFormView.vue'),
        },
        {
          path: 'pages',
          name: 'pages',
          component: () => import('@/views/pages/PagesView.vue'),
        },
        {
          path: 'pages/create',
          name: 'pages-create',
          component: () => import('@/views/pages/PageFormView.vue'),
        },
        {
          path: 'pages/:id/edit',
          name: 'pages-edit',
          component: () => import('@/views/pages/PageFormView.vue'),
        },
        {
          path: 'categories',
          name: 'categories',
          component: () => import('@/views/categories/CategoriesView.vue'),
        },
        {
          path: 'tags',
          name: 'tags',
          component: () => import('@/views/tags/TagsView.vue'),
        },
        {
          path: 'media',
          name: 'media',
          component: () => import('@/views/media/MediaView.vue'),
        },
        {
          path: 'users',
          name: 'users',
          component: () => import('@/views/users/UsersView.vue'),
          meta: { requiresRole: ['super_admin', 'admin'] },
        },
        {
          path: 'roles',
          name: 'roles',
          component: () => import('@/views/roles/RolesView.vue'),
          meta: { requiresRole: ['super_admin'] },
        },
        {
          path: 'menus',
          name: 'menus',
          component: () => import('@/views/menus/MenusView.vue'),
        },
        {
          path: 'settings',
          name: 'settings',
          component: () => import('@/views/settings/SettingsView.vue'),
          meta: { requiresRole: ['super_admin', 'admin'] },
        },
        {
          path: 'profile',
          name: 'profile',
          component: () => import('@/views/profile/ProfileView.vue'),
        },
      ],
    },
    {
      path: '/:pathMatch(.*)*',
      name: 'not-found',
      component: () => import('@/views/NotFoundView.vue'),
    },
  ],
})

// Navigation guards
router.beforeEach((to, from, next) => {
  // Skip auth check for public routes (routes without requiresAuth or requiresGuest meta)
  if (!to.meta.requiresAuth && !to.meta.requiresGuest && !to.meta.requiresRole) {
    next()
    return
  }

  const authStore = useAuthStore()

  // Check if route requires authentication
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next({ name: 'login' })
    return
  }

  // Check if route requires guest (not authenticated)
  if (to.meta.requiresGuest && authStore.isAuthenticated) {
    next({ name: 'dashboard' })
    return
  }

  // Check if route requires specific role
  if (to.meta.requiresRole && authStore.isAuthenticated) {
    const requiredRoles = Array.isArray(to.meta.requiresRole)
      ? to.meta.requiresRole
      : [to.meta.requiresRole]

    const hasRequiredRole = requiredRoles.some(role =>
      authStore.hasRole(role)
    )

    if (!hasRequiredRole) {
      next({ name: 'dashboard' })
      return
    }
  }

  next()
})

export default router
