import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import { pagesApi } from '@/api/pages'

export const usePagesStore = defineStore('pages', () => {
  // State
  const pages = ref([])
  const currentPage = ref(null)
  const parentPages = ref([])
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 10,
    total: 0,
  })
  const isLoading = ref(false)
  const error = ref(null)

  // Getters
  const totalPages = computed(() => pagination.value.total)
  const hasPages = computed(() => pages.value.length > 0)

  // Actions
  async function fetchPages(params = {}) {
    isLoading.value = true
    error.value = null
    try {
      const data = await pagesApi.getAll(params)
      pages.value = data.pages.data
      pagination.value = {
        current_page: data.pages.current_page,
        last_page: data.pages.last_page,
        per_page: data.pages.per_page,
        total: data.pages.total,
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch pages'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchPage(id) {
    isLoading.value = true
    error.value = null
    try {
      const data = await pagesApi.getById(id)
      currentPage.value = data.page
      return data.page
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch page'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchPageBySlug(slug) {
    isLoading.value = true
    error.value = null
    try {
      const data = await pagesApi.getBySlug(slug)
      currentPage.value = data.page
      return data.page
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch page'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function createPage(pageData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await pagesApi.create(pageData)
      pages.value.unshift(data.page)
      pagination.value.total += 1
      return data.page
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create page'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function updatePage(id, pageData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await pagesApi.update(id, pageData)
      const index = pages.value.findIndex((p) => p.id === id)
      if (index !== -1) {
        pages.value[index] = data.page
      }
      if (currentPage.value?.id === id) {
        currentPage.value = data.page
      }
      return data.page
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update page'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function deletePage(id) {
    isLoading.value = true
    error.value = null
    try {
      await pagesApi.delete(id)
      pages.value = pages.value.filter((p) => p.id !== id)
      pagination.value.total -= 1
      if (currentPage.value?.id === id) {
        currentPage.value = null
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete page'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchParentPages() {
    try {
      const data = await pagesApi.getParentPages()
      parentPages.value = data.pages.data || []
      return parentPages.value
    } catch (err) {
      console.error('Failed to fetch parent pages:', err)
      return []
    }
  }

  function clearCurrentPage() {
    currentPage.value = null
  }

  function clearError() {
    error.value = null
  }

  return {
    // State
    pages,
    currentPage,
    parentPages,
    pagination,
    isLoading,
    error,
    // Getters
    totalPages,
    hasPages,
    // Actions
    fetchPages,
    fetchPage,
    fetchPageBySlug,
    createPage,
    updatePage,
    deletePage,
    fetchParentPages,
    clearCurrentPage,
    clearError,
  }
})
