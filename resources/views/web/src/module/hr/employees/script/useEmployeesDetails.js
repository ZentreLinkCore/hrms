import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import { Modal } from "bootstrap";
import { useApiRequest } from "./useApiRequest";
import { data } from "jquery";

export function useEmployeesDetails() {
    
    const route = useRoute();
    const apiRequest = useApiRequest();

    const isSpinner = ref(false);
    const data = ref({});
    // const isModalOpen = ref({});

    const isLoading = ref({
        'allowance': false,
        'leave': false,
        'attachment': false,
        'education': false,
        'experience': false,
    });

    const fetchEmployeeDetails = async (params = {}) => {
        isSpinner.value = true;
        await apiRequest.getEmployeeDetails(params).then((res) => {
            data.value = res.employee;
            isSpinner.value = false;
        })
    }

    onMounted(() => {
        fetchEmployeeDetails({
            empid: route.query.empid || null,
        });
        // isModalOpen.value = new Modal(document.getElementById('searchFilter'));
    });

    return {
        isSpinner,
        isLoading,
        fetchEmployeeDetails,
        data
        // isModalOpen
    };
}
