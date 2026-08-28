import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useToast } from 'primevue/usetoast';
import { useDutyRosterApi } from '../api/duty_roster.api';
import type {
  RosterEmployee,
  RosterCell,
  RosterUnitLockRow,
  RosterLockStats,
  RosterLockHistoryRow,
  PayPeriodOption,
  UnitOption,
  ShiftOption,
  PaginationInfo
} from '../types/types.duty_roster';

export function useDutyRoster() {
  const api = useDutyRosterApi();
  const toast = useToast();

  // Loading & Error States
  const isLoading = ref<boolean>(false);
  const isProcessing = ref<boolean>(false);
  const isError = ref<boolean>(false);
  const errorMessage = ref<string>('');

  // Roster Data States
  const employees = ref<RosterEmployee[]>([]);
  const roster = ref<Record<string, Record<string, RosterCell>>>({});
  const pagination = ref<PaginationInfo>({
    current_page: 1,
    last_page: 1,
    total: 0,
    per_page: 10,
    from: 0,
    to: 0
  });
  const currentPage = ref<number>(1);
  const entriesPerPage = ref<number>(10);

  // Helper: Format Date object to local YYYY-MM-DD string without UTC shift
  function getLocalDateStr(d: Date): string {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
  }

  // Period & Navigation States
  const periodsList = ref<PayPeriodOption[]>([]);
  const selectedPeriod = ref<PayPeriodOption | null>(null);
  const activeDate = ref<string>(getLocalDateStr(new Date()));
  const viewMode = ref<'week' | 'month'>('week');

  // Filter States
  const searchQuery = ref<string>('');
  const debouncedSearchQuery = ref<string>('');
  const selectedDepartment = ref<string | number>(''); // Unit ID
  const unitsList = ref<UnitOption[]>([]);
  const shiftsList = ref<ShiftOption[]>([]);

  // Lock Management States
  const lockStatusUnits = ref<RosterUnitLockRow[]>([]);
  const lockStats = ref<RosterLockStats>({
    unitsLocked: 0,
    unitsOpen: 0,
    employeesCovered: 0,
    pendingApproval: 0,
    unsubmittedDrafts: 0
  });
  const lockHistory = ref<RosterLockHistoryRow[]>([]);
  const selectedUnitIds = ref<number[]>([]);

  // Details Side Panel State (Read-only Drawer)
  const isSidePanelOpen = ref<boolean>(false);
  const selectedShiftDetails = ref<RosterCell | null>(null);
  const selectedShiftEmployee = ref<RosterEmployee | null>(null);
  const selectedShiftDate = ref<string>('');

  // Confirm Alert Dialog State
  const confirmAlert = ref({
    show: false,
    type: 'warning', // 'warning', 'info', 'danger', 'success'
    title: 'Confirm Action',
    message: 'Are you sure you want to proceed?',
    confirmText: 'Confirm',
    cancelText: 'Cancel',
    comments: '',
    onConfirm: async () => {}
  });

  // Debounce Timer for Search
  let searchTimer: ReturnType<typeof setTimeout> | null = null;

  watch(searchQuery, (newVal) => {
    if (searchTimer) clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
      debouncedSearchQuery.value = newVal;
      currentPage.value = 1;
      fetchRosterData();
    }, 300);
  });

  // Watch department filter
  watch(selectedDepartment, () => {
    currentPage.value = 1;
    fetchRosterData();
  });

  // Watch page change
  watch(currentPage, () => {
    fetchRosterData();
  });

  // Watch view mode
  // Calculate active period days from selected pay period cutoff
  const activePeriodDays = computed<string[]>(() => {
    if (!selectedPeriod.value?.period_start || !selectedPeriod.value?.period_end) {
      return [];
    }

    const startParts = selectedPeriod.value.period_start.split('-').map(Number);
    const endParts = selectedPeriod.value.period_end.split('-').map(Number);

    const startDate = new Date(startParts[0], startParts[1] - 1, startParts[2]);
    const endDate = new Date(endParts[0], endParts[1] - 1, endParts[2]);

    const days: string[] = [];
    const curr = new Date(startDate);
    while (curr <= endDate) {
      days.push(getLocalDateStr(curr));
      curr.setDate(curr.getDate() + 1);
    }
    return days;
  });

  // Label for active period in header / unit lock panel
  const activePeriodLabel = computed(() => {
    if (!selectedPeriod.value?.period_start || !selectedPeriod.value?.period_end) return '';
    return `${formatShortDate(selectedPeriod.value.period_start)} — ${formatShortDate(selectedPeriod.value.period_end)}`;
  });

  function formatShortDate(dateStr: string) {
    if (!dateStr) return '';
    const d = new Date(dateStr + 'T00:00:00');
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  }

  // Check if a cell/date is locked for an employee
  function isLockedForCell(empId: number, date: string): boolean {
    const emp = employees.value.find(e => e.id === empId);
    if (!emp) return false;
    const unitLock = lockStatusUnits.value.find(u => u.id === emp.unit_id);
    return unitLock ? unitLock.is_locked : false;
  }

  // --- API Actions ---

  async function fetchPeriods() {
    try {
      const res = await api.getPeriods();
      periodsList.value = res.periods || [];

      if (periodsList.value.length > 0) {
        // Priority 1: Backend current_period (from HandlePayPeriodQuery::current_payperiod)
        let currentPeriod: PayPeriodOption | undefined = undefined;

        if (res.current_period) {
          currentPeriod = periodsList.value.find(p => p.id === res.current_period!.id) || res.current_period;
        } else if (res.current_period_id) {
          currentPeriod = periodsList.value.find(p => p.id === res.current_period_id);
        }

        // Priority 2: Oldest open period where tk_process_status === 0
        if (!currentPeriod) {
          const openPeriods = periodsList.value.filter(p => p.tk_process_status === 0);
          if (openPeriods.length > 0) {
            currentPeriod = openPeriods.sort((a, b) => a.period_start.localeCompare(b.period_start))[0];
          }
        }

        // Priority 3: Fallback to first in list
        if (!currentPeriod) {
          currentPeriod = periodsList.value[0];
        }

        selectedPeriod.value = currentPeriod;
        activeDate.value = currentPeriod.period_start;
      }
    } catch (err: any) {
      console.error('Error fetching periods:', err);
    }
  }

  async function fetchUnits() {
    try {
      const res = await api.getUnits();
      unitsList.value = res.units || [];
    } catch (err: any) {
      console.error('Error fetching units:', err);
    }
  }

  async function fetchShifts() {
    try {
      const res = await api.getShifts();
      shiftsList.value = res.shifts || [];
    } catch (err: any) {
      console.error('Error fetching shifts:', err);
    }
  }

  async function fetchLockStatus() {
    if (!selectedPeriod.value) return;
    try {
      const periodKey = `${selectedPeriod.value.period_start}_${selectedPeriod.value.period_end}`;
      const res = await api.getLockStatus({ period_key: periodKey, idperiod: selectedPeriod.value.id });
      lockStatusUnits.value = res.units || [];
      lockStats.value = res.stats || {
        unitsLocked: 0,
        unitsOpen: 0,
        employeesCovered: 0,
        pendingApproval: 0,
        unsubmittedDrafts: 0
      };
    } catch (err: any) {
      console.error('Error fetching lock status:', err);
    }
  }

  async function fetchLockHistory() {
    try {
      const res = await api.getLockHistory();
      lockHistory.value = res.history || [];
    } catch (err: any) {
      console.error('Error fetching lock history:', err);
    }
  }

  async function fetchRosterData() {
    if (activePeriodDays.value.length === 0) return;
    isLoading.value = true;
    isError.value = false;
    errorMessage.value = '';

    try {
      const res = await api.getRosterData({
        search: debouncedSearchQuery.value,
        department: selectedDepartment.value,
        startDate: activePeriodDays.value[0],
        endDate: activePeriodDays.value[activePeriodDays.value.length - 1],
        page: currentPage.value,
        entries: entriesPerPage.value
      });

      employees.value = res.employees || [];
      roster.value = res.roster || {};
      pagination.value = res.pagination || {
        current_page: 1,
        last_page: 1,
        total: 0,
        per_page: 10,
        from: 0,
        to: 0
      };
    } catch (err: any) {
      console.error('Error fetching roster data:', err);
      isError.value = true;
      errorMessage.value = err?.message || 'Failed to retrieve duty roster data.';
      toast.add({
        severity: 'error',
        summary: 'Error',
        detail: 'Failed to retrieve duty roster data.',
        life: 4000
      });
    } finally {
      isLoading.value = false;
    }
  }

  // Navigation functions
  function navigatePrev() {
    const parts = activeDate.value.split('-');
    const y = parseInt(parts[0], 10);
    const m = parseInt(parts[1], 10) - 1;
    const d = parseInt(parts[2], 10);

    const curr = viewMode.value === 'week'
      ? new Date(y, m, d - 7)
      : new Date(y, m - 1, d);

    activeDate.value = getLocalDateStr(curr);

    // Sync period if date moves into another pay period
    const matchingPeriod = periodsList.value.find(
      p => p.period_start <= activeDate.value && p.period_end >= activeDate.value
    );
    if (matchingPeriod && selectedPeriod.value?.id !== matchingPeriod.id) {
      selectedPeriod.value = matchingPeriod;
      fetchLockStatus();
    }
    fetchRosterData();
  }

  function navigateNext() {
    const parts = activeDate.value.split('-');
    const y = parseInt(parts[0], 10);
    const m = parseInt(parts[1], 10) - 1;
    const d = parseInt(parts[2], 10);

    const curr = viewMode.value === 'week'
      ? new Date(y, m, d + 7)
      : new Date(y, m + 1, d);

    activeDate.value = getLocalDateStr(curr);

    // Sync period if date moves into another pay period
    const matchingPeriod = periodsList.value.find(
      p => p.period_start <= activeDate.value && p.period_end >= activeDate.value
    );
    if (matchingPeriod && selectedPeriod.value?.id !== matchingPeriod.id) {
      selectedPeriod.value = matchingPeriod;
      fetchLockStatus();
    }
    fetchRosterData();
  }

  function navigateToday() {
    if (selectedPeriod.value) {
      activeDate.value = selectedPeriod.value.period_start;
    }
    currentPage.value = 1;
    fetchRosterData();
  }

  function selectPeriod(period: PayPeriodOption) {
    selectedPeriod.value = period;
    activeDate.value = period.period_start;
    currentPage.value = 1;
    selectedUnitIds.value = [];
    fetchLockStatus();
    fetchRosterData();
  }

  // Lock / Unlock Handlers with ConfirmAlert

  function openLockConfirm(unit: RosterUnitLockRow) {
    confirmAlert.value = {
      show: true,
      type: 'warning',
      title: `Lock Duty Roster — ${unit.name}`,
      message: `Are you sure you want to lock the duty roster for ${unit.name}? Once locked, shift schedule changes and approvals for this unit will be frozen for the period.`,
      confirmText: 'Lock Roster',
      cancelText: 'Cancel',
      comments: '',
      onConfirm: async () => {
        await executeLockUnits([unit.id], confirmAlert.value.comments);
      }
    };
  }

  function openUnlockConfirm(unit: RosterUnitLockRow) {
    confirmAlert.value = {
      show: true,
      type: 'info',
      title: `Unlock Duty Roster — ${unit.name}`,
      message: `Are you sure you want to reopen and unlock the duty roster for ${unit.name}? This will allow supervisors to submit shift adjustments for this unit.`,
      confirmText: 'Unlock Roster',
      cancelText: 'Cancel',
      comments: '',
      onConfirm: async () => {
        await executeUnlockUnits([unit.id], confirmAlert.value.comments);
      }
    };
  }

  function openBulkLockConfirm() {
    if (selectedUnitIds.value.length === 0) return;
    const count = selectedUnitIds.value.length;
    confirmAlert.value = {
      show: true,
      type: 'warning',
      title: `Lock ${count} Selected Unit(s)`,
      message: `Are you sure you want to lock the duty roster for the ${count} selected unit(s)? All workforce schedule adjustments will be frozen for the pay period.`,
      confirmText: `Lock ${count} Units`,
      cancelText: 'Cancel',
      comments: '',
      onConfirm: async () => {
        await executeLockUnits(selectedUnitIds.value, confirmAlert.value.comments);
      }
    };
  }

  async function executeLockUnits(unitIds: number[], comments: string) {
    if (!selectedPeriod.value) return;
    isProcessing.value = true;
    try {
      const periodKey = `${selectedPeriod.value.period_start}_${selectedPeriod.value.period_end}`;
      const res = await api.lockUnits({
        unit_ids: unitIds,
        period_key: periodKey,
        comments: comments || 'Roster locked by Timekeeping.'
      });

      // Update local state directly for responsive feedback
      unitIds.forEach((id) => {
        const u = lockStatusUnits.value.find(item => item.id === id);
        if (u) {
          u.is_locked = true;
          u.lock_source = 'manual';
          u.locked_by_name = 'You (Timekeeping)';
          u.locked_at = new Date().toLocaleString();
          u.comments = comments || 'Roster locked by Timekeeping.';
        }
      });

      // Recalculate stats
      const lockedCount = lockStatusUnits.value.filter(u => u.is_locked).length;
      lockStats.value.unitsLocked = lockedCount;
      lockStats.value.unitsOpen = lockStatusUnits.value.length - lockedCount;

      selectedUnitIds.value = [];
      confirmAlert.value.show = false;

      toast.add({
        severity: 'success',
        summary: 'Roster Locked',
        detail: res.message || 'Duty roster locked successfully.',
        life: 4000
      });

      // Refresh list & history in background
      fetchLockHistory();
      fetchRosterData();
    } catch (err: any) {
      toast.add({
        severity: 'error',
        summary: 'Lock Failed',
        detail: err?.message || 'Failed to lock duty roster.',
        life: 4000
      });
    } finally {
      isProcessing.value = false;
    }
  }

  async function executeUnlockUnits(unitIds: number[], comments: string) {
    if (!selectedPeriod.value) return;
    isProcessing.value = true;
    try {
      const periodKey = `${selectedPeriod.value.period_start}_${selectedPeriod.value.period_end}`;
      const res = await api.unlockUnits({
        unit_ids: unitIds,
        period_key: periodKey,
        comments: comments || 'Roster unlocked by Timekeeping.'
      });

      // Update local state directly
      unitIds.forEach((id) => {
        const u = lockStatusUnits.value.find(item => item.id === id);
        if (u) {
          u.is_locked = false;
          u.lock_source = null;
          u.locked_by_name = null;
          u.locked_at = null;
          u.comments = null;
        }
      });

      // Recalculate stats
      const lockedCount = lockStatusUnits.value.filter(u => u.is_locked).length;
      lockStats.value.unitsLocked = lockedCount;
      lockStats.value.unitsOpen = lockStatusUnits.value.length - lockedCount;

      selectedUnitIds.value = [];
      confirmAlert.value.show = false;

      toast.add({
        severity: 'success',
        summary: 'Roster Unlocked',
        detail: res.message || 'Duty roster unlocked successfully.',
        life: 4000
      });

      fetchLockHistory();
      fetchRosterData();
    } catch (err: any) {
      toast.add({
        severity: 'error',
        summary: 'Unlock Failed',
        detail: err?.message || 'Failed to unlock duty roster.',
        life: 4000
      });
    } finally {
      isProcessing.value = false;
    }
  }

  // Inspection Drawer Handlers (Read-only)
  function openShiftDetails(emp: RosterEmployee, date: string, details?: RosterCell) {
    selectedShiftEmployee.value = emp;
    selectedShiftDate.value = date;
    selectedShiftDetails.value = details || roster.value[emp.id]?.[date] || null;
    isSidePanelOpen.value = true;
  }

  function closeShiftDetails() {
    isSidePanelOpen.value = false;
    selectedShiftEmployee.value = null;
    selectedShiftDate.value = '';
    selectedShiftDetails.value = null;
  }

  // Lifecycle
  onMounted(async () => {
    await fetchPeriods();
    await fetchUnits();
    await fetchShifts();
    await fetchLockStatus();
    await fetchLockHistory();
    await fetchRosterData();
  });

  onUnmounted(() => {
    if (searchTimer) clearTimeout(searchTimer);
  });

  return {
    // States
    isLoading,
    isProcessing,
    isError,
    errorMessage,
    employees,
    roster,
    pagination,
    currentPage,
    entriesPerPage,
    periodsList,
    selectedPeriod,
    activeDate,
    viewMode,
    searchQuery,
    selectedDepartment,
    unitsList,
    shiftsList,
    lockStatusUnits,
    lockStats,
    lockHistory,
    selectedUnitIds,
    isSidePanelOpen,
    selectedShiftDetails,
    selectedShiftEmployee,
    selectedShiftDate,
    confirmAlert,

    // Computed
    activePeriodDays,
    activePeriodLabel,

    // Methods
    isLockedForCell,
    fetchRosterData,
    fetchLockStatus,
    fetchLockHistory,
    navigatePrev,
    navigateNext,
    navigateToday,
    selectPeriod,
    openLockConfirm,
    openUnlockConfirm,
    openBulkLockConfirm,
    openShiftDetails,
    closeShiftDetails
  };
}
