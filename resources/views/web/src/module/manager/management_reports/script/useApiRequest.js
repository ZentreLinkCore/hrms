export function useApiRequest() {
  // Mock database of report data
  const tardinessDb = [
    {
      id: 1,
      emp_id: "EMP-0002",
      name: "Johnson, Sarah L.",
      initials: "SJ",
      avatar_bg: "bg-purple-500",
      position: "Senior UX Designer",
      department: "Product & Design",
      date: "2026-06-29",
      shift: "9:00 AM - 6:00 PM",
      actual_in: "09:22 AM",
      late_minutes: 22,
      status: "pending",
      reason: "Heavy traffic due to minor road accident on highway"
    },
    {
      id: 2,
      emp_id: "EMP-0005",
      name: "Wilson, James P.",
      initials: "JW",
      avatar_bg: "bg-amber-500",
      position: "DevOps Engineer",
      department: "Engineering",
      date: "2026-06-29",
      shift: "10:00 AM - 7:00 PM",
      actual_in: "10:15 AM",
      late_minutes: 15,
      status: "excused",
      reason: "Urgent server monitoring at home before travel"
    },
    {
      id: 3,
      emp_id: "EMP-0008",
      name: "Garcia, Roberto H.",
      initials: "RG",
      avatar_bg: "bg-blue-500",
      position: "QA Automation Engineer",
      department: "Engineering",
      date: "2026-06-28",
      shift: "8:00 AM - 5:00 PM",
      actual_in: "08:45 AM",
      late_minutes: 45,
      status: "resolved",
      reason: "Forgot to swap shift in duty roster"
    },
    {
      id: 4,
      emp_id: "EMP-0012",
      name: "Lee, Chloe Y.",
      initials: "CL",
      avatar_bg: "bg-rose-500",
      position: "Junior Developer",
      department: "Engineering",
      date: "2026-06-28",
      shift: "9:00 AM - 6:00 PM",
      actual_in: "09:08 AM",
      late_minutes: 8,
      status: "pending",
      reason: "Train delay on Line 2"
    },
    {
      id: 5,
      emp_id: "EMP-0015",
      name: "Thompson, Ryan K.",
      initials: "RT",
      avatar_bg: "bg-teal-500",
      position: "Product Specialist",
      department: "Product & Design",
      date: "2026-06-27",
      shift: "9:00 AM - 6:00 PM",
      actual_in: "09:35 AM",
      late_minutes: 35,
      status: "deduction",
      reason: "No explanation submitted in time"
    }
  ];

  const undertimeDb = [
    {
      id: 1,
      emp_id: "EMP-0006",
      name: "Taylor, Jessica M.",
      initials: "JT",
      avatar_bg: "bg-indigo-500",
      position: "HR Specialist",
      department: "Human Resources",
      date: "2026-06-29",
      shift: "8:00 AM - 5:00 PM",
      actual_out: "04:15 PM",
      ut_minutes: 45,
      status: "excused",
      reason: "Emergency dental appointment"
    },
    {
      id: 2,
      emp_id: "EMP-0009",
      name: "Patel, Amit S.",
      initials: "AP",
      avatar_bg: "bg-emerald-500",
      position: "Front-end Developer",
      department: "Engineering",
      date: "2026-06-29",
      shift: "9:00 AM - 6:00 PM",
      actual_out: "05:30 PM",
      ut_minutes: 30,
      status: "pending",
      reason: "Felt dizzy, went home early to rest"
    },
    {
      id: 3,
      emp_id: "EMP-0014",
      name: "White, Sophia G.",
      initials: "SW",
      avatar_bg: "bg-sky-500",
      position: "Content Writer",
      department: "Marketing",
      date: "2026-06-26",
      shift: "9:00 AM - 6:00 PM",
      actual_out: "04:30 PM",
      ut_minutes: 90,
      status: "deduction",
      reason: "Personal errands"
    },
    {
      id: 4,
      emp_id: "EMP-0003",
      name: "Chen, Michael R.",
      initials: "MC",
      avatar_bg: "bg-blue-500",
      position: "Product Manager",
      department: "Product & Design",
      date: "2026-06-25",
      shift: "8:00 AM - 5:00 PM",
      actual_out: "04:40 PM",
      ut_minutes: 20,
      status: "excused",
      reason: "Early flight for business seminar"
    }
  ];

  const absencesDb = [
    {
      id: 1,
      emp_id: "EMP-0004",
      name: "Davis, Emily K.",
      initials: "ED",
      avatar_bg: "bg-rose-500",
      position: "QA Engineer",
      department: "Engineering",
      date: "2026-06-29",
      type: "Unexcused",
      leave_applied: "None",
      status: "pending",
      reason: "No contact / No call no show"
    },
    {
      id: 2,
      emp_id: "EMP-0010",
      name: "Rodriguez, Sofia V.",
      initials: "SR",
      avatar_bg: "bg-cyan-500",
      position: "Sales Director",
      department: "Sales",
      date: "2026-06-29",
      type: "Excused",
      leave_applied: "Sick Leave (Pending)",
      status: "excused",
      reason: "Inpatient care for high fever"
    },
    {
      id: 3,
      emp_id: "EMP-0018",
      name: "Kim, Min-Ji",
      initials: "MK",
      avatar_bg: "bg-violet-500",
      position: "UI Designer",
      department: "Product & Design",
      date: "2026-06-26",
      type: "AWOL",
      leave_applied: "None",
      status: "unexcused",
      reason: "AWOL - HR investigating consecutive days"
    },
    {
      id: 4,
      emp_id: "EMP-0022",
      name: "Jones, Alexander W.",
      initials: "AJ",
      avatar_bg: "bg-pink-500",
      position: "Account Executive",
      department: "Sales",
      date: "2026-06-25",
      type: "Excused",
      leave_applied: "Vacation Leave (Approved)",
      status: "approved",
      reason: "Pre-approved family vacation"
    }
  ];

  const resolutionsDb = [
    {
      id: 1,
      emp_id: "EMP-0002",
      name: "Johnson, Sarah L.",
      initials: "SJ",
      avatar_bg: "bg-purple-500",
      position: "Senior UX Designer",
      department: "Product & Design",
      date: "2026-06-29",
      discrepancy_type: "Missing Punch Out",
      details: "Forgot to check-out when leaving office. Worked from 9:00 AM to 6:30 PM. Swap needed or force log check-out.",
      attached_file: "timesheet_attestation.pdf",
      status: "pending",
      submitted_at: "2026-06-29 07:15 PM"
    },
    {
      id: 2,
      emp_id: "EMP-0012",
      name: "Lee, Chloe Y.",
      initials: "CL",
      avatar_bg: "bg-rose-500",
      position: "Junior Developer",
      department: "Engineering",
      date: "2026-06-28",
      discrepancy_type: "Late Dispute",
      details: "V-Date picker issue on biometric machine showed incorrect entry log at 9:08 AM. Actually entered building at 8:55 AM. Requesting waiver.",
      attached_file: "lobby_security_log.png",
      status: "pending",
      submitted_at: "2026-06-28 10:30 AM"
    },
    {
      id: 3,
      emp_id: "EMP-0009",
      name: "Patel, Amit S.",
      initials: "AP",
      avatar_bg: "bg-emerald-500",
      position: "Front-end Developer",
      department: "Engineering",
      date: "2026-06-27",
      discrepancy_type: "Shift Discrepancy",
      details: "Assigned morning shift on rest day but worked afternoon shift. Requesting shift adjustment.",
      attached_file: "lead_approval_email.msg",
      status: "approved",
      submitted_at: "2026-06-27 05:00 PM"
    },
    {
      id: 4,
      emp_id: "EMP-0004",
      name: "Davis, Emily K.",
      initials: "ED",
      avatar_bg: "bg-rose-500",
      position: "QA Engineer",
      department: "Engineering",
      date: "2026-06-29",
      discrepancy_type: "Absent Waiver",
      details: "Marked absent but was on official WFH duty. System didn't register IP address. Attached WFH request approval.",
      attached_file: "wfh_request_tk_approved.pdf",
      status: "rejected",
      submitted_at: "2026-06-30 08:45 AM"
    }
  ];

  const ytdStatsDb = {
    attendance_rate: 96.2,
    total_late_instances: 42,
    avg_late_minutes: 18.5,
    total_undertime_hours: 14.8,
    total_absences: 19,
    resolution_rate: 82.5,
    department_stats: [
      { name: "Engineering", members: 12, rate: 97.4, lates: 15, undertime: 5.2, absences: 4 },
      { name: "Product & Design", members: 6, rate: 95.8, lates: 18, undertime: 4.8, absences: 6 },
      { name: "Human Resources", members: 3, rate: 98.1, lates: 2, undertime: 1.5, absences: 2 },
      { name: "Sales", members: 8, rate: 94.5, lates: 7, undertime: 3.3, absences: 7 }
    ],
    monthly_trends: [
      { month: "Jan", rate: 95.8, lates: 8, undertimes: 3, absences: 4 },
      { month: "Feb", rate: 96.2, lates: 6, undertimes: 2, absences: 3 },
      { month: "Mar", rate: 97.0, lates: 5, undertimes: 4, absences: 2 },
      { month: "Apr", rate: 95.1, lates: 12, undertimes: 5, absences: 5 },
      { month: "May", rate: 96.5, lates: 7, undertimes: 1, absences: 3 },
      { month: "Jun", rate: 96.8, lates: 4, undertimes: 2, absences: 2 }
    ],
    top_violators: [
      { name: "Johnson, Sarah L.", lates: 12, mins: 240, rank: "Senior UX Designer" },
      { name: "Davis, Emily K.", lates: 8, mins: 160, rank: "QA Engineer" },
      { name: "Thompson, Ryan K.", lates: 6, mins: 110, rank: "Product Specialist" }
    ]
  };

  return {
    getTardinessData: async (params = {}) => {
      await new Promise((resolve) => setTimeout(resolve, 300));
      let filtered = [...tardinessDb];

      if (params.search) {
        const q = params.search.toLowerCase();
        filtered = filtered.filter(
          (x) =>
            x.name.toLowerCase().includes(q) ||
            x.emp_id.toLowerCase().includes(q) ||
            x.position.toLowerCase().includes(q)
        );
      }

      if (params.department && params.department !== "") {
        filtered = filtered.filter((x) => x.department === params.department);
      }

      if (params.status && params.status !== "all") {
        filtered = filtered.filter((x) => x.status === params.status);
      }

      return {
        data: filtered,
        total: filtered.length,
        statistics: {
          total_late: filtered.length,
          avg_minutes: filtered.length ? Math.round(filtered.reduce((a, b) => a + b.late_minutes, 0) / filtered.length) : 0,
          pending_count: filtered.filter(x => x.status === 'pending').length,
          excused_count: filtered.filter(x => x.status === 'excused' || x.status === 'resolved').length
        }
      };
    },

    getUndertimeData: async (params = {}) => {
      await new Promise((resolve) => setTimeout(resolve, 300));
      let filtered = [...undertimeDb];

      if (params.search) {
        const q = params.search.toLowerCase();
        filtered = filtered.filter(
          (x) =>
            x.name.toLowerCase().includes(q) ||
            x.emp_id.toLowerCase().includes(q) ||
            x.position.toLowerCase().includes(q)
        );
      }

      if (params.department && params.department !== "") {
        filtered = filtered.filter((x) => x.department === params.department);
      }

      if (params.status && params.status !== "all") {
        filtered = filtered.filter((x) => x.status === params.status);
      }

      return {
        data: filtered,
        total: filtered.length,
        statistics: {
          total_undertime: filtered.length,
          total_hours: (filtered.reduce((a, b) => a + b.ut_minutes, 0) / 60).toFixed(1),
          pending_count: filtered.filter(x => x.status === 'pending').length,
          excused_count: filtered.filter(x => x.status === 'excused').length
        }
      };
    },

    getAbsencesData: async (params = {}) => {
      await new Promise((resolve) => setTimeout(resolve, 300));
      let filtered = [...absencesDb];

      if (params.search) {
        const q = params.search.toLowerCase();
        filtered = filtered.filter(
          (x) =>
            x.name.toLowerCase().includes(q) ||
            x.emp_id.toLowerCase().includes(q) ||
            x.position.toLowerCase().includes(q)
        );
      }

      if (params.department && params.department !== "") {
        filtered = filtered.filter((x) => x.department === params.department);
      }

      if (params.type && params.type !== "all") {
        filtered = filtered.filter((x) => x.type.toLowerCase() === params.type.toLowerCase());
      }

      return {
        data: filtered,
        total: filtered.length,
        statistics: {
          total_absences: filtered.length,
          unexcused_count: filtered.filter(x => x.type === 'Unexcused' || x.type === 'AWOL').length,
          excused_count: filtered.filter(x => x.type === 'Excused').length,
          awol_count: filtered.filter(x => x.type === 'AWOL').length
        }
      };
    },

    getResolutionsData: async (params = {}) => {
      await new Promise((resolve) => setTimeout(resolve, 300));
      let filtered = [...resolutionsDb];

      if (params.search) {
        const q = params.search.toLowerCase();
        filtered = filtered.filter(
          (x) =>
            x.name.toLowerCase().includes(q) ||
            x.emp_id.toLowerCase().includes(q) ||
            x.position.toLowerCase().includes(q)
        );
      }

      if (params.status && params.status !== "all") {
        filtered = filtered.filter((x) => x.status === params.status);
      }

      return {
        data: filtered,
        total: filtered.length,
        statistics: {
          total_tickets: filtered.length,
          pending_count: filtered.filter(x => x.status === 'pending').length,
          approved_count: filtered.filter(x => x.status === 'approved').length,
          rejected_count: filtered.filter(x => x.status === 'rejected').length
        }
      };
    },

    resolveTicket: async (ticketId, status, comments = '') => {
      await new Promise((resolve) => setTimeout(resolve, 400));
      return {
        success: true,
        message: `Discrepancy ticket has been successfully marked as ${status}.`
      };
    },

    getYTDData: async (params = {}) => {
      await new Promise((resolve) => setTimeout(resolve, 400));
      return ytdStatsDb;
    }
  };
}
