# Frontend Structure (Vue.js 3)

## Complete Directory Structure

```
frontend/
├── public/
│   ├── favicon.ico
│   └── logo.png
├── src/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── main.css
│   │   │   └── tailwind.css
│   │   ├── images/
│   │   │   ├── logo.svg
│   │   │   └── placeholder.png
│   │   └── icons/
│   ├── components/
│   │   ├── common/
│   │   │   ├── AppButton.vue
│   │   │   ├── AppInput.vue
│   │   │   ├── AppSelect.vue
│   │   │   ├── AppTextarea.vue
│   │   │   ├── AppModal.vue
│   │   │   ├── AppAlert.vue
│   │   │   ├── AppBadge.vue
│   │   │   ├── AppPagination.vue
│   │   │   ├── AppTable.vue
│   │   │   ├── AppCard.vue
│   │   │   ├── AppDropdown.vue
│   │   │   └── AppLoading.vue
│   │   ├── forms/
│   │   │   ├── FormField.vue
│   │   │   ├── FormGroup.vue
│   │   │   ├── FormError.vue
│   │   │   ├── ImageUploader.vue
│   │   │   ├── FileUploader.vue
│   │   │   └── RichTextEditor.vue
│   │   ├── layout/
│   │   │   ├── AppHeader.vue
│   │   │   ├── AppSidebar.vue
│   │   │   ├── AppFooter.vue
│   │   │   ├── Breadcrumb.vue
│   │   │   └── UserMenu.vue
│   │   ├── media/
│   │   │   ├── MediaLibrary.vue
│   │   │   ├── MediaGrid.vue
│   │   │   ├── MediaItem.vue
│   │   │   └── MediaUploadModal.vue
│   │   ├── content/
│   │   │   ├── ContentList.vue
│   │   │   ├── ContentTable.vue
│   │   │   ├── StatusBadge.vue
│   │   │   └── CategorySelect.vue
│   │   └── dashboard/
│   │       ├── StatCard.vue
│   │       ├── RecentActivity.vue
│   │       └── QuickActions.vue
│   ├── composables/
│   │   ├── useAuth.js
│   │   ├── useApi.js
│   │   ├── useNotification.js
│   │   ├── useModal.js
│   │   ├── usePagination.js
│   │   ├── useForm.js
│   │   └── usePermission.js
│   ├── layouts/
│   │   ├── AuthLayout.vue
│   │   ├── DashboardLayout.vue
│   │   └── BlankLayout.vue
│   ├── pages/
│   │   ├── auth/
│   │   │   ├── Login.vue
│   │   │   ├── ForgotPassword.vue
│   │   │   └── ResetPassword.vue
│   │   ├── dashboard/
│   │   │   └── Index.vue
│   │   ├── pages/
│   │   │   ├── Index.vue
│   │   │   ├── Create.vue
│   │   │   ├── Edit.vue
│   │   │   └── components/
│   │   │       ├── PageForm.vue
│   │   │       └── SeoSettings.vue
│   │   ├── posts/
│   │   │   ├── Index.vue
│   │   │   ├── Create.vue
│   │   │   ├── Edit.vue
│   │   │   └── components/
│   │   │       ├── PostForm.vue
│   │   │       ├── CategoryManager.vue
│   │   │       └── TagInput.vue
│   │   ├── media/
│   │   │   └── Index.vue
│   │   ├── navigation/
│   │   │   ├── Index.vue
│   │   │   └── components/
│   │   │       ├── MenuBuilder.vue
│   │   │       └── MenuItemForm.vue
│   │   ├── users/
│   │   │   ├── Index.vue
│   │   │   ├── Create.vue
│   │   │   ├── Edit.vue
│   │   │   └── Profile.vue
│   │   ├── roles/
│   │   │   ├── Index.vue
│   │   │   ├── Create.vue
│   │   │   └── Edit.vue
│   │   ├── settings/
│   │   │   ├── Index.vue
│   │   │   └── components/
│   │   │       ├── GeneralSettings.vue
│   │   │       ├── EmailSettings.vue
│   │   │       └── SocialSettings.vue
│   │   └── errors/
│   │       ├── 403.vue
│   │       ├── 404.vue
│   │       └── 500.vue
│   ├── router/
│   │   ├── index.js
│   │   ├── guards.js
│   │   └── routes/
│   │       ├── auth.js
│   │       ├── dashboard.js
│   │       ├── content.js
│   │       ├── users.js
│   │       └── settings.js
│   ├── stores/
│   │   ├── auth.js
│   │   ├── user.js
│   │   ├── page.js
│   │   ├── post.js
│   │   ├── category.js
│   │   ├── media.js
│   │   ├── menu.js
│   │   └── setting.js
│   ├── utils/
│   │   ├── api.js
│   │   ├── axios.js
│   │   ├── constants.js
│   │   ├── helpers.js
│   │   ├── validators.js
│   │   └── permissions.js
│   ├── App.vue
│   └── main.js
├── .env.example
├── .env.local
├── .gitignore
├── index.html
├── package.json
├── postcss.config.js
├── tailwind.config.js
├── vite.config.js
└── README.md
```

## Key Configuration Files

### 1. vite.config.js
```javascript
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import path from 'path'

export default defineConfig({
  plugins: [vue()],
  resolve: {
    alias: {
      '@': path.resolve(__dirname, './src'),
    },
  },
  server: {
    port: 5173,
    proxy: {
      '/api': {
        target: 'http://localhost:8000',
        changeOrigin: true,
      },
    },
  },
})
```

### 2. tailwind.config.js
```javascript
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#f0f9ff',
          100: '#e0f2fe',
          500: '#0ea5e9',
          600: '#0284c7',
          700: '#0369a1',
        },
      },
    },
  },
  plugins: [],
}
```

### 3. .env.local
```env
VITE_API_URL=http://localhost:8000
VITE_APP_NAME=Kalimah CMS
VITE_API_TIMEOUT=30000
```

### 4. src/utils/axios.js
```javascript
import axios from 'axios'

const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_URL,
  withCredentials: true,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
})

// Request interceptor
apiClient.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => Promise.reject(error)
)

// Response interceptor
apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

export default apiClient
```

### 5. src/router/index.js
```javascript
import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    // Routes will be imported from separate files
  ],
})

router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()
  
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
  } else if (to.meta.guest && authStore.isAuthenticated) {
    next('/dashboard')
  } else {
    next()
  }
})

export default router
```

### 6. src/main.js
```javascript
import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import Toast from 'vue-toastification'
import 'vue-toastification/dist/index.css'
import './assets/css/tailwind.css'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)
app.use(Toast, {
  position: 'top-right',
  timeout: 3000,
})

app.mount('#app')
```

## Component Naming Convention

- **App**: Prefix for global reusable components (AppButton, AppInput)
- **Base**: Prefix for base components (BaseCard, BaseTable)
- **The**: Prefix for single-instance components (TheHeader, TheSidebar)
- **Feature-specific**: Named by feature (UserList, PostForm)

## State Management Pattern

Using Pinia with composition API:
- One store per feature/entity
- Actions for async operations
- Getters for computed state
- Direct state access for simple values

## Styling Approach

- Tailwind CSS for utility classes
- Component-scoped styles when needed
- Global styles in assets/css/
- Design system tokens in tailwind.config.js
