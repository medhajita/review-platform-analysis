<template>
  <div>
    <h1>Submit Review</h1>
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
