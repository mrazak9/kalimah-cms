import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import { rolesApi } from '@/api/roles'

export const useRolesStore = defineStore('roles', () => {
  // State
  const roles = ref([])
  const currentRole = ref(null)
  const isLoading = ref(false)
  const error = ref(null)

  // Getters
  const totalRoles = computed(() => roles.value.length)
  const hasRoles = computed(() => roles.value.length > 0)

  // Actions
  async function fetchRoles() {
    isLoading.value = true
    error.value = null
    try {
      const data = await rolesApi.getAll()
      console.log('Roles API response:', data)
      // Handle both paginated response and array response
      roles.value = data.roles?.data || data.roles || []
      console.log('Processed roles:', roles.value)
    } catch (err) {
      console.error('Error fetching roles:', err)
      error.value = err.response?.data?.message || 'Failed to fetch roles'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchRole(id) {
    isLoading.value = true
    error.value = null
    try {
      const data = await rolesApi.getById(id)
      currentRole.value = data.role
      return data.role
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch role'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function createRole(roleData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await rolesApi.create(roleData)
      roles.value.push(data.role)
      return data.role
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create role'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function updateRole(id, roleData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await rolesApi.update(id, roleData)
      const index = roles.value.findIndex((r) => r.id === id)
      if (index !== -1) {
        roles.value[index] = data.role
      }
      if (currentRole.value?.id === id) {
        currentRole.value = data.role
      }
      return data.role
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update role'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function deleteRole(id) {
    isLoading.value = true
    error.value = null
    try {
      await rolesApi.delete(id)
      roles.value = roles.value.filter((r) => r.id !== id)
      if (currentRole.value?.id === id) {
        currentRole.value = null
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete role'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function assignPermissions(id, permissionIds) {
    isLoading.value = true
    error.value = null
    try {
      const data = await rolesApi.assignPermissions(id, permissionIds)
      const index = roles.value.findIndex((r) => r.id === id)
      if (index !== -1) {
        roles.value[index] = data.role
      }
      if (currentRole.value?.id === id) {
        currentRole.value = data.role
      }
      return data.role
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to assign permissions'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  function clearCurrentRole() {
    currentRole.value = null
  }

  function clearError() {
    error.value = null
  }

  return {
    // State
    roles,
    currentRole,
    isLoading,
    error,
    // Getters
    totalRoles,
    hasRoles,
    // Actions
    fetchRoles,
    fetchRole,
    createRole,
    updateRole,
    deleteRole,
    assignPermissions,
    clearCurrentRole,
    clearError,
  }
})
