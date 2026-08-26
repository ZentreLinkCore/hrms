import { storeToRefs } from 'pinia';
import { useManagementReportsStore } from '../store/management_reports.store';

/**
 * Thin composable wrapper over the management reports store.
 * Pages call fetch* actions directly — no onMounted here since each report
 * page needs to call its own fetch (e.g., fetchTardiness, fetchAbsences).
 */
export function useManagementReports() {
    const store = useManagementReportsStore();

    return {
        ...storeToRefs(store),
        fetchPayPeriods: store.fetchPayPeriods,
        fetchDepartments: store.fetchDepartments,
        fetchTeamEmployees: store.fetchTeamEmployees,
        fetchTardiness: store.fetchTardiness,
        fetchUndertime: store.fetchUndertime,
        fetchAbsences: store.fetchAbsences,
        fetchResolutions: store.fetchResolutions,
        fetchYTD: store.fetchYTD,
        resolveTicket: store.resolveTicket,
        fileWaiver: store.fileWaiver,
        exportToExcel: store.exportToExcel,
        exportToPDF: store.exportToPDF,
        print: store.print,
        resetFilters: store.resetFilters,
    };
}

