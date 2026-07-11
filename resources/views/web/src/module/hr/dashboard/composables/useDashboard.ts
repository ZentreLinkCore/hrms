import type { DashboardItem, DashboardFilters } from '../types/types.dashboard';
import { ref, computed, onMounted } from 'vue';
import { useDashboardApi } from '../api/dashboard.api';
import type { DashboardMetrics, HeadcountPoint, Department, PendingLeave, Activity, UpcomingEvent } from '../api/dashboard.api';

const MOCK_METRICS: DashboardMetrics = {
    totalEmployees: 1284,
    openPositions: 23,
    pendingLeaves: 18,
    attendanceRate: 94.2,
    newHiresYtd: 104,
    growthYoy: 8.8,
};

function isHtmlResponse(value: unknown): boolean {
    if (typeof value !== 'string') return false;
    const trimmed = value.trimStart();
    return trimmed.startsWith('<!DOCTYPE') || trimmed.startsWith('<html');
}

function extractArray<T>(payload: unknown): T[] | null {
    if (payload == null || isHtmlResponse(payload)) return null;
    if (Array.isArray(payload)) return payload as T[];
    if (typeof payload === 'object' && Array.isArray((payload as Record<string, unknown>).data)) {
        return (payload as Record<string, unknown>).data as T[];
    }
    return null;
}

function extractObject<T>(payload: unknown): T | null {
    if (payload == null || isHtmlResponse(payload)) return null;
    if (typeof payload === 'object' && !Array.isArray(payload)) return payload as T;
    return null;
}

export function useHrDashboard() {
    const api = useDashboardApi();

    const isLoading = ref<boolean>(false);
    const isRefreshing = ref<boolean>(false);
    const lastUpdated = ref(new Date());
    const formattedPeriod = ref('Jun 16 – Jun 30, 2026');

    const metrics = ref<DashboardMetrics>({ ...MOCK_METRICS });
    const headcountChart = ref<HeadcountPoint[]>([]);
    const departments = ref<Department[]>([]);
    const pendingLeaves = ref<PendingLeave[]>([]);
    const activities = ref<Activity[]>([]);
    const upcomingEvents = ref<UpcomingEvent[]>([]);

    const pendingLeaveCount = computed(() =>
        Array.isArray(pendingLeaves.value)
            ? pendingLeaves.value.filter((l) => l.status === 0).length
            : metrics.value.pendingLeaves
    );

    async function fetchDashboard(): Promise<void> {
        isLoading.value = true;
        try {
            const raw = await api.getDashboardSummary();
            const data = extractObject<typeof raw>(raw);
            if (!data) return;

            if (data.metrics) metrics.value = { ...metrics.value, ...data.metrics };
            if (data.formattedPeriod) formattedPeriod.value = data.formattedPeriod;

            const chart = extractArray<HeadcountPoint>(data.headcountChart);
            if (chart) headcountChart.value = chart;

            const depts = extractArray<Department>(data.departments);
            if (depts) departments.value = depts;

            const leaves = extractArray<PendingLeave>(data.pendingLeaves);
            if (leaves) pendingLeaves.value = leaves;

            const acts = extractArray<Activity>(data.activities);
            if (acts) activities.value = acts;

            const events = extractArray<UpcomingEvent>(data.upcomingEvents);
            if (events) upcomingEvents.value = events;
        } catch (error) {
            console.error('Error loading HR dashboard:', error);
        } finally {
            isLoading.value = false;
            lastUpdated.value = new Date();
        }
    }

    async function refresh(): Promise<void> {
        isRefreshing.value = true;
        try {
            await fetchDashboard();
        } finally {
            isRefreshing.value = false;
        }
    }

    async function approveLeave(id: number): Promise<{ success: boolean }> {
        try {
            const res = await api.approveLeave(id);
            if (res?.success) {
                pendingLeaves.value = pendingLeaves.value.filter((l) => l.id !== id);
                metrics.value.pendingLeaves = Math.max(0, metrics.value.pendingLeaves - 1);
                return { success: true };
            }
        } catch (error) {
            console.error(error);
        }
        return { success: false };
    }

    async function declineLeave(id: number): Promise<{ success: boolean }> {
        try {
            const res = await api.declineLeave(id);
            if (res?.success) {
                pendingLeaves.value = pendingLeaves.value.filter((l) => l.id !== id);
                metrics.value.pendingLeaves = Math.max(0, metrics.value.pendingLeaves - 1);
                return { success: true };
            }
        } catch (error) {
            console.error(error);
        }
        return { success: false };
    }

    onMounted(() => {
        fetchDashboard();
    });

    return {
        isLoading,
        isRefreshing,
        lastUpdated,
        formattedPeriod,
        metrics,
        headcountChart,
        departments,
        pendingLeaves,
        activities,
        upcomingEvents,
        pendingLeaveCount,
        refresh,
        approveLeave,
        declineLeave,
    };
}
