import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import { useApiRequest } from "./useApiRequest";

export function useEmployees() {
    
    const route = useRoute();
    const apiRequest = useApiRequest();

    const isLoading = ref(false);
    const filter = ref({});
    const employees = ref([]);
    const totalEmployees = ref(0);
    const isModalOpen = ref(false);

    async function fetchEmployees(params = {}) {
        isLoading.value = true;
        await apiRequest.getEmployees(params).then((res) => {
            employees.value = res.employees;
            filter.value = res.filter;
            totalEmployees.value = res.list;

            isModalOpen.value = false;
            isLoading.value = false;
        })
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
        isModalOpen
    };
}
