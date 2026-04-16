<template>
  <div>
    <h1>Dashboard</h1>
    <ReviewList
      :reviews="reviews"
      :loading="loading"
      :error="error"
      :editing-id="editingId"
      :edit-form="editForm"
      :edit-errors="editErrors"
      :edit-error="editError"
      @analyze="goAnalyze"
      @edit="startEdit"
      @save="saveEdit"
      @delete="remove"
      @cancel-edit="cancelEdit"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useReviews } from '../composables/useReviews'
import ReviewList from '../components/ReviewList.vue'

const router = useRouter()
const { reviews, loading, error, fetchReviews, updateReview, deleteReview } = useReviews()

function goAnalyze(id) {
  router.push(`/results/${id}`)
}

const editingId = ref(null)
const editForm = ref({ title: '', content: '', rating: null })
const editErrors = ref({})
const editError = ref(null)

onMounted(fetchReviews)

function startEdit(review) {
  editingId.value = review.id
  editForm.value = { title: review.title, content: review.content, rating: review.rating ?? null }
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
    const review = reviews.value.find(r => r.id === id)
    if (review) Object.assign(review, updated)
    editingId.value = null
  } catch (e) {
    const data = e.response?.data
    if (data?.errors) {
      editErrors.value = data.errors
    } else {
      editError.value = data?.message ?? 'Update failed'
    }
  }
}

async function remove(id) {
  if (!confirm('Delete this review?')) return
  await deleteReview(id)
}
</script>
