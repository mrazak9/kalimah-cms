import apiClient from './client'

export const dashboardApi = {
  /**
   * Get dashboard statistics and overview
   * @returns {Promise} Response with dashboard data
   */
  async getStats() {
    const response = await apiClient.get('/dashboard')
    return response.data
  },
}
