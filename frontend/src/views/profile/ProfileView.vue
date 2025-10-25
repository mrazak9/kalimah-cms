<template>
  <div>
    <!-- Header -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Profile Settings</h1>
      <p class="text-sm text-gray-600 mt-1">Manage your profile information and settings</p>
    </div>

    <!-- Alert messages -->
    <Alert
      v-if="alertMessage"
      :type="alertType"
      :message="alertMessage"
      :show="!!alertMessage"
      dismissible
      @dismiss="alertMessage = ''"
    />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Avatar Section -->
      <div class="lg:col-span-1">
        <div class="card">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">Profile Picture</h2>

          <div class="flex flex-col items-center">
            <!-- Avatar Display -->
            <div class="relative">
              <div class="w-32 h-32 rounded-full bg-blue-600 flex items-center justify-center text-white text-4xl font-bold overflow-hidden">
                <img
                  v-if="avatarUrl"
                  :src="avatarUrl"
                  :alt="formData.name"
                  class="w-full h-full object-cover"
                />
                <span v-else>{{ userInitials }}</span>
              </div>

              <!-- Loading Spinner -->
              <div
                v-if="uploadingAvatar"
                class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center"
              >
                <svg class="animate-spin h-8 w-8 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
              </div>
            </div>

            <div class="mt-4 flex flex-col gap-2 w-full">
              <!-- Upload Button -->
              <label class="btn-primary cursor-pointer text-center">
                <input
                  type="file"
                  class="hidden"
                  accept="image/*"
                  @change="handleAvatarChange"
                  :disabled="uploadingAvatar"
                />
                Upload Photo
              </label>

              <!-- Delete Button -->
              <button
                v-if="avatarUrl"
                @click="handleDeleteAvatar"
                class="btn-secondary"
                :disabled="uploadingAvatar"
              >
                Remove Photo
              </button>
            </div>

            <p class="text-xs text-gray-500 mt-2 text-center">
              JPG, PNG or GIF. Max size 2MB.
            </p>
          </div>
        </div>
      </div>

      <!-- Profile Information & Password -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Profile Information -->
        <div class="card">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">Profile Information</h2>

          <form @submit.prevent="handleUpdateProfile" class="space-y-4">
            <FormInput
              v-model="formData.name"
              label="Name"
              placeholder="Your name"
              :error="errors.name"
              :disabled="isLoading"
              required
            />

            <FormInput
              v-model="formData.email"
              label="Email"
              type="email"
              placeholder="your@email.com"
              :error="errors.email"
              :disabled="isLoading"
              required
            />

            <div class="flex items-center gap-3">
              <button
                type="submit"
                class="btn-primary"
                :disabled="isLoading"
              >
                {{ isLoading ? 'Saving...' : 'Save Changes' }}
              </button>
              <button
                type="button"
                @click="resetProfileForm"
                class="btn-secondary"
                :disabled="isLoading"
              >
                Cancel
              </button>
            </div>
          </form>
        </div>

        <!-- Change Password -->
        <div class="card">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">Change Password</h2>

          <form @submit.prevent="handleUpdatePassword" class="space-y-4">
            <FormInput
              v-model="passwordData.current_password"
              label="Current Password"
              type="password"
              placeholder="Enter current password"
              :error="passwordErrors.current_password"
              :disabled="isChangingPassword"
              required
            />

            <FormInput
              v-model="passwordData.password"
              label="New Password"
              type="password"
              placeholder="Enter new password"
              :error="passwordErrors.password"
              :disabled="isChangingPassword"
              required
            />

            <FormInput
              v-model="passwordData.password_confirmation"
              label="Confirm New Password"
              type="password"
              placeholder="Confirm new password"
              :error="passwordErrors.password_confirmation"
              :disabled="isChangingPassword"
              required
            />

            <div class="flex items-center gap-3">
              <button
                type="submit"
                class="btn-primary"
                :disabled="isChangingPassword"
              >
                {{ isChangingPassword ? 'Updating...' : 'Update Password' }}
              </button>
              <button
                type="button"
                @click="resetPasswordForm"
                class="btn-secondary"
                :disabled="isChangingPassword"
              >
                Cancel
              </button>
            </div>
          </form>
        </div>

        <!-- Account Information -->
        <div class="card">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h2>

          <dl class="space-y-3">
            <div>
              <dt class="text-sm font-medium text-gray-500">Role</dt>
              <dd class="mt-1 text-sm text-gray-900">
                {{ userRole }}
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Member Since</dt>
              <dd class="mt-1 text-sm text-gray-900">
                {{ formatDate(authStore.user?.created_at) }}
              </dd>
            </div>
          </dl>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { profileApi } from '@/api/profile'
