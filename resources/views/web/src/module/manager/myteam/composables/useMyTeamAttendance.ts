import { onMounted } from 'vue';
import { storeToRefs } from 'pinia';
import { useMyTeamAttendanceStore } from '../store/myteam.attendance.store';

/**
 * Thin composable wrapper over the myteam attendance store.
 */
export function useMyTeamAttendance() {
    const store = useMyTeamAttendanceStore();

    onMounted(() => store.fetchAttendance());

    return {
        ...storeToRefs(store),
        fetchAttendance: store.fetchAttendance,
        resetFilters: store.resetFilters,
        refresh: store.refresh,
        print: store.print,
        exportToExcel: store.exportToExcel,
        exportToPDF: store.exportToPDF,
    };
}
