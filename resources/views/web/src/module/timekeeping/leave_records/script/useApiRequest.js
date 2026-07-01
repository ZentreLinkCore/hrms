// API Request layer for Leave Records
// Focuses on returning rich mock data for balances, usage, adjustments, and ledger transactions.

// In-memory mock database state
let mockBalances = [
  { empid: "EMP-001", fullname: "John Doe", unit: "Engineering", type: "Regular", vl: 12.5, sl: 8.0, el: 3.5, other: 0.0, status: 1 },
  { empid: "EMP-002", fullname: "Jane Smith", unit: "HR", type: "Regular", vl: 8.0, sl: 10.0, el: 5.0, other: 0.0, status: 1 },
  { empid: "EMP-003", fullname: "Michael Johnson", unit: "Engineering", type: "Regular", vl: 4.5, sl: 6.0, el: 2.0, other: 7.0, status: 1 },
  { empid: "EMP-004", fullname: "Emily Davis", unit: "Product", type: "Regular", vl: 15.0, sl: 12.0, el: 4.0, other: 0.0, status: 1 },
  { empid: "EMP-005", fullname: "David Brown", unit: "Engineering", type: "Regular", vl: 6.0, sl: 5.5, el: 1.0, other: 0.0, status: 1 },
  { empid: "EMP-006", fullname: "Sarah Wilson", unit: "Finance", type: "Regular", vl: 11.0, sl: 9.0, el: 3.0, other: 0.0, status: 1 },
  { empid: "EMP-007", fullname: "James Taylor", unit: "Operations", type: "Regular", vl: 9.5, sl: 7.0, el: 2.5, other: 0.0, status: 1 },
  { empid: "EMP-008", fullname: "Linda Thomas", unit: "HR", type: "Contractual", vl: 14.0, sl: 11.0, el: 5.0, other: 0.0, status: 1 },
  { empid: "EMP-009", fullname: "Robert Anderson", unit: "Finance", type: "Regular", vl: 10.0, sl: 8.0, el: 3.0, other: 0.0, status: 1 },
  { empid: "EMP-010", fullname: "Patricia Jackson", unit: "Marketing", type: "Regular", vl: 7.5, sl: 6.0, el: 2.0, other: 0.0, status: 1 },
  { empid: "EMP-011", fullname: "William White", unit: "Operations", type: "Regular", vl: 13.0, sl: 10.5, el: 4.5, other: 0.0, status: 1 },
  { empid: "EMP-012", fullname: "Elizabeth Martin", unit: "Marketing", type: "Contractual", vl: 5.0, sl: 4.0, el: 1.5, other: 0.0, status: 0 }
];

let mockUsage = [
  { id: 1, docnumber: "LV-2026-001", empid: "EMP-001", fullname: "John Doe", unit: "Engineering", type: "VL", start_date: "2026-06-01", end_date: "2026-06-03", days: 3.0, status: "Approved", remarks: "Family vacation to Boracay", date_filed: "2026-05-20" },
  { id: 2, docnumber: "LV-2026-002", empid: "EMP-003", fullname: "Michael Johnson", unit: "Engineering", type: "SL", start_date: "2026-06-05", end_date: "2026-06-05", days: 1.0, status: "Approved", remarks: "Medical checkup and dental clinic visit", date_filed: "2026-06-04" },
  { id: 3, docnumber: "LV-2026-003", empid: "EMP-005", fullname: "David Brown", unit: "Engineering", type: "EL", start_date: "2026-06-10", end_date: "2026-06-11", days: 2.0, status: "Approved", remarks: "Home plumbing emergency repair", date_filed: "2026-06-09" },
  { id: 4, docnumber: "LV-2026-004", empid: "EMP-007", fullname: "James Taylor", unit: "Operations", type: "VL", start_date: "2026-06-15", end_date: "2026-06-16", days: 2.0, status: "Pending", remarks: "Renewal of driver's license and passports", date_filed: "2026-06-10" },
  { id: 5, docnumber: "LV-2026-005", empid: "EMP-002", fullname: "Jane Smith", unit: "HR", type: "VL", start_date: "2026-06-20", end_date: "2026-06-20", days: 1.0, status: "Approved", remarks: "Personal matters transaction", date_filed: "2026-06-18" },
  { id: 6, docnumber: "LV-2026-006", empid: "EMP-010", fullname: "Patricia Jackson", unit: "Marketing", type: "SL", start_date: "2026-06-22", end_date: "2026-06-23", days: 2.0, status: "Rejected", remarks: "Unsubmitted medical certificate", date_filed: "2026-06-21" },
  { id: 7, docnumber: "LV-2026-007", empid: "EMP-012", fullname: "Elizabeth Martin", unit: "Marketing", type: "VL", start_date: "2026-06-25", end_date: "2026-06-25", days: 1.0, status: "Approved", remarks: "Birthday leave credit", date_filed: "2026-06-20" },
  { id: 8, docnumber: "LV-2026-008", empid: "EMP-006", fullname: "Sarah Wilson", unit: "Finance", type: "VL", start_date: "2026-06-28", end_date: "2026-06-30", days: 3.0, status: "Pending", remarks: "Out of town trip with family", date_filed: "2026-06-24" }
];

