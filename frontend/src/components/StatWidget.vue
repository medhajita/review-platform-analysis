<template>
  <div class="stat-widget" :class="colorClass">
    <div class="stat-head">
      <span class="stat-icon" v-if="icon">{{ icon }}</span>
      <span class="stat-label">{{ label }}</span>
    </div>
    <div class="stat-value">{{ displayValue }}</div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  value: { default: null },
  label: { type: String, required: true },
  icon: { type: String, default: null },
  color: { type: String, default: 'default' },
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
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-radius: var(--radius-lg);
  padding: 1.1rem 1.25rem;
  min-width: 130px;
  flex: 1 1 130px;
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
  transition: transform 0.15s, box-shadow 0.15s;
  box-shadow: var(--shadow-sm);
}
.stat-widget:hover { transform: translateY(-2px); box-shadow: var(--shadow); }

.stat-head {
  display: flex;
  align-items: center;
  gap: 0.4rem;
}
.stat-icon { font-size: 0.95rem; opacity: 0.75; }
.stat-label {
  font-family: var(--font-mono);
  font-size: 0.7rem;
  font-weight: 600;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--text-2);
}

.stat-value {
  font-family: var(--font-display);
  font-size: 1.85rem;
  font-weight: 500;
  color: var(--text-h);
  line-height: 1.05;
  letter-spacing: -0.02em;
}

.stat-widget--positive { background: var(--green-dim); border-color: transparent; }
.stat-widget--positive .stat-value { color: var(--green); }
.stat-widget--negative { background: var(--red-dim); border-color: transparent; }
.stat-widget--negative .stat-value { color: var(--red); }
.stat-widget--neutral  { background: var(--amber-dim); border-color: transparent; }
.stat-widget--neutral  .stat-value { color: var(--amber); }
.stat-widget--info     { background: var(--blue-dim); border-color: transparent; }
.stat-widget--info     .stat-value { color: var(--blue); }
</style>
