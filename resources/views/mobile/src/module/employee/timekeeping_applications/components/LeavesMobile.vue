<template>
    <div class="leaves-mobile-wrapper">
        <!-- View Transition Loading Overlay -->
        <div v-if="isLoading" class="view-transition-overlay">
            <div class="view-transition-loader">
                <div class="view-transition-spinner"></div>
                <span>Loading {{ tabTitle }}...</span>
            </div>
        </div>

        <!-- Details View -->
        <LeavesDetails
            v-if="appDetails"
            :is-loading="isLoading"
            :event-details="eventDetails"
            @back="$emit('update:show', false)"
            @cancel-application="$emit('cancel-application', 'leave')"
        />

        <!-- New Request Form (includes Leave Type Selection) -->
        <LeavesForm
            v-else
            :is-loading="isLoading"
            :selected-date="selectedDate"
            :selected-file="selectedFile"
            :leaves-credit="leavesCredit"
            :leave-info="leaveInfo"
            :disable-date="disableDate"
            @back="$emit('update:show', false)"
            @submit="$emit('app-submitted', $event)"
            @leave-selected="$emit('leave-selected', $event)"
            @file-upload="$emit('file-upload', $event)"
        />
    </div>
</template>

<script setup>
import LeavesDetails from './LeavesDetails.vue';
import LeavesForm from './LeavesForm.vue';

defineOptions({ inheritAttrs: false });

// Props - accept all props from parent even if not used
defineProps({
    show: { type: Boolean, default: false },
    isLoading: { type: Boolean, default: false },
    isLoadingMore: { type: Boolean, default: false },
    tabTitle: { type: String, default: 'Leaves' },
    period: { type: String, default: '' },
    appView: { type: Object, default: () => ({}) },
    selectedDate: { type: Object, default: () => ({}) },
    selectedFile: { type: Object, default: () => null },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) },
    leavesCredit: { type: [Array, Object], default: () => [] },
    leaveInfo: { type: Object, default: () => ({}) },
    disableDate: { type: Function, default: null },
    availableLeaves: { type: [Array, Object, Boolean], default: () => [] }
});

// Emits - declare all emits from parent
defineEmits([
    'update:show',
    'back-to-list',
    'app-submitted',
    'cancel-application',
    'leave-selected',
    'file-upload',
    'add-new-request',
    'application-selected',
    'page-changed',
    'load-more'
]);
</script>

<style scoped>
.leaves-mobile-wrapper {
    height: 100%;
    width: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
</style>
