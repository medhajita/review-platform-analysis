<template>
  <form @submit.prevent="submit">
    <div>
      <label>Email</label>
      <input v-model="email" type="email" required />
    </div>
    <div>
      <label>Password</label>
      <input v-model="password" type="password" required />
    </div>
    <p v-if="error" style="color:red">{{ error }}</p>
    <button type="submit" :disabled="loading">Login</button>
  </form>
</template>

<script setup>
import { ref } from 'vue'
import { useAuth } from '../composables/useAuth'

const emit = defineEmits(['success'])

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)
const { login } = useAuth()

async function submit() {
  error.value = ''
  loading.value = true
  try {
    await login(email.value, password.value)
    emit('success')
  } catch (e) {
    error.value = e.response?.data?.message || 'Login failed'
  } finally {
    loading.value = false
  }
}
</script>
