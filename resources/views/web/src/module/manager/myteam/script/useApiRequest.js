export function useApiRequest() {
  // Mock Database of team members
  const mockDatabase = [
    {
      id: 1,
      emp_id: "EMP-0001",
      name: "Admin, Test D.",
      initials: "AT",
      avatar_bg: "bg-teal-500",
      level: "Rank and File",
      position: "Software Developer",
      shift: "8:00 AM - 5:00 PM",
      time_in: "07:58 AM",
      time_out: "05:35 PM",
      status: "present",
      resolution: "Complete Logs"
    },
    {
      id: 2,
      emp_id: "EMP-0002",
      name: "Johnson, Sarah L.",
      initials: "SJ",
      avatar_bg: "bg-purple-500",
      level: "Supervisor",
      position: "Senior UX Designer",
      shift: "9:00 AM - 6:00 PM",
      time_in: "09:15 AM",
      time_out: null,
      status: "late",
      resolution: "Pending Out"
    },
    {
      id: 3,
      emp_id: "EMP-0003",
      name: "Chen, Michael R.",
      initials: "MC",
      avatar_bg: "bg-blue-500",
      level: "Manager",
      position: "Product Manager",
      shift: "8:00 AM - 5:00 PM",
      time_in: "07:45 AM",
      time_out: "05:15 PM",
      status: "present",
      resolution: "Complete Logs"
    },
    {
      id: 4,
      emp_id: "EMP-0004",
      name: "Davis, Emily K.",
      initials: "ED",
      avatar_bg: "bg-rose-500",
      level: "Rank and File",
      position: "QA Engineer",
      shift: "8:00 AM - 5:00 PM",
      time_in: null,
      time_out: null,
      status: "absent",
      resolution: "No Logs"
    },
    {
      id: 5,
      emp_id: "EMP-0005",
      name: "Wilson, James P.",
      initials: "JW",
      avatar_bg: "bg-amber-500",
      level: "Rank and File",
      position: "DevOps Engineer",
      shift: "10:00 AM - 7:00 PM",
      time_in: null,
      time_out: null,
      status: "leave",
      resolution: "On Official Leave"
    },
    {
      id: 6,
      emp_id: "EMP-0006",
      name: "Taylor, Jessica M.",
      initials: "JT",
      avatar_bg: "bg-indigo-500",
      level: "Specialist",
      position: "HR Specialist",
      shift: "8:00 AM - 5:00 PM",
      time_in: "07:55 AM",
      time_out: "05:00 PM",
      status: "present",
      resolution: "Complete Logs"
    },
    {
      id: 7,
      emp_id: "EMP-0007",
      name: "Miller, David A.",
      initials: "DM",
      avatar_bg: "bg-emerald-500",
      level: "Rank and File",
      position: "Marketing Coordinator",
      shift: "9:00 AM - 6:00 PM",
      time_in: "08:58 AM",
      time_out: null,
      status: "present",
      resolution: "Active Session"
    },
    {
      id: 8,
      emp_id: "EMP-0008",
      name: "Robert, Wilson F.",
      initials: "RW",
      avatar_bg: "bg-orange-500",
      level: "Rank and File",
      position: "Support Engineer",
      shift: "8:00 AM - 5:00 PM",
      time_in: null,
      time_out: null,
      status: "leave",
      resolution: "On Sick Leave"
    },
    {
      id: 9,
      emp_id: "EMP-0009",
      name: "Garcia, Maria C.",
      initials: "MG",
      avatar_bg: "bg-cyan-500",
      level: "Rank and File",
      position: "Frontend Developer",
      shift: "9:00 AM - 6:00 PM",
      time_in: "09:22 AM",
      time_out: null,
      status: "late",
      resolution: "Active Session"
    },
    {
      id: 10,
      emp_id: "EMP-0010",
      name: "Anderson, Thomas Q.",
      initials: "TA",
      avatar_bg: "bg-slate-500",
      level: "Rank and File",
      position: "Backend Developer",
      shift: "8:00 AM - 5:00 PM",
      time_in: "07:50 AM",
      time_out: "05:10 PM",
      status: "present",
      resolution: "Complete Logs"
    },
    {
      id: 11,
      emp_id: "EMP-0011",
      name: "Martinez, Ana J.",
      initials: "AM",
      avatar_bg: "bg-pink-500",
      level: "Supervisor",
      position: "Data Scientist",
      shift: "8:00 AM - 5:00 PM",
      time_in: "07:59 AM",
      time_out: "05:05 PM",
      status: "present",
      resolution: "Complete Logs"
    },
    {
      id: 12,
      emp_id: "EMP-0012",
      name: "Robinson, Christopher H.",
      initials: "CR",
      avatar_bg: "bg-violet-500",
      level: "Rank and File",
      position: "Security Analyst",
      shift: "8:00 AM - 5:00 PM",
      time_in: null,
      time_out: null,
      status: "absent",
      resolution: "No Logs"
    }
  ];

  return {
    getAttendanceToday: async (params = {}) => {
      // Simulate network request delay
      await new Promise(resolve => setTimeout(resolve, 400));

      const { search = "", status = "", page = 1, limit = 10 } = params;

      // Filter
      let filtered = [...mockDatabase];

      if (search) {
        const query = search.toLowerCase();
        filtered = filtered.filter(
          item =>
            item.name.toLowerCase().includes(query) ||
            item.emp_id.toLowerCase().includes(query) ||
            item.position.toLowerCase().includes(query)
        );
      }

      if (status && status !== "all") {
        filtered = filtered.filter(item => item.status === status);
      }

      // Statistics totals (based on unfiltered database for general dashboard state)
      const statistics = {
        total: mockDatabase.length,
        present: mockDatabase.filter(item => item.status === "present").length,
        late: mockDatabase.filter(item => item.status === "late").length,
        absent: mockDatabase.filter(item => item.status === "absent").length,
        leave: mockDatabase.filter(item => item.status === "leave").length
      };

      // Pagination
      const total = filtered.length;
      let paginatedData = [];

      if (limit === "all") {
        paginatedData = filtered;
      } else {
        const limitVal = parseInt(limit, 10);
        const startIndex = (page - 1) * limitVal;
        paginatedData = filtered.slice(startIndex, startIndex + limitVal);
      }

      return {
        data: paginatedData,
        total,
        statistics
      };
    },

    getEmployeesList: async () => {
      await new Promise(resolve => setTimeout(resolve, 200));

      // Map to standard employee format expected by details selectors
      const employees = mockDatabase.map(emp => ({
        empid: emp.emp_id,
        fullname: emp.name,
        position: emp.position,
        unit: emp.level === "Manager" || emp.level === "Supervisor" ? "Management Office" : "Engineering Unit",
        profile: null,
        status: emp.status === "absent" ? 0 : 1, // active / inactive
        employee_type: emp.level === "Rank and File" ? "Regular" : "Contractual"
      }));

      return {
        employees,
        count: employees.length
      };
    },

    getTimesheetDetails: async (params = {}) => {
      // Simulate network request delay
      await new Promise(resolve => setTimeout(resolve, 400));

      const empid = params.empid || "EMP-0001";
      const from = params.from || "2026-06-01";
      const to = params.to || "2026-06-15";

      // Find matching employee
      const matchEmp = mockDatabase.find(e => e.emp_id === empid) || mockDatabase[0];

      const employee = {
        empid: matchEmp.emp_id,
        fullname: matchEmp.name,
        position: matchEmp.position,
        unit: matchEmp.level === "Manager" || matchEmp.level === "Supervisor" ? "Management Office" : "Engineering Unit",
        profile: null,
        status: matchEmp.status === "absent" ? 0 : 1
      };

      // Date generation loop
      const startDate = new Date(from);
      const endDate = new Date(to);
      const records = [];

      let currentDate = new Date(startDate);
      const months = ["JAN", "FEB", "MAR", "APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV", "DEC"];

      while (currentDate <= endDate) {
        const year = currentDate.getFullYear();
        const monthNum = currentDate.getMonth();
        const dateNum = currentDate.getDate();
        
        const dateString = `${year}-${String(monthNum + 1).padStart(2, "0")}-${String(dateNum).padStart(2, "0")}`;
        const dayOfWeek = currentDate.getDay(); // 0 = Sun, 6 = Sat
        
        const monthstr = months[monthNum];
        const daynum = String(dateNum).padStart(2, "0");

        let status = "W"; // Working by default
        let shift = matchEmp.shift;
        let timein = null;
        let timeout = null;
        let whrs = { hrs: "8.00" };
        let acthrs = null;
        let excess = null;
        let late = null;
        let ut = null;
        let np = null;
        let npot = null;
        let ot = null;
        let absent = 0;
        
        // Applications details mock
        let application = {
          leave: null,
          cs: null,
          aa: null,
          ot: null,
          obt: null
        };

        if (dayOfWeek === 0 || dayOfWeek === 6) {
          // Weekend (Rest Day)
          status = "N";
          shift = "Rest Day";
          whrs = { hrs: "0.00" };
        } else {
          // Weekday working
          // Introduce mock deviations to make timesheet data rich
          const dateSeed = dateNum % 7;
          
          if (dateSeed === 1) {
            // Late Arrival day
            timein = "08:24 AM";
            timeout = "05:00 PM";
            acthrs = { hrs: "7.60" };
            late = { hrs: "0.40" };
          } else if (dateSeed === 3) {
            // Overtime Approved day
            timein = "07:52 AM";
            timeout = "07:30 PM";
            acthrs = { hrs: "8.00" };
            ot = { hrs: "2.50" };
            excess = { hrs: "2.50" };
            application.ot = {
              status: 1,
              statusStr: "Approved",
              planhrs: 2.50
            };
          } else if (dateSeed === 5 && dateNum % 2 === 0) {
            // Absent with Leave
            status = "W";
            whrs = { hrs: "8.00" };
            absent = 1;
            application.leave = {
              status: 1,
              statusStr: "Approved",
              type: "Sick Leave",
              hrs: "8"
            };
          } else if (dateSeed === 0) {
            // Change Shift approved
            timein = "10:02 AM";
            timeout = "07:05 PM";
            acthrs = { hrs: "8.00" };
            shift = "8:00 AM - 5:00 PM";
            application.cs = {
              status: 1,
              statusStr: "Approved",
              newshift_str: "10:00 AM - 7:00 PM"
            };
          } else {
            // Standard Present Day
            timein = "07:56 AM";
            timeout = "05:02 PM";
            acthrs = { hrs: "8.00" };
          }
        }

        records.push({
          date: dateString,
          monthstr,
          daynum,
          status,
          shift,
          whrs,
          timein,
          timeout,
          acthrs,
          excess,
          late,
          ut,
          np,
          npot,
          ot,
          absent,
          application
        });

        currentDate.setDate(currentDate.getDate() + 1);
      }

      // Compute Grand Totals
      const totalRegHrs = records.reduce((sum, r) => sum + (r.status === "W" && !r.application?.leave ? 8.00 : 0.00), 0).toFixed(2);
      const totalActHrs = records.reduce((sum, r) => sum + (r.acthrs ? parseFloat(r.acthrs.hrs) : 0.00), 0).toFixed(2);
      const totalOtHrs = records.reduce((sum, r) => sum + (r.ot ? parseFloat(r.ot.hrs) : 0.00), 0).toFixed(2);
      const totalLateHrs = records.reduce((sum, r) => sum + (r.late ? parseFloat(r.late.hrs) : 0.00), 0).toFixed(2);
      const totalUtHrs = records.reduce((sum, r) => sum + (r.ut ? parseFloat(r.ut.hrs) : 0.00), 0).toFixed(2);
      const totalAbsent = records.reduce((sum, r) => sum + r.absent, 0);

      const grandtotal = {
        reghrs: totalRegHrs,
        acthrs: totalActHrs,
        ot: totalOtHrs,
        late: totalLateHrs,
        ut: totalUtHrs,
        absent: String(totalAbsent),
        excess: totalOtHrs,
        np: "0.00",
        npot: "0.00"
      };

      return {
        period: {
          period_start: from,
          period_end: to,
          check_period_flag: 0
        },
        timesheets: {
          employee,
          grandtotal,
          timesheet_records: records
        }
      };
    },

    getRecentFilings: async () => {
      await new Promise(resolve => setTimeout(resolve, 300));
      return {
        data: [
          {
            id: 101,
            emp_id: "EMP-0001",
            name: "Admin, Test D.",
            initials: "AT",
            avatar_bg: "bg-teal-500",
            request_type: "leave",
            details: "Sick Leave (8.00 hrs) on 2026-06-25",
            status: 1, // Approved
            status_str: "Approved",
            created_at: "2026-06-25 09:30 AM"
          },
          {
            id: 102,
            emp_id: "EMP-0002",
            name: "Johnson, Sarah L.",
            initials: "SJ",
            avatar_bg: "bg-purple-500",
            request_type: "ot",
            details: "Overtime (2.50 hrs) on 2026-06-28",
            status: 0, // Pending
            status_str: "Pending",
            created_at: "2026-06-28 02:15 PM"
          },
          {
            id: 103,
            emp_id: "EMP-0003",
            name: "Chen, Michael R.",
            initials: "MC",
            avatar_bg: "bg-blue-500",
            request_type: "cs",
            details: "Change Shift to 10:00 AM - 7:00 PM on 2026-06-29",
            status: 0, // Pending
            status_str: "Pending",
            created_at: "2026-06-29 08:00 AM"
          },
          {
            id: 104,
            emp_id: "EMP-0004",
            name: "Davis, Emily K.",
            initials: "ED",
            avatar_bg: "bg-rose-500",
            request_type: "aa",
            details: "Attendance Adjustment (IN 08:00 AM) on 2026-06-30",
            status: 1, // Approved
            status_str: "Approved",
            created_at: "2026-06-30 08:15 AM"
          }
        ]
      };
    },

    generateSchedule: async (params = {}) => {
      await new Promise(resolve => setTimeout(resolve, 400));
      const { type, date } = params;
      const start = new Date(date?.startDate || "2026-06-01");
      const end = new Date(date?.endDate || date?.startDate || "2026-06-01");

      if (type === 'ot') {
        return {
          type: 'ot',
          generated_events: {
            title: "08:00 AM - 05:00 PM",
            stime: "17:00",
            etime: "19:00",
            planhrs: "2h",
            remarks: ""
          }
        };
      }

      const generated = [];
      const current = new Date(start);
      while (current <= end) {
        const formattedDate = current.toISOString().split('T')[0];
        
        if (type === 'cs') {
          generated.push({
            start: formattedDate,
            title: "08:00 AM - 05:00 PM",
            newshift: ""
          });
        } else if (type === 'aa') {
          generated.push({
            start: formattedDate,
            title: "08:00 AM - 05:00 PM",
            timein: "",
            timeout: "",
            break: 60
          });
        } else if (type === 'obt') {
          generated.push({
            start: formattedDate,
            title: "08:00 AM - 05:00 PM",
            reghrs: 8,
            period: 1,
            stime: "08:00",
            ftime: "17:00",
            breakin: "12:00",
            breakout: "13:00",
            origstime: "08:00",
            origftime: "17:00",
            origreghrs: 8
          });
        }

        current.setDate(current.getDate() + 1);
      }

      return {
        type,
        generated_events: generated,
        shifts: [
          { id: 1, text: "08:00 AM - 05:00 PM" },
          { id: 2, text: "10:00 AM - 07:00 PM" },
          { id: 3, text: "10:00 PM - 07:00 AM" }
        ]
      };
    },

    getLeavesCredit: async (params = {}) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      return {
        data: [
          { idleave: 1, leavetype: "Sick Leave", pending: 0, used: 2, balance: 13, color: "#e63757", entitle: 15 },
          { idleave: 2, leavetype: "Vacation Leave", pending: 1, used: 4, balance: 10, color: "#008080", entitle: 15 },
          { idleave: 3, leavetype: "Emergency Leave", pending: 0, used: 1, balance: 4, color: "#ea6f4e", entitle: 5 },
          { idleave: 4, leavetype: "Maternity/Paternity Leave", pending: 0, used: 0, balance: 5, color: "#854d0e", entitle: 5 }
        ],
        from: 1,
        to: 4,
        total: 4,
        current_page: 1,
        last_page: 1
      };
    },

    submitFilingOnBehalf: async (payload = {}) => {
      await new Promise(resolve => setTimeout(resolve, 500));
      // Basic validation checks
      if (!payload.emp_id || !payload.request_type) {
        throw new Error("Missing required parameters for filing");
      }
      return {
        success: true,
        message: "Request submitted successfully on behalf of team member"
      };
    }
  };
}
