import { onMounted } from 'vue';
import { storeToRefs } from 'pinia';
import { useMyTeamFilingStore } from '../store/myteam.filing.store';

/**
 * Thin composable wrapper over the myteam filing store.
 */
export function useFilingBehalf() {
    const store = useMyTeamFilingStore();

    onMounted(async () => {
        await store.fetchDepartments();
        await store.fetchEmployeesList();
        await store.fetchRecentFilings();
    });

    return {
        ...storeToRefs(store),
        resetFilingForm: store.resetFilingForm,
        generateSchedule: store.generateSchedule,
        calculateHours: store.calculateHours,
        submitForm: store.submitForm,
        cancelFiling: store.cancelFiling,
        fetchDepartments: store.fetchDepartments,
        fetchRecentFilings: store.fetchRecentFilings,
        fetchEmployeeLeavesCredit: store.fetchEmployeeLeavesCredit,
    };
}
