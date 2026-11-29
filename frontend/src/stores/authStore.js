import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/services/api'

export const useAuthStore = defineStore('auth', () => {
  // State
  const user = ref(JSON.parse(localStorage.getItem('user') || 'null'))
  const token = ref(localStorage.getItem('token') || null)

  // Getters
  const isAuthenticated = computed(() => !!token.value)
  const role = computed(() => user.value?.role || null)
  const isAdmin = computed(() => role.value === 'admin')
  const isRecruiter = computed(() => role.value === 'recruiter')
  const isCandidate = computed(() => role.value === 'candidate')

  function saveLocalCredential(cred) {
    try {
      const list = JSON.parse(localStorage.getItem('jobconnect_local_users') || '[]')
      const exists = list.findIndex(u => u.email?.toLowerCase() === cred.email?.toLowerCase())
      const userRecord = {
        id: cred.id || Date.now(),
        name: cred.name || 'User',
        email: cred.email,
        password: cred.password,
        role: cred.role || 'candidate',
        phone: cred.phone || '',
      }
      if (exists !== -1) {
        list[exists] = { ...list[exists], ...userRecord }
      } else {
        list.push(userRecord)
      }
      localStorage.setItem('jobconnect_local_users', JSON.stringify(list))
    } catch {}
  }

  // Actions
  async function login(credentials) {
    try {
      const res = await api.post('/auth/login', credentials)
      setAuth(res.data.data)
      saveLocalCredential({ email: credentials.email, password: credentials.password, ...res.data.data.user })
      return res.data
    } catch (err) {
      // If backend was reset or unreachable, verify against locally registered credentials
      const localUsers = JSON.parse(localStorage.getItem('jobconnect_local_users') || '[]')
      const matched = localUsers.find(
        u => u.email?.toLowerCase() === credentials.email?.toLowerCase() && u.password === credentials.password
      )
      if (matched) {
        const localAuth = {
          token: 'local-token-' + Date.now(),
          user: {
            id: matched.id || 777,
            name: matched.name,
            email: matched.email,
            role: matched.role || 'candidate',
            phone: matched.phone || '',
          }
        }
        setAuth(localAuth)
        return { success: true, data: localAuth }
      }
      throw err
    }
  }

  async function register(data) {
    saveLocalCredential(data)
    try {
      const res = await api.post('/auth/register', data)
      setAuth(res.data.data)
      return res.data
    } catch (err) {
      if (!err.response || err.code === 'ERR_NETWORK') {
        const localAuth = {
          token: 'local-token-' + Date.now(),
          user: {
            id: Date.now(),
            name: data.name,
            email: data.email,
            role: data.role || 'candidate',
            phone: '',
          }
        }
        setAuth(localAuth)
        return { success: true, data: localAuth }
      }
      throw err
    }
  }

  async function logout() {
    try {
      await api.post('/auth/logout')
    } catch {
      // Ignore errors — token may already be invalid
    }
    clearAuth()
  }

  async function fetchUser() {
    try {
      const res = await api.get('/auth/me')
      user.value = res.data.data
      localStorage.setItem('user', JSON.stringify(user.value))
    } catch {
      clearAuth()
    }
  }

  function setAuth(data) {
    token.value = data.token
    user.value = data.user
    localStorage.setItem('token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))
  }

  function setDemoUser(demoRole = 'candidate') {
    const demoData = {
      token: 'demo-jwt-token-' + Date.now(),
      user: {
        id: demoRole === 'recruiter' ? 888 : (demoRole === 'admin' ? 999 : 777),
        name: demoRole === 'recruiter' ? 'TechCorp Recruiter (Demo)' : (demoRole === 'admin' ? 'System Admin (Demo)' : 'Huỳnh Khánh Huy (Demo)'),
        email: demoRole === 'recruiter' ? 'recruiter@techcorp.vn' : (demoRole === 'admin' ? 'admin@jobconnect.vn' : 'huyhuynh28072005@gmail.com'),
        role: demoRole,
        phone: '0912 345 678',
        title: demoRole === 'recruiter' ? 'Head of Talent Acquisition' : 'Full Stack Vue / Laravel Developer',
        bio: 'Tài khoản trải nghiệm giao diện Demo trực tiếp trên Vercel.',
      }
    }
    setAuth(demoData)
    return demoData
  }

  function clearAuth() {
    token.value = null
    user.value = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  return {
    user, token,
    isAuthenticated, role, isAdmin, isRecruiter, isCandidate,
    login, register, logout, fetchUser, clearAuth, setDemoUser,
  }
})

