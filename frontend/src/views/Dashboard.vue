<template>
  <div>
    <h1>Dashboard</h1>
    <p v-if="loading">Loading...</p>
    <p v-else-if="error" style="color:red">{{ error }}</p>
    <ul v-else-if="reviews.length">
      <li v-for="review in reviews" :key="review.id">
        <template v-if="editingId === review.id">
          <input v-model="editForm.title" placeholder="Title" />
          <textarea v-model="editForm.content" placeholder="Content"></textarea>
          <input v-model.number="editForm.rating" type="number" min="1" max="5" placeholder="Rating (1-5)" />
          <button @click="saveEdit(review.id)">Save</button>
          <button @click="editingId = null">Cancel</button>
        </template>
        <template v-else>
          <strong>{{ review.title }}</strong>
          <span v-if="review.rating"> — {{ review.rating }}/5</span>
          <p>{{ review.content }}</p>
          <button @click="startEdit(review)">Edit</button>
          <button @click="remove(review.id)">Delete</button>
        </template>
      </li>
    </ul>
    <p v-else>No reviews yet.</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useReviews } from '../composables/useReviews'

const { reviews, loading, error, fetchReviews, updateReview, deleteReview } = useReviews()

const editingId = ref(null)
const editForm = ref({ title: '', content: '', rating: null })

onMounted(fetchReviews)

function startEdit(review) {
  editingId.value = review.id
  editForm.value = { title: review.title, content: review.content, rating: review.rating ?? null }
}

async function saveEdit(id) {
  const updated = await updateReview(id, editForm.value)
  const review = reviews.value.find(r => r.id === id)
  if (review) Object.assign(review, updated)
  editingId.value = null
}

async function remove(id) {
  if (!confirm('Delete this review?')) return
  await deleteReview(id)
}
</script>
