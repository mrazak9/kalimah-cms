import apiClient from './client'

export const pagesApi = {
  /**
   * Get all pages with optional filters and pagination
   * @param {Object} params - Query parameters (page, per_page, search, status, parent_id)
   * @returns {Promise} Response with pages data
   */
  async getAll(params = {}) {
    const response = await apiClient.get('/pages', { params })
    return response.data
  },

  /**
   * Get a single page by ID
   * @param {Number} id - Page ID
   * @returns {Promise} Response with page data
   */
  async getById(id) {
    const response = await apiClient.get(`/pages/${id}`)
    return response.data
  },

  /**
   * Get a single page by slug
   * @param {String} slug - Page slug
   * @returns {Promise} Response with page data
   */
  async getBySlug(slug) {
    const response = await apiClient.get(`/pages/slug/${slug}`)
    return response.data
  },

  /**
   * Create a new page
   * @param {Object} data - Page data
   * @returns {Promise} Response with created page
   */
  async create(data) {
    const response = await apiClient.post('/pages', data)
    return response.data
  },

  /**
   * Update an existing page
   * @param {Number} id - Page ID
   * @param {Object} data - Updated page data
   * @returns {Promise} Response with updated page
   */
  async update(id, data) {
    const response = await apiClient.put(`/pages/${id}`, data)
    return response.data
  },

  /**
   * Delete a page
   * @param {Number} id - Page ID
   * @returns {Promise} Response with success message
   */
  async delete(id) {
    const response = await apiClient.delete(`/pages/${id}`)
    return response.data
  },

  /**
   * Get parent pages (for dropdown selection)
   * @returns {Promise} Response with parent pages
   */
  async getParentPages() {
    const response = await apiClient.get('/pages', {
      params: {
        status: 'published',
        per_page: 1000,
        parent_id: null, // Only get top-level pages
      },
    })
    return response.data
  },
}
