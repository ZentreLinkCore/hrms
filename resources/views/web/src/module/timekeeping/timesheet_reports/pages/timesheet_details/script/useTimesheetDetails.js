import { onMounted, ref } from "vue";
import { useRoute } from "vue-router";

export function useTimesheetDetails() {

    const timesheet = ref({});
    const selectedCutoffPeriod = ref([]);
    const isLoading = ref(false);
    const route = useRoute();
    
    async function getTimesheetDetails(params = {}) {
        await http.get("api/timekeeping/timesheet_details", { params }).then((res) => {
            timesheet.value = res.data;
            isLoading.value = false;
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

    async function selectEmployee(routeParams, periodChange = {}) {
        getTimesheetDetails({ ...routeParams, ...periodChange });
    }
    
    onMounted(() => {
        const routeParams = {
            empid: route.query.empid || null,
            from: route.query.from || null,
            to: route.query.to || null
        }

        getTimesheetDetails({ ...routeParams });
    });

    return {
        timesheet,
        selectedCutoffPeriod,
        getTimesheetDetails,
        selectEmployee,
        isLoading
    };
}