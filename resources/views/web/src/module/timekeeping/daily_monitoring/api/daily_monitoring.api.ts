import type { DtrLog, AttendanceBoardFilters } from '../types/types.daily_monitoring';
import { mockEmployees } from "../../mockTimekeepingDb";

// Generate rich mock attendance data for "today" (July 1st, 2026)
const getTodayAttendanceList = () => {
  return [
    { empid: "EMP-001", fullname: "John Doe", unit: "Engineering", shift: "09:00 AM - 06:00 PM", clock_in: "08:45 AM", clock_out: "06:02 PM", status: "Present", device: "Biometrics", ip: "192.168.1.100" },
    { empid: "EMP-002", fullname: "Jane Smith", unit: "HR", shift: "08:30 AM - 05:30 PM", clock_in: "08:30 AM", clock_out: "05:30 PM", status: "Present", device: "Web App", ip: "192.168.10.15" },
    { empid: "EMP-003", fullname: "Michael Johnson", unit: "Engineering", shift: "09:00 AM - 06:00 PM", clock_in: "09:45 AM", clock_out: "06:00 PM", status: "Late", device: "Biometrics", ip: "192.168.1.102" },
    { empid: "EMP-004", fullname: "Emily Davis", unit: "Product", shift: "09:00 AM - 06:00 PM", clock_in: "08:55 AM", clock_out: "06:05 PM", status: "Present", device: "Web App", ip: "192.168.12.80" },
    { empid: "EMP-005", fullname: "David Brown", unit: "Engineering", shift: "09:00 AM - 06:00 PM", clock_in: "08:40 AM", clock_out: "--:--", status: "Under Review", device: "Biometrics", ip: "192.168.1.104", warning: "Missing Clock-Out" },
    { empid: "EMP-006", fullname: "Sarah Wilson", unit: "Finance", shift: "09:00 AM - 06:00 PM", clock_in: "08:50 AM", clock_out: "06:00 PM", status: "Present", device: "Biometrics", ip: "192.168.20.44" },
    { empid: "EMP-007", fullname: "James Taylor", unit: "Operations", shift: "08:30 AM - 05:30 PM", clock_in: "--:--", clock_out: "--:--", status: "Leave", device: "None", ip: "N/A" },
    { empid: "EMP-008", fullname: "Linda Thomas", unit: "HR", shift: "08:30 AM - 05:30 PM", clock_in: "08:25 AM", clock_out: "05:30 PM", status: "Present", device: "Biometrics", ip: "192.168.10.12" },
    { empid: "EMP-009", fullname: "Robert Anderson", unit: "Finance", shift: "08:30 AM - 05:30 PM", clock_in: "--:--", clock_out: "--:--", status: "Absent", device: "None", ip: "N/A" },
    { empid: "EMP-010", fullname: "Patricia Jackson", unit: "Marketing", shift: "08:30 AM - 05:30 PM", clock_in: "08:45 AM", clock_out: "05:30 PM", status: "Present", device: "Web App", ip: "192.168.30.18" },
    { empid: "EMP-011", fullname: "William White", unit: "Operations", shift: "09:00 AM - 06:00 PM", clock_in: "09:15 AM", clock_out: "06:00 PM", status: "Late", device: "Biometrics", ip: "192.168.4.55" },
    { empid: "EMP-012", fullname: "Elizabeth Martin", unit: "Marketing", shift: "08:30 AM - 05:30 PM", clock_in: "--:--", clock_out: "--:--", status: "Absent", device: "None", ip: "N/A" }
  ];
};

