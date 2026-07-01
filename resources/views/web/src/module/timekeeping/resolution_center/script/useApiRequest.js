// API request layer for Timekeeping Resolution Center module
// Simulated network endpoints with local memory states

// In-memory mock database of attendance exceptions (system-generated)
let mockExceptions = [
  {
    id: "EXC-201",
    empid: "EMP-003",
    fullname: "Michael Johnson",
    position: "QA Engineer",
    unit: "Engineering",
    issue_type: "Missing Punch-Out",
    date: "2026-06-20",
    description: "Punch-in recorded at 08:30:11. No punch-out logged for the scheduled shift (08:00 - 17:00).",
    severity: "High",
    status: "Unresolved",
    created_at: "2026-06-20 18:00:00"
  },
  {
    id: "EXC-202",
    empid: "EMP-001",
    fullname: "John Doe",
    position: "Senior Software Engineer",
    unit: "Engineering",
    issue_type: "Overtime Variance",
    date: "2026-06-18",
    description: "Employee worked 13.5 hours but scheduled shift was 8 hours. 5.5 hours overtime lacks approval.",
    severity: "Medium",
    status: "Unresolved",
    created_at: "2026-06-18 20:30:00"
  },
  {
    id: "EXC-203",
    empid: "EMP-005",
    fullname: "David Brown",
    position: "Backend Developer",
    unit: "Engineering",
    issue_type: "Schedule Deviation",
    date: "2026-06-23",
    description: "Clock-in detected at 09:12 on scheduled Rest Day (Tuesday) without shift override or authorization.",
    severity: "High",
    status: "Unresolved",
    created_at: "2026-06-23 10:00:00"
  },
  {
    id: "EXC-204",
    empid: "EMP-007",
    fullname: "James Taylor",
    position: "Operations Lead",
    unit: "Operations",
    issue_type: "Double Punch-In",
    date: "2026-06-22",
    description: "Two punch-ins detected within 2 minutes (08:02 and 08:04). No out-punch logged.",
    severity: "Low",
    status: "Unresolved",
    created_at: "2026-06-22 08:10:00"
  },
  {
    id: "EXC-205",
    empid: "Pat-010",
    fullname: "Patricia Jackson",
    position: "Marketing Coordinator",
    unit: "Marketing",
    issue_type: "Grace Period Violation",
    date: "2026-06-24",
    description: "Biometric timestamp is 09:46 (Grace period ends 09:30). Total late duration: 1 hr 16 mins.",
    severity: "Low",
    status: "Resolved",
    resolved_by: "Timekeeper Admin",
    resolved_at: "2026-06-25 09:00:00",
    resolution_details: "System late calculation applied. Exception acknowledged.",
    created_at: "2026-06-24 10:00:00"
  }
];

