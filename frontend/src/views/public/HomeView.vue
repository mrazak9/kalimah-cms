<template>
  <div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    <!-- Hero Section - Modern & Eye-catching -->
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700">
      <!-- Decorative Background -->
      <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl animate-blob"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-4000"></div>
      </div>

      <!-- Hero Content -->
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
        <div class="text-center">
          <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-white mb-6 tracking-tight">
            {{ siteName }}
          </h1>
          <p class="text-xl md:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto">
            {{ siteTagline }}
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a
              href="#posts"
              class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-full text-blue-700 bg-white hover:bg-blue-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
            >
              Explore Posts
              <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </a>
          </div>
        </div>
      </div>

      <!-- Wave Divider -->
      <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" class="w-full h-auto">
          <path fill="#F9FAFB" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
        </svg>
      </div>
    </div>

    <!-- Posts Section -->
    <div id="posts" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <!-- Section Header -->
      <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Latest Posts</h2>
        <p class="text-lg text-gray-600">Discover our latest articles and insights</p>
      </div>

      <!-- Loading State -->
      <div v-if="postsStore.isLoading" class="flex justify-center py-20">
        <div class="relative">
          <div class="animate-spin rounded-full h-16 w-16 border-4 border-gray-200 border-t-blue-600"></div>
          <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-8 h-8 bg-blue-600 rounded-full animate-pulse"></div>
          </div>
        </div>
      </div>

      <!-- Error State -->
      <div v-else-if="postsStore.error" class="max-w-md mx-auto">
        <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-lg shadow-sm">
          <div class="flex items-center">
            <svg class="w-6 h-6 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-red-800 font-medium">{{ postsStore.error }}</p>
          </div>
        </div>
      </div>

      <!-- Posts Grid -->
      <div v-else>
        <!-- Empty State -->
        <div v-if="posts.length === 0" class="text-center py-20">
          <svg class="mx-auto h-24 w-24 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <p class="text-xl text-gray-500 font-medium">No posts available yet</p>
          <p class="text-gray-400 mt-2">Check back soon for new content!</p>
        </div>

        <!-- Posts Cards Grid -->
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <article
            v-for="post in posts"
            :key="post.id"
            class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2"
          >
            <!-- Featured Image -->
            <router-link :to="`/posts/${post.slug}`" class="block relative overflow-hidden">
              <div v-if="post.featured_image" class="aspect-w-16 aspect-h-9 bg-gray-100">
                <img
                  :src="post.featured_image"
                  :alt="post.title"
                  class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500"
                  loading="lazy"
                />
              </div>
              <div v-else class="w-full h-56 bg-gradient-to-br from-blue-400 via-indigo-500 to-purple-600 group-hover:from-blue-500 group-hover:via-indigo-600 group-hover:to-purple-700 transition-all duration-500"></div>

              <!-- Overlay gradient on hover -->
              <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </router-link>

            <!-- Content -->
            <div class="p-6">
              <!-- Categories -->
              <div v-if="post.categories && post.categories.length" class="flex flex-wrap gap-2 mb-3">
                <router-link
                  v-for="category in post.categories.slice(0, 2)"
                  :key="category.id"
                  :to="`/category/${category.slug}`"
                  class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 hover:bg-blue-200 transition-colors"
                >
                  {{ category.name }}
                </router-link>
              </div>

              <!-- Title -->
              <router-link :to="`/posts/${post.slug}`">
                <h2 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors line-clamp-2 leading-tight">
                  {{ post.title }}
                </h2>
              </router-link>

              <!-- Excerpt -->
              <p class="text-gray-600 text-sm mb-5 line-clamp-3 leading-relaxed">
                {{ post.excerpt || stripHtml(post.content).substring(0, 150) + '...' }}
              </p>

              <!-- Meta & Read More -->
              <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <div class="flex items-center text-xs text-gray-500 space-x-3">
                  <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>{{ formatDate(post.published_at || post.created_at) }}</span>
                  </div>
                </div>
                <router-link
                  :to="`/posts/${post.slug}`"
                  class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 group/link"
                >
                  Read more
                  <svg class="w-4 h-4 ml-1 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </router-link>
              </div>
            </div>
          </article>
        </div>

        <!-- Pagination -->
        <div v-if="pagination.last_page > 1" class="mt-16">
          <nav class="flex justify-center items-center space-x-2">
            <!-- Previous Button -->
            <button
              @click="loadPage(pagination.current_page - 1)"
              :disabled="pagination.current_page === 1"
              class="px-4 py-2 rounded-lg text-sm font-medium transition-all disabled:opacity-50 disabled:cursor-not-allowed bg-white text-gray-700 hover:bg-gray-50 border border-gray-300 shadow-sm"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </button>

            <!-- Page Numbers -->
            <button
              v-for="page in paginationPages"
              :key="page"
              @click="loadPage(page)"
              class="px-4 py-2 rounded-lg text-sm font-medium transition-all"
              :class="page === pagination.current_page
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/50 scale-105'
                : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-300 shadow-sm hover:shadow-md'"
            >
              {{ page }}
            </button>

            <!-- Next Button -->
            <button
              @click="loadPage(pagination.current_page + 1)"
              :disabled="pagination.current_page === pagination.last_page"
              class="px-4 py-2 rounded-lg text-sm font-medium transition-all disabled:opacity-50 disabled:cursor-not-allowed bg-white text-gray-700 hover:bg-gray-50 border border-gray-300 shadow-sm"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { usePostsStore } from '@/stores/posts'
