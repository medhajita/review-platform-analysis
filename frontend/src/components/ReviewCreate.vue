<template>
  <div>
    <h2>New Review</h2>
    <form @submit.prevent="handleSubmit">
      <div>
        <label>Title</label>
        <input v-model="form.title" type="text" />
        <span v-if="fieldErrors.title" class="field-error">{{ fieldErrors.title[0] }}</span>
      </div>
      <div>
        <label>Content</label>
        <textarea v-model="form.content"></textarea>
        <span v-if="fieldErrors.content" class="field-error">{{ fieldErrors.content[0] }}</span>
      </div>
      <div>
        <label>Rating (1–5)</label>
        <input v-model.number="form.rating" type="number" min="1" max="5" />
        <span v-if="fieldErrors.rating" class="field-error">{{ fieldErrors.rating[0] }}</span>
      </div>
      <p v-if="error" class="feedback error">{{ error }}</p>
      <p v-if="success" class="feedback success">Review submitted!</p>
      <button type="submit" :disabled="loading">{{ loading ? 'Submitting…' : 'Submit' }}</button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useReviews } from '../composables/useReviews'

const emit = defineEmits(['created'])

const { submitReview } = useReviews()

const form = ref({ title: '', content: '', rating: null })
const loading = ref(false)
const error = ref(null)
const fieldErrors = ref({})
const success = ref(false)

async function handleSubmit() {
  loading.value = true
  error.value = null
  fieldErrors.value = {}
  success.value = false
  try {
    const review = await submitReview(form.value)
    success.value = true
    form.value = { title: '', content: '', rating: null }
    emit('created', review)
  } catch (e) {
    const data = e.response?.data
    if (data?.errors) {
      fieldErrors.value = data.errors
    } else {
      error.value = data?.message ?? 'Submission failed'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
form > div { margin-bottom: 0.75rem; }
label { display: block; font-weight: 600; margin-bottom: 0.25rem; }
input, textarea { display: block; width: 100%; }
textarea { min-height: 80px; }
.feedback { margin: 0.5rem 0; }
.error { color: red; }
.success { color: green; }
.field-error { color: red; font-size: 0.85em; }
button { margin-top: 0.5rem; }
</style>
