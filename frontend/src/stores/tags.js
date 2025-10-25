import { defineStore } from 'pinia'
import { ref } from 'vue'
import { tagsApi } from '@/api/tags'

export const useTagsStore = defineStore('tags', () => {
  // State
  const tags = ref([])
  const isLoading = ref(false)
  const error = ref(null)

  // Actions
  async function fetchTags(params = {}) {
    try {
      isLoading.value = true
      error.value = null

      const data = await tagsApi.getAll(params)
      // Backend returns { data: [...] }
      tags.value = data.data || []

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch tags'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function createTag(tagData) {
    try {
      isLoading.value = true
      error.value = null

      const data = await tagsApi.create(tagData)
      tags.value.unshift(data.tag)

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create tag'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function deleteTag(id) {
    try {
      isLoading.value = true
      error.value = null

      await tagsApi.delete(id)
      tags.value = tags.value.filter(t => t.id !== id)

      return true
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete tag'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  return {
    // State
    tags,
    isLoading,
    error,

    // Actions
    fetchTags,
    createTag,
    deleteTag,
  }
})
