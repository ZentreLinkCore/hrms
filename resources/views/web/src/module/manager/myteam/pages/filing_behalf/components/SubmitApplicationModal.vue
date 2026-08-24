<template>
  <ApplicationTypeSelectorModal
    :show="show"
    portal="manager"
    theme-color="red"
    :employees="employees"
    :selected-employee="selectedEmployee"
    :selected-date="selectedDate"
    @update:show="$emit('update:show', $event)"
    @update:selected-employee="$emit('update:selectedEmployee', $event)"
    @cancel="$emit('update:show', false)"
    @proceed="$emit('proceed', $event)"
  />
</template>

<script setup lang="ts">
import ApplicationTypeSelectorModal from '@/src/module/employee/timekeeping_applications/components/modals/ApplicationTypeSelectorModal.vue';
import type { EmployeeListItem, DateRange } from '../../../types/types.myteam';

defineProps<{
  show?: boolean;
  employees?: EmployeeListItem[];
  selectedEmployee?: EmployeeListItem | null;
  selectedDate?: DateRange;
}>();

defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'update:selectedEmployee', val: EmployeeListItem | null): void;
  (e: 'proceed', payload: any): void;
}>();
</script>
