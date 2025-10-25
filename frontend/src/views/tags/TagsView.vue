<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Tags</h1>
        <p class="text-sm text-gray-600 mt-1">Manage post tags</p>
      </div>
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
      <!-- Create Form -->
      <div class="lg:col-span-1">
        <div class="card">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">
            {{ editingTag ? 'Edit Tag' : 'Add New Tag' }}
          </h2>

          <form @submit.prevent="handleSubmit" class="space-y-4">
            <FormInput
              v-model="formData.name"
              label="Name"
              placeholder="Tag name"
              :error="errors.name"
              required
            />

            <FormInput
              v-model="formData.slug"
              label="Slug"
              placeholder="tag-slug"
              :error="errors.slug"
              help="URL-friendly version"
            />

            <FormTextarea
              v-model="formData.description"
              label="Description"
              placeholder="Tag description..."
              :rows="3"
              :error="errors.description"
            />

            <div class="flex gap-2">
              <button
                type="submit"
                :disabled="isLoading"
                class="flex-1 btn-primary"
              >
                {{ isLoading ? 'Saving...' : (editingTag ? 'Update' : 'Add Tag') }}
              </button>

              <button
                v-if="editingTag"
                type="button"
                @click="cancelEdit"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
              >
                Cancel
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Tags List -->
      <div class="lg:col-span-2">
        <div class="card">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">
            All Tags ({{ tagsStore.tags.length }})
          </h2>

          <!-- Loading State -->
          <div v-if="tagsStore.isLoading" class="text-center py-12">
            <svg class="animate-spin h-8 w-8 mx-auto text-blue-600" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="text-gray-600 mt-2">Loading tags...</p>
          </div>

          <!-- Empty State -->
          <div v-else-if="tagsStore.tags.length === 0" class="text-center py-12">
            <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mt-4">No tags</h3>
            <p class="text-gray-600 mt-2">Get started by creating a new tag.</p>
          </div>

          <!-- Tags Grid -->
          <div v-else>
            <!-- Table view for larger screens -->
            <div class="hidden sm:block overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Name
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Slug
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Actions
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="tag in tagsStore.tags" :key="tag.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                      <div class="flex items-center">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                          {{ tag.name }}
                        </span>
                      </div>
                      <div v-if="tag.description" class="text-sm text-gray-500 mt-1">
                        {{ tag.description }}
                      </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span class="text-sm text-gray-900">{{ tag.slug }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                      <button
                        @click="editTag(tag)"
                        class="text-blue-600 hover:text-blue-900 mr-3"
                      >
                        Edit
                      </button>
                      <button
                        @click="confirmDelete(tag)"
                        class="text-red-600 hover:text-red-900"
                      >
                        Delete
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Card view for mobile -->
            <div class="sm:hidden space-y-3">
              <div
                v-for="tag in tagsStore.tags"
                :key="tag.id"
                class="bg-white border border-gray-200 rounded-lg p-4"
              >
                <div class="flex items-center justify-between mb-2">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    {{ tag.name }}
                  </span>
                </div>
                <p v-if="tag.description" class="text-sm text-gray-600 mb-2">{{ tag.description }}</p>
                <p class="text-xs text-gray-500 mb-3">Slug: {{ tag.slug }}</p>
                <div class="flex gap-2">
                  <button
                    @click="editTag(tag)"
                    class="flex-1 px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100"
                  >
                    Edit
                  </button>
                  <button
                    @click="confirmDelete(tag)"
                    class="flex-1 px-3 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100"
                  >
                    Delete
                  </button>
                </div>
              </div>
            </div>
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
                Delete Tag
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Are you sure you want to delete "{{ tagToDelete?.name }}"? This action cannot be undone.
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
import { ref, reactive, onMounted, watch } from 'vue'
import { useTagsStore } from '@/stores/tags'
import FormInput from '@/components/forms/FormInput.vue'
import FormTextarea from '@/components/forms/FormTextarea.vue'
import Alert from '@/components/common/Alert.vue'

const tagsStore = useTagsStore()

const formData = reactive({
  name: '',
  slug: '',
  description: '',
})

const errors = reactive({})
const editingTag = ref(null)
const isLoading = ref(false)
const alertMessage = ref('')
const alertType = ref('success')
const showDeleteModal = ref(false)
const tagToDelete = ref(null)
const isDeleting = ref(false)

// Auto-generate slug from name
watch(() => formData.name, (newName) => {
  if (!editingTag.value && newName) {
    formData.slug = generateSlug(newName)
  }
})

function generateSlug(text) {
  return text
    .toLowerCase()
    .replace(/[^\w\s-]/g, '')
    .replace(/\s+/g, '-')
    .replace(/-+/g, '-')
    .trim()
}

async function handleSubmit() {
  // Clear previous errors
  Object.keys(errors).forEach(key => delete errors[key])

  // Validate
  if (!formData.name) {
    errors.name = 'Name is required'
    return
  }

  isLoading.value = true
  try {
    const tagData = {
      name: formData.name,
      slug: formData.slug || generateSlug(formData.name),
      description: formData.description || null,
    }

    if (editingTag.value) {
      await tagsStore.updateTag(editingTag.value.id, tagData)
      alertType.value = 'success'
      alertMessage.value = 'Tag updated successfully'
      editingTag.value = null
    } else {
      await tagsStore.createTag(tagData)
      alertType.value = 'success'
      alertMessage.value = 'Tag created successfully'
    }

    // Reset form
    resetForm()

    // Refresh tags
    await tagsStore.fetchTags()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to save tag'

    // Handle validation errors
    if (error.response?.data?.errors) {
      Object.assign(errors, error.response.data.errors)
    }
  } finally {
    isLoading.value = false
  }
}

function editTag(tag) {
  editingTag.value = tag
  formData.name = tag.name
  formData.slug = tag.slug
  formData.description = tag.description || ''

  // Scroll to form
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

function cancelEdit() {
  editingTag.value = null
  resetForm()
}

function resetForm() {
  formData.name = ''
  formData.slug = ''
  formData.description = ''
  Object.keys(errors).forEach(key => delete errors[key])
}

function confirmDelete(tag) {
  tagToDelete.value = tag
  showDeleteModal.value = true
}

async function handleDelete() {
  if (!tagToDelete.value) return

  isDeleting.value = true
  try {
    await tagsStore.deleteTag(tagToDelete.value.id)
    alertType.value = 'success'
    alertMessage.value = 'Tag deleted successfully'
    showDeleteModal.value = false
    tagToDelete.value = null

    // Refresh tags
    await tagsStore.fetchTags()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to delete tag'
  } finally {
    isDeleting.value = false
  }
}

onMounted(async () => {
  await tagsStore.fetchTags()
})
</script>
