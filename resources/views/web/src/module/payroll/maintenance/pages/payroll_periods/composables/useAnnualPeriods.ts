import { ref, reactive, watch } from 'vue';
import { usePayrollPeriodsApi } from '../api/payroll_periods.api';
import type {
  AnnualPeriodItem,
  AnnualPeriodForm,
  PayPeriodFilters,
  PayPeriodPagination,
} from '../types/types.payroll_periods';

export function useAnnualPeriods() {
  const api = usePayrollPeriodsApi();

  const rows = ref<AnnualPeriodItem[]>([]);
  const isLoading = ref<boolean>(false);
  const isSaving = ref<boolean>(false);
  const isDeleting = ref<boolean>(false);

  const errorMessage = ref<string>('');
  const successMessage = ref<string>('');

  const isFormModalOpen = ref<boolean>(false);
  const isDeleteModalOpen = ref<boolean>(false);

  const selectedRowForEdit = ref<AnnualPeriodItem | null>(null);
  const selectedRowForDelete = ref<AnnualPeriodItem | null>(null);

  const currentYear = new Date().getFullYear();
  const yearOptions = [
    { value: '', label: 'All Years' },
    { value: String(currentYear + 2), label: String(currentYear + 2) },
    { value: String(currentYear + 1), label: String(currentYear + 1) },
    { value: String(currentYear), label: `Current Year (${currentYear})` },
    { value: String(currentYear - 1), label: String(currentYear - 1) },
    { value: String(currentYear - 2), label: String(currentYear - 2) },
    { value: String(currentYear - 3), label: String(currentYear - 3) },
  ];

  const statusOptions = [
    { value: '', label: 'All Statuses' },
    { value: '1', label: 'Active' },
    { value: '0', label: 'Inactive' },
  ];

  const filters = reactive<PayPeriodFilters>({
    year: '',
    status: '',
    search: '',
    startdate: '',
    enddate: '',
    paydate: '',
    entries: 10,
    page: 1,
  });

  const pagination = reactive<PayPeriodPagination>({
    currentPage: 1,
    lastPage: 1,
    perPage: 10,
    total: 0,
    from: 0,
    to: 0,
  });

  let searchTimeout: ReturnType<typeof setTimeout> | null = null;

  async function fetchList() {
    isLoading.value = true;
    errorMessage.value = '';

    try {
      const params = {
        page: pagination.currentPage,
        entries: filters.entries,
        search: filters.search || undefined,
        year: filters.year || undefined,
        status: filters.status || undefined,
      };

      const res = await api.getAnnualPeriods(params);

      if (res.payrollannualperiod) {
        rows.value = res.payrollannualperiod.data || [];
        pagination.currentPage = res.payrollannualperiod.current_page || 1;
        pagination.lastPage = res.payrollannualperiod.last_page || 1;
        pagination.perPage = res.payrollannualperiod.per_page || 10;
        pagination.total = res.payrollannualperiod.total || 0;
        pagination.from = res.payrollannualperiod.from || 0;
        pagination.to = res.payrollannualperiod.to || 0;
      } else if (res.list) {
        rows.value = Array.isArray(res.list) ? (res.list as any) : [];
        pagination.total = rows.value.length;
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'Failed to fetch annual periods.';
    } finally {
      isLoading.value = false;
    }
  }

  watch(
    () => [filters.year, filters.status, filters.entries],
    () => {
      pagination.currentPage = 1;
      fetchList();
    }
  );

  watch(
    () => filters.search,
    () => {
      if (searchTimeout) clearTimeout(searchTimeout);
      searchTimeout = setTimeout(() => {
        pagination.currentPage = 1;
        fetchList();
      }, 350);
    }
  );

  function clearMessages() {
    errorMessage.value = '';
    successMessage.value = '';
  }

  function openCreateModal() {
    selectedRowForEdit.value = null;
    clearMessages();
    isFormModalOpen.value = true;
  }

  function openEditModal(row: AnnualPeriodItem) {
    selectedRowForEdit.value = row;
    clearMessages();
    isFormModalOpen.value = true;
  }

  function closeFormModal() {
    isFormModalOpen.value = false;
    selectedRowForEdit.value = null;
  }

  async function saveRow(formData: AnnualPeriodForm) {
    isSaving.value = true;
    clearMessages();

    try {
      const payload = {
        year: formData.year,
        startdate: formData.startdate,
        enddate: formData.enddate,
        paydate_13th: formData.paydate_13th || null,
        paydate_yearend: formData.paydate_yearend || null,
        status: formData.status !== undefined ? formData.status : 1,
      };

      const res = await api.saveAnnualPeriod(payload, formData.id);

      if (res.success !== false) {
        successMessage.value = typeof res.message === 'string' ? res.message : 'Annual period saved successfully.';
        closeFormModal();
        fetchList();
      } else {
        if (typeof res.message === 'object' && res.message !== null) {
          const msgs = Object.values(res.message).flat().join(' ');
          errorMessage.value = msgs || 'Validation failed. Check year uniqueness.';
        } else {
          errorMessage.value = typeof res.message === 'string' ? res.message : 'Failed to save annual period.';
        }
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'An error occurred while saving annual period.';
    } finally {
      isSaving.value = false;
    }
  }

  function openDeleteModal(row: AnnualPeriodItem) {
    selectedRowForDelete.value = row;
    clearMessages();
    isDeleteModalOpen.value = true;
  }

  function closeDeleteModal() {
    isDeleteModalOpen.value = false;
    selectedRowForDelete.value = null;
  }

  async function deleteRow() {
    if (!selectedRowForDelete.value) return;
    isDeleting.value = true;
    clearMessages();

    try {
      const res = await api.deleteAnnualPeriod(selectedRowForDelete.value.id);
      if (res.success !== false) {
        successMessage.value = typeof res.message === 'string' ? res.message : 'Annual period deleted successfully.';
        closeDeleteModal();
        fetchList();
      } else {
        errorMessage.value = typeof res.message === 'string' ? res.message : 'Failed to delete annual period.';
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'An error occurred while deleting.';
    } finally {
      isDeleting.value = false;
    }
  }

  return {
    rows,
    isLoading,
    isSaving,
    isDeleting,
    errorMessage,
    successMessage,
    isFormModalOpen,
    isDeleteModalOpen,
    selectedRowForEdit,
    selectedRowForDelete,
    yearOptions,
    statusOptions,
    filters,
    pagination,
    fetchList,
    openCreateModal,
    openEditModal,
    closeFormModal,
    saveRow,
    openDeleteModal,
    closeDeleteModal,
    deleteRow,
  };
}
