<template>
  <AuthLayout>
    <div>
      <h2 class="text-2xl font-bold text-gray-900 text-center mb-6">
        Create your account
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

      <Alert
        v-if="successMessage"
        type="success"
        :message="successMessage"
        :show="!!successMessage"
        dismissible
        @dismiss="successMessage = ''"
      />

      <form @submit.prevent="handleRegister" class="space-y-4">
        <FormInput
          id="name"
          v-model="formData.name"
          type="text"
          label="Full Name"
          placeholder="John Doe"
          :error="errors.name"
          :disabled="isLoading"
          autocomplete="name"
          required
        />

        <FormInput
          id="email"
          v-model="formData.email"
          type="email"
          label="Email Address"
          placeholder="john@example.com"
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
          autocomplete="new-password"
          help="Password must be at least 8 characters"
          required
        />

        <FormInput
          id="password_confirmation"
          v-model="formData.password_confirmation"
          type="password"
          label="Confirm Password"
          placeholder="Confirm your password"
          :error="errors.password_confirmation"
          :disabled="isLoading"
          autocomplete="new-password"
          required
        />

        <div class="flex items-start">
          <div class="flex items-center h-5">
            <input
              id="terms"
              v-model="formData.terms"
              type="checkbox"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
          </div>
          <div class="ml-2 text-sm">
            <label for="terms" class="text-gray-700">
              I agree to the
              <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                Terms and Conditions
              </a>
            </label>
            <p v-if="errors.terms" class="mt-1 text-sm text-red-600">
              {{ errors.terms }}
            </p>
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
          {{ isLoading ? 'Creating account...' : 'Create account' }}
        </button>
      </form>

      <div class="mt-6">
        <div class="relative">
          <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-300"></div>
          </div>
          <div class="relative flex justify-center text-sm">
            <span class="px-2 bg-white text-gray-500">
              Already have an account?
            </span>
          </div>
        </div>

        <div class="mt-4 text-center">
          <router-link
            to="/login"
            class="font-medium text-blue-600 hover:text-blue-500"
          >
            Sign in to your account
          </router-link>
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
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  terms: false,
})

const errors = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  terms: '',
})

const errorMessage = ref('')
const successMessage = ref('')
const isLoading = ref(false)

const validateForm = () => {
  let isValid = true

  // Reset errors
  Object.keys(errors).forEach(key => {
    errors[key] = ''
  })

  // Name validation
  if (!formData.name) {
    errors.name = 'Full name is required'
    isValid = false
  } else if (formData.name.length < 3) {
    errors.name = 'Name must be at least 3 characters'
    isValid = false
  }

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
  } else if (formData.password.length < 8) {
    errors.password = 'Password must be at least 8 characters'
    isValid = false
  }

  // Password confirmation validation
  if (!formData.password_confirmation) {
    errors.password_confirmation = 'Please confirm your password'
    isValid = false
  } else if (formData.password !== formData.password_confirmation) {
    errors.password_confirmation = 'Passwords do not match'
    isValid = false
  }

  // Terms validation
  if (!formData.terms) {
    errors.terms = 'You must agree to the terms and conditions'
    isValid = false
  }

  return isValid
}

const handleRegister = async () => {
  errorMessage.value = ''
  successMessage.value = ''

  if (!validateForm()) {
    return
  }

  isLoading.value = true

  try {
    await authStore.register({
      name: formData.name,
      email: formData.email,
      password: formData.password,
      password_confirmation: formData.password_confirmation,
    })

    successMessage.value = 'Account created successfully! Redirecting...'

    // Redirect to dashboard after 1 second
    setTimeout(() => {
      router.push('/')
    }, 1000)
  } catch (error) {
    console.error('Registration error:', error)

    if (error.response?.data?.errors) {
      // Handle validation errors from backend
      const validationErrors = error.response.data.errors
      Object.keys(validationErrors).forEach(key => {
        if (errors.hasOwnProperty(key)) {
          errors[key] = validationErrors[key][0]
        }
      })
    } else {
      // Handle general error
      errorMessage.value = error.response?.data?.message || 'Registration failed. Please try again.'
    }
  } finally {
    isLoading.value = false
  }
}
</script>
