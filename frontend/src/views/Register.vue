<template>
  <div>
    <h2>Register</h2>
    <form @submit.prevent="submit">
      <div>
        <label>Name</label>
        <input v-model="name" type="text" required />
      </div>
      <div>
        <label>Email</label>
        <input v-model="email" type="email" required />
      </div>
      <div>
        <label>Password</label>
        <input v-model="password" type="password" required />
      </div>
      <div>
        <label>Confirm Password</label>
        <input v-model="passwordConfirmation" type="password" required />
      </div>
      <p v-if="error" style="color:red">{{ error }}</p>
      <button type="submit" :disabled="loading">Register</button>
    </form>
    <p>Have an account? <router-link to="/login">Login</router-link></p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '../composables/useAuth'

const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const error = ref('')
const loading = ref(false)
const router = useRouter()
const { register } = useAuth()

async function submit() {
  error.value = ''
  loading.value = true
  try {
    await register(name.value, email.value, password.value, passwordConfirmation.value)
    router.push('/dashboard')
  } catch (e) {
    error.value = e.response?.data?.message || 'Registration failed'
  } finally {
    loading.value = false
  }
}
</script>