// Generate DTR records programmatically for realistic calendar views
const generateDtrLogs = (empid: string, startDate: string | number | Date, endDate: string | number | Date): DtrLog[] => {
  const start = new Date(startDate);
  const end = new Date(endDate);
  const employee = mockEmployees.find(e => e.empid === empid) ?? mockEmployees[0];

  if (!employee) {
    throw new Error(`No employee data available for empid: ${empid}`);
  }

  const logs: DtrLog[] = [];

  const shiftStartHour = employee.unit === "HR" || employee.unit === "Operations" ? 8.5 : 9.0; // 08:30 AM or 09:00 AM
  const shiftEndHour = shiftStartHour + 9; // 9 hours including 1 hour break

  for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
    const dateStr = d.toISOString().split("T")[0];
    const dayOfWeek = d.getDay();
    const isWeekend = dayOfWeek === 0 || dayOfWeek === 6;

    let dayLog: DtrLog = {
      date: dateStr,
      day: d.toLocaleDateString("en-US", { weekday: "short" }),
      shift: isWeekend ? "Rest Day" : `${shiftStartHour === 8.5 ? "08:30 AM" : "09:00 AM"} - ${shiftStartHour === 8.5 ? "05:30 PM" : "06:00 PM"}`,
      clock_in: "--:--",
      clock_out: "--:--",
      worked_hrs: 0,
      ot_hrs: 0,
      late_min: 0,
      ut_min: 0,
      status: isWeekend ? "Rest Day" : "Absent",
      device: "None"
    };

    if (!isWeekend) {
      // Regular employees might have leaves, absences or logs
      if (employee.empid === "EMP-007" && d.getDate() === 22) {
        dayLog.status = "Leave";
        dayLog.remarks = "Vacation Leave (Approved)";
      } else if (employee.empid === "EMP-003" && d.getDate() === 18) {
        dayLog.status = "Absent";
        dayLog.remarks = "Unexcused Absence";
      } else {
        // Normal log generation
        // Add minor randomness
        const isLate = Math.random() < 0.15; // 15% chance of being late
        const isUndertime = Math.random() < 0.05; // 5% chance of undertime
        const hasOt = Math.random() < 0.25; // 25% chance of OT

        let actualInMin = 0;
        let actualOutMin = 0;

        if (isLate) {
          actualInMin = Math.floor(Math.random() * 45) + 5; // 5 to 50 mins late
          dayLog.late_min = actualInMin;
          dayLog.status = "Late";
        } else {
          actualInMin = -Math.floor(Math.random() * 20) - 5; // 5 to 25 mins early
          dayLog.status = "On Time";
        }

        if (isUndertime) {
          actualOutMin = -Math.floor(Math.random() * 30) - 5; // 5 to 35 mins early out
          dayLog.ut_min = Math.abs(actualOutMin);
        } else if (hasOt) {
          actualOutMin = Math.floor(Math.random() * 120) + 60; // 1 to 3 hours OT
          dayLog.ot_hrs = Math.round((actualOutMin / 60) * 10) / 10;
        }

        const shiftStartTotalMin = shiftStartHour * 60;
        const shiftEndTotalMin = shiftEndHour * 60;

        const clockInTotalMin = shiftStartTotalMin + actualInMin;
        const clockOutTotalMin = shiftEndTotalMin + actualOutMin;

        const formatMinToTime = (totalMin: number) => {
          const hours = Math.floor(totalMin / 60);
          const mins = Math.floor(totalMin % 60);
          const ampm = hours >= 12 ? "PM" : "AM";
          const displayHrs = hours % 12 === 0 ? 12 : hours % 12;
          return `${String(displayHrs).padStart(2, "0")}:${String(mins).padStart(2, "0")} ${ampm}`;
        };

        dayLog.clock_in = formatMinToTime(clockInTotalMin);
        dayLog.clock_out = formatMinToTime(clockOutTotalMin);
        dayLog.device = Math.random() < 0.7 ? "Biometrics" : "Web App";

        // Calculate worked hours (standard is 8.0, minus undertime, plus overtime if approved)
        let baseWorked = 8.0;
        if (isUndertime) {
          baseWorked -= Math.round((Math.abs(actualOutMin) / 60) * 10) / 10;
        }
        dayLog.worked_hrs = Math.max(0, baseWorked);
      }
    }

    logs.push(dayLog);
  }

  return logs;
};

