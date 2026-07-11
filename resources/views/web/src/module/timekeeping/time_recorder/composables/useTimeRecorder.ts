import type { TimeRecorderItem, TimeRecorderFilters } from '../types/types.time_recorder';
import { ref, reactive, computed, onMounted, onUnmounted, watch } from "vue";
import { useTimeRecorderApi } from '../api/time_recorder.api';
import { useToast } from "vue-toastification";
import { debounce } from "@/src/utils/debounce";

export function useTimeRecorder() {
  const api = useTimeRecorderApi();
  const toast = useToast();

  // Core Loading state
  const isLoading = ref<boolean>(false);

  // Digital Clock States
  const clockTime = ref("");
  const clockDate = ref("");
  let clockInterval = null;

  // Search States
  const searchQuery = ref("");
  const searchResults = ref<TimeRecorderItem[]>([]);
  const showDropdown = ref<boolean>(false);

  // Selection States
  const selectedEmployee = ref<TimeRecorderItem | null>(null);
  const selectedEmployeeLog = ref<TimeRecorderItem | null>(null);

  // List States
  const liveLogs = ref<TimeRecorderItem[]>([]);
  const todayAttendanceBoard = ref<TimeRecorderItem[]>([]);
  const boardSearchQuery = ref("");
  const boardStatusFilter = ref("All");

  // Helper: Format Time in hh:mm:ss A
  const formatClockTime = (date) => {
    return date.toLocaleTimeString("en-US", {
      hour: "2-digit",
      minute: "2-digit",
      second: "2-digit",
      hour12: true
    });
  };

  // Helper: Format Date in EEEE, MMMM d, yyyy
  const formatClockDate = (date) => {
    return date.toLocaleDateString("en-US", {
      weekday: "long",
      year: "numeric",
      month: "long",
      day: "numeric"
    });
  };

  // Helper: Format punch time in hh:mm AM/PM
  const getPunchTimeFormat = (date) => {
    let hours = date.getHours();
    const minutes = date.getMinutes();
    const ampm = hours >= 12 ? "PM" : "AM";
    hours = hours % 12;
    hours = hours ? hours : 12; // 0 should be 12
    const strMinutes = String(minutes).padStart(2, "0");
    const strHours = String(hours).padStart(2, "0");
    return `${strHours}:${strMinutes} ${ampm}`;
  };

  // Digital Clock ticking function
  const tick = () => {
    const now = new Date();
    clockTime.value = formatClockTime(now);
    clockDate.value = formatClockDate(now);
  };

  // Debounced search for employee search bar
  const debouncedSearch = debounce(async (query) => {
    if (!query.trim()) {
      searchResults.value = [];
      showDropdown.value = false;
      return;
    }
    try {
      const res = await api.searchEmployees(query);
      if (res.success) {
        searchResults.value = res.data;
        showDropdown.value = res.data.length > 0;
      }
    } catch (err) {
      console.error(err);
    }
  }, 200);

  // Watch search query to trigger search
  watch(searchQuery, (newVal) => {
    debouncedSearch(newVal);
  });

  // Load lists
  const fetchLogsAndBoard = async () => {
    try {
      const logsRes = await api.getLivePunches();
      if (logsRes.success) {
        liveLogs.value = logsRes.data;
      }
      
      const boardRes = await api.getTodayAttendance();
      if (boardRes.success) {
        todayAttendanceBoard.value = boardRes.data;
      }
    } catch (err) {
      console.error("Failed to load attendance metrics", err);
    }
  };

  // Select employee
  const selectEmployee = async (employee) => {
    selectedEmployee.value = employee;
    searchQuery.value = "";
    searchResults.value = [];
    showDropdown.value = false;
    
    // Load their log today
    isLoading.value = true;
    try {
      const res = await api.getTodayAttendance(employee.empid);
      if (res.success) {
        selectedEmployeeLog.value = res.data;
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to load employee log history.");
    } finally {
      isLoading.value = false;
    }
  };

  // Reset/Deselect employee
  const clearSelection = () => {
    selectedEmployee.value = null;
    selectedEmployeeLog.value = null;
    searchQuery.value = "";
  };

  // Clock In Action
  const handleClockIn = async () => {
    if (!selectedEmployee.value) return;
    
    isLoading.value = true;
    const now = new Date();
    const punchTime = getPunchTimeFormat(now);

    try {
      const res = await api.clockIn(selectedEmployee.value.empid, punchTime);
      if (res.success) {
        toast.success(`Clock-In punch successful for ${selectedEmployee.value.fullname} at ${punchTime}`);
        selectedEmployeeLog.value = res.data;
        await fetchLogsAndBoard();
      } else {
        toast.error(res.message || "Clock-In punch failed.");
      }
    } catch (err) {
      console.error(err);
      toast.error("An error occurred during Clock-In.");
    } finally {
      isLoading.value = false;
    }
  };

  // Clock Out Action
  const handleClockOut = async () => {
    if (!selectedEmployee.value) return;

    isLoading.value = true;
    const now = new Date();
    const punchTime = getPunchTimeFormat(now);

    try {
      const res = await api.clockOut(selectedEmployee.value.empid, punchTime);
      if (res.success) {
        toast.success(`Clock-Out punch successful for ${selectedEmployee.value.fullname} at ${punchTime}`);
        selectedEmployeeLog.value = res.data;
        await fetchLogsAndBoard();
      } else {
        toast.error(res.message || "Clock-Out punch failed.");
      }
    } catch (err) {
      console.error(err);
      toast.error("An error occurred during Clock-Out.");
    } finally {
      isLoading.value = false;
    }
  };

  // Computed filter for Today's Attendance Board (search and status filter)
  const filteredBoard = computed(() => {
    let board = [...todayAttendanceBoard.value];
    
    if (boardStatusFilter.value !== "All") {
      if (boardStatusFilter.value === "Present") {
        // Includes Present and Late and Under Review
        board = board.filter(
          (b) => b.status === "Present" || b.status === "Late" || b.status === "Under Review"
        );
      } else {
        board = board.filter((b) => b.status === boardStatusFilter.value);
      }
    }

    if (boardSearchQuery.value.trim()) {
      const q = boardSearchQuery.value.toLowerCase();
      board = board.filter(
        (b) =>
          b.fullname.toLowerCase().includes(q) ||
          b.empid.toLowerCase().includes(q) ||
          (b.unit && b.unit.toLowerCase().includes(q))
      );
    }

    return board;
  });

  onMounted(() => {
    // Start Ticking
    tick();
    clockInterval = setInterval(tick, 1000);

    // Initial Load of feed and board logs
    fetchLogsAndBoard();
  });

  onUnmounted(() => {
    // Clear Clock Interval
    if (clockInterval) {
      clearInterval(clockInterval);
    }
    // Cancel debounced search
    debouncedSearch.cancel();
  });

  return {
    isLoading,
    clockTime,
    clockDate,
    searchQuery,
    searchResults,
    showDropdown,
    selectedEmployee,
    selectedEmployeeLog,
    liveLogs,
    todayAttendanceBoard,
    boardSearchQuery,
    boardStatusFilter,
    
    selectEmployee,
    clearSelection,
    handleClockIn,
    handleClockOut,
    filteredBoard,
    refreshData: fetchLogsAndBoard
  };
}
