import { ref, reactive, watch, onMounted, onUnmounted } from 'vue';
import { useTransactionTypesApi } from '../api/transaction_types.api';
import type {
  TransactionTypeRow,
  TransactionTypeFilters,
  TransactionTypePayload,
  OptionItem,
} from '../types/types.transaction_types';
import { debounce } from '@/src/utils/debounce';

export function useTransactionTypes() {
  const api = useTransactionTypesApi();

  const isLoading = ref(false);
  const isSaving = ref(false);
  const isDeleting = ref(false);
  const isUploading = ref(false);

  const rows = ref<TransactionTypeRow[]>([]);
  const classOptions = ref<OptionItem[]>([]);
  const coaOptions = ref<OptionItem[]>([]);

  const pagination = reactive({
    currentPage: 1,
    lastPage: 1,
    perPage: 10,
    total: 0,
    from: 0,
    to: 0,
  });

  const filters = reactive<TransactionTypeFilters>({
    desc: '',
    status: '',
    entries: 10,
    page: 1,
  });

  const isFormModalOpen = ref(false);
  const isUploadModalOpen = ref(false);
  const isDeleteModalOpen = ref(false);

  const selectedRowForEdit = ref<TransactionTypeRow | null>(null);
  const selectedRowForDelete = ref<TransactionTypeRow | null>(null);
  const uploadDuplicates = ref<any[]>([]);

  const errorMessage = ref('');
  const successMessage = ref('');

  const debouncedFetch = debounce(() => {
    fetchList(1);
  }, 300);

  watch(
    () => filters.desc,
    () => {
      debouncedFetch();
    }
  );

  watch(
    [() => filters.status, () => filters.entries],
    () => {
      fetchList(1);
    }
  );

  async function fetchList(page = 1) {
    isLoading.value = true;
    errorMessage.value = '';
    filters.page = page;

    try {
      const res = await api.getTransactionTypes({
        ...filters,
        entries: Number(filters.entries) || 10,
        page: page,
      });

      if (res && res.transtypes) {
        rows.value = res.transtypes.data || [];
        pagination.currentPage = res.transtypes.current_page || 1;
        pagination.lastPage = res.transtypes.last_page || 1;
        pagination.perPage = res.transtypes.per_page || 10;
        pagination.total = res.transtypes.total || 0;
        pagination.from =
          res.transtypes.from || (pagination.currentPage - 1) * pagination.perPage + 1;
        pagination.to = res.transtypes.to || Math.min(pagination.currentPage * pagination.perPage, pagination.total);
      }
    } catch (err: any) {
      console.error('Error fetching transaction types:', err);
      errorMessage.value = err?.message || 'Failed to load transaction types.';
    } finally {
      isLoading.value = false;
    }
  }

  async function loadDropdownOptions() {
    try {
      const [classes, coas] = await Promise.all([
        api.getTransactionClassOptions(),
        api.getChartOfAccountOptions(),
      ]);
      classOptions.value = classes || [];
      coaOptions.value = coas || [];
    } catch (err) {
      console.error('Error loading dropdown options:', err);
    }
  }

  function openCreateModal() {
    selectedRowForEdit.value = null;
    isFormModalOpen.value = true;
  }

  function openEditModal(row: TransactionTypeRow) {
    selectedRowForEdit.value = { ...row };
    isFormModalOpen.value = true;
  }

  function closeFormModal() {
    isFormModalOpen.value = false;
    selectedRowForEdit.value = null;
  }

  async function saveRow(payload: TransactionTypePayload) {
    isSaving.value = true;
    errorMessage.value = '';
    successMessage.value = '';

    try {
      const res = await api.saveTransactionType(payload);
      if (res.success) {
        successMessage.value =
          typeof res.message === 'string'
            ? res.message
            : 'Transaction Type saved successfully.';
        closeFormModal();
        await fetchList(pagination.currentPage);
      } else {
        if (typeof res.message === 'object' && res.message !== null) {
          const firstError = Object.values(res.message).flat()[0];
          errorMessage.value =
            (firstError as string) || 'Validation error occurred.';
        } else {
          errorMessage.value = res.message || 'Failed to save Transaction Type.';
        }
      }
    } catch (err: any) {
      console.error('Error saving transaction type:', err);
      errorMessage.value = err?.message || 'Error occurred while saving.';
    } finally {
      isSaving.value = false;
    }
  }

  function openDeleteModal(row: TransactionTypeRow) {
    selectedRowForDelete.value = row;
    isDeleteModalOpen.value = true;
  }

  function closeDeleteModal() {
    isDeleteModalOpen.value = false;
    selectedRowForDelete.value = null;
  }

  async function deleteRow() {
    if (!selectedRowForDelete.value || !selectedRowForDelete.value.id) return;
    isDeleting.value = true;
    errorMessage.value = '';
    successMessage.value = '';

    try {
      const res = await api.deleteTransactionType(selectedRowForDelete.value.id);
      if (res.success) {
        successMessage.value =
          res.message || 'Transaction Type deleted successfully.';
        closeDeleteModal();
        await fetchList(pagination.currentPage);
      } else {
        errorMessage.value = res.message || 'Failed to delete Transaction Type.';
      }
    } catch (err: any) {
      console.error('Error deleting transaction type:', err);
      errorMessage.value = err?.message || 'Error occurred while deleting.';
    } finally {
      isDeleting.value = false;
    }
  }

  function openUploadModal() {
    uploadDuplicates.value = [];
    isUploadModalOpen.value = true;
  }

  function closeUploadModal() {
    isUploadModalOpen.value = false;
    uploadDuplicates.value = [];
  }

  async function uploadFile(file: File) {
    isUploading.value = true;
    errorMessage.value = '';
    successMessage.value = '';
    uploadDuplicates.value = [];

    try {
      const res = await api.uploadTransactionType(file);
      if (res.success) {
        successMessage.value = res.message || 'File uploaded successfully.';
        closeUploadModal();
        await fetchList(1);
      } else {
        uploadDuplicates.value = res.duplicates || [];
        errorMessage.value =
          res.message || 'Upload failed due to duplicates or validation errors.';
      }
    } catch (err: any) {
      console.error('Error uploading transaction type file:', err);
      errorMessage.value = err?.message || 'Error occurred during file upload.';
    } finally {
      isUploading.value = false;
    }
  }

  onMounted(() => {
    fetchList(1);
    loadDropdownOptions();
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
    classOptions,
    coaOptions,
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
