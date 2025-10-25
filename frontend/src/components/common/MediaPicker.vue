<template>
  <div
    v-if="show"
    class="fixed inset-0 z-50 overflow-y-auto"
    @click="closeModal"
  >
    <div class="flex items-center justify-center min-h-screen px-4">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

      <div
        @click.stop
        class="relative bg-white rounded-lg max-w-6xl w-full max-h-[90vh] flex flex-col"
      >
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
          <div>
            <h3 class="text-xl font-semibold text-gray-900">Select Media</h3>
            <p class="text-sm text-gray-600 mt-1">Choose an image from your media library</p>
          </div>
          <button
            @click="closeModal"
            class="text-gray-400 hover:text-gray-600"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Tabs -->
        <div class="flex border-b border-gray-200 px-6">
          <button
            @click="activeTab = 'library'"
            class="px-4 py-3 text-sm font-medium border-b-2 transition-colors"
            :class="activeTab === 'library'
              ? 'border-blue-600 text-blue-600'
              : 'border-transparent text-gray-600 hover:text-gray-900'"
          >
            Media Library
          </button>
          <button
            @click="activeTab = 'upload'"
            class="px-4 py-3 text-sm font-medium border-b-2 transition-colors"
            :class="activeTab === 'upload'
              ? 'border-blue-600 text-blue-600'
              : 'border-transparent text-gray-600 hover:text-gray-900'"
          >
            Upload New
          </button>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-6">
          <!-- Library Tab -->
          <div v-if="activeTab === 'library'" class="space-y-4">
            <!-- Search & Filter -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
            </div>

            <!-- Media Grid -->
            <MediaGrid
              :media="filteredMedia"
              :is-loading="mediaStore.isLoading"
              :selected-id="selectedMediaId"
              :show-delete="false"
              @select="handleSelect"
              @view="handleView"
            />

            <!-- Empty State -->
            <div v-if="filteredMedia.length === 0 && !mediaStore.isLoading" class="text-center py-12">
              <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <h3 class="text-lg font-medium text-gray-900 mt-4">No images found</h3>
              <p class="text-gray-600 mt-2">Try uploading a new image or adjust your filters.</p>
            </div>
          </div>

          <!-- Upload Tab -->
          <div v-if="activeTab === 'upload'">
            <FileUpload
              accept="image/*"
              :is-uploading="mediaStore.isUploading"
              :upload-progress="mediaStore.uploadProgress"
              @upload="handleUpload"
            />

            <!-- Recently Uploaded -->
            <div v-if="recentlyUploaded.length > 0" class="mt-6">
              <h4 class="text-sm font-medium text-gray-900 mb-3">Recently Uploaded</h4>
              <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                <div
                  v-for="media in recentlyUploaded"
                  :key="media.id"
                  @click="selectAndClose(media)"
                  class="aspect-square bg-gray-100 rounded-lg overflow-hidden cursor-pointer hover:ring-2 hover:ring-blue-500 transition-all"
                >
                  <img
                    :src="media.url"
                    :alt="media.name"
                    class="w-full h-full object-cover"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-between p-6 border-t border-gray-200 bg-gray-50">
          <div class="text-sm text-gray-600">
            <span v-if="selectedMedia">Selected: {{ selectedMedia.name }}</span>
            <span v-else>No image selected</span>
          </div>
          <div class="flex items-center space-x-3">
            <button
              @click="closeModal"
              class="btn-secondary"
            >
              Cancel
            </button>
            <button
              @click="confirmSelection"
              :disabled="!selectedMedia"
              class="btn-primary"
            >
              Select Image
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useMediaStore } from '@/stores/media'
import MediaGrid from '@/components/common/MediaGrid.vue'
import FileUpload from '@/components/common/FileUpload.vue'
import SearchInput from '@/components/common/SearchInput.vue'
import FormSelect from '@/components/forms/FormSelect.vue'

const props = defineProps({
  show: {
    type: Boolean,
    required: true,
  },
  selectedUrl: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['close', 'select'])

const mediaStore = useMediaStore()

const activeTab = ref('library')
const filters = ref({
  search: '',
  type: 'image',
})

const typeOptions = [
  { value: 'image', label: 'Images Only' },
  { value: 'all', label: 'All Files' },
]

const selectedMedia = ref(null)
const selectedMediaId = ref(null)
const recentlyUploaded = ref([])

const filteredMedia = computed(() => {
  let media = [...mediaStore.mediaFiles]

  // Filter images only by default
  if (filters.value.type === 'image') {
    media = media.filter(m => m.mime_type?.startsWith('image/'))
  }

  // Search filter
  if (filters.value.search) {
    const search = filters.value.search.toLowerCase()
    media = media.filter(m =>
      m.name.toLowerCase().includes(search)
    )
  }

  return media
})

// Watch for show prop to load media
watch(() => props.show, async (newValue) => {
  if (newValue) {
    activeTab.value = 'library'
    selectedMedia.value = null
    selectedMediaId.value = null
    recentlyUploaded.value = []

    // Load media if not already loaded
    if (mediaStore.mediaFiles.length === 0) {
      await mediaStore.fetchMedia()
    }

    // Pre-select if URL provided
    if (props.selectedUrl) {
      const found = mediaStore.mediaFiles.find(m => m.url === props.selectedUrl)
      if (found) {
        selectedMedia.value = found
        selectedMediaId.value = found.id
      }
    }
  }
})

function handleSearch(searchTerm) {
  filters.value.search = searchTerm
}

function filterMedia() {
  // Filtering happens automatically via computed property
}

function handleSelect(media) {
  selectedMedia.value = media
  selectedMediaId.value = media.id
}

function handleView(media) {
  selectedMedia.value = media
  selectedMediaId.value = media.id
}

async function handleUpload(file) {
  try {
    const result = await mediaStore.uploadFile(file)

    // Add to recently uploaded
    recentlyUploaded.value.unshift(result.media)

    // Auto select uploaded image
    selectedMedia.value = result.media
    selectedMediaId.value = result.media.id

    // Switch to library tab after upload
    setTimeout(() => {
      activeTab.value = 'library'
    }, 1000)
  } catch (error) {
    console.error('Upload failed:', error)
  }
}

function selectAndClose(media) {
  selectedMedia.value = media
  selectedMediaId.value = media.id
  confirmSelection()
}

function confirmSelection() {
  if (selectedMedia.value) {
    emit('select', selectedMedia.value)
    closeModal()
  }
}

function closeModal() {
  emit('close')
}
</script>
