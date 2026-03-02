<script setup lang="ts">
import { type HTMLAttributes, computed } from 'vue'
import {
  LabelRoot,
  type LabelRootEmits,
  type LabelRootProps,
} from 'radix-vue'
import { cn } from './utils'

const props = defineProps<LabelRootProps & { class?: HTMLAttributes['class'] }>()

const emits = defineEmits<LabelRootEmits>()

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props
  return delegated
})

const forwardedEmits = emits
</script>

<template>
  <LabelRoot
    v-bind="delegatedProps"
    :class="cn('text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70', props.class)"
    v-on="forwardedEmits"
  >
    <slot />
  </LabelRoot>
</template>
