<template>
  <button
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
import { onMounted } from 'vue'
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

onMounted(() => {
    const tooltipTriggerList = Array.from(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    )
    tooltipTriggerList.forEach(el => {
        new Tooltip(el, {
            trigger: 'hover'
        })
    })
})
</script>