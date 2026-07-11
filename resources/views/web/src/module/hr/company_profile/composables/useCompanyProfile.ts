import type { CompanyProfileItem, CompanyProfileFilters } from '../types/types.company_profile';
import { onMounted, ref } from "vue";
import { useToast } from "primevue/usetoast";
import { useCompanyProfileApi } from "../api/company_profile.api";

declare const Swal: any;

export function useCompanyProfile() {
    const toast = useToast();
    const api = useCompanyProfileApi();
    const isLoading = ref<boolean>(false);
    const company = ref<any>({});
    const isEditMode = ref<boolean>(false);
    const logoFile = ref<File | null>(null);
    const previewLogo = ref("");

    const inputClass =
        "w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm disabled:bg-slate-50 dark:disabled:bg-slate-800/50 disabled:text-slate-500 disabled:border-slate-200 dark:disabled:border-slate-800 disabled:shadow-none";

    async function getCompanyProfile() {
        isLoading.value = true;
        try {
            const res = await api.getCompanyProfile();
            company.value = res.company ?? {};
        } catch (err) {
            console.error("Error fetching company profile:", err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        getCompanyProfile();
    });

    const handleLogoChange = (event: any) => {
        const file = event.target.files[0];
        logoFile.value = file ?? null;
        if (file) {
            previewLogo.value = URL.createObjectURL(file);
        }
    };

    const handleUpdateClick = () => {
        isEditMode.value = true;
    };

    const handleCancelEdit = () => {
        isEditMode.value = false;
        logoFile.value = null;
        if (previewLogo.value) {
            URL.revokeObjectURL(previewLogo.value);
            previewLogo.value = "";
        }
    };

    const handleSaveEdit = async () => {
        const formData = new FormData();
        for (const key in company.value) {
            if (company.value[key] != null) {
                formData.append(key, company.value[key]);
            }
        }
        if (logoFile.value) {
            formData.append("logo", logoFile.value);
        }

        try {
            await api.saveCompanyProfile(formData);
            isEditMode.value = false;
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Company Profile Updated Successfully",
                life: 3000,
            });
            await getCompanyProfile();
        } catch (error: any) {
            const errorMsg = error?.response?.data?.message ?? error?.original?.response?.data?.message ?? "Update failed";
            Swal.fire({
                icon: "warning",
                title: "Warning!",
                text: errorMsg,
                width: "250px",
                timer: 3000,
                didOpen: () =>
                    Object.assign(Swal.getPopup().style, {
                        position: "fixed",
                        top: "175px",
                        borderRadius: "8px",
                        fontSize: "12px",
                        zIndex: "9999",
                    }),
            });
        }
    };

    return {
        isLoading,
        company,
        isEditMode,
        logoFile,
        previewLogo,
        inputClass,
        handleLogoChange,
        handleUpdateClick,
        handleCancelEdit,
        handleSaveEdit,
    };
}
