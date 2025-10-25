import axios from 'axios'

const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
})

// Request interceptor - Add auth token
apiClient.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response interceptor - Handle errors
apiClient.interceptors.response.use(
  (response) => {
    return response
  },
  (error) => {
    if (error.response) {
      // Handle 401 Unauthorized
      if (error.response.status === 401) {
        localStorage.removeItem('auth_token')
        localStorage.removeItem('user')
        window.location.href = '/login'
      }

      // Handle 403 Forbidden
      if (error.response.status === 403) {
        console.error('Access denied:', error.response.data.message)
      }

      // Handle 404 Not Found
      if (error.response.status === 404) {
        console.error('Resource not found:', error.response.data.message)
      }

      // Handle 422 Validation Error
      if (error.response.status === 422) {
        console.error('Validation error:', error.response.data.errors)
      }

      // Handle 500 Server Error
      if (error.response.status === 500) {
        console.error('Server error:', error.response.data.message)
      }
    }

    return Promise.reject(error)
  }
)

export default apiClient
