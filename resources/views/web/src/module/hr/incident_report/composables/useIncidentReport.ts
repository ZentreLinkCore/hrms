import type { IncidentReportItem, IncidentReportFilters } from '../types/types.incident_report';
import { computed, ref, watch } from "vue";
import { useIncidentReportApi } from "../api/incident_report.api";
import {
    INCIDENT_STATUSES,
    INCIDENT_SEVERITIES,
} from "../utils/incident_report.utils";

export function useIncidentReport() {
    const apiRequest = useIncidentReportApi();

    const incidents = ref<any[]>([]);
    const totalEntries = ref(0);
    const totalPages = ref(1);
    const stats = ref({
        total: 0,
        open: 0,
        investigating: 0,
        critical: 0,
        resolved: 0,
    });
    const isLoading = ref<boolean>(false);

    const searchQuery = ref("");
    const statusFilter = ref("all");
    const severityFilter = ref("all");
    const entriesPerPage = ref("10");
    const currentPage = ref(1);
    const selectedIncident = ref<IncidentReportItem | null>(null);
    const isCreateModalOpen = ref<boolean>(false);

    const newReport = ref({
        title: "",
        category: "Workplace Safety",
        severity: "medium",
        location: "",
        description: "",
    });

    const inputClass =
        "w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm";

    const categoryOptions = [
        "Workplace Safety",
        "Security",
        "HR Conduct",
        "Environmental",
        "Data Privacy",
        "Facilities",
    ];

    async function fetchIncidents() {
        isLoading.value = true;
        try {
            const data = await apiRequest.getIncidentReports({
                search: searchQuery.value,
                status: statusFilter.value,
                severity: severityFilter.value,
                entries: entriesPerPage.value,
                page: currentPage.value,
            });
            if (data) {
                if (data.incidents && data.incidents.data) {
                    incidents.value = data.incidents.data;
                    totalEntries.value = data.incidents.total;
                    totalPages.value = data.incidents.last_page;
                } else if (data.incidents) {
                    incidents.value = data.incidents;
                    totalEntries.value = data.incidents.length;
                    totalPages.value = 1;
                }
                if (data.stats) {
                    stats.value = data.stats;
                }
            }
        } catch (error) {
            console.error("Failed to fetch incident reports:", error);
        } finally {
            isLoading.value = false;
        }
    }

    async function submitReport() {
        isLoading.value = true;
        try {
            const response = await apiRequest.saveIncidentReport(newReport.value);
            if (response && response.success) {
                closeCreateModal();
                await fetchIncidents();
                return true;
            }
        } catch (error) {
            console.error("Failed to submit incident report:", error);
        } finally {
            isLoading.value = false;
        }
        return false;
    }

    // Reset pagination to page 1 and fetch when filter inputs change
    watch([searchQuery, statusFilter, severityFilter, entriesPerPage], () => {
        currentPage.value = 1;
        fetchIncidents();
    });

    // Fetch when page changes
    watch(currentPage, () => {
        fetchIncidents();
    });

    // Run initial fetch on mount
    fetchIncidents();

    const paginatedIncidents = computed(() => incidents.value);

    const totalEntriesCount = computed(() => totalEntries.value);

    const totalPagesCount = computed(() => {
        return totalPages.value;
    });

    const paginationFrom = computed(() => {
        if (!totalEntries.value) return 0;
        if (entriesPerPage.value === "all") return 1;
        return (currentPage.value - 1) * Number(entriesPerPage.value) + 1;
    });

    const paginationTo = computed(() => {
        if (!totalEntries.value) return 0;
        if (entriesPerPage.value === "all") return totalEntries.value;
        return Math.min(currentPage.value * Number(entriesPerPage.value), totalEntries.value);
    });

    const pageNumbers = computed(() => {
        const pages: number[] = [];
        const maxVisible = 5;
        let start = Math.max(1, currentPage.value - Math.floor(maxVisible / 2));
        let end = Math.min(totalPages.value, start + maxVisible - 1);
        if (end - start + 1 < maxVisible) start = Math.max(1, end - maxVisible + 1);
        for (let i = start; i <= end; i++) pages.push(i);
        return pages;
    });

    function formatDate(iso: string) {
        if (!iso) return "—";
        return new Date(iso).toLocaleString("en-PH", {
            month: "short",
            day: "numeric",
            year: "numeric",
            hour: "numeric",
            minute: "2-digit",
        });
    }

    function formatStatus(status: string) {
        if (!status) return "—";
        return status.charAt(0).toUpperCase() + status.slice(1);
    }

    function openDetails(incident: any) {
        selectedIncident.value = incident;
    }

    function closeDetails() {
        selectedIncident.value = null;
    }

    function openCreateModal() {
        newReport.value = {
            title: "",
            category: "Workplace Safety",
            severity: "medium",
            location: "",
            description: "",
        };
        isCreateModalOpen.value = true;
    }

    function closeCreateModal() {
        isCreateModalOpen.value = false;
    }

    function goToPage(page: number) {
        if (page < 1 || page > totalPages.value) return;
        currentPage.value = page;
    }

    function resetFilters() {
        searchQuery.value = "";
        statusFilter.value = "all";
        severityFilter.value = "all";
        currentPage.value = 1;
        fetchIncidents();
    }

    return {
        searchQuery,
        statusFilter,
        severityFilter,
        entriesPerPage,
        currentPage,
        selectedIncident,
        isCreateModalOpen,
        newReport,
        inputClass,
        categoryOptions,
        paginatedIncidents,
        stats,
        totalEntries: totalEntriesCount,
        totalPages: totalPagesCount,
        paginationFrom,
        paginationTo,
        pageNumbers,
        formatDate,
        formatStatus,
        openDetails,
        closeDetails,
        openCreateModal,
        closeCreateModal,
        goToPage,
        resetFilters,
        statusOptions: INCIDENT_STATUSES,
        severityOptions: INCIDENT_SEVERITIES,
        isLoading,
        submitReport,
    };
}
