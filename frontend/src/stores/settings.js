import { ref } from 'vue'
import { defineStore } from 'pinia'
import { settingsApi } from '@/api/settings'

export const useSettingsStore = defineStore('settings', () => {
  // State
  const settings = ref({})
  const isLoading = ref(false)
  const error = ref(null)

  // Actions
  async function fetchAll() {
    isLoading.value = true
    error.value = null
    try {
      const data = await settingsApi.getAll()
      // Convert array of settings to object with key-value pairs
      settings.value = data.data.reduce((acc, setting) => {
        acc[setting.key] = setting.value
        return acc
      }, {})
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch settings'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchByGroup(group) {
    isLoading.value = true
    error.value = null
    try {
      const data = await settingsApi.getByGroup(group)
      // Merge group settings into main settings object
      const groupSettings = data.data.reduce((acc, setting) => {
        acc[setting.key] = setting.value
        return acc
      }, {})
      settings.value = { ...settings.value, ...groupSettings }
    } catch (err) {
      error.value = err.response?.data?.message || `Failed to fetch ${group} settings`
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchByKey(key) {
    isLoading.value = true
    error.value = null
    try {
      const data = await settingsApi.getByKey(key)
      settings.value[key] = data.data.value
      return data.data.value
    } catch (err) {
      error.value = err.response?.data?.message || `Failed to fetch setting: ${key}`
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function updateSetting(key, value) {
    isLoading.value = true
    error.value = null
    try {
      await settingsApi.update(key, value)
      settings.value[key] = value
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update setting'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function updateBulk(settingsData) {
    isLoading.value = true
    error.value = null
    try {
      await settingsApi.updateBulk(settingsData)
      // Update local state
      Object.assign(settings.value, settingsData)
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update settings'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function deleteSetting(key) {
    isLoading.value = true
    error.value = null
    try {
      await settingsApi.delete(key)
      delete settings.value[key]
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete setting'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  // Helper to get setting value with default
  function getSetting(key, defaultValue = null) {
    return settings.value[key] ?? defaultValue
  }

  return {
    // State
    settings,
    isLoading,
    error,

    // Actions
    fetchAll,
    fetchByGroup,
    fetchByKey,
    updateSetting,
    updateBulk,
    deleteSetting,
    getSetting
  }
})
