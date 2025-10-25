import { defineStore } from 'pinia'
import { ref } from 'vue'
import { postsApi } from '@/api/posts'

export const usePostsStore = defineStore('posts', () => {
  // State
  const posts = ref([])
  const currentPost = ref(null)
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0,
  })
  const isLoading = ref(false)
  const error = ref(null)

  // Actions
  async function fetchPosts(params = {}) {
    try {
      isLoading.value = true
      error.value = null

      const data = await postsApi.getAll(params)
      // Laravel pagination response structure
      posts.value = data.data || []
      pagination.value = {
        current_page: data.current_page || 1,
        last_page: data.last_page || 1,
        per_page: data.per_page || 15,
        total: data.total || 0,
      }

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch posts'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function fetchPost(id) {
    try {
      isLoading.value = true
      error.value = null

      const data = await postsApi.getById(id)
      currentPost.value = data.post

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch post'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function createPost(postData) {
    try {
      isLoading.value = true
      error.value = null

      const data = await postsApi.create(postData)
      posts.value.unshift(data.post)

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create post'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function updatePost(id, postData) {
    try {
      isLoading.value = true
      error.value = null

      const data = await postsApi.update(id, postData)

      const index = posts.value.findIndex(p => p.id === id)
      if (index !== -1) {
        posts.value[index] = data.post
      }
      currentPost.value = data.post

      return data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update post'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  async function deletePost(id) {
    try {
      isLoading.value = true
      error.value = null

      await postsApi.delete(id)
      posts.value = posts.value.filter(p => p.id !== id)

      return true
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete post'
      throw err
    } finally {
      isLoading.value = false
    }
  }

  function clearCurrentPost() {
    currentPost.value = null
  }

  return {
    // State
    posts,
    currentPost,
    pagination,
    isLoading,
    error,

    // Actions
    fetchPosts,
    fetchPost,
    createPost,
    updatePost,
    deletePost,
    clearCurrentPost,
  }
})
