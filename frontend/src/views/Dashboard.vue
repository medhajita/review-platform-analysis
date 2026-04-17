<template>
  <div class="dashboard">
    <h1>Dashboard</h1>

    <!-- Stats widgets -->
    <div v-if="statsLoading" class="stats-loading">Loading stats…</div>
    <template v-else-if="stats">
      <section class="widget-section">
        <h2 class="section-title">Overview</h2>
        <div class="widget-row">
          <StatWidget :value="stats.total" label="Total reviews" icon="📝" />
          <StatWidget :value="stats.analyzed" label="Analyzed" icon="🔍" color="info" />
          <StatWidget
            :value="stats.avg_rating"
            label="Avg rating"
            icon="⭐"
            color="neutral"
            :decimals="1"
          />
          <StatWidget
            :value="stats.avg_sentiment_score"
            label="Avg sentiment score"
            icon="📊"
            color="info"
            :decimals="2"
          />
        </div>
      </section>

      <section v-if="hasSentiments" class="widget-section">
        <h2 class="section-title">Sentiment breakdown</h2>
        <div class="widget-row">
          <StatWidget
            v-for="(count, label) in stats.sentiments"
            :key="label"
            :value="count"
            :label="label"
            :color="sentimentColor(label)"
          />
        </div>
      </section>
    </template>
    <div v-else-if="statsError" class="stats-error">{{ statsError }}</div>

    <!-- Reviews -->
    <section class="widget-section">
      <h2 class="section-title">Reviews</h2>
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
    </section>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useReviews } from '../composables/useReviews'
import ReviewList from '../components/ReviewList.vue'
import StatWidget from '../components/StatWidget.vue'
import api from '../axios'

const router = useRouter()
const { reviews, loading, error, fetchReviews, updateReview, deleteReview } = useReviews()

const stats = ref(null)
const statsLoading = ref(false)
const statsError = ref(null)

const hasSentiments = computed(() =>
  stats.value?.sentiments && Object.keys(stats.value.sentiments).length > 0
)

async function fetchStats() {
  statsLoading.value = true
  statsError.value = null
  try {
    const { data } = await api.get('/stats')
    stats.value = data
  } catch {
    statsError.value = 'Failed to load stats.'
  } finally {
    statsLoading.value = false
  }
}

function sentimentColor(label) {
  const l = label.toLowerCase()
  if (l === 'positive') return 'positive'
  if (l === 'negative') return 'negative'
  return 'neutral'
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
    fetchStats()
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
  fetchStats()
}
</script>

<style scoped>
.dashboard { padding: 1rem; }

.section-title {
  font-size: 0.8rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: #888;
  margin: 0 0 0.6rem;
}

.widget-section { margin-bottom: 1.8rem; }

.widget-row {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
}

.stats-loading { margin-bottom: 1rem; color: #888; }
.stats-error   { margin-bottom: 1rem; color: #c00; }
</style>
