import { ref, watch, onMounted, onUnmounted } from "vue";
import { format } from "date-fns";
import { useRouter } from "vue-router";
import { useTransactionLogsApi } from "../api/transaction_logs.api";
import { debounce } from "@/src/utils/debounce";
import { formatAuditDateTime } from "../utils/transaction_logs.utils";

export function useTransactionLogs() {
    const router = useRouter();
    const api = useTransactionLogsApi();

    const isLoading = ref(true);
    const translog = ref<any>({
        current_page: 1,
        data: [],
        from: 0,
        to: 0,
        total: 0,
        last_page: 1,
    });

    const stats = ref<any>({
        total_today: 0,
        total_inserts: 0,
        total_updates: 0,
        total_deletes: 0,
        total_audits: 0,
    });

    const modules = ref<string[]>([]);
    const isListView = ref(true);
    const entriesPerPage = ref("10");
    const actionTypeFilter = ref("");
    const moduleFilter = ref("");
    const sortOrder = ref("desc");
    const searchQuery = ref("");
    const dateFrom = ref("");
    const dateTo = ref("");

    const activeLog = ref<any>(null);
    const isDetailOpen = ref(false);

    async function fetchTransactionLogs(page = 1) {
        isLoading.value = true;
        const params = {
            page: page,
            entries: entriesPerPage.value,
            action_type: actionTypeFilter.value,
            module: moduleFilter.value,
            sort: sortOrder.value,
            search: searchQuery.value,
            datefrom: dateFrom.value,
            dateto: dateTo.value,
        };

        try {
            const response = await api.getTransactionLogs(params);
            const data = response.translog;

            translog.value = data;
            stats.value = response.stats || {
                total_today: 0,
                total_inserts: 0,
                total_updates: 0,
                total_deletes: 0,
                total_audits: 0,
            };
            modules.value = response.modules || [];
        } catch (error) {
            console.error("Failed to load transaction logs:", error);
        } finally {
            isLoading.value = false;
        }
    }

    const debouncedFetch = debounce(() => {
        fetchTransactionLogs(1);
    }, 300);

    watch([searchQuery], () => {
        debouncedFetch();
    });

    watch(
        [actionTypeFilter, moduleFilter, sortOrder, entriesPerPage, dateFrom, dateTo],
        () => {
            fetchTransactionLogs(1);
        }
    );

    function goBack() {
        router.back();
    }

    function toggleView() {
        isListView.value = !isListView.value;
        localStorage.setItem("translogs_isListView", String(isListView.value));
    }

    function exportLogs() {
        window.print();
    }

    function changePage(page: number) {
        fetchTransactionLogs(page);
    }

    function handleFilterUpdate(type: string, value: any) {
        if (type === "search") searchQuery.value = value;
        if (type === "module") moduleFilter.value = value;
        if (type === "actionType") actionTypeFilter.value = value;
        if (type === "sort") sortOrder.value = value;
        if (type === "entries") entriesPerPage.value = value;
        if (type === "dateFrom") dateFrom.value = value;
        if (type === "dateTo") dateTo.value = value;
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
        window.print();
    }

    function printTable() {
        window.print();
    }

    function highlightMatch(text: string) {
        const search = searchQuery.value.trim();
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

    function formatDateTime(value: any) {
        if (!value) return "N/A";
        return formatAuditDateTime(value);
    }

    onMounted(() => {
        fetchTransactionLogs();

        const saved = localStorage.getItem("translogs_isListView");
        if (saved !== null) {
            isListView.value = saved === "true";
        }
    });

    onUnmounted(() => {
        debouncedFetch.cancel();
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
        dateFrom,
        dateTo,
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
