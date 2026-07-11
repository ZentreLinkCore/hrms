import type { LeaveConversionItem, LeaveConversionFilters } from '../types/types.leave_conversion';
// State management composable for the Leave Conversion module
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useLeaveConversionApi } from '../api/leave_conversion.api';
import { useToast } from "vue-toastification";

export function useLeaveConversion() {
  const api = useLeaveConversionApi();
  const toast = useToast();

  // Core States
  const currentTab = ref("employee"); // 'employee' or 'admin'
  const isLoading = ref<boolean>(false);
  const isActionLoading = ref<boolean>(false);

  // Period & Logged-In User Information
  const activePeriod = ref({
    id: "",
    title: "Loading Conversion Period...",
    range: "",
    status: "Closed",
    maxConvertibleCredits: 10,
    minLeaveRetain: 5
  });

  const employeeProfile = ref<{
    empid: string;
    fullname: string;
    position: string;
    unit: string;
    dailyRate: number;
    balances: Record<string, number>;
  }>({
    empid: "",
    fullname: "",
    position: "",
    unit: "",
    dailyRate: 0,
    balances: { vacation: 0, sick: 0 }
  });

  // HR Admin lists
  const allEmployees = ref<LeaveConversionItem[]>([]);
  const requestsList = ref<LeaveConversionItem[]>([]);
  const leaveTypesList = ref<LeaveConversionItem[]>([]);
  const leaveTypeAuditLogs = ref<LeaveConversionItem[]>([]);

  // Form State (Employee View)
  const form = reactive<Record<string, any>>({ empid: "",
    fullname: "",
    unit: "",
    leaveType: "vacation",
    creditsToConvert: 0,
    dailyRate: 0,
    remarks: ""
  });

  // Admin filter states
  const filters = reactive<Record<string, any>>({ search: "",
    status: "All",
    leaveType: "All",
    page: 1,
    pageSize: 5
  });

  // Admin approval modal states
  const isApprovalModalOpen = ref<boolean>(false);
  const selectedRequestForReview = ref<LeaveConversionItem | null>(null);
  const adminRemarks = ref("");

  // Computed Values for Form Calculations
  const selectedEmployee = computed(() => {
    if (form.empid === employeeProfile.value.empid) {
      return employeeProfile.value;
    }
    return allEmployees.value.find(e => e.empid === form.empid) || employeeProfile.value;
  });

  // Get available balance for selected leave type
  const availableBalance = computed(() => {
    const type = form.leaveType;
    const balances = selectedEmployee.value.balances as Record<string, number> | undefined;
    return balances?.[type] !== undefined
      ? balances[type]
      : 5.0; // Fallback default for demo balances
  });

  // Filtered lists of leave configurations
  const convertibleLeaveTypes = computed(() => {
    return leaveTypesList.value.filter(lt => lt.status === 'Active' && lt.isConvertible);
  });

  // Rules: Retain at least 5 days, up to a max of activePeriod.maxConvertibleCredits
  const convertibleLimit = computed(() => {
    const minRetain = activePeriod.value.minLeaveRetain;
    const maxLimit = activePeriod.value.maxConvertibleCredits;
    const potential = availableBalance.value - minRetain;
    return Math.max(0, Math.min(potential, maxLimit));
  });

  // Auto Calculations
  const grossAmount = computed(() => {
    return form.creditsToConvert * (selectedEmployee.value.dailyRate || 0);
  });

  // Calculate tax deduction (10% standard withholding on leave cash-outs exceeding 10,000 gross)
  const taxDeduction = computed(() => {
    const gross = grossAmount.value;
    return gross > 10000 ? gross * 0.10 : 0;
  });

  const netAmount = computed(() => {
    return grossAmount.value - taxDeduction.value;
  });

  const remainingBalance = computed(() => {
    return availableBalance.value - form.creditsToConvert;
  });

  // Paginated/Filtered requests
  const filteredRequests = computed(() => {
    return requestsList.value;
  });

  // Actions
  async function loadInitialData() {
    isLoading.value = true;
    try {
      // Parallel loading of basic configuration
      const [period, profile, employees, types, logs] = await Promise.all([
        api.getActivePeriod(),
        api.getEmployeeProfile(),
        api.getAllEmployees(),
        api.getLeaveTypes(),
        api.getLeaveTypeAuditLogs()
      ]);

      activePeriod.value = period;
      employeeProfile.value = profile;
      allEmployees.value = employees;
      leaveTypesList.value = types;
      leaveTypeAuditLogs.value = logs;

      // Initialize form with current user's profile
      resetFormToCurrentUser();

      // Fetch requests
      await refreshRequests();
    } catch (err) {
      console.error(err);
      toast.error("Failed to load leave conversion configuration details.");
    } finally {
      isLoading.value = false;
    }
  }

  function resetFormToCurrentUser() {
    form.empid = employeeProfile.value.empid;
    form.fullname = employeeProfile.value.fullname;
    form.unit = employeeProfile.value.unit;
    const firstConvertible = convertibleLeaveTypes.value[0]?.code || "vacation";
    form.leaveType = firstConvertible;
    form.creditsToConvert = 0;
    form.dailyRate = employeeProfile.value.dailyRate;
    form.remarks = "";
  }

  function handleEmployeeSelectionChange(empid: any) {
    if (!empid) return;
    const emp = allEmployees.value.find(e => e.empid === empid);
    if (emp) {
      form.fullname = emp.fullname;
      form.unit = emp.unit;
      form.dailyRate = emp.dailyRate;
      form.creditsToConvert = 0;
    }
  }

  async function refreshRequests() {
    try {
      const res = await api.getRequests({
        search: filters.search,
        status: filters.status,
        leaveType: filters.leaveType
      });
      requestsList.value = res.data;
    } catch (err) {
      console.error(err);
      toast.error("Failed to fetch requests list.");
    }
  }

  async function submitConversionRequest() {
    if (activePeriod.value.status !== "Open") {
      toast.error("Submissions are closed. The conversion period is not currently active.");
      return;
    }

    if (form.creditsToConvert <= 0) {
      toast.warning("Please specify credits to convert.");
      return;
    }

    if (form.creditsToConvert > convertibleLimit.value) {
      toast.error(`Exceeded convertible limit. Maximum allowed is ${convertibleLimit.value.toFixed(2)} days.`);
      return;
    }

    isActionLoading.value = true;
    try {
      const payload = {
        empid: form.empid,
        fullname: form.fullname,
        unit: form.unit,
        leaveType: form.leaveType,
        creditsToConvert: form.creditsToConvert,
        dailyRate: form.dailyRate,
        grossAmount: grossAmount.value,
        deductions: taxDeduction.value,
        netAmount: netAmount.value,
        remarks: form.remarks,
        status: "Submitted"
      };

      const res = await api.submitRequest(payload);
      if (res.success) {
        toast.success("Leave cash conversion request submitted successfully!");
        
        // Refresh local details and request list
        if (form.empid === employeeProfile.value.empid) {
          employeeProfile.value.balances[form.leaveType] -= form.creditsToConvert;
        }
        const empInList = allEmployees.value.find(e => e.empid === form.empid);
        if (empInList) {
          empInList.balances[form.leaveType] -= form.creditsToConvert;
        }

        form.creditsToConvert = 0;
        form.remarks = "";
        
        await refreshRequests();
      }
    } catch (err) {
      console.error(err);
      toast.error("An error occurred during submission.");
    } finally {
      isActionLoading.value = false;
    }
  }

  async function togglePeriodStatus() {
    const nextStatus = activePeriod.value.status === "Open" ? "Closed" : "Open";
    try {
      const res = await api.updatePeriodStatus(nextStatus);
      if (res.success) {
        activePeriod.value = res.period;
        toast.success(`Conversion period is now ${nextStatus}.`);
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to update conversion period status.");
    }
  }

  // Admin approvals
  function openApprovalModal(request: LeaveConversionItem) {
    selectedRequestForReview.value = request;
    adminRemarks.value = "";
    isApprovalModalOpen.value = true;
  }

  async function handleApprove() {
    if (!selectedRequestForReview.value) return;
    isActionLoading.value = true;
    try {
      const res = await api.processRequest(selectedRequestForReview.value.id, {
        status: "Approved",
        adminRemarks: adminRemarks.value,
        approvedBy: "HR Administrator"
      });
      if (res.success) {
        toast.success("Request approved successfully.");
        isApprovalModalOpen.value = false;
        await refreshRequests();
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to approve request.");
    } finally {
      isActionLoading.value = false;
    }
  }

  async function handleReject() {
    if (!selectedRequestForReview.value) return;
    isActionLoading.value = true;
    try {
      const res = await api.processRequest(selectedRequestForReview.value.id, {
        status: "Rejected",
        adminRemarks: adminRemarks.value,
        approvedBy: "HR Administrator"
      });
      if (res.success) {
        toast.warning("Request has been rejected and leave credits refunded.");
        
        // Sync local balances for refund
        const refundReq = selectedRequestForReview.value;
        const emp = allEmployees.value.find(e => e.empid === refundReq.empid);
        if (emp) {
          emp.balances[refundReq.leaveType] += refundReq.creditsToConvert;
        }
        if (refundReq.empid === employeeProfile.value.empid) {
          employeeProfile.value.balances[refundReq.leaveType] += refundReq.creditsToConvert;
        }

        isApprovalModalOpen.value = false;
        await refreshRequests();
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to reject request.");
    } finally {
      isActionLoading.value = false;
    }
  }

  async function markRequestAsPaid(requestId: any) {
    isActionLoading.value = true;
    try {
      const res = await api.processRequest(requestId, {
        status: "Paid",
        adminRemarks: "Paid via payroll processing.",
        approvedBy: "HR Finance Officer"
      });
      if (res.success) {
        toast.success("Request marked as Paid.");
        await refreshRequests();
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to mark request as Paid.");
    } finally {
      isActionLoading.value = false;
    }
  }

  // Update leave config rules
  async function updateLeaveTypeConfig(id: string | number | undefined, field: string, value: boolean) {
    const lt = leaveTypesList.value.find(l => l.id === id);
    if (!lt) return;

    const updated = { ...lt, [field]: value };

    // Mutually exclusive Paid vs Unpaid LWOP
    if (field === 'isPaid' && value === true) {
      updated.isUnpaid = false;
    } else if (field === 'isUnpaid' && value === true) {
      updated.isPaid = false;
      updated.isConvertible = false;
      updated.isFinalPayConvertible = false;
    }

    // Determine evaluation text
    let actionText = `Updated '${field}' to ${value ? 'Yes' : 'No'}`;
    if (field === 'isPaid' && value === true && lt.isUnpaid) {
      actionText += " (automatically deactivated 'Unpaid')";
    } else if (field === 'isUnpaid' && value === true) {
      if (lt.isPaid) actionText += " (automatically deactivated 'Paid')";
      if (lt.isConvertible || lt.isFinalPayConvertible) {
        actionText += " (automatically disabled encashment/payout settings)";
      }
    }

    isActionLoading.value = true;
    try {
      const res = await api.updateLeaveTypeConfig(id, updated, actionText);
      if (res.success) {
        const index = leaveTypesList.value.findIndex(l => l.id === id);
        if (index !== -1) {
          leaveTypesList.value[index] = res.leaveType;
        }

        const logs = await api.getLeaveTypeAuditLogs();
        leaveTypeAuditLogs.value = logs;

        const activeCodes = convertibleLeaveTypes.value.map(c => c.code);
        if (!activeCodes.includes(form.leaveType)) {
          form.leaveType = activeCodes[0] || "vacation";
          form.creditsToConvert = 0;
        }

        toast.success(`Leave type '${lt.name}' configuration updated successfully!`);
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to update leave configuration.");
    } finally {
      isActionLoading.value = false;
    }
  }

  // Watch filters to trigger API query
  watch(
    () => [filters.search, filters.status, filters.leaveType],
    () => {
      refreshRequests();
    }
  );

  onMounted(() => {
    loadInitialData();
  });

  return {
    currentTab,
    isLoading,
    isActionLoading,
    activePeriod,
    employeeProfile,
    allEmployees,
    form,
    filters,
    isApprovalModalOpen,
    selectedRequestForReview,
    adminRemarks,
    selectedEmployee,
    availableBalance,
    convertibleLimit,
    grossAmount,
    taxDeduction,
    netAmount,
    remainingBalance,
    filteredRequests,
    leaveTypesList,
    leaveTypeAuditLogs,
    convertibleLeaveTypes,
    loadInitialData,
    resetFormToCurrentUser,
    handleEmployeeSelectionChange,
    submitConversionRequest,
    togglePeriodStatus,
    openApprovalModal,
    handleApprove,
    handleReject,
    markRequestAsPaid,
    refreshRequests,
    updateLeaveTypeConfig
  };
}
