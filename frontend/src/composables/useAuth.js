import { ref } from 'vue'
import api from '../axios'

const token = ref(localStorage.getItem('auth_token') || null)

export function clearAuth() {
  token.value = null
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
    return data
  }

  async function login(email, password) {
    const { data } = await api.post('/login', { email, password })
    token.value = data.token
    localStorage.setItem('auth_token', data.token)
    return data
  }

  async function logout() {
    try { await api.post('/logout') } catch (_) {}
    clearAuth()
  }

  return { token, register, login, logout }
}
