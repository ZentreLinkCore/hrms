<template>
    <!-- Details View -->
    <OvertimeDetails
        v-if="appDetails"
        :is-loading="isLoading"
        :event-details="eventDetails"
        @back="$emit('update:show', false)"
        @cancel-application="$emit('cancel-application', 'ot')"
    />

    <!-- Form View -->
    <OvertimeForm
        v-else
        :is-loading="isLoading"
        :selected-date="selectedDate"
        @back="$emit('update:show', false)"
        @app-submitted="$emit('app-submitted', $event)"
        @recalculate-height="$emit('recalculate-height')"
    />
</template>

<script setup>
import { ref, computed, watch, nextTick, onMounted, onUnmounted } from 'vue';
import OvertimeDetails from './OvertimeDetails.vue';
import OvertimeForm from './OvertimeForm.vue';

// Constants
const COMPONENT_ID = 'overtime';

// Props
const props = defineProps({
    isLoading: { type: Boolean, default: false },
    tabTitle: { type: String, default: 'Overtime' },
    selectedDate: { type: Object, default: () => ({}) },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) }
});

// Emits
const emit = defineEmits([
    'app-submitted', 'update:show', 'cancel-application', 'recalculate-height'
]);

// Browser history management
const getCurrentView = () => props.newRequestForm ? 'form' : props.appDetails ? 'details' : 'list';
const pushHistoryState = (view) => history.pushState({ view, component: COMPONENT_ID }, '');
const handlePopState = (event) => {
    if (event.state?.component === COMPONENT_ID) emit('update:show', false);
};

// Watchers
watch([() => props.newRequestForm, () => props.appDetails], ([newForm, newDetails], [oldForm, oldDetails]) => {
    if ((newForm && !oldForm) || (newDetails && !oldDetails)) pushHistoryState(newForm ? 'form' : 'details');
});

// Lifecycle
onMounted(() => {
    pushHistoryState(getCurrentView());
    window.addEventListener('popstate', handlePopState);
    nextTick(() => emit('recalculate-height'));
});

onUnmounted(() => window.removeEventListener('popstate', handlePopState));
</script>
