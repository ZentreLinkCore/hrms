import { computed, ref, watch } from "vue";
import type {
    IncidentReportItem,
    IncidentFilterOptions,
    IncidentStats,
    IncidentForm,
    IncidentStatusPayload,
    IncidentAssignPayload,
    IncidentActionPayload,
    Paginator,
} from "../types/types.incident_report";
import { useIncidentReportApi } from "../api/incident_report.api";

export function useIncidentReport() {
    const apiRequest = useIncidentReportApi();

    const incidents = ref<IncidentReportItem[]>([]);
    const totalEntries = ref<number>(0);
    const totalPages = ref<number>(1);
    const stats = ref<IncidentStats>({
        total: 0,
        open: 0,
        investigating: 0,
        critical: 0,
        resolved: 0,
    });
    const filterOptions = ref<IncidentFilterOptions>({
        categories: [],
        severities: [],
        statuses: [],
        departments: [],
        employees: [],
    });

    const isLoading = ref<boolean>(false);
    const isSubmitting = ref<boolean>(false);
    const error = ref<string | null>(null);
    const formErrors = ref<Record<string, string[]>>({});

    const searchQuery = ref<string>("");
    const debouncedSearch = ref<string>("");
    const statusFilter = ref<string>("all");
    const severityFilter = ref<string>("all");
    const categoryFilter = ref<string>("all");
    const departmentFilter = ref<string>("all");
    const entriesPerPage = ref<string | number>("10");
    const currentPage = ref<number>(1);

    const selectedIncident = ref<IncidentReportItem | null>(null);
    const isCreateModalOpen = ref<boolean>(false);

    const newReport = ref<IncidentForm>({
        title: "",
        category: "Workplace Safety",
        severity: "medium",
        idacct: null,
        location: "",
        occurred_at: new Date().toISOString().slice(0, 16),
        description: "",
        witnesses: [],
    });

    const inputClass =
        "w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-2xs";

    // 300ms Debounced search
    let searchDebounceTimer: ReturnType<typeof setTimeout> | null = null;
    watch(searchQuery, (newVal) => {
        if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(() => {
            debouncedSearch.value = newVal;
        }, 300);
    });

    async function fetchIncidents() {
        isLoading.value = true;
        error.value = null;
        try {
            const data = await apiRequest.getIncidentReports({
                search: debouncedSearch.value,
                status: statusFilter.value,
                severity: severityFilter.value,
                category: categoryFilter.value,
                department: departmentFilter.value,
                entries: entriesPerPage.value,
                page: currentPage.value,
            });

            if (data.incidents) {
                const paginator = data.incidents as Paginator<IncidentReportItem>;
                incidents.value = paginator.data || [];
                totalEntries.value = paginator.total ?? incidents.value.length;
                totalPages.value = paginator.last_page ?? 1;
            }

            if (data.stats) {
                stats.value = data.stats;
            }

            if (data.filter) {
                filterOptions.value = data.filter;
            }
        } catch (err: any) {
            console.error("Failed to load incident reports:", err);
            error.value = err.message || "Failed to load incident reports from server.";
            incidents.value = [];
            totalEntries.value = 0;
            totalPages.value = 1;
        } finally {
            isLoading.value = false;
        }
    }

    async function submitReport() {
        if (!newReport.value.title.trim()) {
            formErrors.value = { title: ["Title is required."] };
            return false;
        }

        isSubmitting.value = true;
        formErrors.value = {};
        try {
            const res = await apiRequest.createIncidentReport(newReport.value);
            if (res) {
                closeCreateModal();
                await fetchIncidents();
                return true;
            }
        } catch (err: any) {
            console.error("Failed to file incident report:", err);
            if (err.errors) {
                formErrors.value = err.errors;
            } else {
                formErrors.value = { title: [err.message || "Failed to file report."] };
            }
        } finally {
            isSubmitting.value = false;
        }
        return false;
    }

    async function assignIncident(payload: IncidentAssignPayload) {
        if (!selectedIncident.value) return;
        isSubmitting.value = true;
        try {
            await apiRequest.assignIncidentReport(selectedIncident.value.id, payload);
            // Refresh single incident and list
            const res = await apiRequest.getIncidentReport(selectedIncident.value.id);
            if (res.incident) {
                selectedIncident.value = res.incident;
            }
            await fetchIncidents();
        } catch (err: any) {
            console.error("Failed to assign incident:", err);
        } finally {
            isSubmitting.value = false;
        }
    }

    async function changeStatus(payload: IncidentStatusPayload) {
        if (!selectedIncident.value) return;
        isSubmitting.value = true;
        try {
            await apiRequest.transitionIncidentReport(selectedIncident.value.id, payload);
            const res = await apiRequest.getIncidentReport(selectedIncident.value.id);
            if (res.incident) {
                selectedIncident.value = res.incident;
            }
            await fetchIncidents();
        } catch (err: any) {
            console.error("Failed to transition incident status:", err);
        } finally {
            isSubmitting.value = false;
        }
    }

    async function logAction(payload: IncidentActionPayload) {
        if (!selectedIncident.value) return;
        isSubmitting.value = true;
        try {
            await apiRequest.logIncidentAction(selectedIncident.value.id, payload);
            const res = await apiRequest.getIncidentReport(selectedIncident.value.id);
            if (res.incident) {
                selectedIncident.value = res.incident;
            }
        } catch (err: any) {
            console.error("Failed to log incident action:", err);
        } finally {
            isSubmitting.value = false;
        }
    }

    // Reset pagination to page 1 and fetch when filter inputs change
    watch([debouncedSearch, statusFilter, severityFilter, categoryFilter, departmentFilter, entriesPerPage], () => {
        currentPage.value = 1;
        fetchIncidents();
    });

    // Fetch when page changes
    watch(currentPage, () => {
        fetchIncidents();
    });

    // Run initial fetch
    fetchIncidents();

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

    function formatDate(iso?: string | null) {
        if (!iso) return "—";
        return new Date(iso).toLocaleString("en-PH", {
            month: "short",
            day: "numeric",
            year: "numeric",
            hour: "numeric",
            minute: "2-digit",
        });
    }

    function formatStatus(status?: string | null) {
        if (!status) return "—";
        return status.charAt(0).toUpperCase() + status.slice(1);
    }

    function openDetails(incident: IncidentReportItem) {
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
            idacct: null,
            location: "",
            occurred_at: new Date().toISOString().slice(0, 16),
            description: "",
            witnesses: [],
        };
        formErrors.value = {};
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
        debouncedSearch.value = "";
        statusFilter.value = "all";
        severityFilter.value = "all";
        categoryFilter.value = "all";
        departmentFilter.value = "all";
        currentPage.value = 1;
        fetchIncidents();
    }

    return {
        searchQuery,
        statusFilter,
        severityFilter,
        categoryFilter,
        departmentFilter,
        entriesPerPage,
        currentPage,
        selectedIncident,
        isCreateModalOpen,
        isSubmitting,
        isLoading,
        error,
        formErrors,
        newReport,
        inputClass,
        filterOptions,
        incidents,
        stats,
        totalEntries,
        totalPages,
        paginationFrom,
        paginationTo,
        formatDate,
        formatStatus,
        openDetails,
        closeDetails,
        openCreateModal,
        closeCreateModal,
        goToPage,
        resetFilters,
        submitReport,
        assignIncident,
        changeStatus,
        logAction,
        fetchIncidents,
    };
}
