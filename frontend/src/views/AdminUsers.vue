<template>
  <div class="admin-page">
    <header class="page-header">
      <div>
        <p class="label-xs eyebrow">Admin workspace</p>
        <h1 class="page-title">
          Monitor users and<br />
          <em>their review activity</em>
        </h1>
        <p class="page-sub">
          A single admin page to inspect who is using the platform, how many reviews they submitted,
          and how active the analysis workflow is for each account.
        </p>
      </div>
    </header>

    <div v-if="loading" class="state-box">
      <div class="spinner-sm"></div>
      <span class="label-xs">Loading admin metrics...</span>
    </div>

    <div v-else-if="error" class="state-box state-box--error">
      <span>!</span>
      <span>{{ error }}</span>
    </div>

    <template v-else>
      <section class="summary-grid">
        <article class="summary-card summary-card--hero">
          <p class="label-xs">Users on platform</p>
          <p class="summary-value">{{ summary.total_users ?? 0 }}</p>
          <p class="summary-copy">
            <em>{{ summary.admin_users ?? 0 }}</em> admin,
            <em>{{ summary.regular_users ?? 0 }}</em> regular users
          </p>
        </article>

        <article class="summary-card">
          <p class="label-xs">Total reviews</p>
          <p class="summary-value summary-value--small">{{ summary.total_reviews ?? 0 }}</p>
        </article>

        <article class="summary-card">
          <p class="label-xs">Analyzed reviews</p>
          <p class="summary-value summary-value--small">{{ summary.analyzed_reviews ?? 0 }}</p>
        </article>
      </section>

      <section class="toolbar">
        <div class="search-shell">
          <label class="label-xs search-label" for="admin-user-search">Search users</label>
          <div class="search-input-wrap">
            <span class="search-badge" aria-hidden="true">
              <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-3-3" />
              </svg>
            </span>
            <input
              id="admin-user-search"
              v-model="searchTerm"
              class="search-input"
              type="text"
              placeholder="Search by user name, email, or role"
            />
            <button v-if="searchTerm" class="clear-btn" type="button" @click="searchTerm = ''">
              Reset
            </button>
          </div>
        </div>

        <div class="toolbar-meta">
          <span class="label-xs">{{ filteredUsers.length }} shown</span>
          <span class="toolbar-divider"></span>
          <span class="label-xs">{{ users.length }} loaded</span>
        </div>
      </section>

      <section class="users-grid">
        <article v-for="user in filteredUsers" :key="user.id" class="user-card">
          <div class="user-head">
            <div>
              <p class="user-name">{{ user.name }}</p>
              <p class="user-email">{{ user.email }}</p>
            </div>
            <span class="role-pill" :class="`role-pill--${user.role}`">{{ user.role }}</span>
          </div>

          <div class="stats-grid">
            <div class="stat-block">
              <span class="label-xs">Reviews</span>
              <strong>{{ user.stats.total_reviews }}</strong>
            </div>
            <div class="stat-block">
              <span class="label-xs">Analyzed</span>
              <strong>{{ user.stats.analyzed_reviews }}</strong>
            </div>
            <div class="stat-block">
              <span class="label-xs">Avg score</span>
              <strong>{{ formatNumber(user.stats.avg_score, 1) }}</strong>
            </div>
            <div class="stat-block">
              <span class="label-xs">Avg rating</span>
              <strong>{{ formatNumber(user.stats.avg_rating, 1) }}</strong>
            </div>
          </div>

          <div class="sentiment-row">
            <span class="sentiment-chip sentiment-chip--positive">Positive {{ user.stats.positive_reviews }}</span>
            <span class="sentiment-chip sentiment-chip--neutral">Neutral {{ user.stats.neutral_reviews }}</span>
            <span class="sentiment-chip sentiment-chip--negative">Negative {{ user.stats.negative_reviews }}</span>
          </div>

          <div class="card-footer">
            <span class="label-xs">Joined {{ formatDate(user.created_at) }}</span>
            <span class="label-xs">
              Last review {{ user.stats.last_review_at ? formatDate(user.stats.last_review_at) : 'none' }}
            </span>
          </div>
        </article>

        <div v-if="!filteredUsers.length" class="empty-box">
          <span class="label-xs">No users match your search.</span>
        </div>
      </section>
    </template>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import api from '../axios'

const loading = ref(true)
const error = ref(null)
const summary = ref({})
const users = ref([])
const searchTerm = ref('')

const filteredUsers = computed(() => {
  const query = searchTerm.value.trim().toLowerCase()
  if (!query) return users.value

  return users.value.filter((user) => {
    return [user.name, user.email, user.role]
      .filter(Boolean)
      .some((value) => String(value).toLowerCase().includes(query))
  })
})

function formatNumber(value, decimals = 0) {
  if (value === null || value === undefined) return '-'
  return Number(value).toFixed(decimals)
}

function formatDate(value) {
  if (!value) return '-'
  return new Date(value).toLocaleDateString()
}

async function fetchAdminUsers() {
  loading.value = true
  error.value = null
  try {
    const { data } = await api.get('/admin/users')
    summary.value = data.summary ?? {}
    users.value = data.users ?? []
  } catch (e) {
    if (e.response?.status === 403) {
      error.value = 'This page is reserved for admin accounts.'
    } else {
      error.value = e.response?.data?.message ?? 'Failed to load admin data.'
    }
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchAdminUsers()
})
</script>

<style scoped>
.admin-page {
  display: flex;
  flex-direction: column;
  gap: 1.75rem;
  padding-top: 0.5rem;
}

