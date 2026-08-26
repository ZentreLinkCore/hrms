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
    LeaveCreditItem,
} from '../types/types.myteam';

interface ValidationErrors {
    employee?: string;
    dateRange?: string;
    preview?: string;
    remarks?: string;
    leaveType?: string;
    [key: string]: string | undefined;
}

export const useMyTeamFilingStore = defineStore('managerMyTeamFiling', () => {
    const api = useMyTeamApi();

    // State
    const isLoading = ref(false);
    const isSubmitting = ref(false);
    const isSmallSpinner = ref(false);
    const isGenerating = ref(false);
    const isLoadingLeaveCredits = ref(false);

    const departmentsList = ref<{ id: number; name: string }[]>([]);
    const employees = ref<EmployeeListItem[]>([]);
    const selectedEmployee = ref<EmployeeListItem | null>(null);
    const searchQuery = ref('');
    const recentFilings = ref<FilingRecord[]>([]);

    const requestType = ref('cs');
    const reason = ref('');
    const selectedDate = ref<DateRange>({ startDate: null, endDate: null });
    const generatedEvents = ref<any>([]);
    const showGeneratedData = ref(false);
    const validationErrors = ref<ValidationErrors>({});

    const shiftsOption = ref<ShiftOption[]>([]);
    const employeeLeavesCredits = ref<LeaveCreditItem[]>([]);
    const selectedLeaveCredit = ref<LeaveCreditItem | null>(null);
    const selectedFile = ref<File | null>(null);

    const obtDestinationType = ref('Meeting');
    const obtDestinationLocation = ref('');

    // Computed
    const filteredEmployees = computed<EmployeeListItem[]>(() => {
        const q = searchQuery.value.trim().toLowerCase();
        if (!q) return employees.value;
        return employees.value.filter(
            (e) =>
                (e.fullname && e.fullname.toLowerCase().includes(q)) ||
                (e.empid && e.empid.toLowerCase().includes(q)) ||
                (e.unit && e.unit.toLowerCase().includes(q))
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
    function clearValidation(): void {
        validationErrors.value = {};
    }

    function validateForm(): boolean {
        const errors: ValidationErrors = {};
        if (!selectedEmployee.value) {
            errors.employee = 'Please select a team member.';
        }
        if (requestType.value === 'leave' && !selectedLeaveCredit.value) {
            errors.leaveType = 'Please select a leave type from available credits.';
        }
        if (!selectedDate.value.startDate || !selectedDate.value.endDate) {
            errors.dateRange = 'Please select a valid date range.';
        }
        if (!showGeneratedData.value) {
            errors.preview = 'Generate the schedule preview before submitting.';
        }
        if (!reason.value.trim()) {
            errors.remarks = 'Remarks are required.';
        }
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
        selectedLeaveCredit.value = null;
        selectedFile.value = null;
        obtDestinationType.value = 'Meeting';
        obtDestinationLocation.value = '';
        clearValidation();
    }

    async function fetchEmployeeLeavesCredit(empid?: string): Promise<void> {
        const targetId = empid || selectedEmployee.value?.empid || (selectedEmployee.value?.id ? String(selectedEmployee.value.id) : null);
        if (!targetId) return;

        isLoadingLeaveCredits.value = true;
        try {
            const res = await api.getLeavesCredit({ empid: targetId });
            employeeLeavesCredits.value = (res.data as LeaveCreditItem[]) || [];
        } catch (err) {
            console.error('Error loading employee leaves credit:', err);
            employeeLeavesCredits.value = [];
        } finally {
            isLoadingLeaveCredits.value = false;
        }
    }

    async function generateSchedule(): Promise<void> {
        clearValidation();
        if (!selectedEmployee.value) {
            validationErrors.value.employee = 'Please select a team member.';
            return;
        }
        if (!selectedDate.value.startDate || !selectedDate.value.endDate) {
            validationErrors.value.dateRange = 'Please select a valid date range.';
            return;
        }

        isGenerating.value = true;
        isSmallSpinner.value = true;

        try {
            const res = await api.generateSchedule({
                type: requestType.value,
                date: {
                    startDate: selectedDate.value.startDate,
                    endDate: selectedDate.value.endDate,
                },
                idacct: selectedEmployee.value.id,
                empid: selectedEmployee.value.empid,
            });

            generatedEvents.value = res.generated_events || [];

            if (res.shifts && Array.isArray(res.shifts)) {
                shiftsOption.value = res.shifts;
            }

            // Post-process specific types
            if (requestType.value === 'obt' && Array.isArray(generatedEvents.value)) {
                generatedEvents.value.forEach((o: any) => {
                    o.period = o.period || 1;
                    o.origstime = o.origstime || o.stime;
                    o.origftime = o.origftime || o.ftime;
                    o.origreghrs = o.origreghrs || o.reghrs;
                });
            } else if (requestType.value === 'leave' && Array.isArray(generatedEvents.value)) {
                generatedEvents.value.forEach((l: any) => {
                    l.period = l.period || 1;
                    l.origstime = l.origstime || l.stime;
                    l.origftime = l.origftime || l.ftime;
                    l.origreghrs = l.origreghrs || l.reghrs;
                    l.origdays = l.origdays || l.days || 1;
                    l.idleave = selectedLeaveCredit.value?.idleave || 1;
                });
            }

            showGeneratedData.value = true;
        } catch (err: any) {
            console.error('Error generating schedule:', err);
            validationErrors.value.preview = err?.response?.data?.message || 'Failed to generate schedule for selected dates.';
        } finally {
            isGenerating.value = false;
            isSmallSpinner.value = false;
        }
    }

    function calculateHours(breakDuration: number, timein?: string, timeout?: string): string {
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

    async function fetchDepartments(): Promise<void> {
        try {
            const res = await api.getDepartments();
            departmentsList.value = res.departments || [];
        } catch (err) {
            console.error('Error loading departments:', err);
            departmentsList.value = [];
        }
    }

    async function fetchRecentFilings(params: Record<string, unknown> = {}): Promise<void> {
        isLoading.value = true;
        try {
            const res = await api.getRecentFilings(params);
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
            let shapedItems = generatedEvents.value;

            if (requestType.value === 'aa' && Array.isArray(shapedItems)) {
                shapedItems.forEach((aa: any) => {
                    aa.hrs = calculateHours(aa.break || 0, aa.timein, aa.timeout);
                });
            } else if (requestType.value === 'leave' && Array.isArray(shapedItems)) {
                shapedItems.forEach((l: any) => {
                    l.idleave = selectedLeaveCredit.value?.idleave || 1;
                });
            }

            const additionalPayload: Record<string, any> = {
                type: requestType.value,
                remarks: reason.value,
            };

            if (requestType.value === 'obt') {
                additionalPayload.obt_type = obtDestinationType.value;
                additionalPayload.location = obtDestinationLocation.value;
            } else if (requestType.value === 'leave') {
                additionalPayload.idleave = selectedLeaveCredit.value?.idleave || 1;
                additionalPayload.leavetype = selectedLeaveCredit.value?.leavetype;
            }

            const payload = {
                emp_id: selectedEmployee.value!.empid,
                idacct: selectedEmployee.value!.id,
                request_type: requestType.value,
                data: shapedItems,
                items: shapedItems,
                additional: additionalPayload,
                startDate: selectedDate.value.startDate,
                endDate: selectedDate.value.endDate,
                remarks: reason.value,
                file: selectedFile.value,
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
        } finally {
            isSubmitting.value = false;
        }
        return { success: false };
    }

    async function cancelFiling(id: number, type?: string): Promise<SubmitResult> {
        try {
            const item = recentFilings.value.find((f) => f.id === id);
            const appType = type || item?.request_type || 'cs';
            const res = await api.cancelFiling({ id, type: appType });
            if (res.success) {
                await fetchRecentFilings();
                return { success: true };
            }
        } catch (err) {
            console.error('Error cancelling filing:', err);
        }
        return { success: false };
    }

    return {
        isLoading, isSubmitting, isSmallSpinner, isGenerating, isLoadingLeaveCredits,
        departmentsList, employees, selectedEmployee, searchQuery, recentFilings,
        requestType, reason, selectedDate, generatedEvents, showGeneratedData,
        shiftsOption, employeeLeavesCredits, selectedLeaveCredit, selectedFile,
        obtDestinationType, obtDestinationLocation, validationErrors,
        filteredEmployees, filingStats,
        fetchDepartments, fetchEmployeesList, fetchRecentFilings, fetchEmployeeLeavesCredit,
        resetFilingForm, generateSchedule, calculateHours, submitForm, cancelFiling,
    };
});
