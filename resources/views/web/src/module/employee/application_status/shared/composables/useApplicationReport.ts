import { ref, computed, onMounted, watch, getCurrentInstance, inject } from 'vue';
import type { ApplicationStatusRecord, TableColumnConfig, FilterOption } from '../types/types.application_status';
import http from '@/app/axios/axiosInstance';

export interface ApplicationReportConfig {
  type: string;
  title: string;
  description: string;
  icon: string;
  apiEndpoint: string;
  columns: TableColumnConfig[];
  dataKey: string;
}

export function useApplicationReport(config: ApplicationReportConfig) {
  const { proxy } = getCurrentInstance() || {};
  const printContent = inject('printContent', null) as any;

  const isLoading = ref(false);
  const records = ref<ApplicationStatusRecord[]>([]);
  const payPeriods = ref<FilterOption[]>([]);
  const totalItems = ref(0);
  const currentPage = ref(1);
  const itemsPerPage = ref('10');
  const from = ref(0);
  const to = ref(0);
  const lastPage = ref(1);

  const searchQuery = ref('');
  const selectedStatus = ref('all');
  const selectedPeriod = ref('all');

  const isDetailsModalOpen = ref(false);
  const selectedRecord = ref<ApplicationStatusRecord | null>(null);

  const metrics = computed(() => {
    const list = records.value || [];
    return {
      total: totalItems.value || list.length,
      pending: list.filter((r) => r.status == 0).length,
      approved: list.filter((r) => r.status == 1).length,
      disapproved: list.filter((r) => r.status == 2 || r.status == 3).length,
    };
  });

  async function fetchReport(page = 1) {
    isLoading.value = true;
    currentPage.value = page;
    try {
      const params: Record<string, any> = {
        page,
        per_page: itemsPerPage.value,
      };
      if (searchQuery.value) params.search = searchQuery.value;
      if (selectedStatus.value !== 'all') params.status = selectedStatus.value;
      if (selectedPeriod.value !== 'all') params.period = selectedPeriod.value;

      const res = await http.get(config.apiEndpoint, { params });

      if (res.data?.payperiods && Array.isArray(res.data.payperiods)) {
        payPeriods.value = res.data.payperiods;
      }

      const payload = res.data[config.dataKey] || res.data.logsheetstat || res.data.adjuststat || res.data.csstat || res.data.otstat || res.data.obtstat || res.data.lvstat || res.data.leavestat || res.data.data || res.data;

      if (payload && Array.isArray(payload.data)) {
        records.value = payload.data;
        totalItems.value = payload.total || payload.data.length;
        from.value = payload.from || 1;
        to.value = payload.to || payload.data.length;
        lastPage.value = payload.last_page || 1;
      } else if (Array.isArray(payload)) {
        records.value = payload;
        totalItems.value = payload.length;
        from.value = 1;
        to.value = payload.length;
        lastPage.value = 1;
      }
    } catch (err) {
      console.error(`Failed to load ${config.title}:`, err);
    } finally {
      isLoading.value = false;
    }
  }

  function handlePageChange(page: number) {
    fetchReport(page);
  }

  function viewRecordDetails(record: ApplicationStatusRecord) {
    selectedRecord.value = record;
    isDetailsModalOpen.value = true;
  }

  function closeDetailsModal() {
    isDetailsModalOpen.value = false;
    selectedRecord.value = null;
  }

  function startDrag(e: MouseEvent) {
    const el = e.currentTarget as HTMLElement;
    if (!el) return;
    let isDown = true;
    let startX = e.pageX - el.offsetLeft;
    let scrollLeft = el.scrollLeft;

    const onMouseMove = (moveEvent: MouseEvent) => {
      if (!isDown) return;
      moveEvent.preventDefault();
      const x = moveEvent.pageX - el.offsetLeft;
      const walk = (x - startX) * 1.5;
      el.scrollLeft = scrollLeft - walk;
    };

    const onMouseUp = () => {
      isDown = false;
      window.removeEventListener('mousemove', onMouseMove);
      window.removeEventListener('mouseup', onMouseUp);
    };

    window.addEventListener('mousemove', onMouseMove);
    window.addEventListener('mouseup', onMouseUp);
  }

  function printReport() {
    if (typeof printContent === 'function') {
      printContent('printTable');
    } else if (proxy && typeof (proxy as any).$printTable === 'function') {
      (proxy as any).$printTable('printTable');
    } else {
      window.print();
    }
  }

  function exportReport() {
    if (proxy && typeof (proxy as any).$exportTable === 'function') {
      (proxy as any).$exportTable('printTable', `${config.title}.xlsx`, config.type);
    }
  }

  watch([selectedStatus, selectedPeriod, itemsPerPage], () => {
    fetchReport(1);
  });

  onMounted(() => {
    fetchReport(1);
  });

  return {
    config,
    isLoading,
    records,
    payPeriods,
    metrics,
    totalItems,
    currentPage,
    itemsPerPage,
    from,
    to,
    lastPage,
    searchQuery,
    selectedStatus,
    selectedPeriod,
    isDetailsModalOpen,
    selectedRecord,
    fetchReport,
    handlePageChange,
    viewRecordDetails,
    closeDetailsModal,
    startDrag,
    printReport,
    exportReport,
  };
}
