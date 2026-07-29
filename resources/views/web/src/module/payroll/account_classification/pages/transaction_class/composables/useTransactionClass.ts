import { ref, reactive, watch, onMounted, onUnmounted } from 'vue';
import { useTransactionClassApi } from '../api/transaction_class.api';
import type {
  TransactionClassRow,
  TransactionClassFilters,
  TransactionClassPayload,
} from '../types/types.transaction_class';
import { debounce } from '@/src/utils/debounce';

export function useTransactionClass() {
  const api = useTransactionClassApi();

  const isLoading = ref(false);
  const isSaving = ref(false);
  const isDeleting = ref(false);
  const isUploading = ref(false);

  const rows = ref<TransactionClassRow[]>([]);
  const pagination = reactive({
    currentPage: 1,
    lastPage: 1,
    perPage: 10,
    total: 0,
    from: 0,
    to: 0,
  });

  const filters = reactive<TransactionClassFilters>({
    desc: '',
    istax: '',
    transtype: '',
    status: '',
    entries: 10,
    page: 1,
  });

  const isFormModalOpen = ref(false);
  const isUploadModalOpen = ref(false);
  const isDeleteModalOpen = ref(false);

  const selectedRowForEdit = ref<TransactionClassRow | null>(null);
  const selectedRowForDelete = ref<TransactionClassRow | null>(null);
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
    [
      () => filters.istax,
      () => filters.transtype,
      () => filters.status,
      () => filters.entries,
    ],
    () => {
      fetchList(1);
    }
  );

  async function fetchList(page = 1) {
    isLoading.value = true;
    errorMessage.value = '';
    filters.page = page;

    try {
      const res = await api.getTransactionClasses({
        ...filters,
        entries: Number(filters.entries) || 10,
        page: page,
      });

      if (res && res.transclass) {
        rows.value = res.transclass.data || [];
        pagination.currentPage = res.transclass.current_page || 1;
        pagination.lastPage = res.transclass.last_page || 1;
        pagination.perPage = res.transclass.per_page || 10;
        pagination.total = res.transclass.total || 0;
        pagination.from =
          (pagination.currentPage - 1) * pagination.perPage + 1;
        pagination.to = Math.min(
          pagination.currentPage * pagination.perPage,
          pagination.total
        );
      }
    } catch (err: any) {
      console.error('Error fetching transaction classes:', err);
      errorMessage.value =
        err?.message || 'Failed to load transaction classes.';
    } finally {
      isLoading.value = false;
    }
  }

  function openCreateModal() {
    selectedRowForEdit.value = null;
    isFormModalOpen.value = true;
  }

  function openEditModal(row: TransactionClassRow) {
    selectedRowForEdit.value = { ...row };
    isFormModalOpen.value = true;
  }

  function closeFormModal() {
    isFormModalOpen.value = false;
    selectedRowForEdit.value = null;
  }

  async function saveRow(payload: TransactionClassPayload) {
    isSaving.value = true;
    errorMessage.value = '';
    successMessage.value = '';

    try {
      const res = await api.saveTransactionClass(payload);
      if (res.success) {
        successMessage.value = typeof res.message === 'string' ? res.message : 'Transaction Class saved successfully.';
        closeFormModal();
        await fetchList(pagination.currentPage);
      } else {
        if (typeof res.message === 'object' && res.message !== null) {
          const firstError = Object.values(res.message).flat()[0];
          errorMessage.value = (firstError as string) || 'Validation error occurred.';
        } else {
          errorMessage.value = res.message || 'Failed to save Transaction Class.';
        }
      }
    } catch (err: any) {
      console.error('Error saving transaction class:', err);
      errorMessage.value = err?.message || 'Error occurred while saving.';
    } finally {
      isSaving.value = false;
    }
  }

  function openDeleteModal(row: TransactionClassRow) {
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
      const res = await api.deleteTransactionClass(selectedRowForDelete.value.id);
      if (res.success) {
        successMessage.value = res.message || 'Transaction Class deleted successfully.';
        closeDeleteModal();
        await fetchList(pagination.currentPage);
      } else {
        errorMessage.value = res.message || 'Failed to delete Transaction Class.';
      }
    } catch (err: any) {
      console.error('Error deleting transaction class:', err);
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
      const res = await api.uploadTransactionClass(file);
      if (res.success) {
        successMessage.value = res.message || 'File uploaded successfully.';
        closeUploadModal();
        await fetchList(1);
      } else {
        uploadDuplicates.value = res.duplicates || [];
        errorMessage.value = res.message || 'Upload failed due to duplicates or validation errors.';
      }
    } catch (err: any) {
      console.error('Error uploading transaction class file:', err);
      errorMessage.value = err?.message || 'Error occurred during file upload.';
    } finally {
      isUploading.value = false;
    }
  }

  onMounted(() => {
    fetchList(1);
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
