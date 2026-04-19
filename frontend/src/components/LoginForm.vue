<template>
  <form class="login-form" @submit.prevent="submit" novalidate>
    <div class="field">
      <label class="field-label">Email</label>
      <input class="inp" v-model="email" type="email" required autocomplete="email" placeholder="you@example.com" />
    </div>
    <div class="field">
      <label class="field-label">Password</label>
      <input class="inp" v-model="password" type="password" required autocomplete="current-password" placeholder="••••••••" />
    </div>
    <p v-if="error" class="form-err">{{ error }}</p>
    <button class="btn-submit" type="submit" :disabled="loading">
      <span v-if="loading" class="spinner"></span>
      <span>{{ loading ? 'Signing in…' : 'Sign in' }}</span>
    </button>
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

<style scoped>
.login-form { display: flex; flex-direction: column; gap: 1rem; }
.field { display: flex; flex-direction: column; gap: 0.4rem; }
.field-label {
  font-family: var(--font-mono);
  font-size: 0.72rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--text-2);
}
.inp {
  width: 100%;
  background: var(--bg-2);
  border: 1px solid transparent;
  border-radius: var(--radius);
  padding: 0.75rem 1rem;
  color: var(--text-h);
  font-family: var(--font-mono);
  font-size: 0.92rem;
  outline: none;
  transition: border-color 0.15s, background 0.15s;
}
.inp::placeholder { color: var(--text-2); }
.inp:focus { border-color: var(--amber); background: var(--surface); }

.form-err {
  font-size: 0.82rem;
  color: var(--red);
  background: var(--red-dim);
  border-radius: var(--radius);
  padding: 0.6rem 0.85rem;
}

.btn-submit {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  width: 100%;
  padding: 0.85rem;
  background: var(--text-h);
  color: var(--bg);
  font-family: var(--font-mono);
  font-size: 0.92rem;
  font-weight: 600;
  border: none;
  border-radius: 999px;
  cursor: pointer;
  transition: opacity 0.15s, transform 0.15s;
}
.btn-submit:hover:not(:disabled) { opacity: 0.92; transform: translateY(-1px); }
.btn-submit:disabled { opacity: 0.5; cursor: not-allowed; }
.spinner {
  width: 14px; height: 14px;
  border: 2px solid rgba(255,255,255,0.25);
  border-top-color: var(--bg);
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>
