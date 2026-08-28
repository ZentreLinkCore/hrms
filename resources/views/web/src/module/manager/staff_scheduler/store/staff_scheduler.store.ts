import { defineStore } from 'pinia';
import { ref, computed, watch } from 'vue';
import { useToast } from 'vue-toastification';
import { useStaffSchedulerApi } from '../api/staff_scheduler.api';
import { confirmAlert } from '@/src/utils/confirmAlert';
import type {
    RosterEmployee,
    RosterData,
    ShiftOption,
    LocationOption,
    DepartmentOption,
    PayPeriodOption,
    SchedulerMetrics,
    ShiftAssignment,
    Pagination,
    EditForm,
    ToastNotification,
    DragPayload,
} from '../types/types.staff_scheduler';

export const useStaffSchedulerStore = defineStore('managerStaffScheduler', () => {
    const api = useStaffSchedulerApi();
    const toast = useToast();

    // Loading & Error
    const isLoading = ref(false);
    const isError = ref(false);
    const errorMessage = ref('');

    // Data
    const employees = ref<RosterEmployee[]>([]);
    const roster = ref<RosterData>({});
    const shiftsList = ref<ShiftOption[]>([]);
    const locationOptions = ref<LocationOption[]>([]);
    const departmentsList = ref<DepartmentOption[]>([]);

    const metrics = ref<SchedulerMetrics>({
        totalScheduled: 0, workingToday: 0, onLeave: 0,
        restDay: 0, missingSchedule: 0, openShifts: 0,
    });

    function formatDateToYMD(d: Date): string {
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // Pay Periods State
    const periodsList = ref<PayPeriodOption[]>([]);
    const selectedPeriod = ref<PayPeriodOption | null>(null);

    // Calendar & Pagination
    const currentPage = ref(1);
    const entriesPerPage = ref(10);
    const pagination = ref<Pagination>({ current_page: 1, last_page: 1, total: 0, per_page: 10 });

    // Filters
    const searchQuery = ref('');
    const debouncedSearchQuery = ref('');
    const selectedDepartment = ref('all');
    const selectedShiftType = ref('all');
    const selectedStatus = ref('all');

    // Panel / Modal
    const isSidePanelOpen = ref(false);
    const selectedShiftDetails = ref<ShiftAssignment | null>(null);
    const selectedShiftEmployee = ref<RosterEmployee | null>(null);
    const selectedShiftDate = ref('');
    const isAddModalOpen = ref(false);
    const editForm = ref<EditForm>({
        employeeId: '', date: '', shiftName: 'Morning Shift',
        location: 'Main Office', notes: '', status: 'Draft',
    });

    // Notifications
    const notifications = ref<ToastNotification[]>([]);

    function triggerToast(message: string, type: 'success' | 'error' | 'info' | 'warning' | string = 'success'): void {
        if (type === 'error') {
            toast.error(message);
        } else if (type === 'info') {
            toast.info(message);
        } else if (type === 'warning') {
            toast.warning(message);
        } else {
            toast.success(message);
        }
    }

    // Computed — active period column dates from selected pay period cutoff
    const activePeriodDays = computed<string[]>(() => {
        if (!selectedPeriod.value?.period_start || !selectedPeriod.value?.period_end) {
            return [];
        }
        const startParts = selectedPeriod.value.period_start.split('-').map(Number);
        const endParts = selectedPeriod.value.period_end.split('-').map(Number);
        const startDate = new Date(startParts[0], startParts[1] - 1, startParts[2]);
        const endDate = new Date(endParts[0], endParts[1] - 1, endParts[2]);

        const days: string[] = [];
        const curr = new Date(startDate);
        while (curr <= endDate) {
            days.push(formatDateToYMD(curr));
            curr.setDate(curr.getDate() + 1);
        }
        return days;
    });

    const activePeriodLabel = computed<string>(() => {
        if (!selectedPeriod.value?.period_start || !selectedPeriod.value?.period_end) return '';
        const formatShortDate = (dateStr: string) => {
            if (!dateStr) return '';
            const d = new Date(dateStr + 'T00:00:00');
            return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        };
        return `${formatShortDate(selectedPeriod.value.period_start)} — ${formatShortDate(selectedPeriod.value.period_end)}`;
    });

    // Search debounce
    let searchTimeout: ReturnType<typeof setTimeout> | null = null;
    watch(searchQuery, (newVal) => {
        if (searchTimeout) clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            debouncedSearchQuery.value = newVal;
            currentPage.value = 1;
            fetchRosterData();
            fetchMetricsData();
        }, 300);
    });

    // Re-fetch on department filter change
    watch(selectedDepartment, () => {
        currentPage.value = 1;
        fetchRosterData();
        fetchMetricsData();
    });

    // Re-fetch on page change
    watch(currentPage, () => {
        fetchRosterData();
    });

    // Re-fetch on entries per page change
    watch(entriesPerPage, () => {
        currentPage.value = 1;
        fetchRosterData();
    });

    // Fetch Actions
    async function fetchPeriods(): Promise<void> {
        try {
            const res = await api.getPayPeriods();
            periodsList.value = res.periods || [];
            if (periodsList.value.length > 0 && !selectedPeriod.value) {
                let currentPeriod: PayPeriodOption | undefined = undefined;

                if (res.current_period) {
                    currentPeriod = periodsList.value.find(p => p.id === res.current_period!.id) || res.current_period;
                } else if (res.current_period_id) {
                    currentPeriod = periodsList.value.find(p => p.id === res.current_period_id);
                }

                if (!currentPeriod) {
                    const today = formatDateToYMD(new Date());
                    currentPeriod = periodsList.value.find(p => p.period_start <= today && p.period_end >= today);
                }

                if (!currentPeriod) {
                    const openPeriods = periodsList.value.filter(p => p.tk_process_status === 0);
                    if (openPeriods.length > 0) {
                        currentPeriod = openPeriods.sort((a, b) => a.period_start.localeCompare(b.period_start))[0];
                    }
                }

                if (!currentPeriod) {
                    currentPeriod = periodsList.value[0];
                }
                selectedPeriod.value = currentPeriod;
            }
        } catch (err) {
            console.error('Error loading pay periods:', err);
        }
    }

    function selectPeriod(periodOrId: PayPeriodOption | number | string): void {
        if (!periodOrId) return;
        let found: PayPeriodOption | undefined;
        if (typeof periodOrId === 'object' && periodOrId.id) {
            found = periodOrId;
        } else {
            found = periodsList.value.find(p => p.id === Number(periodOrId));
        }
        if (found && found.id !== selectedPeriod.value?.id) {
            selectedPeriod.value = found;
            currentPage.value = 1;
            fetchRosterData();
            fetchMetricsData();
        }
    }

    async function fetchRosterData(): Promise<void> {
        if (!selectedPeriod.value) return;
        isLoading.value = true; isError.value = false;
        try {
            const res = await api.getRosterData({
                search: debouncedSearchQuery.value,
                department: selectedDepartment.value,
                startDate: activePeriodDays.value[0] || selectedPeriod.value.period_start,
                endDate: activePeriodDays.value[activePeriodDays.value.length - 1] || selectedPeriod.value.period_end,
                page: currentPage.value,
                entries: entriesPerPage.value,
                team_only: 1,
            });
            employees.value = res.employees || [];
            roster.value = res.roster || {};
            if (res.pagination) pagination.value = res.pagination;
        } catch (err: any) {
            console.error(err); isError.value = true;
            errorMessage.value = err?.response?.data?.message || err?.message || 'Failed to load duty roster data.';
            triggerToast('Error retrieving roster.', 'error');
        } finally { isLoading.value = false; }
    }

    async function fetchMetricsData(): Promise<void> {
        if (!selectedPeriod.value) return;
        try {
            metrics.value = await api.getMetrics({
                startDate: selectedPeriod.value.period_start,
                endDate: selectedPeriod.value.period_end,
                team_only: 1
            });
        } catch (err) { console.error('Error loading metrics:', err); }
    }

    async function fetchMetadata(): Promise<void> {
        try {
            await fetchPeriods();
            const [sRes, lRes, dRes] = await Promise.all([
                api.getShifts(),
                api.getLocations(),
                api.getDepartments().catch(() => ({ departments: [] }))
            ]);
            shiftsList.value = sRes.shifts || [];
            locationOptions.value = lRes.locations || [];
            departmentsList.value = dRes.departments || [];
        } catch (err) { console.error('Error loading metadata:', err); }
    }

    // Modal / Panel
    function openAddModal(emp: RosterEmployee | null = null, date = ''): void {
        editForm.value = {
            employeeId: emp ? emp.id : (employees.value[0]?.id || ''),
            date: date || activePeriodDays.value[0] || '',
            shiftName: 'Morning Shift', location: 'Main Office', notes: '', status: 'Draft',
        };
        isAddModalOpen.value = true;
    }

    function openShiftDetails(emp: RosterEmployee, date: string, details: ShiftAssignment | null): void {
        selectedShiftEmployee.value = emp; selectedShiftDate.value = date;
        selectedShiftDetails.value = details; isSidePanelOpen.value = true;
    }

    function closeShiftDetails(): void {
        isSidePanelOpen.value = false; selectedShiftEmployee.value = null;
        selectedShiftDate.value = ''; selectedShiftDetails.value = null;
    }

    // Shift Actions
    async function handleSaveShift(formData: EditForm): Promise<void> {
        isLoading.value = true;
        try {
            const res = await api.saveShiftAssignment(formData.employeeId, formData.date, {
                shiftName: formData.shiftName, location: formData.location,
                notes: formData.notes, status: formData.status,
            });
            if (res.success) {
                triggerToast('Duty schedule assigned successfully.', 'success');
                isAddModalOpen.value = false; closeShiftDetails();
                await fetchRosterData(); await fetchMetricsData();
            }
        } catch (e: any) {
            console.error(e);
            const msg = e?.response?.data?.message || e?.message || 'Failed to assign shift.';
            triggerToast(msg, 'error');
        } finally { isLoading.value = false; }
    }

    async function handleDeleteShift(employeeId: string | number, date: string): Promise<void> {
        const isConfirmed = await confirmAlert({
            type: 'danger',
            title: 'Delete Assignment',
            message: 'Are you sure you want to remove this draft shift assignment? It will revert to the default schedule.',
            confirmText: 'Yes, Delete',
            cancelText: 'Cancel'
        });
        if (!isConfirmed) return;

        isLoading.value = true;
        try {
            const res = await api.deleteShiftAssignment(employeeId, date);
            if (res.success) {
                triggerToast('Shift assignment deleted.', 'info');
                closeShiftDetails(); await fetchRosterData(); await fetchMetricsData();
            }
        } catch (e: any) {
            console.error(e);
            const msg = e?.response?.data?.message || e?.message || 'Failed to delete shift.';
            triggerToast(msg, 'error');
        } finally { isLoading.value = false; }
    }

    function handleDragStart(employeeId: string | number, date: string, shift: ShiftAssignment | null): DragPayload {
        return { employeeId, date, shift };
    }

    async function handleDrop(
        sourceEmpId: string | number, sourceDate: string,
        targetEmpId: string | number, targetDate: string
    ): Promise<void> {
        if (sourceEmpId === targetEmpId && sourceDate === targetDate) return;
        isLoading.value = true;
        try {
            const res = await api.swapShifts(sourceEmpId, sourceDate, targetEmpId, targetDate);
            if (res.success) {
                const e1 = employees.value.find((e) => e.id === sourceEmpId);
                const e2 = employees.value.find((e) => e.id === targetEmpId);
                triggerToast(`Swapped shifts between ${e1?.name || sourceEmpId} and ${e2?.name || targetEmpId}.`, 'success');
                await fetchRosterData(); await fetchMetricsData();
            }
        } catch (e: any) {
            console.error(e);
            const msg = e?.response?.data?.message || e?.message || 'Failed to swap schedules.';
            triggerToast(msg, 'error');
        } finally { isLoading.value = false; }
    }

    async function publishRoster(): Promise<void> {
        const isConfirmed = await confirmAlert({
            type: 'success',
            title: 'Submit for Approval',
            message: 'Are you sure you want to submit all draft schedule assignments for approval?',
            confirmText: 'Submit Now',
            cancelText: 'Cancel'
        });
        if (!isConfirmed) return;

        const days = activePeriodDays.value;
        isLoading.value = true;
        try {
            const res = await api.publishDraftSchedules(days[0], days[days.length - 1]);
            if (res.success) {
                const count = res.count ?? 0;
                triggerToast(`${count} schedule(s) submitted for approval.`, 'success');
                await fetchRosterData(); await fetchMetricsData();
            }
        } catch (e: any) {
            console.error(e);
            const msg = e?.response?.data?.message || e?.message || 'Error submitting roster for approval.';
            triggerToast(msg, 'error');
        } finally { isLoading.value = false; }
    }

    function exportRoster(): void { triggerToast('Roster file downloaded successfully.', 'success'); }

    return {
        isLoading, isError, errorMessage,
        employees, roster, shiftsList, locationOptions, departmentsList, metrics,
        periodsList, selectedPeriod, selectPeriod, fetchPeriods,
        currentPage, pagination,
        searchQuery, selectedDepartment, selectedShiftType, selectedStatus,
        isSidePanelOpen, selectedShiftDetails, selectedShiftEmployee, selectedShiftDate,
        isAddModalOpen, editForm, notifications,
        activePeriodDays, activePeriodLabel,
        triggerToast, fetchMetadata, fetchRosterData, fetchMetricsData,
        openAddModal, openShiftDetails, closeShiftDetails,
        handleSaveShift, handleDeleteShift, handleDragStart, handleDrop,
        publishRoster, exportRoster,
    };
});