export function useDailyMonitoringApi() {
  return {
    // Fetch overview statistics for the Daily Monitoring Dashboard
    getDashboardStats: async () => {
      await new Promise(resolve => setTimeout(resolve, 350));

      const attendance = getTodayAttendanceList();
      const activeCount = attendance.filter(e => e.status !== "Absent" || e.empid === "EMP-012" ? false : true).length; // excludes EMP-012 who is inactive in masterdb

      const presentCount = attendance.filter(e => e.status === "Present" || e.status === "Late" || e.status === "Under Review").length;
      const lateCount = attendance.filter(e => e.status === "Late").length;
      const absentCount = attendance.filter(e => e.status === "Absent" && e.empid !== "EMP-012").length;
      const leaveCount = attendance.filter(e => e.status === "Leave").length;
      const reviewCount = attendance.filter(e => e.status === "Under Review").length;

      const checkedInRate = activeCount > 0 ? Math.round((presentCount / (activeCount - leaveCount)) * 100) : 0;

      // Exception Alert list
      const exceptions = [
        { id: 1, empid: "EMP-005", fullname: "David Brown", type: "Missing Clock-Out", description: "Biometric clock-in recorded at 08:40 AM, but no matching clock-out log exists.", action_link: "/timekeeping/daily-monitoring", severity: "warning" },
        { id: 2, empid: "EMP-003", fullname: "Michael Johnson", type: "Unexcused Absence", description: "No biometric logs found for June 18, 2026. No leave record filed.", action_link: "/timekeeping/daily-monitoring", severity: "danger" }
      ];

      return {
        stats: {
          headcount: activeCount + 1, // regular active monitored headcount
          checkedInRate,
          present: presentCount,
          late: lateCount,
          absent: absentCount,
          leave: leaveCount,
          underReview: reviewCount
        },
        exceptions,
        deptBreakdown: [
          { name: "Engineering", present: 3, total: 3 },
          { name: "HR", present: 2, total: 2 },
          { name: "Operations", present: 1, total: 2 },
          { name: "Finance", present: 1, total: 2 },
          { name: "Marketing", present: 1, total: 2 },
          { name: "Product", present: 1, total: 1 }
        ]
      };
    },

    // Fetch the real-time status of employees for the Attendance Board
    getAttendanceBoard: async (filters: AttendanceBoardFilters = {}) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      let data = getTodayAttendanceList();

      // Apply Search Filter
      if (filters.search) {
        const query = filters.search.toLowerCase();
        data = data.filter(e =>
          e.empid.toLowerCase().includes(query) ||
          e.fullname.toLowerCase().includes(query)
        );
      }

      // Apply Department Filter
      if (filters.department && filters.department !== "All") {
        data = data.filter(e => e.unit === filters.department);
      }

      // Apply Status Filter
      if (filters.status && filters.status !== "All") {
        if (filters.status === "Present") {
          data = data.filter(e => e.status === "Present" || e.status === "Late" || e.status === "Under Review");
        } else {
          data = data.filter(e => e.status === filters.status);
        }
      }

      return {
        data,
        total: data.length
      };
    },

    // Get DTR logs for employee
    getEmployeeDtr: async (empid: string, startDate: string | number | Date, endDate: string | number | Date) => {
      await new Promise(resolve => setTimeout(resolve, 400));
      const logs = generateDtrLogs(empid, startDate, endDate);

      // Calculate totals
      let totalHrs = 0;
      let totalOt = 0;
      let totalLate = 0;
      let totalUt = 0;
      let totalDaysPresent = 0;

      logs.forEach(log => {
        if (log.clock_in !== "--:--") {
          totalDaysPresent++;
          totalHrs += log.worked_hrs;
          totalOt += log.ot_hrs;
          totalLate += log.late_min;
          totalUt += log.ut_min;
        }
      });

      return {
        data: logs,
        summary: {
          presentDays: totalDaysPresent,
          totalHours: Math.round(totalHrs * 10) / 10,
          totalOt: Math.round(totalOt * 10) / 10,
          totalLate,
          totalUt
        }
      };
    },

    // Submit log adjustment
    submitAdjustment: async (payload: Record<string, any>) => {
      await new Promise(resolve => setTimeout(resolve, 400));
      return { success: true, message: "Log adjustment submitted successfully." };
    }
  };
}