import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useTransactionLogsApi } from '../api/transaction_logs.api';
import type { TransactionLog, TransactionLogStats } from '@/src/types/types.transaction_logs';
import { debounce } from '@/src/utils/debounce';
import * as XLSX from 'xlsx';

export interface Pagination {
  current_page: number;
  last_page: number;
  from: number;
  to: number;
  total: number;
}

export function useTransactionLogs() {
  const api = useTransactionLogsApi();

  // ── State ──────────────────────────────────────────────────────────────
  const isLoading = ref(false);
  const logs = ref<TransactionLog[]>([]);
  const stats = ref<TransactionLogStats>({
    total_today: 0,
    total_inserts: 0,
    total_updates: 0,
    total_deletes: 0,
    total_audits: 0,
  });
  const modulesList = ref<string[]>([]);
  const moduleOptions = ref<{ value: string; label: string }[]>([]);
  const pagination = ref<Pagination>({
    current_page: 1,
    last_page: 1,
    from: 0,
    to: 0,
    total: 0,
  });

  // ── Filters ────────────────────────────────────────────────────────────
  const searchQuery = ref('');
  const selectedModule = ref('');
  const selectedActionType = ref('');
  const dateFrom = ref('');
  const dateTo = ref('');
  const perPage = ref(20);

  const hasActiveFilters = computed(() =>
    searchQuery.value !== '' ||
    selectedModule.value !== '' ||
    selectedActionType.value !== '' ||
    dateFrom.value !== '' ||
    dateTo.value !== ''
  );

  // ── Fetch ──────────────────────────────────────────────────────────────
  async function fetchLogs(page = 1) {
    isLoading.value = true;
    try {
      const res = await api.getTransactionLogs({
        search: searchQuery.value || undefined,
        module: selectedModule.value || undefined,
        action_type: selectedActionType.value || undefined,
        datefrom: dateFrom.value || undefined,
        dateto: dateTo.value || undefined,
        entries: perPage.value,
        page,
      });

      logs.value = res.translog?.data ?? [];
      pagination.value = {
        current_page: res.translog?.current_page ?? 1,
        last_page: res.translog?.last_page ?? 1,
        from: res.translog?.from ?? 0,
        to: res.translog?.to ?? 0,
        total: res.translog?.total ?? 0,
      };
      stats.value = res.stats ?? stats.value;

      if (res.modules && Array.isArray(res.modules)) {
        modulesList.value = res.modules;
        moduleOptions.value = res.modules.map((m: string) => ({ value: m, label: m }));
      }
    } catch (err) {
      console.error('[useTransactionLogs] fetchLogs error:', err);
    } finally {
      isLoading.value = false;
    }
  }

  // ── Debounced search ───────────────────────────────────────────────────
  const debouncedSearch = debounce(() => fetchLogs(1), 300);

  watch(searchQuery, () => debouncedSearch());
  watch([selectedModule, selectedActionType, dateFrom, dateTo, perPage], () => fetchLogs(1));

  // ── Actions & Setters ─────────────────────────────────────────────────
  function setSearch(val: string) {
    searchQuery.value = val;
  }

  function setDateFrom(val: string) {
    dateFrom.value = val;
  }

  function setDateTo(val: string) {
    dateTo.value = val;
  }

  function setActionType(val: string) {
    selectedActionType.value = val;
  }

  function setModule(val: string) {
    selectedModule.value = val;
  }

  function setEntries(val: string | number) {
    perPage.value = Number(val) || 20;
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedModule.value = '';
    selectedActionType.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    fetchLogs(1);
  }

  function changePage(page: number) {
    fetchLogs(page);
  }

  function exportToExcel() {
    if (!logs.value.length) return;

    const rows = logs.value.map(log => ({
      Date: log.date,
      Time: log.time,
      Type: log.action_type_str ?? String(log.action_type),
      Module: log.module,
      'Description / Action': log.action,
      From: formatValue(log.oldvalue),
      To: formatValue(log.newvalue),
      'Created By': log.createdby,
    }));

    const ws = XLSX.utils.json_to_sheet(rows);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'TransLogs');
    XLSX.writeFile(wb, 'PayAccess-TransactionLogs.xlsx');
  }

  function formatValue(val: any): string {
    if (!val) return '';
    if (typeof val === 'string') return val;
    if (Array.isArray(val)) return val.join(', ');
    if (typeof val === 'object') {
      return Object.entries(val).map(([k, v]) => `${k}: ${v}`).join(', ');
    }
    return String(val);
  }

  // ── Lifecycle ─────────────────────────────────────────────────────────
  onMounted(() => fetchLogs());
  onUnmounted(() => debouncedSearch.cancel());

  return {
    isLoading,
    logs,
    stats,
    modules: modulesList,
    moduleOptions,
    pagination,
    searchQuery,
    selectedModule,
    moduleFilter: selectedModule,
    selectedActionType,
    actionTypeFilter: selectedActionType,
    dateFrom,
    dateTo,
    perPage,
    entriesPerPage: perPage,
    hasActiveFilters,
    fetchLogs,
    setSearch,
    setDateFrom,
    setDateTo,
    setActionType,
    setModule,
    setEntries,
    resetFilters,
    changePage,
    exportToExcel,
    exportCsv: exportToExcel,
  };
}

export type { TransactionLog, TransactionLogStats };
