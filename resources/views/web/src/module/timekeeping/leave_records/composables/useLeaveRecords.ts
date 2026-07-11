import type { LeaveRecordsItem, LeaveRecordsFilters } from '../types/types.leave_records';
// State management composable for the Leave Records module
import { ref, reactive, computed, onMounted, watch, onUnmounted } from "vue";
import { useLeaveRecordsApi } from '../api/leave_records.api';
import { useToast } from "vue-toastification";
import { debounce } from "@/src/utils/debounce";

export function useLeaveRecords() {
  const api = useLeaveRecordsApi();
  const toast = useToast();

  // Core States
  const activeTab = ref("balance"); // 'balance' or 'usage'
  const isLoading = ref<boolean>(false);

  // Filters & Search
  const searchQuery = ref("");
  const selectedDepartment = ref("");
  const selectedEmployeeType = ref("");
  const selectedLeaveType = ref("");
  const selectedStatus = ref("");

  // Paginated/Filtered data
  const balancesList = ref<LeaveRecordsItem[]>([]);
  const usageList = ref<LeaveRecordsItem[]>([]);

  // Pagination
  const currentPage = ref(1);
  const perPage = ref(10);

  // Modal Dialogs
  const isAdjustModalOpen = ref<boolean>(false);
  const isHistoryLedgerOpen = ref<boolean>(false);
  const selectedEmployee = ref<LeaveRecordsItem | null>(null);
  const ledgerHistory = ref<LeaveRecordsItem[]>([]);

  // Adjustment Form Form State
  const adjustmentForm = reactive<Record<string, any>>({ empid: "",
    leaveType: "VL",
    operation: "Add",
    amount: "",
    comments: ""
  });

  // Watchers to trigger re-fetch and reset page
  const debouncedFetchBalances = debounce(async () => {
    await fetchBalances();
  }, 300);

  const debouncedFetchUsage = debounce(async () => {
    await fetchUsage();
  }, 300);

  watch([searchQuery, selectedDepartment, selectedEmployeeType], () => {
    currentPage.value = 1;
    if (activeTab.value === "balance") {
      debouncedFetchBalances();
    }
  });

  watch([searchQuery, selectedLeaveType, selectedStatus], () => {
    currentPage.value = 1;
    if (activeTab.value === "usage") {
      debouncedFetchUsage();
    }
  });

  watch(activeTab, (newTab) => {
    currentPage.value = 1;
    searchQuery.value = "";
    if (newTab === "balance") {
      fetchBalances();
    } else {
      fetchUsage();
    }
  });

  // Fetch logic
  async function fetchBalances() {
    isLoading.value = true;
    try {
      const res = await api.getLeaveBalances({
        search: searchQuery.value,
        department: selectedDepartment.value,
        employeeType: selectedEmployeeType.value
      });
      balancesList.value = res.data;
    } catch (err) {
      console.error(err);
      toast.error("Failed to load leave balances list.");
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchUsage() {
    isLoading.value = true;
    try {
      const res = await api.getLeaveUsage({
        search: searchQuery.value,
        leaveType: selectedLeaveType.value,
        status: selectedStatus.value
      });
      usageList.value = res.data;
    } catch (err) {
      console.error(err);
      toast.error("Failed to load leave usage log.");
    } finally {
      isLoading.value = false;
    }
  }

  // Stats Card Calculations
  const stats = computed(() => {
    // Total Allocated VL YTD
    const totalVL = balancesList.value.reduce((sum, item) => sum + item.vl, 0);
    const totalSL = balancesList.value.reduce((sum, item) => sum + item.sl, 0);
    const totalEL = balancesList.value.reduce((sum, item) => sum + item.el, 0);
    const totalOthers = balancesList.value.reduce((sum, item) => sum + item.other, 0);
    const totalCreditsAllocated = totalVL + totalSL + totalEL + totalOthers;

    // Leaves taken (Approved logs)
    const approvedUsage = usageList.value.filter(item => item.status === "Approved");
    const totalAvailedDays = approvedUsage.reduce((sum, item) => sum + item.days, 0);

    // Pending applications count
    const pendingCount = usageList.value.filter(item => item.status === "Pending").length;

    return {
      allocated: parseFloat(totalCreditsAllocated.toFixed(1)),
      availed: parseFloat(totalAvailedDays.toFixed(1)),
      pending: pendingCount,
      headcount: balancesList.value.length
    };
  });

  // Unique lists for filtering dropdowns
  const uniqueDepartments = computed(() => {
    return ["All", "Engineering", "HR", "Product", "Finance", "Operations", "Marketing"];
  });

  const uniqueEmployeeTypes = computed(() => {
    return ["All", "Regular", "Contractual"];
  });

  // Pagination computations
  const totalItems = computed(() => {
    return activeTab.value === "balance" ? balancesList.value.length : usageList.value.length;
  });

  const totalPages = computed(() => {
    return Math.ceil(totalItems.value / perPage.value) || 1;
  });

  const paginatedData = computed(() => {
    const startIndex = (currentPage.value - 1) * perPage.value;
    const endIndex = startIndex + perPage.value;
    const items = activeTab.value === "balance" ? balancesList.value : usageList.value;
    return items.slice(startIndex, endIndex);
  });

  // Pagination Object to match global Pagination or custom CenterPagination component
  const paginationData = computed(() => {
    return {
      total: totalItems.value,
      per_page: perPage.value,
      current_page: currentPage.value,
      last_page: totalPages.value,
      from: (currentPage.value - 1) * perPage.value + 1,
      to: Math.min(currentPage.value * perPage.value, totalItems.value)
    };
  });

  // Actions
  function resetFilters() {
    searchQuery.value = "";
    selectedDepartment.value = "";
    selectedEmployeeType.value = "";
    selectedLeaveType.value = "";
    selectedStatus.value = "";
    currentPage.value = 1;
    if (activeTab.value === "balance") {
      fetchBalances();
    } else {
      fetchUsage();
    }
  }

  // Modals operations
  function openAdjustModal(employee: LeaveRecordsItem) {
    selectedEmployee.value = employee;
    adjustmentForm.empid = employee.empid;
    adjustmentForm.leaveType = "VL";
    adjustmentForm.operation = "Add";
    adjustmentForm.amount = "";
    adjustmentForm.comments = "";
    isAdjustModalOpen.value = true;
  }

  async function submitAdjustment() {
    const amt = parseFloat(adjustmentForm.amount);
    if (isNaN(amt) || amt <= 0) {
      toast.warning("Please specify a valid credits amount.");
      return;
    }
    if (!adjustmentForm.comments.trim()) {
      toast.warning("Please enter adjustment justification remarks.");
      return;
    }

    try {
      isLoading.value = true;
      const res = await api.adjustCredits({
        empid: adjustmentForm.empid,
        leaveType: adjustmentForm.leaveType,
        operation: adjustmentForm.operation,
        amount: amt,
        comments: adjustmentForm.comments,
        operator: "Timekeeper Admin"
      });

      if (res.success) {
        toast.success(`Successfully adjusted ${adjustmentForm.leaveType} credits for ${selectedEmployee.value?.fullname}`);
        isAdjustModalOpen.value = false;
        // Re-fetch list to sync updated balances
        await fetchBalances();
      }
    } catch (err) {
      console.error(err);
      const message = err instanceof Error ? err.message : "Failed to submit credit adjustments.";
      toast.error(message);
    } finally {
      isLoading.value = false;
    }
  }

  async function openHistoryLedger(employee: LeaveRecordsItem) {
    selectedEmployee.value = employee;
    try {
      isLoading.value = true;
      const history = await api.getLedgerHistory(employee.empid);
      ledgerHistory.value = history;
      isHistoryLedgerOpen.value = true;
    } catch (err) {
      console.error(err);
      toast.error("Failed to load adjustment history logs.");
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(() => {
    fetchBalances();
    // Warm up usage logs too so stats calculations are ready on load
    fetchUsage();
  });

  onUnmounted(() => {
    debouncedFetchBalances.cancel();
    debouncedFetchUsage.cancel();
  });

  return {
    activeTab,
    isLoading,
    searchQuery,
    selectedDepartment,
    selectedEmployeeType,
    selectedLeaveType,
    selectedStatus,
    balancesList,
    usageList,
    currentPage,
    perPage,
    totalPages,
    paginatedData,
    paginationData,
    isAdjustModalOpen,
    isHistoryLedgerOpen,
    selectedEmployee,
    ledgerHistory,
    adjustmentForm,
    uniqueDepartments,
    uniqueEmployeeTypes,
    stats,
    resetFilters,
    openAdjustModal,
    submitAdjustment,
    openHistoryLedger,
    fetchBalances,
    fetchUsage
  };
}
