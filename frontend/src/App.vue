<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

onMounted(() => {
  // Initialize auth from localStorage
  authStore.initAuth()
})
</script>

<template>
  <router-view />
</template>
