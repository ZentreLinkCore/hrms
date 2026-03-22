<template>
  <div class="spinner" :style="{ '--spinner-color': color, '--spinner-size': size }"></div>
</template>

<script setup>
defineProps({
  color: {
    type: String,
    default: '#22c55e' // green-500
  },
  size: {
    type: String,
    default: '22px'
  }
})
</script>

<style scoped>
.spinner {
  --d: var(--spinner-size, 22px);
  width: 4px;
  height: 4px;
  border-radius: 50%;
  color: var(--spinner-color, #22c55e);
  box-shadow: 
    calc(1*var(--d))      calc(0*var(--d))     0 0,
    calc(0.707*var(--d))  calc(0.707*var(--d)) 0 1px,
    calc(0*var(--d))      calc(1*var(--d))     0 2px,
    calc(-0.707*var(--d)) calc(0.707*var(--d)) 0 3px,
    calc(-1*var(--d))     calc(0*var(--d))     0 4px,
    calc(-0.707*var(--d)) calc(-0.707*var(--d))0 5px,
    calc(0*var(--d))      calc(-1*var(--d))    0 6px;
  animation: spin 1s infinite steps(8);
}

@keyframes spin {
  100% {transform: rotate(1turn)}
}
</style>