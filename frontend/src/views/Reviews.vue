<template>
  <div class="reviews-page">
    <header class="page-header">
      <div>
        <p class="label-xs eyebrow">Full review workspace</p>
        <h1 class="page-title">
          Search, edit, and manage<br />
          <em>all your reviews</em>
        </h1>
        <p class="page-sub">
          This page is the full library: complete list, instant filtering, and the same CRUD
          actions without crowding the dashboard.
        </p>
      </div>
      <router-link to="/submit" class="submit-cta">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M12 5v14M5 12h14" />
        </svg>
        New review
      </router-link>
    </header>

    <section class="toolbar">
      <div class="toolbar-head">
        <div>
          <p class="label-xs toolbar-kicker">Review finder</p>
          <p class="toolbar-title">Search faster, manage cleaner.</p>
        </div>

        <div class="toolbar-meta">
          <div class="meta-pill">
            <span class="label-xs">Shown</span>
            <strong>{{ filteredReviews.length }}</strong>
          </div>
          <div class="meta-pill">
            <span class="label-xs">Loaded</span>
            <strong>{{ reviews.length }}</strong>
          </div>
        </div>
      </div>

      <div class="search-shell">
        <label class="label-xs search-label" for="review-search">Search reviews</label>
        <div class="search-input-wrap">
          <span class="search-badge" aria-hidden="true">
            <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="7" />
              <path d="m20 20-3-3" />
            </svg>
          </span>
          <input
            id="review-search"
            v-model="searchTerm"
            class="search-input"
            type="text"
            placeholder="Try delivery, support, positive, or a review title"
          />
          <button v-if="searchTerm" class="clear-btn" type="button" @click="searchTerm = ''">
            Reset
          </button>
        </div>
        <p class="search-hint">Search by title, content, sentiment, or detected topic.</p>
      </div>
    </section>

    <ReviewList
      :reviews="filteredReviews"
      :loading="loading"
      :error="error"
      :editing-id="editingId"
      :edit-form="editForm"
      :edit-errors="editErrors"
      :edit-error="editError"
      :empty-message="searchTerm ? 'No reviews match your search.' : null"
      @analyze="goAnalyze"
      @edit="startEdit"
      @save="saveEdit"
      @delete="remove"
      @cancel-edit="cancelEdit"
    />
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import ReviewList from '../components/ReviewList.vue'
import { useReviews } from '../composables/useReviews'

const router = useRouter()
const { reviews, loading, error, fetchAllReviews, updateReview, deleteReview } = useReviews()

const searchTerm = ref('')
const editingId = ref(null)
const editForm = ref({ title: '', content: '', rating: null })
const editErrors = ref({})
const editError = ref(null)

const filteredReviews = computed(() => {
  const query = searchTerm.value.trim().toLowerCase()
  if (!query) return reviews.value

  return reviews.value.filter((review) => {
    const title = String(review.title ?? '').toLowerCase()
    const content = String(review.content ?? '').toLowerCase()
    const sentiment = String(review.sentiment ?? '').toLowerCase()
    const topics = Array.isArray(review.topics) ? review.topics.join(' ').toLowerCase() : ''
    return title.includes(query) || content.includes(query) || sentiment.includes(query) || topics.includes(query)
  })
})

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
  } catch (e) {
    const data = e.response?.data
    if (data?.errors) editErrors.value = data.errors
    else editError.value = data?.message ?? 'Update failed'
  }
}

async function remove(id) {
  if (!confirm('Delete this review?')) return
  await deleteReview(id)
}

onMounted(() => {
  fetchAllReviews()
})
</script>

<style scoped>
.reviews-page {
  display: flex;
  flex-direction: column;
  gap: 1.75rem;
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
  font-size: clamp(2rem, 4.5vw, 3rem);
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
  max-width: 560px;
}

.submit-cta {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  font-family: var(--font-mono);
  font-size: 0.88rem;
  font-weight: 600;
  padding: 0.7rem 1.25rem;
  background: var(--text-h);
  color: var(--bg);
  border-radius: 999px;
  text-decoration: none;
  transition: opacity 0.15s, transform 0.15s;
  white-space: nowrap;
}

.submit-cta:hover {
  opacity: 0.92;
  transform: translateY(-1px);
}

.toolbar {
  display: flex;
  flex-direction: column;
  gap: 1.15rem;
  padding: 1.35rem;
  background: linear-gradient(135deg, var(--surface) 0%, var(--surface-2) 100%);
  border: 1px solid var(--border-soft);
  border-radius: calc(var(--radius-xl) + 4px);
  box-shadow: var(--shadow);
  position: relative;
  overflow: hidden;
}

.toolbar::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(
    90deg,
    var(--amber-dim) 0%,
    transparent 28%,
    transparent 72%,
    rgba(239, 108, 82, 0.08) 100%
  );
  pointer-events: none;
}

.toolbar-head {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: end;
  justify-content: space-between;
  gap: 1rem;
}

.toolbar-kicker {
  color: var(--amber);
  margin-bottom: 0.4rem;
}

.toolbar-title {
  font-family: var(--font-display);
  font-size: 1.45rem;
  line-height: 1.05;
  letter-spacing: -0.03em;
  color: var(--text-h);
}

.search-shell {
  position: relative;
  z-index: 1;
  display: flex;
  flex-direction: column;
  gap: 0.55rem;
}

.search-label {
  color: var(--text-2);
}

.search-input-wrap {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 0.45rem;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
}

.search-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 42px;
  height: 42px;
  border-radius: 14px;
  background: linear-gradient(145deg, var(--amber-dim) 0%, rgba(239, 108, 82, 0.08) 100%);
  color: var(--amber);
  flex-shrink: 0;
}

.search-icon {
  color: currentColor;
}

.search-input {
  width: 100%;
  border: none;
  background: transparent;
  color: var(--text-h);
  font-family: var(--font-mono);
  font-size: 0.95rem;
  outline: none;
  padding: 0.85rem 0 0.85rem 0.1rem;
}

.search-input::placeholder {
  color: var(--text-2);
}

.clear-btn {
  border: none;
  background: var(--text-h);
  color: var(--bg);
  font-family: var(--font-mono);
  font-size: 0.78rem;
  font-weight: 600;
  border-radius: 999px;
  padding: 0.7rem 1rem;
  cursor: pointer;
  transition: opacity 0.15s, transform 0.15s;
  flex-shrink: 0;
}

.clear-btn:hover {
  opacity: 0.9;
  transform: translateY(-1px);
}

.search-hint {
  font-size: 0.82rem;
  color: var(--text-2);
}

.toolbar-meta {
  display: flex;
  align-items: center;
  gap: 0.65rem;
  flex-wrap: wrap;
}

.meta-pill {
  display: inline-flex;
  align-items: baseline;
  gap: 0.45rem;
  padding: 0.45rem 0.7rem;
  border-radius: 999px;
  background: var(--bg);
  border: 1px solid var(--border);
  color: var(--text-2);
}

.meta-pill strong {
  font-family: var(--font-display);
  font-size: 1rem;
  color: var(--text-h);
  font-weight: 600;
}

@media (max-width: 760px) {
  .page-header,
  .toolbar-head {
    display: flex;
    flex-direction: column;
    align-items: stretch;
  }

  .toolbar-meta {
    justify-content: flex-start;
  }

  .search-input-wrap {
    flex-wrap: wrap;
  }

  .clear-btn {
    width: 100%;
  }
}
</style>
