import { ref, reactive, watch, onMounted, onUnmounted } from 'vue';
import { useChartOfAccountApi } from '../api/chart_of_account.api';
import type {
  ChartOfAccountRow,
  ChartOfAccountFilters,
  ChartOfAccountFilterOption,
  ChartOfAccountPayload,
} from '../types/types.chart_of_account';
import { debounce } from '@/src/utils/debounce';

export function useChartOfAccount() {
  const api = useChartOfAccountApi();

  const isLoading = ref(false);
  const isSaving = ref(false);
  const isDeleting = ref(false);
  const isUploading = ref(false);

  const rows = ref<ChartOfAccountRow[]>([]);
  const coaFilterOptions = ref<ChartOfAccountFilterOption[]>([]);

  const pagination = reactive({
    currentPage: 1,
    lastPage: 1,
    perPage: 10,
    total: 0,
    from: 0,
    to: 0,
  });

  const filters = reactive<ChartOfAccountFilters>({
    search: '',
    desc: '',
    type: '',
    status: '',
    entries: 10,
    page: 1,
  });

  // Modal States
  const isFormModalOpen = ref(false);
  const isUploadModalOpen = ref(false);
  const isDeleteModalOpen = ref(false);

  const selectedRowForEdit = ref<ChartOfAccountRow | null>(null);
  const selectedRowForDelete = ref<ChartOfAccountRow | null>(null);
  const uploadDuplicates = ref<any[]>([]);

  const errorMessage = ref('');
  const successMessage = ref('');

  // Debounced search for free-text search / type filter
  const debouncedFetch = debounce(() => {
    filters.page = 1;
    fetchList(1);
  }, 300);

  watch(
    [() => filters.search, () => filters.type],
    () => {
      debouncedFetch();
    }
  );

  // Instant trigger filters
  watch(
    [() => filters.desc, () => filters.status, () => filters.entries],
    () => {
      filters.page = 1;
      fetchList(1);
    }
  );

  async function fetchList(page = filters.page) {
    filters.page = page;
    isLoading.value = true;
    errorMessage.value = '';

    try {
      const res = await api.getData({
        search: filters.search,
        desc: filters.desc,
        type: filters.type,
        status: filters.status,
        entries: filters.entries,
        page: filters.page,
      });

      rows.value = res.coa?.data || [];
      pagination.currentPage = res.coa?.current_page || 1;
      pagination.lastPage = res.coa?.last_page || 1;
      pagination.perPage = res.coa?.per_page || filters.entries;
      pagination.total = res.coa?.total || 0;
      pagination.from = res.coa?.from || 0;
      pagination.to = res.coa?.to || 0;

      if (res.filter?.coa_desc) {
        coaFilterOptions.value = res.filter.coa_desc;
      }
    } catch (err: any) {
      errorMessage.value = err.message || 'Failed to fetch Chart of Accounts';
    } finally {
      isLoading.value = false;
    }
  }

  function openCreateModal() {
    selectedRowForEdit.value = null;
    isFormModalOpen.value = true;
  }

  function openEditModal(row: ChartOfAccountRow) {
    selectedRowForEdit.value = { ...row };
    isFormModalOpen.value = true;
  }

  async function saveRow(payload: ChartOfAccountPayload) {
    isSaving.value = true;
    errorMessage.value = '';

    try {
      // Coerce status to numeric 1 or 0 unconditionally
      const cleanPayload: ChartOfAccountPayload = {
        ...payload,
        status: payload.status !== undefined ? Number(payload.status) : 1,
      };

      const res = await api.saveData(cleanPayload);
      if (res.success) {
        successMessage.value = typeof res.message === 'string' ? res.message : 'Chart of Account saved successfully';
        isFormModalOpen.value = false;
        fetchList(filters.page);
      } else {
        if (typeof res.message === 'object') {
          const firstErr = Object.values(res.message)[0]?.[0];
          errorMessage.value = firstErr || 'Validation failed';
        } else {
          errorMessage.value = res.message || 'Failed to save Chart of Account';
        }
      }
    } catch (err: any) {
      errorMessage.value = err.message || 'Error occurred while saving';
    } finally {
      isSaving.value = false;
    }
  }

  function openDeleteModal(row: ChartOfAccountRow) {
    selectedRowForDelete.value = row;
    isDeleteModalOpen.value = true;
  }

  function closeDeleteModal() {
    isDeleteModalOpen.value = false;
    selectedRowForDelete.value = null;
  }

  async function deleteRow() {
    if (!selectedRowForDelete.value) return;
    isDeleting.value = true;

    try {
      const res = await api.deleteData(selectedRowForDelete.value.id);
      if (res.success) {
        successMessage.value = res.message || 'Chart of Account deleted';
        closeDeleteModal();
        fetchList(filters.page);
      } else {
        errorMessage.value = res.message || 'Failed to delete Chart of Account';
      }
    } catch (err: any) {
      errorMessage.value = err.message || 'Error occurred while deleting';
    } finally {
      isDeleting.value = false;
    }
  }

  function openUploadModal() {
    uploadDuplicates.value = [];
    isUploadModalOpen.value = true;
  }

  async function uploadFile(file: File) {
    isUploading.value = true;
    uploadDuplicates.value = [];
    errorMessage.value = '';

    try {
      const res = await api.uploadData(file);
      if (res.success) {
        successMessage.value = res.message || 'File imported successfully';
        isUploadModalOpen.value = false;
        fetchList(1);
      } else {
        uploadDuplicates.value = res.duplicates || [];
        errorMessage.value = res.message || 'Excel import encountered errors';
      }
    } catch (err: any) {
      errorMessage.value = err.message || 'Upload failed';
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
    isLoading,
    isSaving,
    isDeleting,
    isUploading,
    rows,
    coaFilterOptions,
    pagination,
    filters,
    isFormModalOpen,
    isUploadModalOpen,
    isDeleteModalOpen,
    selectedRowForEdit,
    selectedRowForDelete,
    uploadDuplicates,
    errorMessage,
    successMessage,
    fetchList,
    openCreateModal,
    openEditModal,
    saveRow,
    openDeleteModal,
    closeDeleteModal,
    deleteRow,
    openUploadModal,
    uploadFile,
  };
}