import FormInput from '@/components/forms/FormInput.vue'
import Alert from '@/components/common/Alert.vue'

const authStore = useAuthStore()

const formData = reactive({
  name: '',
  email: '',
})

const passwordData = reactive({
  current_password: '',
  password: '',
  password_confirmation: '',
})

const errors = reactive({})
const passwordErrors = reactive({})

const isLoading = ref(false)
const isChangingPassword = ref(false)
const uploadingAvatar = ref(false)
const alertMessage = ref('')
const alertType = ref('success')

const avatarUrl = computed(() => {
  if (authStore.user?.avatar_url) {
    return authStore.user.avatar_url
  }
  return null
})

const userInitials = computed(() => {
  if (!authStore.user?.name) return '??'
  const names = authStore.user.name.split(' ')
  return names.length > 1
    ? names[0][0] + names[names.length - 1][0]
    : names[0][0]
})

const userRole = computed(() => {
  if (!authStore.user?.roles || authStore.user.roles.length === 0) return 'No role'
  return authStore.user.roles[0].display_name
})

onMounted(() => {
  loadProfile()
})

function loadProfile() {
  formData.name = authStore.user?.name || ''
  formData.email = authStore.user?.email || ''
}

function resetProfileForm() {
  loadProfile()
  clearErrors()
}

function resetPasswordForm() {
  passwordData.current_password = ''
  passwordData.password = ''
  passwordData.password_confirmation = ''
  clearPasswordErrors()
}

function clearErrors() {
  Object.keys(errors).forEach(key => {
    delete errors[key]
  })
}

function clearPasswordErrors() {
  Object.keys(passwordErrors).forEach(key => {
    delete passwordErrors[key]
  })
}

async function handleUpdateProfile() {
  isLoading.value = true
  clearErrors()
  alertMessage.value = ''

  try {
    const data = await profileApi.updateProfile(formData)
    authStore.user = data.user
    alertType.value = 'success'
    alertMessage.value = data.message
  } catch (error) {
    console.error('Failed to update profile:', error)
    if (error.response?.data?.errors) {
      Object.assign(errors, error.response.data.errors)
    } else {
      alertType.value = 'error'
      alertMessage.value = error.response?.data?.message || 'Failed to update profile'
    }
  } finally {
    isLoading.value = false
  }
}

async function handleUpdatePassword() {
  isChangingPassword.value = true
  clearPasswordErrors()
  alertMessage.value = ''

  try {
    const data = await profileApi.updatePassword(passwordData)
    alertType.value = 'success'
    alertMessage.value = data.message
    resetPasswordForm()
  } catch (error) {
    console.error('Failed to update password:', error)
    if (error.response?.data?.errors) {
      Object.assign(passwordErrors, error.response.data.errors)
    } else {
      alertType.value = 'error'
      alertMessage.value = error.response?.data?.message || 'Failed to update password'
    }
  } finally {
    isChangingPassword.value = false
  }
}

async function handleAvatarChange(event) {
  const file = event.target.files[0]
  if (!file) return

  uploadingAvatar.value = true
  alertMessage.value = ''

  try {
    const data = await profileApi.uploadAvatar(file)
    authStore.user = data.user
    alertType.value = 'success'
    alertMessage.value = data.message
  } catch (error) {
    console.error('Failed to upload avatar:', error)
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to upload avatar'
  } finally {
    uploadingAvatar.value = false
    event.target.value = ''
  }
}

async function handleDeleteAvatar() {
  if (!confirm('Are you sure you want to remove your profile picture?')) return

  uploadingAvatar.value = true
  alertMessage.value = ''

  try {
    const data = await profileApi.deleteAvatar()
    authStore.user = data.user
    alertType.value = 'success'
    alertMessage.value = data.message
  } catch (error) {
    console.error('Failed to delete avatar:', error)
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to delete avatar'
  } finally {
    uploadingAvatar.value = false
  }
}

function formatDate(dateString) {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}
</script>
