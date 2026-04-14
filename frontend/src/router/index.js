import { createRouter, createWebHistory } from 'vue-router'
import DefaultLayout from '../layouts/DefaultLayout.vue'
import Home from '../views/Home.vue'
import Dashboard from '../views/Dashboard.vue'
import Submit from '../views/Submit.vue'
import Results from '../views/Results.vue'
import Login from '../views/Login.vue'
import Register from '../views/Register.vue'

const routes = [
  // Auth pages intentionally rendered without DefaultLayout (no nav/shell needed)
  { path: '/login', component: Login },
  { path: '/register', component: Register },
  {
    path: '/',
    component: DefaultLayout,
    children: [
      { path: '', component: Home },
      { path: 'dashboard', component: Dashboard },
      { path: 'submit', component: Submit },
      { path: 'results/:id?', component: Results },
    ],
  },
]

export default createRouter({
  history: createWebHistory(),
  routes,
})
