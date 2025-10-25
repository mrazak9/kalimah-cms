<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-900">Kalimah CMS</h1>
        <p class="mt-2 text-sm text-gray-600">Content Management System</p>
      </div>

      <div class="bg-white rounded-lg shadow-lg p-8">
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script setup>
// No props or logic needed for this simple layout
</script>
