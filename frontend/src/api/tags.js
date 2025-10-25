import apiClient from './client'

export const tagsApi = {
  /**
   * Get all tags
   */
  async getAll(params = {}) {
    const response = await apiClient.get('/tags', { params })
    return response.data
  },

  /**
   * Get single tag by ID
   */
  async getById(id) {
    const response = await apiClient.get(`/tags/${id}`)
    return response.data
  },

  /**
   * Create new tag
   */
  async create(data) {
    const response = await apiClient.post('/tags', data)
    return response.data
  },

  /**
   * Update tag
   */
  async update(id, data) {
    const response = await apiClient.put(`/tags/${id}`, data)
    return response.data
  },

  /**
   * Delete tag
   */
  async delete(id) {
    const response = await apiClient.delete(`/tags/${id}`)
    return response.data
  },
}
