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
import { watch, onMounted, onUnmounted } from 'vue';
import AttendanceAdjustmentDetails from './AttendanceAdjustmentDetails.vue';
import AttendanceAdjustmentForm from './AttendanceAdjustmentForm.vue';

const COMPONENT_ID = 'attendance-adjustment';

const props = defineProps({
    isLoading: { type: Boolean, default: false },
    selectedDate: { type: Object, default: () => ({}) },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) }
});

const emit = defineEmits(['update:show', 'app-submitted', 'cancel-application', 'recalculate-height']);

// Browser history management
const pushHistoryState = () => history.pushState({ component: COMPONENT_ID }, '');
const handlePopState = (event) => {
    if (event.state?.component === COMPONENT_ID) emit('update:show', false);
};
    
watch([() => props.newRequestForm, () => props.appDetails], ([newForm, newDetails], [oldForm, oldDetails]) => {
    if ((newForm && !oldForm) || (newDetails && !oldDetails)) pushHistoryState();
});

onMounted(() => {
    pushHistoryState();
    window.addEventListener('popstate', handlePopState);
});

onUnmounted(() => window.removeEventListener('popstate', handlePopState));
</script>
