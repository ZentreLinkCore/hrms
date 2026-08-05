import type { NightDifferentialItem, NightDifferentialFilters } from '../types/types.night_differential';
import { ref, reactive, computed, onMounted, onUnmounted, watch } from 'vue';
import { useNightDifferentialApi } from '../api/night_differential.api';
import { useToast } from 'vue-toastification';
import { debounce } from '@/src/utils/debounce';

export function useNightDifferential() {
  const api = useNightDifferentialApi();
  const toast = useToast();

  const isLoading = ref<boolean>(false);
  const isSavingPolicy = ref<boolean>(false);
  const activeTab = ref('logs');

  const searchQuery = ref('');
  const selectedDepartment = ref('All');
  const selectedStatus = ref('All');
  const departments = ref<string[]>(['All']);

  const logs = ref<NightDifferentialItem[]>([]);
  const stats = ref({
    totalNsdHours: 0,
    monitoredEmployees: 0,
    overriddenCases: 0,
    avgNightHours: 0
  });

  const policy = reactive<Record<string, any>>({
    nightStart: '22:00',
    nightEnd: '06:00',
    standardRate: 10,
    restDaySpecialRate: 13,
    regularHolidayRate: 20
  });

  // Pagination state
  const currentPage = ref(1);
  const perPage = ref(10);
  const perPageOptions = ref([10, 15, 25, 50, 100]);
  const totalItems = ref(0);
  const lastPage = ref(1);

  const paginationData = computed(() => ({
    current_page: currentPage.value,
    last_page: lastPage.value,
    from: totalItems.value ? (currentPage.value - 1) * perPage.value + 1 : 0,
    to: Math.min(currentPage.value * perPage.value, totalItems.value),
    total: totalItems.value
  }));

  const statusOptions = [
    { value: 'All', label: 'All Statuses' },
    { value: 'audited', label: 'Audited' },
    { value: 'pending', label: 'Pending' },
    { value: 'overridden', label: 'Manually Adjusted' }
  ];

  const debouncedFetchLogs = debounce(() => {
    currentPage.value = 1;
    fetchLogs();
  }, 300);

  watch([selectedDepartment, selectedStatus], () => {
    currentPage.value = 1;
    fetchLogs();
  });

  watch(searchQuery, () => {
    debouncedFetchLogs();
  });

  watch([currentPage, perPage], () => {
    fetchLogs();
  });

  async function fetchLogs() {
    isLoading.value = true;
    try {
      const res = await api.getLogs({
        search: searchQuery.value,
        department: selectedDepartment.value,
        status: selectedStatus.value,
        page: currentPage.value,
        per_page: perPage.value
      });
      if (res.success) {
        logs.value = res.data || [];
        totalItems.value = res.total || 0;
        lastPage.value = res.last_page || 1;
        currentPage.value = res.current_page || 1;
      }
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
    currentPage.value = 1;
    fetchLogs();
  }

  function goToPage(page: number) {
    if (page >= 1 && page <= lastPage.value) {
      currentPage.value = page;
    }
  }

  function onPerPageChange(newPerPage: number) {
    perPage.value = Number(newPerPage);
    currentPage.value = 1;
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

  onMounted(() => {
    loadAll();
  });

  onUnmounted(() => {
    debouncedFetchLogs.cancel();
  });

  return {
    isLoading,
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
    currentPage,
    perPage,
    perPageOptions,
    totalItems,
    lastPage,
    paginationData,
    resetFilters,
    savePolicy,
    fetchLogs,
    goToPage,
    onPerPageChange
  };
}
