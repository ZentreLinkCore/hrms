// composables/useLoans.ts — Loans reactive state machine
// Manages filters, pagination, modal state, and all loan actions.

import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useLoansApi } from '../api/loans.api';
import { debounce } from '@/src/utils/debounce';
import type {
  PayrollLoan,
  PayrollLoanSchedule,
  LoanType,
  PayrollPeriod,
  LoansFilters,
  LoanFormPayload,
  GeneratePreviewItem,
} from '../types/types.loans';

export function useLoans() {
  const api = useLoansApi();

  // ─── List state ───────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const loans = ref<PayrollLoan[]>([]);
  const total = ref(0);
  const lastPage = ref(1);

  // ─── Filter state ─────────────────────────────────────────────────────────
  const filters = ref<LoansFilters>({
    search: '',
    idloantype: '',
    status: '',
    page: 1,
    per_page: 10,
  });

  // ─── Supporting data ──────────────────────────────────────────────────────
  const loanTypes = ref<LoanType[]>([]);
  const periods = ref<PayrollPeriod[]>([]);
  const employees = ref<{ id: number; empid: string; fullname: string }[]>([]);

  // ─── Modal: Loan Form (issue / edit) ──────────────────────────────────────
  const isLoanFormOpen = ref(false);
  const isEditMode = ref(false);
  const editingLoanId = ref<number | null>(null);
  const isSubmitting = ref(false);

  const loanForm = ref<LoanFormPayload>({
    idacct: null,
    idloantype: null,
    reference_no: '',
    principal: '',
    term_count: '',
    amort_amount: '',
    start_period: null,
    remarks: '',
  });

  // ─── Modal: Ledger ────────────────────────────────────────────────────────
  const isLedgerOpen = ref(false);
  const isLedgerLoading = ref(false);
  const ledgerLoan = ref<PayrollLoan | null>(null);
  const ledgerSchedule = ref<PayrollLoanSchedule[]>([]);

  // ─── Modal: Generate Amortizations ───────────────────────────────────────
  const isGenerateOpen = ref(false);
  const isGenerateLoading = ref(false);
  const isGenerateSubmitting = ref(false);
  const generatePeriodId = ref<number | null>(null);
  const generatePreviewItems = ref<GeneratePreviewItem[]>([]);
  const generateTotalAmount = ref(0);
  const isPreviewed = ref(false);

  // ─── Confirm delete ───────────────────────────────────────────────────────
  const isConfirmDeleteOpen = ref(false);
  const deletingLoanId = ref<number | null>(null);
  const isDeleting = ref(false);

  // ─── Computed: pagination info ────────────────────────────────────────────
  const paginationFrom = computed(() => {
    if (!total.value) return 0;
    return (filters.value.page - 1) * filters.value.per_page + 1;
  });
  const paginationTo = computed(() =>
    Math.min(filters.value.page * filters.value.per_page, total.value)
  );

  // ─── Computed: auto amort_amount when principal + term change ─────────────
  function deriveAmort() {
    const p = parseFloat(String(loanForm.value.principal));
    const t = parseInt(String(loanForm.value.term_count));
    if (p > 0 && t > 0) {
      loanForm.value.amort_amount = parseFloat((p / t).toFixed(2));
    }
  }

  // ─── Fetch ─────────────────────────────────────────────────────────────────
  async function fetchLoans(params: Partial<LoansFilters> = {}) {
    isLoading.value = true;
    try {
      const merged = { ...filters.value, ...params };
      const res = await api.getLoans(merged);
      loans.value = res.data;
      total.value = res.total;
      lastPage.value = res.last_page;
    } catch (err) {
      console.error('[useLoans] fetchLoans error:', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchSupportingData() {
    try {
      const lt = await api.getLoanTypes();
      loanTypes.value = (lt || []).map(l => ({
        id: l.id,
        value: l.id,
        name: l.name,
        label: l.name,
        code: l.code,
      }));
    } catch (e) {
      console.error('[useLoans] getLoanTypes error:', e);
    }

    try {
      const pd = await api.getPeriods();
      periods.value = pd || [];
    } catch (e) {
      console.error('[useLoans] getPeriods error:', e);
    }

    try {
      const emp = await api.getEmployees();
      employees.value = (emp || []).map(e => {
        const text = e.empid ? `${e.empid} - ${e.fullname || e.full_name || ''}` : `${e.fullname || e.full_name || ''}`;
        return {
          id: e.id,
          value: e.id,
          name: text,
          label: text,
          fullname: e.fullname || e.full_name || '',
          empid: e.empid || '',
        };
      });
    } catch (e) {
      console.error('[useLoans] getEmployees error:', e);
    }
  }

  // ─── Reference No generator ────────────────────────────────────────────────
  function generateReferenceNo(loanTypeCode?: string): string {
    const year = new Date().getFullYear();
    const rand = String(Math.floor(1000 + Math.random() * 9000));
    let prefix = 'LN';
    if (loanTypeCode) {
      prefix = loanTypeCode.toUpperCase().replace(/[^A-Z0-9]/g, '');
      if (prefix.length > 8) prefix = prefix.substring(0, 8);
    }
    return `${prefix}-${year}-${rand}`;
  }

  // ─── Debounced search ──────────────────────────────────────────────────────
  const debouncedSearch = debounce(() => {
    filters.value.page = 1;
    fetchLoans();
  }, 300);

  watch(() => filters.value.search, debouncedSearch);

  watch(
    [() => filters.value.idloantype, () => filters.value.status],
    () => {
      filters.value.page = 1;
      fetchLoans();
    }
  );

  function changePage(page: number) {
    filters.value.page = page;
    fetchLoans();
  }

  // ─── Loan Form actions ─────────────────────────────────────────────────────
  function openAddLoan() {
    isEditMode.value = false;
    editingLoanId.value = null;
    loanForm.value = {
      idacct: null,
      idloantype: null,
      reference_no: generateReferenceNo(),
      principal: '',
      term_count: '',
      amort_amount: '',
      start_period: null,
      remarks: '',
    };
    isLoanFormOpen.value = true;
  }

  function openEditLoan(loan: PayrollLoan) {
    isEditMode.value = true;
    editingLoanId.value = loan.id;
    loanForm.value = {
      idacct: loan.idacct ? Number(loan.idacct) : null,
      idloantype: loan.idloantype ? Number(loan.idloantype) : null,
      reference_no: loan.reference_no ?? '',
      principal: loan.principal,
      term_count: loan.term_count,
      amort_amount: loan.amort_amount,
      start_period: loan.start_period ? Number(loan.start_period) : null,
      remarks: loan.remarks ?? '',
    };
    isLoanFormOpen.value = true;
  }

  async function submitLoanForm() {
    isSubmitting.value = true;
    try {
      deriveAmort(); // Guarantee amort_amount is mathematically derived right before submission
      if (isEditMode.value && editingLoanId.value) {
        await api.updateLoan(editingLoanId.value, loanForm.value);
      } else {
        await api.storeLoan(loanForm.value);
      }
      isLoanFormOpen.value = false;
      await fetchLoans();
    } catch (err) {
      console.error('[useLoans] submitLoanForm error:', err);
    } finally {
      isSubmitting.value = false;
    }
  }

  // ─── Suspend shortcut ─────────────────────────────────────────────────────
  async function suspendLoan(loan: PayrollLoan) {
    try {
      const nextStatus = loan.status === 'suspended' ? 'active' : 'suspended';
      await api.updateLoan(loan.id, { status: nextStatus } as any);
      await fetchLoans();
    } catch (err) {
      console.error('[useLoans] suspendLoan error:', err);
    }
  }

  // ─── Ledger modal ─────────────────────────────────────────────────────────
  async function openLedger(loan: PayrollLoan) {
    isLedgerLoading.value = true;
    isLedgerOpen.value = true;
    ledgerLoan.value = loan;
    try {
      const res = await api.getLedger(loan.id);
      ledgerLoan.value = res.loan;
      ledgerSchedule.value = res.schedule;
    } catch (err) {
      console.error('[useLoans] openLedger error:', err);
    } finally {
      isLedgerLoading.value = false;
    }
  }

  // ─── Generate modal ───────────────────────────────────────────────────────
  function openGenerateModal() {
    generatePeriodId.value = null;
    generatePreviewItems.value = [];
    generateTotalAmount.value = 0;
    isPreviewed.value = false;
    isGenerateOpen.value = true;
  }

  async function previewGenerate() {
    if (!generatePeriodId.value) return;
    isGenerateLoading.value = true;
    try {
      const res = await api.previewGenerate(generatePeriodId.value);
      generatePreviewItems.value = res.items;
      generateTotalAmount.value = res.total_amount;
      isPreviewed.value = true;
    } catch (err) {
      console.error('[useLoans] previewGenerate error:', err);
    } finally {
      isGenerateLoading.value = false;
    }
  }

  async function confirmGenerate() {
    if (!generatePeriodId.value) return;
    isGenerateSubmitting.value = true;
    try {
      await api.generateAmortizations(generatePeriodId.value);
      isGenerateOpen.value = false;
      await fetchLoans();
    } catch (err) {
      console.error('[useLoans] confirmGenerate error:', err);
    } finally {
      isGenerateSubmitting.value = false;
    }
  }

  // ─── Delete ───────────────────────────────────────────────────────────────
  function promptDelete(loan: PayrollLoan) {
    deletingLoanId.value = loan.id;
    isConfirmDeleteOpen.value = true;
  }

  async function confirmDelete() {
    if (!deletingLoanId.value) return;
    isDeleting.value = true;
    try {
      await api.destroyLoan(deletingLoanId.value);
      isConfirmDeleteOpen.value = false;
      deletingLoanId.value = null;
      await fetchLoans();
    } catch (err) {
      console.error('[useLoans] confirmDelete error:', err);
    } finally {
      isDeleting.value = false;
    }
  }

  // ─── Lifecycle ────────────────────────────────────────────────────────────
  onMounted(() => {
    fetchLoans();
    fetchSupportingData();
  });

  onUnmounted(() => {
    debouncedSearch.cancel();
  });

  return {
    // list
    isLoading, loans, total, lastPage,
    // filters + pagination
    filters, changePage, paginationFrom, paginationTo,
    // supporting data
    loanTypes, periods, employees,
    // loan form
    isLoanFormOpen, isEditMode, isSubmitting, loanForm,
    openAddLoan, openEditLoan, submitLoanForm, deriveAmort,
    // suspend
    suspendLoan,
    // ledger
    isLedgerOpen, isLedgerLoading, ledgerLoan, ledgerSchedule, openLedger,
    // generate
    isGenerateOpen, isGenerateLoading, isGenerateSubmitting,
    generatePeriodId, generatePreviewItems, generateTotalAmount, isPreviewed,
    openGenerateModal, previewGenerate, confirmGenerate,
    // delete
    isConfirmDeleteOpen, isDeleting, promptDelete, confirmDelete,
  };
}
