import { ref, reactive, onMounted, watch, onUnmounted } from 'vue';
import { useToast } from 'vue-toastification';
import { debounce } from '@/src/utils/debounce';
import { useApiRequest } from './useApiRequest';

export function useCalendarSchedule() {
  const api = useApiRequest();
  const toast = useToast();

  const isLoading = ref(false);
  const searchQuery = ref('');
  const selectedDepartment = ref('All');
  const stats = ref({
    activeSchedules: 0,
    coverageRate: '0%',
    pendingSwaps: 0,
    nextPublish: '--'
  });
  const scheduleDays = ref([]);
  const assignments = ref([]);
  const selectedDate = ref(null);
  const filters = reactive({
    week: 'This Week',
    department: 'All'
  });

  const debouncedFetch = debounce(() => {
    fetchSchedule();
  }, 300);

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch(selectedDepartment, () => {
    fetchSchedule();
  });

  async function fetchSchedule() {
    isLoading.value = true;
    try {
      const response = await api.getSchedule({
        search: searchQuery.value,
        department: selectedDepartment.value
      });
      if (response.success) {
        scheduleDays.value = response.data.days;
        assignments.value = response.data.assignments;
      }
    } catch (error) {
      console.error(error);
      toast.error('Unable to load calendar schedule.');
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchStats() {
    try {
      const response = await api.getStats();
      if (response.success) {
        stats.value = response.data;
      }
    } catch (error) {
      console.error(error);
    }
  }

  function selectDay(day) {
    selectedDate.value = day.date;
  }

  onMounted(() => {
    Promise.all([fetchSchedule(), fetchStats()]);
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  return {
    isLoading,
    searchQuery,
    selectedDepartment,
    stats,
    scheduleDays,
    assignments,
    selectedDate,
    filters,
    fetchSchedule,
    fetchStats,
    selectDay
  };
}
