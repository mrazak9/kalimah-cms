import { defineStore } from 'pinia'
import { ref } from 'vue'
import { mediaApi } from '@/api/media'

export const useMediaStore = defineStore('media', () => {
  // State
  const mediaFiles = ref([])
  const selectedMedia = ref(null)
  const isLoading = ref(false)
  const isUploading = ref(false)
  const uploadProgress = ref(0)
  const error = ref(null)
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 20,
    total: 0,
  })

  // Actions
  async function fetchMedia(params = {}) {
    try {
      isLoading.value = true
      error.value = null

      const data = await mediaApi.getAll(params)
      mediaFiles.value = data.data || []

      // Update pagination
      pagination.value = {
        current_page: data.current_page || 1,
        last_page: data.last_page || 1,
        per_page: data.per_page || 20,
        total: data.total || 0,
      }

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch media'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function uploadFile(file) {
    try {
      isUploading.value = true
      uploadProgress.value = 0
      error.value = null

      const data = await mediaApi.upload(file, (progressEvent) => {
        uploadProgress.value = Math.round((progressEvent.loaded * 100) / progressEvent.total)
      })

      // Ensure mediaFiles is initialized
      if (!Array.isArray(mediaFiles.value)) {
        mediaFiles.value = []
      }

      mediaFiles.value.unshift(data.media)
      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to upload file'
      throw err
    } finally {
      isUploading.value = false
      uploadProgress.value = 0
    }
  }

  async function deleteMedia(id) {
    try {
      isLoading.value = true
      error.value = null

      await mediaApi.delete(id)
      mediaFiles.value = mediaFiles.value.filter(m => m.id !== id)

      return true
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete media'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  function selectMedia(media) {
    selectedMedia.value = media
  }

  function clearSelection() {
    selectedMedia.value = null
  }

  return {
    // State
    mediaFiles,
    selectedMedia,
    isLoading,
    isUploading,
    uploadProgress,
    error,
    pagination,

    // Actions
    fetchMedia,
    uploadFile,
    deleteMedia,
    selectMedia,
    clearSelection,
  }
})
