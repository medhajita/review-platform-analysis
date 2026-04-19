<template>
  <div class="review-list">
    <p v-if="loading" class="state-loading">Loading reviews...</p>
    <p v-else-if="error" class="state-error">{{ error }}</p>
    <p v-else-if="!reviews.length && emptyMessage" class="state-empty">
      {{ emptyMessage }}
    </p>
    <p v-else-if="!reviews.length" class="state-empty">
      Nothing here yet. <router-link to="/submit">Submit your first review -></router-link>
    </p>

    <ul v-else class="list">
      <li v-for="review in reviews" :key="review.id" class="review-item">
        <template v-if="editingId === review.id">
          <div class="edit-form">
            <input class="inp" v-model="localForm.title" placeholder="Title" />
            <span v-if="editErrors.title" class="field-error">{{ editErrors.title[0] }}</span>

            <textarea class="inp inp--area" v-model="localForm.content" placeholder="Content"></textarea>
            <span v-if="editErrors.content" class="field-error">{{ editErrors.content[0] }}</span>

            <input class="inp" v-model.number="localForm.rating" type="number" min="1" max="5" placeholder="Rating (1-5)" />
            <span v-if="editErrors.rating" class="field-error">{{ editErrors.rating[0] }}</span>

            <p v-if="editError" class="error">{{ editError }}</p>
            <div class="edit-actions">
              <button class="btn btn--primary" @click="emit('save', review.id, { ...localForm })">Save</button>
              <button class="btn btn--ghost" @click="emit('cancel-edit')">Cancel</button>
            </div>
          </div>
        </template>

        <template v-else>
          <div class="review-head">
            <div>
              <h3 class="review-title">{{ review.title }}</h3>
              <p class="review-meta">
                <span v-if="review.rating" class="meta-rating">* {{ review.rating }}/5</span>
                <span v-if="review.sentiment" class="meta-sentiment" :class="`meta-sentiment--${review.sentiment}`">
                  {{ review.sentiment }}
                </span>
                <span v-if="review.analyzed_at" class="meta-analyzed">analyzed</span>
              </p>
            </div>
            <div class="actions">
              <button class="icon-btn" title="Analyze" @click="emit('analyze', review.id)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="11" cy="11" r="7" />
                  <path d="m20 20-3-3" />
                </svg>
              </button>
              <button class="icon-btn" title="Edit" @click="emit('edit', review)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M12 20h9" />
                  <path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5Z" />
                </svg>
              </button>
              <button class="icon-btn icon-btn--danger" title="Delete" @click="emit('delete', review.id)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M6 6l1 14a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-14" />
                </svg>
              </button>
            </div>
          </div>
          <p class="review-content">{{ review.content }}</p>
        </template>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  reviews: { type: Array, required: true },
  loading: { type: Boolean, default: false },
  error: { type: String, default: null },
  editingId: { type: Number, default: null },
  editForm: { type: Object, default: () => ({ title: '', content: '', rating: null }) },
  editErrors: { type: Object, default: () => ({}) },
  editError: { type: String, default: null },
  emptyMessage: { type: String, default: null },
})

const emit = defineEmits(['analyze', 'edit', 'save', 'delete', 'cancel-edit'])

const localForm = reactive({ ...props.editForm })

watch(() => props.editForm, (val) => {
  Object.assign(localForm, val)
}, { immediate: true })
</script>

<style scoped>
.review-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.state-loading,
.state-error,
.state-empty {
  padding: 2.5rem 1.5rem;
  text-align: center;
  background: var(--surface);
  border: 1px dashed var(--border);
  border-radius: var(--radius-lg);
  color: var(--text-2);
  font-family: var(--font-mono);
  font-size: 0.9rem;
}

.state-error {
  color: var(--red);
}

.state-empty a {
  color: var(--amber);
  font-weight: 600;
}

.list {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  padding: 0;
}

.review-item {
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-radius: var(--radius-lg);
  padding: 1.25rem 1.5rem;
  transition: border-color 0.15s, box-shadow 0.15s, transform 0.15s;
  box-shadow: var(--shadow-sm);
}

.review-item:hover {
  border-color: var(--border);
  box-shadow: var(--shadow);
}

.review-head {
  display: flex;
  justify-content: space-between;
  gap: 1rem;
  align-items: flex-start;
}

.review-title {
  font-family: var(--font-display);
  font-size: 1.2rem;
  font-weight: 600;
  color: var(--text-h);
  letter-spacing: -0.015em;
  line-height: 1.3;
}

.review-meta {
  display: flex;
  align-items: center;
  gap: 0.55rem;
  margin-top: 0.35rem;
  font-family: var(--font-mono);
  font-size: 0.75rem;
  color: var(--text-2);
  flex-wrap: wrap;
}

.meta-rating {
  color: var(--coral);
  font-weight: 600;
}

.meta-sentiment {
  padding: 0.12rem 0.55rem;
  border-radius: 999px;
  font-size: 0.7rem;
  text-transform: capitalize;
  font-weight: 600;
}

.meta-sentiment--positive {
  background: var(--green-dim);
  color: var(--green);
}

.meta-sentiment--negative {
  background: var(--red-dim);
  color: var(--red);
}

.meta-sentiment--neutral {
  background: var(--amber-dim);
  color: var(--amber);
}

.meta-analyzed {
  font-style: italic;
  font-family: var(--font-display);
  color: var(--text-2);
}

.review-content {
  margin-top: 0.85rem;
  font-family: var(--font-display);
  font-size: 0.98rem;
  line-height: 1.6;
  color: var(--text);
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.actions {
  display: flex;
  gap: 0.3rem;
  flex-shrink: 0;
}

.icon-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 34px;
  height: 34px;
  background: transparent;
  border: 1px solid var(--border-soft);
  border-radius: 50%;
  color: var(--text-2);
  cursor: pointer;
  transition: color 0.15s, border-color 0.15s, background 0.15s;
}

.icon-btn:hover {
  color: var(--amber);
  border-color: var(--amber);
  background: var(--amber-dim);
}

.icon-btn--danger:hover {
  color: var(--red);
  border-color: var(--red);
  background: var(--red-dim);
}

.edit-form {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
}

.inp {
  background: var(--bg-2);
  border: 1px solid transparent;
  border-radius: var(--radius);
  padding: 0.65rem 0.85rem;
  color: var(--text-h);
  font-family: var(--font-mono);
  font-size: 0.9rem;
  outline: none;
  transition: border-color 0.15s, background 0.15s;
  width: 100%;
}

.inp:focus {
  border-color: var(--amber);
  background: var(--surface);
}

.inp--area {
  min-height: 100px;
  resize: vertical;
}

.field-error {
  font-size: 0.78rem;
  color: var(--red);
}

.error {
  color: var(--red);
  font-size: 0.85rem;
}

.edit-actions {
  display: flex;
  gap: 0.5rem;
  margin-top: 0.3rem;
}

.btn {
  font-family: var(--font-mono);
  font-size: 0.82rem;
  font-weight: 600;
  padding: 0.55rem 1.1rem;
  border-radius: 999px;
  cursor: pointer;
  border: 1px solid transparent;
  transition: opacity 0.15s, border-color 0.15s;
}

.btn--primary {
  background: var(--text-h);
  color: var(--bg);
}

.btn--primary:hover {
  opacity: 0.9;
}

.btn--ghost {
  background: transparent;
  color: var(--text);
  border-color: var(--border);
}

.btn--ghost:hover {
  border-color: var(--text-h);
  color: var(--text-h);
}
</style>
