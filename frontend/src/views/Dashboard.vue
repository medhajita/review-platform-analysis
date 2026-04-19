<template>
  <div class="dashboard">
    <header class="page-header">
      <div>
        <p class="label-xs eyebrow">Review intelligence</p>
        <h1 class="page-title">
          Dashboard for<br />
          <em>{{ displayName }}</em>
        </h1>
        <p class="page-sub">Your overview stays focused here: headline stats, topic signals, and the latest five reviews.</p>
      </div>
      <router-link to="/submit" class="submit-cta">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M12 5v14M5 12h14" />
        </svg>
        New review
      </router-link>
    </header>

    <div v-if="statsLoading" class="stats-loading">
      <div class="spinner-sm"></div>
      <span class="label-xs">Fetching your stats...</span>
    </div>

    <template v-else-if="stats">
      <section class="hero-grid">
        <article class="headline-card">
          <p class="label-xs">Total reviews</p>
          <p class="headline-num">{{ stats.total ?? 0 }}</p>
          <p class="headline-sub">
            <em>{{ stats.analyzed ?? 0 }}</em> already analyzed
          </p>
        </article>

        <div class="side-widgets">
          <StatWidget :value="stats.avg_rating" label="Avg rating" :decimals="1" color="neutral" />
          <StatWidget :value="stats.avg_score" label="Avg AI score" :decimals="1" color="info" />
          <StatWidget :value="stats.avg_sentiment_score" label="Avg sentiment" :decimals="2" color="info" />
        </div>
      </section>

      <section v-if="hasSentiments" class="section">
        <p class="section-label">Sentiment breakdown</p>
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

      <section v-if="topTopics.length" class="section">
        <p class="section-label">Top topics</p>
        <div class="topics-row">
          <span
            v-for="(topic, index) in topTopics"
            :key="topic.topic"
            class="topic-chip"
            :style="{ animationDelay: `${index * 0.05}s` }"
          >
            <span class="topic-name">{{ topic.topic }}</span>
            <span class="topic-count">x{{ topic.count }}</span>
          </span>
        </div>
      </section>
    </template>

    <div v-else-if="statsError" class="stats-error">
      <span>!</span> {{ statsError }}
    </div>

    <section class="section">
      <div class="section-head">
        <div>
          <p class="section-label">Latest reviews</p>
          <span class="review-count label-xs">{{ recentReviews.length }} of {{ stats?.total ?? reviews.length }} shown</span>
        </div>
        <router-link to="/reviews" class="section-link">View all reviews</router-link>
      </div>

      <ReviewList
        :reviews="recentReviews"
        :loading="loading"
        :error="error"
        :editing-id="editingId"
        :edit-form="editForm"
        :edit-errors="editErrors"
        :edit-error="editError"
        empty-message="No recent reviews yet."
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
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../axios'
import ReviewList from '../components/ReviewList.vue'
import StatWidget from '../components/StatWidget.vue'
import { useReviews } from '../composables/useReviews'

const router = useRouter()
const { reviews, loading, error, fetchReviews, updateReview, deleteReview } = useReviews()

const me = ref(null)
const stats = ref(null)
const statsLoading = ref(false)
const statsError = ref(null)

const editingId = ref(null)
const editForm = ref({ title: '', content: '', rating: null })
const editErrors = ref({})
const editError = ref(null)

const displayName = computed(() => me.value?.name || me.value?.email?.split('@')[0] || 'there')
const hasSentiments = computed(() => stats.value?.sentiments && Object.keys(stats.value.sentiments).length > 0)
const topTopics = computed(() => stats.value?.top_topics ?? [])
const recentReviews = computed(() => reviews.value.slice(0, 5))

async function fetchMe() {
  try {
    const { data } = await api.get('/user')
    me.value = data
  } catch (_) {
    me.value = null
  }
}

async function fetchStats() {
  statsLoading.value = true
  statsError.value = null
  try {
    const { data } = await api.get('/stats')
    stats.value = data
  } catch (_) {
    statsError.value = 'Failed to load stats.'
  } finally {
    statsLoading.value = false
  }
}

function sentimentColor(label) {
  const normalized = String(label).toLowerCase()
  if (normalized === 'positive') return 'positive'
  if (normalized === 'negative') return 'negative'
  return 'neutral'
}

function goAnalyze(id) {
  router.push(`/results/${id}`)
}

function startEdit(review) {
  editingId.value = review.id
  editForm.value = {
    title: review.title,
    content: review.content,
    rating: review.rating ?? null,
  }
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
    const review = reviews.value.find((item) => item.id === id)
    if (review) Object.assign(review, updated)
    editingId.value = null
    await fetchStats()
  } catch (e) {
    const data = e.response?.data
    if (data?.errors) editErrors.value = data.errors
    else editError.value = data?.message ?? 'Update failed'
  }
}

