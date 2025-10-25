# Kalimah CMS - Frontend

Modern Content Management System built with Vue.js 3, Vite, and TailwindCSS.

## 🚀 Quick Start

### Prerequisites
- Node.js 18+ (recommended: 20+)
- npm or yarn

### Installation

```bash
# Install dependencies
npm install

# Start development server
npm run dev

# Build for production
npm run build

# Preview production build
npm run preview
```

The app will run at `http://localhost:3000`

## 📦 Tech Stack

- **Vue.js 3** - Progressive JavaScript Framework
- **Vite** - Next Generation Frontend Tooling
- **Vue Router** - Official router for Vue.js
- **Pinia** - State management
- **Axios** - HTTP client
- **TailwindCSS** - Utility-first CSS framework
- **@vueuse/core** - Collection of Vue Composition Utilities

## 🏗️ Project Structure

```
frontend/
├── public/               # Static assets
├── src/
│   ├── api/             # API services
│   ├── assets/          # Assets (CSS, images)
│   ├── components/      # Reusable components
│   │   ├── common/      # Common components (Alert, etc)
│   │   ├── forms/       # Form components
│   │   └── layouts/     # Layout components
│   ├── composables/     # Vue composables
│   ├── router/          # Vue Router configuration
│   ├── stores/          # Pinia stores
│   ├── utils/           # Utility functions
│   ├── views/           # Page components
│   ├── App.vue          # Root component
│   └── main.js          # Entry point
├── .env                 # Environment variables
├── vite.config.js       # Vite configuration
└── tailwind.config.js   # TailwindCSS configuration
```

## 🔑 Environment Variables

Create a `.env` file:

```env
VITE_API_URL=http://localhost:8000/api
```

## 🔐 Authentication

### Test Credentials

| Role | Email | Password |
|------|-------|----------|
| Super Admin | superadmin@kalimah.com | password |
| Admin | admin@kalimah.com | password |
| Editor | editor@kalimah.com | password |
| Author | author@kalimah.com | password |
| Contributor | contributor@kalimah.com | password |

### Usage

```vue
<script setup>
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

// Login
await authStore.login({ email, password })

// Check authentication
if (authStore.isAuthenticated) {
  console.log('User is logged in')
}

// Check role
if (authStore.hasRole.value('admin')) {
  console.log('User is admin')
}

// Logout
await authStore.logout()
</script>
```

## 📚 Documentation

- [Setup Guide](SETUP_GUIDE.md) - Complete setup instructions (Tahap 1)
- [Authentication Guide](AUTHENTICATION_GUIDE.md) - Authentication system (Tahap 2)
- [Posts Management Guide](POSTS_MANAGEMENT_GUIDE.md) - Posts CRUD system (Tahap 3A)

## 🎨 Components

### Alert Component
```vue
<Alert
  type="success"
  message="Success message"
  dismissible
  @dismiss="handleDismiss"
/>
```

### FormInput Component
```vue
<FormInput
  v-model="email"
  type="email"
  label="Email Address"
  :error="errors.email"
  required
/>
```

## 🛣️ Routes

### Public Routes
- `/login` - Login page
- `/register` - Register page

### Protected Routes
- `/` - Dashboard
- `/posts` - Posts management
- `/pages` - Pages management
- `/categories` - Categories management
- `/tags` - Tags management
- `/media` - Media library
- `/users` - Users management (Admin only)
- `/roles` - Roles management (Super Admin only)
- `/menus` - Menus management
- `/settings` - Settings (Admin only)

## 🔧 Development

### Available Scripts

```bash
# Start dev server
npm run dev

# Build for production
npm run build

# Preview production build
npm run preview

# Lint code
npm run lint
```

### Code Style

This project uses:
- Vue 3 Composition API (script setup)
- TailwindCSS for styling
- ESLint for code linting

## 🎯 Progress

### ✅ Completed
- [x] Tahap 1: Project Setup & Configuration
- [x] Tahap 2: Authentication Views
- [x] Tahap 3A: Posts Management (CRUD)
- [x] Tahap 3B: Media Library + MediaPicker Integration

### 🔄 Next Steps
- [ ] Tahap 3C: Rich Text Editor
- [ ] Tahap 4: Pages Management
- [ ] Tahap 5: Categories & Tags Management
- [ ] Tahap 6: Users & Roles Management
- [ ] Tahap 7: Menus Management
- [ ] Tahap 8: Settings
- [ ] Tahap 9: Dashboard Enhancement

## 🐛 Troubleshooting

### Port Already in Use
Change port in `vite.config.js`:
```js
server: {
  port: 3001
}
```

### CORS Issues
Ensure Laravel backend has CORS configured for `http://localhost:3000`

### Module Not Found
```bash
npm install
```

## 📝 License

This project is for educational purposes.

## 👥 Authors

Kalimah CMS Team

---

**Happy Coding! 🚀**
