import type { TimesheetClosingItem, TimesheetClosingFilters } from '../types/types.timesheet_closing';
import { onMounted, ref, computed, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useTimesheetClosingApi } from '../api/timesheet_closing.api';

export function useTimesheetClosing() {
    const apiRequest = useTimesheetClosingApi();
    const route = useRoute();
    const router = useRouter();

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
            // Send the raw navigation params (prev/next/period/reload) alongside the
            // current from/to/idperiod so the backend resolves the actual cutoff.
            // When from/to are empty (fresh load, no URL query) we send NOTHING so the
            // backend falls back to the ACTIVE period instead of an old hardcoded one.
            const query: Record<string, any> = {
                ...(period.value.period_start && period.value.period_end
                    ? { from: period.value.period_start, to: period.value.period_end }
                    : {}),
                ...(period.value.id ? { idperiod: period.value.id } : {}),
                ...params
            };

            const statusRes = await apiRequest.getPeriodLockStatus(query);
            statusData.value = statusRes;

            // Adopt the backend-resolved period so the picker + detail stay in sync.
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

                // Keep the URL in sync with the resolved period (shareable / refresh-safe).
                if (route.query.from !== sdate || route.query.to !== edate) {
                    router.push({ query: { from: sdate, to: edate } });
                }
            }

            // Exceptions use the now-resolved concrete dates (NOT the raw nav params,
            // which would navigate a second time from the already-resolved period).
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
        if (route.query.from && route.query.to) {
            period.value.period_start = route.query.from as string;
            period.value.period_end = route.query.to as string;
            const sdate = period.value.period_start;
            const edate = period.value.period_end;
            selectedCutoffPeriod.value = [
                new Date(`${sdate}T00:00:00+08:00`),
                new Date(`${edate}T00:00:00+08:00`)
            ];
        }
        // With no URL query, from/to stay empty so loadPeriodData resolves the
        // ACTIVE period on the backend (status = 0), not an old hardcoded cutoff.
        loadPeriodData();
    });

    watch(
        () => route.query,
        (newQuery) => {
            const routeFrom = newQuery.from as string || "";
            const routeTo = newQuery.to as string || "";
            if (routeFrom !== period.value.period_start || routeTo !== period.value.period_end) {
                period.value.period_start = routeFrom;
                period.value.period_end = routeTo;
                period.value.id = null; // reset period ID to re-resolve
                if (routeFrom && routeTo) {
                    selectedCutoffPeriod.value = [
                        new Date(`${routeFrom}T00:00:00+08:00`),
                        new Date(`${routeTo}T00:00:00+08:00`)
                    ];
                } else {
                    selectedCutoffPeriod.value = [];
                }
                loadPeriodData();
            }
        },
        { deep: true }
    );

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
