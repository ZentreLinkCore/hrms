import { ref, reactive, computed, watch, onMounted, onUnmounted } from 'vue';
import { useBatchEntriesApi } from '../api/batch_entries.api';
import type {
  PayrollEntryBatch,
  PayrollEntry,
  PayPeriodOption,
  TransactionTypeOption,
  BatchEntriesFilterParams,
  BatchUploadResponse,
} from '../types/types.batch_entries';
import { debounce } from '@/src/utils/debounce';
import { confirmAlert } from '@/src/utils/confirmAlert';

export function useBatchEntries() {
  const api = useBatchEntriesApi();

  // Loading States
  const isLoading = ref(false);
  const isUploading = ref(false);
  const isCommitting = ref(false);

  // Data Arrays
  const batches = ref<PayrollEntryBatch[]>([]);
  const totalBatches = ref(0);
  const payPeriodOptions = ref<PayPeriodOption[]>([]);
  const transactionTypeOptions = ref<TransactionTypeOption[]>([]);

  // Filter States
  const filters = reactive<BatchEntriesFilterParams>({
    search: '',
    idpayperiod: '',
    status: '',
    page: 1,
    per_page: 10,
  });

  // Modal States
  const isUploadModalOpen = ref(false);
  const isDetailModalOpen = ref(false);

  // Upload & Staging State
  const uploadPayPeriodId = ref<number | undefined>(undefined);
  const selectedFile = ref<File | null>(null);
  const previewResult = ref<BatchUploadResponse | null>(null);
  const previewFilter = ref<'all' | 'valid' | 'invalid'>('all');

  // Detail Modal State
  const selectedBatch = ref<PayrollEntryBatch | null>(null);
  const selectedBatchEntries = ref<PayrollEntry[]>([]);

  // Metrics
  const totalImportedRows = computed(() =>
    batches.value.reduce((sum, b) => sum + Number(b.posted_rows || 0), 0)
  );

  const totalImportedAmount = computed(() =>
    batches.value.reduce((sum, b) => sum + Number(b.total_amount || 0), 0)
  );

  const selectedPayPeriodObj = computed(() =>
    payPeriodOptions.value.find((p) => p.id === uploadPayPeriodId.value)
  );

  const isClosedPeriod = computed(() => selectedPayPeriodObj.value?.pay_process_status === 1);

  const filteredPreviewRows = computed(() => {
    if (!previewResult.value) return [];
    if (previewFilter.value === 'valid') {
      return previewResult.value.rows.filter((r) => r.is_valid);
    }
    if (previewFilter.value === 'invalid') {
      return previewResult.value.rows.filter((r) => !r.is_valid);
    }
    return previewResult.value.rows;
  });

  const paginationData = computed(() => {
    const page = Number(filters.page) || 1;
    const perPage = Number(filters.per_page) || 10;
    const total = totalBatches.value || 0;
    const from = total === 0 ? 0 : (page - 1) * perPage + 1;
    const to = Math.min(page * perPage, total);
    const lastPage = Math.max(1, Math.ceil(total / perPage));

    return {
      from,
      to,
      total,
      currentPage: page,
      lastPage,
    };
  });

  // Debounced search watcher
  const debouncedFetchBatches = debounce(() => {
    filters.page = 1;
    fetchBatches();
  }, 300);

  watch(
    () => filters.search,
    () => {
      debouncedFetchBatches();
    }
  );

  watch(
    [() => filters.idpayperiod, () => filters.status],
    () => {
      filters.page = 1;
      fetchBatches();
    }
  );

  async function fetchBatches() {
    isLoading.value = true;
    try {
      const res = await api.getBatches(filters);
      batches.value = res.data;
      totalBatches.value = res.total;
    } catch (err) {
      console.error('Failed to fetch batch list:', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchInitData() {
    try {
      const [periods, transtypes] = await Promise.all([
        api.getPayPeriods(),
        api.getTransactionTypes(),
      ]);
      payPeriodOptions.value = periods;
      transactionTypeOptions.value = transtypes;
      uploadPayPeriodId.value = periods.find((p) => !p.is_closed)?.id || periods[0]?.id;
    } catch (err) {
      console.error('Failed to fetch initial options:', err);
    }
  }

  function openUploadModal() {
    selectedFile.value = null;
    previewResult.value = null;
    previewFilter.value = 'all';
    if (!uploadPayPeriodId.value) {
      uploadPayPeriodId.value = payPeriodOptions.value.find((p) => !p.is_closed)?.id || payPeriodOptions.value[0]?.id;
    }
    isUploadModalOpen.value = true;
  }

  function closeUploadModal() {
    isUploadModalOpen.value = false;
    selectedFile.value = null;
    previewResult.value = null;
  }

  async function openDetailModal(batch: PayrollEntryBatch) {
    selectedBatch.value = batch;
    selectedBatchEntries.value = [];
    isDetailModalOpen.value = true;

    try {
      const { entries } = await api.getBatchDetails(batch.id);
      selectedBatchEntries.value = entries;
    } catch (err) {
      console.error('Failed to fetch batch entries:', err);
    }
  }

  function closeDetailModal() {
    isDetailModalOpen.value = false;
    selectedBatch.value = null;
    selectedBatchEntries.value = [];
  }

  function handleFileDrop(file: File) {
    if (!file.name.match(/\.(xlsx|xls|csv)$/i)) {
      confirmAlert({
        type: 'warning',
        title: 'Invalid File Type',
        message: 'Please upload a valid Excel (.xlsx, .xls) or CSV file.',
      });
      return;
    }
    selectedFile.value = file;
    previewResult.value = null;
  }

  async function uploadAndPreviewFile() {
    if (!selectedFile.value) {
      await confirmAlert({
        type: 'warning',
        title: 'No File Selected',
        message: 'Please select an Excel or CSV batch file to upload.',
      });
      return;
    }

    if (!uploadPayPeriodId.value) {
      await confirmAlert({
        type: 'warning',
        title: 'No Pay Period Selected',
        message: 'Please select the target pay period for this batch.',
      });
      return;
    }

    if (isClosedPeriod.value) {
      await confirmAlert({
        type: 'warning',
        title: 'Closed Pay Period',
        message: 'The selected pay period is already closed and locked. Batch entries cannot be uploaded into closed periods.',
      });
      return;
    }

    isUploading.value = true;
    try {
      const result = await api.uploadBatchFile(selectedFile.value, uploadPayPeriodId.value);
      previewResult.value = result;
    } catch (err) {
      console.error('Failed to upload and validate file:', err);
      await confirmAlert({
        type: 'danger',
        title: 'File Upload Failed',
        message: 'An error occurred while parsing the file. Ensure it follows the required column schema.',
      });
    } finally {
      isUploading.value = false;
    }
  }

  async function commitBatch() {
    if (!previewResult.value) return;

    if (previewResult.value.valid_rows_count === 0) {
      await confirmAlert({
        type: 'warning',
        title: 'No Valid Rows',
        message: 'There are no valid rows to commit in this batch file. Please fix the validation errors and re-upload.',
      });
      return;
    }

    if (previewResult.value.invalid_rows_count > 0) {
      const confirmCommitPartial = await confirmAlert({
        type: 'warning',
        title: 'Validation Errors Present',
        message: `This file contains ${previewResult.value.invalid_rows_count} rejected row(s) with errors. Only the ${previewResult.value.valid_rows_count} valid row(s) will be committed into payroll entries. Do you wish to continue?`,
        confirmText: 'Commit Valid Rows Only',
        cancelText: 'Cancel',
      });

      if (!confirmCommitPartial) return;
    } else {
      const confirmCommit = await confirmAlert({
        type: 'update',
        title: 'Commit Batch Entries',
        message: `Are you sure you want to commit ${previewResult.value.valid_rows_count} valid row(s) totaling ₱${previewResult.value.total_valid_amount.toLocaleString('en-US', { minimumFractionDigits: 2 })} into payroll entries?`,
        confirmText: 'Commit Batch',
        cancelText: 'Cancel',
      });

      if (!confirmCommit) return;
    }

    isCommitting.value = true;
    try {
      await api.commitBatch({
        idpayperiod: uploadPayPeriodId.value!,
        filename: previewResult.value.filename,
        rows: previewResult.value.rows,
      });

      closeUploadModal();
      await fetchBatches();

      await confirmAlert({
        type: 'success',
        title: 'Batch Committed Successfully',
        message: 'The batch payroll entries have been created and posted for payroll processing.',
      });
    } catch (err) {
      console.error('Failed to commit batch:', err);
      await confirmAlert({
        type: 'danger',
        title: 'Commit Failed',
        message: 'An error occurred while writing batch entries to database. Transaction has been rolled back.',
      });
    } finally {
      isCommitting.value = false;
    }
  }

  async function deleteBatch(batch: PayrollEntryBatch) {
    const period = payPeriodOptions.value.find((p) => p.id === batch.idpayperiod);
    if (period?.pay_process_status === 1) {
      await confirmAlert({
        type: 'warning',
        title: 'Closed Period',
        message: 'This batch belongs to a closed pay period and cannot be deleted.',
      });
      return;
    }

    const confirmed = await confirmAlert({
      type: 'danger',
      title: 'Delete Batch Record',
      message: `Are you sure you want to delete batch "${batch.filename}"? This will permanently delete all ${batch.posted_rows} posted payroll entries created by this batch.`,
      confirmText: 'Delete Batch',
      cancelText: 'Cancel',
    });

    if (!confirmed) return;

    try {
      await api.deleteBatch(batch.id);
      await fetchBatches();
      await confirmAlert({
        type: 'success',
        title: 'Batch Deleted',
        message: `Batch "${batch.filename}" and its associated entries have been removed.`,
      });
    } catch (err) {
      console.error('Failed to delete batch:', err);
    }
  }

  function downloadSampleTemplate() {
    const csvContent =
      'data:text/csv;charset=utf-8,' +
      'empid,transaction_type,amount,remarks\n' +
      'EMP-001,OT_ADJ,3500.00,Weekend overtime adjustment\n' +
      'EMP-002,ALLOW_MEAL,2000.00,Field work meal allowance\n' +
      'EMP-004,DED_UNIFORM,1200.00,Uniform replacement fee\n';

    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', 'Payroll_Batch_Entries_Template.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  }

  function handlePageChange(newPage: number) {
    filters.page = newPage;
    fetchBatches();
  }

  function resetFilters() {
    filters.search = '';
    filters.idpayperiod = '';
    filters.status = '';
    filters.page = 1;
    fetchBatches();
  }

  onMounted(async () => {
    await fetchInitData();
    await fetchBatches();
  });

  onUnmounted(() => {
    debouncedFetchBatches.cancel();
  });

  return {
    // State
    isLoading,
    isUploading,
    isCommitting,
    batches,
    totalBatches,
    payPeriodOptions,
    transactionTypeOptions,
    filters,

    // Upload & Staging
    isUploadModalOpen,
    uploadPayPeriodId,
    selectedFile,
    previewResult,
    previewFilter,
    filteredPreviewRows,
    isClosedPeriod,

    // Detail Modal
    isDetailModalOpen,
    selectedBatch,
    selectedBatchEntries,

    // Computeds
    totalImportedRows,
    totalImportedAmount,
    paginationData,

    // Actions
    fetchBatches,
    openUploadModal,
    closeUploadModal,
    openDetailModal,
    closeDetailModal,
    handleFileDrop,
    uploadAndPreviewFile,
    commitBatch,
    deleteBatch,
    downloadSampleTemplate,
    handlePageChange,
    resetFilters,
  };
}
