<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Media Library</h1>
        <p class="text-sm text-gray-600 mt-1">
          Manage your files and images
        </p>
      </div>
      <div class="text-sm text-gray-600">
        Total: {{ mediaStore.mediaFiles?.length || 0 }} files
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

    <!-- Upload Section -->
    <div class="card mb-6">
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Upload Files</h2>
      <FileUpload
        accept="image/*,application/pdf,.doc,.docx,.xls,.xlsx"
        :is-uploading="mediaStore.isUploading"
        :upload-progress="mediaStore.uploadProgress"
        @upload="handleUpload"
      />
    </div>

    <!-- Filters -->
    <div class="card mb-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <SearchInput
          v-model="filters.search"
          placeholder="Search files..."
          @search="handleSearch"
        />

        <FormSelect
          v-model="filters.type"
          :options="typeOptions"
          placeholder="All Types"
          value-key="value"
          label-key="label"
          @update:modelValue="filterMedia"
        />

        <button
          v-if="filters.search || filters.type"
          @click="clearFilters"
          class="btn-secondary"
        >
          Clear Filters
        </button>
      </div>
    </div>

    <!-- Media Grid -->
    <div class="card">
      <MediaGrid
        :media="filteredMedia"
        :is-loading="mediaStore.isLoading"
        :selected-id="selectedMediaId"
        @select="handleSelect"
        @view="handleView"
        @delete="confirmDelete"
      />
    </div>

    <!-- View Modal -->
    <div
      v-if="showViewModal"
      class="fixed inset-0 z-50 overflow-y-auto"
      @click="showViewModal = false"
    >
      <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity"></div>

        <div
          @click.stop
          class="relative bg-white rounded-lg max-w-4xl w-full p-6"
        >
          <button
            @click="showViewModal = false"
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>

          <div v-if="viewedMedia" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Preview -->
            <div class="flex items-center justify-center bg-gray-100 rounded-lg p-4">
              <img
                v-if="isImage(viewedMedia.mime_type)"
                :src="viewedMedia.url"
                :alt="viewedMedia.name"
                class="max-w-full max-h-96 object-contain"
              />
              <div v-else class="text-center">
                <svg class="w-24 h-24 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <p class="text-gray-600 mt-2">{{ viewedMedia.name }}</p>
              </div>
            </div>

            <!-- Details -->
            <div class="space-y-4">
              <h3 class="text-xl font-semibold text-gray-900">File Details</h3>

              <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <p class="mt-1 text-sm text-gray-900">{{ viewedMedia.name }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700">Type</label>
                <p class="mt-1 text-sm text-gray-900">{{ viewedMedia.mime_type }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700">Size</label>
                <p class="mt-1 text-sm text-gray-900">{{ formatFileSize(viewedMedia.size) }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700">URL</label>
                <div class="mt-1 flex items-center space-x-2">
                  <input
                    type="text"
                    :value="viewedMedia.url"
                    readonly
                    class="flex-1 text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded px-3 py-2"
                  />
                  <button
                    @click="copyToClipboard(viewedMedia.url)"
                    class="btn-secondary"
                  >
                    Copy
                  </button>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700">Uploaded</label>
                <p class="mt-1 text-sm text-gray-900">{{ formatDate(viewedMedia.created_at) }}</p>
              </div>

              <div class="pt-4">
                <button
                  @click="confirmDelete(viewedMedia)"
                  class="btn-danger w-full"
                >
                  Delete File
                </button>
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
    >
      <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="showDeleteModal = false"></div>

        <div class="relative bg-white rounded-lg max-w-md w-full p-6">
          <div class="sm:flex sm:items-start">
            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
              <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
              <h3 class="text-lg leading-6 font-medium text-gray-900">
                Delete File
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Are you sure you want to delete "{{ mediaToDelete?.name }}"? This action cannot be undone.
                </p>
              </div>
            </div>
          </div>
          <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
            <button
              @click="deleteMedia"
              :disabled="isDeleting"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
            >
              {{ isDeleting ? 'Deleting...' : 'Delete' }}
            </button>
            <button
              @click="showDeleteModal = false"
              :disabled="isDeleting"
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
import { ref, computed, onMounted } from 'vue'
import { useMediaStore } from '@/stores/media'
import FileUpload from '@/components/common/FileUpload.vue'
import MediaGrid from '@/components/common/MediaGrid.vue'
import SearchInput from '@/components/common/SearchInput.vue'
import FormSelect from '@/components/forms/FormSelect.vue'
import Alert from '@/components/common/Alert.vue'

const mediaStore = useMediaStore()

const filters = ref({
  search: '',
  type: '',
})

const typeOptions = [
  { value: 'image', label: 'Images' },
  { value: 'document', label: 'Documents' },
  { value: 'video', label: 'Videos' },
]

const showViewModal = ref(false)
const showDeleteModal = ref(false)
const viewedMedia = ref(null)
const mediaToDelete = ref(null)
const selectedMediaId = ref(null)
const isDeleting = ref(false)
const alertMessage = ref('')
const alertType = ref('success')

const filteredMedia = computed(() => {
  let media = [...(mediaStore.mediaFiles || [])]

  // Search filter
  if (filters.value.search) {
    const search = filters.value.search.toLowerCase()
    media = media.filter(m =>
      m.name.toLowerCase().includes(search)
    )
  }

  // Type filter
  if (filters.value.type) {
    if (filters.value.type === 'image') {
      media = media.filter(m => m.mime_type?.startsWith('image/'))
    } else if (filters.value.type === 'document') {
      media = media.filter(m =>
        m.mime_type?.includes('pdf') ||
        m.mime_type?.includes('document') ||
        m.mime_type?.includes('msword') ||
        m.mime_type?.includes('spreadsheet')
      )
    } else if (filters.value.type === 'video') {
      media = media.filter(m => m.mime_type?.startsWith('video/'))
    }
  }

  return media
})

onMounted(async () => {
  await mediaStore.fetchMedia()
})

async function handleUpload(file) {
  try {
    await mediaStore.uploadFile(file)
    alertType.value = 'success'
    alertMessage.value = 'File uploaded successfully'
  } catch (error) {
    console.error('Upload failed:', error)
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Upload failed'
  }
}

function handleSearch(searchTerm) {
  filters.value.search = searchTerm
}

function filterMedia() {
  // Filtering happens automatically via computed property
}

function clearFilters() {
  filters.value.search = ''
  filters.value.type = ''
}

function handleSelect(media) {
  selectedMediaId.value = media.id
  mediaStore.selectMedia(media)
}

function handleView(media) {
  viewedMedia.value = media
  showViewModal.value = true
}

function confirmDelete(media) {
  mediaToDelete.value = media
  showDeleteModal.value = true
  showViewModal.value = false
}

async function deleteMedia() {
  if (!mediaToDelete.value) return

  isDeleting.value = true
  try {
    await mediaStore.deleteMedia(mediaToDelete.value.id)
    alertType.value = 'success'
    alertMessage.value = 'File deleted successfully'
    showDeleteModal.value = false
    mediaToDelete.value = null
  } catch (error) {
    console.error('Delete failed:', error)
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Delete failed'
  } finally {
    isDeleting.value = false
  }
}

function isImage(mimeType) {
  return mimeType?.startsWith('image/')
}

function formatFileSize(bytes) {
  if (bytes === 0) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i]
}

function formatDate(dateString) {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

async function copyToClipboard(text) {
  try {
    await navigator.clipboard.writeText(text)
    alertType.value = 'success'
    alertMessage.value = 'URL copied to clipboard'
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = 'Failed to copy URL'
  }
}
</script>
