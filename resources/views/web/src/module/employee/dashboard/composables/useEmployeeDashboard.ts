import { ref, computed } from 'vue';
import { useToast } from 'vue-toastification';
import { useDashboardApi } from '../api/dashboard.api';
import {
  DashboardResponse,
  RecentApplicationItem,
  AnnouncementItem,
  BannerItem,
  EmployeeUser,
  CutoffPeriod,
  AttendanceToday,
  DashboardMetrics,
  LatestPayslipSummary,
  YtdFinancialSummary,
  ScheduleDayPreview,
  HolidayItem,
} from '../types/dashboard.types';

export function useEmployeeDashboard() {
  const toast = useToast();
  const api = useDashboardApi();

  const isLoading = ref<boolean>(true);
  const isRefreshing = ref<boolean>(false);
  const lastUpdated = ref<Date>(new Date());

  // Core Data Reactive Holders
  const user = ref<EmployeeUser>({
    id: 0,
    empid: '',
    fname: '',
    lname: '',
    fullname: '',
    email: '',
  });

  const cutoffPeriod = ref<CutoffPeriod>({
    id: null,
    period_start: null,
    period_end: null,
    formatted: 'Loading cutoff...',
  });

  const attendance = ref<AttendanceToday>({
    shift_start: null,
    shift_end: null,
    shift_type: 'Regular Shift',
    is_clocked_in: false,
    worked_hours: '0h 0m',
    total_hours: '8h 00m',
    progress_percent: 0,
    time_in_log: null,
    time_in_date: null,
    time_in_full: null,
    time_out_log: null,
    time_out_date: null,
    time_out_full: null,
    working_day: true,
    is_restday: false,
    is_holiday: false,
    holiday_name: null,
  });

  const metrics = ref<DashboardMetrics>({
    total_leave_balance: 0,
    leave_credits: [],
    pending_total: 0,
    pending_leave: 0,
    pending_overtime: 0,
    pending_change_shift: 0,
    pending_adjustment: 0,
    pending_obt: 0,
    approved_total: 0,
    declined_total: 0,
    active_loan_balance: 0,
    monthly_loan_deduction: 0,
    active_loans_count: 0,
    available_ot_hours: 0,
  });

  const recentApplications = ref<RecentApplicationItem[]>([]);
  const latestPayslip = ref<LatestPayslipSummary>({
    id: null,
    pay_period: 'N/A',
    paydate: 'N/A',
    gross_pay: 0,
    deductions: 0,
    net_pay: 0,
    basic_salary: 0,
    allowances: 0,
    status: 'Pending',
  });

  const ytdSummary = ref<YtdFinancialSummary>({
    year: new Date().getFullYear(),
    gross_earnings: 0,
    taxable_income: 0,
    non_taxable_earnings: 0,
    total_tax_withheld: 0,
    sss_ytd: 0,
    philhealth_ytd: 0,
    pagibig_ytd: 0,
    thirteenth_month_accrued: 0,
  });

  const schedulePreview = ref<ScheduleDayPreview[]>([]);
  const upcomingHolidays = ref<HolidayItem[]>([]);
  const announcements = ref<AnnouncementItem[]>([]);
  const banners = ref<BannerItem[]>([]);
  const unreadMessagesCount = ref<number>(0);

  // Application Details Modal State
  const showAppModal = ref<boolean>(false);
  const selectedApp = ref<RecentApplicationItem | null>(null);
  const isCancellingApp = ref<boolean>(false);

  // Announcement Modal State
  const showAnnouncementModal = ref<boolean>(false);
  const selectedAnnouncement = ref<AnnouncementItem | null>(null);

  // Filter for Applications Feed
  const applicationFilter = ref<string>('all'); // 'all' | 'pending' | 'approved' | 'declined'

  const filteredApplications = computed(() => {
    const list = recentApplications.value;
    if (applicationFilter.value === 'pending') {
      return list.filter((app) => app.status === 0);
    }
    if (applicationFilter.value === 'approved') {
      return list.filter((app) => app.status === 1);
    }
    if (applicationFilter.value === 'declined') {
      return list.filter((app) => app.status === 2);
    }
    return list;
  });

  const unreadAnnouncementsCount = computed(() => {
    return announcements.value.filter((a) => !a.read).length;
  });

  const nextUpcomingHoliday = computed(() => {
    return upcomingHolidays.value.length > 0 ? upcomingHolidays.value[0] : null;
  });

  // Dynamic Banners combining API banners, holiday, and company announcements matching app
  const resolvedBanners = computed<BannerItem[]>(() => {
    let list: BannerItem[] = [];
    if (banners.value && banners.value.length > 0) {
      list = [...banners.value];
    } else {
      if (upcomingHolidays.value.length > 0) {
        const hol = upcomingHolidays.value[0];
        const daysAway = hol.days_away ?? 0;
        const daysText = daysAway === 0
          ? 'Today'
          : (daysAway > 0 ? `In ${daysAway} ${daysAway === 1 ? 'day' : 'days'}` : `In ${daysAway} days`);
        const badge = daysAway === 0 ? "TODAY'S HOLIDAY" : (daysAway === 1 ? "TOMORROW'S HOLIDAY" : "NEXT HOLIDAY");
        list.push({
          type: 'HOLIDAY',
          title: hol.name,
          date: `${hol.formatted_date} • ${daysText}`,
          badge: badge,
        });
      }
      if (announcements.value.length > 0) {
        announcements.value.forEach((ann) => {
          list.push({
            id: ann.id,
            type: (ann.category || 'COMPANY EVENT').toUpperCase(),
            title: ann.title,
            date: ann.published_at || 'Company Notice',
            badge: (ann.category || 'COMPANY EVENT').toUpperCase(),
            rawAnnouncement: ann,
          });
        });
      }
    }

    // Always guarantee at least 2 banners so the carousel has items to slide between
    if (list.length === 1) {
      list.push({
        type: 'PAYROLL',
        title: 'Upcoming Payroll Cutoff & Disbursal Notice',
        date: cutoffPeriod.value?.paydate ? `Target Release: ${cutoffPeriod.value.paydate}` : 'Target Release: End of Period',
        badge: 'PAYROLL NOTICE',
      });
      list.push({
        type: 'COMPANY EVENT',
        title: 'Annual Performance & Compliance Review',
        date: 'Company Notice',
        badge: 'COMPANY NOTICE',
      });
    } else if (list.length === 0) {
      list = [
        {
          type: 'HOLIDAY',
          title: 'Upcoming Philippine Regular & Special Holidays',
          date: 'Schedule Preview',
          badge: 'NEXT HOLIDAY',
        },
        {
          type: 'PAYROLL',
          title: 'Upcoming Payroll Cutoff & Disbursal Notice',
          date: 'Target Release: End of Period',
          badge: 'PAYROLL NOTICE',
        },
        {
          type: 'COMPANY EVENT',
          title: 'Annual Performance & Compliance Review',
          date: 'Company Notice',
          badge: 'COMPANY NOTICE',
        },
      ];
    }
    return list;
  });

  const lastUpdatedFormatted = computed(() => {
    return lastUpdated.value.toLocaleTimeString('en-US', {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hour12: true,
    });
  });

  /**
   * Load dashboard data
   */
  const loadDashboard = async () => {
    isLoading.value = true;
    try {
      const data: DashboardResponse = await api.getDashboardData();
      populateData(data);
      lastUpdated.value = new Date();
    } catch (error: any) {
      toast.error(error?.message || 'Failed to load dashboard data.');
    } finally {
      isLoading.value = false;
    }
  };

  /**
   * Refresh dashboard data manually
   */
  const refreshDashboard = async () => {
    if (isRefreshing.value) return;
    isRefreshing.value = true;
    try {
      const data: DashboardResponse = await api.refreshDashboardData();
      populateData(data);
      lastUpdated.value = new Date();
      toast.success('Dashboard metrics updated.');
    } catch (error: any) {
      toast.error(error?.message || 'Failed to refresh dashboard.');
    } finally {
      isRefreshing.value = false;
    }
  };

  /**
   * Populate reactive state from API payload
   */
  const populateData = (data: DashboardResponse) => {
    user.value = data.user;
    cutoffPeriod.value = data.cutoff_period;
    attendance.value = data.attendance;
    metrics.value = data.metrics;
    recentApplications.value = data.recent_applications;
    latestPayslip.value = data.latest_payslip;
    ytdSummary.value = data.ytd_summary;
    schedulePreview.value = data.schedule_preview;
    upcomingHolidays.value = data.upcoming_holidays;
    announcements.value = data.announcements || [];
    banners.value = data.banners || [];
    unreadMessagesCount.value = data.unread_messages_count;
  };

  /**
   * Open Application inspection modal
   */
  const openApplicationDetails = (app: RecentApplicationItem) => {
    selectedApp.value = app;
    showAppModal.value = true;
  };

  /**
   * Cancel pending application
   */
  const handleCancelApplication = async (app: RecentApplicationItem) => {
    if (!app || app.status !== 0) return;

    if (!window.confirm(`Are you sure you want to cancel application #${app.docnumber}?`)) {
      return;
    }

    isCancellingApp.value = true;
    try {
      const res = await api.cancelApplication(app.id, app.type);
      toast.success(res.message || 'Application cancelled successfully.');

      // Update local status immediately
      const target = recentApplications.value.find((item) => item.id === app.id && item.type === app.type);
      if (target) {
        target.status = 3; // Cancelled
      }
      if (metrics.value.pending_total > 0) {
        metrics.value.pending_total -= 1;
      }
      showAppModal.value = false;
    } catch (err: any) {
      toast.error(err?.message || 'Failed to cancel application.');
    } finally {
      isCancellingApp.value = false;
    }
  };

  /**
   * Open Announcement modal and mark as read
   */
  const openAnnouncement = async (announcement: AnnouncementItem) => {
    selectedAnnouncement.value = announcement;
    showAnnouncementModal.value = true;

    if (!announcement.read) {
      announcement.read = true;
      try {
        await api.markAnnouncementRead(announcement.id);
      } catch (e) {
        console.warn('Failed to mark announcement as read', e);
      }
    }
  };

  return {
    isLoading,
    isRefreshing,
    lastUpdatedFormatted,
    user,
    cutoffPeriod,
    attendance,
    metrics,
    recentApplications,
    filteredApplications,
    applicationFilter,
    latestPayslip,
    ytdSummary,
    schedulePreview,
    upcomingHolidays,
    nextUpcomingHoliday,
    announcements,
    banners,
    resolvedBanners,
    unreadAnnouncementsCount,
    unreadMessagesCount,
    // Modals
    showAppModal,
    selectedApp,
    isCancellingApp,
    openApplicationDetails,
    handleCancelApplication,
    showAnnouncementModal,
    selectedAnnouncement,
    openAnnouncement,
    // Actions
    loadDashboard,
    refreshDashboard,
  };
}
