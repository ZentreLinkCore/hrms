import type { CalendarScheduleItem, CalendarScheduleFilters } from '../types/types.calendar_schedule';
import { ref, reactive, onMounted, watch, onUnmounted } from 'vue';
import { useToast } from 'vue-toastification';
import { debounce } from '@/src/utils/debounce';
import { useCalendarScheduleApi } from '../api/calendar_schedule.api';

export function useCalendarSchedule() {
  const api = useCalendarScheduleApi();
  const toast = useToast();

  const isLoading = ref<boolean>(false);
  const searchQuery = ref('');
  const selectedDepartment = ref('All');
  const stats = ref({
    activeSchedules: 0,
    coverageRate: '0%',
    pendingSwaps: 0,
    nextPublish: '--'
  });
  const scheduleDays = ref<CalendarScheduleItem[]>([]);
  const assignments = ref<CalendarScheduleItem[]>([]);
  const selectedDate = ref<CalendarScheduleItem | null>(null);
  const filters = reactive<Record<string, any>>({ week: 'This Week',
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

  function selectDay(day: { date: CalendarScheduleItem | { [x: string]: any; id?: number | string | undefined; } | null; }) {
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
