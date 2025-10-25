<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Categories</h1>
        <p class="text-sm text-gray-600 mt-1">Manage post categories</p>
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
            {{ editingCategory ? 'Edit Category' : 'Add New Category' }}
          </h2>

          <form @submit.prevent="handleSubmit" class="space-y-4">
            <FormInput
              v-model="formData.name"
              label="Name"
              placeholder="Category name"
              :error="errors.name"
              required
            />

            <FormInput
              v-model="formData.slug"
              label="Slug"
              placeholder="category-slug"
              :error="errors.slug"
              help="URL-friendly version"
            />

            <FormTextarea
              v-model="formData.description"
              label="Description"
              placeholder="Category description..."
              :rows="3"
              :error="errors.description"
            />

            <FormSelect
              v-model="formData.parent_id"
              label="Parent Category"
              :options="parentCategoriesOptions"
              value-key="id"
              label-key="name"
              placeholder="None (Top Level)"
              :error="errors.parent_id"
            />

            <div class="flex gap-2">
              <button
                type="submit"
                :disabled="isLoading"
                class="flex-1 btn-primary"
              >
                {{ isLoading ? 'Saving...' : (editingCategory ? 'Update' : 'Add Category') }}
              </button>

              <button
                v-if="editingCategory"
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

      <!-- Categories List -->
      <div class="lg:col-span-2">
        <div class="card">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">
            All Categories ({{ categoriesStore.categories.length }})
          </h2>

          <!-- Loading State -->
          <div v-if="categoriesStore.isLoading" class="text-center py-12">
            <svg class="animate-spin h-8 w-8 mx-auto text-blue-600" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="text-gray-600 mt-2">Loading categories...</p>
          </div>

          <!-- Empty State -->
          <div v-else-if="categoriesStore.categories.length === 0" class="text-center py-12">
            <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mt-4">No categories</h3>
            <p class="text-gray-600 mt-2">Get started by creating a new category.</p>
          </div>

          <!-- Categories Table -->
          <div v-else class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Name
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Slug
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Parent
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Actions
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="category in categoriesStore.categories" :key="category.id" class="hover:bg-gray-50">
                  <td class="px-6 py-4">
                    <div class="text-sm font-medium text-gray-900">
                      {{ category.name }}
                    </div>
                    <div v-if="category.description" class="text-sm text-gray-500">
                      {{ category.description }}
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-sm text-gray-900">{{ category.slug }}</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span v-if="category.parent" class="text-sm text-gray-900">
                      {{ category.parent.name }}
                    </span>
                    <span v-else class="text-sm text-gray-500">-</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button
                      @click="editCategory(category)"
                      class="text-blue-600 hover:text-blue-900 mr-3"
                    >
                      Edit
                    </button>
                    <button
                      @click="confirmDelete(category)"
                      class="text-red-600 hover:text-red-900"
                    >
                      Delete
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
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
                Delete Category
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Are you sure you want to delete "{{ categoryToDelete?.name }}"? This action cannot be undone.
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
import { ref, reactive, computed, onMounted, watch } from 'vue'
import { useCategoriesStore } from '@/stores/categories'
import FormInput from '@/components/forms/FormInput.vue'
import FormTextarea from '@/components/forms/FormTextarea.vue'
import FormSelect from '@/components/forms/FormSelect.vue'
import Alert from '@/components/common/Alert.vue'

const categoriesStore = useCategoriesStore()

const formData = reactive({
  name: '',
  slug: '',
  description: '',
  parent_id: '',
})

const errors = reactive({})
const editingCategory = ref(null)
const isLoading = ref(false)
const alertMessage = ref('')
const alertType = ref('success')
const showDeleteModal = ref(false)
const categoryToDelete = ref(null)
const isDeleting = ref(false)

const parentCategoriesOptions = computed(() => {
  // Filter out current category from parent options to prevent circular reference
  if (editingCategory.value) {
    return categoriesStore.categories.filter(cat => cat.id !== editingCategory.value.id)
  }
  return categoriesStore.categories
})

// Auto-generate slug from name
watch(() => formData.name, (newName) => {
  if (!editingCategory.value && newName) {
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
    const categoryData = {
      name: formData.name,
      slug: formData.slug || generateSlug(formData.name),
      description: formData.description || null,
      parent_id: formData.parent_id || null,
    }

    if (editingCategory.value) {
      await categoriesStore.updateCategory(editingCategory.value.id, categoryData)
      alertType.value = 'success'
      alertMessage.value = 'Category updated successfully'
      editingCategory.value = null
    } else {
      await categoriesStore.createCategory(categoryData)
      alertType.value = 'success'
      alertMessage.value = 'Category created successfully'
    }

    // Reset form
    resetForm()

    // Refresh categories
    await categoriesStore.fetchCategories()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to save category'

    // Handle validation errors
    if (error.response?.data?.errors) {
      Object.assign(errors, error.response.data.errors)
    }
  } finally {
    isLoading.value = false
  }
}

function editCategory(category) {
  editingCategory.value = category
  formData.name = category.name
  formData.slug = category.slug
  formData.description = category.description || ''
  formData.parent_id = category.parent_id || ''

  // Scroll to form
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

function cancelEdit() {
  editingCategory.value = null
  resetForm()
}

function resetForm() {
  formData.name = ''
  formData.slug = ''
  formData.description = ''
  formData.parent_id = ''
  Object.keys(errors).forEach(key => delete errors[key])
}

function confirmDelete(category) {
  categoryToDelete.value = category
  showDeleteModal.value = true
}

async function handleDelete() {
  if (!categoryToDelete.value) return

  isDeleting.value = true
  try {
    await categoriesStore.deleteCategory(categoryToDelete.value.id)
    alertType.value = 'success'
    alertMessage.value = 'Category deleted successfully'
    showDeleteModal.value = false
    categoryToDelete.value = null

    // Refresh categories
    await categoriesStore.fetchCategories()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to delete category'
  } finally {
    isDeleting.value = false
  }
}

onMounted(async () => {
  await categoriesStore.fetchCategories()
})
</script>
