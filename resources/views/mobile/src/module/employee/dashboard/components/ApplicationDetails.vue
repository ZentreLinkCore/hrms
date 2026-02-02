<template>
    <FullPageModal :show="showDetailsView">
        <ChangeShiftDetails v-if="selectedApp?.type === 'cs'"
            :isLoading="isLoadingDetails"
            :eventDetails="eventDetails"
            @back="$emit('update:show', false)"
            @cancel-application="$emit('cancel-application', $event)"
        />
        <AttendanceAdjustmentDetails v-else-if="selectedApp?.type === 'aa'"
            :isLoading="isLoadingDetails"
            :eventDetails="eventDetails"
            @back="$emit('update:show', false)"
            @cancel-application="$emit('cancel-application', $event)"
        />
        <OvertimeDetails v-else-if="selectedApp?.type === 'ot'"
            :isLoading="isLoadingDetails"
            :eventDetails="eventDetails"
            @back="$emit('update:show', false)"
            @cancel-application="$emit('cancel-application', $event)"
        />
        <OfficialBusinessTripDetails v-else-if="selectedApp?.type === 'ob'"
            :isLoading="isLoadingDetails"
            :eventDetails="eventDetails"
            @back="$emit('update:show', false)"
            @cancel-application="$emit('cancel-application', $event)"
        />
        <LeavesDetails v-else-if="selectedApp?.type === 'leave'"
            :isLoading="isLoadingDetails"
            :eventDetails="eventDetails"
            @back="$emit('update:show', false)"
            @cancel-application="$emit('cancel-application', $event)"
        />
    </FullPageModal>
</template>

<script setup>
// components
import FullPageModal from '@mobile/src/components/FullPageModal.vue';
import AttendanceAdjustmentDetails from '../../timekeeping_applications/components/AttendanceAdjustmentDetails.vue';
import ChangeShiftDetails from '../../timekeeping_applications/components/ChangeShiftDetails.vue';
import LeavesDetails from '../../timekeeping_applications/components/LeavesDetails.vue';
import OvertimeDetails from '../../timekeeping_applications/components/OvertimeDetails.vue';
import OfficialBusinessTripDetails from '../../timekeeping_applications/components/OfficialBusinessTripDetails.vue';

const props = defineProps({
    showDetailsView: { type: Boolean, default: false },
    isLoadingDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) },
    selectedApp: { type: Object, default: null },
});

const emit = defineEmits(['update:show', 'cancel-application']);
</script>