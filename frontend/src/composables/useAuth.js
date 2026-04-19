import { ref } from 'vue'
import api from '../axios'

const token = ref(localStorage.getItem('auth_token') || null)
const user = ref(null)

export function clearAuth() {
  token.value = null
  user.value = null
  localStorage.removeItem('auth_token')
}

export function useAuth() {
  async function register(name, email, password, passwordConfirmation) {
    const { data } = await api.post('/register', {
      name,
      email,
      password,
      password_confirmation: passwordConfirmation,
    })
    token.value = data.token
    localStorage.setItem('auth_token', data.token)
    user.value = null
    return data
  }

  async function login(email, password) {
    const { data } = await api.post('/login', { email, password })
    token.value = data.token
    localStorage.setItem('auth_token', data.token)
    user.value = null
    return data
  }

  async function fetchCurrentUser(force = false) {
    if (!token.value) {
      user.value = null
      return null
    }

    if (user.value && !force) {
      return user.value
    }

    try {
      const { data } = await api.get('/user')
      user.value = data
      return data
    } catch (_) {
      user.value = null
      return null
    }
  }

  async function logout() {
    try { await api.post('/logout') } catch (_) {}
    clearAuth()
  }

  return { token, user, register, login, fetchCurrentUser, logout }
}
