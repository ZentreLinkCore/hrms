import type { NightDifferentialItem, NightDifferentialFilters } from '../types/types.night_differential';
import { ref, reactive, computed, onMounted, watch } from 'vue';
import { useNightDifferentialApi } from '../api/night_differential.api';
import { useToast } from 'vue-toastification';
import { debounce } from '@/src/utils/debounce';

export function useNightDifferential() {
  const api = useNightDifferentialApi();
  const toast = useToast();

  const isLoading = ref<boolean>(false);
  const isRecalculating = ref<boolean>(false);
  const isSavingPolicy = ref<boolean>(false);
  const activeTab = ref('logs');

  const searchQuery = ref('');
  const selectedDepartment = ref('All');
  const selectedStatus = ref('All');
  const departments = ref(['All']);

  const logs = ref<NightDifferentialItem[]>([]);
  const stats = ref({
    totalNsdHours: 0,
    monitoredEmployees: 0,
    overriddenCases: 0,
    avgNightHours: 0
  });

  const policy = reactive<Record<string, any>>({ nightStart: '22:00',
    nightEnd: '06:00',
    standardRate: 10,
    restDaySpecialRate: 13,
    regularHolidayRate: 20
  });

  const isOverrideModalOpen = ref<boolean>(false);
  const selectedLog = ref<NightDifferentialItem | null>(null);
  const overrideForm = reactive<Record<string, any>>({ overrideHours: '',
    remarks: ''
  });

  const statusOptions = [
    { value: 'All', label: 'All Statuses' },
    { value: 'audited', label: 'Audited' },
    { value: 'pending', label: 'Pending' },
    { value: 'overridden', label: 'Overridden' },
    { value: 'recalculating', label: 'Recalculating' }
  ];

  const debouncedFetchLogs = debounce(() => fetchLogs(), 300);

  watch([selectedDepartment, selectedStatus], () => {
    fetchLogs();
  });

  watch(searchQuery, () => {
    debouncedFetchLogs();
  });

  async function fetchLogs() {
    isLoading.value = true;
    try {
      const res = await api.getLogs({
        search: searchQuery.value,
        department: selectedDepartment.value,
        status: selectedStatus.value
      });
      if (res.success) logs.value = res.data;
    } catch (e) {
      console.error(e);
      toast.error('Failed to load night differential logs.');
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchStats() {
    try {
      const res = await api.getStats();
      if (res.success) stats.value = res.data;
    } catch (e) {
      console.error(e);
    }
  }

  async function fetchPolicy() {
    try {
      const res = await api.getPolicy();
      if (res.success) Object.assign(policy, res.data);
    } catch (e) {
      console.error(e);
    }
  }

  async function fetchDepartments() {
    try {
      const res = await api.getDepartments();
      if (res.success) departments.value = res.data;
    } catch (e) {
      console.error(e);
    }
  }

  async function loadAll() {
    isLoading.value = true;
    try {
      await Promise.all([fetchLogs(), fetchStats(), fetchPolicy(), fetchDepartments()]);
    } finally {
      isLoading.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = 'All';
    selectedStatus.value = 'All';
    fetchLogs();
  }

  function openOverrideModal(log: NightDifferentialItem) {
    selectedLog.value = log;
    overrideForm.overrideHours = String(log.overrideHours ?? log.calculatedHours ?? '');
    overrideForm.remarks = log.remarks || '';
    isOverrideModalOpen.value = true;
  }

  function closeOverrideModal() {
    isOverrideModalOpen.value = false;
    selectedLog.value = null;
    overrideForm.overrideHours = '';
    overrideForm.remarks = '';
  }

  async function submitOverride() {
    if (!selectedLog.value) return;
    const hours = parseFloat(overrideForm.overrideHours);
    if (Number.isNaN(hours) || hours < 0) {
      toast.warning('Enter a valid night hours amount.');
      return;
    }
    if (!overrideForm.remarks.trim()) {
      toast.warning('Remarks are required for overrides.');
      return;
    }
    isLoading.value = true;
    try {
      const res = await api.overrideLog(selectedLog.value.id, {
        overrideHours: hours,
        remarks: overrideForm.remarks.trim()
      });
      if (res.success) {
        toast.success(`Override saved for ${selectedLog.value.employeeName}.`);
        closeOverrideModal();
        await Promise.all([fetchLogs(), fetchStats()]);
      } else {
        toast.error('Failed to save override.');
      }
    } catch (e) {
      console.error(e);
      toast.error('Failed to save override.');
    } finally {
      isLoading.value = false;
    }
  }

  async function savePolicy() {
    isSavingPolicy.value = true;
    try {
      const res = await api.updatePolicy({ ...policy });
      if (res.success) {
        toast.success('Night premium policy saved.');
        Object.assign(policy, res.data);
      } else {
        toast.error('Failed to save policy.');
      }
    } catch (e) {
      console.error(e);
      toast.error('Failed to save policy.');
    } finally {
      isSavingPolicy.value = false;
    }
  }

  async function recalculatePeriod() {
    isRecalculating.value = true;
    try {
      const res = await api.recalculatePeriod();
      if (res.success) {
        toast.success(res.message || 'NSD period recalculated.');
        await Promise.all([fetchLogs(), fetchStats()]);
      } else {
        toast.error('Recalculation failed.');
      }
    } catch (e) {
      console.error(e);
      toast.error('Recalculation failed.');
    } finally {
      isRecalculating.value = false;
    }
  }

  onMounted(() => {
    loadAll();
  });

  return {
    isLoading,
    isRecalculating,
    isSavingPolicy,
    activeTab,
    searchQuery,
    selectedDepartment,
    selectedStatus,
    departments,
    statusOptions,
    logs,
    stats,
    policy,
    isOverrideModalOpen,
    selectedLog,
    overrideForm,
    resetFilters,
    openOverrideModal,
    closeOverrideModal,
    submitOverride,
    savePolicy,
    recalculatePeriod,
    fetchLogs
  };
}
