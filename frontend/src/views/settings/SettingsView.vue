<template>
  <div class="container mx-auto px-4 py-8">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Settings</h1>
      <p class="mt-2 text-sm text-gray-600">Manage your site configuration and preferences</p>
    </div>

    <!-- Tabs -->
    <div class="mb-8 border-b border-gray-200">
      <nav class="-mb-px flex space-x-8">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="activeTab = tab.id"
          :class="[
            'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors',
            activeTab === tab.id
              ? 'border-blue-500 text-blue-600'
              : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
          ]"
        >
          {{ tab.name }}
        </button>
      </nav>
    </div>

    <!-- Loading State -->
    <div v-if="settingsStore.isLoading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="settingsStore.error" class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded">
      {{ settingsStore.error }}
    </div>

    <!-- Settings Content -->
    <div v-else class="bg-white shadow rounded-lg">
      <!-- General Settings Tab -->
      <div v-show="activeTab === 'general'" class="p-6">
        <form @submit.prevent="saveGeneralSettings">
          <div class="space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
              <input
                v-model="generalSettings.site_name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="My Awesome Site"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Tagline</label>
              <input
                v-model="generalSettings.site_tagline"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Just another Kalimah CMS site"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Site Description</label>
              <textarea
                v-model="generalSettings.site_description"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="A brief description of your site"
              ></textarea>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Admin Email</label>
              <input
                v-model="generalSettings.admin_email"
                type="email"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="admin@example.com"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
              <select
                v-model="generalSettings.timezone"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <option value="UTC">UTC</option>
                <option value="Asia/Jakarta">Asia/Jakarta (WIB)</option>
                <option value="Asia/Makassar">Asia/Makassar (WITA)</option>
                <option value="Asia/Jayapura">Asia/Jayapura (WIT)</option>
                <option value="America/New_York">America/New York (EST)</option>
                <option value="Europe/London">Europe/London (GMT)</option>
                <option value="Asia/Tokyo">Asia/Tokyo (JST)</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Date Format</label>
              <select
                v-model="generalSettings.date_format"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <option value="Y-m-d">YYYY-MM-DD (2025-01-25)</option>
                <option value="d/m/Y">DD/MM/YYYY (25/01/2025)</option>
                <option value="m/d/Y">MM/DD/YYYY (01/25/2025)</option>
                <option value="F j, Y">Month D, YYYY (January 25, 2025)</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Time Format</label>
              <select
                v-model="generalSettings.time_format"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <option value="H:i">24-hour (14:30)</option>
                <option value="g:i A">12-hour (2:30 PM)</option>
              </select>
            </div>

            <div class="flex items-center">
              <input
                v-model="generalSettings.site_online"
                type="checkbox"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label class="ml-2 block text-sm text-gray-700">Site is online (disable for maintenance)</label>
            </div>
          </div>

          <div class="mt-6 flex justify-end">
            <button
              type="submit"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
              Save General Settings
            </button>
          </div>
        </form>
      </div>

      <!-- Reading Settings Tab -->
      <div v-show="activeTab === 'reading'" class="p-6">
        <form @submit.prevent="saveReadingSettings">
          <div class="space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Posts Per Page</label>
              <input
                v-model.number="readingSettings.posts_per_page"
                type="number"
                min="1"
                max="100"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
              <p class="mt-1 text-xs text-gray-500">Number of posts to display per page</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-3">Homepage Display</label>
              <div class="space-y-2">
                <div class="flex items-center">
                  <input
                    v-model="readingSettings.homepage_type"
                    type="radio"
                    value="posts"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                  />
                  <label class="ml-2 block text-sm text-gray-700">Latest posts</label>
                </div>
                <div class="flex items-center">
                  <input
                    v-model="readingSettings.homepage_type"
                    type="radio"
                    value="page"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                  />
                  <label class="ml-2 block text-sm text-gray-700">Static page</label>
                </div>
              </div>
            </div>

            <div v-if="readingSettings.homepage_type === 'page'">
              <label class="block text-sm font-medium text-gray-700 mb-2">Homepage</label>
              <select
                v-model.number="readingSettings.homepage_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <option :value="null">Select a page</option>
                <option v-for="page in pages" :key="page.id" :value="page.id">
                  {{ page.title }}
                </option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Posts Page</label>
              <select
                v-model.number="readingSettings.posts_page_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <option :value="null">Select a page</option>
                <option v-for="page in pages" :key="page.id" :value="page.id">
                  {{ page.title }}
                </option>
              </select>
              <p class="mt-1 text-xs text-gray-500">Page to display posts archive</p>
            </div>

            <div class="flex items-center">
              <input
                v-model="readingSettings.show_excerpts"
                type="checkbox"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label class="ml-2 block text-sm text-gray-700">Show excerpts instead of full content in archives</label>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Excerpt Length (words)</label>
              <input
                v-model.number="readingSettings.excerpt_length"
                type="number"
                min="10"
                max="500"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
            </div>
          </div>

          <div class="mt-6 flex justify-end">
            <button
              type="submit"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
              Save Reading Settings
            </button>
          </div>
        </form>
      </div>

      <!-- Media Settings Tab -->
      <div v-show="activeTab === 'media'" class="p-6">
        <form @submit.prevent="saveMediaSettings">
          <div class="space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Max Upload Size (MB)</label>
              <input
                v-model.number="mediaSettings.max_upload_size"
                type="number"
                min="1"
                max="100"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
              <p class="mt-1 text-xs text-gray-500">Maximum file size for uploads</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Allowed Image Types</label>
              <div class="space-y-2">
                <div class="flex items-center">
                  <input
                    v-model="mediaSettings.allowed_image_types"
                    type="checkbox"
                    value="jpg"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-700">JPG/JPEG</label>
                </div>
                <div class="flex items-center">
                  <input
                    v-model="mediaSettings.allowed_image_types"
                    type="checkbox"
                    value="png"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-700">PNG</label>
                </div>
                <div class="flex items-center">
                  <input
                    v-model="mediaSettings.allowed_image_types"
                    type="checkbox"
                    value="gif"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-700">GIF</label>
                </div>
                <div class="flex items-center">
                  <input
                    v-model="mediaSettings.allowed_image_types"
                    type="checkbox"
                    value="webp"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-700">WebP</label>
                </div>
                <div class="flex items-center">
                  <input
                    v-model="mediaSettings.allowed_image_types"
                    type="checkbox"
                    value="svg"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-700">SVG</label>
                </div>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Allowed Document Types</label>
              <div class="space-y-2">
                <div class="flex items-center">
                  <input
                    v-model="mediaSettings.allowed_document_types"
                    type="checkbox"
                    value="pdf"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-700">PDF</label>
                </div>
                <div class="flex items-center">
                  <input
                    v-model="mediaSettings.allowed_document_types"
                    type="checkbox"
                    value="doc"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-700">DOC/DOCX</label>
                </div>
                <div class="flex items-center">
                  <input
                    v-model="mediaSettings.allowed_document_types"
                    type="checkbox"
                    value="xls"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-700">XLS/XLSX</label>
                </div>
                <div class="flex items-center">
                  <input
                    v-model="mediaSettings.allowed_document_types"
                    type="checkbox"
                    value="txt"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label class="ml-2 block text-sm text-gray-700">TXT</label>
                </div>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Image Quality (%)</label>
              <input
                v-model.number="mediaSettings.image_quality"
                type="number"
                min="1"
                max="100"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
              <p class="mt-1 text-xs text-gray-500">Quality for JPEG compression (1-100)</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Thumbnail Size</label>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <input
                    v-model.number="mediaSettings.thumbnail_width"
                    type="number"
                    min="50"
                    max="1000"
                    placeholder="Width"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>
                <div>
                  <input
                    v-model.number="mediaSettings.thumbnail_height"
                    type="number"
                    min="50"
                    max="1000"
                    placeholder="Height"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>
              </div>
              <p class="mt-1 text-xs text-gray-500">Default thumbnail dimensions in pixels</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Medium Size</label>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <input
                    v-model.number="mediaSettings.medium_width"
                    type="number"
                    min="50"
                    max="2000"
                    placeholder="Width"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>
                <div>
                  <input
                    v-model.number="mediaSettings.medium_height"
                    type="number"
                    min="50"
                    max="2000"
                    placeholder="Height"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>
              </div>
              <p class="mt-1 text-xs text-gray-500">Medium image dimensions in pixels</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Large Size</label>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <input
                    v-model.number="mediaSettings.large_width"
                    type="number"
                    min="50"
                    max="3000"
                    placeholder="Width"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>
                <div>
                  <input
                    v-model.number="mediaSettings.large_height"
                    type="number"
                    min="50"
                    max="3000"
                    placeholder="Height"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>
              </div>
              <p class="mt-1 text-xs text-gray-500">Large image dimensions in pixels</p>
            </div>
          </div>

          <div class="mt-6 flex justify-end">
            <button
              type="submit"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
              Save Media Settings
            </button>
          </div>
        </form>
      </div>

      <!-- SEO Settings Tab -->
      <div v-show="activeTab === 'seo'" class="p-6">
        <form @submit.prevent="saveSeoSettings">
          <div class="space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Meta Keywords</label>
              <input
                v-model="seoSettings.meta_keywords"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="cms, blog, content management"
              />
              <p class="mt-1 text-xs text-gray-500">Comma-separated keywords for SEO</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Google Analytics ID</label>
              <input
                v-model="seoSettings.google_analytics_id"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="G-XXXXXXXXXX"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Google Search Console</label>
              <input
                v-model="seoSettings.google_search_console"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Verification code"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Facebook App ID</label>
              <input
                v-model="seoSettings.facebook_app_id"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="123456789012345"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Twitter Handle</label>
              <input
                v-model="seoSettings.twitter_handle"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="@yourusername"
              />
            </div>

            <div class="flex items-center">
              <input
                v-model="seoSettings.enable_sitemap"
                type="checkbox"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label class="ml-2 block text-sm text-gray-700">Enable XML Sitemap</label>
            </div>

            <div class="flex items-center">
              <input
                v-model="seoSettings.enable_robots_txt"
                type="checkbox"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label class="ml-2 block text-sm text-gray-700">Enable robots.txt</label>
            </div>
          </div>

          <div class="mt-6 flex justify-end">
            <button
              type="submit"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
              Save SEO Settings
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Success Toast -->
    <div
      v-if="showSuccessToast"
      class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transition-opacity"
    >
      Settings saved successfully!
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useSettingsStore } from '@/stores/settings'
import { pagesApi } from '@/api/pages'

