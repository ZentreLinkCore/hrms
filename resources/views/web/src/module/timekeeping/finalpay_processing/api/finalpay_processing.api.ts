import type { FinalpayProcessingItem, FinalpayProcessingFilters, ApiResponse } from '../types/types.finalpay_processing';
// Simulated API request layer for Final Pay Processing module
// Preloaded with realistic mock HR data representing separated employees and validation metrics.

import { ref } from "vue";

// Define mock storage
const mockEmployees = ref([
  {
    empid: "EMP-001",
    fullname: "John Doe",
    position: "Senior Software Engineer",
    unit: "Engineering",
    status: "Under Review",
    separationType: "Resignation",
    lastWorkingDate: "2026-06-20",
    effectiveDate: "2026-06-25",
    dailyRate: 3409.09,
    attendance: {
      lastAttendanceDate: "2026-06-19",
      missingLogs: 1,
      exceptions: 2,
      tardiness: 3, // hours
      undertime: 1.5, // hours
      absences: 1,
      overtime: 12,
      nightDiff: 8,
      holidayWork: 0
    },
    leaves: {
      balances: [
        { code: "VL", name: "Vacation Leave", balance: 12.5, eligible: true },
        { code: "SL", name: "Sick Leave", balance: 8.0, eligible: false },
        { code: "EL", name: "Emergency Leave", balance: 3.0, eligible: false }
      ],
      usageHistory: [
        { date: "2026-05-12", type: "Vacation Leave", days: 2.0, status: "Approved" },
        { date: "2026-06-02", type: "Sick Leave", days: 1.0, status: "Approved" }
      ],
      pendingRequests: 0,
      approvedRequests: 2
    },
    payroll: {
      lwopDays: 2,
      deductions: 6818.18, // 2 days LWOP * dailyRate
      outstandingAdjustments: [
        { id: 1, description: "Laptop Charger Damage Charge", amount: -1500.00 },
        { id: 2, description: "Unused Allowance Reimbursement", amount: 3000.00 }
      ],
      pendingCorrections: 1,
      cutoffCoverage: "June 01, 2026 - June 15, 2026"
    },
    checklist: {
      attendanceVerified: true,
      leaveBalancesVerified: false,
      missingLogsResolved: false,
      payrollAdjustmentsReviewed: true,
      employeeCleared: false,
      readyForEndorsement: false
    },
    auditTrail: [
      { id: "A-001", user: "Jane Smith (HR)", action: "Initiated Final Processing File", timestamp: "2026-06-21 09:30:15", remarks: "Employee resigned effective June 25." },
      { id: "A-002", user: "Michael Johnson (Lead)", action: "Validated Attendance Logs", timestamp: "2026-06-22 14:15:22", remarks: "Attendance validated, checked exceptions." }
    ]
  },
  {
    empid: "EMP-002",
    fullname: "Sarah Jenkins",
    position: "UI/UX Designer",
    unit: "Product Design",
    status: "Draft",
    separationType: "Termination",
    lastWorkingDate: "2026-06-15",
    effectiveDate: "2026-06-18",
    dailyRate: 3181.82,
    attendance: {
      lastAttendanceDate: "2026-06-15",
      missingLogs: 3,
      exceptions: 4,
      tardiness: 0,
      undertime: 0,
      absences: 3,
      overtime: 0,
      nightDiff: 0,
      holidayWork: 0
    },
    leaves: {
      balances: [
        { code: "VL", name: "Vacation Leave", balance: 5.0, eligible: true },
        { code: "SL", name: "Sick Leave", balance: 4.5, eligible: false }
      ],
      usageHistory: [
        { date: "2026-04-10", type: "Sick Leave", days: 3.0, status: "Approved" }
      ],
      pendingRequests: 1,
      approvedRequests: 1
    },
    payroll: {
      lwopDays: 3,
      deductions: 9545.46,
      outstandingAdjustments: [
        { id: 1, description: "Company Loan Balance Outstanding", amount: -15000.00 }
      ],
      pendingCorrections: 2,
      cutoffCoverage: "June 01, 2026 - June 15, 2026"
    },
    checklist: {
      attendanceVerified: false,
      leaveBalancesVerified: false,
      missingLogsResolved: false,
      payrollAdjustmentsReviewed: false,
      employeeCleared: false,
      readyForEndorsement: false
    },
    auditTrail: [
      { id: "A-003", user: "Jane Smith (HR)", action: "Created Draft File", timestamp: "2026-06-16 11:05:00", remarks: "Separation file initialized under code RED." }
    ]
  },
  {
    empid: "EMP-003",
    fullname: "David Miller",
    position: "QA Manager",
    unit: "Quality Assurance",
    status: "Validated",
    separationType: "Retirement",
    lastWorkingDate: "2026-06-30",
    effectiveDate: "2026-06-30",
    dailyRate: 4545.45,
    attendance: {
      lastAttendanceDate: "2026-06-24",
      missingLogs: 0,
      exceptions: 0,
      tardiness: 0.5,
      undertime: 0,
      absences: 0,
      overtime: 5,
      nightDiff: 2,
      holidayWork: 8
    },
    leaves: {
      balances: [
        { code: "VL", name: "Vacation Leave", balance: 20.0, eligible: true },
        { code: "SL", name: "Sick Leave", balance: 15.0, eligible: false }
      ],
      usageHistory: [],
      pendingRequests: 0,
      approvedRequests: 0
    },
    payroll: {
      lwopDays: 0,
      deductions: 0.00,
      outstandingAdjustments: [
        { id: 1, description: "Outstanding Travel Reimbursement", amount: 4500.00 }
      ],
      pendingCorrections: 0,
      cutoffCoverage: "June 16, 2026 - June 30, 2026"
    },
    checklist: {
      attendanceVerified: true,
      leaveBalancesVerified: true,
      missingLogsResolved: true,
      payrollAdjustmentsReviewed: true,
      employeeCleared: true,
      readyForEndorsement: true
    },
    auditTrail: [
      { id: "A-004", user: "Jane Smith (HR)", action: "Initiated File", timestamp: "2026-06-01 08:00:00", remarks: "Retired file created." },
      { id: "A-005", user: "David Miller", action: "Completed Clearances", timestamp: "2026-06-20 17:00:00", remarks: "All department handovers completed." },
      { id: "A-006", user: "Admin (Timekeeping)", action: "Validated Final Pay Details", timestamp: "2026-06-24 15:45:00", remarks: "All check boxes verified. Endorsement ready." }
    ]
  }
]);

