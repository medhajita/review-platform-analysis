<template>
  <div class="auth-page">
    <div class="auth-split">
      <aside class="auth-aside">
        <p class="label-xs" style="color: var(--coral)">ReviewScope</p>
        <h2 class="aside-title">Welcome back.</h2>
        <p class="aside-desc">
          Sign in to pick up where you left off: your reviews, your dashboard, your numbers.
        </p>
        <figure class="aside-quote">
          <blockquote>
            "We went from gut-feeling to evidence-based feedback in an afternoon."
          </blockquote>
          <figcaption>internal pilot, 2026</figcaption>
        </figure>
      </aside>

      <div class="auth-card">
        <div class="auth-header">
          <h1 class="auth-title">Sign in</h1>
          <p class="auth-sub">Use your email and password.</p>
        </div>

        <LoginForm @success="router.push('/dashboard')" />

        <p class="auth-switch">
          No account yet?
          <router-link to="/register">Create one</router-link>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import LoginForm from '../components/LoginForm.vue'

const router = useRouter()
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
  max-width: 920px;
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
  font-size: clamp(2rem, 4.5vw, 3rem);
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

.aside-quote {
  margin-top: 1rem;
  padding: 1.25rem 0 0;
  border-top: 1px dashed var(--border);
  max-width: 360px;
}

.aside-quote blockquote {
  font-family: var(--font-display);
  font-style: italic;
  font-size: 1rem;
  color: var(--text-h);
  line-height: 1.5;
  margin-bottom: 0.5rem;
}

.aside-quote figcaption {
  font-family: var(--font-mono);
  font-size: 0.75rem;
  color: var(--text-2);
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