const settingsStore = useSettingsStore()

const activeTab = ref('general')
const showSuccessToast = ref(false)
const pages = ref([])

const tabs = [
  { id: 'general', name: 'General' },
  { id: 'reading', name: 'Reading' },
  { id: 'media', name: 'Media' },
  { id: 'seo', name: 'SEO' }
]

// General Settings
const generalSettings = reactive({
  site_name: '',
  site_tagline: '',
  site_description: '',
  admin_email: '',
  timezone: 'UTC',
  date_format: 'Y-m-d',
  time_format: 'H:i',
  site_online: true
})

// Reading Settings
const readingSettings = reactive({
  posts_per_page: 10,
  homepage_type: 'posts',
  homepage_id: null,
  posts_page_id: null,
  show_excerpts: true,
  excerpt_length: 55
})

// Media Settings
const mediaSettings = reactive({
  max_upload_size: 10,
  allowed_image_types: ['jpg', 'png', 'gif', 'webp'],
  allowed_document_types: ['pdf', 'doc', 'txt'],
  image_quality: 85,
  thumbnail_width: 150,
  thumbnail_height: 150,
  medium_width: 300,
  medium_height: 300,
  large_width: 1024,
  large_height: 1024
})

// SEO Settings
const seoSettings = reactive({
  meta_keywords: '',
  google_analytics_id: '',
  google_search_console: '',
  facebook_app_id: '',
  twitter_handle: '',
  enable_sitemap: true,
  enable_robots_txt: true
})

