<script setup lang="ts">
import { type HTMLAttributes, computed } from 'vue'
import { type AlertVariants, alertVariants } from './alert-variants'
import { cn } from './utils'

interface Props {
  variant?: AlertVariants['variant']
  class?: HTMLAttributes['class']
}

const props = withDefaults(defineProps<Props>(), {
  variant: 'default',
})
</script>

<template>
  <div :class="cn(alertVariants({ variant }), props.class)" role="alert">
    <slot />
  </div>
</template>
