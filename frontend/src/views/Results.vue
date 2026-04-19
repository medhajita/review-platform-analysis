<template>
  <div class="results-page">

    <div v-if="loading" class="loading-state">
      <div class="pulse-ring"></div>
      <div>
        <p class="label-xs" style="color: var(--amber)">Running analysis…</p>
        <p class="loading-sub">Processing review content</p>
      </div>
    </div>

    <div v-else-if="error" class="error-state">
      <span class="err-icon">!</span>
      <div>
        <p class="label-xs" style="color:var(--red); margin-bottom:0.25rem">Analysis failed</p>
        <p>{{ error }}</p>
      </div>
    </div>

    <div v-else-if="!result" class="empty-state">
      <span class="label-xs">No result found for this review.</span>
    </div>

    <div v-else class="result-wrap">
      <header class="result-header">
        <div>
          <p class="label-xs" style="color: var(--coral); margin-bottom: 0.5rem">◆ Analysis result</p>
          <h1 class="result-title">{{ result.title }}</h1>
        </div>
        <router-link to="/dashboard" class="back-link">← Back</router-link>
      </header>

      <div class="result-grid">

        <div class="result-card result-card--wide">
          <p class="card-label">Sentiment & score</p>
          <div class="sentiment-row">
            <div class="sentiment-badge" :class="`sentiment-badge--${result.sentiment}`">
              <span class="sentiment-dot"></span>
              {{ result.sentiment }}
            </div>
            <div class="score-block">
              <div class="score-track">
                <div class="score-fill" :style="scoreBarStyle"></div>
              </div>
              <div class="score-labels">
                <span class="label-xs">negative</span>
                <span class="score-num">{{ scoreLabel }}</span>
                <span class="label-xs">positive</span>
              </div>
            </div>
          </div>
        </div>

        <div class="result-card">
          <p class="card-label">Topics detected</p>
          <div v-if="topics.length" class="topics-grid">
            <span v-for="t in topics" :key="t" class="topic-pill">{{ t }}</span>
          </div>
          <span v-else class="no-data label-xs">No topics extracted</span>
        </div>

        <div class="result-card result-card--meta">
          <p class="card-label">Metadata</p>
          <div class="meta-row">
            <span class="label-xs">Analyzed at</span>
            <span class="meta-value">{{ formattedDate }}</span>
          </div>
          <div class="meta-row" v-if="result.score != null">
            <span class="label-xs">Score</span>
            <span class="meta-value">{{ result.score }}</span>
          </div>
          <div class="meta-row" v-if="result.sentiment_score != null">
            <span class="label-xs">Sentiment score</span>
            <span class="meta-value">{{ result.sentiment_score?.toFixed(3) }}</span>
          </div>
        </div>

      </div>

      <div class="content-preview" v-if="result.content">
        <p class="card-label">Review content</p>
        <p class="content-text">"{{ result.content }}"</p>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../axios'

const route  = useRoute()
const result = ref(null)
const loading= ref(true)
const error  = ref(null)

onMounted(async () => {
  const id = Number(route.params.id)
  if (!id) {
    error.value = 'Missing review id'
    loading.value = false
    return
  }
  try {
    const { data: review } = await api.get(`/reviews/${id}`)
    if (!review.analyzed_at) {
      const { data: analysis } = await api.post('/analyze', { review_id: id })
      result.value = { ...review, ...analysis }
    } else {
      result.value = review
    }
  } catch (e) {
    error.value = e.response?.data?.message ?? 'Analysis failed'
  } finally {
    loading.value = false
  }
})

const topics = computed(() => result.value?.topics ?? [])

const scorePct = computed(() => {
  const v = result.value?.score
  if (typeof v === 'number') return Math.max(0, Math.min(100, Math.round(v)))
  const s = result.value?.sentiment_score ?? 0
  return Math.max(0, Math.min(100, Math.round(((s + 1) / 2) * 100)))
})

const scoreBarStyle = computed(() => ({
  width: scorePct.value + '%',
  background: 'linear-gradient(90deg, var(--amber), var(--coral))'
}))

const scoreLabel = computed(() => `${scorePct.value}/100`)

const formattedDate = computed(() => {
  if (!result.value?.analyzed_at) return '—'
  return new Date(result.value.analyzed_at).toLocaleString()
})
</script>

<style scoped>
.results-page {
  max-width: 820px;
  margin: 0 auto;
  padding-top: 0.5rem;
}

