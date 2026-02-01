<template>
    <!-- View Transition Loading Overlay -->
    <div v-if="isLoading" class="view-transition-overlay">
        <div class="view-transition-loader">
            <div class="view-transition-spinner"></div>
            <span>Loading {{ tabTitle }}...</span>
        </div>
    </div>

    <!-- Details View -->
    <OfficialBusinessTripDetails
        v-else-if="appDetails"
        :is-loading="isLoading"
        :event-details="eventDetails"
        @back="$emit('update:show', false)"
        @cancel-application="$emit('cancel-application', 'obt')"
    />

    <!-- New Request Form -->
    <OfficialBusinessTripForm
        v-else
        :is-loading="isLoading"
        :selected-date="selectedDate"
        @back="$emit('update:show', false)"
        @submit="$emit('app-submitted', $event)"
    />
</template>

<script setup>
import OfficialBusinessTripDetails from './OfficialBusinessTripDetails.vue';
import OfficialBusinessTripForm from './OfficialBusinessTripForm.vue';

// Props
defineProps({
    isLoading: { type: Boolean, default: false },
    tabTitle: { type: String, default: 'Official Business Trip' },
    selectedDate: { type: Object, default: () => ({}) },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) }
});

// Emits
defineEmits([
    'update:show',
    'app-submitted',
    'back-button-handler',
    'cancel-application'
]);
</script>
