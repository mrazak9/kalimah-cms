<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Users</h1>
        <p class="text-sm text-gray-600 mt-1">Manage system users</p>
      </div>
      <button @click="showCreateModal = true" class="btn-primary inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add New User
      </button>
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

    <!-- Users Table -->
    <div class="card">
      <!-- Loading State -->
      <div v-if="usersStore.isLoading" class="text-center py-12">
        <svg class="animate-spin h-8 w-8 mx-auto text-blue-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="text-gray-600 mt-2">Loading users...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="!usersStore.hasUsers" class="text-center py-12">
        <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mt-4">No users</h3>
        <p class="text-gray-600 mt-2">Get started by creating a new user.</p>
      </div>

      <!-- Users List -->
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                User
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Email
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Role
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Created
              </th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="user in usersStore.users" :key="user.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center">
                      <span class="text-sm font-medium text-white">{{ getUserInitials(user.name) }}</span>
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ user.email }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  v-for="role in user.roles"
                  :key="role.id"
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 mr-1"
                >
                  {{ role.display_name }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  :class="user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                  class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                >
                  {{ user.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(user.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button
                  @click="editUser(user)"
                  class="text-blue-600 hover:text-blue-900 mr-3"
                >
                  Edit
                </button>
                <button
                  @click="confirmDelete(user)"
                  class="text-red-600 hover:text-red-900"
                  :disabled="user.email === 'superadmin@kalimah.com'"
                  :class="{ 'opacity-50 cursor-not-allowed': user.email === 'superadmin@kalimah.com' }"
                >
                  Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <Pagination
        v-if="usersStore.hasUsers"
        :current-page="usersStore.pagination.current_page"
        :total-pages="usersStore.pagination.last_page"
        :per-page="usersStore.pagination.per_page"
        :total="usersStore.pagination.total"
        @page-changed="handlePageChange"
      />
    </div>

    <!-- Create/Edit User Modal -->
    <div
      v-if="showCreateModal || showEditModal"
      class="fixed inset-0 z-50 overflow-y-auto"
      aria-labelledby="modal-title"
      role="dialog"
      aria-modal="true"
    >
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal"></div>

        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
          <div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
              {{ showEditModal ? 'Edit User' : 'Create New User' }}
            </h3>

            <form @submit.prevent="handleSubmit" class="space-y-4">
              <FormInput
                v-model="formData.name"
                label="Name"
                placeholder="Full name"
                :error="errors.name"
                required
              />

              <FormInput
                v-model="formData.email"
                type="email"
                label="Email"
                placeholder="user@example.com"
                :error="errors.email"
                required
              />

              <FormInput
                v-if="!showEditModal"
                v-model="formData.password"
                type="password"
                label="Password"
                placeholder="••••••••"
                :error="errors.password"
                required
              />

              <FormInput
                v-if="!showEditModal"
                v-model="formData.password_confirmation"
                type="password"
                label="Confirm Password"
                placeholder="••••••••"
                :error="errors.password_confirmation"
                required
              />

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Roles
                </label>
                <div class="space-y-2">
                  <div v-for="role in rolesStore.roles" :key="role.id" class="flex items-center">
                    <input
                      :id="`role-${role.id}`"
                      v-model="formData.role_ids"
                      :value="role.id"
                      type="checkbox"
                      class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                    />
                    <label :for="`role-${role.id}`" class="ml-2 block text-sm text-gray-900">
                      {{ role.display_name }}
                      <span class="text-gray-500">({{ role.name }})</span>
                    </label>
                  </div>
                </div>
                <p v-if="errors.role_ids" class="mt-1 text-sm text-red-600">{{ errors.role_ids }}</p>
              </div>

              <div class="flex items-center">
                <input
                  id="is_active"
                  v-model="formData.is_active"
                  type="checkbox"
                  class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
                <label for="is_active" class="ml-2 block text-sm text-gray-700">
                  Active User
                </label>
              </div>

              <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                <button
                  type="submit"
                  :disabled="isLoading"
                  class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:col-start-2 sm:text-sm disabled:opacity-50"
                >
                  {{ isLoading ? 'Saving...' : (showEditModal ? 'Update' : 'Create') }}
                </button>
                <button
                  type="button"
                  @click="closeModal"
                  :disabled="isLoading"
                  class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:col-start-1 sm:text-sm"
                >
                  Cancel
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div
      v-if="showDeleteModal"
      class="fixed inset-0 z-50 overflow-y-auto"
      aria-labelledby="modal-title"
      role="dialog"
      aria-modal="true"
    >
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showDeleteModal = false"></div>

        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
          <div class="sm:flex sm:items-start">
            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
              <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
              <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                Delete User
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Are you sure you want to delete "{{ userToDelete?.name }}"? This action cannot be undone.
                </p>
              </div>
            </div>
          </div>
          <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
            <button
              @click="handleDelete"
              :disabled="isDeleting"
              type="button"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
            >
              {{ isDeleting ? 'Deleting...' : 'Delete' }}
            </button>
            <button
              @click="showDeleteModal = false"
              :disabled="isDeleting"
              type="button"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useUsersStore } from '@/stores/users'
import { useRolesStore } from '@/stores/roles'
import FormInput from '@/components/forms/FormInput.vue'
import Pagination from '@/components/common/Pagination.vue'
import Alert from '@/components/common/Alert.vue'

const usersStore = useUsersStore()
const rolesStore = useRolesStore()

const showCreateModal = ref(false)
const showEditModal = ref(false)
const showDeleteModal = ref(false)
const userToDelete = ref(null)
const editingUser = ref(null)
const isLoading = ref(false)
const isDeleting = ref(false)
const alertMessage = ref('')
const alertType = ref('success')

const formData = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  role_ids: [],
  is_active: true,
})

const errors = reactive({})

function getUserInitials(name) {
  if (!name) return '??'
  const names = name.split(' ')
  return names.length > 1
    ? names[0][0] + names[names.length - 1][0]
    : names[0][0]
}

function formatDate(dateString) {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}

function editUser(user) {
  editingUser.value = user
  formData.name = user.name
  formData.email = user.email
  formData.role_ids = user.roles.map(r => r.id)
  formData.is_active = user.is_active
  showEditModal.value = true
}

function closeModal() {
  showCreateModal.value = false
  showEditModal.value = false
  editingUser.value = null
  resetForm()
}

function resetForm() {
  formData.name = ''
  formData.email = ''
  formData.password = ''
  formData.password_confirmation = ''
  formData.role_ids = []
  formData.is_active = true
  Object.keys(errors).forEach(key => delete errors[key])
}

async function handleSubmit() {
  Object.keys(errors).forEach(key => delete errors[key])

  isLoading.value = true
  try {
    const userData = {
      name: formData.name,
      email: formData.email,
      role_ids: formData.role_ids,
      is_active: formData.is_active,
    }

    if (!showEditModal.value) {
      userData.password = formData.password
      userData.password_confirmation = formData.password_confirmation
    }

    if (showEditModal.value) {
      await usersStore.updateUser(editingUser.value.id, userData)
      alertType.value = 'success'
      alertMessage.value = 'User updated successfully'
    } else {
      await usersStore.createUser(userData)
      alertType.value = 'success'
      alertMessage.value = 'User created successfully'
    }

    closeModal()
    await usersStore.fetchUsers()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to save user'

    if (error.response?.data?.errors) {
      Object.assign(errors, error.response.data.errors)
    }
  } finally {
    isLoading.value = false
  }
}

function confirmDelete(user) {
  userToDelete.value = user
  showDeleteModal.value = true
}

async function handleDelete() {
  if (!userToDelete.value) return

  isDeleting.value = true
  try {
    await usersStore.deleteUser(userToDelete.value.id)
    alertType.value = 'success'
    alertMessage.value = 'User deleted successfully'
    showDeleteModal.value = false
    userToDelete.value = null

    await usersStore.fetchUsers()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to delete user'
  } finally {
    isDeleting.value = false
  }
}

function handlePageChange(page) {
  usersStore.fetchUsers({ page })
}

onMounted(async () => {
  await Promise.all([
    usersStore.fetchUsers(),
    rolesStore.fetchRoles(),
  ])
})
</script>
