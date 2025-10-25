import apiClient from './client'

export const mediaApi = {
  /**
   * Get all media files
   */
  async getAll(params = {}) {
    const response = await apiClient.get('/media', { params })
    return response.data
  },

  /**
   * Get single media file by ID
   */
  async getById(id) {
    const response = await apiClient.get(`/media/${id}`)
    return response.data
  },

  /**
   * Upload media file
   */
  async upload(file, onUploadProgress) {
    const formData = new FormData()
    formData.append('file', file)

    const response = await apiClient.post('/media/upload', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
      onUploadProgress,
    })
    return response.data
  },

  /**
   * Delete media file
   */
  async delete(id) {
    const response = await apiClient.delete(`/media/${id}`)
    return response.data
  },
}
