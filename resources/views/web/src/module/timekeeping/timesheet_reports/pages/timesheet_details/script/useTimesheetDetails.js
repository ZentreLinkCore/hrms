import { onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import { useApiRequest } from "./useApiRequest";

export function useTimesheetDetails() {
    
    const apiRequest = useApiRequest();

    const timesheet = ref({});
    const selectedCutoffPeriod = ref([]);
    const isLoading = ref(false);
    const route = useRoute();
    const selectedEmployee = ref({});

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
    });

    return {
        timesheet,
        selectedCutoffPeriod,
        fetchTimesheetDetails,
        isLoading,
        selectedEmployee
    };
}