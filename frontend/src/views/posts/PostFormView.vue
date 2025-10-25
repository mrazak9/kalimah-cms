<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">
          {{ isEdit ? 'Edit Post' : 'Create New Post' }}
        </h1>
        <p class="text-sm text-gray-600 mt-1">
          {{ isEdit ? 'Update your post information' : 'Fill in the details to create a new post' }}
        </p>
      </div>
      <router-link
        to="/admin/posts"
        class="btn-secondary inline-flex items-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Posts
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
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Post Content</h2>

            <FormInput
              v-model="formData.title"
              label="Title"
              placeholder="Enter post title"
              :error="errors.title"
              :disabled="isLoading"
              required
            />

            <FormInput
              v-model="formData.slug"
              label="Slug"
              placeholder="post-slug"
              :error="errors.slug"
              :disabled="isLoading"
              help="URL-friendly version of the title"
            />

            <FormTextarea
              v-model="formData.excerpt"
              label="Excerpt"
              placeholder="Brief summary of the post..."
              :rows="3"
              :error="errors.excerpt"
              :disabled="isLoading"
              help="Short description for post preview"
            />

            <FormTextarea
              v-model="formData.content"
              label="Content"
              placeholder="Write your post content here..."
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
              help="Leave empty to use post title"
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

            <FormInput
              v-model="formData.published_at"
              type="datetime-local"
              label="Publish Date"
              :error="errors.published_at"
              :disabled="isLoading"
              help="Leave empty for immediate publish"
            />

            <div class="flex items-center mt-4">
              <input
                id="is_featured"
                v-model="formData.is_featured"
                type="checkbox"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label for="is_featured" class="ml-2 block text-sm text-gray-700">
                Featured Post
              </label>
            </div>
          </div>

          <!-- Category & Tags -->
          <div class="card">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Organization</h2>

            <FormSelect
              v-model="formData.category_id"
              label="Category"
              :options="categoriesStore.categories"
              value-key="id"
              label-key="name"
              placeholder="Select category"
              :error="errors.category_id"
              :disabled="isLoading"
            />

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Tags
              </label>
              <div class="flex flex-wrap gap-2 mb-2">
                <span
                  v-for="tagId in formData.tags"
                  :key="tagId"
                  class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800"
                >
                  {{ getTagName(tagId) }}
                  <button
                    type="button"
                    @click="removeTag(tagId)"
                    class="ml-2 text-blue-600 hover:text-blue-800"
                  >
                    ×
                  </button>
                </span>
              </div>
              <select
                v-model="selectedTag"
                @change="addTag"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <option value="">Add tag...</option>
                <option
                  v-for="tag in availableTags"
                  :key="tag.id"
                  :value="tag.id"
                >
                  {{ tag.name }}
                </option>
              </select>
            </div>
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
              {{ isLoading ? 'Saving...' : (isEdit ? 'Update Post' : 'Create Post') }}
            </button>

            <button
              v-if="isEdit"
              type="button"
              @click="confirmDelete"
              :disabled="isLoading"
              class="w-full btn-danger mt-3"
            >
              Delete Post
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
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { usePostsStore } from '@/stores/posts'
import { useCategoriesStore } from '@/stores/categories'
import { useTagsStore } from '@/stores/tags'
import FormInput from '@/components/forms/FormInput.vue'
import FormTextarea from '@/components/forms/FormTextarea.vue'
import FormSelect from '@/components/forms/FormSelect.vue'
import Alert from '@/components/common/Alert.vue'
import MediaPicker from '@/components/common/MediaPicker.vue'

const route = useRoute()
const router = useRouter()
const postsStore = usePostsStore()
const categoriesStore = useCategoriesStore()
const tagsStore = useTagsStore()

const isEdit = computed(() => !!route.params.id)
const postId = computed(() => route.params.id)

const formData = reactive({
  title: '',
  slug: '',
  excerpt: '',
  content: '',
  category_id: '',
  tags: [],
  status: 'draft',
  published_at: '',
  is_featured: false,
  featured_image: '',
  meta_title: '',
  meta_description: '',
  meta_keywords: '',
})

const errors = reactive({})
const selectedTag = ref('')
const isLoading = ref(false)
const imageLoadError = ref(false)
const alertMessage = ref('')
const alertType = ref('success')
const showMediaPicker = ref(false)

