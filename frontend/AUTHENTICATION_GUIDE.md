# Authentication Guide - Kalimah CMS Frontend

## Tahap 2: Authentication Views ✅

Tahap kedua telah selesai! Berikut adalah implementasi lengkap sistem authentication.

## 🎯 Yang Telah Dikerjakan

### 1. Reusable Components

#### Alert Component (`src/components/common/Alert.vue`)
Komponen untuk menampilkan pesan error, success, warning, dan info.

**Features:**
- 4 tipe: success, error, warning, info
- Auto color coding
- Dismissible option
- Icon support
- Description support

**Usage:**
```vue
<Alert
  type="error"
  message="Login failed"
  description="Please check your credentials"
  :show="true"
  dismissible
  @dismiss="errorMessage = ''"
/>
```

**Props:**
- `type`: 'success' | 'error' | 'warning' | 'info' (default: 'info')
- `message`: String (required) - Main message
- `description`: String (optional) - Additional description
- `show`: Boolean (default: true)
- `dismissible`: Boolean (default: false)

---

#### FormInput Component (`src/components/forms/FormInput.vue`)
Komponen input field yang reusable dengan validation support.

**Features:**
- Label dengan required indicator
- Error state dengan icon
- Help text
- Disabled state
- Auto-generated ID
- Support semua input types

**Usage:**
```vue
<FormInput
  v-model="email"
  type="email"
  label="Email Address"
  placeholder="Enter your email"
  :error="errors.email"
  :disabled="isLoading"
  autocomplete="email"
  required
/>
```

**Props:**
- `id`: String (auto-generated)
- `label`: String (optional)
- `type`: String (default: 'text')
- `modelValue`: String | Number
- `placeholder`: String
- `error`: String - Error message to display
- `help`: String - Help text
- `required`: Boolean
- `disabled`: Boolean
- `autocomplete`: String

---

### 2. Authentication Views

#### Login View (`src/views/auth/LoginView.vue`)

**Features:**
- Email & password validation
- Remember me checkbox
- Loading state
- Error handling
- Test credentials display
- Link to register page
- Forgot password link

**Validation Rules:**
- Email: Required, valid email format
- Password: Required, minimum 6 characters

**Error Handling:**
- Backend validation errors
- Network errors
- Invalid credentials
- General error messages

**Test Credentials:**
```
Super Admin: superadmin@kalimah.com / password
Admin: admin@kalimah.com / password
Editor: editor@kalimah.com / password
```

**Flow:**
1. User enters email & password
2. Client-side validation
3. Submit to backend API
4. Store token & user data
5. Redirect to dashboard
6. If error, show error message

---

#### Register View (`src/views/auth/RegisterView.vue`)

**Features:**
- Full name, email, password fields
- Password confirmation
- Terms and conditions checkbox
- Client-side validation
- Loading state
- Success message
- Link to login page

**Validation Rules:**
- Name: Required, minimum 3 characters
- Email: Required, valid email format
- Password: Required, minimum 8 characters
- Password Confirmation: Required, must match password
- Terms: Required

**Error Handling:**
- Backend validation errors
- Network errors
- Duplicate email
- Password mismatch
- General error messages

**Flow:**
1. User fills registration form
2. Client-side validation
3. Submit to backend API
4. Store token & user data
5. Show success message
6. Redirect to dashboard after 1 second
7. If error, show error messages

---

### 3. Additional Views

#### Dashboard View (`src/views/dashboard/DashboardView.vue`)
Simple dashboard dengan:
- Welcome message
- Stats cards (Posts, Pages, Categories, Media)
- Quick actions
- User role display

#### Not Found View (`src/views/NotFoundView.vue`)
404 error page dengan:
- Large 404 text
- Friendly message
- Button to go home
- Button to go back

#### Placeholder Views
Semua route views telah dibuat:
- Posts (List & Form)
- Pages
- Categories
- Tags
- Media
- Users
- Roles
- Menus
- Settings

---

## 📁 File Structure

```
frontend/src/
├── components/
│   ├── common/
│   │   └── Alert.vue              ✅ Alert component
│   ├── forms/
│   │   └── FormInput.vue          ✅ Input component
│   └── layouts/
│       ├── AuthLayout.vue         ✅ Auth pages layout
│       └── DashboardLayout.vue    ✅ Dashboard layout
├── views/
│   ├── auth/
│   │   ├── LoginView.vue          ✅ Login page
│   │   └── RegisterView.vue       ✅ Register page
│   ├── dashboard/
│   │   └── DashboardView.vue      ✅ Dashboard
│   ├── posts/
│   │   ├── PostsView.vue          ✅ Posts list
│   │   └── PostFormView.vue       ✅ Post form
│   ├── pages/
│   │   └── PagesView.vue          ✅ Pages list
│   ├── categories/
│   │   └── CategoriesView.vue     ✅ Categories list
│   ├── tags/
│   │   └── TagsView.vue           ✅ Tags list
│   ├── media/
│   │   └── MediaView.vue          ✅ Media library
│   ├── users/
│   │   └── UsersView.vue          ✅ Users list
│   ├── roles/
│   │   └── RolesView.vue          ✅ Roles list
│   ├── menus/
│   │   └── MenusView.vue          ✅ Menus list
│   ├── settings/
│   │   └── SettingsView.vue       ✅ Settings
│   └── NotFoundView.vue           ✅ 404 page
```

