<template>
  <div>
    <h2>Login</h2>
    <LoginForm @success="router.push('/dashboard')" />
    <p>No account? <router-link to="/register">Register</router-link></p>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import LoginForm from '../components/LoginForm.vue'

const router = useRouter()
</script>
