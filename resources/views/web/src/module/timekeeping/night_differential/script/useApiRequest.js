// API request layer for Night Differential module (mock)

let mockPolicy = {
  nightStart: '22:00',
  nightEnd: '06:00',
  standardRate: 10,
  restDaySpecialRate: 13,
  regularHolidayRate: 20,
  updatedAt: '2026-06-15T08:00:00Z'
};

let mockLogs = [
  {
    id: 'NSD-001',
    employeeId: 'EMP-2041',
    employeeName: 'Alexander Wright',
    department: 'Engineering',
    schedule: '22:00 – 06:00',
    punchIn: '2026-06-28 21:58',
    punchOut: '2026-06-29 06:02',
    calculatedHours: 8.07,
    overrideHours: null,
    status: 'audited',
    remarks: null
  },
  {
    id: 'NSD-002',
    employeeId: 'EMP-2110',
    employeeName: 'John Dela Cruz',
    department: 'Operations',
    schedule: '22:00 – 06:00',
    punchIn: '2026-06-28 22:15',
    punchOut: '2026-06-29 05:45',
    calculatedHours: 7.5,
    overrideHours: 8.0,
    status: 'overridden',
    remarks: 'Biometric gap — manual adjustment approved'
  },
  {
    id: 'NSD-003',
    employeeId: 'EMP-2156',
    employeeName: 'Sarah Jenkins',
    department: 'Engineering',
    schedule: '22:00 – 06:00',
    punchIn: '2026-06-27 22:00',
    punchOut: '2026-06-28 06:00',
    calculatedHours: 8.0,
    overrideHours: null,
    status: 'audited',
    remarks: null
  },
  {
    id: 'NSD-004',
    employeeId: 'EMP-2188',
    employeeName: 'Carlos Lim',
    department: 'Sales',
    schedule: '22:00 – 06:00',
    punchIn: '2026-06-27 23:10',
    punchOut: '2026-06-28 06:05',
    calculatedHours: 6.92,
    overrideHours: null,
    status: 'pending',
    remarks: null
  },
  {
    id: 'NSD-005',
    employeeId: 'EMP-2093',
    employeeName: 'Maria Santos',
    department: 'HR & Admin',
    schedule: '22:00 – 06:00',
    punchIn: '2026-06-26 21:55',
    punchOut: '2026-06-27 06:10',
    calculatedHours: 8.25,
    overrideHours: null,
    status: 'recalculating',
    remarks: null
  },
  {
    id: 'NSD-006',
    employeeId: 'EMP-2201',
    employeeName: 'Jenny Park',
    department: 'Customer Support',
    schedule: '22:00 – 06:00',
    punchIn: '2026-06-26 22:30',
    punchOut: '2026-06-27 05:30',
    calculatedHours: 7.0,
    overrideHours: null,
    status: 'pending',
    remarks: null
  }
];

const departments = ['All', 'Engineering', 'Operations', 'Sales', 'HR & Admin', 'Customer Support', 'Finance'];

function delay(ms = 400) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}

export function useApiRequest() {
  return {
    getLogs: async ({ search = '', department = 'All', status = 'All' } = {}) => {
      await delay();
      let list = [...mockLogs];
      if (department && department !== 'All') {
        list = list.filter((l) => l.department === department);
      }
      if (status && status !== 'All') {
        list = list.filter((l) => l.status === status.toLowerCase());
      }
      if (search.trim()) {
        const q = search.toLowerCase();
        list = list.filter(
          (l) =>
            l.employeeName?.toLowerCase().includes(q) ||
            l.employeeId?.toLowerCase().includes(q) ||
            l.department?.toLowerCase().includes(q)
        );
      }
      return { success: true, data: list };
    },

    getStats: async () => {
      await delay(200);
      const effective = mockLogs.map((l) => l.overrideHours ?? l.calculatedHours);
      const totalHours = effective.reduce((s, h) => s + h, 0);
      const overridden = mockLogs.filter((l) => l.status === 'overridden').length;
      const monitored = new Set(mockLogs.map((l) => l.employeeId)).size;
      const avgPerShift = monitored ? totalHours / mockLogs.length : 0;
      return {
        success: true,
        data: {
          totalNsdHours: Math.round(totalHours * 100) / 100,
          monitoredEmployees: monitored,
          overriddenCases: overridden,
          avgNightHours: Math.round(avgPerShift * 100) / 100
        }
      };
    },

    getPolicy: async () => {
      await delay(200);
      return { success: true, data: { ...mockPolicy } };
    },

    updatePolicy: async (payload) => {
      await delay(600);
      mockPolicy = { ...mockPolicy, ...payload, updatedAt: new Date().toISOString() };
      return { success: true, data: { ...mockPolicy } };
    },

    overrideLog: async (id, { overrideHours, remarks }) => {
      await delay(500);
      const idx = mockLogs.findIndex((l) => l.id === id);
      if (idx === -1) return { success: false, message: 'Log not found' };
      mockLogs[idx] = {
        ...mockLogs[idx],
        overrideHours: Number(overrideHours),
        status: 'overridden',
        remarks
      };
      return { success: true, data: mockLogs[idx] };
    },

    recalculatePeriod: async () => {
      await delay(1500);
      mockLogs = mockLogs.map((l) =>
        l.status === 'recalculating'
          ? { ...l, status: 'audited', calculatedHours: Math.round((l.calculatedHours + 0.1) * 100) / 100 }
          : l.status === 'pending'
            ? { ...l, status: 'audited' }
            : l
      );
      return { success: true, message: 'NSD period recalculated.' };
    },

    getDepartments: async () => {
      await delay(100);
      return { success: true, data: departments };
    }
  };
}
