import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import { usersApi } from '@/api/users'

export const useUsersStore = defineStore('users', () => {
  // State
  const users = ref([])
  const currentUser = ref(null)
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 10,
    total: 0,
  })
  const isLoading = ref(false)
  const error = ref(null)

  // Getters
  const totalUsers = computed(() => pagination.value.total)
  const hasUsers = computed(() => users.value.length > 0)

  // Actions
  async function fetchUsers(params = {}) {
    isLoading.value = true
    error.value = null
    try {
      const data = await usersApi.getAll(params)
      users.value = data.users.data
      pagination.value = {
        current_page: data.users.current_page,
        last_page: data.users.last_page,
        per_page: data.users.per_page,
        total: data.users.total,
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch users'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchUser(id) {
    isLoading.value = true
    error.value = null
    try {
      const data = await usersApi.getById(id)
      currentUser.value = data.user
      return data.user
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch user'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function createUser(userData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await usersApi.create(userData)
      users.value.unshift(data.user)
      pagination.value.total += 1
      return data.user
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create user'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function updateUser(id, userData) {
    isLoading.value = true
    error.value = null
    try {
      const data = await usersApi.update(id, userData)
      const index = users.value.findIndex((u) => u.id === id)
      if (index !== -1) {
        users.value[index] = data.user
      }
      if (currentUser.value?.id === id) {
        currentUser.value = data.user
      }
      return data.user
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update user'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function deleteUser(id) {
    isLoading.value = true
    error.value = null
    try {
      await usersApi.delete(id)
      users.value = users.value.filter((u) => u.id !== id)
      pagination.value.total -= 1
      if (currentUser.value?.id === id) {
        currentUser.value = null
      }
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete user'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function assignRoles(id, roleIds) {
    isLoading.value = true
    error.value = null
    try {
      const data = await usersApi.assignRoles(id, roleIds)
      const index = users.value.findIndex((u) => u.id === id)
      if (index !== -1) {
        users.value[index] = data.user
      }
      if (currentUser.value?.id === id) {
        currentUser.value = data.user
      }
      return data.user
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to assign roles'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  function clearCurrentUser() {
    currentUser.value = null
  }

  function clearError() {
    error.value = null
  }

  return {
    // State
    users,
    currentUser,
    pagination,
    isLoading,
    error,
    // Getters
    totalUsers,
    hasUsers,
    // Actions
    fetchUsers,
    fetchUser,
    createUser,
    updateUser,
    deleteUser,
    assignRoles,
    clearCurrentUser,
    clearError,
  }
})
