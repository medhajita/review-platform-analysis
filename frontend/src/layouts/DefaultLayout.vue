<template>
  <div class="app-layout">
    <header class="topbar">
      <div class="topbar-inner">
        <router-link to="/dashboard" class="brand" aria-label="ReviewScope home">
          <span class="brand-mark" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none">
              <defs>
                <linearGradient id="scopeGlow" x1="4" y1="4" x2="24" y2="24" gradientUnits="userSpaceOnUse">
                  <stop stop-color="currentColor" stop-opacity="0.95" />
                  <stop offset="1" stop-color="currentColor" stop-opacity="0.45" />
                </linearGradient>
              </defs>
              <rect x="5.5" y="4.5" width="12.5" height="16.5" rx="3.2" fill="url(#scopeGlow)" opacity="0.14" />
              <rect x="5.5" y="4.5" width="12.5" height="16.5" rx="3.2" stroke="currentColor" stroke-width="1.5" />
              <path d="M8.6 9h6.3M8.6 12.5h5.2M8.6 16h4.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" opacity="0.9" />
              <circle cx="17.8" cy="17.8" r="4.2" fill="var(--surface)" stroke="currentColor" stroke-width="1.5" />
              <path d="m20.9 20.9 2.6 2.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
              <path d="M21.6 12.2c.9.35 1.7.95 2.3 1.73M22.1 9.2c1.8.57 3.36 1.78 4.39 3.43" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" opacity="0.65" />
            </svg>
          </span>
          <span class="brand-name">ReviewScope<span class="brand-dot">.</span></span>
        </router-link>

        <nav class="nav-links" v-if="showAppNav">
          <router-link to="/dashboard" class="nav-link">Dashboard</router-link>
          <router-link v-if="isAdmin" to="/admin" class="nav-link">Admin</router-link>
          <router-link to="/reviews" class="nav-link">Reviews</router-link>
          <router-link to="/submit" class="nav-link">New review</router-link>
        </nav>

        <div class="topbar-actions" :class="{ 'topbar-actions--public': showPublicActions }">
          <template v-if="showAppNav">
            <button
              class="theme-toggle"
              type="button"
              :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
              :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
              @click="toggleTheme"
            >
              <span class="theme-toggle__icon">
                <svg v-if="isDark" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                  <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                </svg>
                <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                  <circle cx="12" cy="12" r="4.5" />
                  <path d="M12 2.8v2.4M12 18.8v2.4M21.2 12h-2.4M5.2 12H2.8M18.5 5.5l-1.7 1.7M7.2 16.8l-1.7 1.7M18.5 18.5l-1.7-1.7M7.2 7.2 5.5 5.5" />
                </svg>
              </span>
              <span class="theme-toggle__label">{{ isDark ? 'Dark' : 'Light' }}</span>
              <span class="theme-toggle__track" :class="{ 'theme-toggle__track--dark': isDark }">
                <span class="theme-toggle__thumb"></span>
              </span>
            </button>
            <button class="logout-btn" @click="handleLogout">Sign out</button>
          </template>

          <template v-else>
            <router-link to="/login" class="nav-link">Sign in</router-link>
            <router-link to="/register" class="cta-pill">Get started</router-link>
            <button
              class="theme-toggle"
              type="button"
              :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
              :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
              @click="toggleTheme"
            >
              <span class="theme-toggle__icon">
                <svg v-if="isDark" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                  <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                </svg>
                <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                  <circle cx="12" cy="12" r="4.5" />
                  <path d="M12 2.8v2.4M12 18.8v2.4M21.2 12h-2.4M5.2 12H2.8M18.5 5.5l-1.7 1.7M7.2 16.8l-1.7 1.7M18.5 18.5l-1.7-1.7M7.2 7.2 5.5 5.5" />
                </svg>
              </span>
              <span class="theme-toggle__label">{{ isDark ? 'Dark' : 'Light' }}</span>
              <span class="theme-toggle__track" :class="{ 'theme-toggle__track--dark': isDark }">
                <span class="theme-toggle__thumb"></span>
              </span>
            </button>
          </template>
        </div>
      </div>
    </header>

    <main class="main-content">
      <router-view />
    </main>

    <footer class="footer">
      <span class="label-xs">ReviewScope | Review Intelligence | {{ year }}</span>
    </footer>
  </div>
</template>

<script setup>
import { computed, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuth } from '../composables/useAuth'
import { useTheme } from '../composables/useTheme'

const router = useRouter()
const route = useRoute()
const { token, user, fetchCurrentUser, logout } = useAuth()
const { isDark, toggleTheme } = useTheme()

const year = computed(() => new Date().getFullYear())
const showPublicActions = computed(() => route.path === '/' || !token.value)
const showAppNav = computed(() => token.value && route.path !== '/')
const isAdmin = computed(() => user.value?.role === 'admin')

watch(
  token,
  async () => {
    if (token.value) {
      await fetchCurrentUser()
    }
  },
  { immediate: true }
)

async function handleLogout() {
  await logout()
  router.push('/')
}
</script>

<style scoped>
.app-layout {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  position: relative;
  z-index: 1;
}

