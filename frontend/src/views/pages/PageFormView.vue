<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">
          {{ isEdit ? 'Edit Page' : 'Create New Page' }}
        </h1>
        <p class="text-sm text-gray-600 mt-1">
          {{ isEdit ? 'Update your page information' : 'Fill in the details to create a new page' }}
        </p>
      </div>
      <router-link
        to="/admin/pages"
        class="btn-secondary inline-flex items-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Pages
      </router-link>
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

    <!-- Form -->
    <form @submit.prevent="handleSubmit" class="space-y-6">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main content -->
        <div class="lg:col-span-2 space-y-6">
          <div class="card">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Page Content</h2>

            <FormInput
              v-model="formData.title"
              label="Title"
              placeholder="Enter page title"
              :error="errors.title"
              :disabled="isLoading"
              required
            />

            <FormInput
              v-model="formData.slug"
              label="Slug"
              placeholder="page-slug"
              :error="errors.slug"
              :disabled="isLoading"
              help="URL-friendly version of the title"
            />

            <FormTextarea
              v-model="formData.excerpt"
              label="Excerpt"
              placeholder="Brief summary of the page..."
              :rows="3"
              :error="errors.excerpt"
              :disabled="isLoading"
              help="Short description for page preview"
            />

            <FormTextarea
              v-model="formData.content"
              label="Content"
              placeholder="Write your page content here..."
              :rows="12"
              :error="errors.content"
              :disabled="isLoading"
            />
          </div>

          <!-- SEO Section -->
          <div class="card">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">SEO Settings</h2>

            <FormInput
              v-model="formData.meta_title"
              label="Meta Title"
              placeholder="SEO title"
              :error="errors.meta_title"
              :disabled="isLoading"
              help="Leave empty to use page title"
            />

            <FormTextarea
              v-model="formData.meta_description"
              label="Meta Description"
              placeholder="SEO description"
              :rows="3"
              :error="errors.meta_description"
              :disabled="isLoading"
            />

            <FormInput
              v-model="formData.meta_keywords"
              label="Meta Keywords"
              placeholder="keyword1, keyword2, keyword3"
              :error="errors.meta_keywords"
              :disabled="isLoading"
              help="Comma-separated keywords"
            />
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Publish Settings -->
          <div class="card">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Publish</h2>

            <FormSelect
              v-model="formData.status"
              label="Status"
              :options="statusOptions"
              value-key="value"
              label-key="label"
              :error="errors.status"
              :disabled="isLoading"
              required
            />
          </div>

          <!-- Page Settings -->
          <div class="card">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Page Settings</h2>

            <FormSelect
              v-model="formData.parent_id"
              label="Parent Page"
              :options="parentPagesOptions"
              value-key="id"
              label-key="title"
              placeholder="None (Top Level)"
              :error="errors.parent_id"
              :disabled="isLoading"
              help="Select a parent page for hierarchical structure"
            />

            <FormInput
              v-model="formData.template"
              label="Template"
              placeholder="default"
              :error="errors.template"
              :disabled="isLoading"
              help="Custom template name (optional)"
            />

            <FormInput
              v-model="formData.order"
              type="number"
              label="Order"
              placeholder="0"
              :error="errors.order"
              :disabled="isLoading"
              help="Display order (lower numbers appear first)"
            />
          </div>

          <!-- Featured Image -->
          <div class="card">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Featured Image</h2>

            <div class="space-y-3">
              <button
                type="button"
                @click="showMediaPicker = true"
                class="w-full btn-primary"
              >
                <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Choose from Library
              </button>

              <div class="relative">
                <div class="absolute inset-0 flex items-center">
                  <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                  <span class="px-2 bg-white text-gray-500">or</span>
                </div>
              </div>

              <FormInput
                v-model="formData.featured_image"
                label="Image URL"
                placeholder="https://example.com/image.jpg"
                :error="errors.featured_image"
                :disabled="isLoading"
              />
            </div>

            <div v-if="formData.featured_image" class="mt-4">
              <div class="relative">
                <img
                  :src="formData.featured_image"
                  alt="Featured image preview"
                  class="w-full h-48 object-cover rounded-lg"
                  @error="imageLoadError = true"
                />
                <button
                  type="button"
                  @click="removeImage"
                  class="absolute top-2 right-2 p-1 bg-red-600 text-white rounded-full hover:bg-red-700"
                  title="Remove image"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="card">
            <button
              type="submit"
              :disabled="isLoading"
              class="w-full btn-primary"
            >
              <svg
                v-if="isLoading"
                class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline"
                fill="none"
                viewBox="0 0 24 24"
              >
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ isLoading ? 'Saving...' : (isEdit ? 'Update Page' : 'Create Page') }}
            </button>

            <button
              v-if="isEdit"
              type="button"
              @click="confirmDelete"
              :disabled="isLoading"
              class="w-full btn-danger mt-3"
            >
              Delete Page
            </button>
          </div>
        </div>
      </div>
    </form>

    <!-- Media Picker Modal -->
    <MediaPicker
      :show="showMediaPicker"
      :selected-url="formData.featured_image"
      @close="showMediaPicker = false"
      @select="handleMediaSelect"
    />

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
                Delete Page
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Are you sure you want to delete this page? This action cannot be undone.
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
import { useRoute, useRouter } from 'vue-router'
import { usePagesStore } from '@/stores/pages'
import FormInput from '@/components/forms/FormInput.vue'
import FormTextarea from '@/components/forms/FormTextarea.vue'
import FormSelect from '@/components/forms/FormSelect.vue'
import Alert from '@/components/common/Alert.vue'
import MediaPicker from '@/components/common/MediaPicker.vue'

