import axios from 'axios'
import router from '@/router'
import { useAuthStore } from '@/stores/authStore'

/**
 * Centralized Axios instance for the JobConnect API.
 * - Base URL points to the Laravel backend via Vite proxy.
 * - Request Interceptor: injects Bearer token from localStorage.
 * - Response Interceptor: handles 401/403 by clearing auth and redirecting.
 */
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || '/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
})

// Request Interceptor — inject Bearer Token
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => Promise.reject(error)
)

// Response Interceptor — handle auth errors globally
api.interceptors.response.use(
  (response) => response,
  async (error) => {
    if (error.response) {
      const status = error.response.status

      if (status === 401) {
        const token = localStorage.getItem('token')
        // Only force logout if real token expired and not using offline/demo session
        if (token && !token.startsWith('local-token-') && !token.startsWith('demo-jwt-token-')) {
          try {
            const auth = useAuthStore()
            auth.clearAuth()
          } catch {
            localStorage.removeItem('token')
            localStorage.removeItem('user')
          }
          router.push({ name: 'Login' })
        }
      }

      if (status === 403) {
        // Forbidden — redirect to home
        router.push({ name: 'Home' })
      }
    }
    return Promise.reject(error)
  }
)

export default api

