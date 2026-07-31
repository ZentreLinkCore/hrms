import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useLoanDetailsApi } from '../api/loan_details.api';
import type { LoanItem, LoanSummary, LoanDetailsPeriod } from '../types/types.loan_details';
import { debounce } from '@/src/utils/debounce';

export function useLoanDetails() {
  const route = useRoute();
  const api = useLoanDetailsApi();

  const isLoading = ref(false);
  const loans = ref<LoanItem[]>([]);
  const total = ref(0);
  const periodInfo = ref<LoanDetailsPeriod>({
    id: 0,
    period_start: '',
    period_end: '',
    pay_process_status: 1
  });

  const summary = ref<LoanSummary>({
    total_principal: 0,
    total_current_deductions: 0,
    total_remaining_balance: 0,
    total_active_loans: 0,
    total_completed_loans: 0
  });

  // Periods filter state
  const periodsList = ref<any[]>([]);
  const selectedPeriodId = ref<string | number>('');

  // Filters state
  const searchQuery = ref('');
  const selectedLoanType = ref('');
  const selectedDepartment = ref('');
  const currentPage = ref(1);
  const perPage = ref(10);

  // Modals state
  const isScheduleModalOpen = ref(false);
  const selectedLoanForModal = ref<LoanItem | null>(null);
  const isExportModalOpen = ref(false);

  // Loan types for filter dropdown
  const loanTypeOptions = [
    { label: 'All Loan Types', value: '' },
    { label: 'SSS Salary Loan', value: 'SSS Salary Loan' },
    { label: 'Pag-IBIG Multi-Purpose Loan', value: 'Pag-IBIG Multi-Purpose Loan' },
    { label: 'Pag-IBIG Housing Loan', value: 'Pag-IBIG Housing Loan' },
    { label: 'SSS Calamity Loan', value: 'SSS Calamity Loan' },
    { label: 'Company Emergency Loan', value: 'Company Emergency Loan' }
  ];

  // Department options derived from data
  const departmentOptions = [
    { label: 'All Departments', value: '' },
    { label: 'Operations', value: 'Operations' },
    { label: 'Human Resources', value: 'Human Resources' },
    { label: 'Information Technology', value: 'Information Technology' },
    { label: 'Finance', value: 'Finance' },
    { label: 'Marketing', value: 'Marketing' }
  ];

  const hasActiveFilters = computed(() => {
    return !!(searchQuery.value || selectedLoanType.value || selectedDepartment.value || selectedPeriodId.value !== '');
  });

  const debouncedFetch = debounce(() => {
    fetchLoanDetails();
  }, 300);

  watch(searchQuery, () => {
    currentPage.value = 1;
    debouncedFetch();
  });

  watch([selectedLoanType, selectedDepartment, selectedPeriodId], () => {
    currentPage.value = 1;
    fetchLoanDetails();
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
      console.error('Failed to load periods list for loan details', err);
      periodsList.value = [
        { label: 'All Pay Periods', value: '' },
      ];
    }
  }

  async function fetchLoanDetails() {
    isLoading.value = true;
    try {
      const params: Record<string, any> = {
        page: currentPage.value,
        per_page: perPage.value,
        search: searchQuery.value,
        loan_type: selectedLoanType.value,
        department: selectedDepartment.value,
        idperiod: selectedPeriodId.value || undefined
      };
      const res = await api.getLoanDetails(params);
      loans.value = res.loans || [];
      total.value = res.total || 0;
      summary.value = res.summary || summary.value;
      if (res.period) {
        periodInfo.value = res.period;
      }
    } catch (err) {
      console.error('Failed to fetch loan details:', err);
    } finally {
      isLoading.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedLoanType.value = '';
    selectedDepartment.value = '';
    selectedPeriodId.value = '';
    currentPage.value = 1;
    fetchLoanDetails();
  }

  function viewLoanSchedule(item: LoanItem) {
    selectedLoanForModal.value = item;
    isScheduleModalOpen.value = true;
  }

  function openExportModal() {
    isExportModalOpen.value = true;
  }

  onMounted(() => {
    fetchPeriods();
    fetchLoanDetails();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    loans,
    total,
    summary,
    periodInfo,
    periodsList,
    selectedPeriodId,
    searchQuery,
    selectedLoanType,
    selectedDepartment,
    loanTypeOptions,
    departmentOptions,
    currentPage,
    perPage,
    hasActiveFilters,
    isScheduleModalOpen,
    selectedLoanForModal,
    isExportModalOpen,
    fetchLoanDetails,
    resetFilters,
    viewLoanSchedule,
    openExportModal
  };
}
