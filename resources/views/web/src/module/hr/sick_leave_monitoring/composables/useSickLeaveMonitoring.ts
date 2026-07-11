import type { SickLeaveMonitoringItem, SickLeaveMonitoringFilters } from '../types/types.sick_leave_monitoring';
import { getCurrentInstance, inject, onMounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import { format } from "date-fns";
import { useSickLeaveMonitoringApi } from "../api/sick_leave_monitoring.api";

export function useSickLeaveMonitoring() {
    const router = useRouter();
    const printContent = inject<any>("printContent");
    const { proxy } = getCurrentInstance() as any;
    const api = useSickLeaveMonitoringApi();

    const isLoading = ref<boolean>(false);
    const employees = ref<Record<string, any>>({ data: [] });
    const stats = ref<any>({});

    const isListView = ref<boolean>(true);
    const entriesPerPage = ref("10");
    const statusFilter = ref("");
    const sortOrder = ref("desc");
    const searchQuery = ref("");
    const payPeriods = ref<any[]>([]);
    const payPeriodFilter = ref("");
    const activeLeave = ref<SickLeaveMonitoringItem | null>(null);
    const isDetailOpen = ref<boolean>(false);

    watch([statusFilter, payPeriodFilter, sortOrder], () => {
        fetchSickLeaveReport(1);
    });

    function goBack() {
        router.back();
    }

    function toggleView() {
        isListView.value = !isListView.value;
        localStorage.setItem("sickLeave_isListView", String(isListView.value));
    }

    function exportSickLeaves() {
        proxy.$exportTable("printTable", "HR Sick Leave Monitoring.xlsx", "sickLeaves");
    }

    async function fetchSickLeaveReport(page = 1) {
        isLoading.value = true;
        const params = {
            page,
            entries: entriesPerPage.value,
            status: statusFilter.value,
            sort: sortOrder.value,
            search: searchQuery.value,
            pay_period_id: payPeriodFilter.value,
        };

        try {
            const response = await api.getSickLeaveReport(params);
            employees.value = response.employees;
            stats.value = response.stats;
        } catch (error) {
            console.error("Failed to load sick leave monitoring records:", error);
        } finally {
            isLoading.value = false;
        }
    }

    async function changePage(page: number) {
        await fetchSickLeaveReport(page);
    }

    async function handleFilterUpdate(type: string, val: string) {
        if (type === "search") searchQuery.value = val;
        if (type === "entries") entriesPerPage.value = val;
        if (type === "status") statusFilter.value = val;
        if (type === "sort") sortOrder.value = val;
        if (type === "pay_period_id") payPeriodFilter.value = val;
        await fetchSickLeaveReport(1);
    }

    function showDetails(leave: any) {
        activeLeave.value = leave;
        isDetailOpen.value = true;
    }

    function closeDetails() {
        isDetailOpen.value = false;
        activeLeave.value = null;
    }

    function printDetails() {
        printContent("printDetails");
    }

    function printTable() {
        printContent("printTable");
    }

    function highlightMatch(text: string) {
        const search = searchQuery.value;
        if (!search) return text;

        const escapedSearch = search.replace(/[-\/\\^$*+?.()|[\]{}]/g, "\\$&");
        const pattern = new RegExp(`(${escapedSearch})`, "gi");
        return (
            text?.toString().replace(
                pattern,
                "<mark class='bg-amber-200 dark:bg-amber-800/40 text-slate-900 dark:text-white px-0.5 rounded'>$1</mark>"
            ) || ""
        );
    }

    function formatDateTime(value: any, pattern = "MMM d, yyyy h:mm a") {
        if (!value) return "N/A";
        return format(new Date(value), pattern);
    }

    async function fetchPayPeriods() {
        try {
            const response = await api.getPayPeriods({
                entries: 1000,
                year: new Date().getFullYear()
            });
            payPeriods.value = (response.payrollperiod?.data || []).map((p: any) => {
                let label = `${p.period_start} to ${p.period_end}`;
                try {
                    const startStr = format(new Date(p.period_start), "MMM d");
                    const endStr = format(new Date(p.period_end), "MMM d, yyyy");
                    label = `${startStr} - ${endStr}`;
                } catch (e) {
                    // fallback
                }
                return {
                    id: p.id,
                    label: label
                };
            });
        } catch (error) {
            console.error("Failed to load payroll periods:", error);
        }
    }

    onMounted(() => {
        fetchPayPeriods();
        fetchSickLeaveReport();

        const saved = localStorage.getItem("sickLeave_isListView");
        if (saved !== null) {
            isListView.value = saved === "true";
        } else {
            const legacy = localStorage.getItem("sickLeave_isGridView");
            if (legacy !== null) isListView.value = legacy === "true";
        }
    });

    return {
        isLoading,
        employees,
        stats,
        isListView,
        entriesPerPage,
        statusFilter,
        sortOrder,
        searchQuery,
        payPeriods,
        payPeriodFilter,
        activeLeave,
        isDetailOpen,
        goBack,
        toggleView,
        exportSickLeaves,
        fetchSickLeaveReport,
        changePage,
        handleFilterUpdate,
        showDetails,
        closeDetails,
        printDetails,
        printTable,
        highlightMatch,
        formatDateTime,
    };
}
