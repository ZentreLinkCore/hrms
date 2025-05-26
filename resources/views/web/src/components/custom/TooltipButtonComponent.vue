<template>
  <button
    ref="buttonRef"
    :class="['btn', btnColor, 'btn-sm']"
    :title="tooltip"
    data-bs-toggle="tooltip"
    :type="type"
    @click="onClick"
  >
    <span :class="iconClass" data-fa-transform="shrink-3"></span>
    <span v-if="label" class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">
      {{ label }}
    </span>
  </button>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { Tooltip } from 'bootstrap'

const props = defineProps({
    tooltip: String,
    iconClass: String,
    label: String,
    type: {
        type: String,
        default: 'button',
    },
    onClick: Function,
    color: {
        type: String,
        default: 'btn-falcon-default',
    },
})

const btnColor = props.color
const buttonRef = ref(null)
let tooltipInstance = null

onMounted(() => {
    if (buttonRef.value) {
    tooltipInstance = new Tooltip(buttonRef.value, {
      trigger: 'hover',
    })
  }
})

watch(() => props.tooltip, (newVal) => {
  if (tooltipInstance) {
    tooltipInstance.dispose()
  }
  if (buttonRef.value) {
    buttonRef.value.setAttribute('title', newVal)
    tooltipInstance = new Tooltip(buttonRef.value, {
      trigger: 'hover',
    })
  }
})
</script>