import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { useApplicationsApi } from '../api/applications.api';
import type {
  ApplicationFilterParams,
  ApplicationMetrics,
  ApplicationRecord,
  FilterOption,
  ReportConfig,
} from '../types/types.applications';
import { debounce } from '@/src/utils/debounce';

export function useApplicationReport(config: ReportConfig, options: { module?: string } = {}) {
  const api = useApplicationsApi();
  const moduleType = ref(options.module || 'timekeeping');

  // Filter out employee column when viewed from employee portal
  const columns = computed(() => {
    if (moduleType.value === 'employee') {
      return config.columns.filter((c) => c.key !== 'employee');
    }
    return config.columns;
  });

  const computedConfig = computed(() => {
    const portal = (moduleType.value === 'employee' ? 'employee' : 'timekeeping') as 'timekeeping' | 'employee';

    const resolvePortalText = (val: any): string => {
      if (typeof val === 'object' && val !== null) {
        return val[portal] || val.timekeeping || '';
      }
      return typeof val === 'string' ? val : '';
    };

    return {
      ...config,
      title: resolvePortalText(config.title),
      description: resolvePortalText(config.description),
      columns: columns.value,
    };
  });

  const isLoading = ref(false);
  const records = ref<ApplicationRecord[]>([]);
  const metrics = ref<ApplicationMetrics>({
    total: 0,
    pending: 0,
    approved: 0,
    disapproved: 0,
    cancelled: 0,
  });

  const departments = ref<FilterOption[]>([]);
  const payPeriods = ref<FilterOption[]>([]);

  // Filter states
  const searchQuery = ref('');
  const selectedStatus = ref<string>('all');
  const selectedDepartment = ref<string>('all');
  const selectedPayPeriod = ref<string>('all');
  const extraFilterValue = ref<string>('all');

  // Pagination states
  const currentPage = ref(1);
  const itemsPerPage = ref(10);
  const totalItems = ref(0);

  const entriesPerPage = computed({
    get: () => String(itemsPerPage.value),
    set: (val: string) => {
      itemsPerPage.value = Number(val);
    },
  });

  // Modal states
  const isDetailsModalOpen = ref(false);
  const selectedRecord = ref<ApplicationRecord | null>(null);

  // Drag-to-scroll tracking
  let isDragging = false;
  let startX = 0;
  let scrollLeft = 0;
  let activeContainer: HTMLElement | null = null;

  const debouncedFetch = debounce(() => {
    currentPage.value = 1;
    fetchData();
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch([selectedStatus, selectedDepartment, selectedPayPeriod, extraFilterValue, itemsPerPage], () => {
    currentPage.value = 1;
    fetchData();
  });

  async function loadFilterDropdowns() {
    try {
      const [depts, periods] = await Promise.all([
        api.getDepartments(),
        api.getPayPeriods(),
      ]);
      departments.value = depts;
      payPeriods.value = periods;
    } catch (err) {
      console.error('Failed to load application report filter dropdowns:', err);
    }
  }

  async function fetchData() {
    isLoading.value = true;
    try {
      const params: ApplicationFilterParams = {
        search: searchQuery.value,
        status: selectedStatus.value,
        department: selectedDepartment.value,
        pay_period: selectedPayPeriod.value,
        page: currentPage.value,
        per_page: itemsPerPage.value,
        module: moduleType.value,
      };

      if (config.extraFilterKey) {
        params.extra_filter = extraFilterValue.value;
      }

      const [resList, resMetrics] = await Promise.all([
        api.getList(config.type, params),
        api.getStatistics(config.type, params),
      ]);

      records.value = resList.data;
      totalItems.value = resList.total;
      metrics.value = resMetrics;
    } catch (err) {
      console.error(`Failed to fetch application report [${config.type}]:`, err);
    } finally {
      isLoading.value = false;
    }
  }

  function handlePageChange(page: number) {
    currentPage.value = page;
    fetchData();
  }

  async function viewRecordDetails(record: ApplicationRecord) {
    selectedRecord.value = record;
    isDetailsModalOpen.value = true;
    try {
      const detail = await api.getDetail(config.type, record.id);
      if (detail) {
        selectedRecord.value = detail;
      }
    } catch (err) {
      console.error('Failed to fetch record details:', err);
    }
  }

  function closeDetailsModal() {
    isDetailsModalOpen.value = false;
    selectedRecord.value = null;
  }

  // Mouse drag-to-scroll handlers for wide tables
  function startDrag(e: MouseEvent) {
    const target = e.currentTarget as HTMLElement;
    if (!target) return;
    isDragging = true;
    activeContainer = target;
    startX = e.pageX - target.offsetLeft;
    scrollLeft = target.scrollLeft;
    window.addEventListener('mousemove', onMouseMove);
    window.addEventListener('mouseup', onMouseUp);
  }

  function onMouseMove(e: MouseEvent) {
    if (!isDragging || !activeContainer) return;
    e.preventDefault();
    const x = e.pageX - activeContainer.offsetLeft;
    const walk = (x - startX) * 1.5;
    activeContainer.scrollLeft = scrollLeft - walk;
  }

  function onMouseUp() {
    isDragging = false;
    activeContainer = null;
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  }

  onMounted(() => {
    loadFilterDropdowns();
    fetchData();
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  });

  return {
    config: computedConfig,
    columns,
    isLoading,
    records,
    metrics,
    departments,
    payPeriods,
    searchQuery,
    selectedStatus,
    selectedDepartment,
    selectedPayPeriod,
    extraFilterValue,
    currentPage,
    itemsPerPage,
    entriesPerPage,
    totalItems,
    isDetailsModalOpen,
    selectedRecord,
    fetchData,
    handlePageChange,
    viewRecordDetails,
    closeDetailsModal,
    startDrag,
  };
}
