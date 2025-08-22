import { onMounted, ref } from "vue";

export function useTimesheetDetails() {

    const timeSheet = ref({});
    const selectedCutoffPeriod = ref([]);
    
    async function getTimesheetDetails(params = {}) {
        await http.get("api/timekeeping/timesheet_details", { params }).then((res) => {
            timeSheet.value = res.data;

            if (timeSheet.value.period) {
                const sdate = timeSheet.value.period.period_start;
                const edate = timeSheet.value.period.period_end;

                selectedCutoffPeriod.value = [
                    new Date(`${sdate}T00:00:00+08:00`),
                    new Date(`${edate}T00:00:00+08:00`)
                ];
            }
        })
    }
    
    onMounted(() => {
        getTimesheetDetails();
    });

    return {
        timeSheet,
        selectedCutoffPeriod,
        getTimesheetDetails
    };
}