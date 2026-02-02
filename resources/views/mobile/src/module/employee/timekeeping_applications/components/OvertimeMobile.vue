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
import { computed, nextTick, onMounted } from 'vue';
import { useBackNavigation } from '@mobile/src/composables/useBackNavigation';
import OvertimeDetails from './OvertimeDetails.vue';
import OvertimeForm from './OvertimeForm.vue';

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

// Use back navigation composable
const isActive = computed(() => props.newRequestForm || props.appDetails);
useBackNavigation(
    () => isActive.value,
    () => emit('update:show', false)
);

// Lifecycle
onMounted(() => {
    nextTick(() => emit('recalculate-height'));
});
</script>
