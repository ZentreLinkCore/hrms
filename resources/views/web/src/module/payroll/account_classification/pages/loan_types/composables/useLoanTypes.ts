import { ref, reactive, watch, onMounted, onUnmounted } from 'vue';
import { useLoanTypesApi } from '../api/loan_types.api';
import type {
  LoanTypeRow,
  LoanTypePayload,
  LoanTypeFilters,
  TransactionTypeOption,
  LoanTypePaginatorMeta,
} from '../types/types.loan_types';
import { debounce } from '@/src/utils/debounce';

export function useLoanTypes() {
  const api = useLoanTypesApi();

  const isLoading = ref(false);
  const isSaving = ref(false);
  const isUploading = ref(false);
  const items = ref<LoanTypeRow[]>([]);
  const transactionTypes = ref<TransactionTypeOption[]>([]);

  const paginator = reactive<LoanTypePaginatorMeta>({
    current_page: 1,
    last_page: 1,
    total: 0,
    per_page: 10,
    from: 0,
    to: 0,
  });

  const filters = reactive<LoanTypeFilters>({
    desc: '',
    type: '',
    status: '',
    entries: 10,
    page: 1,
  });

  // Modal controls
  const isFormModalOpen = ref(false);
  const isUploadModalOpen = ref(false);
  const isDeleteModalOpen = ref(false);
  const selectedItem = ref<LoanTypeRow | null>(null);
  const formErrors = ref<Record<string, string>>({});
  const serverMessage = ref<string>('');
  const uploadDuplicates = ref<any[]>([]);

  const debouncedFetch = debounce(() => {
    filters.page = 1;
    fetchList();
  }, 300);

  watch(
    () => filters.desc,
    () => {
      debouncedFetch();
    }
  );

  watch(
    [() => filters.type, () => filters.status, () => filters.entries],
    () => {
      filters.page = 1;
      fetchList();
    }
  );

  async function fetchList() {
    isLoading.value = true;
    try {
      const res = await api.getLoanTypes(filters);
      const paginatorData = res?.loantype || res?.data;
      if (paginatorData) {
        items.value = paginatorData.data || [];
        paginator.current_page = paginatorData.current_page || 1;
        paginator.last_page = paginatorData.last_page || 1;
        paginator.total = paginatorData.total || 0;
        paginator.per_page = paginatorData.per_page || 10;
        paginator.from =
          paginatorData.from ?? (paginator.total > 0 ? (paginator.current_page - 1) * paginator.per_page + 1 : 0);
        paginator.to =
          paginatorData.to ?? Math.min(paginator.current_page * paginator.per_page, paginator.total);
      }
    } catch (error) {
      console.error('Failed to fetch loan types:', error);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchTransactionTypes() {
    try {
      const options = await api.getTransactionTypeOptions();
      transactionTypes.value = options || [];
    } catch (error) {
      console.error('Failed to fetch transaction types:', error);
    }
  }

  function changePage(page: number) {
    if (page < 1 || page > paginator.last_page) return;
    filters.page = page;
    fetchList();
  }

  function openCreateModal() {
    selectedItem.value = null;
    formErrors.value = {};
    serverMessage.value = '';
    isFormModalOpen.value = true;
  }

  function openEditModal(item: LoanTypeRow) {
    selectedItem.value = { ...item };
    formErrors.value = {};
    serverMessage.value = '';
    isFormModalOpen.value = true;
  }

  function closeFormModal() {
    isFormModalOpen.value = false;
    selectedItem.value = null;
    formErrors.value = {};
    serverMessage.value = '';
  }

  async function handleSave(payload: LoanTypePayload) {
    isSaving.value = true;
    formErrors.value = {};
    serverMessage.value = '';
    try {
      const res = await api.saveLoanType(payload);
      if (res.success) {
        closeFormModal();
        fetchList();
      } else {
        if (typeof res.message === 'object' && res.message !== null) {
          const firstKey = Object.keys(res.message)[0];
          const errVal = res.message[firstKey];
          serverMessage.value = Array.isArray(errVal) ? errVal[0] : String(errVal);
        } else {
          serverMessage.value = res.message || 'Failed to save loan type.';
        }
      }
    } catch (error: any) {
      serverMessage.value = error?.response?.data?.message || error?.message || 'An unexpected error occurred.';
    } finally {
      isSaving.value = false;
    }
  }

  function confirmDelete(item: LoanTypeRow) {
    selectedItem.value = item;
    isDeleteModalOpen.value = true;
  }

  function closeDeleteModal() {
    isDeleteModalOpen.value = false;
    selectedItem.value = null;
  }

  async function handleDelete() {
    if (!selectedItem.value?.id) return;
    isLoading.value = true;
    try {
      const res = await api.deleteLoanType(selectedItem.value.id);
      if (res.success) {
        closeDeleteModal();
        fetchList();
      } else {
        serverMessage.value = res.message || 'Failed to delete loan type.';
      }
    } catch (error: any) {
      console.error('Failed to delete loan type:', error);
    } finally {
      isLoading.value = false;
    }
  }

  function openUploadModal() {
    uploadDuplicates.value = [];
    serverMessage.value = '';
    isUploadModalOpen.value = true;
  }

  function closeUploadModal() {
    isUploadModalOpen.value = false;
    uploadDuplicates.value = [];
    serverMessage.value = '';
  }

  async function handleUpload(file: File) {
    isUploading.value = true;
    uploadDuplicates.value = [];
    serverMessage.value = '';
    try {
      const res = await api.uploadLoanTypes(file);
      if (res.success) {
        closeUploadModal();
        fetchList();
      } else {
        serverMessage.value = res.message || 'Failed to upload loan types.';
        if (res.duplicates && res.duplicates.length > 0) {
          uploadDuplicates.value = res.duplicates;
        }
      }
    } catch (error: any) {
      serverMessage.value = error?.response?.data?.message || error?.message || 'Error uploading file.';
    } finally {
      isUploading.value = false;
    }
  }

  onMounted(() => {
    fetchList();
    fetchTransactionTypes();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    isSaving,
    isUploading,
    items,
    paginator,
    filters,
    transactionTypes,
    isFormModalOpen,
    isUploadModalOpen,
    isDeleteModalOpen,
    selectedItem,
    formErrors,
    serverMessage,
    uploadDuplicates,
    fetchList,
    changePage,
    openCreateModal,
    openEditModal,
    closeFormModal,
    handleSave,
    confirmDelete,
    closeDeleteModal,
    handleDelete,
    openUploadModal,
    closeUploadModal,
    handleUpload,
  };
}
