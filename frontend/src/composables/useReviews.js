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
    if (!body.rating) delete body.rating
    const { data } = await api.post('/reviews', body)
    return data
  }

  return { reviews, loading, error, fetchReviews, submitReview }
}
