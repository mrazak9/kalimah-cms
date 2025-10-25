<template>
  <div
    @dragover.prevent="onDragOver"
    @dragleave.prevent="onDragLeave"
    @drop.prevent="onDrop"
    class="relative border-2 border-dashed rounded-lg p-8 text-center transition-colors"
    :class="dropzoneClasses"
  >
    <input
      ref="fileInput"
      type="file"
      :multiple="multiple"
      :accept="accept"
      @change="onFileSelect"
      class="hidden"
    />

    <div v-if="!isUploading">
      <svg
        class="mx-auto h-12 w-12 text-gray-400"
        stroke="currentColor"
        fill="none"
        viewBox="0 0 48 48"
      >
        <path
          d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>

      <div class="mt-4">
        <button
          @click="openFileDialog"
          type="button"
          class="btn-primary inline-flex items-center"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
          </svg>
          Choose files
        </button>
        <p class="mt-2 text-sm text-gray-600">
          or drag and drop files here
        </p>
      </div>

      <p class="mt-2 text-xs text-gray-500">
        {{ acceptText }}
      </p>
    </div>

    <!-- Upload Progress -->
    <div v-else class="space-y-4">
      <svg
        class="animate-spin h-12 w-12 mx-auto text-blue-600"
        fill="none"
        viewBox="0 0 24 24"
      >
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>

      <div>
        <p class="text-sm font-medium text-gray-900">Uploading...</p>
        <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
          <div
            class="bg-blue-600 h-2 rounded-full transition-all duration-300"
            :style="{ width: `${uploadProgress}%` }"
          ></div>
        </div>
        <p class="mt-1 text-sm text-gray-600">{{ uploadProgress }}%</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  accept: {
    type: String,
    default: 'image/*,application/pdf,.doc,.docx',
  },
  multiple: {
    type: Boolean,
    default: false,
  },
  maxSize: {
    type: Number,
    default: 10 * 1024 * 1024, // 10MB
  },
  isUploading: {
    type: Boolean,
    default: false,
  },
  uploadProgress: {
    type: Number,
    default: 0,
  },
})

const emit = defineEmits(['upload'])

const fileInput = ref(null)
const isDragging = ref(false)

const dropzoneClasses = computed(() => {
  if (props.isUploading) {
    return 'border-blue-300 bg-blue-50'
  }
  if (isDragging.value) {
    return 'border-blue-500 bg-blue-50'
  }
  return 'border-gray-300 hover:border-gray-400'
})

const acceptText = computed(() => {
  if (props.accept.includes('image')) {
    return 'PNG, JPG, GIF up to 10MB'
  }
  return 'Max file size: 10MB'
})

function openFileDialog() {
  fileInput.value?.click()
}

function onFileSelect(event) {
  const files = Array.from(event.target.files || [])
  handleFiles(files)
}

function onDragOver() {
  isDragging.value = true
}

function onDragLeave() {
  isDragging.value = false
}

function onDrop(event) {
  isDragging.value = false
  const files = Array.from(event.dataTransfer?.files || [])
  handleFiles(files)
}

function handleFiles(files) {
  if (files.length === 0) return

  // Validate file size
  const invalidFiles = files.filter(file => file.size > props.maxSize)
  if (invalidFiles.length > 0) {
    alert(`Some files exceed the maximum size of ${props.maxSize / (1024 * 1024)}MB`)
    return
  }

  // Emit files for upload
  if (props.multiple) {
    emit('upload', files)
  } else {
    emit('upload', files[0])
  }

  // Reset input
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}
</script>
