import { getCurrentInstance, inject, onMounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import { format } from "date-fns";

export function useSickLeaveMonitoring() {
    const router = useRouter();
    const printContent = inject("printContent");
    const { proxy } = getCurrentInstance();

    const isLoading = ref(false);
    const employees = ref({ data: [] });
    const stats = ref({
        total_pending: 0,
        total_approved_this_month: 0,
        total_today: 0,
    });

    const isListView = ref(true);
    const entriesPerPage = ref("10");
    const statusFilter = ref("");
    const sortOrder = ref("desc");
    const searchQuery = ref("");
    const activeLeave = ref(null);
    const isDetailOpen = ref(false);
    const payPeriods = ref([]);
    const payPeriodFilter = ref("");

    watch([statusFilter, sortOrder, payPeriodFilter], () => {
        fetchSickLeaveReport();
    });

    function goBack() {
        router.back();
    }

    function toggleView() {
        isListView.value = !isListView.value;
        localStorage.setItem("sickLeave_isListView", String(isListView.value));
    }

    function exportSickLeaves() {
        proxy.$exportTable("printTable", "Employee Sick Leave Monitoring.xlsx", "sickleaves");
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
            const response = await http.get("api/hr/sickLeaveMonitoring", { params });
            employees.value = response.data.employees;
            stats.value = response.data.stats;
        } catch (error) {
            console.error("Failed to load sick leave monitoring records:", error);
        } finally {
            isLoading.value = false;
        }
    }

    async function changePage(page) {
        await fetchSickLeaveReport(page);
    }

    async function handleFilterUpdate(type, val) {
        if (type === "search") searchQuery.value = val;
        if (type === "entries") entriesPerPage.value = val;
        if (type === "status") statusFilter.value = val;
        if (type === "sort") sortOrder.value = val;
        if (type === "pay_period_id") payPeriodFilter.value = val;
        await fetchSickLeaveReport(1);
    }

    function showDetails(leave) {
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

    function highlightMatch(text) {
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

    function formatDateTime(value, pattern = "MMM d, yyyy h:mm a") {
        if (!value) return "N/A";
        return format(new Date(value), pattern);
    }

    async function fetchPayPeriods() {
        try {
            const response = await http.get("api/payroll/payPeriod", {
                params: { entries: 1000, year: new Date().getFullYear() }
            });
            payPeriods.value = (response.data.payrollperiod?.data || []).map(p => {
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
