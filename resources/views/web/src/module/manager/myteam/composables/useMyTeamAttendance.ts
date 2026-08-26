import { onMounted } from 'vue';
import { storeToRefs } from 'pinia';
import { useMyTeamAttendanceStore } from '../store/myteam.attendance.store';

/**
 * Thin composable wrapper over the myteam attendance store.
 */
export function useMyTeamAttendance() {
    const store = useMyTeamAttendanceStore();

    onMounted(() => {
        store.fetchDepartments();
        store.fetchAttendance();
    });

    return {
        ...storeToRefs(store),
        fetchAttendance: store.fetchAttendance,
        fetchDepartments: store.fetchDepartments,
        resetFilters: store.resetFilters,
        refresh: store.refresh,
        print: store.print,
        exportToExcel: store.exportToExcel,
        exportToPDF: store.exportToPDF,
    };
}
