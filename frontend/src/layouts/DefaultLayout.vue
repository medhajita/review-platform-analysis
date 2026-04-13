<template>
  <div class="app-layout">
    <nav class="navbar">
      <span class="brand">Review Analysis</span>
      <div class="nav-links">
        <router-link to="/">Home</router-link>
        <router-link to="/dashboard">Dashboard</router-link>
        <router-link to="/submit">Submit</router-link>
      </div>
    </nav>
    <main class="main-content">
      <router-view />
    </main>
  </div>
</template>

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
.main-content {
  flex: 1;
  padding: 2rem;
}
</style>
