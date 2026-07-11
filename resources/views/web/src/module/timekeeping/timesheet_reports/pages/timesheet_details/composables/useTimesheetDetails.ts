import type { TimesheetDetailsItem, TimesheetDetailsFilters } from '../types/types.timesheet_details';
import { onMounted, ref, watch, computed } from "vue";
import { useRoute } from "vue-router";
import { useTimesheetDetailsApi } from '../api/timesheet_details.api';
import { useDebounce } from "@vueuse/core";

export function useTimesheetDetails() {
    
    const apiRequest = useTimesheetDetailsApi();

    const timesheet = ref({});
    const selectedCutoffPeriod = ref<TimesheetDetailsItem[]>([]);
    const isLoading = ref<boolean>(false);
    const route = useRoute();
    const employees = ref<TimesheetDetailsItem[]>([]);
    const selectedEmployee = ref<TimesheetDetailsItem | null>(null);
    const searchQuery = ref("");
    const debouncedQuery = useDebounce(searchQuery, 500);
    const countEmployees = ref(0);

    // Filter refs
    const selectedDepartment = ref("");
    const selectedStatus = ref("");
    const selectedEmployeeType = ref("");

    async function fetchEmployeesList() {
        await apiRequest.getEmployeesList().then((res) => {
            employees.value = res.employees;
            countEmployees.value = res.count;
        });
    }

    async function fetchTimesheetDetails(params = {}) {
        await apiRequest.getTimesheetDetails(params).then((res) => {
            timesheet.value = res;
            isLoading.value = false;
            selectedEmployee.value = timesheet.value.timesheets.employee;
            if (timesheet.value.period) {
                const sdate = timesheet.value.period.period_start;
                const edate = timesheet.value.period.period_end;

                selectedCutoffPeriod.value = [
                    new Date(`${sdate}T00:00:00+08:00`),
                    new Date(`${edate}T00:00:00+08:00`)
                ];
            }
        })
    }
    
    onMounted(() => {
        const routeParams = {
            empid: route.query.empid || null,
            from: route.query.from || null,
            to: route.query.to || null
        }

        fetchTimesheetDetails({ ...routeParams });
        fetchEmployeesList();
    });
    
    const filteredEmployees = ref<TimesheetDetailsItem[]>([]);

    const uniqueDepartments = computed(() => {
        const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
        return Array.from(set).sort();
    });

    const uniqueEmployeeTypes = computed(() => {
        const set = new Set(employees.value.map(emp => emp.employee_type).filter(Boolean));
        return Array.from(set).sort();
    });
    
    watch([employees, debouncedQuery, selectedDepartment, selectedStatus, selectedEmployeeType], ([emps, q, dept, stat, emptype]) => {
        let result = emps;

        if (q) {
            const s = q.toLowerCase();
            result = result.filter(
                (emp) =>
                    emp.fullname.toLowerCase().includes(s) ||
                    emp.empid.toLowerCase().includes(s) ||
                    emp.position.toLowerCase().includes(s)
            );
        }

        if (dept) {
            result = result.filter((emp) => emp.unit === dept);
        }

        if (stat) {
            const statVal = stat === "active" ? 1 : 0;
            result = result.filter((emp) => emp.status === statVal);
        }

        if (emptype) {
            result = result.filter((emp) => emp.employee_type === emptype);
        }

        filteredEmployees.value = result;
    }, { immediate: true });

    return {
        timesheet,
        selectedCutoffPeriod,
        fetchTimesheetDetails,
        isLoading,
        employees,
        fetchEmployeesList,
        selectedEmployee,
        searchQuery,
        filteredEmployees,
        countEmployees,
        selectedDepartment,
        selectedStatus,
        selectedEmployeeType,
        uniqueDepartments,
        uniqueEmployeeTypes
    };
}