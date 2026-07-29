import { ref, reactive, watch, onMounted, onUnmounted } from 'vue';
import { useSapCodeApi } from '../api/sap_code.api';
import type {
  SapCodeRow,
  SapCodeFilters,
  SapCodeFilterOption,
  SapCodePayload,
} from '../types/types.sap_code';
import { debounce } from '@/src/utils/debounce';

export function useSapCode() {
  const api = useSapCodeApi();

  const isLoading = ref(false);
  const isSaving = ref(false);
  const isDeleting = ref(false);
  const isUploading = ref(false);

  const rows = ref<SapCodeRow[]>([]);
  const coaOptions = ref<SapCodeFilterOption[]>([]);
  const sapCodeOptions = ref<SapCodeFilterOption[]>([]);

  const pagination = reactive({
    currentPage: 1,
    lastPage: 1,
    perPage: 10,
    total: 0,
    from: 0,
    to: 0,
  });

  const filters = reactive<SapCodeFilters>({
    search: '',
    desc: '',
    sap_code: '',
    status: '',
    entries: 10,
    page: 1,
  });

  // Modal States
  const isFormModalOpen = ref(false);
  const isUploadModalOpen = ref(false);
  const isDeleteModalOpen = ref(false);

  const selectedRowForEdit = ref<SapCodeRow | null>(null);
  const selectedRowForDelete = ref<SapCodeRow | null>(null);
  const uploadDuplicates = ref<any[]>([]);

  const errorMessage = ref('');
  const successMessage = ref('');

  const debouncedFetch = debounce(() => {
    filters.page = 1;
    fetchList(1);
  }, 300);

  watch(
    () => filters.search,
    () => {
      debouncedFetch();
    }
  );

  watch(
    [() => filters.desc, () => filters.sap_code, () => filters.status, () => filters.entries],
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
        sap_code: filters.sap_code,
        status: filters.status,
        entries: filters.entries,
        page: filters.page,
      });

      rows.value = res.sapcode?.data || [];
      pagination.currentPage = res.sapcode?.current_page || 1;
      pagination.lastPage = res.sapcode?.last_page || 1;
      pagination.perPage = res.sapcode?.per_page || filters.entries;
      pagination.total = res.sapcode?.total || 0;
      pagination.from = res.sapcode?.from || 0;
      pagination.to = res.sapcode?.to || 0;

      if (res.filtersapcode) {
        coaOptions.value = res.filtersapcode.coa_desc || [];
        sapCodeOptions.value = res.filtersapcode.sap_code || [];
      }
    } catch (err: any) {
      errorMessage.value = err.message || 'Failed to fetch SAP Codes';
    } finally {
      isLoading.value = false;
    }
  }

  function openCreateModal() {
    selectedRowForEdit.value = null;
    isFormModalOpen.value = true;
  }

  function openEditModal(row: SapCodeRow) {
    selectedRowForEdit.value = { ...row };
    isFormModalOpen.value = true;
  }

  async function saveRow(payload: SapCodePayload) {
    isSaving.value = true;
    errorMessage.value = '';

    try {
      // Coerce status to numeric 1 or 0 unconditionally
      const cleanPayload: SapCodePayload = {
        ...payload,
        status: payload.status !== undefined ? Number(payload.status) : 1,
      };

      const res = await api.saveData(cleanPayload);
      if (res.success) {
        successMessage.value = typeof res.message === 'string' ? res.message : 'SAP Code saved successfully';
        isFormModalOpen.value = false;
        fetchList(filters.page);
      } else {
        if (typeof res.message === 'object') {
          const firstErr = Object.values(res.message)[0]?.[0];
          errorMessage.value = firstErr || 'Validation failed';
        } else {
          errorMessage.value = res.message || 'Failed to save SAP Code';
        }
      }
    } catch (err: any) {
      errorMessage.value = err.message || 'Error occurred while saving';
    } finally {
      isSaving.value = false;
    }
  }

  function openDeleteModal(row: SapCodeRow) {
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
        successMessage.value = res.message || 'SAP Code deleted';
        closeDeleteModal();
        fetchList(filters.page);
      } else {
        errorMessage.value = res.message || 'Failed to delete SAP Code';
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
    coaOptions,
    sapCodeOptions,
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
