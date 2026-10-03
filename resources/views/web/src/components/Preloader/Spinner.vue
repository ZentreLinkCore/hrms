<template>
  <!-- A <span> (display: block) so it is also valid inside a <button>. -->
  <span class="spinner" :style="{ '--color': color, '--size': size }"></span>
</template>

<script setup>
defineProps({
  color: {
    type: String,
    default: '#22c55e'
  },
  size: {
    type: String,
    default: '36px'
  }
})
</script>

<style scoped>
.spinner {
  display: block;
  width: var(--size);
  height: var(--size);
  border-radius: 50%;
  border: 3px solid color-mix(in srgb, var(--color) 20%, transparent);
  border-top-color: var(--color);
  border-right-color: var(--color);
  animation: spin 0.75s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
</style>