const route = useRoute()
const router = useRouter()
const pagesStore = usePagesStore()

const isEdit = computed(() => !!route.params.id)
const pageId = computed(() => route.params.id)

const formData = reactive({
  title: '',
  slug: '',
  excerpt: '',
  content: '',
  parent_id: '',
  template: '',
  order: 0,
  status: 'draft',
  featured_image: '',
  meta_title: '',
  meta_description: '',
  meta_keywords: '',
})

const errors = reactive({})
const isLoading = ref(false)
const imageLoadError = ref(false)
const alertMessage = ref('')
const alertType = ref('success')
const showMediaPicker = ref(false)
const showDeleteModal = ref(false)
const isDeleting = ref(false)

const statusOptions = [
  { value: 'draft', label: 'Draft' },
  { value: 'published', label: 'Published' },
]

const parentPagesOptions = computed(() => {
  // Filter out current page from parent options to prevent circular reference
  if (isEdit.value && pagesStore.parentPages) {
    return pagesStore.parentPages.filter(page => page.id !== parseInt(pageId.value))
  }
  return pagesStore.parentPages || []
})

// Auto-generate slug from title
watch(() => formData.title, (newTitle) => {
  if (!isEdit.value && newTitle) {
    formData.slug = generateSlug(newTitle)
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

function handleMediaSelect(media) {
  formData.featured_image = media.url
  showMediaPicker.value = false
  alertType.value = 'success'
  alertMessage.value = 'Image selected successfully'
}

function removeImage() {
  formData.featured_image = ''
}

async function loadPage() {
  if (!isEdit.value) return

  isLoading.value = true
  try {
    const page = await pagesStore.fetchPage(pageId.value)
    Object.assign(formData, {
      title: page.title,
      slug: page.slug,
      excerpt: page.excerpt || '',
      content: page.content || '',
      parent_id: page.parent_id || '',
      template: page.template || '',
      order: page.order || 0,
      status: page.status,
      featured_image: page.featured_image || '',
      meta_title: page.meta_title || '',
      meta_description: page.meta_description || '',
      meta_keywords: page.meta_keywords || '',
    })
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to load page'
  } finally {
    isLoading.value = false
  }
}

async function handleSubmit() {
  // Clear previous errors
  Object.keys(errors).forEach(key => delete errors[key])

  // Validate
  if (!formData.title) {
    errors.title = 'Title is required'
    return
  }

  isLoading.value = true
  try {
    const pageData = { ...formData }

    // Convert empty strings to null
    if (!pageData.parent_id) pageData.parent_id = null
    if (!pageData.template) pageData.template = null
    if (!pageData.featured_image) pageData.featured_image = null
    if (!pageData.excerpt) pageData.excerpt = null
    if (!pageData.content) pageData.content = null
    if (!pageData.meta_title) pageData.meta_title = null
    if (!pageData.meta_description) pageData.meta_description = null
    if (!pageData.meta_keywords) pageData.meta_keywords = null

    if (isEdit.value) {
      await pagesStore.updatePage(pageId.value, pageData)
      alertType.value = 'success'
      alertMessage.value = 'Page updated successfully'
    } else {
      await pagesStore.createPage(pageData)
      alertType.value = 'success'
      alertMessage.value = 'Page created successfully'

      // Redirect after short delay
      setTimeout(() => {
        router.push('/admin/pages')
      }, 1500)
    }
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to save page'

    // Handle validation errors
    if (error.response?.data?.errors) {
      Object.assign(errors, error.response.data.errors)
    }
  } finally {
    isLoading.value = false
  }
}

function confirmDelete() {
  showDeleteModal.value = true
}

async function handleDelete() {
  isDeleting.value = true
  try {
    await pagesStore.deletePage(pageId.value)
    alertType.value = 'success'
    alertMessage.value = 'Page deleted successfully'

    // Redirect after short delay
    setTimeout(() => {
      router.push('/pages')
    }, 1000)
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to delete page'
    showDeleteModal.value = false
  } finally {
    isDeleting.value = false
  }
}

onMounted(async () => {
  // Load parent pages for dropdown
  await pagesStore.fetchParentPages()

  // Load page data if editing
  if (isEdit.value) {
    await loadPage()
  }
})
</script>