onMounted(async () => {
  try {
    // Fetch all settings
    await settingsStore.fetchAll()

    // Populate form data from store
    Object.keys(generalSettings).forEach(key => {
      const value = settingsStore.getSetting(key)
      if (value !== null) {
        generalSettings[key] = value === 'true' ? true : value === 'false' ? false : value
      }
    })

    Object.keys(readingSettings).forEach(key => {
      const value = settingsStore.getSetting(key)
      if (value !== null) {
        readingSettings[key] = value
      }
    })

    Object.keys(mediaSettings).forEach(key => {
      const value = settingsStore.getSetting(key)
      if (value !== null) {
        // Handle array values (stored as JSON strings)
        if (key.includes('allowed_') && typeof value === 'string') {
          try {
            mediaSettings[key] = JSON.parse(value)
          } catch {
            mediaSettings[key] = value.split(',')
          }
        } else {
          mediaSettings[key] = value
        }
      }
    })

    Object.keys(seoSettings).forEach(key => {
      const value = settingsStore.getSetting(key)
      if (value !== null) {
        seoSettings[key] = value === 'true' ? true : value === 'false' ? false : value
      }
    })

    // Fetch pages for reading settings
    const pagesData = await pagesApi.getAll({ per_page: 100 })
    pages.value = pagesData.data || []
  } catch (error) {
    console.error('Failed to load settings:', error)
  }
})

async function saveGeneralSettings() {
  try {
    await settingsStore.updateBulk(generalSettings)
    showToast()
  } catch (error) {
    console.error('Failed to save general settings:', error)
  }
}

async function saveReadingSettings() {
  try {
    await settingsStore.updateBulk(readingSettings)
    showToast()
  } catch (error) {
    console.error('Failed to save reading settings:', error)
  }
}

async function saveMediaSettings() {
  try {
    // Convert arrays to JSON strings for storage
    const settingsToSave = { ...mediaSettings }
    settingsToSave.allowed_image_types = JSON.stringify(mediaSettings.allowed_image_types)
    settingsToSave.allowed_document_types = JSON.stringify(mediaSettings.allowed_document_types)

    await settingsStore.updateBulk(settingsToSave)
    showToast()
  } catch (error) {
    console.error('Failed to save media settings:', error)
  }
}

async function saveSeoSettings() {
  try {
    await settingsStore.updateBulk(seoSettings)
    showToast()
  } catch (error) {
    console.error('Failed to save SEO settings:', error)
  }
}

function showToast() {
  showSuccessToast.value = true
  setTimeout(() => {
    showSuccessToast.value = false
  }, 3000)
}
</script>
