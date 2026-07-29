import type { TransactionLog, TransactionLogStats } from '../types/types.transaction_logs';
import { ref, reactive, watch, onMounted, onUnmounted, computed } from "vue";
import { useTransactionLogsApi } from '../api/transaction_logs.api';
import { useToast } from "vue-toastification";
import { debounce } from "@/src/utils/debounce";
import * as XLSX from "xlsx";

export function useTransactionLogs() {
  const api = useTransactionLogsApi();
  const toast = useToast();

  // Core loading & state
  const isLoading = ref<boolean>(true);
  const dataList = ref({
    data: [] as TransactionLog[],
    from: 0,
    to: 0,
    total: 0,
    current_page: 1,
    last_page: 1
  });

  // Action Details Modal state
  const isDetailOpen = ref<boolean>(false);
  const selectedLog = ref<TransactionLog | null>(null);

  function openDetailModal(log: TransactionLog) {
    selectedLog.value = log;
    isDetailOpen.value = true;
  }

  function closeDetailModal() {
    isDetailOpen.value = false;
    selectedLog.value = null;
  }

  // Filter States - aligns action search to search keyword filter
  const filter = reactive({
    search: "",
    action: "", // legacy alias
    module: "All",
    datefrom: "",
    dateto: ""
  });
  
  const entriesPerPage = ref("10");
  const viewMode = ref(localStorage.getItem("trans_logs_view_mode") || "table"); // 'table' or 'grid'

  // Summary Metrics per transaction_logs.md Decision 5C (canonical metrics)
  const stats = ref<TransactionLogStats>({
    total_today: 0,
    total_inserts: 0,
    total_updates: 0,
    total_deletes: 0,
    total_audits: 0
  });

  // Fetch logs with current parameters
  async function fetchLogs(page = 1) {
    isLoading.value = true;
    try {
      const searchVal = filter.search || filter.action;
      const res = await api.getTransactionLogs({
        search: searchVal,
        action: searchVal,
        module: filter.module === "All" ? "" : filter.module,
        datefrom: filter.datefrom,
        dateto: filter.dateto,
        page,
        entries: entriesPerPage.value
      });

      if (res.translog) {
        dataList.value = res.translog;
      }
      if (res.stats) {
        stats.value = {
          total_today: res.stats.total_today ?? 0,
          total_inserts: res.stats.total_inserts ?? 0,
          total_updates: res.stats.total_updates ?? 0,
          total_deletes: res.stats.total_deletes ?? 0,
          total_audits: res.stats.total_audits ?? res.translog?.total ?? 0
        };
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to load transaction logs.");
    } finally {
      isLoading.value = false;
    }
  }

  // Debounced fetch for keyword search input
  const debouncedFetch = debounce(() => {
    fetchLogs(1);
  }, 300);

  // Watch text search for debounced changes
  watch([() => filter.search, () => filter.action], () => {
    debouncedFetch();
  });

  // Watch other filters for immediate updates
  watch([() => filter.module, () => filter.datefrom, () => filter.dateto, entriesPerPage], () => {
    fetchLogs(1);
  });

  // Watch view mode to save preferences
  watch(viewMode, (newVal) => {
    localStorage.setItem("trans_logs_view_mode", newVal);
  });

  // Reset Filters
  function resetFilters() {
    filter.search = "";
    filter.action = "";
    filter.module = "All";
    filter.datefrom = "";
    filter.dateto = "";
    fetchLogs(1);
    toast.info("Filters reset to default.");
  }

  // Change page handler
  function changePage(page: number) {
    fetchLogs(page);
  }

  // Print logs
  function printLogs() {
    window.print();
  }

  // Excel exporter
  function exportExcel() {
    const table = document.getElementById("printTable");
    if (table) {
      const workbook = XLSX.utils.table_to_book(table, { sheet: "tk_translogs" });
      XLSX.writeFile(workbook, "TK Access - TransLogs.xlsx");
      toast.success("Excel report exported successfully.");
    } else {
      toast.error("Failed to locate print table element.");
    }
  }

  onMounted(() => {
    fetchLogs(1);
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    dataList,
    filter,
    entriesPerPage,
    viewMode,
    stats,
    isDetailOpen,
    selectedLog,
    openDetailModal,
    closeDetailModal,
    fetchLogs,
    resetFilters,
    changePage,
    printLogs,
    exportExcel
  };
}
