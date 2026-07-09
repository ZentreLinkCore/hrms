// State management composable for the Timesheet Adjustment module
import { ref, reactive, watch, computed, onMounted, onUnmounted } from "vue";
import { useApiRequest } from "./useApiRequest";
import { useToast } from "vue-toastification";
import { debounce } from "@/src/utils/debounce";

export function useTimesheetAdjustment() {
  const api = useApiRequest();
  const toast = useToast();

  // Navigation state
  const currentTab = ref("console"); // 'console' or 'reports'

  // Loaders
  const isLoading = ref(false);
  const isActionLoading = ref(false);

  // Data lists
  const adjustmentsList = ref([]);
  const employeesList = ref([]);

  // Stats Counters
  const statistics = reactive({
    total: 0,
    pending: 0,
    approved: 0,
    rejected: 0
  });

  // Filtering & Search
  const filters = reactive({
    search: "",
    status: "All",
    adjustment_type: "All"
  });

  // Modal Visibility & Item Selections
  const isDetailsModalOpen = ref(false);
  const selectedRequest = ref(null);
  
  const isNewRequestModalOpen = ref(false);
  
  // Alert/Confirm modal states
  const showConfirmApprove = ref(false);
  const showConfirmReject = ref(false);
  const actionRemarks = ref("");

  // Pagination state
  const currentPage = ref(1);
  const perPage = ref(10);

  const totalPages = computed(() => {
    return Math.ceil(adjustmentsList.value.length / perPage.value) || 1;
  });

  const paginatedAdjustments = computed(() => {
    const startIndex = (currentPage.value - 1) * perPage.value;
    const endIndex = startIndex + perPage.value;
    return adjustmentsList.value.slice(startIndex, endIndex);
  });

  const paginationData = computed(() => {
    const total = adjustmentsList.value.length;
    return {
      total: total,
      per_page: perPage.value,
      current_page: currentPage.value,
      last_page: totalPages.value,
      from: total === 0 ? 0 : (currentPage.value - 1) * perPage.value + 1,
      to: Math.min(currentPage.value * perPage.value, total)
    };
  });

  // Debounced search handler
  const debouncedFetch = debounce(() => {
    fetchAdjustments();
  }, 300);

  // Watch for filter changes (reset page to 1)
  watch(() => filters.search, () => {
    currentPage.value = 1;
    debouncedFetch();
  });

  watch(() => [filters.status, filters.adjustment_type], () => {
    currentPage.value = 1;
    fetchAdjustments();
  });

  // Fetch adjustments list
  async function fetchAdjustments() {
    isLoading.value = true;
    try {
      const res = await api.getAdjustments(filters);
      if (res.success) {
        adjustmentsList.value = res.data;
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to load timesheet adjustment records.");
    } finally {
      isLoading.value = false;
    }
  }

  // Fetch KPI statistics
  async function fetchStatistics() {
    try {
      const res = await api.getStatistics();
      if (res.success) {
        Object.assign(statistics, res.data);
      }
    } catch (err) {
      console.error(err);
    }
  }

  // Fetch employees list (for Filing In Behalf)
  async function fetchEmployees() {
    try {
      const res = await api.getEmployeesList();
      if (res.success) {
        employeesList.value = res.data;
      }
    } catch (err) {
      console.error(err);
    }
  }

  // Submit new request
  async function submitAdjustmentRequest(formData) {
    isActionLoading.value = true;
    try {
      const res = await api.createAdjustment(formData);
      if (res.success) {
        toast.success(`Adjustment ${res.data.id} filed successfully!`);
        isNewRequestModalOpen.value = false;
        await refreshAll();
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to submit adjustment request.");
    } finally {
      isActionLoading.value = false;
    }
  }

  // Open confirmation for Approval
  function triggerApprove(request) {
    selectedRequest.value = request;
    actionRemarks.value = "";
    showConfirmApprove.value = true;
  }

  // Process Approval
  async function confirmApproveRequest() {
    if (!selectedRequest.value) return;
    
    isActionLoading.value = true;
    try {
      const res = await api.approveAdjustment(selectedRequest.value.id, actionRemarks.value);
      if (res.success) {
        toast.success(`Adjustment request ${selectedRequest.value.id} has been Approved.`);
        showConfirmApprove.value = false;
        isDetailsModalOpen.value = false;
        await refreshAll();
      } else {
        toast.error(res.message || "Failed to approve request.");
      }
    } catch (err) {
      console.error(err);
      toast.error("Error processing approval.");
    } finally {
      isActionLoading.value = false;
    }
  }

  // Open confirmation for Rejection
  function triggerReject(request) {
    selectedRequest.value = request;
    actionRemarks.value = "";
    showConfirmReject.value = true;
  }

  // Process Rejection
  async function confirmRejectRequest() {
    if (!selectedRequest.value) return;

    if (!actionRemarks.value.trim()) {
      toast.warning("Please enter remarks/reason for rejection.");
      return;
    }
    
    isActionLoading.value = true;
    try {
      const res = await api.rejectAdjustment(selectedRequest.value.id, actionRemarks.value);
      if (res.success) {
        toast.success(`Adjustment request ${selectedRequest.value.id} has been Rejected.`);
        showConfirmReject.value = false;
        isDetailsModalOpen.value = false;
        await refreshAll();
      } else {
        toast.error(res.message || "Failed to reject request.");
      }
    } catch (err) {
      console.error(err);
      toast.error("Error processing rejection.");
    } finally {
      isActionLoading.value = false;
    }
  }

  // Select a request to view details
  function viewDetails(request) {
    selectedRequest.value = { ...request };
    isDetailsModalOpen.value = true;
  }

  // Close details modal
  function closeDetailsModal() {
    isDetailsModalOpen.value = false;
    selectedRequest.value = null;
  }

  // Refresh all dashboard statistics and table lists
  async function refreshAll() {
    await Promise.all([
      fetchAdjustments(),
      fetchStatistics(),
      fetchEmployees()
    ]);
  }

  onMounted(() => {
    refreshAll();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    currentTab,
    isLoading,
    isActionLoading,
    adjustmentsList,
    paginatedAdjustments,
    paginationData,
    currentPage,
    totalPages,
    employeesList,
    statistics,
    filters,
    selectedRequest,
    isDetailsModalOpen,
    isNewRequestModalOpen,
    showConfirmApprove,
    showConfirmReject,
    actionRemarks,
    fetchAdjustments,
    submitAdjustmentRequest,
    triggerApprove,
    confirmApproveRequest,
    triggerReject,
    confirmRejectRequest,
    viewDetails,
    closeDetailsModal,
    refreshAll
  };
}
