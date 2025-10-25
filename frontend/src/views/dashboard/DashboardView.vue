<template>
  <div>
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
      <p class="text-gray-600 mt-1">Welcome back, {{ authStore.user?.name }}!</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600">Total Posts</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.posts?.total || 0 }}</p>
          </div>
          <div class="p-3 bg-blue-100 rounded-lg">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600">Total Pages</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.pages?.total || 0 }}</p>
          </div>
          <div class="p-3 bg-green-100 rounded-lg">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600">Categories</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.categories || 0 }}</p>
          </div>
          <div class="p-3 bg-yellow-100 rounded-lg">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
            </svg>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600">Media Files</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.media?.total || 0 }}</p>
          </div>
          <div class="p-3 bg-purple-100 rounded-lg">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="card mb-8">
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <router-link
          to="/admin/posts/create"
          class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
        >
          <div class="p-2 bg-blue-100 rounded-lg mr-3">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </div>
          <div>
            <p class="font-medium text-gray-900">New Post</p>
            <p class="text-sm text-gray-600">Create a new post</p>
          </div>
        </router-link>

        <router-link
          to="/admin/media"
          class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
        >
          <div class="p-2 bg-green-100 rounded-lg mr-3">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg>
          </div>
          <div>
            <p class="font-medium text-gray-900">Upload Media</p>
            <p class="text-sm text-gray-600">Add new files</p>
          </div>
        </router-link>

        <router-link
          to="/admin/posts"
          class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
        >
          <div class="p-2 bg-purple-100 rounded-lg mr-3">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <div>
            <p class="font-medium text-gray-900">Manage Posts</p>
            <p class="text-sm text-gray-600">View all posts</p>
          </div>
        </router-link>
      </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
      <!-- Content Creation Chart -->
      <div class="card lg:col-span-2">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Content Creation (Last 7 Days)</h2>
        <LineChart v-if="contentCreationChartData" :chart-data="contentCreationChartData" :options="lineChartOptions" />
      </div>

      <!-- Post Status Chart -->
      <div class="card">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Post Status Distribution</h2>
        <DoughnutChart v-if="postStatusChartData" :chart-data="postStatusChartData" :options="doughnutChartOptions" />
      </div>
    </div>

    <!-- Views Trend Chart -->
    <div class="card mb-8">
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Views Trend (Last 7 Days)</h2>
      <LineChart v-if="viewsTrendChartData" :chart-data="viewsTrendChartData" :options="viewsLineChartOptions" />
    </div>

    <!-- Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
      <!-- Popular Posts -->
      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-semibold text-gray-900">Top Posts by Views</h2>
          <router-link to="/admin/posts" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
            View all
          </router-link>
        </div>

        <div v-if="popularPosts.length === 0" class="text-center py-8 text-gray-500">
          No posts data available
        </div>

        <div v-else class="space-y-3">
          <div
            v-for="(post, index) in popularPosts"
            :key="post.id"
            class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors"
          >
            <div class="flex items-center space-x-3 flex-1 min-w-0">
              <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                <span class="text-sm font-semibold text-blue-600">#{{ index + 1 }}</span>
              </div>
              <div class="flex-1 min-w-0">
                <router-link
                  :to="`/admin/posts/${post.id}`"
                  class="text-sm font-medium text-gray-900 hover:text-blue-600 truncate block"
                >
                  {{ post.title }}
                </router-link>
                <p class="text-xs text-gray-500">
                  {{ formatDate(post.published_at) }}
                </p>
              </div>
            </div>
            <div class="flex items-center space-x-1 text-gray-600">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              <span class="text-sm font-semibold">{{ post.views_count || 0 }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Popular Pages -->
      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-semibold text-gray-900">Top Pages by Views</h2>
          <router-link to="/admin/pages" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
            View all
          </router-link>
        </div>

        <div v-if="popularPages.length === 0" class="text-center py-8 text-gray-500">
          No pages data available
        </div>

        <div v-else class="space-y-3">
          <div
            v-for="(page, index) in popularPages"
            :key="page.id"
            class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors"
          >
            <div class="flex items-center space-x-3 flex-1 min-w-0">
              <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                <span class="text-sm font-semibold text-green-600">#{{ index + 1 }}</span>
              </div>
              <div class="flex-1 min-w-0">
                <router-link
                  :to="`/admin/pages/${page.id}`"
                  class="text-sm font-medium text-gray-900 hover:text-green-600 truncate block"
                >
                  {{ page.title }}
                </router-link>
                <p class="text-xs text-gray-500">
                  {{ formatDate(page.published_at) }}
                </p>
              </div>
            </div>
            <div class="flex items-center space-x-1 text-gray-600">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              <span class="text-sm font-semibold">{{ page.views_count || 0 }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Activities -->
    <div class="card mb-8">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-900">Recent Activities</h2>
        <span class="text-sm text-gray-500">Last 10 activities</span>
      </div>

      <div v-if="recentActivities.length === 0" class="text-center py-8 text-gray-500">
        No recent activities
      </div>

      <div v-else class="space-y-3">
        <div
          v-for="activity in recentActivities"
          :key="activity.id"
          class="flex items-start space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors"
        >
          <div class="flex-shrink-0">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
              <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm text-gray-900">
              <span class="font-medium">{{ activity.user?.name || 'Unknown' }}</span>
              <span class="text-gray-600"> {{ activity.description }}</span>
            </p>
            <p class="text-xs text-gray-500 mt-1">
              {{ formatDateTime(activity.created_at) }}
            </p>
          </div>
          <div class="flex-shrink-0">
            <span
              class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
              :class="{
                'bg-green-100 text-green-800': activity.action === 'create',
                'bg-blue-100 text-blue-800': activity.action === 'update',
                'bg-red-100 text-red-800': activity.action === 'delete',
                'bg-gray-100 text-gray-800': !['create', 'update', 'delete'].includes(activity.action)
              }"
            >
              {{ activity.action }}
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Welcome Message -->
    <div class="card bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100">
      <h2 class="text-xl font-semibold text-gray-900 mb-2">
        Welcome to Kalimah CMS! 🎉
      </h2>
      <p class="text-gray-700">
        Your dashboard is ready. Start creating amazing content with our powerful CMS features.
      </p>
      <p class="text-sm text-gray-600 mt-2">
        Role: <span class="font-medium">{{ userRole }}</span>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { dashboardApi } from '@/api/dashboard'
import LineChart from '@/components/charts/LineChart.vue'
import DoughnutChart from '@/components/charts/DoughnutChart.vue'

const authStore = useAuthStore()

const stats = ref({
  posts: { total: 0 },
  pages: { total: 0 },
  categories: 0,
  media: { total: 0 }
})
const popularPosts = ref([])
const popularPages = ref([])
const recentActivities = ref([])
const isLoading = ref(false)
const chartData = ref(null)

const userRole = computed(() => {
  if (!authStore.user?.roles || authStore.user.roles.length === 0) return 'No role'
  return authStore.user.roles[0].display_name
})

function formatDate(dateString) {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

function formatDateTime(dateString) {
  if (!dateString) return '-'
  const date = new Date(dateString)
  const now = new Date()
  const diffMs = now - date
  const diffMins = Math.floor(diffMs / 60000)
  const diffHours = Math.floor(diffMs / 3600000)
  const diffDays = Math.floor(diffMs / 86400000)

  if (diffMins < 1) return 'Just now'
  if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`
  if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`
  if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`

  return date.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Chart Data Computed Properties
const contentCreationChartData = computed(() => {
  if (!chartData.value?.content_creation) return null

  return {
    labels: chartData.value.content_creation.map(d => d.label),
    datasets: [
      {
        label: 'Posts',
        data: chartData.value.content_creation.map(d => d.posts),
        borderColor: 'rgb(59, 130, 246)',
        backgroundColor: 'rgba(59, 130, 246, 0.1)',
        tension: 0.4,
        fill: true
      },
      {
        label: 'Pages',
        data: chartData.value.content_creation.map(d => d.pages),
        borderColor: 'rgb(16, 185, 129)',
        backgroundColor: 'rgba(16, 185, 129, 0.1)',
        tension: 0.4,
        fill: true
      }
    ]
  }
})

const viewsTrendChartData = computed(() => {
  if (!chartData.value?.views_trend) return null

  return {
    labels: chartData.value.views_trend.map(d => d.label),
    datasets: [
      {
        label: 'Views',
        data: chartData.value.views_trend.map(d => d.views),
        borderColor: 'rgb(139, 92, 246)',
        backgroundColor: 'rgba(139, 92, 246, 0.1)',
        tension: 0.4,
        fill: true
      }
    ]
  }
})

const postStatusChartData = computed(() => {
  if (!chartData.value?.post_status) return null

  return {
    labels: chartData.value.post_status.map(d => d.status),
    datasets: [
      {
        data: chartData.value.post_status.map(d => d.count),
        backgroundColor: [
          'rgba(16, 185, 129, 0.8)',
          'rgba(251, 191, 36, 0.8)',
          'rgba(59, 130, 246, 0.8)'
        ],
        borderWidth: 0
      }
    ]
  }
})

// Chart Options
const lineChartOptions = {
  responsive: true,
  maintainAspectRatio: true,
  aspectRatio: 2,
  plugins: {
    legend: {
      display: true,
      position: 'top'
    }
  },
  scales: {
    y: {
      beginAtZero: true,
      ticks: {
        stepSize: 1
      }
    }
  }
}

const viewsLineChartOptions = {
  responsive: true,
  maintainAspectRatio: true,
  aspectRatio: 3,
  plugins: {
    legend: {
      display: false
    }
  },
  scales: {
    y: {
      beginAtZero: true
    }
  }
}

const doughnutChartOptions = {
  responsive: true,
  maintainAspectRatio: true,
  aspectRatio: 1,
  plugins: {
    legend: {
      display: true,
      position: 'bottom'
    }
  }
}

async function fetchDashboardStats() {
  isLoading.value = true
  try {
    const data = await dashboardApi.getStats()
    stats.value = data.stats
    popularPosts.value = data.popular_posts || []
    popularPages.value = data.popular_pages || []
    recentActivities.value = data.recent_activities || []
    chartData.value = data.charts || null
  } catch (error) {
    console.error('Failed to fetch dashboard stats:', error)
  } finally {
    isLoading.value = false
  }
}

onMounted(() => {
  fetchDashboardStats()
})
</script>
