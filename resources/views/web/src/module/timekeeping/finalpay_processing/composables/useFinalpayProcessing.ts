import type { FinalpayProcessingItem, FinalpayProcessingFilters } from '../types/types.finalpay_processing';
// Composable state machine for Final Pay Processing module
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useFinalpayProcessingApi } from '../api/finalpay_processing.api';
import { useToast } from "vue-toastification";

export function useFinalpayProcessing() {
  const api = useFinalpayProcessingApi();
  const toast = useToast();

  // Core States
  const isLoading = ref<boolean>(false);
  const isDetailsLoading = ref<boolean>(false);
  const isActionLoading = ref<boolean>(false);
  const employeesList = ref<FinalpayProcessingItem[]>([]);
  const activeEmployee = ref<FinalpayProcessingItem | null>(null);
  const selectedEmpid = ref("");

  // Navigation Tab Selection ('attendance', 'leaves', 'payroll', 'logs')
  const activeTab = ref("attendance");

  // Filters State
  const searchQuery = ref("");
  const filters = reactive<Record<string, any>>({ status: "All",
    separationType: "All"
  });

  // Action Remarks Modal State
  const isActionModalOpen = ref<boolean>(false);
  const actionType = ref(""); // 'validate', 'return', 'endorse', 'complete'
  const actionRemarks = ref("");

  // Search & Filter Employee List Directory
  const filteredEmployees = computed(() => {
    return employeesList.value.filter(emp => {
      const matchesSearch = 
        emp.fullname.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        emp.empid.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        emp.position.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        emp.unit.toLowerCase().includes(searchQuery.value.toLowerCase());

      const matchesStatus = 
        filters.status === "All" || 
        emp.status === filters.status;

      const matchesType = 
        filters.separationType === "All" || 
        emp.separationType === filters.separationType;

      return matchesSearch && matchesStatus && matchesType;
    });
  });

  // Computed Leave Encashment preview calculations
  const leaveEncashmentDetails = computed(() => {
    if (!activeEmployee.value || !activeEmployee.value.leaves) return null;
    
    const dailyRate = activeEmployee.value.dailyRate || 0;
    const convertibleLeaves = activeEmployee.value.leaves.balances.filter((b: { eligible: any; }) => b.eligible);
    
    let totalCredits = 0;
    const items = convertibleLeaves.map((lv: { balance: number; code: any; name: any; }) => {
      const gross = lv.balance * dailyRate;
      totalCredits += lv.balance;
      return {
        code: lv.code,
        name: lv.name,
        credits: lv.balance,
        dailyRate: dailyRate,
        grossAmount: gross
      };
    });

    const totalGross = totalCredits * dailyRate;
    // 10% standard withholding tax for payouts exceeding P10,000 gross
    const tax = totalGross > 10000 ? totalGross * 0.10 : 0;
    const net = totalGross - tax;

    return {
      items,
      totalCredits,
      totalGross,
      taxDeduction: tax,
      netPayout: net
    };
  });

  // Actions
  async function loadEmployees() {
    isLoading.value = true;
    try {
      const res = await api.getSeparatedEmployees();
      employeesList.value = res.data || [];
      if (employeesList.value.length > 0 && !selectedEmpid.value) {
        // Auto-select first employee
        await selectEmployee(employeesList.value[0].empid);
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to load separated employees directory.");
    } finally {
      isLoading.value = false;
    }
  }

  async function selectEmployee(empid: string) {
    selectedEmpid.value = empid;
    isDetailsLoading.value = true;
    try {
      const res = await api.getEmployeeDetails(empid);
      activeEmployee.value = res;
    } catch (err) {
      console.error(err);
      toast.error("Failed to fetch employee validation profile.");
    } finally {
      isDetailsLoading.value = false;
    }
  }

  async function handleChecklistToggle(field: string | number, value: any) {
    if (!activeEmployee.value) return;
    try {
      const updatedChecklist = { ...activeEmployee.value.checklist, [field]: value };
      const res = await api.updateChecklist(activeEmployee.value.empid, updatedChecklist);
      if (res.success) {
        activeEmployee.value.checklist[field] = value;
        toast.success(`Checklist updated successfully.`);
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to update checklist validation status.");
    }
  }

  // Open Actions Remarks Dialog Modal
  function openActionModal(type: string) {
    actionType.value = type;
    actionRemarks.value = "";
    isActionModalOpen.value = true;
  }

  // Process status update transitions
  async function submitWorkflowAction() {
    if (!activeEmployee.value) return;
    
    let nextStatus = "";
    let actionLabel = "";
    
    switch (actionType.value) {
      case "validate":
        nextStatus = "Validated";
        actionLabel = "Validation completed";
        break;
      case "return":
        nextStatus = "Returned for Correction";
        actionLabel = "File returned for correction";
        break;
      case "endorse":
        nextStatus = "Endorsed to Payroll";
        actionLabel = "Endorsed to Payroll team";
        break;
      case "complete":
        nextStatus = "Completed";
        actionLabel = "Processing file closed";
        break;
    }

    isActionLoading.value = true;
    try {
      const res = await api.updateWorkflowStatus(activeEmployee.value.empid, nextStatus, actionRemarks.value);
      if (res.success) {
        activeEmployee.value = res.employee;
        
        // Sync status in the main directory list
        const index = employeesList.value.findIndex((e:FinalpayProcessingItem) => e.empid === activeEmployee.value?.empid);
        if (index !== -1) {
          employeesList.value[index].status = nextStatus;
        }

        isActionModalOpen.value = false;  
        toast.success(`${actionLabel} successfully!`);
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to process workflow status update.");
    } finally {
      isActionLoading.value = false;
    }
  }

  // Export current validation checklist details
  async function triggerExport() {
    if (!activeEmployee.value) return;
    try {
      const res = await api.exportData(activeEmployee.value.empid);
      if (res.success) {
        toast.success("Validation report exported. Download started!");
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to export timekeeping checklist report.");
    }
  }

  onMounted(() => {
    loadEmployees();
  });

  return {
    isLoading,
    isDetailsLoading,
    isActionLoading,
    employeesList,
    activeEmployee,
    selectedEmpid,
    activeTab,
    searchQuery,
    filters,
    isActionModalOpen,
    actionType,
    actionRemarks,
    filteredEmployees,
    leaveEncashmentDetails,
    selectEmployee,
    handleChecklistToggle,
    openActionModal,
    submitWorkflowAction,
    triggerExport
  };
}
