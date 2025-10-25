import apiClient from './client'

export const settingsApi = {
  /**
   * Get all settings
   */
  async getAll() {
    const response = await apiClient.get('/settings')
    return response.data
  },

  /**
   * Get settings by group
   * @param {string} group - The settings group (general, reading, media, etc.)
   */
  async getByGroup(group) {
    const response = await apiClient.get(`/settings/${group}`)
    return response.data
  },

  /**
   * Get a single setting by key
   * @param {string} key - The setting key
   */
  async getByKey(key) {
    const response = await apiClient.get(`/settings/${key}`)
    return response.data
  },

  /**
   * Update a single setting
   * @param {string} key - The setting key
   * @param {any} value - The setting value
   */
  async update(key, value) {
    const response = await apiClient.put(`/settings/${key}`, { value })
    return response.data
  },

  /**
   * Update multiple settings at once
   * @param {Object} settings - Object with key-value pairs
   */
  async updateBulk(settings) {
    const response = await apiClient.post('/settings/bulk', { settings })
    return response.data
  },

  /**
   * Delete a setting
   * @param {string} key - The setting key
   */
  async delete(key) {
    const response = await apiClient.delete(`/settings/${key}`)
    return response.data
  }
}
