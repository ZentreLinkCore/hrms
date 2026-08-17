import { ref, computed } from "vue";
import { useDailyTemperatureApi } from "../api/daily_temperature.api";
import type {
    DailyTemperatureItem,
    DailyTemperatureFilters,
    DailyTemperatureStats,
} from "../types/types.daily_temperature";

export function useDailyTemperature() {
    const api = useDailyTemperatureApi();
    const isLoading = ref<boolean>(false);

    const todayStr = new Date().toISOString().slice(0, 10);

    const filters = ref<DailyTemperatureFilters>({
        search: "",
        sort: "",
        entries: 10,
        datefrom: todayStr,
        dateto: todayStr,
        page: 1,
        statusFilter: "all",
    });

    const paginatedData = ref<{
        data: DailyTemperatureItem[];
        current_page: number;
        last_page: number;
        total: number;
        from: number;
        to: number;
        per_page: number;
    }>({
        data: [],
        current_page: 1,
        last_page: 1,
        total: 0,
        from: 0,
        to: 0,
        per_page: 10,
    });

    let debounceTimer: ReturnType<typeof setTimeout> | null = null;

    /**
     * Compute summary KPI metrics from current data records
     */
    const stats = computed<DailyTemperatureStats>(() => {
        const records = paginatedData.value.data || [];
        const total = paginatedData.value.total || records.length;

        let normal = 0;
        let fever = 0;
        let sum = 0;
        let validCount = 0;

        for (const item of records) {
            const val = parseFloat(String(item.temp));
            if (!isNaN(val)) {
                sum += val;
                validCount++;
                if (val >= 37.5) {
                    fever++;
                } else {
                    normal++;
                }
            }
        }

        const avg = validCount > 0 ? (sum / validCount).toFixed(1) : "36.5";

        return {
            totalScans: total,
            normalCount: normal,
            feverCount: fever,
            avgTemp: avg,
        };
    });

    /**
     * Filtered items based on local status chip (All vs Normal vs Fever)
     */
    const displayedItems = computed(() => {
        const items = paginatedData.value.data || [];
        if (filters.value.statusFilter === "normal") {
            return items.filter((item) => parseFloat(String(item.temp)) < 37.5);
        }
        if (filters.value.statusFilter === "fever") {
            return items.filter((item) => parseFloat(String(item.temp)) >= 37.5);
        }
        return items;
    });

    /**
     * Fetch temperature data with current filters
     */
    async function fetchData(customParams: Partial<DailyTemperatureFilters> = {}) {
        isLoading.value = true;
        try {
            const params = {
                search: filters.value.search,
                sort: filters.value.sort,
                entries: filters.value.entries,
                datefrom: filters.value.datefrom,
                dateto: filters.value.dateto,
                page: filters.value.page,
                ...customParams,
            };

            const res = await api.getDailyTemperature(params);
            if (res?.dailytemp) {
                paginatedData.value = {
                    data: res.dailytemp.data || [],
                    current_page: res.dailytemp.current_page || 1,
                    last_page: res.dailytemp.last_page || 1,
                    total: res.dailytemp.total || 0,
                    from: res.dailytemp.from || 0,
                    to: res.dailytemp.to || 0,
                    per_page: res.dailytemp.per_page || 10,
                };
            }
        } catch (err) {
            console.error("Failed to load daily temperature records:", err);
        } finally {
            isLoading.value = false;
        }
    }

    /**
     * Debounced search handler (300ms)
     */
    function onSearchInput(query: string) {
        filters.value.search = query;
        if (debounceTimer) clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            filters.value.page = 1;
            fetchData();
        }, 300);
    }

    function clearSearch() {
        filters.value.search = "";
        filters.value.page = 1;
        fetchData();
    }

    function changePage(page: number) {
        filters.value.page = page;
        fetchData({ page });
    }

    function changeEntries(entries: number | string) {
        filters.value.entries = entries;
        filters.value.page = 1;
        fetchData({ entries, page: 1 });
    }

    function changeSort(sort: string) {
        filters.value.sort = sort;
        filters.value.page = 1;
        fetchData({ sort, page: 1 });
    }

    function applyDateRange(from: string, to: string) {
        filters.value.datefrom = from;
        filters.value.dateto = to;
        filters.value.page = 1;
        fetchData({ datefrom: from, dateto: to, page: 1 });
    }

    function setDatePreset(preset: "today" | "yesterday" | "last7" | "thisMonth") {
        const now = new Date();
        const y = now.getFullYear();
        const m = String(now.getMonth() + 1).padStart(2, "0");
        const d = String(now.getDate()).padStart(2, "0");

        if (preset === "today") {
            const today = `${y}-${m}-${d}`;
            applyDateRange(today, today);
        } else if (preset === "yesterday") {
            const yday = new Date(now.getTime() - 24 * 60 * 60 * 1000);
            const ydayStr = yday.toISOString().slice(0, 10);
            applyDateRange(ydayStr, ydayStr);
        } else if (preset === "last7") {
            const past7 = new Date(now.getTime() - 6 * 24 * 60 * 60 * 1000);
            applyDateRange(past7.toISOString().slice(0, 10), `${y}-${m}-${d}`);
        } else if (preset === "thisMonth") {
            const startMonth = `${y}-${m}-01`;
            applyDateRange(startMonth, `${y}-${m}-${d}`);
        }
    }

    return {
        isLoading,
        filters,
        paginatedData,
        displayedItems,
        stats,
        fetchData,
        onSearchInput,
        clearSearch,
        changePage,
        changeEntries,
        changeSort,
        applyDateRange,
        setDatePreset,
    };
}
