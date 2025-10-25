<template>
  <div class="min-h-screen flex flex-col bg-white">
    <!-- Header/Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <router-link to="/" class="flex items-center">
            <h1 class="text-2xl font-bold text-gray-900">{{ siteName }}</h1>
          </router-link>

          <!-- Desktop Navigation -->
          <nav class="hidden md:flex space-x-8">
            <router-link
              v-for="item in menuItems"
              :key="item.id"
              :to="item.url"
              class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors"
              :class="{ 'text-blue-600': isActive(item.url) }"
            >
              {{ item.title }}
            </router-link>
          </nav>

          <!-- Admin Link -->
          <div class="hidden md:flex items-center space-x-4">
            <router-link
              to="/admin"
              class="text-sm text-gray-600 hover:text-gray-900"
            >
              Admin
            </router-link>
          </div>

          <!-- Mobile menu button -->
          <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="md:hidden p-2 rounded-md text-gray-700 hover:text-gray-900 hover:bg-gray-100"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                v-if="!mobileMenuOpen"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              />
              <path
                v-else
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile menu -->
      <div v-if="mobileMenuOpen" class="md:hidden border-t border-gray-200">
        <div class="px-2 pt-2 pb-3 space-y-1">
          <router-link
            v-for="item in menuItems"
            :key="item.id"
            :to="item.url"
            @click="mobileMenuOpen = false"
            class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50"
            :class="{ 'text-blue-600 bg-blue-50': isActive(item.url) }"
          >
            {{ item.title }}
          </router-link>
          <router-link
            to="/admin"
            @click="mobileMenuOpen = false"
            class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50"
          >
            Admin
          </router-link>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
      <router-view />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div>
            <h3 class="text-lg font-bold mb-4">{{ siteName }}</h3>
            <p class="text-gray-400 text-sm">
              {{ siteTagline }}
            </p>
          </div>
          <div>
            <h4 class="text-sm font-semibold mb-4 uppercase">Quick Links</h4>
            <ul class="space-y-2">
              <li v-for="item in menuItems" :key="item.id">
                <router-link
                  :to="item.url"
                  class="text-gray-400 hover:text-white text-sm"
                >
                  {{ item.title }}
                </router-link>
              </li>
            </ul>
          </div>
          <div>
            <h4 class="text-sm font-semibold mb-4 uppercase">Contact</h4>
            <p class="text-gray-400 text-sm">{{ adminEmail }}</p>
          </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
          <p>&copy; {{ currentYear }} {{ siteName }}. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useMenusStore } from '@/stores/menus'
import { useSettingsStore } from '@/stores/settings'

const route = useRoute()
const menusStore = useMenusStore()
const settingsStore = useSettingsStore()

const mobileMenuOpen = ref(false)

// Get menu items for main navigation (location: 'primary')
const menuItems = computed(() => {
  // For now, return default menu until we fetch from backend
  return menusStore.menuItems || []
})

const siteName = computed(() => settingsStore.getSetting('site_name', 'Kalimah CMS'))
const siteTagline = computed(() => settingsStore.getSetting('site_tagline', 'Modern Content Management System'))
const adminEmail = computed(() => settingsStore.getSetting('admin_email', 'admin@kalimah.com'))

const currentYear = new Date().getFullYear()

const isActive = (path) => {
  return route.path === path
}

onMounted(async () => {
  // Fetch settings from public endpoint
  try {
    const response = await fetch('http://localhost:8000/api/public/settings')
    if (response.ok) {
      const data = await response.json()
      // Manually populate settings store
      data.data.forEach(setting => {
        settingsStore.settings[setting.key] = setting.value
      })
    }
  } catch (error) {
    console.error('Failed to load settings:', error)
  }

  // Fetch menu items for primary location from public endpoint
  try {
    const response = await fetch('http://localhost:8000/api/public/menus')
    if (response.ok) {
      const data = await response.json()
      const primaryMenu = data.data?.find(menu => menu.location === 'primary')
      if (primaryMenu) {
        const itemsResponse = await fetch(`http://localhost:8000/api/public/menus/${primaryMenu.id}/items?all=true`)
        if (itemsResponse.ok) {
          const itemsData = await itemsResponse.json()
          menusStore.menuItems = itemsData.data || []
        }
      }
    }
  } catch (error) {
    console.error('Failed to load menu:', error)
  }
})
</script>
