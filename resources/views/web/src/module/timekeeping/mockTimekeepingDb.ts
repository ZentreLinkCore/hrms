// Shared in-memory mockup database for timekeeping processing and closing modules
// Imported as a singleton by both useApiRequest modules to ensure fully synchronized state.

export let mockEmployees = [
  {
    empid: "EMP-001",
    fullname: "John Doe",
    position: "Senior Software Engineer",
    unit: "Engineering",
    employee_type: "Regular",
    status: 1, // Active employee
    reg_hrs: 80.0,
    worked_hrs: 80.0,
    ot_hrs: 5.5,
    late_hrs: 0.0,
    ut_hrs: 0.0,
    leaves: 0.0,
    absents: 0,
    processing_status: "Processed",
    last_processed: "2026-06-20 09:15:30",
    profile: ""
  },
  {
    empid: "EMP-002",
    fullname: "Jane Smith",
    position: "HR Manager",
    unit: "HR",
    employee_type: "Regular",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 72.0,
    ot_hrs: 0.0,
    late_hrs: 1.5,
    ut_hrs: 0.5,
    leaves: 1.0,
    absents: 0,
    processing_status: "Processed",
    last_processed: "2026-06-20 10:30:22",
    profile: ""
  },
  {
    empid: "EMP-003",
    fullname: "Michael Johnson",
    position: "QA Engineer",
    unit: "Engineering",
    employee_type: "Regular",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 64.0,
    ot_hrs: 2.0,
    late_hrs: 2.0,
    ut_hrs: 0.0,
    leaves: 0.0,
    absents: 2,
    processing_status: "Pending",
    last_processed: null,
    profile: ""
  },
  {
    empid: "EMP-004",
    fullname: "Emily Davis",
    position: "UI/UX Designer",
    unit: "Product",
    employee_type: "Regular",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 80.0,
    ot_hrs: 10.0,
    late_hrs: 0.0,
    ut_hrs: 0.0,
    leaves: 0.0,
    absents: 0,
    processing_status: "Locked",
    last_processed: "2026-06-19 17:00:00",
    profile: ""
  },
  {
    empid: "EMP-005",
    fullname: "David Brown",
    position: "Backend Developer",
    unit: "Engineering",
    employee_type: "Regular",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 78.5,
    ot_hrs: 4.0,
    late_hrs: 0.5,
    ut_hrs: 1.0,
    leaves: 0.0,
    absents: 0,
    processing_status: "Pending",
    last_processed: null,
    profile: ""
  },
  {
    empid: "EMP-006",
    fullname: "Sarah Wilson",
    position: "Accountant",
    unit: "Finance",
    employee_type: "Regular",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 80.0,
    ot_hrs: 1.0,
    late_hrs: 0.2,
    ut_hrs: 0.0,
    leaves: 0.0,
    absents: 0,
    processing_status: "Processed",
    last_processed: "2026-06-20 14:02:11",
    profile: ""
  },
  {
    empid: "EMP-007",
    fullname: "James Taylor",
    position: "Operations Lead",
    unit: "Operations",
    employee_type: "Regular",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 72.0,
    ot_hrs: 0.0,
    late_hrs: 0.0,
    ut_hrs: 0.0,
    leaves: 1.0,
    absents: 0,
    processing_status: "Pending",
    last_processed: null,
    profile: ""
  },
  {
    empid: "EMP-008",
    fullname: "Linda Thomas",
    position: "HR Specialist",
    unit: "HR",
    employee_type: "Contractual",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 80.0,
    ot_hrs: 0.0,
    late_hrs: 0.0,
    ut_hrs: 0.0,
    leaves: 0.0,
    absents: 0,
    processing_status: "Locked",
    last_processed: "2026-06-19 16:45:00",
    profile: ""
  },
  {
    empid: "EMP-009",
    fullname: "Robert Anderson",
    position: "Financial Analyst",
    unit: "Finance",
    employee_type: "Regular",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 80.0,
    ot_hrs: 8.0,
    late_hrs: 0.0,
    ut_hrs: 0.0,
    leaves: 0.0,
    absents: 0,
    processing_status: "Pending",
    last_processed: null,
    profile: ""
  },
  {
    empid: "Pat-010",
    fullname: "Patricia Jackson",
    position: "Marketing Coordinator",
    unit: "Marketing",
    employee_type: "Regular",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 76.0,
    ot_hrs: 0.0,
    late_hrs: 1.0,
    ut_hrs: 3.0,
    leaves: 0.0,
    absents: 0,
    processing_status: "Processed",
    last_processed: "2026-06-20 11:20:44",
    profile: ""
  },
  {
    empid: "EMP-011",
    fullname: "William White",
    position: "Project Manager",
    unit: "Operations",
    employee_type: "Regular",
    status: 1,
    reg_hrs: 80.0,
    worked_hrs: 80.0,
    ot_hrs: 3.0,
    late_hrs: 0.0,
    ut_hrs: 0.0,
    leaves: 0.0,
    absents: 0,
    processing_status: "Pending",
    last_processed: null,
    profile: ""
  },
  {
    empid: "EMP-012",
    fullname: "Elizabeth Martin",
    position: "SEO Specialist",
    unit: "Marketing",
    employee_type: "Contractual",
    status: 0, // Inactive employee
    reg_hrs: 80.0,
    worked_hrs: 40.0,
    ot_hrs: 0.0,
    late_hrs: 4.0,
    ut_hrs: 0.0,
    leaves: 0.0,
    absents: 5,
    processing_status: "Pending",
    last_processed: null,
    profile: ""
  }
];

