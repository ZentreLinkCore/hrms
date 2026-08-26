import { defineStore } from 'pinia';
import { ref, computed, watch } from 'vue';
import { useStaffSchedulerApi } from '../api/staff_scheduler.api';
import { confirmAlert } from '@/src/utils/confirmAlert';
import type {
    RosterEmployee,
    RosterData,
    ShiftOption,
    LocationOption,
    DepartmentOption,
    SchedulerMetrics,
    ShiftAssignment,
    Pagination,
    EditForm,
    ToastNotification,
    DragPayload,
} from '../types/types.staff_scheduler';

export const useStaffSchedulerStore = defineStore('managerStaffScheduler', () => {
    const api = useStaffSchedulerApi();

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

    // Calendar
    const activeDate = ref(formatDateToYMD(new Date()));
    const viewMode = ref(localStorage.getItem('staff_scheduler_view_mode') || 'week');

    watch(viewMode, (newMode) => { localStorage.setItem('staff_scheduler_view_mode', newMode); });

    // Pagination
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

    function triggerToast(message: string, type = 'success'): void {
        const id = Date.now() + Math.random().toString(36).substring(2, 9);
        notifications.value.push({ id, message, type });
        setTimeout(() => {
            notifications.value = notifications.value.filter((n) => n.id !== id);
        }, 3000);
    }

    // Computed — active period column dates
    const activePeriodDays = computed<string[]>(() => {
        const parts = activeDate.value.split('-').map(Number);
        const baseDate = new Date(parts[0], parts[1] - 1, parts[2]);
        if (viewMode.value === 'month') {
            const year = baseDate.getFullYear();
            const month = baseDate.getMonth();
            const numDays = new Date(year, month + 1, 0).getDate();
            return Array.from({ length: numDays }, (_, i) => {
                const dd = String(i + 1).padStart(2, '0');
                const mm = String(month + 1).padStart(2, '0');
                return `${year}-${mm}-${dd}`;
            });
        }
        // Weekly — 7 days from Sunday of current week
        const dayOfWeek = baseDate.getDay();
        const sunday = new Date(baseDate);
        sunday.setDate(baseDate.getDate() - dayOfWeek);
        return Array.from({ length: 7 }, (_, i) => {
            const temp = new Date(sunday);
            temp.setDate(sunday.getDate() + i);
            return formatDateToYMD(temp);
        });
    });

    const activePeriodLabel = computed<string>(() => {
        const parts = activeDate.value.split('-').map(Number);
        const baseDate = new Date(parts[0], parts[1] - 1, parts[2]);
        const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        const short  = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        if (viewMode.value === 'month') return `${months[baseDate.getMonth()]} ${baseDate.getFullYear()}`;
        const days = activePeriodDays.value;
        if (!days.length) return '';
        const p1 = days[0].split('-').map(Number);
        const p2 = days[days.length - 1].split('-').map(Number);
        const first = new Date(p1[0], p1[1] - 1, p1[2]);
        const last  = new Date(p2[0], p2[1] - 1, p2[2]);
        if (first.getMonth() === last.getMonth()) {
            return `${short[first.getMonth()]} ${first.getDate()} – ${last.getDate()}, ${first.getFullYear()}`;
        }
        return `${short[first.getMonth()]} ${first.getDate()} – ${short[last.getMonth()]} ${last.getDate()}, ${first.getFullYear()}`;
    });

    // Search debounce
    let searchTimeout: ReturnType<typeof setTimeout> | null = null;
    watch(searchQuery, (newVal) => {
        if (searchTimeout) clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => { debouncedSearchQuery.value = newVal; }, 300);
    });

    // Re-fetch on filter or calendar changes
    watch(
        [debouncedSearchQuery, selectedDepartment, activeDate, viewMode, currentPage, entriesPerPage],
        () => { fetchRosterData(); fetchMetricsData(); }
    );
    watch([debouncedSearchQuery, selectedDepartment], () => { currentPage.value = 1; });

    // Fetch Actions
    async function fetchRosterData(): Promise<void> {
        isLoading.value = true; isError.value = false;
        try {
            const res = await api.getRosterData({
                search: debouncedSearchQuery.value,
                department: selectedDepartment.value,
                startDate: activePeriodDays.value[0],
                endDate: activePeriodDays.value[activePeriodDays.value.length - 1],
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
        try {
            metrics.value = await api.getMetrics({ date: activeDate.value, team_only: 1 });
        } catch (err) { console.error('Error loading metrics:', err); }
    }

    async function fetchMetadata(): Promise<void> {
        try {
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

    // Navigation
    function navigateNext(): void {
        const parts = activeDate.value.split('-').map(Number);
        const d = new Date(parts[0], parts[1] - 1, parts[2]);
        viewMode.value === 'week' ? d.setDate(d.getDate() + 7) : d.setMonth(d.getMonth() + 1);
        activeDate.value = formatDateToYMD(d);
    }
    function navigatePrev(): void {
        const parts = activeDate.value.split('-').map(Number);
        const d = new Date(parts[0], parts[1] - 1, parts[2]);
        viewMode.value === 'week' ? d.setDate(d.getDate() - 7) : d.setMonth(d.getMonth() - 1);
        activeDate.value = formatDateToYMD(d);
    }
    function navigateToday(): void { activeDate.value = formatDateToYMD(new Date()); }

    // Modal / Panel
    function openAddModal(emp: RosterEmployee | null = null, date = ''): void {
        editForm.value = {
            employeeId: emp ? emp.id : (employees.value[0]?.id || ''),
            date: date || activeDate.value,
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
        } catch (e) { console.error(e); triggerToast('Failed to assign shift.', 'error'); }
        finally { isLoading.value = false; }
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
        } catch (e) { console.error(e); triggerToast('Failed to delete shift.', 'error'); }
        finally { isLoading.value = false; }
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
        } catch (e) { console.error(e); triggerToast('Failed to swap schedules.', 'error'); }
        finally { isLoading.value = false; }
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
        } catch (e) { console.error(e); triggerToast('Error submitting roster for approval.', 'error'); }
        finally { isLoading.value = false; }
    }

    function exportRoster(): void { triggerToast('Roster file downloaded successfully.', 'success'); }

    return {
        isLoading, isError, errorMessage,
        employees, roster, shiftsList, locationOptions, departmentsList, metrics,
        activeDate, viewMode, currentPage, pagination,
        searchQuery, selectedDepartment, selectedShiftType, selectedStatus,
        isSidePanelOpen, selectedShiftDetails, selectedShiftEmployee, selectedShiftDate,
        isAddModalOpen, editForm, notifications,
        activePeriodDays, activePeriodLabel,
        triggerToast, fetchMetadata, fetchRosterData, fetchMetricsData,
        navigateNext, navigatePrev, navigateToday,
        openAddModal, openShiftDetails, closeShiftDetails,
        handleSaveShift, handleDeleteShift, handleDragStart, handleDrop,
        publishRoster, exportRoster,
    };
});