---

## 🔐 Authentication Flow

### Login Flow
```
1. User visits /login
2. Enter credentials
3. Click "Sign in"
   ├─ Client validation
   ├─ POST /api/auth/login
   ├─ Receive token & user data
   ├─ Store in localStorage
   ├─ Update Pinia store
   └─ Redirect to /
```

### Register Flow
```
1. User visits /register
2. Fill registration form
3. Click "Create account"
   ├─ Client validation
   ├─ POST /api/auth/register
   ├─ Receive token & user data
   ├─ Store in localStorage
   ├─ Update Pinia store
   ├─ Show success message
   └─ Redirect to /
```

### Logout Flow
```
1. User clicks "Logout"
   ├─ POST /api/auth/logout
   ├─ Clear localStorage
   ├─ Clear Pinia store
   └─ Redirect to /login
```

### Auto Login (Persistent Session)
```
1. App loads
2. Check localStorage for token
3. If token exists:
   ├─ Load user data
   ├─ Update Pinia store
   └─ User stays logged in
4. If no token:
   └─ Redirect to /login (if on protected route)
```

---

## 🎨 UI Components

### Button States
```vue
<!-- Primary button -->
<button class="btn-primary">Sign in</button>

<!-- Loading state -->
<button :disabled="isLoading" class="btn-primary">
  <svg v-if="isLoading" class="animate-spin ...">...</svg>
  {{ isLoading ? 'Loading...' : 'Submit' }}
</button>
```

### Form Validation
```vue
<script setup>
const errors = reactive({
  email: '',
  password: '',
})

const validateForm = () => {
  let isValid = true

  if (!formData.email) {
    errors.email = 'Email is required'
    isValid = false
  }

  return isValid
}
</script>
```

### Error Display
```vue
<!-- Alert message -->
<Alert
  v-if="errorMessage"
  type="error"
  :message="errorMessage"
  dismissible
  @dismiss="errorMessage = ''"
/>

<!-- Field error -->
<FormInput
  v-model="email"
  :error="errors.email"
/>
```

---

## 🧪 Testing

### Manual Testing

#### Test Login:
1. Start backend: `php artisan serve`
2. Start frontend: `npm run dev`
3. Visit: `http://localhost:3000/login`
4. Try test credentials:
   - Email: `admin@kalimah.com`
   - Password: `password`
5. Should redirect to dashboard

#### Test Validation:
1. Try empty form → Should show validation errors
2. Try invalid email → Should show email error
3. Try short password → Should show password error

#### Test Registration:
1. Visit: `http://localhost:3000/register`
2. Fill form with valid data
3. Should create account and redirect

#### Test Protected Routes:
1. Logout
2. Try to visit `/posts` directly
3. Should redirect to `/login`

#### Test Role-Based Access:
1. Login as Editor
2. Try to visit `/users` or `/roles`
3. Should redirect to dashboard (not enough permissions)

---

## 🐛 Common Issues & Solutions

### Issue: "Network Error" when logging in
**Solution:**
- Ensure backend is running (`php artisan serve`)
- Check `.env` file: `VITE_API_URL=http://localhost:8000/api`
- Check CORS configuration in Laravel backend

### Issue: Login successful but redirects to login again
**Solution:**
- Check browser console for errors
- Verify token is saved in localStorage
- Check router navigation guards

### Issue: Validation errors not showing
**Solution:**
- Check backend response format
- Ensure error handling in try/catch
- Verify FormInput component is receiving error prop

### Issue: "Module not found" errors
**Solution:**
- Run `npm install`
- Check import paths use `@/` alias
- Verify `vite.config.js` has alias configured

---

## 📱 Responsive Design

Semua views responsive untuk:
- Mobile (< 640px)
- Tablet (640px - 1024px)
- Desktop (> 1024px)

**Sidebar Behavior:**
- Mobile: Hidden by default, toggleable
- Desktop: Always visible

---

## ✅ Checklist Tahap 2

- [x] Alert component
- [x] FormInput component
- [x] Login view dengan validation
- [x] Register view dengan validation
- [x] Dashboard view (basic)
- [x] 404 Not Found view
- [x] Placeholder views untuk semua routes
- [x] Error handling
- [x] Loading states
- [x] Responsive design
- [x] Test credentials display

---

## 🎯 Next Steps - Tahap 3

Tahap selanjutnya kita akan implementasi:

### Option A: Dashboard Enhancement
- Real statistics dari API
- Charts/Graphs
- Recent activities
- System info

### Option B: Posts Management (CRUD)
- Posts list dengan pagination
- Filters & search
- Create/Edit form
- Rich text editor
- Image upload
- Tags & categories

### Option C: Media Library
- File upload
- Image preview
- File management
- Filters

**Mana yang mau dikerjakan selanjutnya?**

---

**Status: Tahap 2 Selesai ✅**

Authentication system sudah lengkap dan siap digunakan!
