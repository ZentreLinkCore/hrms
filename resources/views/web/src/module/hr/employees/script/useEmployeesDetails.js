import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useApiRequest } from "./useApiRequest";
import { useToast } from "vue-toastification";

export function useEmployeesDetails() {
    
    const route = useRoute();
    const router = useRouter();
    const apiRequest = useApiRequest();
    const toast = useToast();
    const showAllowanceModal = ref(false);
    const showUpdateAllowanceModal = ref(false);
    const showLeaveModal = ref(false);
    const showUpdateLeaveModal = ref(false);
    const showAttachmentModal = ref(false);
    const showEducationalModal = ref(false);
    const showUpdateEducationalModal = ref(false);
    const showEmploymentModal = ref(false);
    const showUpdateEmploymentModal = ref(false);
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
        let upperCase;
        if (type == 'education') {
            upperCase = 'Educational Background';
        } else if (type == 'employment') {
            upperCase = 'Employment History';
        } else {
            upperCase = type.charAt(0).toUpperCase() + type.slice(1);
        }
        
        const result = await Swal.fire({
            title: 'Are you sure',
            text: 'You want to submit this ' + upperCase + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, submit it!',
            cancelButtonText: 'Cancel',
        });

        if (result.isConfirmed) {
            showAllowanceModal.value = false;
            showLeaveModal.value = false;
            showAttachmentModal.value = false;
            showEducationalModal.value = false;
            showEmploymentModal.value = false;
            
            let params = {};
            if(type == 'attachment'){                    
                params  = new FormData();
                params.append('type', type);
                params.append('id', idacct);
                params.append('empid', route.query.empid);
                params.append('doctype', field.doctype);
                params.append('file', field.file);
            }else{
                params = { type, data: field, idacct };
            }

            const res = await apiRequest.submitData(params);

            if (res) {
                const response = await fetchTableData({ idacct, type });
                toast.success(res.message, { timeout: 3000});
                return response;
            }
        }
    };
    
    const handleDeleteTableRow = async (type, id, idacct) => {
        let upperCase;
        if (type == 'education') {
            upperCase = 'Educational Background';
        } else if (type == 'employment') {
            upperCase = 'Employment History';
        } else {
            upperCase = type.charAt(0).toUpperCase() + type.slice(1);
        }
        
        const res = await Swal.fire({
            title: "Are you sure",
            text: 'You want to delete this ' + upperCase + '?',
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
            
             if (res) {
                const response = await fetchTableData({ idacct, type });
                toast.success(res.message, { timeout: 3000});
                return response;
            }
        }
    }
    
    const handleUpdateTableRow = async (type, field, idacct) => {
        let upperCase;
        if (type == 'education') {
            upperCase = 'Educational Background';
        } else if (type == 'employment') {
            upperCase = 'Employment History';
        } else {
            upperCase = type.charAt(0).toUpperCase() + type.slice(1);
        }
        
        const res = await Swal.fire({
            title: "Are you sure",
            text: 'You want to update this ' + upperCase + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
        });
        
        if (res.isConfirmed) {
            showUpdateAllowanceModal.value = false;
            showUpdateLeaveModal.value = false;
            showUpdateEducationalModal.value = false;
            showUpdateEmploymentModal.value = false;

            const params = { type, data: field };
            const res = await apiRequest.updateData(field.id, params);
            
            if (res) {
                const response = await fetchTableData({ idacct, type });
                toast.success(res.message, { timeout: 3000});
                return response;
            }
        }
    }
    
    const changePage = async (page, type, idacct) => {
        const response = await fetchTableData({ page, idacct, type });
        return response;
    }
    
    const handleUpdateDetails = async (form, params) => {
        const result = await form.validateForm();
        if (result !== true) {
            toast.warning('Please complete all required fields before updating', { timeout: 3000});
            const res = {
                'errors': result,
            }
            return res;
        }
        
        const res = await Swal.fire({
            title: "Are you sure",
            text: 'You really want to update the employee details?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
        });
        
        if (res.isConfirmed) {
            await apiRequest.updateEmployeeDetails(params).then((res) => {
                toast.success(res.message, { timeout: 3000});
                if (route.query.empid && route.query.empid !== params.empid) {
                    router.push({ name: 'hr_employee_details', query: { empid: params.empid } });
                }
            }).catch((err) => {
                console.log(err);
                toast.error("Failed to update employee details", { timeout: 3000 });
            });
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
        changePage,
        showLeaveModal,
        showUpdateLeaveModal,
        showAttachmentModal,
        showEducationalModal,
        showUpdateEducationalModal,
        showEmploymentModal,
        showUpdateEmploymentModal,
        handleUpdateDetails,
    };
}
