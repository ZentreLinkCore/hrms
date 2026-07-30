import { ref, watch, onMounted, onUnmounted } from 'vue';
import type {
  PhilhealthContributionSchedule,
  PhilhealthSummaryStats,
} from '../types/types.philhealth_contribution';
import { usePhilhealthContributionTableApi } from '../api/philhealth_table.api';
import { debounce } from '@/src/utils/debounce';

export function usePhilhealthContributionTable() {
  const api = usePhilhealthContributionTableApi();

  const isLoading = ref(false);
  const schedulesList = ref<PhilhealthContributionSchedule[]>([]);
  const totalItems = ref(0);
  const currentPage = ref(1);
  const itemsPerPage = ref(10);

  const stats = ref<PhilhealthSummaryStats>({
    effective_year: 2026,
    active_schedules_count: 1,
    salary_floor: 10000.00,
    salary_ceiling: 100000.00,
    contribution_rate: 5.00,
    max_total_contribution: 5000.00,
    max_ee_share: 2500.00,
    max_er_share: 2500.00,
    last_updated: '2026-01-01',
  });

  // Filters
  const searchQuery = ref('');
  const effectiveYear = ref<string>('2026');
  const statusFilter = ref<string>('all');

  // Modals & UI States
  const isFormModalOpen = ref(false);
  const isCalculatorModalOpen = ref(false);
  const isConfirmDeleteOpen = ref(false);
  const selectedSchedule = ref<PhilhealthContributionSchedule | null>(null);
  const scheduleIdToDelete = ref<number | null>(null);

  // Floating Toast Notification
  const toastMessage = ref<{ text: string; type: 'success' | 'error' | 'info' } | null>(null);
  let toastTimer: ReturnType<typeof setTimeout> | null = null;

  function showToast(text: string, type: 'success' | 'error' | 'info' = 'success') {
    if (toastTimer) clearTimeout(toastTimer);
    toastMessage.value = { text, type };
    toastTimer = setTimeout(() => {
      toastMessage.value = null;
    }, 4000);
  }

  const debouncedFetch = debounce(() => {
    fetchSchedules(1);
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch([effectiveYear, statusFilter, itemsPerPage], () => {
    fetchSchedules(1);
  });

  async function fetchSchedules(page: number = 1) {
    currentPage.value = page;
    isLoading.value = true;
    try {
      const res = await api.getSchedules({
        search: searchQuery.value,
        effective_year: effectiveYear.value,
        is_active: statusFilter.value === 'active' ? 1 : statusFilter.value === 'inactive' ? 0 : 'all',
        page: currentPage.value,
        per_page: itemsPerPage.value,
      });

      schedulesList.value = res.data;
      totalItems.value = res.total;
      stats.value = res.stats;
    } catch (err: any) {
      showToast(err?.message || 'Failed to load PhilHealth contribution schedules.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  function openCreateModal() {
    selectedSchedule.value = null;
    isFormModalOpen.value = true;
  }

  function openEditModal(schedule: PhilhealthContributionSchedule) {
    selectedSchedule.value = { ...schedule };
    isFormModalOpen.value = true;
  }

  function openDeleteConfirm(id: number) {
    scheduleIdToDelete.value = id;
    isConfirmDeleteOpen.value = true;
  }

  async function confirmDelete() {
    if (!scheduleIdToDelete.value) return;
    isLoading.value = true;
    try {
      const res = await api.deleteSchedule(scheduleIdToDelete.value);
      showToast(res.message, 'success');
      await fetchSchedules(currentPage.value);
    } catch (err: any) {
      showToast(err?.message || 'Failed to delete PhilHealth schedule.', 'error');
    } finally {
      isLoading.value = false;
      isConfirmDeleteOpen.value = false;
      scheduleIdToDelete.value = null;
    }
  }

  async function handleSaveSchedule(payload: Partial<PhilhealthContributionSchedule>) {
    isLoading.value = true;
    try {
      if (selectedSchedule.value?.id) {
        const res = await api.updateSchedule(selectedSchedule.value.id, payload);
        showToast(res.message, 'success');
      } else {
        const res = await api.createSchedule(payload);
        showToast(res.message, 'success');
      }
      isFormModalOpen.value = false;
      await fetchSchedules(1);
    } catch (err: any) {
      showToast(err?.message || 'Failed to save PhilHealth schedule.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  function openCalculatorModal() {
    isCalculatorModalOpen.value = true;
  }

  function resetFilters() {
    searchQuery.value = '';
    effectiveYear.value = 'all';
    statusFilter.value = 'all';
    fetchSchedules(1);
  }

  function formatCurrency(amount: number | null | undefined): string {
    if (amount === null || amount === undefined || isNaN(amount)) return '₱0.00';
    return `₱${amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
  }

  onMounted(() => {
    fetchSchedules(1);
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
    if (toastTimer) clearTimeout(toastTimer);
  });

  return {
    isLoading,
    schedulesList,
    totalItems,
    currentPage,
    itemsPerPage,
    stats,
    searchQuery,
    effectiveYear,
    statusFilter,
    isFormModalOpen,
    isCalculatorModalOpen,
    isConfirmDeleteOpen,
    selectedSchedule,
    toastMessage,
    fetchSchedules,
    openCreateModal,
    openEditModal,
    openDeleteConfirm,
    confirmDelete,
    handleSaveSchedule,
    openCalculatorModal,
    resetFilters,
    formatCurrency,
  };
}
