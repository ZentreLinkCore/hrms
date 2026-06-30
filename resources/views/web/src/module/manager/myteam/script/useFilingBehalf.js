import { ref, computed } from 'vue';

const MOCK_EMPLOYEES = [
  { id: 101, empid: 'EMP-001', fullname: 'Maria Santos', fname: 'Maria', department: 'Engineering' },
  { id: 102, empid: 'EMP-002', fullname: 'John Dela Cruz', fname: 'John', department: 'Operations' },
  { id: 103, empid: 'EMP-003', fullname: 'Anna Reyes', fname: 'Anna', department: 'HR' },
  { id: 104, empid: 'EMP-004', fullname: 'Carlos Mendoza', fname: 'Carlos', department: 'Finance' },
  { id: 105, empid: 'EMP-005', fullname: 'Lisa Park', fname: 'Lisa', department: 'Marketing' },
];

const MOCK_SHIFTS = [
  { id: 1, text: 'Day Shift (8:00 AM – 5:00 PM)' },
  { id: 2, text: 'Mid Shift (2:00 PM – 11:00 PM)' },
  { id: 3, text: 'Night Shift (10:00 PM – 7:00 AM)' },
];

const MOCK_FILINGS = [
  {
    id: 1,
    name: 'Maria Santos',
    emp_id: 'EMP-001',
    initials: 'MS',
    avatar_bg: 'bg-teal-500',
    request_type: 'cs',
    details: 'Shift change · Mar 3–5, 2026',
    created_at: 'Mar 1, 2026 10:30 AM',
    status: 0,
    status_str: 'Pending',
  },
  {
    id: 2,
    name: 'John Dela Cruz',
    emp_id: 'EMP-002',
    initials: 'JD',
    avatar_bg: 'bg-indigo-500',
    request_type: 'ot',
    details: 'Overtime · Mar 2, 2026 · 2.5 hrs',
    created_at: 'Feb 28, 2026 4:15 PM',
    status: 1,
    status_str: 'Approved',
  },
  {
    id: 3,
    name: 'Anna Reyes',
    emp_id: 'EMP-003',
    initials: 'AR',
    avatar_bg: 'bg-emerald-500',
    request_type: 'aa',
    details: 'Missed log · Feb 27, 2026',
    created_at: 'Feb 27, 2026 9:00 AM',
    status: 2,
    status_str: 'Declined',
  },
  {
    id: 4,
    name: 'Carlos Mendoza',
    emp_id: 'EMP-004',
    initials: 'CM',
    avatar_bg: 'bg-amber-500',
    request_type: 'obt',
    details: 'Client meeting · Mar 10, 2026',
    created_at: 'Feb 26, 2026 2:45 PM',
    status: 0,
    status_str: 'Pending',
  },
];

function enumerateDates(start, end) {
  const dates = [];
  let cur = new Date(start);
  const last = new Date(end);
  while (cur <= last) {
    dates.push(cur.toISOString().slice(0, 10));
    cur.setDate(cur.getDate() + 1);
  }
  return dates;
}

