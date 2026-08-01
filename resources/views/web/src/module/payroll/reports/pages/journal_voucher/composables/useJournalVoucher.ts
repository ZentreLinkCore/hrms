import { ref, reactive, computed, onMounted, onUnmounted, watch } from 'vue';
import { useJournalVoucherApi } from '../api/journal_voucher.api';
import { debounce } from '@/src/utils/debounce';
import { formatDate } from '@/src/utils/dateFormatter';
import type {
  JournalVoucherHeaderRow,
  JournalVoucherDetailRow,
  EligiblePayRunRow,
  JvSummaryStats,
} from '../types/types.journal_voucher';

export function useJournalVoucher() {
  const api = useJournalVoucherApi();

  // Loading States
  const isLoading = ref(false);
  const isExporting = ref(false);
  const exportMessage = ref('Exporting Journal Voucher...');

  // Data list & pagination
  const jvList = ref<JournalVoucherHeaderRow[]>([]);
  const totalItems = ref(0);
  const currentPage = ref(1);
  const perPage = ref(10);

  // Filters
  const searchQuery = ref('');
  const selectedPayPeriod = ref<string | number>('');
  const selectedStatus = ref<string | number>('');
  const currentYear = new Date().getFullYear();
  const selectedYear = ref<number>(currentYear);

  // Dynamic Options for Dropdowns
  const yearOptions = computed(() => {
    const years: { value: number; label: string }[] = [];
    for (let y = currentYear; y >= currentYear - 5; y--) {
      years.push({ value: y, label: String(y) });
    }
    return years;
  });

  const periodOptions = ref<{ value: number | string; label: string }[]>([]);

  function formatPeriodOptionLabel(p: any): string {
    if (p.label) return p.label;

    const startDate = p.period_start ? new Date(p.period_start) : null;
    const endDate = p.period_end ? new Date(p.period_end) : null;

    const fullMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    if (startDate && !isNaN(startDate.getTime()) && endDate && !isNaN(endDate.getTime())) {
      const startMonth = fullMonths[startDate.getMonth()];
      const startDay = String(startDate.getDate()).padStart(2, '0');
      const endMonth = fullMonths[endDate.getMonth()];
      const endDay = String(endDate.getDate()).padStart(2, '0');
      const year = endDate.getFullYear();

      const rangeStr = (startMonth === endMonth)
        ? `${startMonth} ${startDay} - ${endDay}, ${year}`
        : `${startMonth} ${startDay} - ${endMonth} ${endDay}, ${year}`;

      // If period is purely numeric (e.g. "1", "2"), display date range cleanly
      if (!p.period || /^\d+$/.test(String(p.period).trim())) {
        return rangeStr;
      }

      return `${p.period} (${rangeStr})`;
    }

    return p.period ? String(p.period) : `Pay Period #${p.id}`;
  }

  async function fetchPayPeriods(year?: number) {
    try {
      const periods = await api.getPayPeriods({ year: year || selectedYear.value });
      periodOptions.value = periods.map((p: any) => ({
        value: p.id,
        label: formatPeriodOptionLabel(p),
      }));

      // Auto-select latest processed period for selected year if none selected or invalid
      if (periodOptions.value.length > 0) {
        const hasMatch = periodOptions.value.some((opt) => String(opt.value) === String(selectedPayPeriod.value));
        if (!hasMatch) {
          selectedPayPeriod.value = periodOptions.value[0].value;
        }
      } else {
        selectedPayPeriod.value = '';
      }
    } catch (err) {
      console.error('Failed to load pay periods:', err);
    }
  }

  const statusOptions = [
    { value: 1, label: 'Draft' },
    { value: 2, label: 'Posted' },
    { value: 3, label: 'Exported' },
  ];

  // Computed: Has Active Filters
  const hasActiveFilters = computed(() => {
    return searchQuery.value !== '' || selectedPayPeriod.value !== '' || selectedStatus.value !== '';
  });

  // Computed Pagination Objects for Global Pagination Component
  const paginationData = computed(() => ({
    from: totalItems.value === 0 ? 0 : (currentPage.value - 1) * perPage.value + 1,
    to: Math.min(currentPage.value * perPage.value, totalItems.value),
    total: totalItems.value,
  }));

  const totalPages = computed(() => Math.ceil(totalItems.value / perPage.value) || 1);

  function handlePageChange(page: number) {
    currentPage.value = page;
    fetchJournalVouchers();
  }

  // Summary Metrics Computation
  const summaryStats = computed<JvSummaryStats>(() => {
    let totalDebit = 0;
    let totalCredit = 0;
    let draftCount = 0;
    let postedCount = 0;
    let exportedCount = 0;

    jvList.value.forEach((item) => {
      totalDebit += Number(item.total_debit || 0);
      totalCredit += Number(item.total_credit || 0);
      if (item.status === 1) draftCount++;
      if (item.status === 2) postedCount++;
      if (item.status === 3) exportedCount++;
    });

    return {
      total_jvs: jvList.value.length,
      total_debit: totalDebit,
      total_credit: totalCredit,
      draft_count: draftCount,
      posted_count: postedCount,
      exported_count: exportedCount,
    };
  });

  // Detail Modal State
  const isDetailModalOpen = ref(false);
  const isDetailLoading = ref(false);
  const selectedJvHeader = ref<JournalVoucherHeaderRow | null>(null);
  const selectedJvDetails = ref<JournalVoucherDetailRow[]>([]);

  // Generate Modal State
  const isGenerateModalOpen = ref(false);
  const isGenerating = ref(false);
  const eligiblePayRuns = ref<EligiblePayRunRow[]>([]);
  const selectedPayRunId = ref<number | null>(null);

  const generateForm = reactive({
    posting_date: '2026-08-15',
    document_date: '2026-08-15',
    reference: '',
    auto_balance_rounding: true,
  });

  // Debounced Search Handler
  const debouncedFetch = debounce(() => {
    fetchJournalVouchers();
  }, 300);

  watch(searchQuery, () => {
    currentPage.value = 1;
    debouncedFetch();
  });

  watch(selectedYear, (newYear) => {
    fetchPayPeriods(newYear);
    currentPage.value = 1;
    fetchJournalVouchers();
  });

  watch([selectedPayPeriod, selectedStatus], () => {
    currentPage.value = 1;
    fetchJournalVouchers();
  });

  // Actions
  async function fetchJournalVouchers() {
    isLoading.value = true;
    try {
      const res = await api.getJournalVouchers({
        search: searchQuery.value,
        pay_period_id: selectedPayPeriod.value,
        status: selectedStatus.value,
        page: currentPage.value,
        per_page: perPage.value,
      });
      jvList.value = res.jvs.data;
      totalItems.value = res.jvs.total;
    } catch (err) {
      console.error('Failed to fetch journal vouchers:', err);
    } finally {
      isLoading.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedPayPeriod.value = '';
    selectedStatus.value = '';
    currentPage.value = 1;
    fetchJournalVouchers();
  }

  async function openDetailModal(jvHeader: JournalVoucherHeaderRow) {
    selectedJvHeader.value = jvHeader;
    isDetailModalOpen.value = true;
    isDetailLoading.value = true;
    try {
      const res = await api.getJournalVoucherDetail(jvHeader.id);
      selectedJvDetails.value = res.details;
    } catch (err) {
      console.error('Failed to fetch JV details:', err);
    } finally {
      isDetailLoading.value = false;
    }
  }

  function closeDetailModal() {
    isDetailModalOpen.value = false;
    selectedJvHeader.value = null;
    selectedJvDetails.value = [];
  }

  async function openGenerateModal() {
    isGenerateModalOpen.value = true;
    isGenerating.value = false;
    selectedPayRunId.value = null;
    try {
      const runs = await api.getEligiblePayRuns();
      eligiblePayRuns.value = runs;
      if (runs.length > 0) {
        selectedPayRunId.value = runs[0].id;
        generateForm.reference = `${runs[0].pay_period_label} Payroll Posting`;
      }
    } catch (err) {
      console.error('Failed to fetch eligible pay runs:', err);
    }
  }

  function closeGenerateModal() {
    isGenerateModalOpen.value = false;
    selectedPayRunId.value = null;
  }

  async function handleGenerateJv() {
    if (!selectedPayRunId.value) return;
    isGenerating.value = true;
    try {
      const res = await api.generateJournalVoucher({
        idpayrun: selectedPayRunId.value,
        posting_date: generateForm.posting_date,
        document_date: generateForm.document_date,
        reference: generateForm.reference,
        auto_balance_rounding: generateForm.auto_balance_rounding,
      });
      if (res.success) {
        closeGenerateModal();
        await fetchJournalVouchers();
      }
    } catch (err) {
      console.error('Failed to generate JV:', err);
    } finally {
      isGenerating.value = false;
    }
  }

  async function handleExportExcel(jvId?: number) {
    const targetId = jvId || selectedJvHeader.value?.id || jvList.value[0]?.id;
    if (!targetId) return;

    isExporting.value = true;
    exportMessage.value = 'Generating Journal Voucher Excel Report...';
    try {
      await api.exportExcel(targetId);
      // Simulate slight delay for visual UX feedback
      await new Promise((resolve) => setTimeout(resolve, 800));
    } catch (err) {
      console.error('Export Excel failed:', err);
    } finally {
      isExporting.value = false;
    }
  }

  async function handleExportSap(jvId?: number, format: 'csv' | 'txt' = 'csv') {
    const targetId = jvId || selectedJvHeader.value?.id || jvList.value[0]?.id;
    if (!targetId) return;

    isExporting.value = true;
    exportMessage.value = `Generating SAP FI Import File (${format.toUpperCase()})...`;
    try {
      await api.exportSap(targetId, format);
      await new Promise((resolve) => setTimeout(resolve, 800));
    } catch (err) {
      console.error('Export SAP failed:', err);
    } finally {
      isExporting.value = false;
    }
  }

  onMounted(() => {
    fetchPayPeriods();
    fetchJournalVouchers();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    isExporting,
    exportMessage,
    jvList,
    totalItems,
    currentPage,
    perPage,
    paginationData,
    totalPages,
    handlePageChange,

    // Filters
    searchQuery,
    selectedPayPeriod,
    selectedStatus,
    selectedYear,
    hasActiveFilters,
    yearOptions,
    periodOptions,
    statusOptions,
    summaryStats,

    // Modals
    isDetailModalOpen,
    isDetailLoading,
    selectedJvHeader,
    selectedJvDetails,
    openDetailModal,
    closeDetailModal,

    isGenerateModalOpen,
    isGenerating,
    eligiblePayRuns,
    selectedPayRunId,
    generateForm,
    openGenerateModal,
    closeGenerateModal,
    handleGenerateJv,

    // Handlers
    fetchJournalVouchers,
    resetFilters,
    handleExportExcel,
    handleExportSap,
  };
}
