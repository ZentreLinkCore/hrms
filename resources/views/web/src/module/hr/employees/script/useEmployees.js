import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import { Modal } from "bootstrap";

export function useEmployees() {
    
    const route = useRoute();
    
    const isLoading = ref(false);
    const filter = ref({});
    const employees = ref([]);
    const totalEmployees = ref(0);
    const isModalOpen = ref({});

    async function fetchEmployees(params = {}) {
        isLoading.value = true;
        await http.get("api/hr/employees", { params }).then((res) => {
            employees.value = res.data.employees;
            filter.value = res.data.filter;
            totalEmployees.value = res.data.list;

            isModalOpen.value.hide();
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
        isModalOpen.value = new Modal(document.getElementById('searchFilter'));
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
