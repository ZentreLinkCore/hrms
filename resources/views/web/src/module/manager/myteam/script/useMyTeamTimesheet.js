import { onMounted, ref, watch, computed } from "vue";
import { useRoute } from "vue-router";
import { useApiRequest } from "./useApiRequest";
import { useDebounce } from "@vueuse/core";

export function useMyTeamTimesheet() {
  const apiRequest = useApiRequest();

  // Reactive States
  const timesheet = ref({});
  const selectedCutoffPeriod = ref([]);
  const isLoading = ref(false);
  const route = useRoute();
  const employees = ref([]);
  const selectedEmployee = ref(null);
  const searchQuery = ref("");
  const debouncedQuery = useDebounce(searchQuery, 400);
  const countEmployees = ref(0);

  // Filter refs
  const selectedDepartment = ref("");
  const selectedStatus = ref("");
  const selectedEmployeeType = ref("");

  async function fetchEmployeesList() {
    try {
      const res = await apiRequest.getEmployeesList();
      employees.value = res.employees;
      countEmployees.value = res.count;
    } catch (err) {
      console.error("Error fetching employees:", err);
    }
  }

  async function fetchTimesheetDetails(params = {}) {
    isLoading.value = true;
    try {
      const res = await apiRequest.getTimesheetDetails(params);
      timesheet.value = res;
      if (res.timesheets) {
        selectedEmployee.value = res.timesheets.employee;
      }
      if (res.period) {
        const sdate = res.period.period_start;
        const edate = res.period.period_end;

        selectedCutoffPeriod.value = [
          new Date(`${sdate}T00:00:00+08:00`),
          new Date(`${edate}T00:00:00+08:00`)
        ];
      }
    } catch (err) {
      console.error("Error fetching timesheet details:", err);
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(async () => {
    await fetchEmployeesList();
    
    // Set initial load parameters
    const routeParams = {
      empid: route.query.empid || (employees.value[0]?.empid || null),
      from: route.query.from || "2026-06-01",
      to: route.query.to || "2026-06-15"
    };

    if (routeParams.empid) {
      fetchTimesheetDetails({ ...routeParams });
    }
  });

  const filteredEmployees = ref([]);

  const uniqueDepartments = computed(() => {
    const set = new Set(employees.value.map(emp => emp.unit).filter(Boolean));
    return Array.from(set).sort();
  });

  const uniqueEmployeeTypes = computed(() => {
    const set = new Set(employees.value.map(emp => emp.employee_type).filter(Boolean));
    return Array.from(set).sort();
  });

  // Dynamic filter lists logic
  watch(
    [employees, debouncedQuery, selectedDepartment, selectedStatus, selectedEmployeeType],
    ([emps, q, dept, stat, emptype]) => {
      let result = emps;

      if (q) {
        const s = q.toLowerCase();
        result = result.filter(
          emp =>
            emp.fullname.toLowerCase().includes(s) ||
            emp.empid.toLowerCase().includes(s) ||
            emp.position.toLowerCase().includes(s)
        );
      }

      if (dept) {
        result = result.filter(emp => emp.unit === dept);
      }

      if (stat) {
        const statVal = stat === "active" ? 1 : 0;
        result = result.filter(emp => emp.status === statVal);
      }

      if (emptype) {
        result = result.filter(emp => emp.employee_type === emptype);
      }

      filteredEmployees.value = result;
    },
    { immediate: true }
  );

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
