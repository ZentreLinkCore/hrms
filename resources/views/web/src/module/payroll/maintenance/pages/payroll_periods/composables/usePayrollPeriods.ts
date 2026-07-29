import { ref, reactive, watch, onMounted, onUnmounted } from 'vue';
import { usePayrollPeriodsApi } from '../api/payroll_periods.api';
import type { PayPeriodItem, PayPeriodFilters, PayPeriodForm, PayPeriodPagination } from '../types/types.payroll_periods';
import { debounce } from '@/src/utils/debounce';

export function usePayrollPeriods() {
  const api = usePayrollPeriodsApi();

  const rows = ref<PayPeriodItem[]>([]);
  const isLoading = ref<boolean>(false);
  const isSaving = ref<boolean>(false);
  const isDeleting = ref<boolean>(false);
  const isUploading = ref<boolean>(false);

  const errorMessage = ref<string>('');
  const successMessage = ref<string>('');
  const warningMessage = ref<string>('');

  const isFormModalOpen = ref<boolean>(false);
  const isUploadModalOpen = ref<boolean>(false);
  const isDeleteModalOpen = ref<boolean>(false);

  const selectedRowForEdit = ref<PayPeriodItem | null>(null);
  const selectedRowForDelete = ref<PayPeriodItem | null>(null);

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
    { value: '0', label: 'Open / Active' },
    { value: '1', label: 'Closed / Locked' },
  ];

  const periodTypeOptions = [
    { value: 'Semi-Monthly', label: 'Semi-Monthly' },
    { value: 'Monthly', label: 'Monthly' },
    { value: 'Weekly', label: 'Weekly' },
    { value: 'Bi-Weekly', label: 'Bi-Weekly' },
  ];

  const filters = reactive<PayPeriodFilters>({
    year: String(currentYear),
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

  const debouncedFetch = debounce(() => {
    fetchList();
  }, 300);

  watch(
    () => filters.search,
    () => {
      filters.page = 1;
      debouncedFetch();
    }
  );

  watch(
    [
      () => filters.year,
      () => filters.status,
      () => filters.startdate,
      () => filters.enddate,
      () => filters.paydate,
      () => filters.entries,
    ],
    () => {
      filters.page = 1;
      fetchList();
    }
  );

  async function fetchList(page?: number) {
    if (page) {
      filters.page = page;
    }
    isLoading.value = true;
    clearMessages();

    try {
      const res = await api.getPayPeriods({
        year: filters.year,
        status: filters.status,
        search: filters.search,
        startdate: filters.startdate,
        enddate: filters.enddate,
        paydate: filters.paydate,
        entries: filters.entries,
        page: filters.page,
      });

      if (res.payrollperiod) {
        rows.value = res.payrollperiod.data || [];
        pagination.currentPage = res.payrollperiod.current_page || 1;
        pagination.lastPage = res.payrollperiod.last_page || 1;
        pagination.perPage = res.payrollperiod.per_page || 10;
        pagination.total = res.payrollperiod.total || 0;
        pagination.from = res.payrollperiod.from || 0;
        pagination.to = res.payrollperiod.to || 0;
      } else if (res.list) {
        rows.value = res.list;
        pagination.total = res.list.length;
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'Failed to fetch payroll periods.';
    } finally {
      isLoading.value = false;
    }
  }

  function clearMessages() {
    errorMessage.value = '';
    successMessage.value = '';
    warningMessage.value = '';
  }

  function openCreateModal() {
    selectedRowForEdit.value = null;
    clearMessages();
    isFormModalOpen.value = true;
  }

  function openEditModal(row: PayPeriodItem) {
    selectedRowForEdit.value = row;
    clearMessages();
    if (Number(row.pay_process_status) === 1) {
      warningMessage.value = `Note: Payroll for '${row.period}' is closed. Caution when making changes to downstream period metadata.`;
    }
    isFormModalOpen.value = true;
  }

  function closeFormModal() {
    isFormModalOpen.value = false;
    selectedRowForEdit.value = null;
  }

  async function saveRow(formData: PayPeriodForm) {
    isSaving.value = true;
    clearMessages();

    try {
      const payload = {
        period: formData.period,
        startdate: formData.startdate,
        enddate: formData.enddate,
        paydate: formData.paydate,
        monthend: formData.monthend ? 1 : 0,
        yearend: formData.yearend ? 1 : 0,
        hascontri: Number(formData.hascontri) === 2 ? 2 : 1,
        period_type: formData.period_type,
        grace_hour: formData.grace_hour,
        daysno: formData.daysno,
        headno: formData.headno,
      };

      const res = await api.savePayPeriod(payload, formData.id);

      if (res.success !== false) {
        successMessage.value = typeof res.message === 'string' ? res.message : 'Payroll period saved successfully.';
        closeFormModal();
        fetchList();
      } else {
        if (typeof res.message === 'object' && res.message !== null) {
          const msgs = Object.values(res.message).flat().join(' ');
          errorMessage.value = msgs || 'Validation failed. Check date uniqueness.';
        } else {
          errorMessage.value = typeof res.message === 'string' ? res.message : 'Failed to save payroll period. Check date uniqueness.';
        }
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'An error occurred while saving.';
    } finally {
      isSaving.value = false;
    }
  }

  function openDeleteModal(row: PayPeriodItem) {
    selectedRowForDelete.value = row;
    clearMessages();
    if (Number(row.pay_process_status) === 1 || Number(row.tk_process_status) === 1) {
      warningMessage.value = `Warning: '${row.period}' has locked/closed timekeeping or payroll data. Deleting may affect historical calculations.`;
    }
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
      const res = await api.deletePayPeriod(selectedRowForDelete.value.id);
      if (res.success !== false) {
        successMessage.value = res.message || 'Payroll period deleted successfully.';
        closeDeleteModal();
        fetchList();
      } else {
        errorMessage.value = res.message || 'Failed to delete payroll period.';
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'An error occurred while deleting.';
    } finally {
      isDeleting.value = false;
    }
  }

  function openUploadModal() {
    clearMessages();
    isUploadModalOpen.value = true;
  }

  function closeUploadModal() {
    isUploadModalOpen.value = false;
  }

  async function uploadFile(file: File) {
    isUploading.value = true;
    clearMessages();

    try {
      const formData = new FormData();
      formData.append('file', file);

      const res = await api.uploadPayPeriod(formData);
      if (res.success !== false) {
        successMessage.value = res.message || 'File uploaded successfully.';
        closeUploadModal();
        fetchList();
      } else {
        errorMessage.value = res.message || 'Upload failed.';
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'Failed to upload file.';
    } finally {
      isUploading.value = false;
    }
  }

  onMounted(() => {
    fetchList();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    rows,
    isLoading,
    isSaving,
    isDeleting,
    isUploading,
    filters,
    pagination,
    isFormModalOpen,
    isUploadModalOpen,
    isDeleteModalOpen,
    selectedRowForEdit,
    selectedRowForDelete,
    errorMessage,
    successMessage,
    warningMessage,
    yearOptions,
    statusOptions,
    periodTypeOptions,
    fetchList,
    clearMessages,
    openCreateModal,
    openEditModal,
    closeFormModal,
    saveRow,
    openDeleteModal,
    closeDeleteModal,
    deleteRow,
    openUploadModal,
    closeUploadModal,
    uploadFile,
  };
}