export let mockPeriods = {
  "2026-06-16_2026-06-30": {
    status: "Open",
    exceptionsCount: 3
  },
  "2026-06-01_2026-06-15": {
    status: "Locked",
    exceptionsCount: 0
  }
};

export let mockExceptions = {
  "2026-06-16_2026-06-30": [
    {
      empid: "EMP-001",
      fullname: "John Doe",
      position: "Senior Software Engineer",
      unit: "Engineering",
      issue_type: "Overtime",
      description: "Pending Overtime request of 5.5 hours on 2026-06-18.",
      resolve_link: "/timekeeping/overtime"
    },
    {
      empid: "EMP-003",
      fullname: "Michael Johnson",
      position: "QA Engineer",
      unit: "Engineering",
      issue_type: "Shift",
      description: "Unapproved Change Shift request pending approval since 2026-06-20.",
      resolve_link: "/timekeeping/daily-monitoring"
    },
    {
      empid: "EMP-007",
      fullname: "James Taylor",
      position: "Operations Lead",
      unit: "Operations",
      issue_type: "Leave",
      description: "Leave application for 1.0 day has not been approved by supervisor.",
      resolve_link: "/timekeeping/leaves"
    }
  ],
  "2026-06-01_2026-06-15": []
};

export let mockHistory = [
  {
    id: 1,
    period_start: "2026-06-01",
    period_end: "2026-06-15",
    action: "Locked",
    user: "HR Administrator",
    comments: "Finalized payroll entries and locked hours for June 1st cutoff period.",
    timestamp: "2026-06-19 17:15:22"
  },
  {
    id: 2,
    period_start: "2026-06-01",
    period_end: "2026-06-15",
    action: "Unlocked",
    user: "System Admin",
    comments: "Unlocked temporarily to resolve biometric machine logs upload delay.",
    timestamp: "2026-06-19 14:02:10"
  },
  {
    id: 3,
    period_start: "2026-05-16",
    period_end: "2026-05-31",
    action: "Locked",
    user: "HR Administrator",
    comments: "Closing period files after audit verification.",
    timestamp: "2026-06-04 16:30:11"
  }
];

// Helper to mutably update employee calculations
export function updateEmployeeStatus(empIds, isProcessed, dateStr) {
  mockEmployees.forEach(emp => {
    if (empIds.includes(emp.empid) && emp.processing_status !== "Locked") {
      emp.processing_status = isProcessed ? "Processed" : "Pending";
      emp.last_processed = dateStr;
      if (isProcessed && emp.worked_hrs === 0) {
        emp.worked_hrs = 80.0;
      }
    }
  });
}

// Helper to lock all items
export function updateLockStatus(empIds, isLocked) {
  mockEmployees.forEach(emp => {
    if (empIds.includes(emp.empid)) {
      emp.processing_status = isLocked ? "Locked" : "Processed";
    }
  });
}
