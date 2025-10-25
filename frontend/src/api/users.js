import apiClient from './client'

export const usersApi = {
  /**
   * Get all users with optional filters and pagination
   * @param {Object} params - Query parameters (page, per_page, search, role)
   * @returns {Promise} Response with users data
   */
  async getAll(params = {}) {
    const response = await apiClient.get('/users', { params })
    return response.data
  },

  /**
   * Get a single user by ID
   * @param {Number} id - User ID
   * @returns {Promise} Response with user data
   */
  async getById(id) {
    const response = await apiClient.get(`/users/${id}`)
    return response.data
  },

  /**
   * Create a new user
   * @param {Object} data - User data
   * @returns {Promise} Response with created user
   */
  async create(data) {
    const response = await apiClient.post('/users', data)
    return response.data
  },

  /**
   * Update an existing user
   * @param {Number} id - User ID
   * @param {Object} data - Updated user data
   * @returns {Promise} Response with updated user
   */
  async update(id, data) {
    const response = await apiClient.put(`/users/${id}`, data)
    return response.data
  },

  /**
   * Delete a user
   * @param {Number} id - User ID
   * @returns {Promise} Response with success message
   */
  async delete(id) {
    const response = await apiClient.delete(`/users/${id}`)
    return response.data
  },

  /**
   * Assign roles to a user
   * @param {Number} id - User ID
   * @param {Array} roleIds - Array of role IDs
   * @returns {Promise} Response with updated user
   */
  async assignRoles(id, roleIds) {
    const response = await apiClient.post(`/users/${id}/roles`, { role_ids: roleIds })
    return response.data
  },
}
