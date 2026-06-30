import { ref, computed, onMounted } from 'vue';
import { useApiRequest } from './useApiRequest';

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
  const apiRequest = useApiRequest();
  const isLoading = ref(false);
  const isSubmitting = ref(false);
  const isSmallSpinner = ref(false);

  const employees = ref([]);
  const selectedEmployee = ref(null);
  const searchQuery = ref('');
  const recentFilings = ref([]);

  const requestType = ref('cs');
  const reason = ref('');
  const selectedDate = ref({ startDate: null, endDate: null });
  const generatedEvents = ref([]);
  const showGeneratedData = ref(false);
  const shiftsOption = ref([
    { id: 1, text: 'Day Shift (8:00 AM – 5:00 PM)' },
    { id: 2, text: 'Mid Shift (2:00 PM – 11:00 PM)' },
    { id: 3, text: 'Night Shift (10:00 PM – 7:00 AM)' }
  ]);

  const validationErrors = ref({});

  const filteredEmployees = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    if (!q) return employees.value;
    return employees.value.filter(
      (e) =>
        e.fullname.toLowerCase().includes(q) ||
        e.empid.toLowerCase().includes(q) ||
        e.unit?.toLowerCase().includes(q)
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
    try {
      const res = await apiRequest.getRecentFilings();
      recentFilings.value = res.data || [];
    } catch (err) {
      console.error("Error loading recent filings:", err);
    } finally {
      isLoading.value = false;
    }
  };

  const fetchEmployeesList = async () => {
    isLoading.value = true;
    try {
      const res = await apiRequest.getEmployeesList();
      employees.value = res.employees || [];
    } catch (err) {
      console.error("Error loading employees:", err);
    } finally {
      isLoading.value = false;
    }
  };

  const submitForm = async () => {
    if (!validateForm()) return { success: false, validation: true };

    isSubmitting.value = true;
    try {
      const payload = {
        emp_id: selectedEmployee.value.empid,
        request_type: requestType.value,
        startDate: selectedDate.value.startDate,
        endDate: selectedDate.value.endDate,
        remarks: reason.value,
        idleave: requestType.value === 'leave' ? 1 : null,
        idshift: requestType.value === 'leave' ? 1 : null,
      };

      const res = await apiRequest.submitFilingOnBehalf(payload);
      if (res.success) {
        resetFilingForm();
        await fetchRecentFilings();
        isSubmitting.value = false;
        return { success: true };
      }
    } catch (err) {
      console.error("Error submitting filing:", err);
    }
    isSubmitting.value = false;
    return { success: false };
  };

  const cancelFiling = async (id) => {
    try {
      await new Promise(r => setTimeout(r, 300));
      const item = recentFilings.value.find((f) => f.id === id);
      if (item && item.status === 0) {
        item.status = 3;
        item.status_str = 'Cancelled';
      }
      return { success: true };
    } catch (err) {
      console.error(err);
      return { success: false };
    }
  };

  onMounted(async () => {
    await fetchEmployeesList();
    await fetchRecentFilings();
  });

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
