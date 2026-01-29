import { ref, reactive, computed, inject, onMounted, watch } from 'vue';
import { format, parse, parseISO } from 'date-fns';
import { useApiRequest } from './useApiRequest';

export function useEmployeeTimesheet() {
    // Get the current user
    const user = inject('user');
    
    // API request composable
    const apiRequest = useApiRequest();
    
    // State
    const isLoading = ref(false);
    const timesheet = ref({});
    const period = ref(null);
    const selectedCutoffPeriod = ref([]);
    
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
    const timesheetRecords = ref([]);
    
    // Applications data
    const applications = ref([]);
    
    // Computed: Current period display string
    const currentPeriod = computed(() => {
        if (period.value?.period_start && period.value?.period_end) {
            const start = parseISO(period.value.period_start);
            const end = parseISO(period.value.period_end);
            return `${format(start, 'MMM d')} - ${format(end, 'MMM d, yyyy')}`;
        }
        return 'Select Period';
    });
    
    // Fetch timesheet details from backend
    async function fetchTimesheetDetails(params = {}) {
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
                timesheetRecords.value = data.timesheets.timesheet_records.map(record => mapTimesheetRecord(record));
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
    function mapTimesheetRecord(record) {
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
    function updateSummary(grandtotal) {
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
    function extractApplications(records) {
        const apps = [];
        
        records.forEach(record => {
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
                    statusStr: app.leave.statusStr || getStatusString(app.leave.status),
                    statusClass: getStatusClass(app.leave.status)
                });
            }
            
            // Change Shift application
            if (app.cs) {
                apps.push({
                    id: `cs-${app.cs.date}`,
                    type: 'changeshift',
                    typeName: 'Change Shift',
                    date: formatAppDate(app.cs.date),
                    info: app.cs.newshift_str || '-',
                    status: app.cs.status,
                    statusStr: app.cs.statusStr || getStatusString(app.cs.status),
                    statusClass: getStatusClass(app.cs.status)
                });
            }
            
            // Attendance Adjustment application
            if (app.aa) {
                const stime = app.aa.stime ? formatTime(app.aa.stime) : '-';
                const etime = app.aa.etime ? formatTime(app.aa.etime) : '-';
                apps.push({
                    id: `aa-${app.aa.date}`,
                    type: 'adjustment',
                    typeName: 'Attendance Adjustment',
                    date: formatAppDate(app.aa.date),
                    info: `${stime} - ${etime}`,
                    status: app.aa.status,
                    statusStr: app.aa.statusStr || getStatusString(app.aa.status),
                    statusClass: getStatusClass(app.aa.status)
                });
            }
            
            // Overtime application
            if (app.ot) {
                apps.push({
                    id: `ot-${app.ot.date}`,
                    type: 'overtime',
                    typeName: 'Overtime',
                    date: formatAppDate(app.ot.date),
                    info: `${app.ot.planhrs || '-'} hrs`,
                    status: app.ot.status,
                    statusStr: app.ot.statusStr || getStatusString(app.ot.status),
                    statusClass: getStatusClass(app.ot.status)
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
                    statusStr: app.obt.statusStr || getStatusString(app.obt.status),
                    statusClass: getStatusClass(app.obt.status)
                });
            }
        });
        
        applications.value = apps;
    }
    
    // Helper: Format date for application display
    function formatAppDate(dateStr) {
        if (!dateStr) return '-';
        try {
            const date = parseISO(dateStr);
            return format(date, 'MMM d, yyyy');
        } catch {
            return dateStr;
        }
    }
    
    // Helper: Format time from HH:mm:ss to hh:mm a
    function formatTime(timeStr) {
        if (!timeStr) return '-';
        try {
            const time = parse(timeStr, 'HH:mm:ss', new Date());
            return format(time, 'hh:mm a');
        } catch {
            return timeStr;
        }
    }
    
    // Helper: Get status string from status code
    function getStatusString(status) {
        switch (status) {
            case 0: return 'Pending';
            case 1: return 'Approved';
            case 2: return 'Rejected';
            default: return 'Unknown';
        }
    }
    
    // Helper: Get status class from status code
    function getStatusClass(status) {
        switch (status) {
            case 0: return 'pending';
            case 1: return 'approved';
            case 2: return 'rejected';
            default: return '';
        }
    }
    
    // Change period
    async function changePeriod(params) {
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
