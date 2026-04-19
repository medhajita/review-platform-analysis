<template>
  <form class="review-form" @submit.prevent="handleSubmit" novalidate>
    <div class="field">
      <label class="field-label">Title</label>
      <input class="inp" v-model="form.title" type="text" placeholder="A short headline" />
      <span v-if="fieldErrors.title" class="field-error">{{ fieldErrors.title[0] }}</span>
    </div>

    <div class="field">
      <label class="field-label">Content</label>
      <textarea class="inp inp--area" v-model="form.content" placeholder="Tell us what the reviewer said…"></textarea>
      <span v-if="fieldErrors.content" class="field-error">{{ fieldErrors.content[0] }}</span>
    </div>

    <div class="field field--rating">
      <label class="field-label">Rating</label>
      <div class="rating-stars" role="radiogroup">
        <button
          v-for="n in 5"
          :key="n"
          type="button"
          class="star"
          :class="{ 'star--active': form.rating && form.rating >= n }"
          :aria-label="`${n} star${n>1?'s':''}`"
          @click="form.rating = n"
        >★</button>
        <span class="rating-value" v-if="form.rating">{{ form.rating }}/5</span>
      </div>
      <span v-if="fieldErrors.rating" class="field-error">{{ fieldErrors.rating[0] }}</span>
    </div>

    <p v-if="error" class="feedback feedback--err">{{ error }}</p>
    <p v-if="success" class="feedback feedback--ok">Review submitted — redirecting…</p>

    <button class="btn-submit" type="submit" :disabled="loading">
      <span v-if="loading" class="spinner"></span>
      <span>{{ loading ? 'Submitting…' : 'Submit review' }}</span>
    </button>
  </form>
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
    if (data?.errors) fieldErrors.value = data.errors
    else error.value = data?.message ?? 'Submission failed'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.review-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-radius: var(--radius-xl);
  padding: 2rem;
  box-shadow: var(--shadow);
}

.field { display: flex; flex-direction: column; gap: 0.5rem; }

.field-label {
  font-family: var(--font-mono);
  font-size: 0.72rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--text-2);
}

.inp {
  background: var(--bg-2);
  border: 1px solid transparent;
  border-radius: var(--radius);
  padding: 0.75rem 1rem;
  color: var(--text-h);
  font-family: var(--font-mono);
  font-size: 0.92rem;
  outline: none;
  transition: border-color 0.15s, background 0.15s;
  width: 100%;
}
.inp::placeholder { color: var(--text-2); }
.inp:focus { border-color: var(--amber); background: var(--surface); }

.inp--area { min-height: 140px; resize: vertical; line-height: 1.6; font-family: var(--font-display); font-size: 1rem; }

.rating-stars {
  display: flex;
  align-items: center;
  gap: 0.2rem;
}
.star {
  background: none;
  border: none;
  font-size: 1.75rem;
  line-height: 1;
  color: var(--border);
  cursor: pointer;
  padding: 0.1rem 0.2rem;
  transition: color 0.15s, transform 0.15s;
}
.star:hover { transform: scale(1.1); }
.star--active { color: var(--coral); }
.rating-value {
  margin-left: 0.6rem;
  font-family: var(--font-display);
  font-style: italic;
  font-size: 0.95rem;
  color: var(--text-h);
}

.field-error {
  font-family: var(--font-mono);
  font-size: 0.78rem;
  color: var(--red);
}

.feedback {
  font-size: 0.85rem;
  padding: 0.6rem 0.85rem;
  border-radius: var(--radius);
}
.feedback--err { color: var(--red); background: var(--red-dim); }
.feedback--ok  { color: var(--green); background: var(--green-dim); }

.btn-submit {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.85rem 1.25rem;
  background: var(--text-h);
  color: var(--bg);
  font-family: var(--font-mono);
  font-size: 0.92rem;
  font-weight: 600;
  border: none;
  border-radius: 999px;
  cursor: pointer;
  transition: opacity 0.15s, transform 0.15s;
  align-self: flex-start;
}
.btn-submit:hover:not(:disabled) { opacity: 0.92; transform: translateY(-1px); }
.btn-submit:disabled { opacity: 0.5; cursor: not-allowed; }
.spinner {
  width: 14px; height: 14px;
  border: 2px solid rgba(255,255,255,0.25);
  border-top-color: var(--bg);
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>
