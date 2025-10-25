import apiClient from './client'

export const postsApi = {
  /**
   * Get all posts with filters
   */
  async getAll(params = {}) {
    const response = await apiClient.get('/posts', { params })
    return response.data
  },

  /**
   * Get single post by ID
   */
  async getById(id) {
    const response = await apiClient.get(`/posts/${id}`)
    return response.data
  },

  /**
   * Create new post
   */
  async create(data) {
    const response = await apiClient.post('/posts', data)
    return response.data
  },

  /**
   * Update post
   */
  async update(id, data) {
    const response = await apiClient.put(`/posts/${id}`, data)
    return response.data
  },

  /**
   * Delete post
   */
  async delete(id) {
    const response = await apiClient.delete(`/posts/${id}`)
    return response.data
  },
}
