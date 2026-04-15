<template>
  <div>
    <h1>Submit Review</h1>
    <form @submit.prevent="handleSubmit">
      <div>
        <label>Title</label>
        <input v-model="form.title" type="text" required />
      </div>
      <div>
        <label>Content</label>
        <textarea v-model="form.content" required></textarea>
      </div>
      <div>
        <label>Rating (1–5)</label>
        <input v-model.number="form.rating" type="number" min="1" max="5" />
      </div>
      <p v-if="error" style="color:red">{{ error }}</p>
      <p v-if="success" style="color:green">Review submitted!</p>
      <button type="submit" :disabled="loading">Submit</button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useReviews } from '../composables/useReviews'

const { submitReview } = useReviews()

const form = ref({ title: '', content: '', rating: null })
const loading = ref(false)
const error = ref(null)
const success = ref(false)

async function handleSubmit() {
  loading.value = true
  error.value = null
  success.value = false
  try {
    await submitReview(form.value)
    success.value = true
    form.value = { title: '', content: '', rating: null }
  } catch (e) {
    error.value = e.response?.data?.message ?? 'Submission failed'
  } finally {
    loading.value = false
  }
}
</script>
