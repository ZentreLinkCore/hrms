import { ref, reactive, watch, onMounted, onUnmounted } from 'vue';
import { useBankListApi } from '../api/bank_list.api';
import type {
  BankItem,
  BankListFilter,
  BankFormData,
  PaginationMeta,
  FilterOption,
} from '../types/types.bank_list';
import { debounce } from '@/src/utils/debounce';
import * as XLSX from 'xlsx';

export function useBankList() {
  const api = useBankListApi();

  // State
  const rows = ref<BankItem[]>([]);
  const isLoading = ref(false);
  const isSaving = ref(false);
  const isDeleting = ref(false);
  const isUploading = ref(false);

  // Messages
  const successMessage = ref('');
  const errorMessage = ref('');
  const warningMessage = ref('');

  // Filters
  const filters = reactive<BankListFilter>({
    search: '',
    acronym: '',
    bank: '',
    status: null,
    entries: 10,
    page: 1,
  });

  // Filter options
  const filterOptions = ref<{ flr_bnklist: FilterOption[] }>({
    flr_bnklist: [],
  });

  const statusOptions: FilterOption[] = [
    { value: 1, label: 'Active' },
    { value: 0, label: 'Disable' },
  ];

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

  const selectedRowForEdit = ref<BankItem | null>(null);
  const selectedRowForDelete = ref<BankItem | null>(null);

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
    [() => filters.acronym, () => filters.bank, () => filters.status, () => filters.entries],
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
      const res = await api.getBankList({
        search: filters.search,
        acronym: filters.acronym,
        bank: filters.bank,
        status: filters.status,
        entries: filters.entries,
        page: filters.page,
      });

      const banklistData = res.banklist || {};
      rows.value = banklistData.data || [];
      pagination.currentPage = banklistData.current_page || 1;
      pagination.lastPage = banklistData.last_page || 1;
      pagination.total = banklistData.total || 0;
      pagination.from = banklistData.from || 0;
      pagination.to = banklistData.to || 0;
      pagination.perPage = banklistData.per_page || filters.entries;

      if (res.filter?.flr_bnklist) {
        filterOptions.value.flr_bnklist = res.filter.flr_bnklist;
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'Failed to fetch bank list.';
    } finally {
      isLoading.value = false;
    }
  }

  function openCreateModal() {
    selectedRowForEdit.value = null;
    clearMessages();
    isFormModalOpen.value = true;
  }

  function openEditModal(row: BankItem) {
    selectedRowForEdit.value = { ...row };
    clearMessages();
    isFormModalOpen.value = true;
  }

  async function saveRow(formData: BankFormData) {
    isSaving.value = true;
    clearMessages();

    try {
      if (formData.id) {
        const res = await api.updateBank(formData.id, formData);
        if (res.success) {
          successMessage.value = res.message || 'Bank updated successfully.';
          isFormModalOpen.value = false;
          await fetchList();
        } else {
          errorMessage.value = typeof res.message === 'string' ? res.message : 'Validation failed.';
        }
      } else {
        const res = await api.createBank(formData);
        if (res.success) {
          successMessage.value = res.message || 'Bank added successfully.';
          isFormModalOpen.value = false;
          await fetchList();
        } else {
          errorMessage.value = typeof res.message === 'string' ? res.message : 'Validation failed.';
        }
      }
    } catch (err: any) {
      errorMessage.value = err?.message || 'An error occurred while saving bank.';
    } finally {
      isSaving.value = false;
    }
  }

  function openDeleteModal(row: BankItem) {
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
      const res = await api.deleteBank(selectedRowForDelete.value.id);
      if (res.success) {
        successMessage.value = res.message || 'Bank deleted successfully.';
        closeDeleteModal();
        await fetchList();
      } else {
        errorMessage.value = res.message || 'Failed to delete bank.';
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

      const res = await api.uploadBankList(formData);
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
    const dataToExport = rows.value.map((b) => ({
      Acronym: b.acronym,
      'Bank Description': b.bank,
      Status: b.status === 1 ? 'Active' : 'Disable',
    }));

    const worksheet = XLSX.utils.json_to_sheet(dataToExport);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Bank List');
    XLSX.writeFile(workbook, `Bank_List_${new Date().toISOString().slice(0, 10)}.xlsx`);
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
