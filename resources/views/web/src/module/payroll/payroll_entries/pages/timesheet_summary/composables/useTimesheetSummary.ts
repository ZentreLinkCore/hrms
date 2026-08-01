import type { TimesheetSummaryItem } from '../types/types.timesheet_summary';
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
  const periodsList = ref<any[]>([]);
  const selectedCutoffPeriod = ref<Date[]>([]);
  const period = ref<{
    id?: number | string;
    period_start: string;
    period_end: string;
    check_period_flag?: boolean;
    [key: string]: any;
  }>({
    period_start: "",
    period_end: "",
    check_period_flag: true
  });

  // Filter refs
  const searchQuery = ref("");
  const debouncedQuery = useDebounce(searchQuery, 300);
  const selectedDepartment = ref("");
  const selectedEmployeeType = ref("");
  const selectedPayGroup = ref("");

  // Pagination refs
  const currentPage = ref(1);
  const perPage = ref(10);

  // Watch filters to reset page to 1
  watch([searchQuery, selectedDepartment, selectedEmployeeType, selectedPayGroup, perPage], () => {
    currentPage.value = 1;
  });

  async function fetchPeriods() {
    try {
      const res = await apiRequest.getPeriodsList();
      const rawPeriods = res.periods || [];

      // Filter only closed/processed timekeeping periods (tk_process_status === 1)
      const closedPeriods = rawPeriods.filter((p: any) => Number(p.tk_process_status) === 1);
      periodsList.value = closedPeriods.length > 0 ? closedPeriods : rawPeriods;

      // Automatically select and load the current/latest period on page open
      if (periodsList.value.length > 0) {
        let targetPeriod = periodsList.value[0];
        if (route.query.from && route.query.to) {
          const found = periodsList.value.find(
            (p: any) => p.period_start === route.query.from && p.period_end === route.query.to
          );
          if (found) targetPeriod = found;
        }

        period.value.id = targetPeriod.id;
        period.value.period_start = targetPeriod.period_start;
        period.value.period_end = targetPeriod.period_end;

        await fetchSummaries({
          idperiod: targetPeriod.id,
          from: targetPeriod.period_start,
          to: targetPeriod.period_end
        });
      } else {
        await fetchSummaries();
      }
    } catch (err) {
      console.error("Failed to fetch periods list", err);
      await fetchSummaries();
    }
  }

  async function fetchSummaries(params: Record<string, any> = {}) {
    isLoading.value = true;
    currentPage.value = 1;
    try {
      const queryParams: Record<string, any> = {
        ...params
      };

      if (!queryParams.from && !queryParams.to && !queryParams.idperiod) {
        if (period.value.period_start && period.value.period_end) {
          queryParams.from = period.value.period_start;
          queryParams.to = period.value.period_end;
        }
        if (period.value.id) {
          queryParams.idperiod = period.value.id;
        }
      }

      const res = await apiRequest.getProcessedSummaries(queryParams);
      const roster = res.employees || [];
      employees.value = roster.filter((e: { processing_status: string; }) =>
        e.processing_status === "Processed" || e.processing_status === "Locked"
      );

      if (res.period) {
        period.value = {
          ...res.period,
          check_period_flag: res.period.check_period_flag !== undefined ? Boolean(res.period.check_period_flag) : true
        };
        const sdate = res.period.period_start;
        const edate = res.period.period_end;
        selectedCutoffPeriod.value = [
          new Date(`${sdate}T00:00:00+08:00`),
          new Date(`${edate}T00:00:00+08:00`)
        ];
        router.push({ query: { ...route.query, from: sdate, to: edate } });
      }
    } catch (err) {
      console.error("Failed to load processed summaries", err);
    } finally {
      isLoading.value = false;
    }
  }

  const allPayGroups = ref<string[]>([]);

  async function fetchPayGroups() {
    try {
      const res = await apiRequest.getPayGroupsList();
      const list = res.paygroup?.data || res.paygroup || [];
      if (Array.isArray(list)) {
        allPayGroups.value = list.map((pg: any) => pg.group || pg.name || pg.code).filter(Boolean);
      }
    } catch (err) {
      console.error("Failed to fetch pay groups list", err);
    }
  }

  onMounted(() => {
    fetchPeriods();
    fetchPayGroups();
  });

  watch(
    () => route.query,
    (newQuery) => {
      const routeFrom = (newQuery.from as string) || "";
      const routeTo = (newQuery.to as string) || "";
      if (routeFrom && routeTo && (routeFrom !== period.value.period_start || routeTo !== period.value.period_end)) {
        period.value.period_start = routeFrom;
        period.value.period_end = routeTo;
        period.value.id = undefined;

        selectedCutoffPeriod.value = [
          new Date(`${routeFrom}T00:00:00+08:00`),
          new Date(`${routeTo}T00:00:00+08:00`)
        ];

        fetchSummaries();
      }
    }
  );

  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  const uniqueEmployeeTypes = computed(() => {
    const set = new Set(employees.value.map(emp => emp.employee_type).filter(Boolean));
    return Array.from(set).sort();
  });

  const uniquePayGroups = computed(() => {
    const set = new Set([
      ...allPayGroups.value,
      ...employees.value.map(emp => emp.paygroup).filter(Boolean)
    ]);
    return Array.from(set).sort();
  });

  const filteredEmployees = computed(() => {
    let result = employees.value;

    if (debouncedQuery.value) {
      const s = debouncedQuery.value.toLowerCase();
      result = result.filter(
        (emp) =>
          emp.fullname.toLowerCase().includes(s) ||
          emp.empid.toLowerCase().includes(s) ||
          (emp.position && emp.position.toLowerCase().includes(s))
      );
    }

    if (selectedDepartment.value) {
      result = result.filter((emp) => emp.unit === selectedDepartment.value);
    }

    if (selectedEmployeeType.value) {
      result = result.filter((emp) => emp.employee_type === selectedEmployeeType.value);
    }

    if (selectedPayGroup.value) {
      result = result.filter((emp) => emp.paygroup === selectedPayGroup.value);
    }

    return result;
  });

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

  const leaveTypes = computed(() => {
    const seen = new Map();
    filteredEmployees.value.forEach(emp => {
      (emp.leave_breakdown || []).forEach((lb: { idleave: any; leave_alias: any; leave_type: any; }) => {
        const key = lb.idleave ?? lb.leave_alias;
        if (key && !seen.has(key)) {
          seen.set(key, {
            idleave: lb.idleave,
            leave_alias: lb.leave_alias,
            leave_type: lb.leave_type,
          });
        }
      });
    });
    return Array.from(seen.values()).sort((a, b) =>
      (a.leave_alias || '').localeCompare(b.leave_alias || '')
    );
  });

  function resetFilters() {
    searchQuery.value = "";
    selectedDepartment.value = "";
    selectedEmployeeType.value = "";
    selectedPayGroup.value = "";
  }

  return {
    employees,
    isLoading,
    periodsList,
    selectedCutoffPeriod,
    period,
    searchQuery,
    selectedDepartment,
    selectedEmployeeType,
    selectedPayGroup,
    uniqueDepartments,
    uniqueEmployeeTypes,
    uniquePayGroups,
    filteredEmployees,
    stats,
    leaveTypes,
    fetchPeriods,
    fetchSummaries,
    resetFilters,
    currentPage,
    perPage,
    paginatedEmployees,
    totalPages,
    paginationData
  };
}