let mockLedger = {
  "EMP-001": [
    { id: 101, date: "2026-01-01", type: "Allocation", leave_type: "VL", change: 15.0, balance: 15.0, operator: "System Reset", remarks: "Annual leave credit allocation" },
    { id: 102, date: "2026-01-01", type: "Allocation", leave_type: "SL", change: 10.0, balance: 10.0, operator: "System Reset", remarks: "Annual sick leave credit allocation" },
    { id: 103, date: "2026-01-01", type: "Allocation", leave_type: "EL", change: 5.0, balance: 5.0, operator: "System Reset", remarks: "Annual emergency leave credit allocation" },
    { id: 104, date: "2026-06-03", type: "Availed", leave_type: "VL", change: -3.0, balance: 12.0, operator: "LV-2026-001 Approval", remarks: "Filed Leave Approved: Boracay trip" },
    { id: 105, date: "2026-06-15", type: "Adjustment", leave_type: "VL", change: 0.5, balance: 12.5, operator: "Admin (HR)", remarks: "Correction for overtime offset credits" }
  ],
  "EMP-002": [
    { id: 201, date: "2026-01-01", type: "Allocation", leave_type: "VL", change: 15.0, balance: 15.0, operator: "System Reset", remarks: "Annual leave credit allocation" },
    { id: 202, date: "2026-06-20", type: "Availed", leave_type: "VL", change: -1.0, balance: 8.0, operator: "LV-2026-005 Approval", remarks: "Filed Leave Approved" }
  ],
  "EMP-003": [
    { id: 301, date: "2026-01-01", type: "Allocation", leave_type: "VL", change: 15.0, balance: 15.0, operator: "System Reset", remarks: "Annual leave credit allocation" },
    { id: 302, date: "2026-06-05", type: "Availed", leave_type: "SL", change: -1.0, balance: 6.0, operator: "LV-2026-002 Approval", remarks: "Filed Leave Approved: Medical Checkup" }
  ]
};

export function useApiRequest() {
  return {
    // Get leave balances list
    getLeaveBalances: async (filters = {}) => {
      // Simulate network latency
      await new Promise(resolve => setTimeout(resolve, 300));
      
      let filtered = [...mockBalances];
      
      if (filters.search) {
        const query = filters.search.toLowerCase();
        filtered = filtered.filter(item => 
          item.empid.toLowerCase().includes(query) || 
          item.fullname.toLowerCase().includes(query)
        );
      }
      
      if (filters.department && filters.department !== "All") {
        filtered = filtered.filter(item => item.unit === filters.department);
      }
      
      if (filters.employeeType && filters.employeeType !== "All") {
        filtered = filtered.filter(item => item.type === filters.employeeType);
      }

      return {
        data: filtered,
        total: filtered.length
      };
    },

    // Get leave usage records log
    getLeaveUsage: async (filters = {}) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      
      let filtered = [...mockUsage];
      
      if (filters.search) {
        const query = filters.search.toLowerCase();
        filtered = filtered.filter(item => 
          item.empid.toLowerCase().includes(query) || 
          item.fullname.toLowerCase().includes(query) ||
          item.docnumber.toLowerCase().includes(query)
        );
      }
      
      if (filters.leaveType && filters.leaveType !== "All") {
        filtered = filtered.filter(item => item.type === filters.leaveType);
      }
      
      if (filters.status && filters.status !== "All") {
        filtered = filtered.filter(item => item.status === filters.status);
      }

      return {
        data: filtered,
        total: filtered.length
      };
    },

    // Get ledger audit trail for a single employee
    getLedgerHistory: async (empid) => {
      await new Promise(resolve => setTimeout(resolve, 200));
      
      // If employee doesn't exist in ledger, create a default allocation list
      if (!mockLedger[empid]) {
        const empObj = mockBalances.find(e => e.empid === empid);
        mockLedger[empid] = [
          { id: Date.now(), date: "2026-01-01", type: "Allocation", leave_type: "VL", change: empObj ? empObj.vl : 15.0, balance: empObj ? empObj.vl : 15.0, operator: "System Reset", remarks: "Initial leave allocation" },
          { id: Date.now() + 1, date: "2026-01-01", type: "Allocation", leave_type: "SL", change: empObj ? empObj.sl : 10.0, balance: empObj ? empObj.sl : 10.0, operator: "System Reset", remarks: "Initial sick leave allocation" }
        ];
      }
      
      return mockLedger[empid];
    },

    // Adjust leave credits (Add / Deduct)
    adjustCredits: async ({ empid, leaveType, operation, amount, comments, operator = "Timekeeper" }) => {
      await new Promise(resolve => setTimeout(resolve, 400));
      
      const employee = mockBalances.find(e => e.empid === empid);
      if (!employee) {
        throw new Error("Employee not found");
      }

      const numVal = parseFloat(amount);
      if (isNaN(numVal) || numVal <= 0) {
        throw new Error("Invalid credits amount");
      }

      const sign = operation === "Deduct" ? -1 : 1;
      const change = numVal * sign;
      const key = leaveType.toLowerCase();

      // Check balance is sufficient if deducting
      if (operation === "Deduct" && employee[key] < numVal) {
        throw new Error(`Insufficient ${leaveType.toUpperCase()} credits. Available is only ${employee[key]} days.`);
      }

      // Perform update
      employee[key] = parseFloat((employee[key] + change).toFixed(2));

      // Append to ledger
      if (!mockLedger[empid]) {
        mockLedger[empid] = [];
      }
      
      mockLedger[empid].push({
        id: Date.now(),
        date: new Date().toISOString().split('T')[0],
        type: "Adjustment",
        leave_type: leaveType.toUpperCase(),
        change: change,
        balance: employee[key],
        operator: operator,
        remarks: comments
      });

      return {
        success: true,
        updatedBalances: employee
      };
    }
  };
}
