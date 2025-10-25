import { defineStore } from 'pinia'
import { ref } from 'vue'
import { categoriesApi } from '@/api/categories'

export const useCategoriesStore = defineStore('categories', () => {
  // State
  const categories = ref([])
  const isLoading = ref(false)
  const error = ref(null)

  // Actions
  async function fetchCategories(params = {}) {
    try {
      isLoading.value = true
      error.value = null

      const data = await categoriesApi.getAll(params)
      // Backend returns { data: [...] }
      categories.value = data.data || []

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch categories'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function createCategory(categoryData) {
    try {
      isLoading.value = true
      error.value = null

      const data = await categoriesApi.create(categoryData)
      categories.value.unshift(data.category)

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create category'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function deleteCategory(id) {
    try {
      isLoading.value = true
      error.value = null

      await categoriesApi.delete(id)
      categories.value = categories.value.filter(c => c.id !== id)

      return true
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete category'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  return {
    // State
    categories,
    isLoading,
    error,

    // Actions
    fetchCategories,
    createCategory,
    deleteCategory,
  }
})
