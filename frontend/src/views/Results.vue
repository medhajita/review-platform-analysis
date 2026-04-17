<template>
  <div class="results-page">
    <h1>Analysis Results</h1>

    <p v-if="loading" class="status">Analyzing…</p>
    <p v-else-if="error" class="error">{{ error }}</p>

    <p v-else-if="!result" class="empty">No result found.</p>

    <div v-else-if="result" class="result-card">
      <p class="result-title">{{ result.title }}</p>

      <div class="row">
        <span class="label">Sentiment</span>
        <span class="badge" :class="sentimentClass">{{ result.sentiment }}</span>
      </div>

      <div class="row">
        <span class="label">Score</span>
        <div class="score-wrap">
          <div class="score-bar-track">
            <div class="score-bar-fill" :style="scoreBarStyle"></div>
          </div>
          <span class="score-value">{{ scoreLabel }}</span>
        </div>
      </div>

      <div class="row topics-row">
        <span class="label">Topics</span>
        <div class="topics">
          <span v-if="topics.length === 0" class="no-topics">—</span>
          <span v-for="t in topics" :key="t" class="topic-chip">{{ t }}</span>
        </div>
      </div>

      <p class="analyzed-at">Analyzed at {{ formattedDate }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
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

const sentimentClass = computed(() => {
  const map = { positive: 'badge-positive', negative: 'badge-negative', neutral: 'badge-neutral' }
  return map[result.value?.sentiment] ?? 'badge-neutral'
})

const topics = computed(() => result.value?.topics ?? [])

// score is -1..1, map to 0..100% for bar
const scoreBarStyle = computed(() => {
  const score = result.value?.sentiment_score ?? 0
  const pct = Math.round(((score + 1) / 2) * 100)
  const color = score >= 0.2 ? '#16a34a' : score <= -0.2 ? '#dc2626' : '#ca8a04'
  return { width: pct + '%', background: color }
})

const scoreLabel = computed(() => {
  const s = result.value?.sentiment_score ?? 0
  return (s >= 0 ? '+' : '') + s.toFixed(2)
})

const formattedDate = computed(() => {
  if (!result.value?.analyzed_at) return ''
  return new Date(result.value.analyzed_at).toLocaleString()
})
</script>

<style scoped>
.results-page {
  max-width: 560px;
  margin: 32px auto;
  padding: 0 16px;
}

h1 {
  font-size: 1.4rem;
  margin-bottom: 20px;
}

.status { color: #6b7280; }
.error  { color: #dc2626; }
.empty  { color: #9ca3af; font-size: 0.9rem; }

.result-card {
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 24px;
  background: #fff;
  box-shadow: 0 1px 4px rgba(0,0,0,0.06);
}

.result-title {
  font-size: 1rem;
  font-weight: 600;
  margin-bottom: 20px;
  color: #111827;
}

.row {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
}

.topics-row { align-items: flex-start; }

.label {
  width: 80px;
  font-size: 0.82rem;
  font-weight: 600;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.4px;
  flex-shrink: 0;
}

/* Sentiment badge */
.badge {
  display: inline-block;
  padding: 3px 12px;
  border-radius: 20px;
  font-size: 0.82rem;
  font-weight: 600;
  text-transform: capitalize;
}
.badge-positive { background: #dcfce7; color: #15803d; }
.badge-negative { background: #fee2e2; color: #b91c1c; }
.badge-neutral  { background: #f3f4f6; color: #374151; }

/* Score bar */
.score-wrap {
  display: flex;
  align-items: center;
  gap: 10px;
  flex: 1;
}

.score-bar-track {
  flex: 1;
  height: 8px;
  background: #e5e7eb;
  border-radius: 4px;
  overflow: hidden;
}

.score-bar-fill {
  height: 100%;
  border-radius: 4px;
  transition: width 0.4s ease;
}

.score-value {
  font-size: 0.85rem;
  font-weight: 600;
  font-variant-numeric: tabular-nums;
  min-width: 44px;
  color: #374151;
}

/* Topics chips */
.topics {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.topic-chip {
  background: #eff6ff;
  color: #1d4ed8;
  border: 1px solid #bfdbfe;
  border-radius: 16px;
  padding: 2px 10px;
  font-size: 0.78rem;
  font-weight: 500;
}

.no-topics { color: #9ca3af; font-size: 0.85rem; }

.analyzed-at {
  margin-top: 20px;
  font-size: 0.75rem;
  color: #9ca3af;
}
</style>
