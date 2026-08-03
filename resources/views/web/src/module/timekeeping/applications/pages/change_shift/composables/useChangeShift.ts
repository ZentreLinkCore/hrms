import { ref, onMounted, onUnmounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useChangeShiftApi } from '../api/change_shift.api';
import type {
  ChangeShiftRecord,
  ChangeShiftMetrics,
  DepartmentOption,
  PayPeriodOption,
} from '../types/types.change_shift';
import { debounce } from '@/src/utils/debounce';

export function useChangeShift() {
  const route = useRoute();
  const api = useChangeShiftApi();

  const isLoading = ref(false);
  const records = ref<ChangeShiftRecord[]>([]);
  const metrics = ref<ChangeShiftMetrics>({
    total: 0,
    pending: 0,
    approved: 0,
    disapproved: 0,
  });

  // Filter dropdown options
  const departments = ref<DepartmentOption[]>([]);
  const payPeriods = ref<PayPeriodOption[]>([]);

  // Filter States
  const searchQuery = ref('');
  const selectedStatus = ref<string>('all');
  const selectedDepartment = ref<string>('all');
  const selectedPayPeriod = ref<string>('all');

  // Pagination
  const currentPage = ref(1);
  const totalItems = ref(0);
  const itemsPerPage = ref(10);

  // Read-only details modal (this page is a report — no filing/approval actions)
  const isDetailsModalOpen = ref(false);
  const selectedRecord = ref<ChangeShiftRecord | null>(null);

  // Drag-to-scroll for table container
  const tableContainerRef = ref<HTMLElement | null>(null);
  const isDragging = ref(false);
  let startX = 0;
  let scrollLeft = 0;

  const debouncedSearch = debounce(() => {
    currentPage.value = 1;
    fetchData();
  }, 300);

  watch(searchQuery, () => {
    debouncedSearch();
  });

  watch([selectedStatus, selectedDepartment, selectedPayPeriod], () => {
    currentPage.value = 1;
    fetchData();
  });

  async function fetchData() {
    isLoading.value = true;
    try {
      const params = {
        search: searchQuery.value,
        status: selectedStatus.value === 'all' ? '' : selectedStatus.value,
        department_id: selectedDepartment.value === 'all' ? '' : selectedDepartment.value,
        payperiod_id: selectedPayPeriod.value === 'all' ? '' : selectedPayPeriod.value,
        page: currentPage.value,
        limit: itemsPerPage.value,
      };
      const res = await api.getApplications(params);
      records.value = res.data;
      totalItems.value = res.total;
    } catch (err) {
      console.error('Failed to fetch change shift applications:', err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchMetrics() {
    try {
      metrics.value = await api.getMetrics();
    } catch (err) {
      console.error('Failed to fetch metrics:', err);
    }
  }

  async function fetchDropdowns() {
    try {
      const [dList, pList] = await Promise.all([api.getDepartments(), api.getPayPeriods()]);
      departments.value = dList;
      payPeriods.value = pList;
    } catch (err) {
      console.error('Failed to fetch dropdown options:', err);
    }
  }

  function handlePageChange(newPage: number) {
    currentPage.value = newPage;
    fetchData();
  }

  function viewRecordDetails(record: ChangeShiftRecord) {
    selectedRecord.value = record;
    isDetailsModalOpen.value = true;
  }

  function closeDetailsModal() {
    isDetailsModalOpen.value = false;
    selectedRecord.value = null;
  }

  // Mouse Drag-to-scroll handlers
  function startDrag(e: MouseEvent) {
    if (!tableContainerRef.value) return;
    isDragging.value = true;
    startX = e.pageX - tableContainerRef.value.offsetLeft;
    scrollLeft = tableContainerRef.value.scrollLeft;
    window.addEventListener('mousemove', onMouseMove);
    window.addEventListener('mouseup', onMouseUp);
  }

  function onMouseMove(e: MouseEvent) {
    if (!isDragging.value || !tableContainerRef.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainerRef.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainerRef.value.scrollLeft = scrollLeft - walk;
  }

  function onMouseUp() {
    isDragging.value = false;
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  }

  onMounted(() => {
    fetchData();
    fetchMetrics();
    fetchDropdowns();
  });

  onUnmounted(() => {
    debouncedSearch.cancel();
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  });

  return {
    isLoading,
    records,
    metrics,
    departments,
    payPeriods,
    searchQuery,
    selectedStatus,
    selectedDepartment,
    selectedPayPeriod,
    currentPage,
    totalItems,
    itemsPerPage,
    isDetailsModalOpen,
    selectedRecord,
    tableContainerRef,
    isDragging,
    fetchData,
    handlePageChange,
    viewRecordDetails,
    closeDetailsModal,
    startDrag,
  };
}
