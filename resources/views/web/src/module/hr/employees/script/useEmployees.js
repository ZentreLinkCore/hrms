import { ref, onMounted, watch } from "vue";
import { useRoute } from "vue-router";
import { useApiRequest } from "./useApiRequest";

export function useEmployees() {
    
    const route = useRoute();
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

    // Watchers for immediate filtering
    watch([searchQuery, selectedUnit, selectedPosition], () => {
        fetchEmployees({
            search: searchQuery.value,
            unit: selectedUnit.value,
            position: selectedPosition.value,
            page: 1 // Reset to page 1 on filter change
        });
    });

    async function fetchEmployees(params = {}) {
        isLoading.value = true;
        await apiRequest.getEmployees(params).then((res) => {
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
        const routeParams = {
            page: route.query.page || 1,
            empid: route.query.empid || null,
            position: route.query.position || null,
            unit: route.query.unit || null,
        }

        fetchEmployees(routeParams);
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
