import { ref, reactive, computed, inject, onMounted } from 'vue';
import { format, parse, parseISO } from 'date-fns';
import * as XLSX from 'xlsx';
import { useTimesheetDetailsApi } from '../api/timesheet_details.api';
import { STATUS_CONFIG } from '@/src/utils/constants';
import type {
  TimesheetParams,
  TimesheetRecord,
  RawTimesheetRecord,
  GrandTotalSummary,
  EmployeeApplicationItem,
  CutoffPeriod,
  TimesheetResponseData
} from '../types/types.timesheet_details';

export function useEmployeeTimesheet() {
  const user = inject<any>('user');
  const apiRequest = useTimesheetDetailsApi();

  const isLoading = ref(false);
  const timesheet = ref<TimesheetResponseData>({});
  const period = ref<CutoffPeriod | null>(null);
  const selectedCutoffPeriod = ref<Date[]>([]);

  const summary = reactive<GrandTotalSummary>({
    reghrs: '-',
    acthrs: '-',
    excess: '-',
    late: '-',
    ut: '-',
    np: '-',
    npot: '-',
    ot: '-',
    absent: '-'
  });

  const timesheetRecords = ref<TimesheetRecord[]>([]);
  const applications = ref<EmployeeApplicationItem[]>([]);

  const currentPeriod = computed(() => {
    if (period.value?.period_start && period.value?.period_end) {
      const start = parseISO(period.value.period_start);
      const end = parseISO(period.value.period_end);
      return `${format(start, 'MMM d')} - ${format(end, 'MMM d, yyyy')}`;
    }
    return 'Loading...';
  });

  async function fetchTimesheetDetails(params: TimesheetParams = {}) {
    isLoading.value = true;
    try {
      const empid = params.empid || user?.value?.empid || user?.empid;

      const response = await apiRequest.getTimesheetDetails({
        empid: empid,
        from: params.from || null,
        to: params.to || null,
        portal: 'emp'
      });

      timesheet.value = response;
      if (response.period) {
        period.value = response.period;
        const sdate = response.period.period_start;
        const edate = response.period.period_end;
        selectedCutoffPeriod.value = [
          new Date(`${sdate}T00:00:00+08:00`),
          new Date(`${edate}T00:00:00+08:00`)
        ];
      }

      if (response.timesheets?.timesheet_records) {
        timesheetRecords.value = response.timesheets.timesheet_records.map((record: RawTimesheetRecord) =>
          mapTimesheetRecord(record)
        );
        extractApplications(response.timesheets.timesheet_records);
      }

      if (response.timesheets?.grandtotal) {
        updateSummary(response.timesheets.grandtotal);
      }
    } catch (error) {
      console.error('Error fetching timesheet details:', error);
    } finally {
      isLoading.value = false;
    }
  }

  function mapTimesheetRecord(record: RawTimesheetRecord): TimesheetRecord {
    const dateObj = record.date ? parseISO(record.date) : new Date();

    return {
      date: record.date,
      dayName: record.dayname || format(dateObj, 'EEE'),
      dayNum: record.daynum || format(dateObj, 'd'),
      monthStr: record.monthstr || format(dateObj, 'MMM'),
      status: record.status || '-',
      shift: record.shift || '-',
      shiftHours: record.whrs?.hrs ? String(record.whrs.hrs) : '-',
      timeIn: record.timein || null,
      timeOut: record.timeout || null,
      actualHours: record.acthrs?.hrs ? String(record.acthrs.hrs) : '-',
      excess: record.excess?.hrs ? String(record.excess.hrs) : '-',
      late: record.late?.hrs ? String(record.late.hrs) : '-',
      undertime: record.ut?.hrs ? String(record.ut.hrs) : '-',
      nightPremium: record.np?.hrs ? String(record.np.hrs) : '-',
      nightPremiumOT: record.npot?.hrs ? String(record.npot.hrs) : '-',
      overtime: record.ot?.hrs ? String(record.ot.hrs) : '-',
      absent: record.absent !== undefined ? String(record.absent) : '-',
      application: record.application || {}
    };
  }

  function updateSummary(grandtotal: GrandTotalSummary) {
    summary.reghrs = grandtotal.reghrs || '-';
    summary.acthrs = grandtotal.acthrs || '-';
    summary.excess = grandtotal.excess || '-';
    summary.late = grandtotal.late || '-';
    summary.ut = grandtotal.ut || '-';
    summary.np = grandtotal.np || '-';
    summary.npot = grandtotal.npot || '-';
    summary.ot = grandtotal.ot || '-';
    summary.absent = grandtotal.absent || '-';
  }

  function extractApplications(records: RawTimesheetRecord[]) {
    const apps: EmployeeApplicationItem[] = [];

    records.forEach((record) => {
      const app = record.application;
      if (!app) return;

      if (app.leave) {
        apps.push({
          id: `leave-${app.leave.date}`,
          type: 'leave',
          typeName: app.leave.type || 'Leave',
          date: formatAppDate(app.leave.date || record.date),
          info: app.leave.hrs === '8' ? '1 Day - Paid' : 'Half Day',
          status: app.leave.status,
          statusStr: app.leave.statusStr,
          statusClass: STATUS_CONFIG[app.leave.status || 0]?.class || ''
        });
      }

      if (app.cs) {
        apps.push({
          id: `cs-${app.cs.date}`,
          type: 'cs',
          typeName: 'Change Shift',
          date: formatAppDate(app.cs.date || record.date),
          info: app.cs.newshift_str || '-',
          status: app.cs.status,
          statusStr: app.cs.statusStr,
          statusClass: STATUS_CONFIG[app.cs.status || 0]?.class || ''
        });
      }

      if (app.aa) {
        const stime = app.aa.stime ? formatTime(app.aa.stime) : '-';
        const etime = app.aa.etime ? formatTime(app.aa.etime) : '-';
        apps.push({
          id: `aa-${app.aa.date}`,
          type: 'aa',
          typeName: 'Attendance Adjustment',
          date: formatAppDate(app.aa.date || record.date),
          info: `${stime} - ${etime}`,
          status: app.aa.status,
          statusStr: app.aa.statusStr,
          statusClass: STATUS_CONFIG[app.aa.status || 0]?.class || ''
        });
      }

      if (app.ot) {
        apps.push({
          id: `ot-${app.ot.date}`,
          type: 'ot',
          typeName: 'Overtime',
          date: formatAppDate(app.ot.date || record.date),
          info: `${app.ot.planhrs || '-'} hrs`,
          status: app.ot.status,
          statusStr: app.ot.statusStr,
          statusClass: STATUS_CONFIG[app.ot.status || 0]?.class || ''
        });
      }

      if (app.obt) {
        apps.push({
          id: `obt-${app.obt.date}`,
          type: 'obt',
          typeName: 'Official Business Trip',
          date: formatAppDate(app.obt.date || record.date),
          info: app.obt.obt_type || '-',
          status: app.obt.status,
          statusStr: app.obt.statusStr,
          statusClass: STATUS_CONFIG[app.obt.status || 0]?.class || ''
        });
      }
    });

    applications.value = apps;
  }

  function formatAppDate(dateStr: string) {
    if (!dateStr) return '-';
    try {
      const date = parseISO(dateStr);
      return format(date, 'MMM d, yyyy');
    } catch {
      return dateStr;
    }
  }

  function formatTime(timeStr: string) {
    if (!timeStr) return '-';
    try {
      const time = parse(timeStr, 'HH:mm:ss', new Date());
      return format(time, 'hh:mm a');
    } catch {
      return timeStr;
    }
  }

  async function changePeriod(params: TimesheetParams) {
    await fetchTimesheetDetails({
      from: params.from,
      to: params.to
    });
  }

  function exportToExcel(activeTab: number = 1, userName: string = 'Employee') {
    const fromDate = period.value?.period_start || '';
    const toDate = period.value?.period_end || '';
    const tabName = activeTab === 1 ? 'Work Hours' : 'Applications';
    const filename = `${userName} - Timesheet Details (${tabName}) ${fromDate}_${toDate}`
      .replace(/[\s/\\?%*:|"<>]/g, '_') + '.xlsx';

    let exportRows: Record<string, any>[] = [];

    if (activeTab === 1) {
      exportRows = timesheetRecords.value.map((rec) => ({
        Date: `${rec.monthStr} ${rec.dayNum} (${rec.date})`,
        Status: rec.status,
        Shift: rec.shift,
        'Shift Hrs': rec.shiftHours,
        'Time In': rec.timeIn || '-',
        'Time Out': rec.timeOut || '-',
        Actual: rec.actualHours,
        Excess: rec.excess,
        Late: rec.late,
        Undertime: rec.undertime,
        NP: rec.nightPremium,
        NPOT: rec.nightPremiumOT,
        OT: rec.overtime,
        Absent: rec.absent
      }));

      // Add Total Summary row
      exportRows.push({
        Date: 'Total Summary:',
        Status: '',
        Shift: '',
        'Shift Hrs': summary.reghrs,
        'Time In': '-',
        'Time Out': '-',
        Actual: summary.acthrs,
        Excess: summary.excess,
        Late: summary.late,
        Undertime: summary.ut,
        NP: summary.np,
        NPOT: summary.npot,
        OT: summary.ot,
        Absent: summary.absent
      });
    } else {
      exportRows = timesheetRecords.value.map((rec) => {
        const app = rec.application;
        return {
          Date: `${rec.monthStr} ${rec.dayNum} (${rec.date})`,
          Status: rec.status,
          Shift: rec.shift,
          Leaves: app.leave ? `${app.leave.statusStr} (${app.leave.type})` : '-',
          'Change Shift': app.cs ? `${app.cs.statusStr} (${app.cs.newshift_str})` : '-',
          'Attendance Adj.': app.aa ? `${app.aa.statusStr} (${app.aa.stime || ''} - ${app.aa.etime || ''})` : '-',
          Overtime: app.ot ? `${app.ot.statusStr} (${app.ot.planhrs || '-'} hrs)` : '-',
          'Official Business': app.obt ? `${app.obt.statusStr} (${app.obt.obt_type})` : '-'
        };
      });
    }

    const worksheet = XLSX.utils.json_to_sheet(exportRows);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Timesheet Details');
    XLSX.writeFile(workbook, filename);
  }

  onMounted(() => {
    fetchTimesheetDetails();
  });

  return {
    isLoading,
    timesheet,
    period,
    selectedCutoffPeriod,
    currentPeriod,
    summary,
    timesheetRecords,
    applications,
    fetchTimesheetDetails,
    changePeriod,
    exportToExcel
  };
}

