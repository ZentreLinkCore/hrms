<template>
    <AttendanceAdjustmentDetails
        v-if="appDetails"
        :is-loading="isLoading"
        :event-details="eventDetails"
        @back="$emit('update:show', false)"
        @cancel-application="$emit('cancel-application', 'aa')"
    />
    <AttendanceAdjustmentForm
        v-else
        :is-loading="isLoading"
        :selected-date="selectedDate"
        @back="$emit('update:show', false)"
        @app-submitted="$emit('app-submitted', $event)"
        @recalculate-height="$emit('recalculate-height')"
    />
</template>

<script setup>
import AttendanceAdjustmentDetails from './AttendanceAdjustmentDetails.vue';
import AttendanceAdjustmentForm from './AttendanceAdjustmentForm.vue';

defineProps({
    isLoading: { type: Boolean, default: false },
    selectedDate: { type: Object, default: () => ({}) },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) }
});

defineEmits(['update:show', 'app-submitted', 'cancel-application', 'recalculate-height']);
</script>
