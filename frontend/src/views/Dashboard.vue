<template>
  <div>
    <h1>Dashboard</h1>
    <p v-if="loading">Loading...</p>
    <p v-else-if="error" style="color:red">{{ error }}</p>
    <ul v-else-if="reviews.length">
      <li v-for="review in reviews" :key="review.id">
        <strong>{{ review.title }}</strong>
        <span v-if="review.rating"> — {{ review.rating }}/5</span>
        <p>{{ review.content }}</p>
        <button @click="remove(review.id)">Delete</button>
      </li>
    </ul>
    <p v-else>No reviews yet.</p>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useReviews } from '../composables/useReviews'

const { reviews, loading, error, fetchReviews, deleteReview } = useReviews()

onMounted(fetchReviews)

async function remove(id) {
  if (!confirm('Delete this review?')) return
  await deleteReview(id)
}
</script>
