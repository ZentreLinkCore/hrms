import type { ResolutionCenterItem, ResolutionCenterFilters } from '../types/types.resolution_center';
// State management composable for the Resolution Center module
import { ref, reactive, computed, onMounted, watch, onUnmounted } from "vue";
import { useResolutionCenterApi } from '../api/resolution_center.api';
import { useToast } from "vue-toastification";
import { debounce } from "@/src/utils/debounce";

export function useResolutionCenter() {
  const api = useResolutionCenterApi();
  const toast = useToast();

  // Core navigation state
  const activeTab = ref("exceptions"); // 'exceptions' or 'disputes'
  const isLoading = ref<boolean>(false);
  const isInitialLoading = ref<boolean>(true);

  // Stats summary counts
  const stats = ref({
    totalExceptions: 0,
    unresolvedExceptions: 0,
    totalDisputes: 0,
    pendingDisputes: 0,
    resolvedCases: 0,
    slaRate: 100.0
  });

  // Filter & Search states
  const searchQuery = ref("");
  const selectedUnit = ref("");
  const selectedSeverity = ref("");
  const selectedType = ref("");
  const selectedStatus = ref("Unresolved");
  const selectedPayPeriod = ref("all");
  const payPeriodOptions = ref<{ value: string; label: string }[]>([]);

  // Data lists
  const exceptionsList = ref<ResolutionCenterItem[]>([]);
  const disputesList = ref<ResolutionCenterItem[]>([]);

  // Pagination (client-side — the backend returns the full filtered list)
  const currentPage = ref(1);
  const perPage = ref(10);

  // Scanning simulation states
  const isScanning = ref<boolean>(false);
  const scanProgress = ref(0);
  const scanMessage = ref("");
  const isScanModalOpen = ref<boolean>(false);
  const scanForm = reactive<Record<string, any>>({
    period: "today",
    startDate: "",
    endDate: "",
    coverage: "entire_company",
    department: "",
    employeeSearch: ""
  });

  // Exception Resolution Form Modal State
  const isResolutionOpen = ref<boolean>(false);
  const selectedException = ref<ResolutionCenterItem | null>(null);
  const resolutionForm = reactive<Record<string, any>>({ strategy: "custom", // 'custom', 'ignore'
    punchIn: "",
    punchOut: "",
    remark: ""
  });

  // Dispute Details Dialog State
  const isDisputeDetailsOpen = ref<boolean>(false);
  const selectedDispute = ref<ResolutionCenterItem | null>(null);
  const disputeResponseText = ref("");
  const isDisputeSubmitting = ref<boolean>(false);

  // Debounced fetch execution to optimize query processing
  const debouncedFetchExceptions = debounce(async () => {
    await fetchExceptions();
  }, 300);

  const debouncedFetchDisputes = debounce(async () => {
    await fetchDisputes();
  }, 300);

  // Watchers to trigger re-fetch on filter changes
  watch(
    [searchQuery, selectedUnit, selectedSeverity, selectedType, selectedStatus, selectedPayPeriod],
    () => {
      currentPage.value = 1;
      if (activeTab.value === "exceptions") {
        debouncedFetchExceptions();
      }
    }
  );

  watch(
    [searchQuery, selectedUnit, selectedStatus, selectedPayPeriod],
    () => {
      currentPage.value = 1;
      if (activeTab.value === "disputes") {
        debouncedFetchDisputes();
      }
    }
  );

  // Watch tab switches to fetch corresponding data lists
  watch(activeTab, (newTab) => {
    searchQuery.value = "";
    selectedStatus.value = newTab === "exceptions" ? "Unresolved" : "Pending";
    selectedUnit.value = "";
    selectedSeverity.value = "";
    selectedType.value = "";
    currentPage.value = 1;

    if (newTab === "exceptions") {
      fetchExceptions();
    } else {
      fetchDisputes();
    }
  });

  // Fetch functions
  async function fetchPayPeriods() {
    try {
      const res = await api.getPayPeriods();
      const periods = Array.isArray(res) ? res : (res?.data || []);
      payPeriodOptions.value = periods;
    } catch (err) {
      console.error(err);
    }
  }

  async function fetchExceptions() {
    isLoading.value = true;
    try {
      const res = await api.getExceptions({
        search: searchQuery.value,
        unit: selectedUnit.value,
        severity: selectedSeverity.value,
        issue_type: selectedType.value,
        status: selectedStatus.value,
        pay_period_id: selectedPayPeriod.value
      });
      if (res.success) {
        exceptionsList.value = res.data;
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to load attendance exceptions.");
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchDisputes() {
    isLoading.value = true;
    try {
      const res = await api.getDisputes({
        search: searchQuery.value,
        unit: selectedUnit.value,
        status: selectedStatus.value,
        pay_period_id: selectedPayPeriod.value
      });
      if (res.success) {
        disputesList.value = res.data;
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to load employee disputes list.");
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchStats() {
    try {
      const res = await api.getStatistics();
      if (res.success) {
        stats.value = res.data;
      }
    } catch (err) {
      console.error(err);
    }
  }

  function openScanModal() {
    isScanModalOpen.value = true;
  }

  // Auto-Audit Scan Execution with custom scope & coverage payload
  async function runAuditScan() {
    if (isScanning.value) return;
    
    isScanModalOpen.value = false;
    isScanning.value = true;
    scanProgress.value = 0;
    scanMessage.value = "Initializing database validation scanners...";

    // Simulated progress increments
    const interval = setInterval(() => {
      scanProgress.value += Math.floor(Math.random() * 15) + 5;
      
      if (scanProgress.value >= 25 && scanProgress.value < 50) {
        scanMessage.value = "Checking employee punch logs & biometric database...";
      } else if (scanProgress.value >= 50 && scanProgress.value < 75) {
        scanMessage.value = "Comparing logs against calendar shift schedules...";
      } else if (scanProgress.value >= 75 && scanProgress.value < 95) {
        scanMessage.value = "Detecting grace period deviations & overtime variances...";
      }

      if (scanProgress.value >= 98) {
        scanProgress.value = 98;
      }
    }, 200);

    try {
      const res = await api.runAutoAuditScan({
        period: scanForm.period,
        startDate: scanForm.startDate,
        endDate: scanForm.endDate,
        coverage: scanForm.coverage,
        department: scanForm.department,
        employeeSearch: scanForm.employeeSearch
      });
      clearInterval(interval);
      scanProgress.value = 100;
      scanMessage.value = res.message;
      
      if (res.success) {
        if (res.added > 0) {
          toast.info(res.message);
        } else {
          toast.success(res.message);
        }
        // Refresh tables and count stats
        await fetchExceptions();
        await fetchStats();
      }
    } catch (err) {
      clearInterval(interval);
      console.error(err);
      toast.error("Auto-audit scanning failed.");
    } finally {
      setTimeout(() => {
        isScanning.value = false;
        scanProgress.value = 0;
        scanMessage.value = "";
      }, 1000);
    }
  }

  // Exceptions actions
  function openResolveModal(exception: ResolutionCenterItem | { [x: string]: any; id?: number | string | undefined; } | null) {
    selectedException.value = exception;
    resolutionForm.strategy = "custom";
    resolutionForm.punchIn = "";
    resolutionForm.punchOut = "";
    resolutionForm.remark = "";
    isResolutionOpen.value = true;
  }

  async function submitResolution() {
    if (resolutionForm.strategy === "custom") {
      if (!resolutionForm.punchIn || !resolutionForm.punchOut) {
        toast.warning("Please specify both clock-in and clock-out timestamps.");
        return;
      }
    }
    if (resolutionForm.strategy === "ignore" && !resolutionForm.remark.trim()) {
      toast.warning("Please input audit comments justifying why this exception is ignored.");
      return;
    }

    try {
      isLoading.value = true;
      const res = await api.resolveException(selectedException.value?.id, {
        strategy: resolutionForm.strategy,
        punchIn: resolutionForm.punchIn,
        punchOut: resolutionForm.punchOut,
        remark: resolutionForm.remark
      });

      if (res.success) {
        toast.success(`Exception ${selectedException.value?.id} successfully resolved.`);
        isResolutionOpen.value = false;
        await fetchExceptions();
        await fetchStats();
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to submit exception resolution.");
    } finally {
      isLoading.value = false;
    }
  }

  // Disputes actions
  function openDisputeDetails(dispute: ResolutionCenterItem | { [x: string]: any; id?: number | string | undefined; } | null) {
    selectedDispute.value = dispute;
    disputeResponseText.value = "";
    isDisputeDetailsOpen.value = true;
  }

  async function submitDisputeAction(status: string) {
    if ((status === "Rejected" || status === "Info Requested") && !disputeResponseText.value.trim()) {
      toast.warning(`Please specify comments/justification for setting status to ${status}.`);
      return;
    }

    isDisputeSubmitting.value = true;
    try {
      const payload = {
        remark: disputeResponseText.value.trim(),
        message: disputeResponseText.value.trim() ? disputeResponseText.value.trim() : null
      };

      const res = await api.processDispute(selectedDispute.value?.id, status, payload);
      if (res.success) {
        toast.success(`Dispute filing ${selectedDispute.value?.id} has been set to ${status}.`);
        selectedDispute.value = res.dispute; // Update the open dialog details
        disputeResponseText.value = ""; // Clear response text
        
        // If it was resolved, close or refresh
        if (status === "Approved" || status === "Rejected") {
          isDisputeDetailsOpen.value = false;
        }

        await fetchDisputes();
        await fetchStats();
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to process dispute status change.");
    } finally {
      isDisputeSubmitting.value = false;
    }
  }

  async function sendDisputeMessage() {
    if (!disputeResponseText.value.trim()) return;

    isDisputeSubmitting.value = true;
    try {
      const res = await api.processDispute(selectedDispute.value?.id, null, {
        message: disputeResponseText.value.trim()
      });
      if (res.success) {
        selectedDispute.value = res.dispute; // Update view
        disputeResponseText.value = ""; // Clear response input box
        toast.success("Comment sent successfully.");
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to post message comment.");
    } finally {
      isDisputeSubmitting.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = "";
    selectedUnit.value = "";
    selectedSeverity.value = "";
    selectedType.value = "";
    selectedStatus.value = activeTab.value === "exceptions" ? "Unresolved" : "Pending";
    selectedPayPeriod.value = "all";
    currentPage.value = 1;

    if (activeTab.value === "exceptions") {
      fetchExceptions();
    } else {
      fetchDisputes();
    }
  }

  // Client-side pagination — the backend returns the full filtered list per tab
  const activeList = computed(() =>
    activeTab.value === "exceptions" ? exceptionsList.value : disputesList.value
  );

  const paginatedExceptions = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return exceptionsList.value.slice(start, start + perPage.value);
  });

  const paginatedDisputes = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return disputesList.value.slice(start, start + perPage.value);
  });

  const totalPages = computed(() => Math.ceil(activeList.value.length / perPage.value) || 1);

  const paginationData = computed(() => {
    const total = activeList.value.length;
    const from = total ? (currentPage.value - 1) * perPage.value + 1 : 0;
    const to = Math.min(currentPage.value * perPage.value, total);
    return { from, to, total };
  });

  onMounted(async () => {
    isInitialLoading.value = true;
    await fetchPayPeriods();
    await Promise.all([fetchExceptions(), fetchDisputes(), fetchStats()]);
    isInitialLoading.value = false;
  });

  onUnmounted(() => {
    debouncedFetchExceptions.cancel();
    debouncedFetchDisputes.cancel();
  });

  return {
    activeTab,
    isLoading,
    isInitialLoading,
    stats,
    searchQuery,
    selectedUnit,
    selectedSeverity,
    selectedType,
    selectedStatus,
    selectedPayPeriod,
    payPeriodOptions,
    exceptionsList,
    disputesList,
    currentPage,
    perPage,
    paginatedExceptions,
    paginatedDisputes,
    totalPages,
    paginationData,
    isScanning,
    scanProgress,
    scanMessage,
    isScanModalOpen,
    scanForm,
    openScanModal,
    isResolutionOpen,
    selectedException,
    resolutionForm,
    isDisputeDetailsOpen,
    selectedDispute,
    disputeResponseText,
    isDisputeSubmitting,
    runAuditScan,
    openResolveModal,
    submitResolution,
    openDisputeDetails,
    submitDisputeAction,
    sendDisputeMessage,
    resetFilters,
    fetchExceptions,
    fetchDisputes
  };
}
