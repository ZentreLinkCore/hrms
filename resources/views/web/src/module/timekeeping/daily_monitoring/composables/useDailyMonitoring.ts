import type { DailyMonitoringItem, DailyMonitoringFilters } from '../types/types.daily_monitoring';
import { ref, reactive, watch, onMounted, onUnmounted } from "vue";
import { useDailyMonitoringApi } from '../api/daily_monitoring.api';
import { useToast } from "vue-toastification";
import { debounce } from "@/src/utils/debounce";
import { mockEmployees } from "../../mockTimekeepingDb";

export function useDailyMonitoring() {
  const api = useDailyMonitoringApi();
  const toast = useToast();

  // Core States
  const activeTab = ref("dashboard"); // 'dashboard', 'board', 'dtr'
  const isLoading = ref<boolean>(false);

  // Active Employees list for dropdowns
  const activeEmployees = ref(mockEmployees.filter(e => e.status === 1));

  // --- Dashboard States ---
  const dashboardStats = ref({
    headcount: 0,
    checkedInRate: 0,
    present: 0,
    late: 0,
    absent: 0,
    leave: 0,
    underReview: 0
  });
  const exceptionsList = ref<DailyMonitoringItem[]>([]);
  const departmentBreakdown = ref<DailyMonitoringItem[]>([]);

  // --- Attendance Board States ---
  const boardList = ref<DailyMonitoringItem[]>([]);
  const boardSearchQuery = ref("");
  const boardSelectedDept = ref("All");
  const boardSelectedStatus = ref("All");
  const boardViewMode = ref(localStorage.getItem("dm_board_view_mode") || "table"); // 'table' or 'grid'

  // --- DTR Explorer States ---
  const selectedEmpId = ref(activeEmployees.value[0]?.empid || "");
  // Default date period: June 16, 2026 - June 30, 2026
  const dtrStartDate = ref("2026-06-16");
  const dtrEndDate = ref("2026-06-30");
  const dtrLogs = ref<DailyMonitoringItem[]>([]);
  const dtrSummary = ref({
    presentDays: 0,
    totalHours: 0,
    totalOt: 0,
    totalLate: 0,
    totalUt: 0
  });

  // --- DTR Adjustment Modal Form ---
  const isAdjustmentModalOpen = ref<boolean>(false);
  const adjustmentForm = reactive<Record<string, any>>({ empid: "",
    fullname: "",
    date: "",
    logType: "In", // 'In' or 'Out'
    time: "08:00 AM",
    reason: ""
  });
  const isAdjustmentSubmitting = ref<boolean>(false);

  // Debounced search for Attendance Board
  const debouncedFetchBoard = debounce(async () => {
    await fetchAttendanceBoard();
  }, 300);

  // Watchers for Attendance Board Filters
  watch([boardSearchQuery, boardSelectedDept, boardSelectedStatus], () => {
    debouncedFetchBoard();
  });

  // Watcher for view mode changes to persist in localStorage
  watch(boardViewMode, (newVal) => {
    localStorage.setItem("dm_board_view_mode", newVal);
  });

  // Watcher for DTR employee or date filters (immediate refetch)
  watch([selectedEmpId, dtrStartDate, dtrEndDate], () => {
    if (activeTab.value === "dtr") {
      fetchDtrReport();
    }
  });

  // Watcher for tab changes
  watch(activeTab, (newTab) => {
    if (newTab === "dashboard") {
      fetchDashboardData();
    } else if (newTab === "board") {
      fetchAttendanceBoard();
    } else if (newTab === "dtr") {
      fetchDtrReport();
    }
  });

  // --- Fetch Methods ---
  async function fetchDashboardData() {
    isLoading.value = true;
    try {
      const res = await api.getDashboardStats();
      dashboardStats.value = res.stats;
      exceptionsList.value = res.exceptions;
      departmentBreakdown.value = res.deptBreakdown;
    } catch (err) {
      console.error(err);
      toast.error("Failed to load dashboard metrics.");
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchAttendanceBoard() {
    isLoading.value = true;
    try {
      const res = await api.getAttendanceBoard({
        search: boardSearchQuery.value,
        department: boardSelectedDept.value,
        status: boardSelectedStatus.value
      });
      boardList.value = res.data;
    } catch (err) {
      console.error(err);
      toast.error("Failed to load attendance list.");
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchDtrReport() {
    if (!selectedEmpId.value) return;
    isLoading.value = true;
    try {
      const res = await api.getEmployeeDtr(selectedEmpId.value, dtrStartDate.value, dtrEndDate.value);
      dtrLogs.value = res.data;
      dtrSummary.value = res.summary;
    } catch (err) {
      console.error(err);
      toast.error("Failed to load employee DTR logs.");
    } finally {
      isLoading.value = false;
    }
  }

  // --- Actions ---
  function openAdjustmentModal(employeeId, prefilledDate = "") {
    const emp = activeEmployees.value.find(e => e.empid === employeeId) || activeEmployees.value[0];
    if (!emp) return;

    adjustmentForm.empid = emp.empid;
    adjustmentForm.fullname = emp.fullname;
    adjustmentForm.date = prefilledDate || new Date().toISOString().split("T")[0];
    adjustmentForm.logType = "In";
    adjustmentForm.time = "08:00 AM";
    adjustmentForm.reason = "";

    isAdjustmentModalOpen.value = true;
  }

  async function submitAdjustment() {
    if (!adjustmentForm.reason.trim()) {
      toast.warning("Please provide a reason for the adjustment.");
      return;
    }

    isAdjustmentSubmitting.value = true;
    try {
      const res = await api.submitAdjustment({ ...adjustmentForm });
      if (res.success) {
        toast.success(res.message);
        isAdjustmentModalOpen.value = false;
        
        // Refresh appropriate view
        if (activeTab.value === "dtr") {
          await fetchDtrReport();
        } else if (activeTab.value === "board") {
          await fetchAttendanceBoard();
        }
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to submit adjustment request.");
    } finally {
      isAdjustmentSubmitting.value = false;
    }
  }

  // Initialize
  onMounted(() => {
    fetchDashboardData();
  });

  onUnmounted(() => {
    debouncedFetchBoard.cancel();
  });

  return {
    activeTab,
    isLoading,
    activeEmployees,
    
    // Dashboard State
    dashboardStats,
    exceptionsList,
    departmentBreakdown,
    fetchDashboardData,

    // Board State
    boardList,
    boardSearchQuery,
    boardSelectedDept,
    boardSelectedStatus,
    boardViewMode,
    fetchAttendanceBoard,

    // DTR State
    selectedEmpId,
    dtrStartDate,
    dtrEndDate,
    dtrLogs,
    dtrSummary,
    fetchDtrReport,

    // Adjustment Modal
    isAdjustmentModalOpen,
    adjustmentForm,
    isAdjustmentSubmitting,
    openAdjustmentModal,
    submitAdjustment
  };
}
