import type { ExceptionAlert, AttendanceBoardItem, DtrLog } from '../types/types.daily_monitoring';
import { ref, computed, watch, onMounted, onUnmounted } from "vue";
import { useDailyMonitoringApi } from '../api/daily_monitoring.api';
import { useToast } from "vue-toastification";
import { debounce } from "@/src/utils/debounce";

export function useDailyMonitoring() {
  const api = useDailyMonitoringApi();
  const toast = useToast();

  // Core States
  const activeTab = ref("dashboard"); // 'dashboard', 'board', 'dtr'
  const isLoading = ref<boolean>(false);

  // Active Employees list for dropdowns
  const activeEmployees = ref<any[]>([]);

  // Options for c-select components
  const employeeOptions = computed(() =>
    activeEmployees.value.map(e => ({
      label: `${e.fullname} (${e.empid})`,
      value: e.empid
    }))
  );

  const departmentOptions = [
    { label: "All Departments", value: "All" },
    { label: "Engineering", value: "Engineering" },
    { label: "HR", value: "HR" },
    { label: "Operations", value: "Operations" },
    { label: "Finance", value: "Finance" },
    { label: "Marketing", value: "Marketing" },
    { label: "Product", value: "Product" }
  ];

  const statusOptions = [
    { label: "All Statuses", value: "All" },
    { label: "Present / Clocked In", value: "Present" },
    { label: "Late", value: "Late" },
    { label: "Absent", value: "Absent" },
    { label: "On Leave", value: "Leave" },
    { label: "Under Review", value: "Under Review" }
  ];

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
  const exceptionsList = ref<ExceptionAlert[]>([]);
  const departmentBreakdown = ref<any[]>([]);

  // --- Attendance Board States ---
  const boardList = ref<AttendanceBoardItem[]>([]);
  const boardSearchQuery = ref("");
  const boardSelectedDept = ref("All");
  const boardSelectedStatus = ref("All");
  const boardViewMode = ref(localStorage.getItem("dm_board_view_mode") || "table"); // 'table' or 'grid'

  // --- Attendance Board Pagination ---
  const boardCurrentPage = ref(1);
  const boardPerPage = ref(10);

  const boardTotalItems = computed(() => boardList.value.length);

  const boardTotalPages = computed(() =>
    Math.ceil(boardTotalItems.value / boardPerPage.value) || 1
  );

  const boardPaginatedList = computed(() => {
    const start = (boardCurrentPage.value - 1) * boardPerPage.value;
    return boardList.value.slice(start, start + boardPerPage.value);
  });

  const boardPaginationData = computed(() => {
    const from = (boardCurrentPage.value - 1) * boardPerPage.value + 1;
    const to = Math.min(boardCurrentPage.value * boardPerPage.value, boardTotalItems.value);
    return {
      from: boardTotalItems.value > 0 ? from : 0,
      to: to,
      total: boardTotalItems.value,
      current_page: boardCurrentPage.value,
      last_page: boardTotalPages.value,
      per_page: boardPerPage.value
    };
  });

  const formatYmd = (date: Date) => {
    const year = date.getFullYear();
    const month = `${date.getMonth() + 1}`.padStart(2, "0");
    const day = `${date.getDate()}`.padStart(2, "0");
    return `${year}-${month}-${day}`;
  };

  // --- DTR Explorer States ---
  const selectedEmpId = ref(activeEmployees.value[0]?.empid || "");
  const dtrStartDate = ref("2026-01-01");
  const dtrEndDate = ref("2026-01-15");
  const selectedCutoffPeriod = ref<any[]>([new Date("2026-01-01T00:00:00+08:00"), new Date("2026-01-15T00:00:00+08:00")]);
  const dtrLogs = ref<DtrLog[]>([]);
  const dtrSummary = ref({
    presentDays: 0,
    totalHours: 0,
    totalOt: 0,
    totalLate: 0,
    totalUt: 0
  });

  const handlePeriodChanged = (params: any) => {
    if (params.period && Array.isArray(params.period) && params.period.length >= 2 && params.period[0] && params.period[1]) {
      dtrStartDate.value = params.period[0];
      dtrEndDate.value = params.period[1];
      const d1 = new Date(String(params.period[0]).replace(/-/g, "/"));
      const d2 = new Date(String(params.period[1]).replace(/-/g, "/"));
      selectedCutoffPeriod.value = [d1, d2];
    } else if (params.prev === "prev") {
      const start = new Date(dtrStartDate.value.replace(/-/g, "/"));
      const end = new Date(dtrEndDate.value.replace(/-/g, "/"));
      start.setDate(start.getDate() - 15);
      end.setDate(end.getDate() - 15);
      dtrStartDate.value = formatYmd(start);
      dtrEndDate.value = formatYmd(end);
      selectedCutoffPeriod.value = [start, end];
    } else if (params.next === "next") {
      const start = new Date(dtrStartDate.value.replace(/-/g, "/"));
      const end = new Date(dtrEndDate.value.replace(/-/g, "/"));
      start.setDate(start.getDate() + 15);
      end.setDate(end.getDate() + 15);
      dtrStartDate.value = formatYmd(start);
      dtrEndDate.value = formatYmd(end);
      selectedCutoffPeriod.value = [start, end];
    } else if (params.reload === "reload") {
      fetchDtrReport();
    }
  };

  // Debounced search for Attendance Board
  const debouncedFetchBoard = debounce(async () => {
    await fetchAttendanceBoard();
  }, 300);

  // Watchers for Attendance Board Filters (reset page to 1 on filter change)
  watch([boardSearchQuery, boardSelectedDept, boardSelectedStatus], () => {
    boardCurrentPage.value = 1;
    debouncedFetchBoard();
  });

  // Reset page if perPage changes
  watch(boardPerPage, () => {
    boardCurrentPage.value = 1;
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
      if (res.period?.period_start && res.period?.period_end) {
        dtrStartDate.value = res.period.period_start;
        dtrEndDate.value = res.period.period_end;
        const d1 = new Date(res.period.period_start.replace(/-/g, "/"));
        const d2 = new Date(res.period.period_end.replace(/-/g, "/"));
        selectedCutoffPeriod.value = [d1, d2];
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to load employee DTR logs.");
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchEmployees() {
    try {
      const res = await api.getEmployees();
      const emps = res.employees || res.data || res || [];
      activeEmployees.value = Array.isArray(emps) 
        ? emps.filter((e: any) => e.status === 1 || e.status === '1' || e.status === true)
        : [];
      if (activeEmployees.value.length > 0 && !selectedEmpId.value) {
        selectedEmpId.value = activeEmployees.value[0].empid;
      }
    } catch (err) {
      console.error("Failed to fetch active employees:", err);
    }
  }

  // Initialize
  onMounted(() => {
    fetchEmployees();
    fetchDashboardData();
  });

  onUnmounted(() => {
    debouncedFetchBoard.cancel();
  });

  return {
    activeTab,
    isLoading,
    activeEmployees,
    employeeOptions,
    departmentOptions,
    statusOptions,

    // Dashboard State
    dashboardStats,
    exceptionsList,
    departmentBreakdown,
    fetchDashboardData,

    // Board State
    boardList,
    boardPaginatedList,
    boardSearchQuery,
    boardSelectedDept,
    boardSelectedStatus,
    boardViewMode,
    boardCurrentPage,
    boardPerPage,
    boardTotalItems,
    boardTotalPages,
    boardPaginationData,
    fetchAttendanceBoard,

    // DTR State
    selectedEmpId,
    dtrStartDate,
    dtrEndDate,
    selectedCutoffPeriod,
    handlePeriodChanged,
    dtrLogs,
    dtrSummary,
    fetchDtrReport
  };
}