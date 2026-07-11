import type { TransactionLogsItem, TransactionLogsFilters } from '../types/types.transaction_logs';
import { getCurrentInstance, inject, onMounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import { format } from "date-fns";
import { useTransactionLogsApi } from "../api/transaction_logs.api";

export function useTransactionLogs() {
    const router = useRouter();
    const printContent = inject<any>("printContent");
    const { proxy } = getCurrentInstance() as any;
    const api = useTransactionLogsApi();

    const isLoading = ref<boolean>(false);
    const translog = ref<Record<string, any>>({ data: [] });
    const stats = ref({
        total_today: 0,
        total_inserts: 0,
        total_updates: 0,
        total_deletes: 0,
    });
    const modules = ref<any[]>([]);

    const isListView = ref<boolean>(true);
    const entriesPerPage = ref("10");
    const actionTypeFilter = ref("");
    const moduleFilter = ref("");
    const sortOrder = ref("desc");
    const searchQuery = ref("");
    const activeLog = ref<TransactionLogsItem | null>(null);
    const isDetailOpen = ref<boolean>(false);

    watch([actionTypeFilter, moduleFilter, sortOrder], () => {
        fetchTransactionLogs(1);
    });

    function goBack() {
        router.back();
    }

    function toggleView() {
        isListView.value = !isListView.value;
        localStorage.setItem("translogs_isListView", String(isListView.value));
    }

    function exportLogs() {
        proxy.$exportTable("printTable", "HR Transaction Logs Audit.xlsx", "translogs");
    }

    async function fetchTransactionLogs(page = 1) {
        isLoading.value = true;
        const params = {
            page,
            entries: entriesPerPage.value,
            action_type: actionTypeFilter.value,
            module: moduleFilter.value,
            sort: sortOrder.value,
            search: searchQuery.value,
        };

        try {
            const response = await api.getTransactionLogs(params);
            const data = response.translog;
            
            if (data && data.data) {
                data.data = data.data.map((item: any) => {
                    const oldval = item.oldvalue || {};
                    const newval = item.newvalue || {};
                    
                    if (Object.keys(oldval).length === 0) {
                        item.displayvalue = Object.keys(newval).map((key) => {
                            return {
                                key: key,
                                new: newval[key]
                            };
                        });
                    } else {
                        item.displayvalue = Object.keys(oldval).map((key) => {
                            if (oldval[key] !== newval[key]) {
                                return {
                                    key: key,
                                    old: oldval[key],
                                    new: newval[key]
                                };
                            }
                        }).filter(Boolean);
                    }
                    return item;
                });
            }

            translog.value = data;
            stats.value = response.stats || {
                total_today: 0,
                total_inserts: 0,
                total_updates: 0,
                total_deletes: 0,
            };
            modules.value = response.modules || [];
        } catch (error) {
            console.error("Failed to load transaction logs:", error);
        } finally {
            isLoading.value = false;
        }
    }

    async function changePage(page: number) {
        await fetchTransactionLogs(page);
    }

    async function handleFilterUpdate(type: string, val: string) {
        if (type === "search") searchQuery.value = val;
        if (type === "entries") entriesPerPage.value = val;
        if (type === "action_type") actionTypeFilter.value = val;
        if (type === "module") moduleFilter.value = val;
        if (type === "sort") sortOrder.value = val;
        await fetchTransactionLogs(1);
    }

    function showDetails(log: any) {
        activeLog.value = log;
        isDetailOpen.value = true;
    }

    function closeDetails() {
        isDetailOpen.value = false;
        activeLog.value = null;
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

    onMounted(() => {
        fetchTransactionLogs();

        const saved = localStorage.getItem("translogs_isListView");
        if (saved !== null) {
            isListView.value = saved === "true";
        }
    });

    return {
        isLoading,
        translog,
        stats,
        modules,
        isListView,
        entriesPerPage,
        actionTypeFilter,
        moduleFilter,
        sortOrder,
        searchQuery,
        activeLog,
        isDetailOpen,
        goBack,
        toggleView,
        exportLogs,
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
