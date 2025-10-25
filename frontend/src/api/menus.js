import apiClient from './client'

export const menusApi = {
  /**
   * Get all menus
   * @returns {Promise} Response with menus data
   */
  async getAll() {
    const response = await apiClient.get('/menus')
    return response.data
  },

  /**
   * Get a single menu by ID
   * @param {Number} id - Menu ID
   * @returns {Promise} Response with menu data
   */
  async getById(id) {
    const response = await apiClient.get(`/menus/${id}`)
    return response.data
  },

  /**
   * Create a new menu
   * @param {Object} data - Menu data
   * @returns {Promise} Response with created menu
   */
  async create(data) {
    const response = await apiClient.post('/menus', data)
    return response.data
  },

  /**
   * Update an existing menu
   * @param {Number} id - Menu ID
   * @param {Object} data - Updated menu data
   * @returns {Promise} Response with updated menu
   */
  async update(id, data) {
    const response = await apiClient.put(`/menus/${id}`, data)
    return response.data
  },

  /**
   * Delete a menu
   * @param {Number} id - Menu ID
   * @returns {Promise} Response with success message
   */
  async delete(id) {
    const response = await apiClient.delete(`/menus/${id}`)
    return response.data
  },
}

export const menuItemsApi = {
  /**
   * Get all menu items for a specific menu
   * @param {Number} menuId - Menu ID
   * @returns {Promise} Response with menu items
   */
  async getAll(menuId) {
    const response = await apiClient.get(`/menus/${menuId}/items`)
    return response.data
  },

  /**
   * Create a new menu item
   * @param {Number} menuId - Menu ID
   * @param {Object} data - Menu item data
   * @returns {Promise} Response with created menu item
   */
  async create(menuId, data) {
    const response = await apiClient.post(`/menus/${menuId}/items`, data)
    return response.data
  },

  /**
   * Update an existing menu item
   * @param {Number} menuId - Menu ID
   * @param {Number} itemId - Menu item ID
   * @param {Object} data - Updated menu item data
   * @returns {Promise} Response with updated menu item
   */
  async update(menuId, itemId, data) {
    const response = await apiClient.put(`/menus/${menuId}/items/${itemId}`, data)
    return response.data
  },

  /**
   * Delete a menu item
   * @param {Number} menuId - Menu ID
   * @param {Number} itemId - Menu item ID
   * @returns {Promise} Response with success message
   */
  async delete(menuId, itemId) {
    const response = await apiClient.delete(`/menus/${menuId}/items/${itemId}`)
    return response.data
  },

  /**
   * Reorder menu items
   * @param {Number} menuId - Menu ID
   * @param {Array} items - Array of items with id and order
   * @returns {Promise} Response with success message
   */
  async reorder(menuId, items) {
    const response = await apiClient.post(`/menus/${menuId}/items/reorder`, { items })
    return response.data
  },
}