export function useFilingBehalf() {
  const isLoading = ref(false);
  const isSubmitting = ref(false);
  const isSmallSpinner = ref(false);

  const employees = ref([...MOCK_EMPLOYEES]);
  const selectedEmployee = ref(null);
  const searchQuery = ref('');
  const recentFilings = ref([...MOCK_FILINGS]);

  const requestType = ref('cs');
  const reason = ref('');
  const selectedDate = ref({ startDate: null, endDate: null });
  const generatedEvents = ref([]);
  const showGeneratedData = ref(false);
  const shiftsOption = ref([...MOCK_SHIFTS]);

  const validationErrors = ref({});

  const filteredEmployees = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    if (!q) return employees.value;
    return employees.value.filter(
      (e) =>
        e.fullname.toLowerCase().includes(q) ||
        e.empid.toLowerCase().includes(q) ||
        e.department?.toLowerCase().includes(q)
    );
  });

  const filingStats = computed(() => {
    const total = recentFilings.value.length;
    const pending = recentFilings.value.filter((f) => f.status === 0).length;
    const approved = recentFilings.value.filter((f) => f.status === 1).length;
    const declined = recentFilings.value.filter((f) => f.status === 2).length;
    return { total, pending, approved, declined };
  });

  const clearValidation = () => {
    validationErrors.value = {};
  };

  const validateForm = () => {
    const errors = {};
    if (!selectedEmployee.value) errors.employee = 'Please select a team member.';
    if (!selectedDate.value.startDate || !selectedDate.value.endDate) {
      errors.dateRange = 'Please select a valid date range.';
    }
    if (!showGeneratedData.value) errors.preview = 'Generate the schedule preview before submitting.';
    if (!reason.value.trim()) errors.remarks = 'Remarks are required.';
    validationErrors.value = errors;
    return Object.keys(errors).length === 0;
  };

  const resetFilingForm = () => {
    selectedEmployee.value = null;
    searchQuery.value = '';
    reason.value = '';
    selectedDate.value = { startDate: null, endDate: null };
    generatedEvents.value = [];
    showGeneratedData.value = false;
    clearValidation();
  };

  const generateSchedule = async () => {
    clearValidation();
    if (!selectedEmployee.value) {
      validationErrors.value.employee = 'Please select a team member.';
      return;
    }
    if (!selectedDate.value.startDate || !selectedDate.value.endDate) {
      validationErrors.value.dateRange = 'Please select a valid date range.';
      return;
    }

    isSmallSpinner.value = true;
    await new Promise((r) => setTimeout(r, 600));

    const dates = enumerateDates(selectedDate.value.startDate, selectedDate.value.endDate);
    const type = requestType.value;

    if (type === 'cs') {
      generatedEvents.value = dates.map((d) => ({
        start: d,
        title: 'Day Shift (8:00 AM – 5:00 PM)',
        newshift: '',
      }));
    } else if (type === 'aa') {
      generatedEvents.value = dates.map((d) => ({
        start: d,
        title: 'Day Shift',
        timein: '08:00 AM',
        timeout: '05:00 PM',
        break: 1,
      }));
    } else if (type === 'ot') {
      generatedEvents.value = {
        title: dates[0],
        stime: '17:00',
        etime: '20:00',
        planhrs: '3.00h',
      };
    } else if (type === 'obt') {
      generatedEvents.value = dates.map((d) => ({
        start: d,
        title: 'Day Shift',
        reghrs: 8,
        origreghrs: 8,
        period: 1,
        stime: '08:00:00',
        ftime: '17:00:00',
        origstime: '08:00:00',
        origftime: '17:00:00',
        breakin: '12:00:00',
        breakout: '13:00:00',
      }));
    }

    showGeneratedData.value = true;
    isSmallSpinner.value = false;
  };

  const calculateHours = (breakDuration, timein, timeout) => {
    if (!timein || !timeout) return '0.00';
    const parseTime = (time) => {
      const match = time.match(/(\d+):(\d+)\s*(AM|PM)?/i);
      if (!match) return 0;
      let hours = parseInt(match[1], 10);
      const minutes = parseInt(match[2], 10);
      const period = match[3];
      if (period) {
        if (period.toUpperCase() === 'PM' && hours !== 12) hours += 12;
        if (period.toUpperCase() === 'AM' && hours === 12) hours = 0;
      }
      return hours * 60 + minutes;
    };
    let totalMinutes = parseTime(timeout) - parseTime(timein);
    if (totalMinutes < 0) totalMinutes += 24 * 60;
    const totalHours = totalMinutes / 60 - (breakDuration || 0);
    return totalHours > 0 ? totalHours.toFixed(2) : '0.00';
  };

  const fetchRecentFilings = async () => {
    isLoading.value = true;
    await new Promise((r) => setTimeout(r, 400));
    recentFilings.value = [...MOCK_FILINGS];
    isLoading.value = false;
  };

  const submitForm = async () => {
    if (!validateForm()) return { success: false, validation: true };

    isSubmitting.value = true;
    await new Promise((r) => setTimeout(r, 800));

    const emp = selectedEmployee.value;
    const initials = emp.fullname
      .split(' ')
      .map((n) => n[0])
      .join('')
      .slice(0, 2)
      .toUpperCase();

    const typeLabels = { cs: 'Shift change', aa: 'Missed log', ot: 'Overtime', obt: 'OBT trip' };

    recentFilings.value.unshift({
      id: Date.now(),
      name: emp.fullname,
      emp_id: emp.empid,
      initials,
      avatar_bg: 'bg-teal-500',
      request_type: requestType.value,
      details: `${typeLabels[requestType.value]} · ${selectedDate.value.startDate}${selectedDate.value.endDate !== selectedDate.value.startDate ? ' – ' + selectedDate.value.endDate : ''}`,
      created_at: new Date().toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
      }),
      status: 0,
      status_str: 'Pending',
    });

    resetFilingForm();
    isSubmitting.value = false;
    return { success: true };
  };

  const cancelFiling = async (id) => {
    await new Promise((r) => setTimeout(r, 300));
    const item = recentFilings.value.find((f) => f.id === id);
    if (item && item.status === 0) {
      item.status = 3;
      item.status_str = 'Cancelled';
    }
    return { success: true };
  };

  return {
    isLoading,
    isSubmitting,
    isSmallSpinner,
    filteredEmployees,
    selectedEmployee,
    searchQuery,
    recentFilings,
    filingStats,
    requestType,
    reason,
    selectedDate,
    generatedEvents,
    showGeneratedData,
    shiftsOption,
    validationErrors,
    resetFilingForm,
    generateSchedule,
    calculateHours,
    submitForm,
    cancelFiling,
    fetchRecentFilings,
  };
}
