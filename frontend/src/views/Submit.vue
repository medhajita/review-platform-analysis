<template>
  <div class="submit-page">
    <header class="page-header">
      <p class="label-xs eyebrow">◆ New entry</p>
      <h1 class="page-title">Drop a <em>review</em>.</h1>
      <p class="page-sub">The AI will sort sentiment, topics and score for you.</p>
    </header>
    <ReviewCreate @created="onCreated" />
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import ReviewCreate from '../components/ReviewCreate.vue'

const router = useRouter()
function onCreated(review) {
  router.push(`/results/${review.id}`)
}
</script>

<style scoped>
.submit-page {
  display: flex;
  flex-direction: column;
  gap: 2rem;
  max-width: 680px;
}
.page-header { display: flex; flex-direction: column; gap: 0.5rem; }
.eyebrow { color: var(--coral); }
.page-title {
  font-family: var(--font-display);
  font-size: clamp(2rem, 4vw, 2.8rem);
  font-weight: 500;
  letter-spacing: -0.03em;
  color: var(--text-h);
  line-height: 1.05;
}
.page-title em { font-style: italic; color: var(--amber); }
.page-sub { font-size: 0.95rem; color: var(--text); }
</style>
