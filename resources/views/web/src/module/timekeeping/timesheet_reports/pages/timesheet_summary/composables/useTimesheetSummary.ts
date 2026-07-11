import type { TimesheetSummaryItem, TimesheetSummaryFilters } from '../types/types.timesheet_summary';
import { onMounted, ref, watch, computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useTimesheetSummaryApi } from '../api/timesheet_summary.api';
import { useDebounce } from "@vueuse/core";


export function useTimesheetSummary() {
    const apiRequest = useTimesheetSummaryApi();
    const route = useRoute();
    const router = useRouter();

    const employees = ref<TimesheetSummaryItem[]>([]);
    const isLoading = ref<boolean>(false);
    const selectedCutoffPeriod = ref<TimesheetSummaryItem[]>([]);
    const period = ref<{
        id?: number | string;
        period_start: string;
        period_end: string;
        check_period_flag?: boolean;
        [key: string]: any;
    }>({
        period_start: "",
        period_end: "",
        check_period_flag: false
    });

    // Filter refs
    const searchQuery = ref("");
    const debouncedQuery = useDebounce(searchQuery, 300);
    const selectedDepartment = ref("");
    const selectedEmployeeType = ref("");

    // Pagination refs
    const currentPage = ref(1);
    const perPage = ref(10);

    // Watch filters and page limits to reset page to 1
    watch([searchQuery, selectedDepartment, selectedEmployeeType, perPage], () => {
        currentPage.value = 1;
    });

    async function fetchSummaries(params = {}) {
        isLoading.value = true;
        currentPage.value = 1;
        try {
            // Map period.value to the keys HandlePayPeriodQuery expects,
            // then spread any raw PeriodComponent params (prev/next/idperiod/period/reload) on top.
            const queryParams = {
                ...(period.value.period_start ? { from: period.value.period_start } : {}),
                ...(period.value.period_end ? { to: period.value.period_end } : {}),
                ...(period.value.id ? { idperiod: period.value.id } : {}),
                ...params
            };
            const res = await apiRequest.getProcessedSummaries(queryParams);
            // Timesheet Summary shows all Processed or Locked employees
            const roster = res.employees || [];
            employees.value = roster.filter((e: { processing_status: string; }) => e.processing_status === "Processed" || e.processing_status === "Locked");

            if (res.period) {
                period.value = res.period;
                const sdate = res.period.period_start;
                const edate = res.period.period_end;
                selectedCutoffPeriod.value = [
                    new Date(`${sdate}T00:00:00+08:00`),
                    new Date(`${edate}T00:00:00+08:00`)
                ];
                router.push({ query: { from: sdate, to: edate } });
            }
        } catch (err) {
            console.error("Failed to load processed summaries", err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        const queryParams: Record<string, any> = {};
        if (route.query.from && route.query.to) {
            period.value.period_start = route.query.from as string;
            period.value.period_end = route.query.to as string;
            queryParams.from = route.query.from;
            queryParams.to = route.query.to;

            const sdate = period.value.period_start;
            const edate = period.value.period_end;
            selectedCutoffPeriod.value = [
                new Date(`${sdate}T00:00:00+08:00`),
                new Date(`${edate}T00:00:00+08:00`)
            ];
        }
        fetchSummaries(queryParams);
    });

    watch(
        () => route.query,
        (newQuery) => {
            const routeFrom = newQuery.from as string || "";
            const routeTo = newQuery.to as string || "";
            if (routeFrom !== period.value.period_start || routeTo !== period.value.period_end) {
                period.value.period_start = routeFrom;
                period.value.period_end = routeTo;
                period.value.id = undefined;

                if (routeFrom && routeTo) {
                    selectedCutoffPeriod.value = [
                        new Date(`${routeFrom}T00:00:00+08:00`),
                        new Date(`${routeTo}T00:00:00+08:00`)
                    ];
                } else {
                    selectedCutoffPeriod.value = [];
                }

                fetchSummaries();
            }
        }
    );

    // Unique departments from list
    const uniqueDepartments = computed(() => {
        const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
        return Array.from(set).sort();
    });

    // Unique employee types from list
    const uniqueEmployeeTypes = computed(() => {
        const set = new Set(employees.value.map(emp => emp.employee_type).filter(Boolean));
        return Array.from(set).sort();
    });

    // Filter Logic
    const filteredEmployees = computed(() => {
        let result = employees.value;

        if (debouncedQuery.value) {
            const s = debouncedQuery.value.toLowerCase();
            result = result.filter(
                (emp) =>
                    emp.fullname.toLowerCase().includes(s) ||
                    emp.empid.toLowerCase().includes(s) ||
                    emp.position.toLowerCase().includes(s)
            );
        }

        if (selectedDepartment.value) {
            result = result.filter((emp) => emp.unit === selectedDepartment.value);
        }

        if (selectedEmployeeType.value) {
            result = result.filter((emp) => emp.employee_type === selectedEmployeeType.value);
        }

        return result;
    });

    // Pagination computations
    const paginatedEmployees = computed(() => {
        const start = (currentPage.value - 1) * perPage.value;
        const end = start + perPage.value;
        return filteredEmployees.value.slice(start, end);
    });

    const totalPages = computed(() => {
        return Math.ceil(filteredEmployees.value.length / perPage.value) || 1;
    });

    const paginationData = computed(() => {
        const total = filteredEmployees.value.length;
        const from = total ? (currentPage.value - 1) * perPage.value + 1 : 0;
        const to = Math.min(currentPage.value * perPage.value, total);
        return { from, to, total };
    });

    // Aggregated stats of the displayed summaries
    const stats = computed(() => {
        let totalHeadcount = filteredEmployees.value.length;
        let regHrs = 0;
        let workedHrs = 0;
        let otHrs = 0;
        let lateHrs = 0;
        let utHrs = 0;
        let leaves = 0;
        let absents = 0;

        filteredEmployees.value.forEach(emp => {
            regHrs += emp.reg_hrs || 0;
            workedHrs += emp.worked_hrs || 0;
            otHrs += emp.ot_hrs || 0;
            lateHrs += emp.late_hrs || 0;
            utHrs += emp.ut_hrs || 0;
            leaves += emp.leaves || 0;
            absents += emp.absents || 0;
        });

        return {
            totalHeadcount,
            regHrs: Math.round(regHrs * 100) / 100,
            workedHrs: Math.round(workedHrs * 100) / 100,
            otHrs: Math.round(otHrs * 100) / 100,
            lateHrs: Math.round(lateHrs * 100) / 100,
            utHrs: Math.round(utHrs * 100) / 100,
            leaves: Math.round(leaves * 100) / 100,
            absents: Math.round(absents * 100) / 100,
        };
    });

    /**
     * Deduplicated leave types across all employees in the current filtered set.
     * Used to build the dynamic leave columns in TimesheetSummaryTable.
     * Shape per item: { idleave, leave_alias, leave_type }
     */
    const leaveTypes = computed(() => {
        const seen = new Map();
        filteredEmployees.value.forEach(emp => {
            (emp.leave_breakdown || []).forEach((lb: { idleave: any; leave_alias: any; leave_type: any; }) => {
                const key = lb.idleave ?? lb.leave_alias;
                if (key && !seen.has(key)) {
                    seen.set(key, {
                        idleave:    lb.idleave,
                        leave_alias: lb.leave_alias,
                        leave_type:  lb.leave_type,
                    });
                }
            });
        });
        // Sort alphabetically by alias for stable column ordering
        return Array.from(seen.values()).sort((a, b) =>
            (a.leave_alias || '').localeCompare(b.leave_alias || '')
        );
    });

    function resetFilters() {
        searchQuery.value = "";
        selectedDepartment.value = "";
        selectedEmployeeType.value = "";
    }

    return {
        employees,
        isLoading,
        selectedCutoffPeriod,
        period,
        searchQuery,
        selectedDepartment,
        selectedEmployeeType,
        uniqueDepartments,
        uniqueEmployeeTypes,
        filteredEmployees,
        stats,
        leaveTypes,
        fetchSummaries,
        resetFilters,
        currentPage,
        perPage,
        paginatedEmployees,
        totalPages,
        paginationData
    };
}
