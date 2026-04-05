import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useApiRequest } from "./useApiRequest";
import { useToast } from "vue-toastification";
import { confirmAlert } from "@/src/utils/confirmAlert";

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
    const isProcessing = ref(false);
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
        
        showAttachmentModal.value = false;
        showEducationalModal.value = false;
        showEmploymentModal.value = false;
        showLeaveModal.value = false;

        const isConfirmed = await confirmAlert({
            type: 'info',
            title: 'Confirm Submission',
            message: `You are about to submit this <b>${upperCase}</b>. Do you want to proceed?`,
            confirmText: 'Yes, submit it!',
            cancelText: 'Cancel'
        });

        if (isConfirmed) {
            isProcessing.value = true;
            try {
                showAllowanceModal.value = false;
                showLeaveModal.value = false;
                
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
            } finally {
                isProcessing.value = false;
            }
        }
    };
    
    const handleDeleteTableRow = async (type, id, idacct, itemName = '') => {
        let upperCase;
        if (type == 'education') {
            upperCase = 'Educational Background';
        } else if (type == 'employment') {
            upperCase = 'Employment History';
        } else {
            upperCase = type.charAt(0).toUpperCase() + type.slice(1);
        }

        showEducationalModal.value = false;
        showEmploymentModal.value = false;
        showLeaveModal.value = false;

        const isConfirmed = await confirmAlert({
            type: 'danger',
            title: 'Confirm Delete?',
            confirmText: 'Delete ' + (type === 'leaves' ? 'Entitlement' : upperCase),
            message: itemName 
                ? `You're about to remove <span class="font-black text-slate-900 dark:text-slate-200 underline decoration-rose-500/30 decoration-2 underline-offset-4">${itemName}</span>. This record will be permanently deleted.`
                : `Are you sure you want to delete this ${upperCase}?`
        });
        
        if (isConfirmed) {
            isProcessing.value = true;
            try {
                const params = { type };
                const res = await apiRequest.deleteData(id, params);
                
                if (res) {
                    const response = await fetchTableData({ idacct, type });
                    toast.success(res.message, { timeout: 3000});
                    return response;
                }
            } finally {
                isProcessing.value = false;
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
        
        showEducationalModal.value = false;
        showEmploymentModal.value = false;
        showLeaveModal.value = false;

        const isConfirmed = await confirmAlert({
            type: 'update',
            title: 'Confirm Update',
            message: `You are about to update this <b>${upperCase}</b>. Are you sure?`,
            confirmText: 'Yes, update it!',
            cancelText: 'Cancel'
        });
        
        if (isConfirmed) {
            isProcessing.value = true;
            try {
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
            } finally {
                isProcessing.value = false;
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
        
        const isConfirmed = await confirmAlert({
            type: 'update',
            title: 'Update Details?',
            message: 'You are about to update the employee personal and professional details. This will sync across the system.',
            confirmText: 'Yes, update it!',
            cancelText: 'Cancel'
        });
        
        if (isConfirmed) {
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
        isProcessing,
    };
}
