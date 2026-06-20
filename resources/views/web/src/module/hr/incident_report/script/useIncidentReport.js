import { computed, ref } from "vue";
import {
    MOCK_INCIDENTS,
    INCIDENT_STATUSES,
    INCIDENT_SEVERITIES,
} from "./incidentReportData";

export function useIncidentReport() {
    const searchQuery = ref("");
    const statusFilter = ref("all");
    const severityFilter = ref("all");
    const entriesPerPage = ref("10");
    const currentPage = ref(1);
    const selectedIncident = ref(null);
    const isCreateModalOpen = ref(false);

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

    const filteredIncidents = computed(() => {
        const query = searchQuery.value.trim().toLowerCase();

        return MOCK_INCIDENTS.filter((item) => {
            const matchesSearch =
                !query ||
                item.title.toLowerCase().includes(query) ||
                item.id.toLowerCase().includes(query) ||
                item.reportedBy.toLowerCase().includes(query) ||
                item.category.toLowerCase().includes(query) ||
                item.department.toLowerCase().includes(query);

            const matchesStatus = statusFilter.value === "all" || item.status === statusFilter.value;
            const matchesSeverity = severityFilter.value === "all" || item.severity === severityFilter.value;

            return matchesSearch && matchesStatus && matchesSeverity;
        });
    });

    const stats = computed(() => ({
        total: MOCK_INCIDENTS.length,
        open: MOCK_INCIDENTS.filter((i) => i.status === "open").length,
        investigating: MOCK_INCIDENTS.filter((i) => i.status === "investigating").length,
        critical: MOCK_INCIDENTS.filter((i) => i.severity === "critical").length,
        resolved: MOCK_INCIDENTS.filter((i) => i.status === "resolved" || i.status === "closed").length,
    }));

    const totalEntries = computed(() => filteredIncidents.value.length);

    const totalPages = computed(() => {
        if (entriesPerPage.value === "all") return 1;
        return Math.max(1, Math.ceil(totalEntries.value / Number(entriesPerPage.value)));
    });

    const paginatedIncidents = computed(() => {
        if (entriesPerPage.value === "all") return filteredIncidents.value;
        const perPage = Number(entriesPerPage.value);
        const start = (currentPage.value - 1) * perPage;
        return filteredIncidents.value.slice(start, start + perPage);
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
        const pages = [];
        const maxVisible = 5;
        let start = Math.max(1, currentPage.value - Math.floor(maxVisible / 2));
        let end = Math.min(totalPages.value, start + maxVisible - 1);
        if (end - start + 1 < maxVisible) start = Math.max(1, end - maxVisible + 1);
        for (let i = start; i <= end; i++) pages.push(i);
        return pages;
    });

    function formatDate(iso) {
        if (!iso) return "—";
        return new Date(iso).toLocaleString("en-PH", {
            month: "short",
            day: "numeric",
            year: "numeric",
            hour: "numeric",
            minute: "2-digit",
        });
    }

    function formatStatus(status) {
        return status.charAt(0).toUpperCase() + status.slice(1);
    }

    function openDetails(incident) {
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

    function goToPage(page) {
        if (page < 1 || page > totalPages.value) return;
        currentPage.value = page;
    }

    function resetFilters() {
        searchQuery.value = "";
        statusFilter.value = "all";
        severityFilter.value = "all";
        currentPage.value = 1;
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
        filteredIncidents,
        paginatedIncidents,
        stats,
        totalEntries,
        totalPages,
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
    };
}
