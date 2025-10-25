<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Roles & Permissions</h1>
        <p class="text-sm text-gray-600 mt-1">Manage user roles and permissions</p>
      </div>
      <button @click="showCreateModal = true" class="btn-primary inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add New Role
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

    <!-- Roles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <!-- Loading State -->
      <div v-if="rolesStore.isLoading" class="col-span-full text-center py-12">
        <svg class="animate-spin h-8 w-8 mx-auto text-blue-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="text-gray-600 mt-2">Loading roles...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="!rolesStore.hasRoles" class="col-span-full text-center py-12">
        <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mt-4">No roles</h3>
        <p class="text-gray-600 mt-2">Get started by creating a new role.</p>
      </div>

      <!-- Role Cards -->
      <template v-for="role in rolesStore.roles" :key="role?.id">
        <div
          v-if="role"
          class="card hover:shadow-lg transition-shadow"
        >
        <div class="flex items-start justify-between mb-4">
          <div class="flex-1">
            <h3 class="text-lg font-semibold text-gray-900">{{ role.display_name }}</h3>
            <p class="text-sm text-gray-500">{{ role.name }}</p>
          </div>
          <div class="p-2 bg-indigo-100 rounded-lg">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
        </div>

        <p v-if="role.description" class="text-sm text-gray-600 mb-4">
          {{ role.description }}
        </p>

        <div class="border-t border-gray-200 pt-4 mt-4">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500">
              <span class="font-medium text-gray-900">{{ role.permissions?.length || 0 }}</span>
              permissions
            </div>
            <div class="flex gap-2">
              <button
                @click="editRole(role)"
                class="px-3 py-1.5 text-sm font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100"
              >
                Edit
              </button>
              <button
                @click="confirmDelete(role)"
                class="px-3 py-1.5 text-sm font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100"
                :disabled="['super_admin', 'admin', 'editor', 'author'].includes(role.name)"
                :class="{ 'opacity-50 cursor-not-allowed': ['super_admin', 'admin', 'editor', 'author'].includes(role.name) }"
              >
                Delete
              </button>
            </div>
          </div>
        </div>
        </div>
      </template>
    </div>

    <!-- Create/Edit Role Modal -->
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
              {{ showEditModal ? 'Edit Role' : 'Create New Role' }}
            </h3>

            <form @submit.prevent="handleSubmit" class="space-y-4">
              <FormInput
                v-model="formData.display_name"
                label="Display Name"
                placeholder="Super Admin"
                :error="errors.display_name"
                required
              />

              <FormInput
                v-model="formData.name"
                label="Role Name"
                placeholder="super_admin"
                :error="errors.name"
                help="Lowercase with underscores"
                required
              />

              <FormTextarea
                v-model="formData.description"
                label="Description"
                placeholder="Role description..."
                :rows="3"
                :error="errors.description"
              />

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
                Delete Role
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Are you sure you want to delete "{{ roleToDelete?.display_name }}"? This action cannot be undone.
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
import { useRolesStore } from '@/stores/roles'
import FormInput from '@/components/forms/FormInput.vue'
import FormTextarea from '@/components/forms/FormTextarea.vue'
import Alert from '@/components/common/Alert.vue'

const rolesStore = useRolesStore()

const showCreateModal = ref(false)
const showEditModal = ref(false)
const showDeleteModal = ref(false)
const roleToDelete = ref(null)
const editingRole = ref(null)
const isLoading = ref(false)
const isDeleting = ref(false)
const alertMessage = ref('')
const alertType = ref('success')

const formData = reactive({
  display_name: '',
  name: '',
  description: '',
})

const errors = reactive({})

function editRole(role) {
  editingRole.value = role
  formData.display_name = role.display_name
  formData.name = role.name
  formData.description = role.description || ''
  showEditModal.value = true
}

function closeModal() {
  showCreateModal.value = false
  showEditModal.value = false
  editingRole.value = null
  resetForm()
}

function resetForm() {
  formData.display_name = ''
  formData.name = ''
  formData.description = ''
  Object.keys(errors).forEach(key => delete errors[key])
}

async function handleSubmit() {
  Object.keys(errors).forEach(key => delete errors[key])

  isLoading.value = true
  try {
    const roleData = {
      display_name: formData.display_name,
      name: formData.name,
      description: formData.description || null,
    }

    if (showEditModal.value) {
      await rolesStore.updateRole(editingRole.value.id, roleData)
      alertType.value = 'success'
      alertMessage.value = 'Role updated successfully'
    } else {
      await rolesStore.createRole(roleData)
      alertType.value = 'success'
      alertMessage.value = 'Role created successfully'
    }

    closeModal()
    await rolesStore.fetchRoles()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to save role'

    if (error.response?.data?.errors) {
      Object.assign(errors, error.response.data.errors)
    }
  } finally {
    isLoading.value = false
  }
}

function confirmDelete(role) {
  roleToDelete.value = role
  showDeleteModal.value = true
}

async function handleDelete() {
  if (!roleToDelete.value) return

  isDeleting.value = true
  try {
    await rolesStore.deleteRole(roleToDelete.value.id)
    alertType.value = 'success'
    alertMessage.value = 'Role deleted successfully'
    showDeleteModal.value = false
    roleToDelete.value = null

    await rolesStore.fetchRoles()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to delete role'
  } finally {
    isDeleting.value = false
  }
}

onMounted(async () => {
  await rolesStore.fetchRoles()
})
</script>
