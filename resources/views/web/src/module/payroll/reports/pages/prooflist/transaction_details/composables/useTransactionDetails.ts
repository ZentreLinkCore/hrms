import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useTransactionDetailsApi } from '../api/transaction_details.api';
import type { TransactionItem, TransactionSummary, TransactionDetailsPeriod } from '../types/types.transaction_details';
import { debounce } from '@/src/utils/debounce';

export function useTransactionDetails() {
  const route = useRoute();
  const api = useTransactionDetailsApi();

  const isLoading = ref(false);
  const transactions = ref<TransactionItem[]>([]);
  const total = ref(0);
  const periodInfo = ref<TransactionDetailsPeriod>({
    id: 0,
    period_start: '',
    period_end: '',
    pay_process_status: 1
  });

  const summary = ref<TransactionSummary>({
    total_earnings: 0,
    total_deductions: 0,
    total_adjustments: 0,
    total_allowances: 0,
    total_records: 0
  });

  // Periods filter state
  const periodsList = ref<any[]>([]);
  const selectedPeriodId = ref<string | number>('');

  // Filter states
  const searchQuery = ref('');
  const selectedClass = ref('');
  const selectedDepartment = ref('');
  const currentPage = ref(1);
  const perPage = ref(10);

  // Modals state
  const isDetailModalOpen = ref(false);
  const selectedTransactionForModal = ref<TransactionItem | null>(null);
  const isExportModalOpen = ref(false);

  // Transaction class options
  const transactionClassOptions = [
    { label: 'All Transaction Classes', value: '' },
    { label: 'Allowance', value: 'Allowance' },
    { label: 'Earning', value: 'Earning' },
    { label: 'Deduction', value: 'Deduction' },
    { label: 'Adjustment', value: 'Adjustment' }
  ];

  // Department options
  const departmentOptions = [
    { label: 'All Departments', value: '' },
    { label: 'Operations', value: 'Operations' },
    { label: 'Human Resources', value: 'Human Resources' },
    { label: 'Information Technology', value: 'Information Technology' },
    { label: 'Finance', value: 'Finance' },
    { label: 'Marketing', value: 'Marketing' }
  ];

  const hasActiveFilters = computed(() => {
    return !!(searchQuery.value || selectedClass.value || selectedDepartment.value || selectedPeriodId.value !== '');
  });

  const debouncedFetch = debounce(() => {
    fetchTransactionDetails();
  }, 300);

  watch(searchQuery, () => {
    currentPage.value = 1;
    debouncedFetch();
  });

  watch([selectedClass, selectedDepartment, selectedPeriodId], () => {
    currentPage.value = 1;
    fetchTransactionDetails();
  });

  async function fetchPeriods() {
    try {
      const res = await api.getPeriodsList();
      const rawList = Array.isArray(res) ? res : (res.periods || res.data || []);
      const mapped = rawList.map((p: any) => {
        const start = p.period_start || p.start_date || '';
        const end = p.period_end || p.end_date || '';
        const label = (start && end) ? `${start} to ${end}` : (p.description || 'Pay Period');
        return {
          label,
          value: p.id,
        };
      });
      periodsList.value = [
        { label: 'All Pay Periods', value: '' },
        ...mapped
      ];
    } catch (err) {
      console.error('Failed to load periods list for transaction details', err);
      periodsList.value = [
        { label: 'All Pay Periods', value: '' },
      ];
    }
  }

  async function fetchTransactionDetails() {
    isLoading.value = true;
    try {
      const params: Record<string, any> = {
        page: currentPage.value,
        per_page: perPage.value,
        search: searchQuery.value,
        transaction_class: selectedClass.value,
        department: selectedDepartment.value,
        idperiod: selectedPeriodId.value || undefined
      };
      const res = await api.getTransactionDetails(params);
      transactions.value = res.transactions || [];
      total.value = res.total || 0;
      summary.value = res.summary || summary.value;
      if (res.period) {
        periodInfo.value = res.period;
      }
    } catch (err) {
      console.error('Failed to fetch transaction details:', err);
    } finally {
      isLoading.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedClass.value = '';
    selectedDepartment.value = '';
    selectedPeriodId.value = '';
    currentPage.value = 1;
    fetchTransactionDetails();
  }

  function viewTransactionDetail(item: TransactionItem) {
    selectedTransactionForModal.value = item;
    isDetailModalOpen.value = true;
  }

  function openExportModal() {
    isExportModalOpen.value = true;
  }

  onMounted(() => {
    fetchPeriods();
    fetchTransactionDetails();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    transactions,
    total,
    summary,
    periodInfo,
    periodsList,
    selectedPeriodId,
    searchQuery,
    selectedClass,
    selectedDepartment,
    transactionClassOptions,
    departmentOptions,
    currentPage,
    perPage,
    hasActiveFilters,
    isDetailModalOpen,
    selectedTransactionForModal,
    isExportModalOpen,
    fetchTransactionDetails,
    resetFilters,
    viewTransactionDetail,
    openExportModal
  };
}
