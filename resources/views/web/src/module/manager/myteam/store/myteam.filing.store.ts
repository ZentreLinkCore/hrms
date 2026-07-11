import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { useMyTeamApi } from '../api/myteam.api';
import type {
    EmployeeListItem,
    FilingRecord,
    GeneratedEvent,
    DateRange,
    ShiftOption,
    FilingStats,
    SubmitResult,
} from '../types/types.myteam';

// ─── Helpers ──────────────────────────────────────────────────────────────────

function enumerateDates(start: string, end: string): string[] {
    const dates: string[] = [];
    let cur = new Date(start);
    const last = new Date(end);
    while (cur <= last) {
        dates.push(cur.toISOString().slice(0, 10));
        cur.setDate(cur.getDate() + 1);
    }
    return dates;
}

interface ValidationErrors {
    employee?: string;
    dateRange?: string;
    preview?: string;
    remarks?: string;
}

// ─── Store ────────────────────────────────────────────────────────────────────

export const useMyTeamFilingStore = defineStore('managerMyTeamFiling', () => {
    const api = useMyTeamApi();

    // State
    const isLoading = ref(false);
    const isSubmitting = ref(false);
    const isSmallSpinner = ref(false);

    const employees = ref<EmployeeListItem[]>([]);
    const selectedEmployee = ref<EmployeeListItem | null>(null);
    const searchQuery = ref('');
    const recentFilings = ref<FilingRecord[]>([]);

    const requestType = ref('cs');
    const reason = ref('');
    const selectedDate = ref<DateRange>({ startDate: null, endDate: null });
    const generatedEvents = ref<GeneratedEvent | GeneratedEvent[]>([]);
    const showGeneratedData = ref(false);
    const validationErrors = ref<ValidationErrors>({});

    const shiftsOption = ref<ShiftOption[]>([
        { id: 1, text: 'Day Shift (8:00 AM – 5:00 PM)' },
        { id: 2, text: 'Mid Shift (2:00 PM – 11:00 PM)' },
        { id: 3, text: 'Night Shift (10:00 PM – 7:00 AM)' },
    ]);

    // Computed
    const filteredEmployees = computed<EmployeeListItem[]>(() => {
        const q = searchQuery.value.trim().toLowerCase();
        if (!q) return employees.value;
        return employees.value.filter(
            (e) =>
                e.fullname.toLowerCase().includes(q) ||
                e.empid.toLowerCase().includes(q) ||
                e.unit?.toLowerCase().includes(q)
        );
    });

    const filingStats = computed<FilingStats>(() => {
        const total = recentFilings.value.length;
        const pending = recentFilings.value.filter((f) => f.status === 0).length;
        const approved = recentFilings.value.filter((f) => f.status === 1).length;
        const declined = recentFilings.value.filter((f) => f.status === 2).length;
        return { total, pending, approved, declined };
    });

    // Actions
    function clearValidation(): void { validationErrors.value = {}; }

    function validateForm(): boolean {
        const errors: ValidationErrors = {};
        if (!selectedEmployee.value) errors.employee = 'Please select a team member.';
        if (!selectedDate.value.startDate || !selectedDate.value.endDate) {
            errors.dateRange = 'Please select a valid date range.';
        }
        if (!showGeneratedData.value) errors.preview = 'Generate the schedule preview before submitting.';
        if (!reason.value.trim()) errors.remarks = 'Remarks are required.';
        validationErrors.value = errors;
        return Object.keys(errors).length === 0;
    }

    function resetFilingForm(): void {
        selectedEmployee.value = null;
        searchQuery.value = '';
        reason.value = '';
        selectedDate.value = { startDate: null, endDate: null };
        generatedEvents.value = [];
        showGeneratedData.value = false;
        clearValidation();
    }

    async function generateSchedule(): Promise<void> {
        clearValidation();
        if (!selectedEmployee.value) { validationErrors.value.employee = 'Please select a team member.'; return; }
        if (!selectedDate.value.startDate || !selectedDate.value.endDate) {
            validationErrors.value.dateRange = 'Please select a valid date range.'; return;
        }
        isSmallSpinner.value = true;
        await new Promise<void>((r) => setTimeout(r, 600));

        const dates = enumerateDates(selectedDate.value.startDate, selectedDate.value.endDate);
        const type = requestType.value;

        if (type === 'cs') {
            generatedEvents.value = dates.map((d) => ({ start: d, title: 'Day Shift (8:00 AM – 5:00 PM)', newshift: '' }));
        } else if (type === 'aa') {
            generatedEvents.value = dates.map((d) => ({ start: d, title: 'Day Shift', timein: '08:00 AM', timeout: '05:00 PM', break: 1 }));
        } else if (type === 'ot') {
            generatedEvents.value = { title: dates[0], stime: '17:00', etime: '20:00', planhrs: '3.00h' };
        } else if (type === 'obt') {
            generatedEvents.value = dates.map((d) => ({
                start: d, title: 'Day Shift', reghrs: 8, origreghrs: 8, period: 1,
                stime: '08:00:00', ftime: '17:00:00', origstime: '08:00:00', origftime: '17:00:00',
                breakin: '12:00:00', breakout: '13:00:00',
            }));
        }
        showGeneratedData.value = true;
        isSmallSpinner.value = false;
    }

    function calculateHours(breakDuration: number, timein: string, timeout: string): string {
        if (!timein || !timeout) return '0.00';
        const parseTime = (time: string): number => {
            const match = time.match(/(\d+):(\d+)\s*(AM|PM)?/i);
            if (!match) return 0;
            let hours = parseInt(match[1], 10);
            const minutes = parseInt(match[2], 10);
            const period = match[3];
            if (period) {
                if (period.toUpperCase() === 'PM' && hours !== 12) hours += 12;
                if (period.toUpperCase() === 'AM' && hours === 12) hours = 0;
            }
            return hours * 60 + minutes;
        };
        let totalMinutes = parseTime(timeout) - parseTime(timein);
        if (totalMinutes < 0) totalMinutes += 24 * 60;
        const totalHours = totalMinutes / 60 - (breakDuration || 0);
        return totalHours > 0 ? totalHours.toFixed(2) : '0.00';
    }

    async function fetchRecentFilings(): Promise<void> {
        isLoading.value = true;
        try {
            const res = await api.getRecentFilings();
            recentFilings.value = res.data || [];
        } catch (err) {
            console.error('Error loading recent filings:', err);
        } finally {
            isLoading.value = false;
        }
    }

    async function fetchEmployeesList(): Promise<void> {
        isLoading.value = true;
        try {
            const res = await api.getEmployeesList();
            employees.value = res.employees || [];
        } catch (err) {
            console.error('Error loading employees:', err);
        } finally {
            isLoading.value = false;
        }
    }

    async function submitForm(): Promise<SubmitResult> {
        if (!validateForm()) return { success: false, validation: true };
        isSubmitting.value = true;
        try {
            const payload = {
                emp_id: selectedEmployee.value!.empid,
                request_type: requestType.value,
                startDate: selectedDate.value.startDate,
                endDate: selectedDate.value.endDate,
                remarks: reason.value,
                idleave: requestType.value === 'leave' ? 1 : null,
                idshift: requestType.value === 'leave' ? 1 : null,
            };
            const res = await api.submitFilingOnBehalf(payload);
            if (res.success) {
                resetFilingForm();
                await fetchRecentFilings();
                isSubmitting.value = false;
                return { success: true };
            }
        } catch (err) {
            console.error('Error submitting filing:', err);
        }
        isSubmitting.value = false;
        return { success: false };
    }

    async function cancelFiling(id: number): Promise<SubmitResult> {
        try {
            await new Promise<void>((r) => setTimeout(r, 300));
            const item = recentFilings.value.find((f) => f.id === id);
            if (item && item.status === 0) { item.status = 3; item.status_str = 'Cancelled'; }
            return { success: true };
        } catch (err) {
            console.error(err);
            return { success: false };
        }
    }

    return {
        isLoading, isSubmitting, isSmallSpinner,
        employees, selectedEmployee, searchQuery, recentFilings,
        requestType, reason, selectedDate, generatedEvents, showGeneratedData,
        shiftsOption, validationErrors,
        filteredEmployees, filingStats,
        fetchEmployeesList, fetchRecentFilings,
        resetFilingForm, generateSchedule, calculateHours, submitForm, cancelFiling,
    };
});
