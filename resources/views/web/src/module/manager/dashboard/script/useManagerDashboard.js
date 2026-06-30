import { ref, computed } from 'vue';
import { useApiRequest } from './useApiRequest';

const MOCK_SUMMARY = {
  teamSize: 24,
  formattedPeriod: 'Jun 16 – Jun 30, 2026',
  approvalStats: { pending: 7, approved: 18, declined: 3 },
  attendance: { total: 24, present: 19, late: 3, absent: 1, leave: 1 }
};

const MOCK_PENDING = [
  { id: 1042, type: 'leave', str_type: 'Leave Application', employee_name: 'Maria Santos', empid: 'EMP-2018', date: 'Jun 28, 2026', sub_text: '1 day', reason: 'Family event', status: 0 },
  { id: 1039, type: 'ot', str_type: 'Overtime', employee_name: 'John Dela Cruz', empid: 'EMP-2041', date: 'Jun 27, 2026', sub_text: '2 hrs', reason: 'Project deadline', status: 0 },
  { id: 1035, type: 'cs', str_type: 'Change Shift', employee_name: 'Ana Reyes', empid: 'EMP-2093', date: 'Jun 26, 2026', sub_text: 'PM shift', reason: 'Medical appointment', status: 0 },
  { id: 1031, type: 'obt', str_type: 'Official Business Trip', employee_name: 'Carlos Lim', empid: 'EMP-2110', date: 'Jun 25, 2026', sub_text: '4 hrs', reason: 'Client visit', status: 0 },
  { id: 1028, type: 'aa', str_type: 'Attendance Adjustment', employee_name: 'Lisa Tan', empid: 'EMP-2156', date: 'Jun 24, 2026', sub_text: '08:15 – 17:00', reason: 'Forgot to clock in', status: 0 }
];

const MOCK_HOLIDAYS = [
  { title: 'Independence Day', monthname: 'Jun', day: '12', type: 'Regular Holiday' },
  { title: 'Company Foundation Day', monthname: 'Jul', day: '15', type: 'Special Non-Working' },
  { title: 'National Heroes Day', monthname: 'Aug', day: '25', type: 'Regular Holiday' }
];

const MOCK_ANNOUNCEMENTS = [
  {
    id: 1,
    title: 'Q3 Performance Review Cycle Opens',
    summary: 'Managers are reminded to complete team evaluations by July 15.',
    content: '<p>The Q3 performance review cycle is now open. Please schedule one-on-one sessions with your direct reports.</p>',
    category: 'HR',
    importance: 'High',
    published_at: 'Jun 28, 2026',
    pinned: true,
    read: false,
    author: { name: 'HR Department', role: 'Human Resources' },
    attachments: []
  },
  {
    id: 2,
    title: 'Updated Leave Filing Guidelines',
    summary: 'New cutoff rules for leave applications effective July 1.',
    content: '<p>Please review the updated leave filing guidelines on the employee portal.</p>',
    category: 'Policy',
    importance: 'Normal',
    published_at: 'Jun 25, 2026',
    pinned: false,
    read: true,
    author: { name: 'People Ops', role: 'HR' },
    attachments: []
  }
];

/** Laravel SPA fallback returns HTML with 200 — axios won't throw. */
function isHtmlResponse(value) {
  if (typeof value !== 'string') return false;
  const trimmed = value.trimStart();
  return trimmed.startsWith('<!DOCTYPE') || trimmed.startsWith('<html');
}

function extractArray(payload) {
  if (payload == null || isHtmlResponse(payload)) return null;
  if (Array.isArray(payload)) return payload;
  if (typeof payload === 'object' && Array.isArray(payload.data)) return payload.data;
  return null;
}

function extractObject(payload) {
  if (payload == null || isHtmlResponse(payload)) return null;
  if (typeof payload === 'object' && !Array.isArray(payload)) return payload;
  return null;
}

export function useManagerDashboard() {
  const api = useApiRequest();

  const isLoading = ref(false);
  const isLoadingApprovals = ref(false);
  const isLoadingAnnouncements = ref(false);

  const summary = ref({ ...MOCK_SUMMARY });
  const pendingApprovals = ref([...MOCK_PENDING]);
  const holidays = ref([...MOCK_HOLIDAYS]);
  const announcements = ref([...MOCK_ANNOUNCEMENTS]);

  const formattedPeriod = computed(() => summary.value.formattedPeriod || '');
  const teamSize = computed(() => summary.value.teamSize || 0);

  const approvalStats = computed(() => summary.value.approvalStats || { pending: 0, approved: 0, declined: 0 });
  const attendanceStats = computed(() => summary.value.attendance || { total: 0, present: 0, late: 0, absent: 0, leave: 0 });

  const nextHoliday = computed(() => {
    const list = holidays.value;
    return Array.isArray(list) && list.length > 0 ? list[0] : null;
  });

  async function fetchSummary() {
    isLoading.value = true;
    try {
      const data = extractObject(await api.getDashboardSummary());
      if (data) summary.value = { ...summary.value, ...data };
    } catch {
      // Keep mock data when API is unavailable
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchPendingApprovals() {
    isLoadingApprovals.value = true;
    try {
      const list = extractArray(await api.getPendingApprovals());
      if (list) pendingApprovals.value = list;
    } catch {
      pendingApprovals.value = [...MOCK_PENDING];
    } finally {
      isLoadingApprovals.value = false;
    }
  }

  async function fetchHolidays() {
    try {
      const list = extractArray(await api.getHolidays());
      if (list) holidays.value = list;
    } catch {
      holidays.value = [...MOCK_HOLIDAYS];
    }
  }

  async function fetchAnnouncements() {
    isLoadingAnnouncements.value = true;
    try {
      const list = extractArray(await api.getAnnouncements());
      if (list) announcements.value = list;
    } catch {
      announcements.value = [...MOCK_ANNOUNCEMENTS];
    } finally {
      isLoadingAnnouncements.value = false;
    }
  }

  async function initialize() {
    await Promise.all([
      fetchSummary(),
      fetchPendingApprovals(),
      fetchHolidays(),
      fetchAnnouncements()
    ]);
  }

  async function refresh() {
    await initialize();
  }

  async function markAnnouncementRead(id) {
    const item = announcements.value.find((a) => a.id === id);
    if (item) item.read = true;
    try {
      await api.markAnnouncementRead(id);
    } catch {
      // noop for test-design
    }
  }

  return {
    isLoading,
    isLoadingApprovals,
    isLoadingAnnouncements,
    summary,
    pendingApprovals,
    holidays,
    announcements,
    formattedPeriod,
    teamSize,
    approvalStats,
    attendanceStats,
    nextHoliday,
    initialize,
    refresh,
    fetchPendingApprovals,
    markAnnouncementRead
  };
}
