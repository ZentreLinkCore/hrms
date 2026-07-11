import type { TimesheetClosingItem, TimesheetClosingFilters } from '../types/types.timesheet_closing';
import { onMounted, ref, watch, computed } from "vue";
import { useRoute } from "vue-router";
import { useTimesheetClosingApi } from '../api/timesheet_closing.api';

export function useTimesheetClosing() {
    const apiRequest = useTimesheetClosingApi();
    const route = useRoute();

    const selectedCutoffPeriod = ref<TimesheetClosingItem[]>([]);
    const period = ref({
        period_start: "2026-06-16",
        period_end: "2026-06-30",
        check_period_flag: true
    });

    const statusData = ref({
        status: "Open",
        exceptionsCount: 0,
        totalEmployees: 0,
        processedCount: 0,
        lockedCount: 0
    });

    const exceptions = ref<TimesheetClosingItem[]>([]);
    const history = ref<TimesheetClosingItem[]>([]);
    const isLoading = ref<boolean>(false);

    // Modal refs
    const isLockModalActive = ref<boolean>(false);
    const isUnlockModalActive = ref<boolean>(false);
    const commentsText = ref("");

    const periodKey = computed(() => {
        return `${period.value.period_start}_${period.value.period_end}`;
    });

    async function loadPeriodData() {
        isLoading.value = true;
        try {
            const key = periodKey.value;
            const statusRes = await apiRequest.getPeriodLockStatus(key);
            statusData.value = statusRes;

            const exceptionsRes = await apiRequest.getExceptions(key);
            exceptions.value = exceptionsRes;

            const historyRes = await apiRequest.getLockHistory();
            history.value = historyRes;
        } catch (err) {
            console.error("Failed to load timesheet closing period details", err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        if (route.query.from && route.query.to) {
            period.value.period_start = route.query.from as string;
            period.value.period_end = route.query.to as string;
        }
        const sdate = period.value.period_start;
        const edate = period.value.period_end;
        selectedCutoffPeriod.value = [
            new Date(`${sdate}T00:00:00+08:00`),
            new Date(`${edate}T00:00:00+08:00`)
        ];
        loadPeriodData();
    });

    // Re-fetch when the period starts/ends change
    watch([() => period.value.period_start, () => period.value.period_end], () => {
        loadPeriodData();
    });

    async function handleLockPeriod() {
        isLoading.value = true;
        try {
            await apiRequest.lockPeriod(
                periodKey.value,
                period.value.period_start,
                period.value.period_end,
                commentsText.value
            );
            commentsText.value = "";
            isLockModalActive.value = false;
            await loadPeriodData();
        } catch (err) {
            console.error("Lock period submit error", err);
        } finally {
            isLoading.value = false;
        }
    }

    async function handleUnlockPeriod() {
        isLoading.value = true;
        try {
            await apiRequest.unlockPeriod(
                periodKey.value,
                period.value.period_start,
                period.value.period_end,
                commentsText.value
            );
            commentsText.value = "";
            isUnlockModalActive.value = false;
            await loadPeriodData();
        } catch (err) {
            console.error("Unlock period submit error", err);
        } finally {
            isLoading.value = false;
        }
    }

    return {
        selectedCutoffPeriod,
        period,
        statusData,
        exceptions,
        history,
        isLoading,
        isLockModalActive,
        isUnlockModalActive,
        commentsText,
        loadPeriodData,
        handleLockPeriod,
        handleUnlockPeriod
    };
}
