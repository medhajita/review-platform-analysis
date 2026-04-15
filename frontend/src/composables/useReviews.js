import { ref } from 'vue'
import api from '../axios'

export function useReviews() {
  const reviews = ref([])
  const loading = ref(false)
  const error = ref(null)

  async function fetchReviews() {
    loading.value = true
    error.value = null
    try {
      const { data } = await api.get('/reviews')
      reviews.value = data.data ?? data
    } catch (e) {
      error.value = e.response?.data?.message ?? 'Failed to load reviews'
    } finally {
      loading.value = false
    }
  }

  async function submitReview(payload) {
    const body = { ...payload }
    if (body.rating === undefined) delete body.rating
    const { data } = await api.post('/reviews', body)
    return data
  }

  async function fetchReview(id) {
    const { data } = await api.get(`/reviews/${id}`)
    return data
  }

  async function updateReview(id, payload) {
    const body = { ...payload }
    if (body.rating === undefined || body.rating === '' || body.rating === null) delete body.rating
    const { data } = await api.patch(`/reviews/${id}`, body)
    return data
  }

  async function deleteReview(id) {
    await api.delete(`/reviews/${id}`)
    reviews.value = reviews.value.filter(r => r.id !== id)
  }

  return { reviews, loading, error, fetchReviews, submitReview, fetchReview, updateReview, deleteReview }
}