async function remove(id) {
  if (!confirm('Delete this review?')) return
  await deleteReview(id)
  await fetchStats()
}

onMounted(() => {
  fetchReviews(1)
  fetchStats()
  fetchMe()
})
</script>

<style scoped>
.dashboard {
  display: flex;
  flex-direction: column;
  gap: 2.75rem;
  padding-top: 0.5rem;
}

.page-header {
  display: grid;
  grid-template-columns: 1fr auto;
  align-items: end;
  gap: 1.5rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px dashed var(--border);
}

.eyebrow {
  color: var(--coral);
  margin-bottom: 0.75rem;
}

.page-title {
  font-family: var(--font-display);
  font-size: clamp(1.9rem, 4vw, 2.8rem);
  font-weight: 500;
  line-height: 1.05;
  letter-spacing: -0.03em;
  color: var(--text-h);
}

.page-title em {
  font-style: italic;
  color: var(--amber);
}

.page-sub {
  font-size: 0.95rem;
  color: var(--text);
  margin-top: 0.75rem;
  max-width: 520px;
}

.submit-cta,
.section-link {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  font-family: var(--font-mono);
  font-size: 0.88rem;
  font-weight: 600;
  padding: 0.7rem 1.25rem;
  border-radius: 999px;
  text-decoration: none;
  transition: opacity 0.15s, transform 0.15s, border-color 0.15s;
  white-space: nowrap;
}

.submit-cta {
  background: var(--text-h);
  color: var(--bg);
}

.submit-cta:hover,
.section-link:hover {
  opacity: 0.92;
  transform: translateY(-1px);
}

.section-link {
  background: var(--surface);
  color: var(--text-h);
  border: 1px solid var(--border);
}

.hero-grid {
  display: grid;
  grid-template-columns: 1.1fr 1.6fr;
  gap: 1.25rem;
}

.headline-card {
  background: linear-gradient(145deg, var(--amber) 0%, #0a6349 100%);
  color: #f3faf6;
  border-radius: var(--radius-xl);
  padding: 2rem;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  min-height: 200px;
  box-shadow: var(--shadow-lg);
  position: relative;
  overflow: hidden;
}

.headline-card::after {
  content: '';
  position: absolute;
  right: -40px;
  bottom: -40px;
  width: 180px;
  height: 180px;
  background: radial-gradient(circle, rgba(239, 108, 82, 0.35) 0%, transparent 70%);
  border-radius: 50%;
  pointer-events: none;
}

.headline-card .label-xs {
  color: rgba(255, 255, 255, 0.75);
}

.headline-num {
  font-family: var(--font-display);
  font-size: clamp(3rem, 7vw, 4.8rem);
  font-weight: 500;
  line-height: 1;
  margin: 0.5rem 0;
}

.headline-sub {
  font-family: var(--font-mono);
  font-size: 0.9rem;
  color: rgba(255, 255, 255, 0.85);
}

.headline-sub em {
  font-style: italic;
  color: #ffd8ca;
  font-weight: 600;
}

.side-widgets {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0.75rem;
}

.section {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.section-head {
  display: flex;
  align-items: end;
  justify-content: space-between;
  gap: 1rem;
}

.section-label {
  font-family: var(--font-display);
  font-style: italic;
  font-size: 1.1rem;
  color: var(--text-h);
  font-weight: 500;
}

.review-count {
  color: var(--text-2);
}

.widget-row,
.topics-row {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
}

.topic-chip {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-radius: 999px;
  padding: 0.4rem 0.85rem;
  animation: fadeUp 0.3s ease both;
  transition: border-color 0.15s, color 0.15s;
}

.topic-chip:hover {
  border-color: var(--amber);
}

.topic-name {
  font-family: var(--font-mono);
  font-size: 0.82rem;
  color: var(--text-h);
}

.topic-count {
  font-family: var(--font-display);
  font-style: italic;
  font-size: 0.78rem;
  color: var(--coral);
}

.stats-loading {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  color: var(--text-2);
  padding: 2rem;
}

.stats-error {
  color: var(--red);
  font-size: 0.88rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: var(--red-dim);
  padding: 0.85rem 1rem;
  border-radius: var(--radius);
}

.spinner-sm {
  width: 14px;
  height: 14px;
  border: 2px solid var(--border);
  border-top-color: var(--amber);
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(4px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 840px) {
  .hero-grid {
    grid-template-columns: 1fr;
  }

  .side-widgets {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 560px) {
  .page-header,
  .section-head {
    grid-template-columns: 1fr;
  }

  .page-header {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }

  .section-head {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }

  .side-widgets {
    grid-template-columns: 1fr;
  }
}
</style>
