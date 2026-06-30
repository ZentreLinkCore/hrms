// In-memory persistent mock database for staff scheduler
const MOCK_EMPLOYEES = [
  { id: 'EMP-001', name: 'Maria Santos', avatar: '', position: 'Lead Engineer', department: 'Engineering' },
  { id: 'EMP-002', name: 'John Dela Cruz', avatar: '', position: 'Senior Developer', department: 'Engineering' },
  { id: 'EMP-003', name: 'Anna Reyes', avatar: '', position: 'UI/UX Designer', department: 'Design' },
  { id: 'EMP-004', name: 'Carlos Mendoza', avatar: '', position: 'QA Engineer', department: 'QA' },
  { id: 'EMP-005', name: 'Lisa Park', avatar: '', position: 'Frontend Developer', department: 'Engineering' },
  { id: 'EMP-006', name: 'Michael Sy', avatar: '', position: 'DevOps Specialist', department: 'Engineering' },
  { id: 'EMP-007', name: 'Sarah Garcia', avatar: '', position: 'Project Coordinator', department: 'Product' },
  { id: 'EMP-008', name: 'David Lim', avatar: '', position: 'Database Admin', department: 'Engineering' },
];

const MOCK_SHIFTS = [
  { id: 1, name: 'Morning Shift', code: 'MORN', timeRange: '08:00 AM – 05:00 PM', color: 'bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-400 border border-blue-200' },
  { id: 2, name: 'Evening Shift', code: 'EVEN', timeRange: '02:00 PM – 11:00 PM', color: 'bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-400 border border-purple-200' },
  { id: 3, name: 'Night Shift', code: 'NIGH', timeRange: '10:00 PM – 07:00 AM', color: 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 border border-indigo-200' },
  { id: 4, name: 'WFH Shift', code: 'WFH', timeRange: '09:00 AM – 06:00 PM', color: 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-400 border border-teal-200' },
  { id: 5, name: 'Rest Day', code: 'REST', timeRange: 'OFF', color: 'bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200' },
  { id: 6, name: 'On Leave', code: 'LEAV', timeRange: 'ALL DAY', color: 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border border-rose-200' },
];

const MOCK_LOCATIONS = [
  { id: 1, name: 'Main Office' },
  { id: 2, name: 'Alabang HQ' },
  { id: 3, name: 'Client Onsite' },
  { id: 4, name: 'Remote' }
];

// Initialize mock roster data for June 2026
const initialRoster = {};

MOCK_EMPLOYEES.forEach((emp) => {
  initialRoster[emp.id] = {};
  // Create schedule patterns for dates between June 1st and June 30th, 2026
  for (let d = 1; d <= 30; d++) {
    const dayStr = `2026-06-${d < 10 ? '0' + d : d}`;
    const dateObj = new Date(dayStr);
    const dayOfWeek = dateObj.getDay(); // 0 is Sunday, 6 is Saturday
    
    let shiftCode = 'MORN';
    // Weekends are Rest Days by default
    if (dayOfWeek === 0 || dayOfWeek === 6) {
      shiftCode = 'REST';
    } else {
      // Rotate other shifts
      const idx = (emp.name.charCodeAt(0) + d) % 3;
      shiftCode = ['MORN', 'EVEN', 'WFH'][idx];
    }
    
    // Add leave mock for specific employees
    if (emp.id === 'EMP-003' && d >= 15 && d <= 17) {
      shiftCode = 'LEAV';
    }
    
    const shift = MOCK_SHIFTS.find((s) => s.code === shiftCode);
    initialRoster[emp.id][dayStr] = {
      shiftCode: shift.code,
      shiftName: shift.name,
      timeRange: shift.timeRange,
      location: shiftCode === 'REST' ? 'OFF' : (shiftCode === 'WFH' ? 'Remote' : 'Main Office'),
      status: 'Published',
      notes: '',
      supervisor: 'James Harrison'
    };
  }
});

// Deep clone helper
const clone = (obj) => JSON.parse(JSON.stringify(obj));

const rosterDb = clone(initialRoster);

export function useApiRequest() {
  return {
    getRosterData: async (params = {}) => {
      // Simulate network lag
      await new Promise((resolve) => setTimeout(resolve, 300));
      
      const search = (params.search || '').trim().toLowerCase();
      const dept = (params.department || '').trim().toLowerCase();
      
      let filteredEmployees = MOCK_EMPLOYEES;
      if (search) {
        filteredEmployees = filteredEmployees.filter(
          (e) => e.name.toLowerCase().includes(search) || e.id.toLowerCase().includes(search) || e.position.toLowerCase().includes(search)
        );
      }
      if (dept && dept !== 'all') {
        filteredEmployees = filteredEmployees.filter((e) => e.department.toLowerCase() === dept);
      }
      
      const page = params.page || 1;
      const entries = params.entries || 10;
      const total = filteredEmployees.length;
      const lastPage = Math.ceil(total / entries);
      
      const paginatedEmployees = filteredEmployees.slice((page - 1) * entries, page * entries);
      
      // Build response roster containing only matched employees
      const matchedRoster = {};
      paginatedEmployees.forEach((emp) => {
        matchedRoster[emp.id] = rosterDb[emp.id] || {};
      });
      
      return {
        employees: paginatedEmployees,
        roster: matchedRoster,
        pagination: {
          current_page: page,
          last_page: lastPage,
          total: total,
          per_page: entries
        }
      };
    },

    getMetrics: async (params = {}) => {
      const activeDate = params.date || '2026-06-19';
      let totalScheduled = 0;
      let workingToday = 0;
      let onLeave = 0;
      let restDay = 0;
      let missingSchedule = 0;
      
      MOCK_EMPLOYEES.forEach((emp) => {
        const schedule = rosterDb[emp.id]?.[activeDate];
        if (schedule) {
          totalScheduled++;
          if (schedule.shiftCode === 'REST') {
            restDay++;
          } else if (schedule.shiftCode === 'LEAV') {
            onLeave++;
          } else {
            workingToday++;
          }
        } else {
          missingSchedule++;
        }
      });
      
      return {
        totalScheduled,
        workingToday,
        onLeave,
        restDay,
        missingSchedule,
        openShifts: 2
      };
    },

    getShifts: async () => {
      return {
        shifts: MOCK_SHIFTS
      };
    },

    getLocations: async () => {
      return {
        locations: MOCK_LOCATIONS
      };
    },

    saveShiftAssignment: async (employeeId, date, shiftData) => {
      await new Promise((resolve) => setTimeout(resolve, 200));
      if (!rosterDb[employeeId]) {
        rosterDb[employeeId] = {};
      }
      
      const targetShift = MOCK_SHIFTS.find((s) => s.name === shiftData.shiftName || s.code === shiftData.shiftCode);
      
      rosterDb[employeeId][date] = {
        shiftCode: targetShift ? targetShift.code : 'MORN',
        shiftName: targetShift ? targetShift.name : shiftData.shiftName,
        timeRange: targetShift ? targetShift.timeRange : '08:00 AM – 05:00 PM',
        location: shiftData.location || 'Main Office',
        status: shiftData.status || 'Draft',
        notes: shiftData.notes || '',
        supervisor: shiftData.supervisor || 'James Harrison'
      };
      
      return { success: true };
    },

    deleteShiftAssignment: async (employeeId, date) => {
      await new Promise((resolve) => setTimeout(resolve, 150));
      if (rosterDb[employeeId]?.[date]) {
        delete rosterDb[employeeId][date];
      }
      return { success: true };
    },

    swapShifts: async (empId1, date1, empId2, date2) => {
      await new Promise((resolve) => setTimeout(resolve, 300));
      
      const s1 = rosterDb[empId1]?.[date1];
      const s2 = rosterDb[empId2]?.[date2];
      
      if (!s1 && !s2) {
        return { success: false, error: 'Both schedule cells are empty.' };
      }
      
      const val1 = s1 ? clone(s1) : null;
      const val2 = s2 ? clone(s2) : null;
      
      // Perform swap
      if (val2) {
        rosterDb[empId1][date1] = val2;
      } else {
        delete rosterDb[empId1][date1];
      }
      
      if (val1) {
        rosterDb[empId2][date2] = val1;
      } else {
        delete rosterDb[empId2][date2];
      }
      
      return { success: true };
    },

    publishDraftSchedules: async (startDate, endDate) => {
      await new Promise((resolve) => setTimeout(resolve, 400));
      let count = 0;
      Object.keys(rosterDb).forEach((empId) => {
        Object.keys(rosterDb[empId]).forEach((date) => {
          if (date >= startDate && date <= endDate) {
            if (rosterDb[empId][date].status === 'Draft') {
              rosterDb[empId][date].status = 'Published';
              count++;
            }
          }
        });
      });
      return { success: true, count };
    },

    parseRosterFile: async (fileName, fileContent) => {
      await new Promise((resolve) => setTimeout(resolve, 800));
      
      const mockParsedSchedules = [
        { row: 2, empId: 'EMP-001', name: 'Maria Santos', date: '2026-06-22', shiftCode: 'MORN', shiftName: 'Morning Shift', location: 'Main Office', status: 'valid', message: 'Valid row' },
        { row: 3, empId: 'EMP-002', name: 'John Dela Cruz', date: '2026-06-22', shiftCode: 'EVEN', shiftName: 'Evening Shift', location: 'Main Office', status: 'valid', message: 'Valid row' },
        { row: 4, empId: 'EMP-003', name: 'Anna Reyes', date: '2026-06-22', shiftCode: 'REST', shiftName: 'Rest Day', location: 'OFF', status: 'valid', message: 'Valid row' },
        { row: 5, empId: 'EMP-999', name: 'Unknown Employee', date: '2026-06-22', shiftCode: 'MORN', shiftName: 'Morning Shift', location: 'Main Office', status: 'error', message: 'Employee ID EMP-999 does not exist' },
        { row: 6, empId: 'EMP-004', name: 'Carlos Mendoza', date: '2026-06-22', shiftCode: 'XYZ', shiftName: 'Unknown Shift', location: 'Main Office', status: 'error', message: 'Invalid Shift Code: XYZ' },
        { row: 7, empId: 'EMP-005', name: 'Lisa Park', date: '2026-06-22', shiftCode: 'LEAV', shiftName: 'On Leave', location: 'OFF', status: 'warning', message: 'Overlap: Employee already has approved leave on this date' },
        { row: 8, empId: 'EMP-006', name: 'Michael Sy', date: '2026-06-23', shiftCode: 'NIGH', shiftName: 'Night Shift', location: 'Alabang HQ', status: 'valid', message: 'Valid row' },
        { row: 9, empId: 'EMP-007', name: 'Sarah Garcia', date: '2026-06-23', shiftCode: 'WFH', shiftName: 'WFH Shift', location: 'Remote', status: 'valid', message: 'Valid row' }
      ];
      
      const errorCount = mockParsedSchedules.filter((s) => s.status === 'error').length;
      const warningCount = mockParsedSchedules.filter((s) => s.status === 'warning').length;
      const successCount = mockParsedSchedules.filter((s) => s.status === 'valid').length;
      
      return {
        success: true,
        data: mockParsedSchedules,
        summary: {
          totalRows: mockParsedSchedules.length,
          successCount,
          errorCount,
          warningCount
        }
      };
    },

    saveBulkRoster: async (schedules = []) => {
      await new Promise((resolve) => setTimeout(resolve, 500));
      let saved = 0;
      schedules.forEach((item) => {
        if (item.status !== 'error') {
          if (!rosterDb[item.empId]) {
            rosterDb[item.empId] = {};
          }
          const targetShift = MOCK_SHIFTS.find((s) => s.code === item.shiftCode);
          rosterDb[item.empId][item.date] = {
            shiftCode: item.shiftCode,
            shiftName: targetShift ? targetShift.name : item.shiftName,
            timeRange: targetShift ? targetShift.timeRange : '08:00 AM – 05:00 PM',
            location: item.location || 'Main Office',
            status: 'Published',
            notes: 'Bulk Uploaded',
            supervisor: 'James Harrison'
          };
          saved++;
        }
      });
      return { success: true, count: saved };
    }
  };
}
