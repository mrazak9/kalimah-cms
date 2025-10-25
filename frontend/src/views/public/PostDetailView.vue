<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center min-h-screen">
      <div class="relative">
        <div class="animate-spin rounded-full h-16 w-16 border-4 border-gray-200 border-t-blue-600"></div>
        <div class="absolute inset-0 flex items-center justify-center">
          <div class="w-8 h-8 bg-blue-600 rounded-full animate-pulse"></div>
        </div>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="max-w-2xl mx-auto px-4 py-20">
      <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-lg shadow-sm">
        <div class="flex items-center mb-4">
          <svg class="w-6 h-6 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <p class="text-red-800 font-medium">{{ error }}</p>
        </div>
        <router-link to="/" class="inline-flex items-center text-sm text-red-700 hover:text-red-800 font-medium">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Back to Home
        </router-link>
      </div>
    </div>

    <!-- Post Content -->
    <article v-else-if="post" class="pb-16">
      <!-- Featured Image Header -->
      <div v-if="post.featured_image" class="relative h-96 md:h-[500px] overflow-hidden">
        <img
          :src="post.featured_image"
          :alt="post.title"
          class="w-full h-full object-cover"
        />
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>

        <!-- Title Overlay on Image -->
        <div class="absolute bottom-0 left-0 right-0 p-8 md:p-12">
          <div class="max-w-4xl mx-auto">
            <!-- Categories -->
            <div v-if="post.categories && post.categories.length" class="flex flex-wrap gap-2 mb-4">
              <router-link
                v-for="category in post.categories"
                :key="category.id"
                :to="`/category/${category.slug}`"
                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/90 text-white hover:bg-blue-600 backdrop-blur-sm transition-colors"
              >
                {{ category.name }}
              </router-link>
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4 leading-tight">
              {{ post.title }}
            </h1>

            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-200">
              <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>{{ post.author?.name || 'Admin' }}</span>
              </div>
              <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>{{ formatDate(post.published_at || post.created_at) }}</span>
              </div>
              <div v-if="post.views_count" class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>{{ post.views_count }} views</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- No Featured Image - Header Section -->
      <div v-else class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 py-16 md:py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <!-- Categories -->
          <div v-if="post.categories && post.categories.length" class="flex flex-wrap gap-2 mb-6">
            <router-link
              v-for="category in post.categories"
              :key="category.id"
              :to="`/category/${category.slug}`"
              class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white hover:bg-white/30 backdrop-blur-sm transition-colors"
            >
              {{ category.name }}
            </router-link>
          </div>

          <!-- Title -->
          <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight">
            {{ post.title }}
          </h1>

          <!-- Meta Info -->
          <div class="flex flex-wrap items-center gap-4 text-sm text-blue-100">
            <div class="flex items-center">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              <span>{{ post.author?.name || 'Admin' }}</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span>{{ formatDate(post.published_at || post.created_at) }}</span>
            </div>
            <div v-if="post.views_count" class="flex items-center">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              <span>{{ post.views_count }} views</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Article Content -->
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
          <!-- Excerpt -->
          <div v-if="post.excerpt" class="bg-gradient-to-r from-blue-50 to-indigo-50 p-8 border-l-4 border-blue-600">
            <p class="text-lg text-gray-700 italic leading-relaxed">
              {{ post.excerpt }}
            </p>
          </div>

          <!-- Main Content -->
          <div class="prose prose-lg max-w-none p-8 md:p-12">
            <div v-html="post.content" class="post-content"></div>
          </div>

          <!-- Tags -->
          <div v-if="post.tags && post.tags.length" class="px-8 md:px-12 pb-8">
            <div class="flex flex-wrap items-center gap-2 pt-6 border-t border-gray-200">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
              </svg>
              <router-link
                v-for="tag in post.tags"
                :key="tag.id"
                :to="`/tag/${tag.slug}`"
                class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors"
              >
                #{{ tag.name }}
              </router-link>
            </div>
          </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="mt-12 flex justify-between items-center">
          <router-link
            to="/"
            class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-all shadow-sm hover:shadow-md"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Home
          </router-link>
        </div>
      </div>
    </article>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()
const post = ref(null)
const loading = ref(true)
const error = ref(null)

function formatDate(dateString) {
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

async function fetchPost() {
  loading.value = true
  error.value = null

  try {
    const response = await fetch(`http://localhost:8000/api/public/posts/${route.params.slug}`)

    if (!response.ok) {
      if (response.status === 404) {
        error.value = 'Post not found'
      } else {
        error.value = 'Failed to load post'
      }
      return
    }

    const data = await response.json()
    post.value = data.data || data.post || data
  } catch (err) {
    console.error('Failed to fetch post:', err)
    error.value = 'An error occurred while loading the post'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchPost()
})
</script>

<style scoped>
/* Typography improvements for post content */
:deep(.post-content) {
  color: #374151;
  line-height: 1.8;
}

:deep(.post-content h1),
:deep(.post-content h2),
:deep(.post-content h3),
:deep(.post-content h4) {
  color: #111827;
  font-weight: 700;
  margin-top: 2em;
  margin-bottom: 1em;
  line-height: 1.3;
}

:deep(.post-content h1) {
  font-size: 2.25em;
}

:deep(.post-content h2) {
  font-size: 1.875em;
}

:deep(.post-content h3) {
  font-size: 1.5em;
}

:deep(.post-content p) {
  margin-bottom: 1.25em;
}

:deep(.post-content a) {
  color: #2563eb;
  text-decoration: underline;
  text-decoration-color: #93c5fd;
  transition: all 0.2s;
}

:deep(.post-content a:hover) {
  color: #1d4ed8;
  text-decoration-color: #2563eb;
}

:deep(.post-content img) {
  border-radius: 0.75rem;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  margin: 2em 0;
}

:deep(.post-content blockquote) {
  border-left: 4px solid #3b82f6;
  padding-left: 1.5em;
  margin: 1.5em 0;
  font-style: italic;
  color: #6b7280;
  background: #f3f4f6;
  padding: 1em 1.5em;
  border-radius: 0.5rem;
}

:deep(.post-content code) {
  background: #f3f4f6;
  padding: 0.2em 0.4em;
  border-radius: 0.25rem;
  font-size: 0.875em;
  color: #ef4444;
}

:deep(.post-content pre) {
  background: #1f2937;
  color: #f3f4f6;
  padding: 1.25em;
  border-radius: 0.75rem;
  overflow-x: auto;
  margin: 1.5em 0;
}

:deep(.post-content pre code) {
  background: transparent;
  padding: 0;
  color: inherit;
}

:deep(.post-content ul),
:deep(.post-content ol) {
  margin: 1.25em 0;
  padding-left: 1.5em;
}

:deep(.post-content li) {
  margin-bottom: 0.5em;
}

:deep(.post-content table) {
  width: 100%;
  border-collapse: collapse;
  margin: 2em 0;
}

:deep(.post-content th),
:deep(.post-content td) {
  padding: 0.75em;
  border: 1px solid #e5e7eb;
  text-align: left;
}

:deep(.post-content th) {
  background: #f9fafb;
  font-weight: 600;
}

:deep(.post-content hr) {
  margin: 2em 0;
  border: none;
  border-top: 2px solid #e5e7eb;
}
</style>