import { useSettingsStore } from '@/stores/settings'

const postsStore = usePostsStore()
const settingsStore = useSettingsStore()

const posts = computed(() => postsStore.posts || [])
const pagination = computed(() => postsStore.pagination || {
  current_page: 1,
  last_page: 1,
  per_page: 10,
  total: 0
})

const siteName = computed(() => settingsStore.getSetting('site_name', 'Kalimah CMS'))
const siteTagline = computed(() => settingsStore.getSetting('site_tagline', 'Modern Content Management System'))
const postsPerPage = computed(() => settingsStore.getSetting('posts_per_page', 10))

const paginationPages = computed(() => {
  const pages = []
  const current = pagination.value.current_page
  const last = pagination.value.last_page

  // Show max 5 pages
  let start = Math.max(1, current - 2)
  let end = Math.min(last, start + 4)

  // Adjust start if we're near the end
  if (end - start < 4) {
    start = Math.max(1, end - 4)
  }

  for (let i = start; i <= end; i++) {
    pages.push(i)
  }

  return pages
})

function stripHtml(html) {
  const tmp = document.createElement('div')
  tmp.innerHTML = html
  return tmp.textContent || tmp.innerText || ''
}

function formatDate(dateString) {
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

async function loadPage(page) {
  if (page < 1 || page > pagination.value.last_page) return

  await postsStore.fetchPosts({
    page,
    per_page: postsPerPage.value,
    status: 'published'
  })
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

onMounted(async () => {
  // Fetch settings from public endpoint (if not already loaded)
  if (!settingsStore.settings.site_name) {
    try {
      const response = await fetch('http://localhost:8000/api/public/settings')
      if (response.ok) {
        const data = await response.json()
        data.data.forEach(setting => {
          settingsStore.settings[setting.key] = setting.value
        })
      }
    } catch (error) {
      console.error('Failed to load settings:', error)
    }
  }

  // Then fetch posts from public endpoint
  try {
    const response = await fetch(`http://localhost:8000/api/public/posts?page=1&per_page=${postsPerPage.value}&status=published`)
    if (response.ok) {
      const data = await response.json()
      postsStore.posts = data.data || []
      postsStore.pagination = {
        current_page: data.current_page || 1,
        last_page: data.last_page || 1,
        per_page: data.per_page || 10,
        total: data.total || 0
      }
    }
  } catch (error) {
    console.error('Failed to load posts:', error)
  }
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Blob animation */
@keyframes blob {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  33% {
    transform: translate(30px, -50px) scale(1.1);
  }
  66% {
    transform: translate(-20px, 20px) scale(0.9);
  }
}

.animate-blob {
  animation: blob 7s infinite;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

.animation-delay-4000 {
  animation-delay: 4s;
}

/* Smooth scroll */
html {
  scroll-behavior: smooth;
}
</style>
