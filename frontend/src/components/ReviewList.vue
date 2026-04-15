<template>
  <div>
    <p v-if="loading">Loading reviews...</p>
    <p v-else-if="error" class="error">{{ error }}</p>
    <p v-else-if="!reviews.length">No reviews yet.</p>
    <ul v-else>
      <li v-for="review in reviews" :key="review.id">
        <template v-if="editingId === review.id">
          <input v-model="editForm.title" placeholder="Title" />
          <textarea v-model="editForm.content" placeholder="Content"></textarea>
          <input v-model.number="editForm.rating" type="number" min="1" max="5" placeholder="Rating (1-5)" />
          <button @click="$emit('save', review.id, { ...editForm })">Save</button>
          <button @click="$emit('cancel-edit')">Cancel</button>
        </template>
        <template v-else>
          <strong>{{ review.title }}</strong>
          <span v-if="review.rating"> — {{ review.rating }}/5</span>
          <p>{{ review.content }}</p>
          <button @click="$emit('edit', review)">Edit</button>
          <button @click="$emit('delete', review.id)">Delete</button>
        </template>
      </li>
    </ul>
  </div>
</template>

<script setup>
defineProps({
  reviews: { type: Array, required: true },
  loading: { type: Boolean, default: false },
  error: { type: String, default: null },
  editingId: { type: [Number, null], default: null },
  editForm: { type: Object, default: () => ({ title: '', content: '', rating: null }) },
})

defineEmits(['edit', 'save', 'delete', 'cancel-edit'])
</script>

<style scoped>
.error { color: red; }
ul { list-style: none; padding: 0; }
li { margin-bottom: 1rem; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; }
input, textarea { display: block; width: 100%; margin-bottom: 0.5rem; }
button { margin-right: 0.5rem; }
</style>
