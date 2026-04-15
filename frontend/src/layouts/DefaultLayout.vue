<template>
  <div class="app-layout">
    <nav class="navbar">
      <span class="brand">Review Analysis</span>
      <div class="nav-links">
        <router-link to="/">Home</router-link>
        <router-link to="/dashboard">Dashboard</router-link>
        <router-link to="/submit">Submit</router-link>
        <button v-if="token" class="logout-btn" @click="handleLogout">Logout</button>
      </div>
    </nav>
    <main class="main-content">
      <router-view />
    </main>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { useAuth } from '../composables/useAuth'

const router = useRouter()
const { token, logout } = useAuth()

async function handleLogout() {
  await logout()
  router.push('/login')
}
</script>

<style scoped>
.app-layout {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 2rem;
  background: #1a1a2e;
  color: #fff;
}
.brand {
  color: #fff;
  font-weight: bold;
}
.navbar a {
  color: #fff;
  text-decoration: none;
  margin-left: 1rem;
}
.navbar a.router-link-exact-active {
  text-decoration: underline;
}
.logout-btn {
  background: none;
  border: 1px solid #fff;
  color: #fff;
  cursor: pointer;
  margin-left: 1rem;
  padding: 0.25rem 0.75rem;
  border-radius: 4px;
}
.main-content {
  flex: 1;
  padding: 2rem;
}
</style>
