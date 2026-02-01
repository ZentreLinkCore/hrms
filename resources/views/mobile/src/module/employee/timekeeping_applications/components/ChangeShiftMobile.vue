<template>
    <ChangeShiftDetails 
        v-if="appDetails"
        :is-loading="isLoading"
        :event-details="eventDetails"
        @back="$emit('update:show', false)"
        @cancel-application="$emit('cancel-application', 'cs')"
    />
    <ChangeShiftForm 
        v-else-if="newRequestForm"
        :is-loading="isLoading"
        :selected-date="selectedDate"
        :option="option"
        @back="$emit('update:show', false)"
        @submit="$emit('app-submitted', $event)"
    />
</template>

<script setup>
import ChangeShiftDetails from './ChangeShiftDetails.vue';
import ChangeShiftForm from './ChangeShiftForm.vue';

const props = defineProps({
    isLoading: { type: Boolean, default: false },
    selectedDate: { type: Object, default: () => ({}) },
    option: { type: Object, default: () => ({}) },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) }
});

defineEmits(['update:show', 'app-submitted', 'cancel-application']);
</script>