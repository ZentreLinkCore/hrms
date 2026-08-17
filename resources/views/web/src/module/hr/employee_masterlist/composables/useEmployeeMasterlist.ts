import { ref, computed, onMounted, inject, getCurrentInstance } from "vue";
import type { MasterlistPaginationData, EmployeeMasterlistItem, MasterlistStats } from "../types/types.employee_masterlist";
import { employeeMasterlistApi } from "../api/employee_masterlist.api";

export function useEmployeeMasterlist() {
    const isLoading = ref<boolean>(false);
    const masterlist = ref<MasterlistPaginationData>({ data: [] });
    const entriesPerPage = ref<number | string>(10);
    const searchQuery = ref<string>("");
    const sortDirection = ref<string>("");
    const filterMasterlist = ref<Record<string, any>>({});
    const activeParams = ref<Record<string, any>>({});

    const printContent = inject<((id: string) => void) | undefined>("printContent", undefined);
    const { proxy } = getCurrentInstance() || {};

    const stats = computed<MasterlistStats>(() => {
        const rows: EmployeeMasterlistItem[] = masterlist.value?.data ?? [];
        const total = masterlist.value?.total ?? rows.length;
        const active = rows.filter((r) => r.status === 1).length;
        const inactive = rows.filter((r) => r.status !== 1).length;
        const depts = new Set(rows.map((r) => r.unit).filter(Boolean)).size;

        return {
            total,
            active,
            inactive,
            departments: depts || 1,
        };
    });

    async function fetchEmployeeMasterlist(params: Record<string, any> = {}) {
        isLoading.value = true;
        try {
            const merged = { ...activeParams.value, ...params, entries: entriesPerPage.value };
            activeParams.value = merged;
            const res = await employeeMasterlistApi.getMasterlist(merged);
            masterlist.value = res.empmasterlists ?? { data: [] };
        } catch (err) {
            console.error("Error fetching employee masterlist:", err);
        } finally {
            isLoading.value = false;
        }
    }

    async function changePage(page: number) {
        await fetchEmployeeMasterlist({ page });
    }

    async function filterEmpMasterlist(filterVal: any, type: string) {
        filterMasterlist.value[type] = filterVal;
        if (type === "entries") {
            entriesPerPage.value = filterVal;
        }
        if (type === "sort") {
            sortDirection.value = filterVal;
        }
        if (type === "search") {
            searchQuery.value = filterVal;
        }
        await fetchEmployeeMasterlist({ [type]: filterVal, page: 1 });
    }

    function handlePrint() {
        if (printContent) {
            printContent("printTable");
        } else if (typeof window !== "undefined") {
            window.print();
        }
    }

    function handleExport() {
        if (proxy && (proxy as any).$exportTable) {
            (proxy as any).$exportTable("printTable", "Employee Masterlist.xlsx", "masterlist");
        }
    }

    onMounted(() => {
        fetchEmployeeMasterlist();
    });

    return {
        isLoading,
        masterlist,
        entriesPerPage,
        searchQuery,
        sortDirection,
        filterMasterlist,
        stats,
        fetchEmployeeMasterlist,
        changePage,
        filterEmpMasterlist,
        handlePrint,
        handleExport,
    };
}
