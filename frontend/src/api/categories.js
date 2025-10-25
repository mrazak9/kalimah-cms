import apiClient from './client'

export const categoriesApi = {
  /**
   * Get all categories
   */
  async getAll(params = {}) {
    const response = await apiClient.get('/categories', { params })
    return response.data
  },

  /**
   * Get single category by ID
   */
  async getById(id) {
    const response = await apiClient.get(`/categories/${id}`)
    return response.data
  },

  /**
   * Create new category
   */
  async create(data) {
    const response = await apiClient.post('/categories', data)
    return response.data
  },

  /**
   * Update category
   */
  async update(id, data) {
    const response = await apiClient.put(`/categories/${id}`, data)
    return response.data
  },

  /**
   * Delete category
   */
  async delete(id) {
    const response = await apiClient.delete(`/categories/${id}`)
    return response.data
  },
}
