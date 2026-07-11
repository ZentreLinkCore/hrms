import type { EmployeesItem, EmployeesFilters } from '../types/types.employees';
import { ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useEmployeesApi } from "../api/employees.api";
import { useToast } from "vue-toastification";
import { confirmAlert } from "@/src/utils/confirmAlert";

export function useEmployeesDetails() {
    const route = useRoute();
    const router = useRouter();
    const apiRequest = useEmployeesApi();
    const toast = useToast();
    const showAllowanceModal = ref<boolean>(false);
    const showUpdateAllowanceModal = ref<boolean>(false);
    const showLeaveModal = ref<boolean>(false);
    const showUpdateLeaveModal = ref<boolean>(false);
    const showAttachmentModal = ref<boolean>(false);
    const showEducationalModal = ref<boolean>(false);
    const showUpdateEducationalModal = ref<boolean>(false);
    const showEmploymentModal = ref<boolean>(false);
    const showUpdateEmploymentModal = ref<boolean>(false);
    const isProcessing = ref<boolean>(false);
    const allowances = ref<any[]>([]);
    const leaves = ref<any[]>([]);
    const attachments = ref<any[]>([]);
    const background = ref<{ education: any[]; experience: any[] }>({
        education: [],
        experience: []
    });
    
    const fetchTableData = async (params: Record<string, any> = {}) => {
        const res = await apiRequest.getTableData(params);
        return res.dataTable;
    };

    const handleSubmitTableRow = async (type: string, field: Record<string, any>, idacct: string | number) => {
        let upperCase: string;
        if (type === "education") {
            upperCase = "Educational Background";
        } else if (type === "employment") {
            upperCase = "Employment History";
        } else {
            upperCase = type.charAt(0).toUpperCase() + type.slice(1);
        }
        
        showAttachmentModal.value = false;
        showEducationalModal.value = false;
        showEmploymentModal.value = false;
        showLeaveModal.value = false;

        const isConfirmed = await confirmAlert({
            type: "info",
            title: "Confirm Submission",
            message: `You are about to submit this <b>${upperCase}</b>. Do you want to proceed?`,
            confirmText: "Yes, submit it!",
            cancelText: "Cancel"
        });

        if (isConfirmed) {
            isProcessing.value = true;
            try {
                showAllowanceModal.value = false;
                showLeaveModal.value = false;
                
                let params: FormData | Record<string, any> = {};
                if (type === "attachment") {
                    params = new FormData();
                    params.append("type", type);
                    params.append("id", String(idacct));
                    params.append("empid", (route.query.empid as string) || "");
                    params.append("doctype", field.doctype);
                    params.append("file", field.file);
                } else {
                    params = { type, data: field, idacct };
                }

                const res = await apiRequest.submitData(params);

                if (res) {
                    const response = await fetchTableData({ idacct, type });
                    toast.success(res.message);
                    return response;
                }
            } finally {
                isProcessing.value = false;
            }
        }
    };
    
    const handleDeleteTableRow = async (type: string, id: string | number, idacct: string | number, itemName = "") => {
        let upperCase: string;
        if (type === "education") {
            upperCase = "Educational Background";
        } else if (type === "employment") {
            upperCase = "Employment History";
        } else {
            upperCase = type.charAt(0).toUpperCase() + type.slice(1);
        }

        showEducationalModal.value = false;
        showEmploymentModal.value = false;
        showLeaveModal.value = false;

        const isConfirmed = await confirmAlert({
            type: "danger",
            title: "Confirm Delete?",
            confirmText: "Delete " + (type === "leaves" ? "Entitlement" : upperCase),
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
                    toast.success(res.message);
                    return response;
                }
            } finally {
                isProcessing.value = false;
            }
        }
    };
    
    const handleUpdateTableRow = async (type: string, field: Record<string, any>, idacct: string | number) => {
        let upperCase: string;
        if (type === "education") {
            upperCase = "Educational Background";
        } else if (type === "employment") {
            upperCase = "Employment History";
        } else {
            upperCase = type.charAt(0).toUpperCase() + type.slice(1);
        }
        
        showEducationalModal.value = false;
        showEmploymentModal.value = false;
        showLeaveModal.value = false;

        const isConfirmed = await confirmAlert({
            type: "update",
            title: "Confirm Update",
            message: `You are about to update this <b>${upperCase}</b>. Are you sure?`,
            confirmText: "Yes, update it!",
            cancelText: "Cancel"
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
                    toast.success(res.message);
                    return response;
                }
            } finally {
                isProcessing.value = false;
            }
        }
    };
    
    const changePage = async (page: number | string, type: string, idacct: string | number) => {
        const response = await fetchTableData({ page, idacct, type });
        return response;
    };
    
    const handleUpdateDetails = async (params: Record<string, any>, options: {
        apiFn?: (p: any) => Promise<any>;
        successMessage?: string | null;
        errorMessage?: string;
        onSuccess?: (res: any) => void;
        onError?: (err: any) => void;
    } = {}) => {
        const {
            apiFn             = apiRequest.updateEmployeeDetails,
            successMessage    = null,
            errorMessage      = "Failed to update details",
            onSuccess         = null,
            onError           = null,
        } = options;

        await apiFn(params).then((res: any) => {
            toast.success(successMessage ?? res.message);
            onSuccess?.(res);
        }).catch((err: any) => {
            console.log(err);
            toast.error(err.message || errorMessage);
            onError?.(err);
        });
    };

    const handleUpdateProfileImage = async (file: File, empid: string | number) => {
        const previewUrl = URL.createObjectURL(file);
        
        const isConfirmed = await confirmAlert({
            type: "info",
            title: "Review Profile Photo",
            message: `
                <div class="flex flex-col items-center gap-4 py-2">
                    <div class="w-40 h-40 rounded-2xl ring-4 ring-cyan-500/20 shadow-2xl overflow-hidden border-2 border-white dark:border-slate-700">
                        <img src="${previewUrl}" class="w-full h-full object-cover" alt="Preview" />
                    </div>
                    <div class="text-center">
                        <p class="text-sm font-bold text-slate-900 dark:text-white">Does this look correct?</p>
                        <p class="text-xs text-slate-500 mt-1">Check carefully before confirming the upload.</p>
                    </div>
                </div>
            `,
            confirmText: "Yes, Upload Now",
            cancelText: "Cancel"
        });

        // Clean up memory
        URL.revokeObjectURL(previewUrl);

        if (isConfirmed) {
            isProcessing.value = true;
            try {
                const formData = new FormData();
                formData.append("profile_image", file);
                formData.append("empid", String(empid));
                
                const res = await apiRequest.updateProfile(formData);
                if (res) {
                    toast.success(res.message || "Profile image updated successfully");
                    return res;
                }
            } catch (error) {
                console.error("Profile image update error:", error);
                toast.error("Failed to update profile image");
                return false;
            } finally {
                isProcessing.value = false;
            }
        }
        return false;
    };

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
        handleUpdateProfileImage,
        isProcessing,
    };
}
