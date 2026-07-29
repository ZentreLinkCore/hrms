import { ref, reactive, watch, onMounted, onUnmounted } from 'vue';
import { usePayrollGroupsApi } from '../api/payroll_groups.api';
import {
  PROCESSING_PERIOD_OPTIONS,
  type PayrollGroup,
  type PayrollGroupFilter,
  type PayrollGroupFormData,
  type PaginationMeta,
  type FilterOption,
} from '../types/types.payroll_groups';
import { debounce } from '@/src/utils/debounce';
import * as XLSX from 'xlsx';

export function usePayrollGroups() {
  const api = usePayrollGroupsApi();

  // State
  const rows = ref<PayrollGroup[]>([]);
  const isLoading = ref(false);
  const isSaving = ref(false);
  const isDeleting = ref(false);
  const isUploading = ref(false);

  // Messages
  const successMessage = ref('');
  const errorMessage = ref('');
  const warningMessage = ref('');

  // Filters
  const filters = reactive<PayrollGroupFilter>({
    search: '',
    group: '',
    period: '',
    status: null,
    entries: 10,
    page: 1,
  });

  // Filter options
  const filterOptions = ref<{ pay_grp: FilterOption[] }>({
    pay_grp: [],
  });

  const statusOptions: FilterOption[] = [
    { value: 1, label: 'Active' },
    { value: 0, label: 'Disable' },
  ];

  const periodOptions: FilterOption[] = PROCESSING_PERIOD_OPTIONS;

  // Pagination
  const pagination = reactive<PaginationMeta>({
    currentPage: 1,
    lastPage: 1,
    total: 0,
    from: 0,
    to: 0,
    perPage: 10,
  });

  // Modals
  const isFormModalOpen = ref(false);
  const isUploadModalOpen = ref(false);
  const isDeleteModalOpen = ref(false);

  const selectedRowForEdit = ref<PayrollGroup | null>(null);
  const selectedRowForDelete = ref<PayrollGroup | null>(null);

  // Debounced search
  const debouncedFetch = debounce(() => {
    filters.page = 1;
    fetchList();
  }, 300);

  watch(
    () => filters.search,
    () => {
      debouncedFetch();
    }
  );

  watch(
    [() => filters.group, () => filters.period, () => filters.status, () => filters.entries],
    () => {
      filters.page = 1;
      fetchList();
    }
  );

  function clearMessages() {
    successMessage.value = '';
    errorMessage.value = '';
    warningMessage.value = '';
  }

  async function fetchList(page = filters.page) {
    isLoading.value = true;
    filters.page = page;
    clearMessages();

    try {
      const res = await api.getPayGroups({
        search: filters.search,
        group: filters.group,
        period: filters.period,
        status: filters.status,
        entries: filters.entries,
        page: filters.page,
      });

      const paygroupData = res.paygroup || {};
      rows.value = paygroupData.data || [];
      pagination.currentPage = paygroupData.current_page || 1;
      pagination.lastPage = paygroupData.last_page || 1;
      pagination.total = paygroupData.total || 0;
      pagination.from = paygroupData.from || 0;
      pagination.to = paygroupData.to || 0;
      pagination.perPage = paygroupData.per_page || filters.entries;

      if (res.filter?.pay_grp) {
        filterOptions.value.pay_grp = res.filter.pay_grp;
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'Failed to fetch payroll groups.';
    } finally {
      isLoading.value = false;
    }
  }

  function openCreateModal() {
    selectedRowForEdit.value = null;
    clearMessages();
    isFormModalOpen.value = true;
  }

  function openEditModal(row: PayrollGroup) {
    selectedRowForEdit.value = { ...row };
    clearMessages();
    isFormModalOpen.value = true;
  }

  async function saveRow(formData: PayrollGroupFormData) {
    isSaving.value = true;
    clearMessages();

    try {
      if (formData.id) {
        const res = await api.updatePayGroup(formData.id, formData);
        if (res.success) {
          successMessage.value = res.message || 'Pay group updated successfully.';
          isFormModalOpen.value = false;
          await fetchList();
        } else {
          errorMessage.value = typeof res.message === 'string' ? res.message : 'Validation failed.';
        }
      } else {
        const res = await api.createPayGroup(formData);
        if (res.success) {
          successMessage.value = res.message || 'Pay group added successfully.';
          isFormModalOpen.value = false;
          await fetchList();
        } else {
          errorMessage.value = typeof res.message === 'string' ? res.message : 'Validation failed.';
        }
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'An error occurred while saving the pay group.';
    } finally {
      isSaving.value = false;
    }
  }

  function openDeleteModal(row: PayrollGroup) {
    selectedRowForDelete.value = row;
    clearMessages();
    isDeleteModalOpen.value = true;
  }

  function closeDeleteModal() {
    selectedRowForDelete.value = null;
    isDeleteModalOpen.value = false;
  }

  async function deleteRow() {
    if (!selectedRowForDelete.value) return;
    isDeleting.value = true;
    clearMessages();

    try {
      const res = await api.deletePayGroup(selectedRowForDelete.value.id);
      if (res.success) {
        successMessage.value = res.message || 'Pay group deleted successfully.';
        closeDeleteModal();
        await fetchList();
      } else {
        errorMessage.value = res.message || 'Failed to delete pay group.';
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'Error occurred while deleting.';
    } finally {
      isDeleting.value = false;
    }
  }

  function openUploadModal() {
    clearMessages();
    isUploadModalOpen.value = true;
  }

  async function uploadFile(file: File) {
    isUploading.value = true;
    clearMessages();

    try {
      const formData = new FormData();
      formData.append('file', file);

      const res = await api.uploadPayGroup(formData);
      if (res.success) {
        successMessage.value = res.message || 'File uploaded successfully.';
        isUploadModalOpen.value = false;
        await fetchList();
      } else {
        errorMessage.value = res.message || 'Upload failed.';
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'Error uploading file.';
    } finally {
      isUploading.value = false;
    }
  }

  function exportToExcel() {
    const dataToExport = rows.value.map((pg) => ({
      Code: pg.code,
      'Pay Group': pg.group,
      'Processing Period': pg.period,
      Status: pg.flags === 1 ? 'Active' : 'Disable',
    }));

    const worksheet = XLSX.utils.json_to_sheet(dataToExport);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Pay Groups');
    XLSX.writeFile(workbook, `Pay_Groups_${new Date().toISOString().slice(0, 10)}.xlsx`);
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
    filterOptions,
    statusOptions,
    periodOptions,
    pagination,
    isFormModalOpen,
    isUploadModalOpen,
    isDeleteModalOpen,
    selectedRowForEdit,
    selectedRowForDelete,
    successMessage,
    errorMessage,
    warningMessage,
    fetchList,
    clearMessages,
    openCreateModal,
    openEditModal,
    saveRow,
    openDeleteModal,
    closeDeleteModal,
    deleteRow,
    openUploadModal,
    uploadFile,
    exportToExcel,
  };
}
