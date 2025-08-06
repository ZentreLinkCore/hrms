import { onMounted, ref } from "vue";

export function useTimesheetDetails() {

    const timesheetPeriod = ref({});
    const selectedCutoffPeriod = ref([]);

    async function getTimesheetDetails(params = {}) {
        await axios.get("api/timekeeping/timesheet_details", { params }).then((res) => {
            timesheetPeriod.value = res.data;
            
            const sdate = timesheetPeriod.value.period.period_start;
            const edate = timesheetPeriod.value.period.period_end;

            selectedCutoffPeriod.value = [
                new Date(`${sdate}T00:00:00+08:00`),
                new Date(`${edate}T00:00:00+08:00`)
            ];
        })
    }
    
    onMounted(() => {
        getTimesheetDetails();
    });

    return {
        timesheetPeriod,
        selectedCutoffPeriod,
        getTimesheetDetails
    };
}