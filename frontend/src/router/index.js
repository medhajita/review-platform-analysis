import { createRouter, createWebHistory } from 'vue-router'
import { useAuth } from '../composables/useAuth'
import DefaultLayout from '../layouts/DefaultLayout.vue'
import Home from '../views/Home.vue'
import Dashboard from '../views/Dashboard.vue'
import Submit from '../views/Submit.vue'
import Results from '../views/Results.vue'
import Login from '../views/Login.vue'
import Register from '../views/Register.vue'

const routes = [
  // Auth pages intentionally rendered without DefaultLayout (no nav/shell needed)
  { path: '/login', component: Login, meta: { guest: true } },
  { path: '/register', component: Register, meta: { guest: true } },
  {
    path: '/',
    component: DefaultLayout,
    children: [
      { path: '', component: Home },
      { path: 'dashboard', component: Dashboard, meta: { requiresAuth: true } },
      { path: 'submit', component: Submit, meta: { requiresAuth: true } },
      { path: 'results/:id?', component: Results, meta: { requiresAuth: true } },
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to) => {
  const { token } = useAuth()
  if (to.meta.requiresAuth && !token.value) return '/login'
  if (to.meta.guest && token.value) return '/dashboard'
})

export default router
