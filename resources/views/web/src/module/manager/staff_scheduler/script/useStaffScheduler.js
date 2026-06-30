import { ref, onMounted, watch, computed } from "vue";
import { useRoute } from "vue-router";
import { useApiRequest } from "./useApiRequest";

export function useStaffScheduler() {
  const route = useRoute();
  const apiRequest = useApiRequest();

  // Loading & State flags
  const isLoading = ref(false);
  const isError = ref(false);
  const errorMessage = ref("");
  
  // Data lists
  const employees = ref([]);
  const roster = ref({});
  const shiftsList = ref([]);
  const locationOptions = ref([]);
  
  const metrics = ref({
    totalScheduled: 0,
    workingToday: 0,
    onLeave: 0,
    restDay: 0,
    missingSchedule: 0,
    openShifts: 0
  });

  // Calendar parameters
  const activeDate = ref("2026-06-19"); // Default base date (June 2026)
  
  // Get view mode from localStorage or default to 'week'
  const initialViewMode = localStorage.getItem("staff_scheduler_view_mode") || "week";
  const viewMode = ref(initialViewMode);
  
  watch(viewMode, (newMode) => {
    localStorage.setItem("staff_scheduler_view_mode", newMode);
  });

  // Pagination
  const currentPage = ref(1);
  const entriesPerPage = ref(10);
  const pagination = ref({ current_page: 1, last_page: 1, total: 0, per_page: 10 });

  // Filters
  const searchQuery = ref("");
  const debouncedSearchQuery = ref("");
  const selectedDepartment = ref("all");
  const selectedShiftType = ref("");
  const selectedStatus = ref("");

  // Inspect detail drawer states
  const isSidePanelOpen = ref(false);
  const selectedShiftDetails = ref(null);
  const selectedShiftEmployee = ref(null);
  const selectedShiftDate = ref("");

  // Quick edit modal states
  const isAddModalOpen = ref(false);
  const editForm = ref({
    employeeId: "",
    date: "",
    shiftName: "Morning Shift",
    location: "Main Office",
    notes: "",
    status: "Published"
  });

  // Toast notifications state
  const notifications = ref([]);
  function triggerToast(message, type = "success") {
    const id = Date.now() + Math.random().toString(36).substring(2, 9);
    notifications.value.push({ id, message, type });
    setTimeout(() => {
      notifications.value = notifications.value.filter((n) => n.id !== id);
    }, 3000);
  }

  // Fetch roster schedules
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
        entries: entriesPerPage.value,
        team_only: 1
      });
      employees.value = res.employees || [];
      roster.value = res.roster || {};
      pagination.value = res.pagination || { current_page: 1, last_page: 1, total: 0, per_page: 10 };
    } catch (err) {
      console.error(err);
      isError.value = true;
      errorMessage.value = "Failed to load duty roster data.";
      triggerToast("Error retrieving roster.", "error");
    } finally {
      isLoading.value = false;
    }
  }

  // Fetch stats cards
  async function fetchMetricsData() {
    try {
      const data = await apiRequest.getMetrics({ 
        date: activeDate.value,
        team_only: 1
      });
      metrics.value = data;
    } catch (err) {
      console.error("Error loading metrics:", err);
    }
  }

  // Fetch shift types & locations
  async function fetchMetadata() {
    try {
      const sRes = await apiRequest.getShifts();
      shiftsList.value = sRes.shifts || [];
      const lRes = await apiRequest.getLocations();
      locationOptions.value = lRes.locations || [];
    } catch (err) {
      console.error("Error loading metadata:", err);
    }
  }

  // Watchers to trigger reload
  let searchTimeout = null;
  watch(searchQuery, (newVal) => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      debouncedSearchQuery.value = newVal;
    }, 300);
  });

  watch(
    [debouncedSearchQuery, selectedDepartment, activeDate, viewMode, currentPage, entriesPerPage],
    () => {
      fetchRosterData();
      fetchMetricsData();
    }
  );

  watch(
    [debouncedSearchQuery, selectedDepartment],
    () => {
      currentPage.value = 1;
    }
  );

  // Compute array of YYYY-MM-DD for the active period columns
  const activePeriodDays = computed(() => {
    const baseDate = new Date(activeDate.value);
    
    if (viewMode.value === "month") {
      // In this mockup, monthly view covers the current month of June 2026
      const year = baseDate.getFullYear();
      const month = baseDate.getMonth(); // 0-indexed
      const numDays = new Date(year, month + 1, 0).getDate();
      
      const days = [];
      for (let i = 1; i <= numDays; i++) {
        const dd = String(i).padStart(2, "0");
        const mm = String(month + 1).padStart(2, "0");
        days.push(`${year}-${mm}-${dd}`);
      }
      return days;
    } else {
      // Weekly view: 7 days starting from Sunday
      const dayOfWeek = baseDate.getDay();
      const sunday = new Date(baseDate);
      sunday.setDate(baseDate.getDate() - dayOfWeek);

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

  // Date label formatting (e.g. "Jun 15 – 21, 2026" or "June 2026")
  const activePeriodLabel = computed(() => {
    const baseDate = new Date(activeDate.value);
    const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    const shortMonths = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    
    if (viewMode.value === "month") {
      return `${months[baseDate.getMonth()]} ${baseDate.getFullYear()}`;
    } else {
      const days = activePeriodDays.value;
      if (days.length === 0) return "";
      
      const first = new Date(days[0]);
      const last = new Date(days[days.length - 1]);
      
      if (first.getMonth() === last.getMonth()) {
        return `${shortMonths[first.getMonth()]} ${first.getDate()} – ${last.getDate()}, ${first.getFullYear()}`;
      } else {
        return `${shortMonths[first.getMonth()]} ${first.getDate()} – ${shortMonths[last.getMonth()]} ${last.getDate()}, ${first.getFullYear()}`;
      }
    }
  });

  // Date Navigation handlers
  function navigateNext() {
    const d = new Date(activeDate.value);
    if (viewMode.value === "week") {
      d.setDate(d.getDate() + 7);
    } else {
      d.setMonth(d.getMonth() + 1);
    }
    activeDate.value = d.toISOString().split("T")[0];
  }

  function navigatePrev() {
    const d = new Date(activeDate.value);
    if (viewMode.value === "week") {
      d.setDate(d.getDate() - 7);
    } else {
      d.setMonth(d.getMonth() - 1);
    }
    activeDate.value = d.toISOString().split("T")[0];
  }

  function navigateToday() {
    activeDate.value = "2026-06-19";
  }

  // Quick edit modal
  function openAddModal(emp = null, date = "") {
    editForm.value = {
      employeeId: emp ? emp.id : (employees.value[0]?.id || ""),
      date: date || activeDate.value,
      shiftName: "Morning Shift",
      location: "Main Office",
      notes: "",
      status: "Published"
    };
    isAddModalOpen.value = true;
  }

  // Sidebar inspection
  function openShiftDetails(emp, date, details) {
    selectedShiftEmployee.value = emp;
    selectedShiftDate.value = date;
    selectedShiftDetails.value = details;
    isSidePanelOpen.value = true;
  }

  function closeShiftDetails() {
    isSidePanelOpen.value = false;
    selectedShiftEmployee.value = null;
    selectedShiftDate.value = "";
    selectedShiftDetails.value = null;
  }

  // Actions
  async function handleSaveShift(formData) {
    isLoading.value = true;
    try {
      const res = await apiRequest.saveShiftAssignment(formData.employeeId, formData.date, {
        shiftName: formData.shiftName,
        location: formData.location,
        notes: formData.notes,
        status: formData.status
      });
      
      if (res.success) {
        triggerToast("Duty schedule assigned successfully.", "success");
        isAddModalOpen.value = false;
        closeShiftDetails();
        await fetchRosterData();
        await fetchMetricsData();
      }
    } catch (e) {
      console.error(e);
      triggerToast("Failed to assign shift.", "error");
    } finally {
      isLoading.value = false;
    }
  }

  async function handleDeleteShift(employeeId, date) {
    if (!confirm("Are you sure you want to delete this shift assignment?")) return;
    isLoading.value = true;
    try {
      const res = await apiRequest.deleteShiftAssignment(employeeId, date);
      if (res.success) {
        triggerToast("Shift assignment deleted.", "info");
        closeShiftDetails();
        await fetchRosterData();
        await fetchMetricsData();
      }
    } catch (e) {
      console.error(e);
      triggerToast("Failed to delete shift.", "error");
    } finally {
      isLoading.value = false;
    }
  }

  async function handleDragStart(employeeId, date, shift) {
    // Storing drag parameters
    return { employeeId, date, shift };
  }

  async function handleDrop(sourceEmpId, sourceDate, targetEmpId, targetDate) {
    if (sourceEmpId === targetEmpId && sourceDate === targetDate) return;
    isLoading.value = true;
    try {
      const res = await apiRequest.swapShifts(sourceEmpId, sourceDate, targetEmpId, targetDate);
      if (res.success) {
        const emp1 = employees.value.find((e) => e.id === sourceEmpId);
        const emp2 = employees.value.find((e) => e.id === targetEmpId);
        triggerToast(`Swapped shifts between ${emp1?.name || sourceEmpId} and ${emp2?.name || targetEmpId}.`, "success");
        await fetchRosterData();
        await fetchMetricsData();
      }
    } catch (e) {
      console.error(e);
      triggerToast("Failed to swap schedules.", "error");
    } finally {
      isLoading.value = false;
    }
  }

  async function publishRoster() {
    const days = activePeriodDays.value;
    const start = days[0];
    const end = days[days.length - 1];
    
    isLoading.value = true;
    try {
      const res = await apiRequest.publishDraftSchedules(start, end);
      if (res.success) {
        triggerToast(`Roster published successfully! ${res.count} draft schedules activated.`, "success");
        await fetchRosterData();
        await fetchMetricsData();
      }
    } catch (e) {
      console.error(e);
      triggerToast("Error publishing roster.", "error");
    } finally {
      isLoading.value = false;
    }
  }

  function exportRoster() {
    triggerToast("Roster file downloaded successfully.", "success");
  }

  onMounted(() => {
    fetchMetadata();
    fetchRosterData();
    fetchMetricsData();
  });

  return {
    isLoading,
    isError,
    errorMessage,
    employees,
    roster,
    shiftsList,
    locationOptions,
    metrics,
    activeDate,
    viewMode,
    currentPage,
    pagination,
    searchQuery,
    selectedDepartment,
    selectedShiftType,
    selectedStatus,
    isSidePanelOpen,
    selectedShiftDetails,
    selectedShiftEmployee,
    selectedShiftDate,
    isAddModalOpen,
    editForm,
    notifications,
    activePeriodDays,
    activePeriodLabel,
    triggerToast,
    navigateNext,
    navigatePrev,
    navigateToday,
    openAddModal,
    openShiftDetails,
    closeShiftDetails,
    handleSaveShift,
    handleDeleteShift,
    handleDragStart,
    handleDrop,
    publishRoster,
    exportRoster,
    apiRequest // Expose raw client requests if needed
  };
}
