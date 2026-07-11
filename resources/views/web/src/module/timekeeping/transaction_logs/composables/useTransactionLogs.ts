import type { TransactionLogsItem, TransactionLogsFilters } from '../types/types.transaction_logs';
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
    data: [],
    from: 0,
    to: 0,
    total: 0,
    current_page: 1,
    last_page: 1
  });

  // Filter States
  const filter = reactive<Record<string, any>>({ action: "",
    module: "All",
    datefrom: "",
    dateto: ""
  });
  
  const entriesPerPage = ref("10");
  const viewMode = ref(localStorage.getItem("trans_logs_view_mode") || "table"); // 'table' or 'grid'

  // Summary Metrics calculated dynamically
  const stats = ref({
    totalAudits: 0,
    timesheetClosing: 0,
    adjustments: 0,
    biometricSyncs: 0
  });

  // Fetch logs with current parameters
  async function fetchLogs(page = 1) {
    isLoading.value = true;
    try {
      const res = await api.getTransLogs({
        action: filter.action,
        module: filter.module,
        datefrom: filter.datefrom,
        dateto: filter.dateto,
        page,
        entries: entriesPerPage.value
      });

      dataList.value = res.translog;
      if (res.stats) {
        stats.value = res.stats;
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
  watch(() => filter.action, () => {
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
    filter.action = "";
    filter.module = "All";
    filter.datefrom = "";
    filter.dateto = "";
    fetchLogs(1);
    toast.info("Filters reset to default.");
  }

  // Change page handler
  function changePage(page) {
    fetchLogs(page);
  }

  // Print logs
  function printLogs() {
    window.print();
  }

  // Excel exporter (matches legacy logic but updated for modern composable state)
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
    fetchLogs,
    resetFilters,
    changePage,
    printLogs,
    exportExcel
  };
}
