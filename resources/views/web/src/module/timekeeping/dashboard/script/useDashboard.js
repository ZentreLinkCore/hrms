import { ref, onMounted, computed } from "vue";
import { useApiRequest } from "./useApiRequest";

export function useDashboard() {
  const apiRequest = useApiRequest();

  // Reactive States
  const isLoading = ref(false);
  const metrics = ref({
    pendingShifts: 0,
    attendanceAdjustments: 0,
    unresolvedDiscrepancies: 0
  });
  const approvalQueue = ref([]);
  const clockedIn = ref([]);
  const alerts = ref([]);
  const shifts = ref([]);
  
  // Date State (Initialised to Current Mock Month: June 2026)
  const currentYear = ref(2026);
  const currentMonth = ref(5); // 0-indexed, so 5 is June
  const selectedDate = ref("2026-06-19");
  
  // Active Filter inside Approval Queue
  const searchQuery = ref("");
  const selectedFilterType = ref("all"); // 'all', 'Shift Swap', 'Missed Punch-In', 'Overtime Request'

  // Notifications State
  const notifications = ref([]);

  // Toast Notifications helper
  function triggerToast(message, type = "success") {
    const id = Date.now() + Math.random().toString(36).substr(2, 9);
    notifications.value.push({ id, message, type });
    setTimeout(() => {
      notifications.value = notifications.value.filter((n) => n.id !== id);
    }, 4000);
  }

  // Load dashboard items
  async function fetchDashboardData() {
    isLoading.value = true;
    try {
      const data = await apiRequest.getDashboardData();
      metrics.value = data.metrics;
      approvalQueue.value = data.approvalQueue;
      clockedIn.value = data.clockedIn;
      alerts.value = data.alerts;
      shifts.value = data.shifts;
    } catch (error) {
      console.error("Error loading dashboard data:", error);
      triggerToast("Failed to load dashboard data.", "error");
    } finally {
      isLoading.value = false;
    }
  }

  // Handle Approve Request
  async function approveRequest(id) {
    try {
      const res = await apiRequest.approveRequest(id);
      if (res.success) {
        // Find request to dynamically update metrics and feedback
        const req = approvalQueue.value.find((r) => r.id === id);
        if (req) {
          triggerToast(`Successfully approved ${req.employeeName}'s ${req.requestType} request.`, "success");
          
          // Decrement pending count
          if (req.requestType === "Shift Swap") {
            metrics.value.pendingShifts = Math.max(0, metrics.value.pendingShifts - 1);
          } else if (req.requestType === "Missed Punch-In") {
            metrics.value.attendanceAdjustments = Math.max(0, metrics.value.attendanceAdjustments - 1);
          }
        }
        
        // Remove from list
        approvalQueue.value = approvalQueue.value.filter((r) => r.id !== id);
      }
    } catch (error) {
      console.error(error);
      triggerToast("Error processing approval.", "error");
    }
  }

  // Handle Reject Request
  async function rejectRequest(id) {
    try {
      const res = await apiRequest.rejectRequest(id);
      if (res.success) {
        const req = approvalQueue.value.find((r) => r.id === id);
        if (req) {
          triggerToast(`Rejected ${req.employeeName}'s request.`, "warning");
          
          // Decrement counts
          if (req.requestType === "Shift Swap") {
            metrics.value.pendingShifts = Math.max(0, metrics.value.pendingShifts - 1);
          } else if (req.requestType === "Missed Punch-In") {
            metrics.value.attendanceAdjustments = Math.max(0, metrics.value.attendanceAdjustments - 1);
          }
        }
        
        // Remove from list
        approvalQueue.value = approvalQueue.value.filter((r) => r.id !== id);
      }
    } catch (error) {
      console.error(error);
      triggerToast("Error processing rejection.", "error");
    }
  }

  // Filtered Approval Queue Computed Value
  const filteredQueue = computed(() => {
    return approvalQueue.value.filter((item) => {
      const matchesSearch = item.employeeName.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                            item.employeeTitle.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                            item.details.toLowerCase().includes(searchQuery.value.toLowerCase());
      
      const matchesType = selectedFilterType.value === "all" || item.requestType === selectedFilterType.value;
      
      return matchesSearch && matchesType;
    });
  });

  // Shifts of Selected Date in Calendar
  const shiftsForSelectedDate = computed(() => {
    return shifts.value.filter((s) => s.date === selectedDate.value);
  });

  onMounted(() => {
    fetchDashboardData();
  });

  return {
    isLoading,
    metrics,
    approvalQueue,
    filteredQueue,
    clockedIn,
    alerts,
    shifts,
    selectedDate,
    currentYear,
    currentMonth,
    searchQuery,
    selectedFilterType,
    notifications,
    shiftsForSelectedDate,
    fetchDashboardData,
    approveRequest,
    rejectRequest,
    triggerToast
  };
}
