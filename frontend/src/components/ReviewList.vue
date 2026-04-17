<template>
  <div>
    <p v-if="loading" class="state-loading">Loading reviews…</p>
    <p v-else-if="error" class="state-error">{{ error }}</p>
    <p v-else-if="!reviews.length" class="state-empty">No reviews yet.</p>
    <ul v-else>
      <li v-for="review in reviews" :key="review.id">
        <template v-if="editingId === review.id">
          <input v-model="localForm.title" placeholder="Title" />
          <span v-if="editErrors.title" class="field-error">{{ editErrors.title[0] }}</span>
          <textarea v-model="localForm.content" placeholder="Content"></textarea>
          <span v-if="editErrors.content" class="field-error">{{ editErrors.content[0] }}</span>
          <input v-model.number="localForm.rating" type="number" min="1" max="5" placeholder="Rating (1-5)" />
          <span v-if="editErrors.rating" class="field-error">{{ editErrors.rating[0] }}</span>
          <p v-if="editError" class="error">{{ editError }}</p>
          <button @click="emit('save', review.id, { ...localForm })">Save</button>
          <button @click="emit('cancel-edit')">Cancel</button>
        </template>
        <template v-else>
          <strong>{{ review.title }}</strong>
          <span v-if="review.rating"> — {{ review.rating }}/5</span>
          <p>{{ review.content }}</p>
          <button @click="$emit('analyze', review.id)">Analyze</button>
          <button @click="$emit('edit', review)">Edit</button>
          <button @click="$emit('delete', review.id)">Delete</button>
        </template>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  reviews: { type: Array, required: true },
  loading: { type: Boolean, default: false },
  error: { type: String, default: null },
  editingId: { type: Number, default: null },
  editForm: { type: Object, default: () => ({ title: '', content: '', rating: null }) },
  editErrors: { type: Object, default: () => ({}) },
  editError: { type: String, default: null },
})

const emit = defineEmits(['analyze', 'edit', 'save', 'delete', 'cancel-edit'])

const localForm = reactive({ ...props.editForm })
watch(() => props.editForm, (val) => Object.assign(localForm, val), { immediate: true })
</script>

<style scoped>
.state-loading { color: #6b7280; }
.state-error   { color: #dc2626; }
.state-empty   { color: #9ca3af; font-size: 0.9rem; }
.error { color: red; }
.field-error { color: red; font-size: 0.85em; display: block; }
ul { list-style: none; padding: 0; }
li { margin-bottom: 1rem; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; }
input, textarea { display: block; width: 100%; margin-bottom: 0.5rem; }
button { margin-right: 0.5rem; }
</style>
