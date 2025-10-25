<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Posts</h1>
        <p class="text-sm text-gray-600 mt-1">Manage your blog posts</p>
      </div>
      <router-link
        to="/admin/posts/create"
        class="btn-primary inline-flex items-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        New Post
      </router-link>
    </div>

    <!-- Filters -->
    <div class="card mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <SearchInput
          v-model="filters.search"
          placeholder="Search posts..."
          @search="handleSearch"
        />

        <FormSelect
          v-model="filters.status"
          :options="statusOptions"
          placeholder="All Status"
          value-key="value"
          label-key="label"
          @update:modelValue="fetchPostsData"
        />

        <FormSelect
          v-model="filters.category_id"
          :options="categoriesStore.categories"
          placeholder="All Categories"
          value-key="id"
          label-key="name"
          @update:modelValue="fetchPostsData"
        />

        <button
          v-if="hasActiveFilters"
          @click="clearFilters"
          class="btn-secondary"
        >
          Clear Filters
        </button>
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

    <!-- Posts table -->
    <div class="card">
      <div v-if="postsStore.isLoading" class="text-center py-12">
        <svg class="animate-spin h-8 w-8 mx-auto text-blue-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="text-gray-600 mt-2">Loading posts...</p>
      </div>

      <div v-else-if="postsStore.posts.length === 0" class="text-center py-12">
        <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mt-4">No posts found</h3>
        <p class="text-gray-600 mt-2">Get started by creating a new post.</p>
        <router-link to="/admin/posts/create" class="btn-primary mt-4 inline-flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Create Post
        </router-link>
      </div>

      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Title
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Category
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Author
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Date
              </th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="post in postsStore.posts" :key="post.id" class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <div class="flex items-center">
                  <div>
                    <div class="text-sm font-medium text-gray-900">
                      {{ post.title }}
                    </div>
                    <div class="text-sm text-gray-500">
                      {{ post.slug }}
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span v-if="post.category" class="text-sm text-gray-900">
                  {{ post.category.name }}
                </span>
                <span v-else class="text-sm text-gray-500">-</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm text-gray-900">
                  {{ post.author?.name || 'Unknown' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                  :class="getStatusClass(post.status)"
                >
                  {{ post.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(post.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <router-link
                  :to="`/admin/posts/${post.id}/edit`"
                  class="text-blue-600 hover:text-blue-900 mr-3"
                >
                  Edit
                </router-link>
                <button
                  @click="confirmDelete(post)"
                  class="text-red-600 hover:text-red-900"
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
        v-if="postsStore.posts.length > 0"
        :current-page="postsStore.pagination.current_page"
        :total-pages="postsStore.pagination.last_page"
        :per-page="postsStore.pagination.per_page"
        :total="postsStore.pagination.total"
        @page-changed="handlePageChange"
      />
    </div>

    <!-- Delete confirmation modal -->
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
                Delete Post
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Are you sure you want to delete "{{ postToDelete?.title }}"? This action cannot be undone.
                </p>
              </div>
            </div>
          </div>
          <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
            <button
              @click="deletePost"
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
import { ref, reactive, computed, onMounted } from 'vue'
import { usePostsStore } from '@/stores/posts'
import { useCategoriesStore } from '@/stores/categories'
import SearchInput from '@/components/common/SearchInput.vue'
import FormSelect from '@/components/forms/FormSelect.vue'
import Pagination from '@/components/common/Pagination.vue'
import Alert from '@/components/common/Alert.vue'

const postsStore = usePostsStore()
const categoriesStore = useCategoriesStore()

const filters = reactive({
  search: '',
  status: '',
  category_id: '',
  page: 1,
})

const statusOptions = [
  { value: 'published', label: 'Published' },
  { value: 'draft', label: 'Draft' },
  { value: 'scheduled', label: 'Scheduled' },
]

const showDeleteModal = ref(false)
const postToDelete = ref(null)
const isDeleting = ref(false)
const alertMessage = ref('')
const alertType = ref('success')

const hasActiveFilters = computed(() => {
  return filters.search || filters.status || filters.category_id
})

onMounted(async () => {
  await Promise.all([
    fetchPostsData(),
    categoriesStore.fetchCategories(),
  ])
})

async function fetchPostsData() {
  try {
    const params = {
      page: filters.page,
    }

    if (filters.search) params.search = filters.search
    if (filters.status) params.status = filters.status
    if (filters.category_id) params.category_id = filters.category_id

    await postsStore.fetchPosts(params)
  } catch (error) {
    console.error('Failed to fetch posts:', error)
    alertType.value = 'error'
    alertMessage.value = 'Failed to load posts. Please try again.'
  }
}

function handleSearch(searchTerm) {
  filters.search = searchTerm
  filters.page = 1
  fetchPostsData()
}

function handlePageChange(page) {
  filters.page = page
  fetchPostsData()
}

function clearFilters() {
  filters.search = ''
  filters.status = ''
  filters.category_id = ''
  filters.page = 1
  fetchPostsData()
}

function confirmDelete(post) {
  postToDelete.value = post
  showDeleteModal.value = true
}

async function deletePost() {
  if (!postToDelete.value) return

  isDeleting.value = true
  try {
    await postsStore.deletePost(postToDelete.value.id)
    alertType.value = 'success'
    alertMessage.value = 'Post deleted successfully'
    showDeleteModal.value = false
    postToDelete.value = null
  } catch (error) {
    console.error('Failed to delete post:', error)
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to delete post'
  } finally {
    isDeleting.value = false
  }
}

function getStatusClass(status) {
  const classes = {
    published: 'bg-green-100 text-green-800',
    draft: 'bg-gray-100 text-gray-800',
    scheduled: 'bg-blue-100 text-blue-800',
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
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
</script>
