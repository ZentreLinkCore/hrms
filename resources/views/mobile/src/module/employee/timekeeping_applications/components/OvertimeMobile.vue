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
import { nextTick, onMounted } from 'vue';
import OvertimeDetails from './OvertimeDetails.vue';
import OvertimeForm from './OvertimeForm.vue';

defineProps({
    isLoading: { type: Boolean, default: false },
    tabTitle: { type: String, default: 'Overtime' },
    selectedDate: { type: Object, default: () => ({}) },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) }
});

const emit = defineEmits([
    'app-submitted', 'update:show', 'cancel-application', 'recalculate-height'
]);

onMounted(() => {
    nextTick(() => emit('recalculate-height'));
});
</script>
