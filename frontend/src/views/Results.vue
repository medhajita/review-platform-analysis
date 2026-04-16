<template>
  <div>
    <h1>Analysis Results</h1>

    <p v-if="loading">Analyzing…</p>
    <p v-else-if="error" class="error">{{ error }}</p>

    <div v-else-if="result">
      <p><strong>Title:</strong> {{ result.title }}</p>
      <p><strong>Sentiment:</strong> {{ result.sentiment }}</p>
      <p><strong>Score:</strong> {{ result.sentiment_score }}</p>
      <p><strong>Topics:</strong> {{ (result.topics ?? []).join(', ') || '—' }}</p>
      <p><strong>Analyzed at:</strong> {{ result.analyzed_at }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../axios'

const route = useRoute()
const result = ref(null)
const loading = ref(true)
const error = ref(null)

onMounted(async () => {
  try {
    const { data: review } = await api.get(`/reviews/${route.params.id}`)
    if (!review.analyzed_at) {
      const { data } = await api.post('/analyze', { review_id: Number(route.params.id) })
      result.value = data
    } else {
      result.value = review
    }
  } catch (e) {
    error.value = e.response?.data?.message ?? 'Analysis failed'
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.error { color: red; }
</style>
