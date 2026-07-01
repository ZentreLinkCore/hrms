export function useApiRequest() {
  const scheduleDays = [
    {
      date: '2026-07-01',
      label: 'Wed',
      day: '01',
      shift: 'Day Shift',
      coverage: '98%',
      count: 24,
      highlight: true,
      color: 'emerald'
    },
    {
      date: '2026-07-02',
      label: 'Thu',
      day: '02',
      shift: 'Evening Shift',
      coverage: '91%',
      count: 18,
      color: 'blue'
    },
    {
      date: '2026-07-03',
      label: 'Fri',
      day: '03',
      shift: 'Night Shift',
      coverage: '96%',
      count: 16,
      color: 'indigo'
    },
    {
      date: '2026-07-04',
      label: 'Sat',
      day: '04',
      shift: 'Rest Day',
      coverage: '88%',
      count: 12,
      color: 'slate'
    },
    {
      date: '2026-07-05',
      label: 'Sun',
      day: '05',
      shift: 'Flex Shift',
      coverage: '94%',
      count: 14,
      color: 'amber'
    },
    {
      date: '2026-07-06',
      label: 'Mon',
      day: '06',
      shift: 'Day Shift',
      coverage: '97%',
      count: 22,
      color: 'emerald'
    },
    {
      date: '2026-07-07',
      label: 'Tue',
      day: '07',
      shift: 'Evening Shift',
      coverage: '92%',
      count: 20,
      color: 'blue'
    }
  ];

  const assignments = [
    { id: 1, employee: 'Mina Cruz', role: 'Operations Lead', shift: 'Day Shift', date: '2026-07-01', status: 'confirmed' },
    { id: 2, employee: 'Ralph Reyes', role: 'Front Desk', shift: 'Evening Shift', date: '2026-07-02', status: 'pending' },
    { id: 3, employee: 'Lian Santos', role: 'Night Monitor', shift: 'Night Shift', date: '2026-07-03', status: 'confirmed' },
    { id: 4, employee: 'Tina Mendoza', role: 'Coverage Pool', shift: 'Rest Day', date: '2026-07-04', status: 'review' }
  ];

  const wait = (ms = 180) => new Promise((resolve) => setTimeout(resolve, ms));

  return {
    async getSchedule(params = {}) {
      await wait();
      const search = String(params.search || '').trim().toLowerCase();
      const department = params.department || 'All';
      const filteredAssignments = assignments.filter((entry) => {
        const matchesSearch = !search || `${entry.employee} ${entry.role}`.toLowerCase().includes(search);
        const matchesDepartment = department === 'All' || entry.role.toLowerCase().includes(department.toLowerCase());
        return matchesSearch && matchesDepartment;
      });

      return {
        success: true,
        data: {
          days: scheduleDays,
          assignments: filteredAssignments
        }
      };
    },

    async getStats() {
      await wait(120);
      return {
        success: true,
        data: {
          activeSchedules: 24,
          coverageRate: '95%',
          pendingSwaps: 7,
          nextPublish: '08:00 AM'
        }
      };
    }
  };
}
