<template>
  <drawer v-model:show="showGeneralInfoDrawer" :dialogClass="'modal-dialog-centered'">
    <template #header>
      <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h5 class="text-white mb-0 me-2">
                    <span class="fas fa-user-tag me-2 fs-9"></span>Select Employee
                </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">Choose an employee to view their timesheet details</p>
        </div>
    </template>
    <template #body></template>
  </drawer>
</template>

<script setup>
import { ref, computed } from 'vue'
import Drawer from '@/src/components/Drawer.vue'

const emit = defineEmits(['update:show']);

const props = defineProps({
    showGeneralInfo: {
        type: Boolean,
        default: false
    },
});

const showGeneralInfoDrawer = computed({
  get: () => props.showGeneralInfo,
  set: (value) => emit('update:show', value)
});
</script>