.topbar {
  position: sticky;
  top: 0;
  z-index: 100;
  background: var(--topbar-bg);
  backdrop-filter: blur(14px);
  border-bottom: 1px solid var(--border-soft);
}

.topbar-inner {
  max-width: none;
  width: 100%;
  margin: 0 auto;
  display: flex;
  align-items: center;
  gap: 2rem;
  padding: 1rem 1.5rem;
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 0.65rem;
  color: var(--text-h) !important;
  font-family: var(--font-display);
  font-weight: 700;
  font-size: 1.25rem;
  letter-spacing: -0.03em;
  text-decoration: none;
}

.brand:hover {
  opacity: 1 !important;
}

.brand-mark {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 38px;
  height: 38px;
  color: var(--amber);
  background: linear-gradient(145deg, var(--amber-dim) 0%, rgba(239, 108, 82, 0.08) 100%);
  border: 1px solid var(--border-soft);
  border-radius: 12px;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
}

.brand-name {
  color: var(--text-h);
}

.brand-dot {
  color: var(--coral);
}

.nav-links {
  display: flex;
  margin-left: auto;
  gap: 0.25rem;
}

.nav-link {
  position: relative;
  font-family: var(--font-mono);
  font-size: 0.85rem;
  font-weight: 500;
  color: var(--text) !important;
  text-decoration: none;
  padding: 0.5rem 0.9rem;
  border-radius: 999px;
  transition: color 0.15s, background 0.15s, transform 0.15s;
}

.nav-link:hover {
  color: var(--text-h) !important;
  background: var(--amber-dim);
  opacity: 1;
  transform: translateY(-1px);
}

.nav-link.router-link-exact-active {
  color: var(--amber) !important;
  background: var(--amber-dim);
}

.topbar-actions {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  margin-left: 0.75rem;
}

.topbar-actions--public {
  margin-left: auto;
}

.theme-toggle {
  display: inline-flex;
  align-items: center;
  gap: 0.6rem;
  border: 1px solid var(--border);
  background: var(--surface);
  color: var(--text-h);
  border-radius: 999px;
  padding: 0.42rem 0.55rem 0.42rem 0.7rem;
  font-family: var(--font-mono);
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.15s, border-color 0.15s, background 0.15s;
}

.theme-toggle:hover {
  transform: translateY(-1px);
  border-color: var(--amber);
}

.theme-toggle__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: var(--amber);
}

.theme-toggle__label {
  min-width: 2.5rem;
  text-align: left;
}

.theme-toggle__track {
  position: relative;
  width: 38px;
  height: 22px;
  border-radius: 999px;
  background: var(--bg-2);
  border: 1px solid var(--border-soft);
  transition: background 0.15s ease;
}

.theme-toggle__track--dark {
  background: var(--amber-dim);
}

.theme-toggle__thumb {
  position: absolute;
  top: 2px;
  left: 2px;
  width: 16px;
  height: 16px;
  border-radius: 50%;
  background: linear-gradient(145deg, var(--surface) 0%, var(--amber) 100%);
  box-shadow: var(--shadow-sm);
  transition: transform 0.18s ease;
}

.theme-toggle__track--dark .theme-toggle__thumb {
  transform: translateX(16px);
}

.cta-pill {
  display: inline-flex;
  align-items: center;
  font-family: var(--font-mono);
  font-size: 0.82rem;
  font-weight: 600;
  padding: 0.55rem 1.1rem;
  background: var(--text-h);
  color: var(--bg) !important;
  border-radius: 999px;
  text-decoration: none;
  transition: transform 0.15s, opacity 0.15s;
}

.cta-pill:hover {
  opacity: 0.9;
  transform: translateY(-1px);
}

.logout-btn {
  font-family: var(--font-mono);
  font-size: 0.82rem;
  font-weight: 500;
  color: var(--text);
  background: transparent;
  border: 1px solid var(--border);
  border-radius: 999px;
  padding: 0.5rem 1rem;
  cursor: pointer;
  transition: color 0.15s, border-color 0.15s, background 0.15s, transform 0.15s;
}

.logout-btn:hover {
  color: var(--red);
  border-color: var(--red);
  background: var(--red-dim);
  transform: translateY(-1px);
}

.main-content {
  position: relative;
  z-index: 1;
  flex: 1;
  padding: 2.5rem 1.5rem 4rem;
  max-width: 1180px;
  width: 100%;
  margin: 0 auto;
}

.footer {
  border-top: 1px solid var(--border-soft);
  padding: 1.5rem;
  text-align: center;
  color: var(--text-2);
}

@media (max-width: 980px) {
  .topbar-inner {
    flex-wrap: wrap;
    gap: 0.9rem;
  }

  .nav-links {
    flex-wrap: wrap;
    margin-left: 0;
  }

  .topbar-actions {
    margin-left: auto;
    flex-wrap: wrap;
    justify-content: flex-end;
  }
}

@media (max-width: 760px) {
  .main-content {
    padding: 1.5rem 1rem 3rem;
  }

  .theme-toggle__label {
    display: none;
  }
}
</style>