const delay = (ms = 300) => new Promise(resolve => setTimeout(resolve, ms));

export function useFinalpayProcessingApi() {
  return {
    // Fetch all separated employees
    getSeparatedEmployees: async () => {
      await delay(200);
      return {
        data: mockEmployees.value.map(emp => ({
          empid: emp.empid,
          fullname: emp.fullname,
          position: emp.position,
          unit: emp.unit,
          status: emp.status,
          separationType: emp.separationType,
          lastWorkingDate: emp.lastWorkingDate,
          effectiveDate: emp.effectiveDate
        }))
      };
    },

    // Fetch detail payload of selected employee
    getEmployeeDetails: async (empid: string) => {
      await delay(250);
      const emp = mockEmployees.value.find(e => e.empid === empid);
      return emp ? JSON.parse(JSON.stringify(emp)) : null;
    },

    // Update checklist parameters
    updateChecklist: async (empid: string, checklist: { attendanceVerified: boolean; leaveBalancesVerified: boolean; missingLogsResolved: boolean; payrollAdjustmentsReviewed: boolean; employeeCleared: boolean; readyForEndorsement: boolean; }) => {
      await delay(200);
      const emp = mockEmployees.value.find(e => e.empid === empid);
      if (emp) {
        emp.checklist = { ...checklist };
        return { success: true, checklist: emp.checklist };
      }
      throw new Error("Employee not found");
    },

    // Update workflow status & append audit remarks log
    updateWorkflowStatus: async (empid: string, nextStatus: string, remarks: any, user = "Timekeeping Officer") => {
      await delay(300);
      const emp = mockEmployees.value.find(e => e.empid === empid);
      if (emp) {
        const prevStatus = emp.status;
        emp.status = nextStatus;

        // Append log card
        emp.auditTrail.unshift({
          id: `A-0${emp.auditTrail.length + 1}`,
          user: user,
          action: `Status changed to ${nextStatus}`,
          timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
          remarks: remarks || `Status transitioned from '${prevStatus}' to '${nextStatus}'.`
        });

        return { success: true, employee: JSON.parse(JSON.stringify(emp)) };
      }
      throw new Error("Employee not found");
    },

    // Export validation data
    exportData: async (empid: any) => {
      await delay(400);
      return { success: true, fileUrl: `/downloads/finalpay_report_${empid}.xlsx` };
    }
  };
}
