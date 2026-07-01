// API request layer for Timesheet Adjustment module
// Communicates with Laravel backend (mocked during frontend implementation)

// In-memory mock database for timesheet adjustments
let mockAdjustments = [
  {
    id: "ADJ-101",
    empid: "EMP-001",
    fullname: "John Doe",
    unit: "Engineering",
    adjustment_type: "Overtime",
    date: "2026-06-18",
    details: "Filing 5.5 hrs Overtime for scheduled production release.",
    status: "Pending",
    submitted_at: "2026-06-20 09:15:30",
    reason: "Delayed server migration and verification testing.",
    approved_by: null,
    approved_at: null,
    comments: ""
  },
  {
    id: "ADJ-102",
    empid: "EMP-003",
    fullname: "Michael Johnson",
    unit: "Engineering",
    adjustment_type: "Change Shift",
    date: "2026-06-20",
    details: "Shift Change: Regular (08:00 - 17:00) to Night Shift (22:00 - 07:00).",
    status: "Pending",
    submitted_at: "2026-06-20 11:30:12",
    reason: "Required to cover special system database optimization during low-traffic window.",
    approved_by: null,
    approved_at: null,
    comments: ""
  },
  {
    id: "ADJ-103",
    empid: "EMP-007",
    fullname: "James Taylor",
    unit: "Operations",
    adjustment_type: "Leaves",
    date: "2026-06-22",
    details: "Vacation Leave credit override (1.0 day).",
    status: "Pending",
    submitted_at: "2026-06-21 08:45:00",
    reason: "Urgent family travel and house maintenance.",
    approved_by: null,
    approved_at: null,
    comments: ""
  },
  {
    id: "ADJ-104",
    empid: "EMP-002",
    fullname: "Jane Smith",
    unit: "HR",
    adjustment_type: "Logsheet",
    date: "2026-06-19",
    details: "Missed Punch-out at 18:30 (actual exit observed).",
    status: "Approved",
    submitted_at: "2026-06-19 17:30:45",
    reason: "Biometric reader failed to capture fingerprint on exit.",
    approved_by: "Admin Timekeeper",
    approved_at: "2026-06-20 09:00:15",
    comments: "Verified exit time with CCTV logs."
  },
  {
    id: "ADJ-105",
    empid: "EMP-005",
    fullname: "David Brown",
    unit: "Engineering",
    adjustment_type: "Official Business Trip",
    date: "2026-06-23",
    details: "Client On-site Visit at Bonifacio Global City office.",
    status: "Rejected",
    submitted_at: "2026-06-22 14:00:22",
    reason: "Offsite consultation with stakeholders.",
    approved_by: "Operations Director",
    approved_at: "2026-06-22 16:30:10",
    comments: "Filing rejected. Please attach client invitation email and itinerary details."
  }
];

export function useApiRequest() {
  return {
    // Get list of adjustments with filters
    getAdjustments: async (filters = {}) => {
      // Simulate network delay
      await new Promise(resolve => setTimeout(resolve, 350));
      
      let filtered = [...mockAdjustments];

      if (filters.search) {
        const query = filters.search.toLowerCase();
        filtered = filtered.filter(item => 
          item.fullname.toLowerCase().includes(query) ||
          item.empid.toLowerCase().includes(query) ||
          item.id.toLowerCase().includes(query)
        );
      }

      if (filters.status && filters.status !== 'All') {
        filtered = filtered.filter(item => item.status.toLowerCase() === filters.status.toLowerCase());
      }

      if (filters.adjustment_type && filters.adjustment_type !== 'All') {
        filtered = filtered.filter(item => item.adjustment_type.toLowerCase() === filters.adjustment_type.toLowerCase());
      }

      return {
        success: true,
        data: filtered,
        total: filtered.length
      };
    },

    // Get statistics summary for cards
    getStatistics: async () => {
      await new Promise(resolve => setTimeout(resolve, 150));
      const total = mockAdjustments.length;
      const pending = mockAdjustments.filter(a => a.status === 'Pending').length;
      const approved = mockAdjustments.filter(a => a.status === 'Approved').length;
      const rejected = mockAdjustments.filter(a => a.status === 'Rejected').length;

      return {
        success: true,
        data: { total, pending, approved, rejected }
      };
    },

    // Submit a new adjustment request
    createAdjustment: async (data) => {
      await new Promise(resolve => setTimeout(resolve, 500));
      
      const newId = `ADJ-${Math.floor(100 + Math.random() * 900)}`;
      const nowStr = new Date().toISOString().replace('T', ' ').substring(0, 19);

      const newAdjustment = {
        id: newId,
        empid: data.empid,
        fullname: data.fullname || "Employee",
        unit: data.unit || "Operations",
        adjustment_type: data.adjustment_type,
        date: data.date,
        details: data.details,
        status: "Pending",
        submitted_at: nowStr,
        reason: data.reason || "",
        approved_by: null,
        approved_at: null,
        comments: ""
      };

      mockAdjustments.unshift(newAdjustment);

      return {
        success: true,
        data: newAdjustment
      };
    },

    // Process approval
    approveAdjustment: async (id, comments = '') => {
      await new Promise(resolve => setTimeout(resolve, 400));
      const nowStr = new Date().toISOString().replace('T', ' ').substring(0, 19);
      
      const item = mockAdjustments.find(a => a.id === id);
      if (item) {
        item.status = 'Approved';
        item.approved_by = 'Timekeeper Admin';
        item.approved_at = nowStr;
        item.comments = comments;
        return { success: true, data: item };
      }
      return { success: false, message: "Adjustment request not found." };
    },

    // Process rejection
    rejectAdjustment: async (id, comments = '') => {
      await new Promise(resolve => setTimeout(resolve, 400));
      const nowStr = new Date().toISOString().replace('T', ' ').substring(0, 19);

      const item = mockAdjustments.find(a => a.id === id);
      if (item) {
        item.status = 'Rejected';
        item.approved_by = 'Timekeeper Admin';
        item.approved_at = nowStr;
        item.comments = comments;
        return { success: true, data: item };
      }
      return { success: false, message: "Adjustment request not found." };
    },

    // Get list of employees for the Filing In Behalf selector
    getEmployeesList: async () => {
      await new Promise(resolve => setTimeout(resolve, 200));
      return {
        success: true,
        data: [
          { empid: "EMP-001", fullname: "John Doe", unit: "Engineering", position: "Senior Software Engineer" },
          { empid: "EMP-002", fullname: "Jane Smith", unit: "HR", position: "HR Manager" },
          { empid: "EMP-003", fullname: "Michael Johnson", unit: "Engineering", position: "QA Engineer" },
          { empid: "EMP-004", fullname: "Emily Davis", unit: "Product", position: "UI/UX Designer" },
          { empid: "EMP-005", fullname: "David Brown", unit: "Engineering", position: "Backend Developer" },
          { empid: "EMP-006", fullname: "Sarah Wilson", unit: "Finance", position: "Accountant" },
          { empid: "EMP-007", fullname: "James Taylor", unit: "Operations", position: "Operations Lead" }
        ]
      };
    }
  };
}
