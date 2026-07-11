import { defineStore } from 'pinia';
import { ref, computed, watch } from 'vue';
import { useMyTeamApi } from '../api/myteam.api';
import { useDebounce } from '@vueuse/core';
import type { EmployeeListItem, TimesheetResponse } from '../types/types.myteam';

export const useMyTeamTimesheetStore = defineStore('managerMyTeamTimesheet', () => {
    const api = useMyTeamApi();

    // State
    const isLoading = ref(false);
    const timesheet = ref<TimesheetResponse>({});
    const selectedCutoffPeriod = ref<Date[]>([]);
    const employees = ref<EmployeeListItem[]>([]);
    const selectedEmployee = ref<EmployeeListItem | null>(null);
    const countEmployees = ref(0);
    const filteredEmployees = ref<EmployeeListItem[]>([]);

    // Filter State
    const searchQuery = ref('');
    const debouncedQuery = useDebounce(searchQuery, 400);
    const selectedDepartment = ref('');
    const selectedStatus = ref('');
    const selectedEmployeeType = ref('');

    // Computed
    const uniqueDepartments = computed<string[]>(() => {
        const set = new Set(employees.value.map((emp) => emp.unit).filter(Boolean));
        return Array.from(set).sort();
    });

    const uniqueEmployeeTypes = computed<string[]>(() => {
        const set = new Set(employees.value.map((emp) => emp.employee_type).filter(Boolean));
        return Array.from(set).sort();
    });

    // Watchers — apply filters reactively
    watch(
        [employees, debouncedQuery, selectedDepartment, selectedStatus, selectedEmployeeType],
        ([emps, q, dept, stat, emptype]) => {
            let result = emps as EmployeeListItem[];
            if (q) {
                const s = (q as string).toLowerCase();
                result = result.filter(
                    (emp) =>
                        emp.fullname.toLowerCase().includes(s) ||
                        emp.empid.toLowerCase().includes(s) ||
                        emp.position.toLowerCase().includes(s)
                );
            }
            if (dept) result = result.filter((emp) => emp.unit === dept);
            if (stat) {
                const statVal = stat === 'active' ? 1 : 0;
                result = result.filter((emp) => emp.status === statVal);
            }
            if (emptype) result = result.filter((emp) => emp.employee_type === emptype);
            filteredEmployees.value = result;
        },
        { immediate: true }
    );

    // Actions
    async function fetchEmployeesList(): Promise<void> {
        try {
            const res = await api.getEmployeesList();
            employees.value = res.employees;
            countEmployees.value = res.count;
        } catch (err) {
            console.error('Error fetching employees:', err);
        }
    }

    async function fetchTimesheetDetails(params: Record<string, unknown> = {}): Promise<void> {
        isLoading.value = true;
        try {
            const res = await api.getTimesheetDetails(params);
            timesheet.value = res;
            if (res.timesheets) {
                selectedEmployee.value = res.timesheets.employee as EmployeeListItem;
            }
            if (res.period) {
                selectedCutoffPeriod.value = [
                    new Date(`${res.period.period_start}T00:00:00+08:00`),
                    new Date(`${res.period.period_end}T00:00:00+08:00`),
                ];
            }
        } catch (err) {
            console.error('Error fetching timesheet details:', err);
        } finally {
            isLoading.value = false;
        }
    }

    return {
        isLoading, timesheet, selectedCutoffPeriod,
        employees, selectedEmployee, countEmployees, filteredEmployees,
        searchQuery, selectedDepartment, selectedStatus, selectedEmployeeType,
        uniqueDepartments, uniqueEmployeeTypes,
        fetchEmployeesList, fetchTimesheetDetails,
    };
});
