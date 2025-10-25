import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import { menusApi, menuItemsApi } from '@/api/menus'

export const useMenusStore = defineStore('menus', () => {
  // State
  const menus = ref([])
  const currentMenu = ref(null)
  const menuItems = ref([])
  const isLoading = ref(false)
  const error = ref(null)

  // Getters
  const hasMenus = computed(() => menus.value.length > 0)
  const hasMenuItems = computed(() => menuItems.value.length > 0)

  // Actions
  async function fetchMenus() {
    isLoading.value = true
    error.value = null
    try {
      const data = await menusApi.getAll()
      menus.value = data.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch menus'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchMenu(id) {
    isLoading.value = true
    error.value = null
    try {
      const data = await menusApi.getById(id)
      currentMenu.value = data.menu
      return data.menu
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch menu'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function createMenu(menuData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await menusApi.create(menuData)
      menus.value.push(data.menu)
      return data.menu
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create menu'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function updateMenu(id, menuData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await menusApi.update(id, menuData)
      const index = menus.value.findIndex((m) => m.id === id)
      if (index !== -1) {
        menus.value[index] = data.menu
      }
      if (currentMenu.value?.id === id) {
        currentMenu.value = data.menu
      }
      return data.menu
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update menu'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function deleteMenu(id) {
    isLoading.value = true
    error.value = null
    try {
      await menusApi.delete(id)
      menus.value = menus.value.filter((m) => m.id !== id)
      if (currentMenu.value?.id === id) {
        currentMenu.value = null
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete menu'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchMenuItems(menuId) {
    isLoading.value = true
    error.value = null
    try {
      const data = await menuItemsApi.getAll(menuId)
      menuItems.value = data.data || []
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch menu items'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function createMenuItem(menuId, itemData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await menuItemsApi.create(menuId, itemData)
      menuItems.value.push(data.menu_item)
      return data.menu_item
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create menu item'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function updateMenuItem(menuId, itemId, itemData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await menuItemsApi.update(menuId, itemId, itemData)
      const index = menuItems.value.findIndex((i) => i.id === itemId)
      if (index !== -1) {
        menuItems.value[index] = data.menu_item
      }
      return data.menu_item
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update menu item'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function deleteMenuItem(menuId, itemId) {
    isLoading.value = true
    error.value = null
    try {
      await menuItemsApi.delete(menuId, itemId)
      menuItems.value = menuItems.value.filter((i) => i.id !== itemId)
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete menu item'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function reorderMenuItems(menuId, items) {
    isLoading.value = true
    error.value = null
    try {
      await menuItemsApi.reorder(menuId, items)
      // Refresh menu items after reorder
      await fetchMenuItems(menuId)
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to reorder menu items'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  function clearCurrentMenu() {
    currentMenu.value = null
  }

  function clearMenuItems() {
    menuItems.value = []
  }

  function clearError() {
    error.value = null
  }

  return {
    // State
    menus,
    currentMenu,
    menuItems,
    isLoading,
    error,
    // Getters
    hasMenus,
    hasMenuItems,
    // Actions
    fetchMenus,
    fetchMenu,
    createMenu,
    updateMenu,
    deleteMenu,
    fetchMenuItems,
    createMenuItem,
    updateMenuItem,
    deleteMenuItem,
    reorderMenuItems,
    clearCurrentMenu,
    clearMenuItems,
    clearError,
  }
})