// In-memory mock database of employee attendance disputes
let mockDisputes = [
  {
    id: "DIS-301",
    empid: "EMP-002",
    fullname: "Jane Smith",
    position: "HR Manager",
    unit: "HR",
    issue_type: "Late Deduction Dispute",
    date: "2026-06-17",
    description: "Marked late by 1.5 hours due to off-site meeting. I checked-in directly at the client offices in Quezon City. Logsheet verified by client manager is attached.",
    status: "Pending",
    submitted_at: "2026-06-21 09:15:30",
    attachments: [
      { name: "Client_Attendance_Log_June17.pdf", size: "142 KB" }
    ],
    timeline: [
      {
        sender: "Jane Smith",
        role: "Employee",
        message: "Requesting correction of my 1.5 hours late deduction. I went straight to the client site for the project briefing. Here is the signed visitor's log sheet.",
        timestamp: "2026-06-21 09:15:30"
      }
    ]
  },
  {
    id: "DIS-302",
    empid: "EMP-004",
    fullname: "Emily Davis",
    position: "UI/UX Designer",
    unit: "Product",
    issue_type: "Absent Override",
    date: "2026-06-19",
    description: "System logged an absent record on June 19. I attended the Design Gallery Exhibition in behalf of the company. Approval email was forwarded. Requesting DTR status correction.",
    status: "Pending",
    submitted_at: "2026-06-20 14:00:22",
    attachments: [
      { name: "Exhibition_Invites_And_Photos.zip", size: "4.2 MB" }
    ],
    timeline: [
      {
        sender: "Emily Davis",
        role: "Employee",
        message: "Please remove the absent tag on my June 19 DTR record. Product Director approved my attendance at the gallery expo. Photos attached.",
        timestamp: "2026-06-20 14:00:22"
      },
      {
        sender: "Timekeeper Admin",
        role: "Timekeeper",
        message: "Hi Emily! Please forward the formal director approval email to hr-ops@zentrelink.com or attach the email screenshot here.",
        timestamp: "2026-06-20 16:30:10"
      },
      {
        sender: "Emily Davis",
        role: "Employee",
        message: "Just uploaded the approval screenshot. Let me know if you need anything else.",
        timestamp: "2026-06-20 17:15:45"
      }
    ]
  },
  {
    id: "DIS-303",
    empid: "EMP-006",
    fullname: "Sarah Wilson",
    position: "Accountant",
    unit: "Finance",
    issue_type: "Night Shift Differential",
    date: "2026-06-15",
    description: "Requesting night differential allowance for emergency tax closing preparation. Worked until 02:30 AM but night premiums were not automatically calculated on DTR.",
    status: "Approved",
    submitted_at: "2026-06-16 08:30:00",
    attachments: [
      { name: "Overtime_Tax_Closing_Brief.pdf", size: "204 KB" }
    ],
    timeline: [
      {
        sender: "Sarah Wilson",
        role: "Employee",
        message: "Please audit the night diff premiums for June 15. The exit punch was 02:32 AM.",
        timestamp: "2026-06-16 08:30:00"
      },
      {
        sender: "Timekeeper Admin",
        role: "Timekeeper",
        message: "Verified biometric entry and exit. Night shift differential from 10:00 PM to 02:30 AM (4.5 hours) has been approved and recalculated.",
        timestamp: "2026-06-16 11:20:00"
      }
    ]
  },
  {
    id: "DIS-304",
    empid: "EMP-008",
    fullname: "Linda Thomas",
    position: "HR Specialist",
    unit: "HR",
    issue_type: "Biometric Missed Punch",
    date: "2026-06-21",
    description: "Forgot card on Sunday special duty. Clocked in at 08:00 AM manually with building security. Please remove absent deduction.",
    status: "Rejected",
    submitted_at: "2026-06-22 10:00:00",
    attachments: [],
    timeline: [
      {
        sender: "Linda Thomas",
        role: "Employee",
        message: "I didn't bring my ID badge on Sunday. I worked from 08:00 AM to 05:00 PM. Front desk log records can verify.",
        timestamp: "2026-06-22 10:00:00"
      },
      {
        sender: "Timekeeper Admin",
        role: "Timekeeper",
        message: "Dispute rejected. Lobby security records do not register your entry or exit logs for Sunday June 21. Please verify the date.",
        timestamp: "2026-06-23 15:45:00"
      }
    ]
  }
];

