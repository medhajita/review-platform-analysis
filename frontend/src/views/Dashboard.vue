<template>
  <div>
    <h1>Dashboard</h1>

    <div v-if="statsLoading" class="stats-loading">Loading stats…</div>
    <div v-else-if="stats" class="stats-grid">
      <div class="stat-card">
        <div class="stat-value">{{ stats.total }}</div>
        <div class="stat-label">Total reviews</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ stats.analyzed }}</div>
        <div class="stat-label">Analyzed</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ stats.avg_rating ?? '—' }}</div>
        <div class="stat-label">Avg rating</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ stats.avg_sentiment_score !== null ? stats.avg_sentiment_score : '—' }}</div>
        <div class="stat-label">Avg sentiment score</div>
      </div>
      <div v-for="(count, label) in stats.sentiments" :key="label" class="stat-card">
        <div class="stat-value">{{ count }}</div>
        <div class="stat-label">{{ label }}</div>
      </div>
    </div>
    <div v-else-if="statsError" class="stats-error">{{ statsError }}</div>

    <ReviewList
      :reviews="reviews"
      :loading="loading"
      :error="error"
      :editing-id="editingId"
      :edit-form="editForm"
      :edit-errors="editErrors"
      :edit-error="editError"
      @analyze="goAnalyze"
      @edit="startEdit"
      @save="saveEdit"
      @delete="remove"
      @cancel-edit="cancelEdit"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useReviews } from '../composables/useReviews'
import ReviewList from '../components/ReviewList.vue'
import api from '../axios'

const router = useRouter()
const { reviews, loading, error, fetchReviews, updateReview, deleteReview } = useReviews()

const stats = ref(null)
const statsLoading = ref(false)
const statsError = ref(null)

async function fetchStats() {
  statsLoading.value = true
  statsError.value = null
  try {
    const { data } = await api.get('/stats')
    stats.value = data
  } catch (e) {
    statsError.value = 'Failed to load stats.'
  } finally {
    statsLoading.value = false
  }
}

function goAnalyze(id) {
  router.push(`/results/${id}`)
}

const editingId = ref(null)
const editForm = ref({ title: '', content: '', rating: null })
const editErrors = ref({})
const editError = ref(null)

onMounted(() => {
  fetchReviews()
  fetchStats()
})

function startEdit(review) {
  editingId.value = review.id
  editForm.value = { title: review.title, content: review.content, rating: review.rating ?? null }
  editErrors.value = {}
  editError.value = null
}

function cancelEdit() {
  editingId.value = null
  editErrors.value = {}
  editError.value = null
}

async function saveEdit(id, form) {
  editErrors.value = {}
  editError.value = null
  try {
    const updated = await updateReview(id, form)
    const review = reviews.value.find(r => r.id === id)
    if (review) Object.assign(review, updated)
    editingId.value = null
  } catch (e) {
    const data = e.response?.data
    if (data?.errors) {
      editErrors.value = data.errors
    } else {
      editError.value = data?.message ?? 'Update failed'
    }
  }
}

async function remove(id) {
  if (!confirm('Delete this review?')) return
  await deleteReview(id)
}
</script>

<style scoped>
.stats-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  margin-bottom: 1.5rem;
}
.stat-card {
  background: #f5f5f5;
  border-radius: 8px;
  padding: 1rem 1.5rem;
  min-width: 120px;
  text-align: center;
}
.stat-value {
  font-size: 1.8rem;
  font-weight: bold;
}
.stat-label {
  font-size: 0.8rem;
  color: #666;
  text-transform: capitalize;
}
.stats-loading {
  margin-bottom: 1rem;
  color: #888;
}
</style>
