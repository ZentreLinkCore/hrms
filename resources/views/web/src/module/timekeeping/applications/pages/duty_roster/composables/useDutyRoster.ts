import type { DutyRosterItem, DutyRosterFilters } from '../types/types.duty_roster';
import { ref, onMounted, watch, computed, unref } from "vue";
import { useRoute } from "vue-router";
import { useDutyRosterApi } from '../api/duty_roster.api';

export function useDutyRoster() {
  const route = useRoute();
  const apiRequest = useDutyRosterApi();

  // Loading, Errors, Empty States
  const isLoading = ref<boolean>(false);
  const isError = ref<boolean>(false);
  const errorMessage = ref("");
  
  // Data States
  const employees = ref<DutyRosterItem[]>([]);
  const roster = ref({});
  const metrics = ref({
    totalScheduled: 0,
    workingToday: 0,
    onLeave: 0,
    restDay: 0,
    missingSchedule: 0,
    openShifts: 0
  });

  // Navigation and Layout States
  const activeDate = ref("2026-06-19"); // Default base date (simulating mid-June 2026)
  const viewMode = ref("week"); // 'week' or 'month'

  // Pagination States
  const currentPage = ref(1);
  const entriesPerPage = ref(10);
  const pagination = ref({ current_page: 1, last_page: 1, total: 0, per_page: 10 });

  // Filter States
  const searchQuery = ref("");
  const debouncedSearchQuery = ref("");
  const selectedDepartment = ref("");
  const selectedTeam = ref("");
  const selectedPosition = ref("");
  const selectedLocation = ref("");
  const selectedShiftType = ref("");
  const selectedStatus = ref("");

  // Details Side Panel State
  const isSidePanelOpen = ref<boolean>(false);
  const selectedShiftDetails = ref<DutyRosterItem | null>(null);
  const selectedShiftEmployee = ref<DutyRosterItem | null>(null);
  const selectedShiftDate = ref("");

  // Shifts List State
  const shiftsList = ref<DutyRosterItem[]>([]);

  // Add / Edit Modal State
  const isAddModalOpen = ref<boolean>(false);
  const editForm = ref({
    employeeId: "",
    date: "",
    shiftName: "Morning Shift",
    shiftCode: "MORN",
    location: "Main Office",
    status: "Scheduled",
    supervisor: "James Harrison",
    notes: ""
  });

  // Drag and Drop State
  const draggedShift = ref<DutyRosterItem | null>(null);

  // Toast Notifications State
  const notifications = ref<DutyRosterItem[]>([]);

  function triggerToast(message, type = "success") {
    const id = Date.now() + Math.random().toString(36).substring(2, 9);
    notifications.value.push({ id, message, type });
    setTimeout(() => {
      notifications.value = notifications.value.filter((n) => n.id !== id);
    }, 4000);
  }

  // Fetch roster schedules based on current filters
  async function fetchRosterData() {
    isLoading.value = true;
    isError.value = false;
    try {
      const res = await apiRequest.getRosterData({
        search: debouncedSearchQuery.value,
        department: selectedDepartment.value,
        startDate: activePeriodDays.value[0],
        endDate: activePeriodDays.value[activePeriodDays.value.length - 1],
        page: currentPage.value,
        entries: entriesPerPage.value
      });
      employees.value = res.employees || [];
      roster.value = res.roster || {};
      pagination.value = res.pagination || { current_page: 1, last_page: 1, total: 0, per_page: 10 };
    } catch (err) {
      console.error(err);
      isError.value = true;
      errorMessage.value = "Failed to retrieve duty roster data from server.";
      triggerToast("Error loading roster data.", "error");
    } finally {
      isLoading.value = false;
    }
  }

  // Fetch summary cards data
  async function fetchMetricsData() {
    try {
      const data = await apiRequest.getMetrics({ date: activeDate.value });
      metrics.value = data;
    } catch (err) {
      console.error("Error loading metrics:", err);
    }
  }

  // Fetch list of shifts from backend
  async function fetchShiftsData() {
    try {
      const res = await apiRequest.getShifts();
      shiftsList.value = res.shifts || [];
    } catch (err) {
      console.error("Error loading shifts list:", err);
    }
  }

  // Debounce search input changes
  let searchTimeout = null;
  watch(searchQuery, (newVal) => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      debouncedSearchQuery.value = newVal;
    }, 300);
  });

  // Refetch when filters, date, or page changes
  watch(
    [debouncedSearchQuery, selectedDepartment, activeDate, viewMode, currentPage, entriesPerPage],
    () => {
      fetchRosterData();
      fetchMetricsData();
    }
  );

  // Reset page to 1 when filters change
  watch(
    [debouncedSearchQuery, selectedDepartment],
    () => {
      currentPage.value = 1;
    }
  );

  // Computed: Array of YYYY-MM-DD strings for the active schedule grid columns
  const activePeriodDays = computed(() => {
    if (viewMode.value === "month") {
      // Return June 1st to June 30th, 2026
      const days = [];
      const pad = (n) => (n < 10 ? "0" + n : n);
      for (let i = 1; i <= 30; i++) {
        days.push(`2026-06-${pad(i)}`);
      }
      return days;
    } else {
      // Return 7 days of the week containing activeDate
      const date = new Date(activeDate.value);
      const dayOfWeek = date.getDay(); // 0 is Sunday, 6 is Saturday
      const sunday = new Date(date);
      sunday.setDate(date.getDate() - dayOfWeek);

      const days = [];
      for (let i = 0; i < 7; i++) {
        const temp = new Date(sunday);
        temp.setDate(sunday.getDate() + i);
        const yyyy = temp.getFullYear();
        const mm = String(temp.getMonth() + 1).padStart(2, "0");
        const dd = String(temp.getDate()).padStart(2, "0");
        days.push(`${yyyy}-${mm}-${dd}`);
      }
      return days;
    }
  });

  // Navigation Handlers
  function navigateNext() {
    const d = new Date(activeDate.value);
    if (viewMode.value === "week") {
      d.setDate(d.getDate() + 7);
    } else {
      // Month navigation - in our mock, we stick to June 2026
      triggerToast("Mock view restricted to June 2026 schedule data.", "warning");
      return;
    }
    activeDate.value = d.toISOString().split("T")[0];
  }

  // Navigation Handlers
  function navigatePrev() {
    const d = new Date(activeDate.value);
    if (viewMode.value === "week") {
      d.setDate(d.getDate() - 7);
    } else {
      triggerToast("Mock view restricted to June 2026 schedule data.", "warning");
      return;
    }
    activeDate.value = d.toISOString().split("T")[0];
  }

  function navigateToday() {
    activeDate.value = "2026-06-19";
  }

  // Drag and Drop Handlers
  function handleDragStart(employeeId, date, shift) {
    if (!shift) return;
    draggedShift.value = { employeeId, date, shift };
  }

  async function handleDrop(targetEmployeeId, targetDate) {
    if (!draggedShift.value) return;

    const source = draggedShift.value;
    draggedShift.value = null;

    // Guard: Dropped on same cell
    if (source.employeeId === targetEmployeeId && source.date === targetDate) {
      return;
    }

    const sourceEmp = employees.value.find((e) => e.id === source.employeeId);
    const targetEmp = employees.value.find((e) => e.id === targetEmployeeId);

    // If source employee is different from target employee: Trigger Swap
    if (source.employeeId !== targetEmployeeId) {
      isLoading.value = true;
      try {
        const res = await apiRequest.swapShifts(source.employeeId, source.date, targetEmployeeId, targetDate);
        if (res.success) {
          triggerToast(`Successfully swapped shifts between ${sourceEmp?.name} and ${targetEmp?.name}.`, "success");
          await fetchRosterData();
          await fetchMetricsData();
        } else {
          triggerToast(res.error || "Failed to swap shifts", "error");
        }
      } catch (e) {
        console.error(e);
        triggerToast("Error swapping shifts.", "error");
      } finally {
        isLoading.value = false;
      }
    } else {
      // Same employee, different day: Reassign (move shift to target date, and remove from old date)
      isLoading.value = true;
      try {
        const shiftContent = source.shift;
        // Save to new date
        await apiRequest.saveShiftAssignment(source.employeeId, targetDate, shiftContent);
        // Delete from old date
        await apiRequest.deleteShiftAssignment(source.employeeId, source.date);
        
        triggerToast(`Moved ${sourceEmp?.name}'s shift to ${targetDate}.`, "success");
        await fetchRosterData();
        await fetchMetricsData();
      } catch (e) {
        console.error(e);
        triggerToast("Error moving shift assignment.", "error");
      } finally {
        isLoading.value = false;
      }
    }
  }

  // Sidebar Inspect Dialog Actions
  function openShiftDetails(employee, date, shift) {
    selectedShiftEmployee.value = employee;
    selectedShiftDate.value = date;
    selectedShiftDetails.value = shift || {
      shiftName: "Unassigned / Missing",
      shiftCode: "NONE",
      timeRange: "N/A",
      location: "N/A",
      status: "Missing Schedule",
      supervisor: "Unassigned",
      notes: "No duty schedule assigned for this day.",
      history: []
    };
    isSidePanelOpen.value = true;
  }

  function closeShiftDetails() {
    isSidePanelOpen.value = false;
    selectedShiftDetails.value = null;
    selectedShiftEmployee.value = null;
  }

  // Create or Update from Details Dialog / Add Modal
  function openAddModal(employee = null, date = "") {
    editForm.value = {
      employeeId: employee ? employee.id : (employees.value[0]?.id || ""),
      date: date || activeDate.value,
      shiftName: shiftsList.value[0]?.name || "Morning Shift",
      shiftCode: "MORN",
      location: employee ? employee.location : "Main Office",
      status: "Scheduled",
      supervisor: "James Harrison",
      notes: ""
    };
    isAddModalOpen.value = true;
  }

  async function handleSaveShift(formData) {
    const data = unref(formData);
    isAddModalOpen.value = false;
    isLoading.value = true;
    try {
      // Map shift name to code helper dynamically
      const nameLower = (data.shiftName || "").toLowerCase();
      let code = "MORN";
      if (nameLower.includes("night")) {
        code = "NGHT";
      } else if (nameLower.includes("rest")) {
        code = "REST";
      } else if (nameLower.includes("leave")) {
        code = "LEAV";
      } else if (nameLower.includes("wfh") || nameLower.includes("home")) {
        code = "WFH";
      }

      const statusMap = {
        "REST": "Rest Day",
        "LEAV": "Leave",
        "WFH": "WFH"
      };
      const status = statusMap[code] || data.status;

      await apiRequest.saveShiftAssignment(data.employeeId, data.date, {
        shiftName: data.shiftName,
        shiftCode: code,
        location: data.location,
        status: status,
        supervisor: data.supervisor,
        notes: data.notes
      });

      triggerToast("Schedule assignment saved successfully.", "success");
      await fetchRosterData();
      await fetchMetricsData();

      // If updating active inspected detail
      if (isSidePanelOpen.value && selectedShiftEmployee.value?.id === data.employeeId && selectedShiftDate.value === data.date) {
        // Refetch and update inspected details
        const updated = roster.value[data.employeeId]?.[data.date];
        if (updated) selectedShiftDetails.value = updated;
      }
    } catch (e) {
      console.error(e);
      triggerToast("Failed to save schedule assignment.", "error");
    } finally {
      isLoading.value = false;
    }
  }

  async function handleDeleteShift(employeeId, date) {
    closeShiftDetails();
    isLoading.value = true;
    try {
      await apiRequest.deleteShiftAssignment(employeeId, date);
      triggerToast("Schedule assignment removed successfully.", "success");
      await fetchRosterData();
      await fetchMetricsData();
    } catch (e) {
      console.error(e);
      triggerToast("Failed to remove assignment.", "error");
    } finally {
      isLoading.value = false;
    }
  }

  // Trigger export action mock
  function exportRoster() {
    triggerToast("Roster spreadsheet exported successfully (CSV format).", "success");
  }

  onMounted(() => {
    fetchRosterData();
    fetchMetricsData();
    fetchShiftsData();
  });

  return {
    isLoading,
    isError,
    errorMessage,
    employees,
    roster,
    currentPage,
    entriesPerPage,
    pagination,
    metrics,
    activeDate,
    viewMode,
    activePeriodDays,
    searchQuery,
    selectedDepartment,
    selectedTeam,
    selectedPosition,
    selectedLocation,
    selectedShiftType,
    selectedStatus,
    isSidePanelOpen,
    selectedShiftDetails,
    selectedShiftEmployee,
    selectedShiftDate,
    isAddModalOpen,
    editForm,
    draggedShift,
    notifications,
    triggerToast,
    navigateNext,
    navigatePrev,
    navigateToday,
    handleDragStart,
    handleDrop,
    openShiftDetails,
    closeShiftDetails,
    openAddModal,
    handleSaveShift,
    handleDeleteShift,
    exportRoster,
    shiftsList
  };
}