export function useApiRequest() {
  return {
    // 1. Get system exceptions
    getExceptions: async (filters = {}) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      let filtered = [...mockExceptions];

      if (filters.search) {
        const query = filters.search.toLowerCase();
        filtered = filtered.filter(item => 
          item.fullname.toLowerCase().includes(query) ||
          item.empid.toLowerCase().includes(query) ||
          item.id.toLowerCase().includes(query)
        );
      }

      if (filters.unit && filters.unit !== 'All') {
        filtered = filtered.filter(item => item.unit === filters.unit);
      }

      if (filters.severity && filters.severity !== 'All') {
        filtered = filtered.filter(item => item.severity === filters.severity);
      }

      if (filters.issue_type && filters.issue_type !== 'All') {
        filtered = filtered.filter(item => item.issue_type === filters.issue_type);
      }

      if (filters.status && filters.status !== 'All') {
        filtered = filtered.filter(item => item.status === filters.status);
      }

      return {
        success: true,
        data: filtered,
        total: filtered.length
      };
    },

    // 2. Get disputes list
    getDisputes: async (filters = {}) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      let filtered = [...mockDisputes];

      if (filters.search) {
        const query = filters.search.toLowerCase();
        filtered = filtered.filter(item => 
          item.fullname.toLowerCase().includes(query) ||
          item.empid.toLowerCase().includes(query) ||
          item.id.toLowerCase().includes(query)
        );
      }

      if (filters.unit && filters.unit !== 'All') {
        filtered = filtered.filter(item => item.unit === filters.unit);
      }

      if (filters.status && filters.status !== 'All') {
        filtered = filtered.filter(item => item.status === filters.status);
      }

      return {
        success: true,
        data: filtered,
        total: filtered.length
      };
    },

    // 3. Resolve exceptions
    resolveException: async (id, payload) => {
      await new Promise(resolve => setTimeout(resolve, 400));
      const exception = mockExceptions.find(ex => ex.id === id);
      if (exception) {
        exception.status = "Resolved";
        exception.resolved_by = "Timekeeper Admin";
        exception.resolved_at = new Date().toISOString().replace('T', ' ').substring(0, 19);
        
        let details = "";
        if (payload.strategy === "autofill") {
          details = "Auto-filled standard shift logs.";
        } else if (payload.strategy === "custom") {
          details = `Custom logs added: In ${payload.punchIn || '--:--'}, Out ${payload.punchOut || '--:--'}.`;
        } else if (payload.strategy === "ignore") {
          details = `Ignored exception. Remark: ${payload.remark}`;
        }
        exception.resolution_details = details;

        return { success: true, exception };
      }
      return { success: false, message: "Exception not found." };
    },

    // 4. Update dispute details (timeline comments, approve, reject, request info)
    processDispute: async (id, status, details) => {
      await new Promise(resolve => setTimeout(resolve, 500));
      const dispute = mockDisputes.find(d => d.id === id);
      if (dispute) {
        if (status) {
          dispute.status = status;
        }

        const nowStr = new Date().toISOString().replace('T', ' ').substring(0, 19);

        // Add a message if present
        if (details.message) {
          dispute.timeline.push({
            sender: "Timekeeper Admin",
            role: "Timekeeper",
            message: details.message,
            timestamp: nowStr
          });
        } else if (status === "Approved") {
          dispute.timeline.push({
            sender: "Timekeeper Admin",
            role: "Timekeeper",
            message: "Dispute approved. Recalculated hours successfully synced to timesheet records.",
            timestamp: nowStr
          });
        } else if (status === "Rejected") {
          dispute.timeline.push({
            sender: "Timekeeper Admin",
            role: "Timekeeper",
            message: `Dispute rejected. Remarks: ${details.remark || "Insufficient justification."}`,
            timestamp: nowStr
          });
        } else if (status === "Info Requested") {
          dispute.timeline.push({
            sender: "Timekeeper Admin",
            role: "Timekeeper",
            message: `Information requested. Remark: ${details.remark}`,
            timestamp: nowStr
          });
        }

        return { success: true, dispute };
      }
      return { success: false, message: "Dispute filing not found." };
    },

    // 5. Get statistics for dashboards
    getStatistics: async () => {
      await new Promise(resolve => setTimeout(resolve, 200));
      const totalExceptions = mockExceptions.length;
      const unresolvedExceptions = mockExceptions.filter(ex => ex.status === "Unresolved").length;
      
      const totalDisputes = mockDisputes.length;
      const pendingDisputes = mockDisputes.filter(d => d.status === "Pending").length;
      const resolvedDisputes = mockDisputes.filter(d => d.status === "Approved" || d.status === "Rejected").length;

      // Calculated resolution SLA
      const resolvedCount = mockExceptions.filter(ex => ex.status === "Resolved").length + resolvedDisputes;
      const totalCasesCount = totalExceptions + totalDisputes;
      const slaRate = totalCasesCount > 0 ? ((resolvedCount / totalCasesCount) * 100) : 100;

      return {
        success: true,
        data: {
          totalExceptions,
          unresolvedExceptions,
          totalDisputes,
          pendingDisputes,
          resolvedCases: resolvedCount,
          slaRate: parseFloat(slaRate.toFixed(1))
        }
      };
    },

    // 6. Run simulated Auto-Audit scan
    runAutoAuditScan: async () => {
      await new Promise(resolve => setTimeout(resolve, 2500)); // Longer delay for scanning effect

      // Randomly simulate discovering 0 to 2 new exceptions
      const randomSeed = Math.random();
      if (randomSeed > 0.6) {
        const newId = `EXC-${Math.floor(206 + Math.random() * 90)}`;
        const newExc = {
          id: newId,
          empid: "EMP-002",
          fullname: "Jane Smith",
          position: "HR Manager",
          unit: "HR",
          issue_type: "Unapproved Overtime",
          date: "2026-06-25",
          description: "Overtime shift detected (3.0 hours) without corresponding supervisor schedule approval.",
          severity: "Medium",
          status: "Unresolved",
          created_at: new Date().toISOString().replace('T', ' ').substring(0, 19)
        };
        mockExceptions.unshift(newExc);
        return {
          success: true,
          added: 1,
          message: "Scan completed: Found 1 new unresolved exception."
        };
      }

      return {
        success: true,
        added: 0,
        message: "Scan completed: No new exceptions detected in the current period."
      };
    }
  };
}