const statusOptions = [
  { value: 'draft', label: 'Draft' },
  { value: 'published', label: 'Published' },
  { value: 'scheduled', label: 'Scheduled' },
]

const availableTags = computed(() => {
  return tagsStore.tags.filter(tag => !formData.tags.includes(tag.id))
})

onMounted(async () => {
  await Promise.all([
    categoriesStore.fetchCategories(),
    tagsStore.fetchTags(),
  ])

  if (isEdit.value) {
    await loadPost()
  }
})

// Auto-generate slug from title
watch(() => formData.title, (newTitle) => {
  if (!isEdit.value && newTitle) {
    formData.slug = generateSlug(newTitle)
  }
})

async function loadPost() {
  try {
    isLoading.value = true
    await postsStore.fetchPost(postId.value)

    const post = postsStore.currentPost
    if (post) {
      Object.assign(formData, {
        title: post.title || '',
        slug: post.slug || '',
        excerpt: post.excerpt || '',
        content: post.content || '',
        category_id: post.category_id || '',
        tags: post.tags?.map(t => t.id) || [],
        status: post.status || 'draft',
        published_at: post.published_at ? formatDatetimeLocal(post.published_at) : '',
        is_featured: post.is_featured || false,
        featured_image: post.featured_image || '',
        meta_title: post.meta_title || '',
        meta_description: post.meta_description || '',
        meta_keywords: post.meta_keywords || '',
      })
    }
  } catch (error) {
    console.error('Failed to load post:', error)
    alertType.value = 'error'
    alertMessage.value = 'Failed to load post data'
  } finally {
    isLoading.value = false
  }
}

async function handleSubmit() {
  clearErrors()

  if (!validateForm()) {
    return
  }

  isLoading.value = true

  try {
    const postData = { ...formData }

    if (isEdit.value) {
      await postsStore.updatePost(postId.value, postData)
      alertType.value = 'success'
      alertMessage.value = 'Post updated successfully'
    } else {
      await postsStore.createPost(postData)
      alertType.value = 'success'
      alertMessage.value = 'Post created successfully'
    }

    setTimeout(() => {
      router.push('/admin/posts')
    }, 1000)
  } catch (error) {
    console.error('Failed to save post:', error)

    if (error.response?.data?.errors) {
      Object.assign(errors, error.response.data.errors)
    } else {
      alertType.value = 'error'
      alertMessage.value = error.response?.data?.message || 'Failed to save post'
    }
  } finally {
    isLoading.value = false
  }
}

function validateForm() {
  let isValid = true

  if (!formData.title) {
    errors.title = 'Title is required'
    isValid = false
  }

  if (!formData.content) {
    errors.content = 'Content is required'
    isValid = false
  }

  return isValid
}

function clearErrors() {
  Object.keys(errors).forEach(key => {
    delete errors[key]
  })
}

function addTag() {
  if (selectedTag.value && !formData.tags.includes(selectedTag.value)) {
    formData.tags.push(parseInt(selectedTag.value))
  }
  selectedTag.value = ''
}

function removeTag(tagId) {
  formData.tags = formData.tags.filter(id => id !== tagId)
}

function getTagName(tagId) {
  const tag = tagsStore.tags.find(t => t.id === tagId)
  return tag ? tag.name : ''
}

function generateSlug(title) {
  return title
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '')
}

function formatDatetimeLocal(datetime) {
  if (!datetime) return ''
  const date = new Date(datetime)
  const year = date.getFullYear()
  const month = String(date.getMonth() + 1).padStart(2, '0')
  const day = String(date.getDate()).padStart(2, '0')
  const hours = String(date.getHours()).padStart(2, '0')
  const minutes = String(date.getMinutes()).padStart(2, '0')
  return `${year}-${month}-${day}T${hours}:${minutes}`
}

function confirmDelete() {
  if (confirm('Are you sure you want to delete this post?')) {
    deletePost()
  }
}

async function deletePost() {
  if (!postId.value) return

  isLoading.value = true
  try {
    await postsStore.deletePost(postId.value)
    alertType.value = 'success'
    alertMessage.value = 'Post deleted successfully'
    setTimeout(() => {
      router.push('/admin/posts')
    }, 1000)
  } catch (error) {
    console.error('Failed to delete post:', error)
    alertType.value = 'error'
    alertMessage.value = 'Failed to delete post'
  } finally {
    isLoading.value = false
  }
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
</script>
