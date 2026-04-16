<template>
  <div class="stat-widget" :class="colorClass">
    <div class="stat-icon" v-if="icon">{{ icon }}</div>
    <div class="stat-value">{{ displayValue }}</div>
    <div class="stat-label">{{ label }}</div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  value: { default: null },
  label: { type: String, required: true },
  icon: { type: String, default: null },
  color: { type: String, default: 'default' }, // default | positive | negative | neutral | info
  decimals: { type: Number, default: 0 },
})

const displayValue = computed(() => {
  if (props.value === null || props.value === undefined) return '—'
  if (typeof props.value === 'number' && props.decimals > 0) {
    return props.value.toFixed(props.decimals)
  }
  return props.value
})

const colorClass = computed(() => `stat-widget--${props.color}`)
</script>

<style scoped>
.stat-widget {
  background: #f5f5f5;
  border-radius: 10px;
  padding: 1.1rem 1.4rem;
  min-width: 110px;
  text-align: center;
  border: 1px solid #e8e8e8;
  flex: 1 1 110px;
}
.stat-widget--positive { background: #e8f9f0; border-color: #9de4c4; }
.stat-widget--negative { background: #fef2f2; border-color: #fca5a5; }
.stat-widget--neutral  { background: #fffbeb; border-color: #fcd34d; }
.stat-widget--info     { background: #eff6ff; border-color: #93c5fd; }

@media (prefers-color-scheme: dark) {
  .stat-widget             { background: #1e1e1c; border-color: #2e2e2b; }
  .stat-widget--positive   { background: #0e2820; border-color: #1d6645; }
  .stat-widget--negative   { background: #2d1212; border-color: #7f1d1d; }
  .stat-widget--neutral    { background: #2d2510; border-color: #92400e; }
  .stat-widget--info       { background: #0f1e35; border-color: #1d4ed8; }
}

.stat-icon  { font-size: 1.4rem; margin-bottom: 0.25rem; }
.stat-value { font-size: 1.8rem; font-weight: 700; line-height: 1.1; }
.stat-label { font-size: 0.75rem; color: #666; text-transform: capitalize; margin-top: 0.25rem; }
</style>
