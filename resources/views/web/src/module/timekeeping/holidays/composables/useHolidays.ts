import type { HolidaysItem, HolidaysFilters } from '../types/types.holidays';
// State management composable for the Holiday Management module
import { ref, reactive, computed, onMounted, watch, onUnmounted } from "vue";
import { useHolidaysApi } from '../api/holidays.api';
import { useToast } from "vue-toastification";
import { debounce } from "@/src/utils/debounce";

export function useHolidays() {
  const api = useHolidaysApi();
  const toast = useToast();

  // Core loading states
  const isLoading = ref<boolean>(false);
  const isImporting = ref<boolean>(false);

  // Filters & Parameters
  const selectedYear = ref(2026);
  const searchQuery = ref("");
  const selectedType = ref("All");

  // Loaded data lists
  const holidaysList = ref<HolidaysItem[]>([]);
  const stats = ref({
    total: 0,
    regular: 0,
    special: 0,
    remaining: 0
  });

  // Modal forms states
  const isHolidayModalOpen = ref<boolean>(false);
  const selectedHoliday = ref<HolidaysItem | null>(null); // Holds the holiday object if editing

  const holidayForm = reactive<Record<string, any>>({ name: "",
    date: "",
    type: "Regular",
    rate: 200,
    description: ""
  });

  // Automatically adjust rate based on selected holiday type
  watch(
    () => holidayForm.type,
    (newType) => {
      if (newType === "Regular") {
        holidayForm.rate = 200;
      } else if (newType === "Special Non-Working") {
        holidayForm.rate = 130;
      } else if (newType === "Special Working") {
        holidayForm.rate = 130;
      } else if (newType === "Company Holiday") {
        holidayForm.rate = 100;
      }
    }
  );

  // Debounced search trigger
  const debouncedFetchHolidays = debounce(async () => {
    await fetchHolidays();
  }, 300);

  // Watchers to reload listings when filters change
  watch([selectedYear, selectedType], () => {
    fetchHolidays();
    fetchStats();
  });

  watch(searchQuery, () => {
    debouncedFetchHolidays();
  });

  // Fetch functions
  async function fetchHolidays() {
    isLoading.value = true;
    try {
      const res = await api.getHolidays({
        year: selectedYear.value,
        search: searchQuery.value,
        type: selectedType.value
      });
      if (res.success) {
        holidaysList.value = res.data;
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to fetch holidays list.");
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchStats() {
    try {
      const res = await api.getStatistics(selectedYear.value);
      if (res.success) {
        stats.value = res.data;
      }
    } catch (err) {
      console.error(err);
    }
  }

  // Holiday Modal Triggers
  function openAddModal() {
    selectedHoliday.value = null;
    holidayForm.name = "";
    // Default date to today's year
    holidayForm.date = `${selectedYear.value}-07-01`;
    holidayForm.type = "Regular";
    holidayForm.rate = 200;
    holidayForm.description = "";
    isHolidayModalOpen.value = true;
  }

  function openEditModal(holiday) {
    selectedHoliday.value = holiday;
    holidayForm.name = holiday.name;
    holidayForm.date = holiday.date;
    holidayForm.type = holiday.type;
    holidayForm.rate = holiday.rate;
    holidayForm.description = holiday.description || "";
    isHolidayModalOpen.value = true;
  }

  async function submitHoliday() {
    if (!holidayForm.name.trim()) {
      toast.warning("Please specify the holiday name.");
      return;
    }
    if (!holidayForm.date) {
      toast.warning("Please select a calendar date.");
      return;
    }

    isLoading.value = true;
    try {
      if (selectedHoliday.value) {
        // Edit Action
        const res = await api.updateHoliday(selectedHoliday.value.id, { ...holidayForm });
        if (res.success) {
          toast.success(`Successfully updated holiday: ${holidayForm.name}`);
          isHolidayModalOpen.value = false;
          await fetchHolidays();
          await fetchStats();
        } else {
          toast.error(res.message);
        }
      } else {
        // Create Action
        const res = await api.createHoliday({ ...holidayForm });
        if (res.success) {
          toast.success(`Successfully added holiday: ${holidayForm.name}`);
          isHolidayModalOpen.value = false;
          await fetchHolidays();
          await fetchStats();
        }
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to submit holiday configuration.");
    } finally {
      isLoading.value = false;
    }
  }

  async function deleteHolidayRecord(id: number | string) {
    if (!confirm("Are you sure you want to delete this holiday configuration?")) {
      return;
    }

    isLoading.value = true;
    try {
      const res = await api.deleteHoliday(id);
      if (res.success) {
        toast.success("Holiday configuration deleted.");
        await fetchHolidays();
        await fetchStats();
      } else {
        toast.error(res.message);
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to delete holiday record.");
    } finally {
      isLoading.value = false;
    }
  }

  async function importHolidaysList() {
    isImporting.value = true;
    toast.info("Importing standard national holidays...");
    try {
      const res = await api.importNationalHolidays(selectedYear.value);
      if (res.success) {
        toast.success(res.message);
        await fetchHolidays();
        await fetchStats();
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to import national holidays.");
    } finally {
      isImporting.value = false;
    }
  }

  // Days countdown calculation helper relative to local time (July 1, 2026)
  function calculateCountdown(dateString) {
    const today = new Date("2026-07-01");
    const holidayDate = new Date(dateString);
    
    // Reset hours to compare purely date differences
    today.setHours(0, 0, 0, 0);
    holidayDate.setHours(0, 0, 0, 0);

    const diffTime = holidayDate.getTime() - today.getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays < 0) {
      return "Passed";
    } else if (diffDays === 0) {
      return "Today";
    } else if (diffDays === 1) {
      return "Tomorrow";
    } else {
      return `In ${diffDays} days`;
    }
  }

  function resetFilters() {
    searchQuery.value = "";
    selectedType.value = "All";
    selectedYear.value = 2026;
    fetchHolidays();
    fetchStats();
  }

  onMounted(() => {
    fetchHolidays();
    fetchStats();
  });

  onUnmounted(() => {
    debouncedFetchHolidays.cancel();
  });

  return {
    isLoading,
    isImporting,
    selectedYear,
    searchQuery,
    selectedType,
    holidaysList,
    stats,
    isHolidayModalOpen,
    selectedHoliday,
    holidayForm,
    openAddModal,
    openEditModal,
    submitHoliday,
    deleteHolidayRecord,
    importHolidaysList,
    calculateCountdown,
    resetFilters,
    fetchHolidays
  };
}
