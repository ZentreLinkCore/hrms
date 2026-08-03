import type { TimesheetClosingItem, TimesheetClosingFilters } from '../types/types.timesheet_closing';
import { onMounted, ref, computed } from "vue";
import { useTimesheetClosingApi } from '../api/timesheet_closing.api';

export function useTimesheetClosing() {
    const apiRequest = useTimesheetClosingApi();

    const selectedCutoffPeriod = ref<Date[]>([]);
    const period = ref<{
        id: number | null;
        period_start: string;
        period_end: string;
        check_period_flag: boolean;
    }>({
        id: null,
        period_start: "",
        period_end: "",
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
    const periodsList = ref<any[]>([]);
    const availableYears = ref<string[]>([]);
    const activeYear = ref<string>('');
    const isLoading = ref<boolean>(true);

    // Modal refs
    const isLockModalActive = ref<boolean>(false);
    const isUnlockModalActive = ref<boolean>(false);
    const commentsText = ref("");

    const periodKey = computed(() => {
        return `${period.value.period_start}_${period.value.period_end}`;
    });

    async function loadPeriodData(params: Record<string, any> = {}) {
        isLoading.value = true;
        try {
            const query: Record<string, any> = {
                ...(period.value.period_start && period.value.period_end
                    ? { from: period.value.period_start, to: period.value.period_end }
                    : {}),
                ...(period.value.id ? { idperiod: period.value.id } : {}),
                ...params
            };

            const statusRes = await apiRequest.getPeriodLockStatus(query);
            statusData.value = statusRes;

            if (statusRes.period) {
                period.value = {
                    ...period.value,
                    id: statusRes.period.id,
                    period_start: statusRes.period.period_start,
                    period_end: statusRes.period.period_end
                };
                const sdate = statusRes.period.period_start;
                const edate = statusRes.period.period_end;
                selectedCutoffPeriod.value = [
                    new Date(`${sdate}T00:00:00+08:00`),
                    new Date(`${edate}T00:00:00+08:00`)
                ];
            }

            const exceptionsRes = await apiRequest.getExceptions({
                from: period.value.period_start,
                to: period.value.period_end
            });
            exceptions.value = exceptionsRes;

            const historyRes = await apiRequest.getLockHistory();
            history.value = historyRes;

            await fetchPeriodsList(activeYear.value);
        } catch (err) {
            console.error("Failed to load timesheet closing period details", err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        loadPeriodData();
    });

    // Period changes are driven explicitly via loadPeriodData(params) from
    // onPeriodChanged. A watch here would double-fetch/loop because loadPeriodData
    // itself mutates period_start/period_end when adopting the resolved period.

    async function fetchPeriodsList(year?: string) {
        try {
            const res = await apiRequest.getPeriodsList(year);
            periodsList.value = res.periods || [];
            availableYears.value = res.years || [];
            activeYear.value = res.selected_year || year || '';
        } catch (err) {
            console.error("Failed to fetch periods list", err);
        }
    }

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
        periodsList,
        availableYears,
        activeYear,
        fetchPeriodsList,
        isLoading,
        isLockModalActive,
        isUnlockModalActive,
        commentsText,
        loadPeriodData,
        handleLockPeriod,
        handleUnlockPeriod
    };
}
