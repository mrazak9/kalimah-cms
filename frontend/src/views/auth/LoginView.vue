<template>
  <AuthLayout>
    <div>
      <h2 class="text-2xl font-bold text-gray-900 text-center mb-6">
        Sign in to your account
      </h2>

      <!-- Alert messages -->
      <Alert
        v-if="errorMessage"
        type="error"
        :message="errorMessage"
        :show="!!errorMessage"
        dismissible
        @dismiss="errorMessage = ''"
      />

      <form @submit.prevent="handleLogin" class="space-y-4">
        <FormInput
          id="email"
          v-model="formData.email"
          type="email"
          label="Email Address"
          placeholder="admin@kalimah.com"
          :error="errors.email"
          :disabled="isLoading"
          autocomplete="email"
          required
        />

        <FormInput
          id="password"
          v-model="formData.password"
          type="password"
          label="Password"
          placeholder="Enter your password"
          :error="errors.password"
          :disabled="isLoading"
          autocomplete="current-password"
          required
        />

        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <input
              id="remember"
              v-model="formData.remember"
              type="checkbox"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
            <label for="remember" class="ml-2 block text-sm text-gray-700">
              Remember me
            </label>
          </div>

          <div class="text-sm">
            <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
              Forgot password?
            </a>
          </div>
        </div>

        <button
          type="submit"
          :disabled="isLoading"
          class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        >
          <svg
            v-if="isLoading"
            class="animate-spin -ml-1 mr-3 h-5 w-5 text-white"
            fill="none"
            viewBox="0 0 24 24"
          >
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            ></path>
          </svg>
          {{ isLoading ? 'Signing in...' : 'Sign in' }}
        </button>
      </form>

      <div class="mt-6">
        <div class="relative">
          <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-300"></div>
          </div>
          <div class="relative flex justify-center text-sm">
            <span class="px-2 bg-white text-gray-500">
              Don't have an account?
            </span>
          </div>
        </div>

        <div class="mt-4 text-center">
          <router-link
            to="/register"
            class="font-medium text-blue-600 hover:text-blue-500"
          >
            Create new account
          </router-link>
        </div>
      </div>

      <!-- Test credentials info -->
      <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
        <p class="text-xs font-medium text-gray-700 mb-2">Test Credentials:</p>
        <div class="space-y-1 text-xs text-gray-600">
          <p><strong>Super Admin:</strong> superadmin@kalimah.com / password</p>
          <p><strong>Admin:</strong> admin@kalimah.com / password</p>
          <p><strong>Editor:</strong> editor@kalimah.com / password</p>
        </div>
      </div>
    </div>
  </AuthLayout>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import AuthLayout from '@/components/layouts/AuthLayout.vue'
import FormInput from '@/components/forms/FormInput.vue'
import Alert from '@/components/common/Alert.vue'

const router = useRouter()
const authStore = useAuthStore()

const formData = reactive({
  email: '',
  password: '',
  remember: false,
})

const errors = reactive({
  email: '',
  password: '',
})

const errorMessage = ref('')
const isLoading = ref(false)

const validateForm = () => {
  let isValid = true
  errors.email = ''
  errors.password = ''

  // Email validation
  if (!formData.email) {
    errors.email = 'Email is required'
    isValid = false
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email)) {
    errors.email = 'Please enter a valid email address'
    isValid = false
  }

  // Password validation
  if (!formData.password) {
    errors.password = 'Password is required'
    isValid = false
  } else if (formData.password.length < 6) {
    errors.password = 'Password must be at least 6 characters'
    isValid = false
  }

  return isValid
}

const handleLogin = async () => {
  errorMessage.value = ''

  if (!validateForm()) {
    return
  }

  isLoading.value = true

  try {
    await authStore.login({
      email: formData.email,
      password: formData.password,
    })

    // Redirect to dashboard
    router.push('/')
  } catch (error) {
    console.error('Login error:', error)

    if (error.response?.data?.errors) {
      // Handle validation errors
      const validationErrors = error.response.data.errors
      if (validationErrors.email) {
        errors.email = validationErrors.email[0]
      }
      if (validationErrors.password) {
        errors.password = validationErrors.password[0]
      }
    } else {
      // Handle general error
      errorMessage.value = error.response?.data?.message || 'Login failed. Please check your credentials.'
    }
  } finally {
    isLoading.value = false
  }
}
</script>
