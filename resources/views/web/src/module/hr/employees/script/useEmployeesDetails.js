import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import { useApiRequest } from "./useApiRequest";
import { useToast } from "primevue/usetoast";

export function useEmployeesDetails() {
    
    const route = useRoute();
    const apiRequest = useApiRequest();
    const toast = useToast();
    const showAllowanceModal = ref(false);
    const showUpdateAllowanceModal = ref(false);
    const allowances = ref([]);
    const leaves = ref([]);
    const attachments = ref([]);
    const background = ref({
        education: [],
        experience: []
    });
    
    const fetchTableData = async (params = {}) => {
        const res = await apiRequest.getTableData(params);
        return res.dataTable;
    };

    const handleSubmitTableRow = async (type, field, idacct) => {
        const result = await Swal.fire({
            title: 'Are you sure',
            text: 'You want to submit this Allowance?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, submit it!',
            cancelButtonText: 'Cancel',
        });

        if (result.isConfirmed) {
            showAllowanceModal.value = false;

            const params = { type, data: field, idacct };
            const res = await apiRequest.submitData(params);

            if (res) {
                const response = await fetchTableData({ idacct, type });
                toast.add({ severity: 'success', summary: 'Success', detail: res.message, life: 3000 });
                return response;
            }
        }
    };
    
    const handleDeleteTableRow = async (type, id, idacct) => {
        const res = await Swal.fire({
            title: "Are you sure",
            text: 'You want to delete this Allowance?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
        });
        
        if (res.isConfirmed) {
            const params = { type };
            const res = await apiRequest.deleteData(id, params);
            console.log(res);
        }
        
        if (res) {
            const response = await fetchTableData({ idacct, type });
            toast.add({ severity: 'success', summary: 'Success', detail: res.message, life: 3000 });
            return response;
        }
    }
    
    const handleUpdateTableRow = async (type, field, idacct) => {
        console.log(field);
        
        const res = await Swal.fire({
            title: "Are you sure",
            text: 'You want to update this Allowance?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
        });
        
        if (res.isConfirmed) {
            const params = { type, data: field };
            const res = await apiRequest.updateData(field.id, params);
            
            if (res) {
                const response = await fetchTableData({ idacct, type });
                toast.add({ severity: 'success', summary: 'Success', detail: res.message, life: 3000 });
                return response;
            }
        }
    }

    return {
        handleSubmitTableRow,
        showAllowanceModal,
        fetchTableData,
        allowances,
        leaves,
        attachments,
        background,
        handleDeleteTableRow,
        showUpdateAllowanceModal,
        handleUpdateTableRow,
    };
}
