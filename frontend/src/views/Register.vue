<template>
  <div class="auth-page">
    <div class="auth-split">
      <aside class="auth-aside">
        <p class="label-xs" style="color: var(--coral)">ReviewScope</p>
        <h2 class="aside-title">Start your journal of reviews.</h2>
        <p class="aside-desc">
          Each account lives in its own space. Only you see your reviews, stats, and history.
        </p>
        <ul class="aside-list">
          <li>Unlimited reviews</li>
          <li>Per-user dashboard</li>
          <li>Export as CSV</li>
        </ul>
      </aside>

      <div class="auth-card">
        <div class="auth-header">
          <h1 class="auth-title">Create account</h1>
          <p class="auth-sub">Takes 10 seconds. No credit card.</p>
        </div>

        <form class="auth-form" @submit.prevent="submit" novalidate>
          <div class="field">
            <label class="field-label">Name</label>
            <input class="inp" v-model="name" type="text" placeholder="Your name" required autocomplete="name" />
            <span v-if="fieldErrors.name" class="field-error">{{ fieldErrors.name[0] }}</span>
          </div>
          <div class="field">
            <label class="field-label">Email</label>
            <input class="inp" v-model="email" type="email" placeholder="you@example.com" required autocomplete="email" />
            <span v-if="fieldErrors.email" class="field-error">{{ fieldErrors.email[0] }}</span>
          </div>
          <div class="field">
            <label class="field-label">Password</label>
            <input class="inp" v-model="password" type="password" placeholder="********" required autocomplete="new-password" />
            <span v-if="fieldErrors.password" class="field-error">{{ fieldErrors.password[0] }}</span>
          </div>
          <div class="field">
            <label class="field-label">Confirm password</label>
            <input
              class="inp"
              v-model="passwordConfirmation"
              type="password"
              placeholder="********"
              required
              autocomplete="new-password"
            />
            <span v-if="fieldErrors.password_confirmation" class="field-error">{{ fieldErrors.password_confirmation[0] }}</span>
          </div>

          <p v-if="error" class="form-err">{{ error }}</p>

          <button class="btn-submit" type="submit" :disabled="loading">
            <span v-if="loading" class="spinner"></span>
            <span>{{ loading ? 'Creating...' : 'Create my account' }}</span>
          </button>
        </form>

        <p class="auth-switch">
          Already have an account?
          <router-link to="/login">Sign in</router-link>
        </p>
      </div>
    </div>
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
const fieldErrors = ref({})
const loading = ref(false)
const router = useRouter()
const { register } = useAuth()

async function submit() {
  error.value = ''
  fieldErrors.value = {}
  loading.value = true
  try {
    await register(name.value, email.value, password.value, passwordConfirmation.value)
    router.push('/dashboard')
  } catch (e) {
    const data = e.response?.data
    if (data?.errors) {
      fieldErrors.value = data.errors
      error.value = data?.message || 'Validation failed'
    } else {
      error.value = data?.message || 'Registration failed'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.auth-page {
  min-height: calc(100vh - 180px);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem 0;
}

.auth-split {
  width: 100%;
  max-width: 960px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2.5rem;
  align-items: center;
}

.auth-aside {
  padding: 2rem 0.5rem;
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.aside-title {
  font-size: clamp(1.8rem, 4vw, 2.6rem);
  font-weight: 500;
  line-height: 1.05;
  letter-spacing: -0.03em;
}

.aside-desc {
  font-size: 0.95rem;
  line-height: 1.7;
  color: var(--text);
  max-width: 360px;
}

.aside-list {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  font-family: var(--font-mono);
  font-size: 0.88rem;
  color: var(--text);
  margin-top: 0.5rem;
}

.auth-card {
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow);
  padding: 2.25rem;
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  animation: fadeUp 0.4s ease both;
}

@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(10px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.auth-title {
  font-size: 1.75rem;
  font-weight: 600;
  letter-spacing: -0.03em;
  color: var(--text-h);
  line-height: 1.1;
}

.auth-sub {
  font-size: 0.88rem;
  color: var(--text-2);
  margin-top: 0.35rem;
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}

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

.inp::placeholder {
  color: var(--text-2);
}

.inp:focus {
  border-color: var(--amber);
  background: var(--surface);
}

.form-err {
  font-size: 0.82rem;
  color: var(--red);
  background: var(--red-dim);
  border-radius: var(--radius);
  padding: 0.6rem 0.85rem;
}

.field-error {
  font-family: var(--font-mono);
  font-size: 0.78rem;
  color: var(--red);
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

.btn-submit:hover:not(:disabled) {
  opacity: 0.92;
  transform: translateY(-1px);
}

.btn-submit:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.spinner {
  width: 14px;
  height: 14px;
  border: 2px solid rgba(255, 255, 255, 0.25);
  border-top-color: var(--bg);
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.auth-switch {
  font-size: 0.85rem;
  color: var(--text-2);
  text-align: center;
  border-top: 1px solid var(--border-soft);
  padding-top: 1rem;
}

@media (max-width: 760px) {
  .auth-split {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }

  .auth-aside {
    order: 2;
    padding: 0 0.5rem;
  }

  .auth-card {
    order: 1;
    padding: 1.75rem;
  }
}
</style>
