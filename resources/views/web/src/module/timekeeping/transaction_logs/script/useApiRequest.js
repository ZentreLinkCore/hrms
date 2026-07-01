// Mock API request layer for Timekeeping Transaction Logs
// Mimics backend response for filtering, searching, and paginated logs.

let mockLogs = [
  { id: 1, date: "2026-06-20", time: "09:15:30", module: "Timesheet Processing", action: "Processed employee regular and overtime hours", oldvalue: "Pending", newvalue: "Processed", createdby: "Jane Smith (HR)" },
  { id: 2, date: "2026-06-20", time: "10:30:22", module: "Timesheet Processing", action: "Approved overtime hours for EMP-001 (John Doe)", oldvalue: "0.0 hrs", newvalue: "5.5 hrs", createdby: "Jane Smith (HR)" },
  { id: 3, date: "2026-06-20", time: "11:20:44", module: "Leave Records", action: "Approved sick leave application for EMP-003", oldvalue: "Pending", newvalue: "Approved", createdby: "Jane Smith (HR)" },
  { id: 4, date: "2026-06-19", time: "17:15:22", module: "Timesheet Closing", action: "Locked timekeeping period files for June 1-15", oldvalue: "Unlocked", newvalue: "Locked", createdby: "HR Administrator" },
  { id: 5, date: "2026-06-19", time: "14:02:10", module: "Timesheet Closing", action: "Unlocked period June 1-15 biometric log overrides", oldvalue: "Locked", newvalue: "Unlocked", createdby: "System Admin" },
  { id: 6, date: "2026-06-18", time: "16:45:00", module: "Timesheet Adjustment", action: "Adjusted clock-in punch timestamp for EMP-008", oldvalue: "09:15 AM", newvalue: "08:30 AM", createdby: "Jane Smith (HR)" },
  { id: 7, date: "2026-06-18", time: "11:05:12", module: "Leave Records", action: "Added vacation leave credits to EMP-001", oldvalue: "12.0 days", newvalue: "12.5 days", createdby: "HR Administrator" },
  { id: 8, date: "2026-06-17", time: "08:30:00", module: "Biometric Sync", action: "Biometric biometric device log import successful", oldvalue: "Syncing", newvalue: "Completed (254 logs)", createdby: "System Admin" },
  { id: 9, date: "2026-06-16", time: "14:50:33", module: "Timesheet Processing", action: "Modified overtime request hours for EMP-004", oldvalue: "8.0 hrs", newvalue: "10.0 hrs", createdby: "Jane Smith (HR)" },
  { id: 10, date: "2026-06-15", time: "09:00:15", module: "Biometric Sync", action: "Cleared biometric reader storage cache", oldvalue: "95% Full", newvalue: "0% Full", createdby: "System Admin" },
  { id: 11, date: "2026-06-15", time: "16:22:11", module: "Timesheet Adjustment", action: "Adjusted clock-out punch log for EMP-002", oldvalue: "--:--", newvalue: "05:30 PM", createdby: "Jane Smith (HR)" },
  { id: 12, date: "2026-06-14", time: "11:45:00", module: "Leave Records", action: "Rejected leave application for EMP-010", oldvalue: "Pending", newvalue: "Rejected", createdby: "HR Administrator" },
  { id: 13, date: "2026-06-12", time: "10:10:05", module: "Timesheet Closing", action: "Archived transactions for May 16-31", oldvalue: "Active", newvalue: "Archived", createdby: "HR Administrator" },
  { id: 14, date: "2026-06-10", time: "08:35:00", module: "Biometric Sync", action: "Biometric logs automatic pull executed", oldvalue: "Idle", newvalue: "Pulled (189 logs)", createdby: "System Admin" },
  { id: 15, date: "2026-06-08", time: "15:30:22", module: "Timesheet Adjustment", action: "Overrode break hours deduction for EMP-005", oldvalue: "1.0 hr", newvalue: "0.0 hr", createdby: "Jane Smith (HR)" }
];

export function useApiRequest() {
  return {
    getTransLogs: async (params = {}) => {
      // Simulate slight network latency
      await new Promise(resolve => setTimeout(resolve, 300));

      let filtered = [...mockLogs];

      // Filter by Action/Keyword search
      if (params.action) {
        const query = params.action.toLowerCase();
        filtered = filtered.filter(item => 
          item.action.toLowerCase().includes(query) ||
          item.createdby.toLowerCase().includes(query) ||
          item.module.toLowerCase().includes(query)
        );
      }

      // Filter by Module name
      if (params.module && params.module !== "All") {
        filtered = filtered.filter(item => item.module === params.module);
      }

      // Filter by Date Range
      if (params.datefrom) {
        const fromDate = new Date(params.datefrom);
        filtered = filtered.filter(item => new Date(item.date) >= fromDate);
      }
      if (params.dateto) {
        const toDate = new Date(params.dateto);
        filtered = filtered.filter(item => new Date(item.date) <= toDate);
      }

      const totalFilteredCount = filtered.length;

      // Handle Pagination
      const page = parseInt(params.page) || 1;
      const perPage = parseInt(params.entries) || 10;
      
      const startIndex = (page - 1) * perPage;
      const endIndex = page * perPage;
      const paginatedLogs = filtered.slice(startIndex, endIndex);

      return {
        translog: {
          data: paginatedLogs,
          from: totalFilteredCount > 0 ? startIndex + 1 : 0,
          to: Math.min(endIndex, totalFilteredCount),
          total: totalFilteredCount,
          current_page: page,
          last_page: Math.ceil(totalFilteredCount / perPage) || 1
        },
        list: totalFilteredCount,
        column: 7
      };
    }
  };
}