.page-header {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px dashed var(--border);
}

.eyebrow {
  color: var(--coral);
}

.page-title {
  font-family: var(--font-display);
  font-size: clamp(2rem, 4.6vw, 3rem);
  line-height: 1.05;
  letter-spacing: -0.03em;
  color: var(--text-h);
}

.page-title em {
  font-style: italic;
  color: var(--amber);
}

.page-sub {
  max-width: 700px;
  font-size: 0.96rem;
  color: var(--text);
}

.state-box,
.empty-box {
  display: flex;
  align-items: center;
  gap: 0.65rem;
  padding: 1rem 1.1rem;
  border-radius: var(--radius-lg);
  border: 1px dashed var(--border);
  background: var(--surface);
  color: var(--text-2);
}

.state-box--error {
  color: var(--red);
  background: var(--red-dim);
  border-style: solid;
}

.summary-grid {
  display: grid;
  grid-template-columns: 1.35fr 1fr 1fr;
  gap: 1rem;
}

.summary-card {
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-radius: var(--radius-xl);
  padding: 1.35rem;
  box-shadow: var(--shadow-sm);
}

.summary-card--hero {
  background: linear-gradient(145deg, var(--amber) 0%, #0a6349 100%);
  color: #f4faf7;
  box-shadow: var(--shadow-lg);
}

.summary-card--hero .label-xs {
  color: rgba(255, 255, 255, 0.7);
}

.summary-card--hero .summary-copy em {
  color: #ffdacc;
}

.summary-value {
  font-family: var(--font-display);
  font-size: clamp(3rem, 6vw, 4.5rem);
  line-height: 1;
  color: inherit;
}

.summary-value--small {
  font-size: 2.4rem;
  color: var(--text-h);
}

.summary-copy {
  margin-top: 0.4rem;
  font-size: 0.88rem;
  color: inherit;
}

.summary-copy em {
  font-style: italic;
  color: var(--amber);
}

.toolbar {
  display: flex;
  justify-content: space-between;
  gap: 1rem;
  align-items: end;
  padding: 1.15rem 1.2rem;
  border-radius: var(--radius-xl);
  border: 1px solid var(--border-soft);
  background: linear-gradient(135deg, var(--surface) 0%, var(--surface-2) 100%);
  box-shadow: var(--shadow-sm);
}

.search-shell {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  flex: 1;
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
  border-radius: 18px;
  padding: 0.4rem;
}

.search-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 12px;
  background: var(--amber-dim);
  color: var(--amber);
  flex-shrink: 0;
}

.search-input {
  width: 100%;
  border: none;
  background: transparent;
  color: var(--text-h);
  font-family: var(--font-mono);
  font-size: 0.94rem;
  outline: none;
  padding: 0.8rem 0 0.8rem 0.1rem;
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
}

.clear-btn:hover {
  opacity: 0.92;
  transform: translateY(-1px);
}

.toolbar-meta {
  display: inline-flex;
  align-items: center;
  gap: 0.55rem;
  color: var(--text-2);
  white-space: nowrap;
}

.toolbar-divider {
  width: 1px;
  height: 14px;
  background: var(--border);
}

.users-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1rem;
}

.user-card {
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-radius: var(--radius-xl);
  padding: 1.3rem;
  box-shadow: var(--shadow-sm);
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.user-head {
  display: flex;
  justify-content: space-between;
  align-items: start;
  gap: 1rem;
}

.user-name {
  font-family: var(--font-display);
  font-size: 1.45rem;
  line-height: 1.05;
  color: var(--text-h);
}

.user-email {
  color: var(--text-2);
  font-size: 0.88rem;
  margin-top: 0.3rem;
}

.role-pill {
  padding: 0.25rem 0.7rem;
  border-radius: 999px;
  font-family: var(--font-mono);
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
}

.role-pill--admin {
  background: var(--amber-dim);
  color: var(--amber);
}

.role-pill--user {
  background: var(--bg-2);
  color: var(--text);
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 0.65rem;
}

.stat-block {
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 0.7rem;
  display: flex;
  flex-direction: column;
  gap: 0.2rem;
}

.stat-block strong {
  font-family: var(--font-display);
  font-size: 1.15rem;
  color: var(--text-h);
}

.sentiment-row {
  display: flex;
  flex-wrap: wrap;
  gap: 0.45rem;
}

.sentiment-chip {
  display: inline-flex;
  align-items: center;
  padding: 0.32rem 0.7rem;
  border-radius: 999px;
  font-family: var(--font-mono);
  font-size: 0.76rem;
  font-weight: 600;
}

.sentiment-chip--positive {
  background: var(--green-dim);
  color: var(--green);
}

.sentiment-chip--neutral {
  background: var(--amber-dim);
  color: var(--amber);
}

.sentiment-chip--negative {
  background: var(--red-dim);
  color: var(--red);
}

.card-footer {
  display: flex;
  justify-content: space-between;
  gap: 0.8rem;
  padding-top: 0.2rem;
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

@media (max-width: 960px) {
  .summary-grid,
  .users-grid {
    grid-template-columns: 1fr;
  }

  .stats-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 760px) {
  .toolbar,
  .card-footer,
  .user-head {
    flex-direction: column;
    align-items: stretch;
  }

  .toolbar-meta {
    white-space: normal;
  }

  .search-input-wrap {
    flex-wrap: wrap;
  }

  .clear-btn {
    width: 100%;
  }

  .stats-grid {
    grid-template-columns: 1fr;
  }
}
</style>
