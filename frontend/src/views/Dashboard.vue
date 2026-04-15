<template>
  <div>
    <h1>Dashboard</h1>
    <ReviewList
      :reviews="reviews"
      :loading="loading"
      :error="error"
      :editing-id="editingId"
      :edit-form="editForm"
      @edit="startEdit"
      @save="saveEdit"
      @delete="remove"
      @cancel-edit="editingId = null"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useReviews } from '../composables/useReviews'
import ReviewList from '../components/ReviewList.vue'

const { reviews, loading, error, fetchReviews, updateReview, deleteReview } = useReviews()

const editingId = ref(null)
const editForm = ref({ title: '', content: '', rating: null })

onMounted(fetchReviews)

function startEdit(review) {
  editingId.value = review.id
  editForm.value = { title: review.title, content: review.content, rating: review.rating ?? null }
}

async function saveEdit(id, form) {
  const updated = await updateReview(id, form)
  const review = reviews.value.find(r => r.id === id)
  if (review) Object.assign(review, updated)
  editingId.value = null
}

async function remove(id) {
  if (!confirm('Delete this review?')) return
  await deleteReview(id)
}
</script>
