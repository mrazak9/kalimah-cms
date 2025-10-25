import apiClient from './client'

export const rolesApi = {
  /**
   * Get all roles
   * @returns {Promise} Response with roles data
   */
  async getAll() {
    const response = await apiClient.get('/roles')
    return response.data
  },

  /**
   * Get a single role by ID
   * @param {Number} id - Role ID
   * @returns {Promise} Response with role data
   */
  async getById(id) {
    const response = await apiClient.get(`/roles/${id}`)
    return response.data
  },

  /**
   * Create a new role
   * @param {Object} data - Role data
   * @returns {Promise} Response with created role
   */
  async create(data) {
    const response = await apiClient.post('/roles', data)
    return response.data
  },

  /**
   * Update an existing role
   * @param {Number} id - Role ID
   * @param {Object} data - Updated role data
   * @returns {Promise} Response with updated role
   */
  async update(id, data) {
    const response = await apiClient.put(`/roles/${id}`, data)
    return response.data
  },

  /**
   * Delete a role
   * @param {Number} id - Role ID
   * @returns {Promise} Response with success message
   */
  async delete(id) {
    const response = await apiClient.delete(`/roles/${id}`)
    return response.data
  },

  /**
   * Assign permissions to a role
   * @param {Number} id - Role ID
   * @param {Array} permissionIds - Array of permission IDs
   * @returns {Promise} Response with updated role
   */
  async assignPermissions(id, permissionIds) {
    const response = await apiClient.post(`/roles/${id}/permissions`, { permission_ids: permissionIds })
    return response.data
  },
}
