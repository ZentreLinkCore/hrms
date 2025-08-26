import { onMounted, ref } from "vue";

export function useTimesheetDetails() {

    const timesheet = ref({});
    const selectedCutoffPeriod = ref([]);
    const isLoading = ref(false);
    
    async function getTimesheetDetails(params = {}) {
        isLoading.value = true;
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

    async function selectEmployee(id, periodChange = {}) {
        getTimesheetDetails({ idacct: id, ...periodChange });
    }
    
    onMounted(() => {
        getTimesheetDetails();
    });

    return {
        timesheet,
        selectedCutoffPeriod,
        getTimesheetDetails,
        selectEmployee,
        isLoading
    };
}