.loading-state, .error-state, .empty-state {
  display: flex;
  align-items: center;
  gap: 1.25rem;
  padding: 4rem 2rem;
  background: var(--surface);
  border: 1px dashed var(--border);
  border-radius: var(--radius-xl);
  color: var(--text-2);
}
.loading-sub { font-size: 0.85rem; color: var(--text-2); margin-top: 0.2rem; }

.pulse-ring {
  width: 38px; height: 38px; flex-shrink: 0;
  border: 2px solid var(--border);
  border-top-color: var(--amber);
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

.err-icon {
  font-family: var(--font-display);
  font-size: 1.4rem;
  color: var(--red);
  width: 38px; height: 38px;
  display: flex; align-items: center; justify-content: center;
  background: var(--red-dim);
  border-radius: 50%;
  flex-shrink: 0;
  font-weight: 700;
}
@keyframes spin { to { transform: rotate(360deg); } }

.result-wrap { display: flex; flex-direction: column; gap: 1.5rem; }

.result-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1rem;
  padding-bottom: 1rem;
  border-bottom: 1px dashed var(--border);
}

.result-title {
  font-family: var(--font-display);
  font-size: clamp(1.6rem, 3.5vw, 2.4rem);
  font-weight: 500;
  letter-spacing: -0.03em;
  color: var(--text-h);
  line-height: 1.15;
}

.back-link {
  font-family: var(--font-mono);
  font-size: 0.85rem;
  color: var(--text-2);
  text-decoration: none;
  white-space: nowrap;
  padding: 0.45rem 1rem;
  border: 1px solid var(--border);
  border-radius: 999px;
  transition: all 0.15s;
}
.back-link:hover { color: var(--text-h); border-color: var(--text-h); }

.result-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.result-card {
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 0.9rem;
  animation: fadeUp 0.4s ease both;
  box-shadow: var(--shadow-sm);
}
.result-card--wide { grid-column: 1 / -1; }

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(8px); }
  to   { opacity: 1; transform: translateY(0); }
}

.card-label {
  font-family: var(--font-display);
  font-style: italic;
  font-size: 1rem;
  font-weight: 500;
  color: var(--text-h);
}

.sentiment-row {
  display: flex;
  align-items: center;
  gap: 1.5rem;
  flex-wrap: wrap;
}

.sentiment-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-family: var(--font-mono);
  font-size: 0.88rem;
  font-weight: 600;
  padding: 0.5rem 1rem;
  border-radius: 999px;
  text-transform: capitalize;
  flex-shrink: 0;
}
.sentiment-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  background: currentColor;
}
.sentiment-badge--positive { background: var(--green-dim); color: var(--green); }
.sentiment-badge--negative { background: var(--red-dim); color: var(--red); }
.sentiment-badge--neutral  { background: var(--amber-dim); color: var(--amber); }

.score-block { flex: 1; min-width: 220px; }
.score-track {
  position: relative;
  height: 8px;
  background: var(--bg-2);
  border-radius: 4px;
  overflow: hidden;
  margin-bottom: 0.5rem;
}
.score-fill {
  height: 100%;
  border-radius: 4px;
  transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}
.score-labels {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 0.7rem;
  color: var(--text-2);
}
.score-num {
  font-family: var(--font-display);
  font-style: italic;
  font-size: 1rem;
  font-weight: 600;
  color: var(--text-h);
}

.topics-grid { display: flex; flex-wrap: wrap; gap: 0.4rem; }
.topic-pill {
  font-family: var(--font-mono);
  font-size: 0.78rem;
  background: var(--bg-2);
  border-radius: 999px;
  padding: 0.3rem 0.75rem;
  color: var(--text-h);
  transition: background 0.15s, color 0.15s;
}
.topic-pill:hover { background: var(--amber-dim); color: var(--amber); }
.no-data { color: var(--text-2); }

.meta-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.55rem 0;
  border-bottom: 1px dashed var(--border-soft);
}
.meta-row:last-child { border-bottom: none; }
.meta-value {
  font-family: var(--font-mono);
  font-size: 0.85rem;
  color: var(--text-h);
  font-weight: 600;
}

.content-preview {
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-left: 3px solid var(--coral);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  box-shadow: var(--shadow-sm);
}
.content-text {
  font-family: var(--font-display);
  font-style: italic;
  font-size: 1.05rem;
  color: var(--text-h);
  line-height: 1.7;
}

@media (max-width: 600px) {
  .result-grid { grid-template-columns: 1fr; }
  .result-card--wide { grid-column: 1; }
}
</style>
