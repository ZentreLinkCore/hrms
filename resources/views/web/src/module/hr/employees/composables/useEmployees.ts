import type { EmployeesItem, EmployeesFilters } from '../types/types.employees';
import { ref, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useEmployeesApi } from "../api/employees.api";
import type { GetEmployeesParams } from "../api/employees.api";

export function useEmployees() {
    const route = useRoute();
    const router = useRouter();
    const apiRequest = useEmployeesApi();

    const isLoading = ref<boolean>(false);
    const filter = ref<{ units: any[]; positions: any[] }>({
        units: [],
        positions: []
    });
    const employees = ref<Record<string, any>>({ data: [] });
    const totalEmployees = ref(0);
    const isModalOpen = ref<boolean>(false);

    // Filter State
    const searchQuery = ref("");
    const selectedUnit = ref("");
    const selectedPosition = ref("");

    let isInitializing = true;
    let searchTimeout: ReturnType<typeof setTimeout> | null = null;

    // Watchers for immediate dropdown filtering
    watch([selectedUnit, selectedPosition], () => {
        if (isInitializing) return;

        fetchEmployees({
            unit: selectedUnit.value,
            position: selectedPosition.value,
            page: 1 // Reset to page 1 on filter change
        });

        router.replace({
            query: {
                ...route.query,
                unit: selectedUnit.value || undefined,
                position: selectedPosition.value || undefined,
                page: 1
            }
        });
    });

    // Watcher for debounced search filtering
    watch(searchQuery, (newSearch) => {
        if (isInitializing) return;

        if (searchTimeout) clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            fetchEmployees({
                search: newSearch,
                page: 1 // Reset to page 1 on filter change
            });

            router.replace({
                query: {
                    ...route.query,
                    search: newSearch || undefined,
                    page: 1
                }
            });
        }, 300);
    });

    async function fetchEmployees(params: GetEmployeesParams = {}) {
        isLoading.value = true;

        // Merge active filters with passed params
        const mergedParams: GetEmployeesParams = {
            search: searchQuery.value || undefined,
            unit: selectedUnit.value || undefined,
            position: selectedPosition.value || undefined,
            page: 1,
            ...params
        };

        // Clean out empty/null/undefined params
        const cleanParams = Object.fromEntries(
            Object.entries(mergedParams).filter(([_, v]) => v !== undefined && v !== null && v !== "")
        ) as GetEmployeesParams;

        await apiRequest.getEmployees(cleanParams).then((res) => {
            employees.value = res.employees;
            if (res.filter) {
                filter.value = res.filter;
            }
            totalEmployees.value = res.list || 0;

            isModalOpen.value = false;
            isLoading.value = false;
        }).catch(() => {
            isLoading.value = false;
        });
    }

    onMounted(() => {
        // Initialize state from route query parameters
        searchQuery.value = (route.query.search as string) || "";
        selectedUnit.value = (route.query.unit as string) || "";
        selectedPosition.value = (route.query.position as string) || "";

        const routeParams: GetEmployeesParams = {
            page: (route.query.page as string) || 1,
            empid: (route.query.empid as string) || null,
            position: (route.query.position as string) || null,
            unit: (route.query.unit as string) || null,
            search: (route.query.search as string) || null,
        };

        fetchEmployees(routeParams);

        // Allow watchers to run on user changes after mount initialization
        setTimeout(() => {
            isInitializing = false;
        }, 50);
    });

    return {
        fetchEmployees,
        isLoading,
        employees,
        filter,
        totalEmployees,
        isModalOpen,
        searchQuery,
        selectedUnit,
        selectedPosition
    };
}
