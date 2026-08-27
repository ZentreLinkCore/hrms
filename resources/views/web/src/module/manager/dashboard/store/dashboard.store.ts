import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { useDashboardApi } from '../api/dashboard.api';
import type {
    DashboardSummaryResponse,
    DashboardAnalyticsResponse,
    ApprovalStat,
    AttendanceStat,
    PendingApproval,
    Holiday,
    Announcement,
    Department,
    ApprovalAlias,
    DashboardPeriod,
    DashboardAlertItem,
} from '../types/types.dashboard';

/** Laravel SPA fallback returns HTML with 200 — axios won't throw. */
function isHtmlResponse(value: unknown): boolean {
    if (typeof value !== 'string') return false;
    const trimmed = value.trimStart();
    return trimmed.startsWith('<!DOCTYPE') || trimmed.startsWith('<html');
}

function extractObject<T>(payload: unknown): T | null {
    if (payload == null || isHtmlResponse(payload)) return null;
    if (typeof payload === 'object' && !Array.isArray(payload)) return payload as T;
    return null;
}

export const useManagerDashboardStore = defineStore('managerDashboard', () => {
    const api = useDashboardApi();

    // ─── State ──────────────────────────────────────────────────────────────
    const isLoading = ref(false);
    const isRefreshing = ref(false);
    const isLoadingAnalytics = ref(false);
    const isSubmitting = ref(false);

    const error = ref<string | null>(null);
    const analyticsError = ref<string | null>(null);

    const summary = ref<DashboardSummaryResponse | null>(null);
    const analytics = ref<DashboardAnalyticsResponse | null>(null);

    const filters = ref<{ date: string; unitId: string | number }>({
        date: '',
        unitId: 'all',
    });

    // ─── Computed Getters ───────────────────────────────────────────────────
    const period = computed<DashboardPeriod | null>(() => summary.value?.period ?? null);
    const formattedPeriod = computed(() => summary.value?.period?.formatted || '');
    const periodNotice = computed(() => summary.value?.period_notice || null);
    const teamSize = computed(() => summary.value?.metrics?.teamSize ?? 0);
    const hasTeam = computed(() => teamSize.value > 0);

    const approvalStats = computed<ApprovalStat>(
        () =>
            summary.value?.metrics?.approvalStats ?? {
                pending: 0,
                approved: 0,
                declined: 0,
            },
    );

    const approvedCount = computed(() => approvalStats.value.approved ?? 0);
    const declinedCount = computed(() => approvalStats.value.declined ?? 0);

    const attendanceStats = computed<AttendanceStat>(
        () =>
            summary.value?.attendance ?? {
                total: 0,
                present: 0,
                late: 0,
                absent: 0,
                leave: 0,
            },
    );

    const pendingApprovals = computed<PendingApproval[]>(
        () => summary.value?.pendingApprovals ?? [],
    );

    const actionableApprovals = computed<PendingApproval[]>(() =>
        pendingApprovals.value.filter((a) => a.pending === 1),
    );

    const pendingActionCount = computed(() => actionableApprovals.value.length);

    const holidays = computed<Holiday[]>(() => summary.value?.holidays ?? []);
    const nextHoliday = computed<Holiday | null>(() => (holidays.value.length > 0 ? holidays.value[0] : null));

    const announcements = computed<Announcement[]>(
        () => summary.value?.announcements ?? [],
    );

    const departments = computed<Department[]>(
        () => summary.value?.departments ?? [],
    );

    const alerts = computed<DashboardAlertItem[]>(
        () => analytics.value?.alerts ?? [],
    );

    const lastUpdated = computed(() => summary.value?.lastUpdated || '');

    // Aliases for convenience in views
    const summaryError = computed(() => error.value);
    const isAnalyticsLoading = computed(() => isLoadingAnalytics.value);

    // ─── Actions ────────────────────────────────────────────────────────────

    /** First-paint summary payload */
    async function fetchSummary(): Promise<void> {
        isLoading.value = true;
        error.value = null;
        try {
            const raw = await api.getSummary(filters.value);
            const data = extractObject<DashboardSummaryResponse>(raw);
            if (data) {
                summary.value = data;
            } else {
                error.value = 'Received invalid response from server.';
            }
        } catch (err: any) {
            error.value = err?.response?.data?.message || err?.message || 'Failed to load manager dashboard.';
        } finally {
            isLoading.value = false;
        }
    }

    /** Deferred year-to-date team analytics (non-blocking) */
    async function fetchAnalytics(): Promise<void> {
        isLoadingAnalytics.value = true;
        analyticsError.value = null;
        try {
            const raw = await api.getAnalytics(filters.value);
            const data = extractObject<DashboardAnalyticsResponse>(raw);
            if (data) {
                analytics.value = data;
            } else {
                analyticsError.value = 'Received invalid analytics data from server.';
            }
        } catch (err: any) {
            analyticsError.value =
                err?.response?.data?.message || err?.message || 'Failed to load team analytics.';
        } finally {
            isLoadingAnalytics.value = false;
        }
    }

    /** First-paint initialize (AC-14: summary paints first, analytics is deferred) */
    async function initialize(): Promise<void> {
        await fetchSummary();
        // Fire deferred analytics non-blocking
        fetchAnalytics();
    }

    /** Refresh control (AC-23: awaits both summary and analytics) */
    async function refresh(): Promise<void> {
        isRefreshing.value = true;
        try {
            await Promise.allSettled([fetchSummary(), fetchAnalytics()]);
        } finally {
            isRefreshing.value = false;
        }
    }

    /** Submit single or bulk approval action (AC-6, AC-7, AC-18) */
    async function submitApproval(
        items: Array<{ id: number; alias: ApprovalAlias }>,
        status: 1 | 2,
        cancelReason = '',
    ): Promise<{ success: boolean; message?: string }> {
        if (isSubmitting.value || items.length === 0) {
            return { success: false, message: 'Request in progress or empty selection.' };
        }
        isSubmitting.value = true;
        try {
            const result = await api.submitApproval(items, status, cancelReason);
            // Refresh dashboard data to sync counts and lists
            await fetchSummary();
            return {
                success: result?.success !== false,
                message: result?.message || (status === 1 ? 'Approved successfully.' : 'Declined successfully.'),
            };
        } catch (err: any) {
            return {
                success: false,
                message: err?.response?.data?.message || err?.message || 'Failed to process approval action.',
            };
        } finally {
            isSubmitting.value = false;
        }
    }

    /** Mark announcement read (AC-15) */
    async function markAnnouncementRead(id: number): Promise<void> {
        if (summary.value) {
            const item = summary.value.announcements.find((a) => a.id === id);
            if (item) item.read = true;
        }
        try {
            await api.markAnnouncementRead(id);
        } catch {
            // Non-blocking catch
        }
    }

    return {
        // State
        isLoading,
        isRefreshing,
        isLoadingAnalytics,
        isAnalyticsLoading,
        isSubmitting,
        error,
        summaryError,
        analyticsError,
        summary,
        analytics,
        filters,

        // Computed
        period,
        formattedPeriod,
        periodNotice,
        teamSize,
        hasTeam,
        approvalStats,
        approvedCount,
        declinedCount,
        attendanceStats,
        pendingApprovals,
        actionableApprovals,
        pendingActionCount,
        holidays,
        nextHoliday,
        announcements,
        departments,
        alerts,
        lastUpdated,

        // Actions
        initialize,
        refresh,
        fetchSummary,
        fetchAnalytics,
        submitApproval,
        markAnnouncementRead,
    };
});
