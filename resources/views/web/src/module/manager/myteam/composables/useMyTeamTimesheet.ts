import { onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { storeToRefs } from 'pinia';
import { useMyTeamTimesheetStore } from '../store/myteam.timesheet.store';

/**
 * Thin composable wrapper over the myteam timesheet store.
 * Handles onMounted + useRoute (both require Vue component context).
 */
export function useMyTeamTimesheet() {
    const store = useMyTeamTimesheetStore();
    const route = useRoute();

    onMounted(() => {
        store.fetchTimesheetDetails({
            empid: route.query.empid || null,
            from: route.query.from || null,
            to: route.query.to || null,
        });
        store.fetchEmployeesList();
    });

    return {
        ...storeToRefs(store),
        fetchTimesheetDetails: store.fetchTimesheetDetails,
        fetchEmployeesList: store.fetchEmployeesList,
    };
}
