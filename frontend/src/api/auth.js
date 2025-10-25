import apiClient from './client'

export const authApi = {
  /**
   * Login user
   */
  async login(credentials) {
    const response = await apiClient.post('/auth/login', credentials)
    return response.data
  },

  /**
   * Register new user
   */
  async register(userData) {
    const response = await apiClient.post('/auth/register', userData)
    return response.data
  },

  /**
   * Logout user
   */
  async logout() {
    const response = await apiClient.post('/auth/logout')
    return response.data
  },

  /**
   * Get current user
   */
  async me() {
    const response = await apiClient.get('/auth/me')
    return response.data
  },

  /**
   * Refresh token
   */
  async refresh() {
    const response = await apiClient.post('/auth/refresh')
    return response.data
  },
}
