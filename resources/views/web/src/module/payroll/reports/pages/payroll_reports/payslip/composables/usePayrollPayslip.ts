import { ref, reactive, computed, watch, onMounted, onUnmounted } from 'vue';
import { usePayslipApi } from '../api/payslip.api';
import { debounce } from '@/src/utils/debounce';
import type { RosterEmployee } from '../types/types.payslip';

export function usePayrollPayslip(initialCycle: string = 'regular') {
  const api = usePayslipApi();

  // 'regular' (default) | 'final' — final payslips read/release from the cycle='final' run.
  const cycle = ref(initialCycle);

  const isLoading = ref(false);
  const isActionLoading = ref(false);
  
  // Date range selectors (updated dynamically via periods dropdown)
  const periodStart = ref('');
  const periodEnd = ref('');
  
  const period = reactive({
    id: 0,
    period_start: '',
    period_end: '',
    pay_process_status: 1 // 1 = Final, 0 = Draft
  });

  const periodsList = ref<any[]>([]);
  const selectedPeriodId = ref<number | null>(null);
  const selectedYear = ref<string>('');
  const availableYears = ref<string[]>([]);

  const periodsOptions = computed(() =>
    periodsList.value.map(p => ({
      value: p.id,
      label: `${p.period_start} to ${p.period_end}`
    }))
  );

  const yearsOptions = computed(() =>
    availableYears.value.map(y => ({
      value: y,
      label: y
    }))
  );

  const cycleOptions = [
    { value: 'regular', label: 'Regular' },
    { value: 'final', label: 'Final Pay' }
  ];

  async function fetchPeriods(year?: string) {
    try {
      const res = await api.getPeriodsList(year, cycle.value);
      periodsList.value = res.periods || [];
      availableYears.value = res.years || [];
      selectedYear.value = res.selected_year || year || '';

      // Automatically select the latest period if available
      if (periodsList.value.length > 0 && !selectedPeriodId.value) {
        const latest = periodsList.value[0];
        if (latest) {
          onPeriodSelect(latest.id);
        }
      }
    } catch (err) {
      console.error('Failed to fetch payroll periods list', err);
    }
  }

  // Switch cycle (Regular / Final Pay): reset selection + reload the periods that
  // apply to the chosen cycle, then clear the roster until a period is picked.
  const onCycleChange = async () => {
    selectedPeriodId.value = null;
    period.id = 0;
    period.period_start = '';
    period.period_end = '';
    periodStart.value = '';
    periodEnd.value = '';
    roster.value = [];
    await fetchPeriods(selectedYear.value);
  };

  const onYearChange = async () => {
    selectedPeriodId.value = null;
    period.id = 0;
    period.period_start = '';
    period.period_end = '';
    periodStart.value = '';
    periodEnd.value = '';
    roster.value = [];
    await fetchPeriods(selectedYear.value);
  };

  const onPeriodSelect = async (val: any) => {
    const periodId = val && typeof val === 'object' ? val.value : val;
    const found = periodsList.value.find(p => String(p.id) === String(periodId));
    if (!found) return;
    selectedPeriodId.value = found.id;
    period.id = found.id;
    period.period_start = found.period_start;
    period.period_end = found.period_end;
    period.pay_process_status = found.pay_process_status;
    periodStart.value = found.period_start;
    periodEnd.value = found.period_end;
  };

  const roster = ref<RosterEmployee[]>([]);
  const searchQuery = ref('');
  const selectedDepartment = ref('');
  const currentPage = ref(1);
  const perPage = ref(10);
  
  // Preview states
  const selectedEmployee = ref<any>(null);
  const payslipData = ref<any>(null);
  const showPreview = ref(false);

  // Departments list for CSelect filter
  const departmentOptions = [
    { value: '', label: 'All Departments' },
    { value: 'Human Resources', label: 'Human Resources' },
    { value: 'Information Technology', label: 'Information Technology' },
    { value: 'Engineering', label: 'Engineering' },
    { value: 'Marketing', label: 'Marketing' },
    { value: 'Operations', label: 'Operations' },
    { value: 'Finance', label: 'Finance' }
  ];

  // Roster fetch logic
  async function fetchRoster() {
    isLoading.value = true;
    try {
      const res = await api.getRoster({
        search: searchQuery.value,
        department: selectedDepartment.value,
        from: periodStart.value,
        to: periodEnd.value,
        cycle: cycle.value
      });
      
      // Update period properties
      period.id = res.period.id;
      period.period_start = res.period.period_start;
      period.period_end = res.period.period_end;
      period.pay_process_status = res.period.pay_process_status;
      
      roster.value = res.employees;
      
      // Reset page if it exceeds bounds
      const maxPage = Math.max(1, Math.ceil(res.employees.length / perPage.value));
      if (currentPage.value > maxPage) {
        currentPage.value = 1;
      }
    } catch (err) {
      console.error('Error fetching payslip roster:', err);
    } finally {
      isLoading.value = false;
    }
  }

  // Debounced search watcher
  const debouncedFetch = debounce(() => {
    fetchRoster();
  }, 300);

  watch(searchQuery, () => {
    currentPage.value = 1;
    debouncedFetch();
  });

  // Watch other filters and reload roster immediately
  watch([selectedDepartment, periodStart, periodEnd, perPage], () => {
    currentPage.value = 1;
    fetchRoster();
  });

  const isModalLoading = ref(false);

  // Fetch individual payslip detail for modal preview
  async function viewEmployeePayslip(emp: RosterEmployee) {
    selectedEmployee.value = emp;
    payslipData.value = null;
    showPreview.value = true;
    isModalLoading.value = true;
    try {
      const res = await api.getPayslip({
        empid: emp.empid,
        period_id: String(period.id),
        cycle: cycle.value
      });
      payslipData.value = res;
    } catch (err) {
      console.error('Error fetching employee payslip detail:', err);
    } finally {
      isModalLoading.value = false;
    }
  }

  const showReleaseConfirm = ref(false);
  const unreleasedCount = computed(() => roster.value.filter(emp => !emp.released).length);

  function promptReleasePayslips(toast: any) {
    if (period.pay_process_status !== 1) {
      toast.add({
        severity: 'warn',
        summary: 'Cannot Release',
        detail: 'Cannot release payslips for a Draft period. The payroll must be closed first.',
        life: 3000
      });
      return;
    }

    if (unreleasedCount.value === 0) {
      toast.add({
        severity: 'info',
        summary: 'Up to Date',
        detail: 'All payslips for this period have already been released.',
        life: 3000
      });
      return;
    }

    showReleaseConfirm.value = true;
  }

  async function confirmRelease(toast: any) {
    showReleaseConfirm.value = false;
    await releasePeriodPayslips(toast);
  }

  // Batch action methods
  async function releasePeriodPayslips(toast: any) {
    if (period.pay_process_status !== 1) {
      toast.add({
        severity: 'warn',
        summary: 'Cannot Release',
        detail: 'Cannot release payslips for a Draft period. The payroll must be closed first.',
        life: 3000
      });
      return;
    }

    isActionLoading.value = true;
    try {
      const unreleasedIds = roster.value
        .filter(emp => !emp.released)
        .map(emp => emp.empid);
        
      if (unreleasedIds.length === 0) {
        toast.add({
          severity: 'info',
          summary: 'Up to Date',
          detail: 'All payslips for this period have already been released.',
          life: 3000
        });
        return;
      }

      await api.release({
        period_id: String(period.id),
        employee_ids: unreleasedIds,
        cycle: cycle.value
      });

      // Update roster locally to show all released
      roster.value.forEach(emp => {
        emp.released = true;
      });

      toast.add({
        severity: 'success',
        summary: 'Payslips Released',
        detail: `Successfully released ${unreleasedIds.length} employee payslips for this period. Employees can now view their pay statements.`,
        life: 4500
      });
    } catch (err) {
      console.error('Failed to release payslips:', err);
      toast.add({
        severity: 'error',
        summary: 'Release Failed',
        detail: 'An error occurred while releasing payslips.',
        life: 3000
      });
    } finally {
      isActionLoading.value = false;
    }
  }

  function batchPrint(toast: any) {
    toast.add({
      severity: 'info',
      summary: 'Print Spooled',
      detail: `Spooling ${roster.value.length} payslips for batch printing...`,
      life: 3000
    });
  }

  function batchDownload(toast: any) {
    toast.add({
      severity: 'success',
      summary: 'ZIP Generated',
      detail: `Generating bulk PDF archive for ${roster.value.length} employees...`,
      life: 3000
    });
  }

  // Pagination computations
  const totalPages = computed(() => {
    return Math.max(1, Math.ceil(roster.value.length / perPage.value));
  });

  const paginatedRoster = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    const end = start + perPage.value;
    return roster.value.slice(start, end);
  });

  const paginationData = computed(() => {
    const from = roster.value.length === 0 ? 0 : (currentPage.value - 1) * perPage.value + 1;
    const to = Math.min(currentPage.value * perPage.value, roster.value.length);
    return {
      from,
      to,
      total: roster.value.length
    };
  });

  onMounted(async () => {
    await fetchPeriods();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    cycle,
    cycleOptions,
    onCycleChange,
    isLoading,
    isModalLoading,
    isActionLoading,
    periodStart,
    periodEnd,
    period,
    roster,
    searchQuery,
    selectedDepartment,
    currentPage,
    perPage,
    selectedEmployee,
    payslipData,
    showPreview,
    departmentOptions,
    totalPages,
    paginatedRoster,
    paginationData,
    fetchRoster,
    viewEmployeePayslip,
    releasePeriodPayslips,
    showReleaseConfirm,
    unreleasedCount,
    promptReleasePayslips,
    confirmRelease,
    batchPrint,
    batchDownload,
    periodsList,
    selectedPeriodId,
    periodsOptions,
    onPeriodSelect,
    fetchPeriods,
    selectedYear,
    availableYears,
    yearsOptions,
    onYearChange
  };
}
