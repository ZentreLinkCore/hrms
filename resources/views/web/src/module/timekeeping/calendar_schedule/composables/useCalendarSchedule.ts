import type { ScheduleDay, Assignment, CalendarStats, DepartmentOption } from '../types/types.calendar_schedule';
import { ref, watch, onMounted, onUnmounted } from 'vue';
import { useToast } from 'vue-toastification';
import { debounce } from '@/src/utils/debounce';
import { useCalendarScheduleApi } from '../api/calendar_schedule.api';

/** Returns YYYY-MM-DD for a JS Date without time-zone offset. */
function toDateStr(d: Date): string {
  return d.toISOString().slice(0, 10);
}

export function useCalendarSchedule() {
  const api   = useCalendarScheduleApi();
  const toast = useToast();

  // ── State ───────────────────────────────────────────────────────────────────

  const isLoading          = ref<boolean>(false);
  const isPublishing       = ref<boolean>(false);
  const searchQuery        = ref('');
  const selectedDepartment = ref('all');

  const now = new Date();

  /** The date range currently visible in the calendar (set by @dates-set). */
  const dateRange = ref<{ start: string; end: string }>({
    start: toDateStr(new Date(now.getFullYear(), now.getMonth(), 1)),
    end:   toDateStr(new Date(now.getFullYear(), now.getMonth() + 1, 0)),
  });

  const stats        = ref<CalendarStats>({
    activeSchedules: 0,
    coverageRate:    '0%',
    pendingSwaps:    0,
    nextPublish:     '--',
  });
  const scheduleDays  = ref<ScheduleDay[]>([]);
  const assignments   = ref<Assignment[]>([]);
  const departments   = ref<DepartmentOption[]>([]);
  const selectedDate  = ref<string | null>(null);

  // ── Shared param builder ─────────────────────────────────────────────────────

  function buildParams(): Record<string, any> {
    return {
      startDate:  dateRange.value.start,
      endDate:    dateRange.value.end,
      search:     searchQuery.value,
      department: selectedDepartment.value,
    };
  }

  // ── Fetch helpers ────────────────────────────────────────────────────────────

  async function fetchSchedule() {
    isLoading.value = true;
    try {
      const response = await api.getSchedule(buildParams());
      if (response.success) {
        scheduleDays.value  = response.data.days;
        assignments.value   = response.data.assignments;
        departments.value   = response.data.departments;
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
      const response = await api.getStats(buildParams());
      if (response.success) {
        stats.value = response.data;
      }
    } catch (error) {
      console.error(error);
    }
  }

  /** Called when the calendar navigates to a new month/week (via @dates-set). */
  function setDateRange(start: string, end: string) {
    dateRange.value = { start, end };
  }

  /** Single handler for @date-select. */
  function selectDay(payload: { startStr?: string } | null) {
    selectedDate.value = payload?.startStr ?? null;
  }

  /** Re-runs both fetches (Refresh button). */
  async function refresh() {
    await Promise.all([fetchSchedule(), fetchStats()]);
  }

  /** Publish the visible week via Duty Roster's endpoint. */
  async function publishWeek() {
    if (isPublishing.value) return;
    isPublishing.value = true;
    try {
      await api.publishWeek(dateRange.value.start, dateRange.value.end);
      toast.success('Schedule published successfully.');
      await refresh();
    } catch (error: any) {
      console.error(error);
      toast.error(error?.response?.data?.message ?? 'Failed to publish schedule.');
    } finally {
      isPublishing.value = false;
    }
  }

  // ── Debounced search ─────────────────────────────────────────────────────────

  const debouncedFetch = debounce(() => {
    Promise.all([fetchSchedule(), fetchStats()]);
  }, 300);

  // ── Watchers ─────────────────────────────────────────────────────────────────

  watch(searchQuery, () => {
    debouncedFetch();
  });

  watch(selectedDepartment, () => {
    Promise.all([fetchSchedule(), fetchStats()]);
  });

  watch(dateRange, () => {
    Promise.all([fetchSchedule(), fetchStats()]);
  });

  // ── Lifecycle ────────────────────────────────────────────────────────────────

  onMounted(() => {
    Promise.all([fetchSchedule(), fetchStats()]);
  });

  onUnmounted(() => {
    debouncedFetch.cancel();
  });

  // ── Public API ───────────────────────────────────────────────────────────────

  return {
    isLoading,
    isPublishing,
    searchQuery,
    selectedDepartment,
    dateRange,
    stats,
    scheduleDays,
    assignments,
    departments,
    selectedDate,
    setDateRange,
    selectDay,
    fetchSchedule,
    fetchStats,
    refresh,
    publishWeek,
  };
}
