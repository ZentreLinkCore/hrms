import { ref, computed, onMounted, watch } from 'vue';
import { useToast, POSITION } from 'vue-toastification';
import { pagibigContributionTableApi } from '../api/pagibig_contribution_table.api';
import type { PagibigContributionRule, PagibigLookupResult, PagibigTableStats } from '../types/types.pagibig_contribution';

export function usePagibigContributionTable() {
  const toast = useToast();
  const isLoading = ref(false);
  const rules = ref<PagibigContributionRule[]>([]);

  // Filter States (defaulting yearFilter to current year)
  const searchQuery = ref<string>('');
  const yearFilter = ref<string>(String(new Date().getFullYear()));
  const statusFilter = ref<string>('all');

  // Pagination States
  const itemsPerPage = ref<number>(10);
  const currentPage = ref<number>(1);

  // Modal & Confirmation States
  const isFormModalOpen = ref(false);
  const isCalculatorModalOpen = ref(false);
  const isConfirmDeleteOpen = ref(false);
  const selectedRule = ref<Partial<PagibigContributionRule>>({});
  const ruleIdToDelete = ref<number | null>(null);

  function showToast(text: string, type: 'success' | 'error' | 'info' = 'success') {
    const options = { position: POSITION.TOP_RIGHT };
    if (type === 'success') {
      toast.success(text, options);
    } else if (type === 'error') {
      toast.error(text, options);
    } else {
      toast.info(text, options);
    }
  }

  // Filtered Rules List
  const filteredRules = computed(() => {
    return rules.value.filter((r) => {
      // Search Query Filter
      const matchSearch =
        !searchQuery.value.trim() ||
        r.description.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        String(r.effective_year).includes(searchQuery.value) ||
        (r.notes && r.notes.toLowerCase().includes(searchQuery.value.toLowerCase()));

      // Year Filter
      const matchYear =
        !yearFilter.value || yearFilter.value === 'all' || String(r.effective_year) === String(yearFilter.value);

      // Status Filter
      const matchStatus =
        !statusFilter.value ||
        statusFilter.value === 'all' ||
        (statusFilter.value === 'active' && r.is_active) ||
        (statusFilter.value === 'inactive' && !r.is_active);

      return matchSearch && matchYear && matchStatus;
    });
  });

  // Paginated Rules List
  const paginatedRules = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage.value;
    return filteredRules.value.slice(start, start + itemsPerPage.value);
  });

  // Pagination Metadata
  const paginationData = computed(() => {
    const total = filteredRules.value.length;
    const from = total === 0 ? 0 : (currentPage.value - 1) * itemsPerPage.value + 1;
    const to = Math.min(currentPage.value * itemsPerPage.value, total);
    const lastPage = Math.max(1, Math.ceil(total / itemsPerPage.value));

    return { total, from, to, currentPage: currentPage.value, lastPage };
  });

  // Reset page when filters change
  watch([searchQuery, yearFilter, statusFilter, itemsPerPage], () => {
    currentPage.value = 1;
    fetchRules();
  });

  // Dynamic Summary Statistics
  const stats = computed<PagibigTableStats>(() => {
    const activeRules = rules.value.filter((r) => r.is_active);
    const maxComp = activeRules.length > 0 ? activeRules[0].max_monthly_compensation : 10000;
    const maxEe = activeRules.length > 0 ? activeRules[0].max_ee_contribution : 200;
    const maxEr = activeRules.length > 0 ? activeRules[0].max_er_contribution : 200;

    const displayYear = yearFilter.value && yearFilter.value !== 'all' ? Number(yearFilter.value) : 2026;

    return {
      effective_year: displayYear,
      max_monthly_compensation: maxComp,
      max_ee_contribution: maxEe,
      max_er_contribution: maxEr,
      total_rules: rules.value.length,
      active_rules: activeRules.length,
    };
  });

  async function fetchRules() {
    isLoading.value = true;
    try {
      const targetYear = yearFilter.value && yearFilter.value !== 'all' ? yearFilter.value : 'all';
      rules.value = await pagibigContributionTableApi.getTable(targetYear);
    } catch (err) {
      showToast('Failed to load Pag-IBIG contribution table rules.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  function openCreateModal() {
    selectedRule.value = {
      description: 'HDMF Circular Rule Tier',
      effective_year: 2026,
      effective_date: new Date().toISOString().substring(0, 10),
      monthly_compensation_from: 1500.01,
      monthly_compensation_to: null,
      ee_rate: 0.02,
      er_rate: 0.02,
      max_monthly_compensation: 10000,
      max_ee_contribution: 200,
      max_er_contribution: 200,
      is_active: true,
      notes: '',
    };
    isFormModalOpen.value = true;
  }

  function openEditModal(rule: PagibigContributionRule) {
    selectedRule.value = JSON.parse(JSON.stringify(rule));
    isFormModalOpen.value = true;
  }

  function closeFormModal() {
    isFormModalOpen.value = false;
    selectedRule.value = {};
  }

  function openCalculatorModal() {
    isCalculatorModalOpen.value = true;
  }

  function closeCalculatorModal() {
    isCalculatorModalOpen.value = false;
  }

  async function handleSaveRule(payload: Partial<PagibigContributionRule>) {
    isLoading.value = true;
    try {
      await pagibigContributionTableApi.saveRule(payload);
      showToast(
        payload.id
          ? 'Pag-IBIG contribution rule updated successfully.'
          : 'New Pag-IBIG contribution rule created successfully.',
        'success'
      );
      closeFormModal();
      await fetchRules();
    } catch (err) {
      showToast('Failed to save Pag-IBIG rule.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  function openDeleteConfirm(id: number) {
    ruleIdToDelete.value = id;
    isConfirmDeleteOpen.value = true;
  }

  async function confirmDelete() {
    if (!ruleIdToDelete.value) return;
    isLoading.value = true;
    try {
      await pagibigContributionTableApi.deleteRule(ruleIdToDelete.value);
      showToast('Pag-IBIG contribution rule deleted successfully.', 'info');
      ruleIdToDelete.value = null;
      isConfirmDeleteOpen.value = false;
      await fetchRules();
    } catch (err) {
      showToast('Failed to delete Pag-IBIG rule.', 'error');
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(async () => {
    await fetchRules();
  });

  return {
    isLoading,
    rules,
    filteredRules,
    paginatedRules,
    paginationData,
    searchQuery,
    yearFilter,
    statusFilter,
    itemsPerPage,
    currentPage,
    stats,
    isFormModalOpen,
    isCalculatorModalOpen,
    isConfirmDeleteOpen,
    selectedRule,
    ruleIdToDelete,
    fetchRules,
    openCreateModal,
    openEditModal,
    closeFormModal,
    openCalculatorModal,
    closeCalculatorModal,
    handleSaveRule,
    openDeleteConfirm,
    confirmDelete,
  };
}
