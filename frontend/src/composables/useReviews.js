import { ref } from 'vue'
import api from '../axios'

export function useReviews() {
  const reviews = ref([])
  const loading = ref(false)
  const error = ref(null)
  const pagination = ref({
    currentPage: 1,
    lastPage: 1,
    perPage: null,
    total: null,
  })

  async function fetchReviews(page = 1) {
    loading.value = true
    error.value = null
    try {
      const { data } = await api.get('/reviews', { params: { page } })

      // Laravel paginator JSON shape: { current_page, data, last_page, per_page, total, ... }
      if (data && Array.isArray(data.data)) {
        reviews.value = data.data
        pagination.value = {
          currentPage: data.current_page ?? page,
          lastPage: data.last_page ?? 1,
          perPage: data.per_page ?? null,
          total: data.total ?? null,
        }
      } else if (Array.isArray(data)) {
        reviews.value = data
        pagination.value = {
          currentPage: 1,
          lastPage: 1,
          perPage: data.length,
          total: data.length,
        }
      } else {
        reviews.value = data?.data ?? []
        pagination.value = {
          currentPage: 1,
          lastPage: 1,
          perPage: reviews.value.length,
          total: reviews.value.length,
        }
      }
    } catch (e) {
      error.value = e.response?.data?.message ?? 'Failed to load reviews'
    } finally {
      loading.value = false
    }
  }

  async function fetchAllReviews() {
    loading.value = true
    error.value = null
    try {
      const firstPage = await api.get('/reviews', { params: { page: 1 } })
      const firstData = firstPage.data

      if (!firstData || !Array.isArray(firstData.data)) {
        reviews.value = Array.isArray(firstData) ? firstData : (firstData?.data ?? [])
        pagination.value = {
          currentPage: 1,
          lastPage: 1,
          perPage: reviews.value.length,
          total: reviews.value.length,
        }
        return
      }

      const allReviews = [...firstData.data]
      const lastPage = firstData.last_page ?? 1

      for (let page = 2; page <= lastPage; page += 1) {
        const { data } = await api.get('/reviews', { params: { page } })
        allReviews.push(...(data.data ?? []))
      }

      reviews.value = allReviews
      pagination.value = {
        currentPage: 1,
        lastPage,
        perPage: firstData.per_page ?? null,
        total: firstData.total ?? allReviews.length,
      }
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
    if (pagination.value.total != null) {
      pagination.value = { ...pagination.value, total: Math.max(0, pagination.value.total - 1) }
    }
  }

  return { reviews, pagination, loading, error, fetchReviews, fetchAllReviews, submitReview, fetchReview, updateReview, deleteReview }
}
