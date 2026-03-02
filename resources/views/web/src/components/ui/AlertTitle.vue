<script setup lang="ts">
import type { HTMLAttributes } from 'vue'
import { cn } from './utils'

const props = defineProps<{
  class?: HTMLAttributes['class']
}>()
</script>

<template>
  <h5 :class="cn('mb-1 font-medium tracking-tight leading-none', props.class)">
    <slot />
  </h5>
</template>
