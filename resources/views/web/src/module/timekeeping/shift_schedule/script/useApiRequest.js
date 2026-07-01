export function useApiRequest() {
  const shifts = [
    {
      id: 'SH-001',
      code: 'DAY',
      name: 'Day Shift',
      startTime: '08:00',
      endTime: '17:00',
      regularHours: 8,
      breakStart: '12:00',
      breakEnd: '13:00',
      breakMinutes: 60,
      color: 'emerald',
      isNightShift: false,
      status: 'active',
      assignedEmployees: 142,
      updatedAt: '2026-06-15T08:00:00Z'
    },
    {
      id: 'SH-002',
      code: 'EVE',
      name: 'Evening Shift',
      startTime: '14:00',
      endTime: '22:00',
      regularHours: 8,
      breakStart: '18:00',
      breakEnd: '18:30',
      breakMinutes: 30,
      color: 'blue',
      isNightShift: false,
      status: 'active',
      assignedEmployees: 89,
      updatedAt: '2026-06-16T07:30:00Z'
    },
    {
      id: 'SH-003',
      code: 'NIGHT',
      name: 'Night Shift',
      startTime: '22:00',
      endTime: '06:00',
      regularHours: 8,
      breakStart: '02:00',
      breakEnd: '02:30',
      breakMinutes: 30,
      color: 'indigo',
      isNightShift: true,
      status: 'active',
      assignedEmployees: 64,
      updatedAt: '2026-06-14T10:00:00Z'
    },
    {
      id: 'SH-004',
      code: 'REST',
      name: 'Rest Day',
      startTime: '00:00',
      endTime: '00:00',
      regularHours: 0,
      breakStart: '00:00',
      breakEnd: '00:00',
      breakMinutes: 0,
      color: 'slate',
      isNightShift: false,
      status: 'active',
      assignedEmployees: 18,
      updatedAt: '2026-06-12T04:15:00Z'
    },
    {
      id: 'SH-005',
      code: 'FLEX',
      name: 'Flex Shift',
      startTime: '09:00',
      endTime: '18:00',
      regularHours: 8,
      breakStart: '13:00',
      breakEnd: '13:30',
      breakMinutes: 30,
      color: 'emerald',
      isNightShift: false,
      status: 'inactive',
      assignedEmployees: 27,
      updatedAt: '2026-06-10T15:45:00Z'
    },
    {
      id: 'SH-006',
      code: 'ONCALL',
      name: 'On-Call',
      startTime: '20:00',
      endTime: '23:00',
      regularHours: 3,
      breakStart: '22:00',
      breakEnd: '22:15',
      breakMinutes: 15,
      color: 'amber',
      isNightShift: false,
      status: 'active',
      assignedEmployees: 12,
      updatedAt: '2026-06-09T09:20:00Z'
    }
  ];

  const policy = {
    defaultRestDayShiftId: 'SH-004',
    gracePeriodMinutes: 10,
    minBreakDuration: 30,
    autoFlagNightShifts: false
  };

  const wait = (ms = 220) => new Promise((resolve) => setTimeout(resolve, ms));

  const getTimeBand = (shift) => {
    if (shift?.isNightShift || shift?.color === 'indigo') return 'Night';
    if (shift?.color === 'blue') return 'Evening';
    if (shift?.color === 'slate') return 'Rest';
    if (shift?.name?.toLowerCase().includes('rest')) return 'Rest';
    return 'Day';
  };

  return {
    async getShifts(params = {}) {
      await wait();
      const search = String(params.search || '').trim().toLowerCase();
      const status = params.status || 'All';
      const timeBand = params.timeBand || 'All';
      const page = Number(params.page || 1);
      const perPage = Number(params.perPage || 10);

      const filtered = shifts.filter((shift) => {
        const matchesSearch = !search || `${shift.code} ${shift.name}`.toLowerCase().includes(search);
        const matchesStatus = status === 'All' || shift.status === status.toLowerCase();
        const matchesBand = timeBand === 'All' || getTimeBand(shift) === timeBand;
        return matchesSearch && matchesStatus && matchesBand;
      });

      const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
      const safePage = Math.min(page, totalPages);
      const startIndex = (safePage - 1) * perPage;
      const paged = filtered.slice(startIndex, startIndex + perPage);

      return {
        success: true,
        data: paged,
        pagination: {
          current_page: safePage,
          last_page: totalPages,
          total: filtered.length,
          per_page: perPage,
          from: filtered.length ? startIndex + 1 : 0,
          to: Math.min(startIndex + perPage, filtered.length)
        }
      };
    },

    async getStats() {
      await wait(120);
      const active = shifts.filter((shift) => shift.status === 'active').length;
      const night = shifts.filter((shift) => shift.isNightShift || shift.color === 'indigo').length;
      const rest = shifts.filter((shift) => shift.color === 'slate').length;
      return {
        success: true,
        data: {
          activeShiftTemplates: active,
          nightShiftTemplates: night,
          employeesOnDefaultSchedule: 118,
          restDayTemplates: rest
        }
      };
    },

    async getPolicy() {
      await wait(100);
      return { success: true, data: { ...policy } };
    },

    async updatePolicy(payload) {
      await wait(160);
      Object.assign(policy, payload);
      return { success: true, data: { ...policy } };
    },

    async createShift(payload) {
      await wait(180);
      const created = {
        ...payload,
        id: `SH-${String(shifts.length + 1).padStart(3, '0')}`,
        status: payload.status || 'active',
        assignedEmployees: 0,
        updatedAt: new Date().toISOString()
      };
      shifts.unshift(created);
      return { success: true, data: created };
    },

    async updateShift(id, payload) {
      await wait(180);
      const current = shifts.find((shift) => shift.id === id);
      if (!current) {
        return { success: false, message: 'Shift template not found.' };
      }
      Object.assign(current, { ...payload, id, updatedAt: new Date().toISOString() });
      return { success: true, data: current };
    },

    async toggleShiftStatus(id) {
      await wait(140);
      const current = shifts.find((shift) => shift.id === id);
      if (!current) {
        return { success: false, message: 'Shift template not found.' };
      }
      current.status = current.status === 'active' ? 'inactive' : 'active';
      current.updatedAt = new Date().toISOString();
      return { success: true, data: current };
    },

    async duplicateShift(id) {
      await wait(180);
      const current = shifts.find((shift) => shift.id === id);
      if (!current) {
        return { success: false, message: 'Shift template not found.' };
      }
      const duplicate = {
        ...current,
        id: `SH-${String(shifts.length + 1).padStart(3, '0')}`,
        code: `${current.code}-COPY`,
        name: `${current.name} Copy`,
        assignedEmployees: 0,
        status: 'active',
        updatedAt: new Date().toISOString()
      };
      shifts.unshift(duplicate);
      return { success: true, data: duplicate };
    }
  };
}
