import type { ShiftScheduleItem, ShiftScheduleFilters } from '../types/types.shift_schedule';
import { ref, reactive, onMounted, watch, onUnmounted } from 'vue';
import { useShiftScheduleApi } from '../api/shift_schedule.api';
import { useToast } from 'vue-toastification';
import { debounce } from '@/src/utils/debounce';
import { useLocalStorage } from '@/src/composables/useLocalStorage';

export function useShiftSchedule() {
  const api = useShiftScheduleApi();
  const toast = useToast();

  const isLoading = ref<boolean>(false);
  const isSaving = ref<boolean>(false);
  const activeTab = ref('templates');
  const searchQuery = ref('');
  const selectedStatusFilter = ref('All');
  const selectedTimeBandFilter = ref('All');
  const currentPage = ref(1);
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    total: 0,
    per_page: 10,
    from: 0,
    to: 0
  });
  const viewMode = useLocalStorage('tk_shift_schedule_view', 'table');

  const shifts = ref<ShiftScheduleItem[]>([]);
  const stats = ref({
    activeShiftTemplates: 0,
    nightShiftTemplates: 0,
    employeesOnDefaultSchedule: 0,
    restDayTemplates: 0
  });

  const policy = reactive<Record<string, any>>({ defaultRestDayShiftId: '',
    gracePeriodMinutes: 10,
    minBreakDuration: 30,
    autoFlagNightShifts: false
  });

  const isModalOpen = ref<boolean>(false);
  const selectedShift = ref<ShiftScheduleItem | null>(null);

  // Pattern Modal State
  const isPatternModalOpen = ref<boolean>(false);
  const selectedPatternShift = ref<ShiftScheduleItem | null>(null);

  function openPatternModal(shift: ShiftScheduleItem) {
    selectedPatternShift.value = shift;
    isPatternModalOpen.value = true;
  }

  function closePatternModal() {
    isPatternModalOpen.value = false;
    selectedPatternShift.value = null;
  }
  const form = reactive<Record<string, any>>({
    code: '',
    name: '',
    startTime: '08:00',
    endTime: '17:00',
    regularHours: 8,
    breakStart: '12:00',
    breakEnd: '13:00',
    breakMinutes: 60,
    color: 'emerald',
    isNightShift: false,
    status: 'active',
    sunShift: 'Rest Day',
    monShift: '',
    tueShift: '',
    wedShift: '',
    thuShift: '',
    friShift: '',
    satShift: 'Rest Day',
  });

  // Drag-to-scroll tracking variables
  let isDragging = false;
  let startX = 0;
  let scrollLeft = 0;
  let activeContainer: HTMLElement | null = null;

  const debouncedFetchShifts = debounce(() => {
    fetchShifts();
  }, 300);

  watch([selectedStatusFilter, selectedTimeBandFilter], () => {
    currentPage.value = 1;
    fetchShifts();
  });

  watch(searchQuery, () => {
    currentPage.value = 1;
    debouncedFetchShifts();
  });

  function resetForm() {
    Object.assign(form, {
      code: '',
      name: '',
      startTime: '08:00',
      endTime: '17:00',
      regularHours: 8,
      breakStart: '12:00',
      breakEnd: '13:00',
      breakMinutes: 60,
      color: 'emerald',
      isNightShift: false,
      status: 'active',
      sunShift: 'Rest Day',
      monShift: '',
      tueShift: '',
      wedShift: '',
      thuShift: '',
      friShift: '',
      satShift: 'Rest Day',
    });
  }

  function resetFilters() {
    searchQuery.value = '';
    selectedStatusFilter.value = 'All';
    selectedTimeBandFilter.value = 'All';
    currentPage.value = 1;
    fetchShifts();
  }

  function setViewMode(mode: string) {
    viewMode.value = mode;
  }

  function goToPage(page: number) {
    currentPage.value = page;
    fetchShifts();
  }

  const allShifts = ref<any[]>([]);

  async function fetchShifts() {
    isLoading.value = true;
    try {
      const response = await api.getShifts({
        search: searchQuery.value,
        status: selectedStatusFilter.value,
        timeBand: selectedTimeBandFilter.value,
        page: currentPage.value,
        perPage: 10
      });
      if (response.success) {
        shifts.value = response.data;
        pagination.value = response.pagination;
      }

      // Also fetch unpaginated list for dropdown selections (up to 1000 shifts)
      const allRes = await api.getShifts({ perPage: 1000 });
      if (allRes.success) {
        allShifts.value = allRes.data;
      }
    } catch (error) {
      console.error(error);
      toast.error('Failed to load shift templates.');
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

  async function fetchPolicy() {
    try {
      const response = await api.getPolicy();
      if (response.success) {
        Object.assign(policy, response.data);
      }
    } catch (error) {
      console.error(error);
    }
  }

  async function loadAll() {
    isLoading.value = true;
    try {
      await Promise.all([fetchShifts(), fetchStats(), fetchPolicy()]);
    } finally {
      isLoading.value = false;
    }
  }

  function openAddModal() {
    selectedShift.value = null;
    resetForm();
    isModalOpen.value = true;
  }

  function openEditModal(shift: any) {
    selectedShift.value = shift;
    Object.assign(form, {
      code: shift.code || '',
      name: shift.name || '',
      startTime: shift.startTime || '08:00',
      endTime: shift.endTime || '17:00',
      regularHours: shift.regularHours || 8,
      breakStart: shift.breakStart || '12:00',
      breakEnd: shift.breakEnd || '13:00',
      breakMinutes: shift.breakMinutes || 60,
      color: shift.color || 'emerald',
      isNightShift: Boolean(shift.isNightShift),
      status: shift.status || 'active',
      sunShift: shift.sunShift || 'Rest Day',
      monShift: shift.monShift || shift.name || '',
      tueShift: shift.tueShift || shift.name || '',
      wedShift: shift.wedShift || shift.name || '',
      thuShift: shift.thuShift || shift.name || '',
      friShift: shift.friShift || shift.name || '',
      satShift: shift.satShift || 'Rest Day',
    });
    isModalOpen.value = true;
  }

  function closeModal() {
    isModalOpen.value = false;
    selectedShift.value = null;
    resetForm();
  }

  async function submitShift() {
    if (!form.code.trim()) {
      toast.warning('Please enter a shift code.');
      return;
    }
    if (!form.name.trim()) {
      toast.warning('Please enter a shift name.');
      return;
    }
    if (!form.startTime || !form.endTime) {
      toast.warning('Please define the shift time window.');
      return;
    }

    isSaving.value = true;
    try {
      const payload = {
        code: form.code.trim().toUpperCase(),
        name: form.name.trim(),
        startTime: form.startTime,
        endTime: form.endTime,
        regularHours: Number(form.regularHours) || 8,
        breakStart: form.breakStart,
        breakEnd: form.breakEnd,
        breakMinutes: Number(form.breakMinutes) || 0,
        color: form.color,
        isNightShift: Boolean(form.isNightShift),
        status: form.status,
        sunShift: form.sunShift,
        monShift: form.monShift,
        tueShift: form.tueShift,
        wedShift: form.wedShift,
        thuShift: form.thuShift,
        friShift: form.friShift,
        satShift: form.satShift,
      };

      const response = selectedShift.value
        ? await api.updateShift(selectedShift.value.id, payload)
        : await api.createShift(payload);

      if (response.success) {
        toast.success(selectedShift.value ? 'Shift template updated.' : 'Shift template created.');
        closeModal();
        await Promise.all([fetchShifts(), fetchStats()]);
      } else {
        toast.error(response.message || 'Unable to save shift template.');
      }
    } catch (error) {
      console.error(error);
      toast.error('Unable to save shift template.');
    } finally {
      isSaving.value = false;
    }
  }

  async function toggleShiftStatus(shift: any) {
    try {
      const response = await api.toggleShiftStatus(shift.id);
      if (response.success) {
        toast.success(`Shift status updated to ${response.data.status}.`);
        await Promise.all([fetchShifts(), fetchStats()]);
      } else {
        toast.error(response.message || 'Unable to update shift status.');
      }
    } catch (error) {
      console.error(error);
      toast.error('Unable to update shift status.');
    }
  }

  async function duplicateShift(shift: any) {
    try {
      const response = await api.duplicateShift(shift.id);
      if (response.success) {
        toast.success('Shift template duplicated.');
        await Promise.all([fetchShifts(), fetchStats()]);
      } else {
        toast.error(response.message || 'Unable to duplicate shift template.');
      }
    } catch (error) {
      console.error(error);
      toast.error('Unable to duplicate shift template.');
    }
  }

  // Confirmation Alert Modal State
  const showDeleteConfirmModal = ref<boolean>(false);
  const shiftPendingDelete = ref<any>(null);

  // Delete & Reassign Modal State
  const isDeleteModalOpen = ref<boolean>(false);
  const shiftToDelete = ref<any>(null);
  const linkedEmployeesCount = ref<number>(0);
  const isDeleting = ref<boolean>(false);

  function closeDeleteModal() {
    isDeleteModalOpen.value = false;
    shiftToDelete.value = null;
    linkedEmployeesCount.value = 0;
  }

  function promptDeleteShift(shift: any) {
    shiftPendingDelete.value = shift;
    showDeleteConfirmModal.value = true;
  }

  async function confirmInitialDelete() {
    showDeleteConfirmModal.value = false;
    if (shiftPendingDelete.value) {
      await deleteShift(shiftPendingDelete.value);
    }
  }

  async function deleteShift(shift: any, replacementShiftId?: any) {
    isDeleting.value = true;
    try {
      const response = await api.deleteShift(shift.id, replacementShiftId);

      if (response.requires_reassignment) {
        // Shift is in use by employees! Fetch full shift list and open Reassign modal
        try {
          const allRes = await api.getShifts({ perPage: 1000 });
          if (allRes.success) {
            allShifts.value = allRes.data;
          }
        } catch (e) {
          console.error(e);
        }
        shiftToDelete.value = shift;
        linkedEmployeesCount.value = response.linked_count || 0;
        isDeleteModalOpen.value = true;
        return;
      }

      if (response.success) {
        toast.success(response.message || 'Shift template deleted.');
        closeDeleteModal();
        await Promise.all([fetchShifts(), fetchStats()]);
      } else {
        toast.error(response.message || 'Unable to delete shift template.');
      }
    } catch (error: any) {
      console.error(error);
      toast.error(error?.response?.data?.message || 'Unable to delete shift template.');
    } finally {
      isDeleting.value = false;
    }
  }

  async function confirmReassignDelete(replacementId: string | number) {
    if (!shiftToDelete.value) return;
    await deleteShift(shiftToDelete.value, replacementId);
  }

  async function savePolicy() {
    isSaving.value = true;
    try {
      const response = await api.updatePolicy({ ...policy });
      if (response.success) {
        toast.success('Schedule policy saved.');
      } else {
        toast.error(response.message || 'Unable to save policy.');
      }
    } catch (error) {
      console.error(error);
      toast.error('Unable to save policy.');
    } finally {
      isSaving.value = false;
    }
  }

  // Mouse Drag-to-Scroll implementation for wide data tables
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
    loadAll();
  });

  onUnmounted(() => {
    debouncedFetchShifts.cancel();
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  });

  return {
    isLoading,
    isSaving,
    activeTab,
    searchQuery,
    selectedStatusFilter,
    selectedTimeBandFilter,
    currentPage,
    pagination,
    viewMode,
    shifts,
    allShifts,
    stats,
    policy,
    isModalOpen,
    selectedShift,
    isPatternModalOpen,
    selectedPatternShift,
    openPatternModal,
    closePatternModal,
    form,
    resetFilters,
    setViewMode,
    goToPage,
    fetchShifts,
    openAddModal,
    openEditModal,
    closeModal,
    submitShift,
    toggleShiftStatus,
    duplicateShift,
    deleteShift,
    showDeleteConfirmModal,
    shiftPendingDelete,
    promptDeleteShift,
    confirmInitialDelete,
    isDeleteModalOpen,
    shiftToDelete,
    linkedEmployeesCount,
    isDeleting,
    closeDeleteModal,
    confirmReassignDelete,
    savePolicy,
    startDrag,
  };
}
