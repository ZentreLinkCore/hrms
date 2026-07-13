import type { OvertimeItem, OvertimeFilters } from '../types/types.overtime';
import { onMounted, ref, watch, computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useOvertimeApi } from '../api/overtime.api';
import { useDebounce } from "@vueuse/core";

export function useOvertime() {
    const apiRequest = useOvertimeApi();
    const route = useRoute();
    const router = useRouter();

    const employees = ref<OvertimeItem[]>([]);
    const isLoading = ref<boolean>(false);
    const selectedCutoffPeriod = ref<OvertimeItem[]>([]);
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
    const onlyOvertime = ref<boolean>(false);

    // Pagination refs
    const currentPage = ref(1);
    const perPage = ref(10);

    // Watch filters and page limits to reset page to 1
    watch([searchQuery, selectedDepartment, selectedEmployeeType, onlyOvertime, perPage], () => {
        currentPage.value = 1;
    });

    async function fetchSummaries(params = {}) {
        isLoading.value = true;
        currentPage.value = 1;
        try {
            // Map period.value to the keys HandlePayPeriodQuery expects
            const queryParams = {
                from: period.value.period_start,
                to: period.value.period_end,
                ...(period.value.id ? { idperiod: period.value.id } : {}),
                ...params
            };
            const res = await apiRequest.getProcessedSummaries(queryParams);
            // Backend already filters to employees with ot_hrs > 0; no extra filter needed
            employees.value = res.employees || [];
            
            if (res.period) {
                period.value = res.period;
                const sdate = res.period.period_start;
                const edate = res.period.period_end;
                selectedCutoffPeriod.value = [
                    new Date(`${sdate}T00:00:00+08:00`),
                    new Date(`${edate}T00:00:00+08:00`)
                ];

                router.push({
                    query: {
                        from: sdate,
                        to: edate
                    }
                });
            }
        } catch (err) {
            console.error("Failed to load processed summaries for overtime", err);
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

    // Unique departments
    const uniqueDepartments = computed(() => {
        const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
        return Array.from(set).sort();
    });

    // Unique employee types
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

        if (onlyOvertime.value) {
            result = result.filter((emp) => (emp.ot_hrs || 0) > 0);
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
        let otEarners = 0;
        let totalOtHrs = 0;
        let regOtHrs = 0;
        let specialOtHrs = 0;

        filteredEmployees.value.forEach(emp => {
            if ((emp.ot_hrs || 0) > 0) {
                otEarners += 1;
            }
            totalOtHrs += emp.ot_hrs || 0;
            regOtHrs += emp.ot_reg || 0;
            
            const otherOt = (emp.ot_rd || 0) + 
                            (emp.ot_sh || 0) + 
                            (emp.ot_shrd || 0) + 
                            (emp.ot_lh || 0) + 
                            (emp.ot_lhrd || 0) + 
                            (emp.ot_lsh || 0) + 
                            (emp.ot_lshrd || 0);
            specialOtHrs += otherOt;
        });

        return {
            totalHeadcount,
            otEarners,
            totalOtHrs: Math.round(totalOtHrs * 100) / 100,
            regOtHrs: Math.round(regOtHrs * 100) / 100,
            specialOtHrs: Math.round(specialOtHrs * 100) / 100
        };
    });

    function resetFilters() {
        searchQuery.value = "";
        selectedDepartment.value = "";
        selectedEmployeeType.value = "";
        onlyOvertime.value = false;
    }

    return {
        employees,
        isLoading,
        selectedCutoffPeriod,
        period,
        searchQuery,
        selectedDepartment,
        selectedEmployeeType,
        onlyOvertime,
        uniqueDepartments,
        uniqueEmployeeTypes,
        filteredEmployees,
        stats,
        fetchSummaries,
        resetFilters,
        currentPage,
        perPage,
        paginatedEmployees,
        totalPages,
        paginationData
    };
}
