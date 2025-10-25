import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authApi } from '@/api/auth'

export const useAuthStore = defineStore('auth', () => {
  // State
  const user = ref(null)
  const token = ref(localStorage.getItem('auth_token') || null)
  const isLoading = ref(false)
  const error = ref(null)

  // Getters
  const isAuthenticated = computed(() => !!token.value && !!user.value)
  const currentUser = computed(() => user.value)
  const hasRole = computed(() => (roleName) => {
    if (!user.value || !user.value.roles) return false
    return user.value.roles.some(role => role.name === roleName)
  })

  // Actions
  async function login(credentials) {
    try {
      isLoading.value = true
      error.value = null

      const data = await authApi.login(credentials)

      token.value = data.token
      user.value = data.user

      localStorage.setItem('auth_token', data.token)
      localStorage.setItem('user', JSON.stringify(data.user))

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Login failed'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function register(userData) {
    try {
      isLoading.value = true
      error.value = null

      const data = await authApi.register(userData)

      token.value = data.token
      user.value = data.user

      localStorage.setItem('auth_token', data.token)
      localStorage.setItem('user', JSON.stringify(data.user))

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Registration failed'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function logout() {
    try {
      isLoading.value = true
      error.value = null

      await authApi.logout()

      clearAuth()
    } catch (err) {
      error.value = err.response?.data?.message || 'Logout failed'
      // Clear auth even if API call fails
      clearAuth()
    } finally {
      isLoading.value = false
    }
  }

  async function fetchUser() {
    try {
      isLoading.value = true
      error.value = null

      const data = await authApi.me()
      user.value = data.user
      localStorage.setItem('user', JSON.stringify(data.user))

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch user'
      clearAuth()
      throw err
    } finally {
      isLoading.value = false
    }
  }

  function clearAuth() {
    user.value = null
    token.value = null
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user')
  }

  function initAuth() {
    const storedToken = localStorage.getItem('auth_token')
    const storedUser = localStorage.getItem('user')

    if (storedToken && storedUser) {
      token.value = storedToken
      user.value = JSON.parse(storedUser)
    }
  }

  return {
    // State
    user,
    token,
    isLoading,
    error,

    // Getters
    isAuthenticated,
    currentUser,
    hasRole,

    // Actions
    login,
    register,
    logout,
    fetchUser,
    clearAuth,
    initAuth,
  }
})
