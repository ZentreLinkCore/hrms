import { onMounted } from 'vue';
import { storeToRefs } from 'pinia';
import { useStaffSchedulerStore } from '../store/staff_scheduler.store';

/**
 * Thin composable wrapper over the staff scheduler store.
 * Pages that need direct API access (SchedulerUploader, DutyRosterSchedule)
 * should import `useStaffSchedulerApi` directly from `../api/staff_scheduler.api`.
 */
export function useStaffScheduler() {
    const store = useStaffSchedulerStore();

    onMounted(() => {
        store.fetchMetadata();
        store.fetchRosterData();
        store.fetchMetricsData();
    });

    return {
        ...storeToRefs(store),
        triggerToast: store.triggerToast,
        navigateNext: store.navigateNext,
        navigatePrev: store.navigatePrev,
        navigateToday: store.navigateToday,
        openAddModal: store.openAddModal,
        openShiftDetails: store.openShiftDetails,
        closeShiftDetails: store.closeShiftDetails,
        handleSaveShift: store.handleSaveShift,
        handleDeleteShift: store.handleDeleteShift,
        handleDragStart: store.handleDragStart,
        handleDrop: store.handleDrop,
        publishRoster: store.publishRoster,
        exportRoster: store.exportRoster,
    };
}
