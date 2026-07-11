import { ref, reactive, computed, inject, onMounted, watch } from 'vue';
import { format, parse, parseISO } from 'date-fns';
import { useTimesheetDetailsApi } from '../api/timesheet_details.api';
import { STATUS_CONFIG } from '@/src/utils/constants';
import type { TimesheetParams, EmployeeApplication, TimesheetRecord } from '../types/types.timesheet_details';

export function useEmployeeTimesheet() {
    // Get the current user
    const user = inject<any>('user');
    
    // API request composable
    const apiRequest = useTimesheetDetailsApi();
    
    // State
    const isLoading = ref(false);
    const timesheet = ref<any>({});
    const period = ref<{ period_start: string; period_end: string } | null>(null);
    const selectedCutoffPeriod = ref<Date[]>([]);
    
    // Summary data (aligned with TimesheetDetailsTable tfoot)
    const summary = reactive({
        shiftHours: '-',
        actualHours: '-',
        excess: '-',
        late: '-',
        undertime: '-',
        nightPremium: '-',
        nightPremiumOT: '-',
        overtime: '-',
        absent: '-'
    });
    
    // Timesheet records
    const timesheetRecords = ref<TimesheetRecord[]>([]);
    
    // Applications data
    const applications = ref<EmployeeApplication[]>([]);
    
    // Computed: Current period display string
    const currentPeriod = computed(() => {
        if (period.value?.period_start && period.value?.period_end) {
            const start = parseISO(period.value.period_start);
            const end = parseISO(period.value.period_end);
            return `${format(start, 'MMM d')} - ${format(end, 'MMM d, yyyy')}`;
        }
        return 'Loading...';
    });
    
    // Fetch timesheet details from backend
    async function fetchTimesheetDetails(params: TimesheetParams = {}) {
        isLoading.value = true;
        try {
            // Use the logged-in user's empid if not provided
            const empid = params.empid || user?.value?.empid || user?.empid;
            
            const response = await apiRequest.getTimesheetDetails({
                empid: empid,
                from: params.from || null,
                to: params.to || null,
                portal: 'emp'
            });
            
            const data = response;
            timesheet.value = data;
            period.value = data.period;
            
            // Set selected cutoff period
            if (data.period) {
                const sdate = data.period.period_start;
                const edate = data.period.period_end;
                selectedCutoffPeriod.value = [
                    new Date(`${sdate}T00:00:00+08:00`),
                    new Date(`${edate}T00:00:00+08:00`)
                ];
            }
            
            // Map timesheet records to mobile format
            if (data.timesheets?.timesheet_records) {
                timesheetRecords.value = data.timesheets.timesheet_records.map((record: any) => mapTimesheetRecord(record));
            }
            
            // Update summary from grandtotal
            if (data.timesheets?.grandtotal) {
                updateSummary(data.timesheets.grandtotal);
            }
            
            // Extract applications from records
            extractApplications(data.timesheets?.timesheet_records || []);
            
        } catch (error) {
            console.error('Error fetching timesheet details:', error);
        } finally {
            isLoading.value = false;
        }
    }
    
    // Map a single timesheet record to mobile format
    function mapTimesheetRecord(record: { date: string; dayname: any; daynum: any; monthstr: any; status: any; shift: any; whrs: { hrs: any; }; timein: any; timeout: any; acthrs: { hrs: any; }; excess: { hrs: any; }; late: { hrs: any; }; ut: { hrs: any; }; np: { hrs: any; }; npot: { hrs: any; }; ot: { hrs: any; }; absent: any; application: any; }) {
        const dateObj = record.date ? parseISO(record.date) : new Date();
        
        return {
            date: record.date,
            dayName: record.dayname || format(dateObj, 'EEE'),
            dayNum: record.daynum || format(dateObj, 'd'),
            monthStr: record.monthstr || format(dateObj, 'MMM'),
            status: record.status,
            shift: record.shift,
            shiftHours: record.whrs?.hrs || '-',
            timeIn: record.timein || null,
            timeOut: record.timeout || null,
            actualHours: record.acthrs?.hrs || '-',
            excess: record.excess?.hrs || '-',
            late: record.late?.hrs || '-',
            undertime: record.ut?.hrs || '-',
            nightPremium: record.np?.hrs || '-',
            nightPremiumOT: record.npot?.hrs || '-',
            overtime: record.ot?.hrs || '-',
            absent: record.absent || '-',
            application: record.application || {}
        };
    }
    
    // Update summary from backend grandtotal
    function updateSummary(grandtotal: { reghrs: string; acthrs: string; excess: string; late: string; ut: string; np: string; npot: string; ot: string; absent: string; }) {
        summary.shiftHours = grandtotal.reghrs || '-';
        summary.actualHours = grandtotal.acthrs || '-';
        summary.excess = grandtotal.excess || '-';
        summary.late = grandtotal.late || '-';
        summary.undertime = grandtotal.ut || '-';
        summary.nightPremium = grandtotal.np || '-';
        summary.nightPremiumOT = grandtotal.npot || '-';
        summary.overtime = grandtotal.ot || '-';
        summary.absent = grandtotal.absent || '-';
    }
    
    // Extract applications from timesheet records
    function extractApplications(records: any[]) {
        const apps: EmployeeApplication[] = [];
        
        records.forEach((record: { application: any; }) => {
            const app = record.application;
            if (!app) return;
            
            // Leave application
            if (app.leave) {
                apps.push({
                    id: `leave-${app.leave.date}`,
                    type: 'leave',
                    typeName: app.leave.type || 'Leave',
                    date: formatAppDate(app.leave.date),
                    info: app.leave.hrs === '8' ? '1 Day - Paid' : 'Half Day',
                    status: app.leave.status,
                    statusStr: app.leave.statusStr,
                    statusClass: STATUS_CONFIG[app.leave.status]['class']
                });
            }
            
            // Change Shift application
            if (app.cs) {
                apps.push({
                    id: `cs-${app.cs.date}`,
                    type: 'cs',
                    typeName: 'Change Shift',
                    date: formatAppDate(app.cs.date),
                    info: app.cs.newshift_str || '-',
                    status: app.cs.status,
                    statusStr: app.cs.statusStr,
                    statusClass: STATUS_CONFIG[app.cs.status]['class']
                });
            }
            
            // Attendance Adjustment application
            if (app.aa) {
                const stime = app.aa.stime ? formatTime(app.aa.stime) : '-';
                const etime = app.aa.etime ? formatTime(app.aa.etime) : '-';
                apps.push({
                    id: `aa-${app.aa.date}`,
                    type: 'aa',
                    typeName: 'Attendance Adjustment',
                    date: formatAppDate(app.aa.date),
                    info: `${stime} - ${etime}`,
                    status: app.aa.status,
                    statusStr: app.aa.statusStr,
                    statusClass: STATUS_CONFIG[app.aa.status]['class']
                });
            }
            
            // Overtime application
            if (app.ot) {
                apps.push({
                    id: `ot-${app.ot.date}`,
                    type: 'ot',
                    typeName: 'Overtime',
                    date: formatAppDate(app.ot.date),
                    info: `${app.ot.planhrs || '-'} hrs`,
                    status: app.ot.status,
                    statusStr: app.ot.statusStr,
                    statusClass: STATUS_CONFIG[app.ot.status]['class']
                });
            }
            
            // Official Business Trip application
            if (app.obt) {
                apps.push({
                    id: `obt-${app.obt.date}`,
                    type: 'obt',
                    typeName: 'Official Business Trip',
                    date: formatAppDate(app.obt.date),
                    info: app.obt.obt_type || '-',
                    status: app.obt.status,
                    statusStr: app.obt.statusStr,
                    statusClass: STATUS_CONFIG[app.obt.status]['class']
                });
            }
        });
        
        applications.value = apps;
    }
    
    // Helper: Format date for application display
    function formatAppDate(dateStr: string) {
        if (!dateStr) return '-';
        try {
            const date = parseISO(dateStr);
            return format(date, 'MMM d, yyyy');
        } catch {
            return dateStr;
        }
    }
    
    // Helper: Format time from HH:mm:ss to hh:mm a
    function formatTime(timeStr: string) {
        if (!timeStr) return '-';
        try {
            const time = parse(timeStr, 'HH:mm:ss', new Date());
            return format(time, 'hh:mm a');
        } catch {
            return timeStr;
        }
    }
    
    // Change period
    async function changePeriod(params: TimesheetParams) {
        await fetchTimesheetDetails({
            from: params.from,
            to: params.to
        });
    }
    
    // Initialize on mount
    onMounted(() => {
        fetchTimesheetDetails();
    });
    
    return {
        // State
        isLoading,
        timesheet,
        period,
        selectedCutoffPeriod,
        currentPeriod,
        summary,
        timesheetRecords,
        applications,
        
        // Methods
        fetchTimesheetDetails,
        changePeriod
    };
}
