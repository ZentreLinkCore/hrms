import { ref, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useApiRequest } from "./useApiRequest";

export function useEmployees() {
    
    const route = useRoute();
    const router = useRouter();
    const apiRequest = useApiRequest();

    const isLoading = ref(false);
    const filter = ref({
        units: [],
        positions: []
    });
    const employees = ref({ data: [] });
    const totalEmployees = ref(0);
    const isModalOpen = ref(false);

    // Filter State
    const searchQuery = ref('');
    const selectedUnit = ref('');
    const selectedPosition = ref('');

    let isInitializing = true;
    let searchTimeout = null;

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

    async function fetchEmployees(params = {}) {
        isLoading.value = true;

        // Merge active filters with passed params
        const mergedParams = {
            search: searchQuery.value || undefined,
            unit: selectedUnit.value || undefined,
            position: selectedPosition.value || undefined,
            page: 1,
            ...params
        };

        // Clean out empty/null/undefined params
        const cleanParams = Object.fromEntries(
            Object.entries(mergedParams).filter(([_, v]) => v !== undefined && v !== null && v !== "")
        );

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
        searchQuery.value = route.query.search || '';
        selectedUnit.value = route.query.unit || '';
        selectedPosition.value = route.query.position || '';

        const routeParams = {
            page: route.query.page || 1,
            empid: route.query.empid || null,
            position: route.query.position || null,
            unit: route.query.unit || null,
            search: route.query.search || null,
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
