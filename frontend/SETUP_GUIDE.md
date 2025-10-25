# Frontend Setup Guide - Kalimah CMS

## Tahap 1: Project Setup & Konfigurasi Dasar ✅

Tahap pertama telah selesai dengan berhasil! Berikut adalah ringkasan dari apa yang telah disetup:

## 🎯 Yang Telah Dikerjakan

### 1. Project Setup
- ✅ Vue.js 3 dengan Vite
- ✅ TailwindCSS untuk styling
- ✅ Vue Router untuk routing
- ✅ Pinia untuk state management
- ✅ Axios untuk HTTP client

### 2. Struktur Folder
```
frontend/
├── src/
│   ├── api/               # API services
│   │   ├── client.js      # Axios instance dengan interceptors
│   │   └── auth.js        # Authentication API
│   ├── assets/
│   │   └── css/
│   │       └── main.css   # TailwindCSS & custom styles
│   ├── components/
│   │   ├── common/        # Common components
│   │   ├── forms/         # Form components
│   │   └── layouts/       # Layout components
│   │       ├── AuthLayout.vue
│   │       └── DashboardLayout.vue
│   ├── composables/       # Vue composables
│   ├── router/
│   │   └── index.js       # Vue Router configuration
│   ├── stores/
│   │   └── auth.js        # Authentication store (Pinia)
│   ├── utils/             # Utility functions
│   ├── views/             # Page components
│   │   ├── auth/          # Login, Register
│   │   ├── dashboard/     # Dashboard
│   │   ├── posts/         # Posts management
│   │   ├── pages/         # Pages management
│   │   ├── categories/    # Categories management
│   │   ├── tags/          # Tags management
│   │   ├── media/         # Media library
│   │   ├── users/         # Users management
│   │   ├── roles/         # Roles management
│   │   ├── menus/         # Menus management
│   │   └── settings/      # Settings
│   ├── App.vue
│   └── main.js
├── .env                   # Environment variables
├── vite.config.js         # Vite configuration
├── tailwind.config.js     # TailwindCSS configuration
└── postcss.config.js      # PostCSS configuration
```

### 3. Konfigurasi

#### API Client (`src/api/client.js`)
- Axios instance dengan base URL
- Request interceptor untuk menambahkan auth token
- Response interceptor untuk handle errors (401, 403, 404, 422, 500)
- Automatic redirect ke login jika unauthorized

#### Authentication Store (`src/stores/auth.js`)
- State: user, token, isLoading, error
- Getters: isAuthenticated, currentUser, hasRole
- Actions: login, register, logout, fetchUser
- Persistent auth dengan localStorage

#### Router (`src/router/index.js`)
- Route guards untuk authentication
- Role-based access control
- Protected routes untuk dashboard
- Guest routes untuk auth pages

#### Layouts
1. **AuthLayout** - Layout untuk halaman login/register
2. **DashboardLayout** - Layout utama dengan sidebar dan navbar
   - Responsive sidebar
   - Dynamic menu berdasarkan role
   - User info display
   - Logout functionality

### 4. TailwindCSS Custom Styles
- Custom button classes (btn-primary, btn-secondary, btn-danger)
- Input field styling
- Card component
- Responsive design utilities

## 📦 Dependencies

### Production
- `vue` - Vue.js framework
- `vue-router` - Routing
- `pinia` - State management
- `axios` - HTTP client
- `@vueuse/core` - Vue utilities

### Development
- `vite` - Build tool
- `@vitejs/plugin-vue` - Vue plugin for Vite
- `tailwindcss` - CSS framework
- `postcss` - CSS processing
- `autoprefixer` - CSS vendor prefixes

## 🚀 Menjalankan Project

### Install Dependencies
```bash
cd frontend
npm install
```

### Run Development Server
```bash
npm run dev
```

Server akan berjalan di `http://localhost:3000`

### Build for Production
```bash
npm run build
```

### Preview Production Build
```bash
npm run preview
```

## 🔧 Environment Variables

File `.env`:
```
VITE_API_URL=http://localhost:8000/api
```

Sesuaikan URL backend jika berbeda.

## 🎨 Styling

Project menggunakan TailwindCSS dengan custom classes:

### Buttons
```vue
<button class="btn-primary">Primary Button</button>
<button class="btn-secondary">Secondary Button</button>
<button class="btn-danger">Danger Button</button>
```

### Input Fields
```vue
<input type="text" class="input-field" placeholder="Enter text" />
```

### Cards
```vue
<div class="card">
  <h2>Card Title</h2>
  <p>Card content</p>
</div>
```

## 📱 Routes

### Public Routes
- `/login` - Login page
- `/register` - Register page

### Protected Routes (Requires Authentication)
- `/` - Dashboard
- `/posts` - Posts list
- `/posts/create` - Create post
- `/posts/:id/edit` - Edit post
- `/pages` - Pages list
- `/categories` - Categories list
- `/tags` - Tags list
- `/media` - Media library
- `/users` - Users list (Admin only)
- `/roles` - Roles list (Super Admin only)
- `/menus` - Menus list
- `/settings` - Settings (Admin only)

## 🔐 Authentication Flow

1. User login dengan email & password
2. Backend mengembalikan token & user data
3. Token disimpan di localStorage
4. Token otomatis ditambahkan ke setiap API request
5. Jika token invalid/expired, user di-redirect ke login

### Menggunakan Auth Store

```vue
<script setup>
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

// Login
const login = async () => {
  try {
    await authStore.login({
      email: 'admin@kalimah.com',
      password: 'password'
    })
    router.push('/')
  } catch (error) {
    console.error('Login failed:', error)
  }
}

// Check if authenticated
if (authStore.isAuthenticated) {
  console.log('User is logged in')
}

// Check user role
if (authStore.hasRole.value('admin')) {
  console.log('User is admin')
}

// Logout
const logout = async () => {
  await authStore.logout()
  router.push('/login')
}
</script>
```

## 🎯 Tahap Selanjutnya

Tahap 1 telah selesai! Selanjutnya kita akan membuat:

### Tahap 2: Authentication Views (Next)
- Login page
- Register page
- Form validation
- Error handling

### Tahap 3: Dashboard View
- Statistics cards
- Charts
- Recent activity
- Quick actions

### Tahap 4: Posts Management
- Posts list with filters
- Create/Edit post form
- Rich text editor
- Image upload

### Dan seterusnya...

## 📝 Notes

- Project menggunakan Composition API (script setup)
- All components menggunakan TailwindCSS
- API base URL dikonfigurasi di `.env`
- Proxy dikonfigurasi di `vite.config.js` untuk development

## 🐛 Troubleshooting

### Port sudah digunakan
Ubah port di `vite.config.js`:
```js
server: {
  port: 3001, // Ubah ke port lain
}
```

### CORS Issues
Pastikan backend Laravel sudah dikonfigurasi untuk menerima request dari `http://localhost:3000`

### Module not found
Jalankan `npm install` lagi untuk memastikan semua dependencies terinstall

---

**Status: Tahap 1 Selesai ✅**

Siap untuk melanjutkan ke tahap berikutnya!
