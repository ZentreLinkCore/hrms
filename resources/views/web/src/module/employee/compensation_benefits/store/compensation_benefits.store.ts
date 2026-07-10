import { defineStore } from "pinia";
import { computed, ref, watch } from "vue";
import { useToast } from "primevue/usetoast";
import { useCompensationBenefitsApi } from "../api/compensation_benefits.api";
import type { ClaimFormData, ClaimRecord, CompensationProfile } from "../types/types.compensation_benefits";
import { createInitialClaimFormData } from "../utils/compensation_benefits.utils";

export const useCompensationBenefitsStore = defineStore("employeeCompensationBenefits", () => {
    const apiRequest = useCompensationBenefitsApi();
    const toast = useToast();

    const activeTab = ref("salary");
    const isLoading = ref(false);

    const compensation = ref<CompensationProfile | null>(null);
    const claims = ref<ClaimRecord[]>([]);

    const searchInput = ref("");
    const searchQuery = ref("");
    const selectedStatus = ref("");
    const selectedType = ref("");

    const sortBy = ref("date_filed");
    const sortDesc = ref(true);

    const currentPage = ref(1);
    const itemsPerPage = ref(5);

    const isModalOpen = ref(false);
    const isSubmitting = ref(false);

    const formData = ref<ClaimFormData>(createInitialClaimFormData());
    const formErrors = ref<Record<string, string | null>>({});

    let debounceTimeout: ReturnType<typeof setTimeout> | null = null;
    watch(searchInput, (newVal) => {
        if (debounceTimeout) clearTimeout(debounceTimeout);
        debounceTimeout = setTimeout(() => {
            searchQuery.value = newVal;
        }, 400);
    });

    watch([searchQuery, selectedStatus, selectedType], () => {
        currentPage.value = 1;
    });

    watch(() => formData.value.claim_type, () => { formErrors.value.claim_type = null; });
    watch(() => formData.value.amount, () => { formErrors.value.amount = null; });
    watch(() => formData.value.claim_date, () => { formErrors.value.claim_date = null; });
    watch(() => formData.value.description, () => { formErrors.value.description = null; });

    async function fetchCompensationData() {
        isLoading.value = true;
        try {
            const response = await apiRequest.getCompensationDetails();
            if (response.success) compensation.value = response.data;
        } catch (error) {
            console.error("Failed to load compensation structure:", error);
            toast?.add({ severity: "error", summary: "Load Error", detail: "Unable to retrieve salary details.", life: 3000 });
        } finally {
            isLoading.value = false;
        }
    }

    async function fetchClaims() {
        isLoading.value = true;
        try {
            const response = await apiRequest.getClaims();
            if (response.success) claims.value = response.data || [];
        } catch (error) {
            console.error("Failed to load claims list:", error);
            toast?.add({ severity: "error", summary: "Load Error", detail: "Unable to retrieve claims history.", life: 3000 });
        } finally {
            isLoading.value = false;
        }
    }

    function toggleSort(field: string) {
        if (sortBy.value === field) {
            sortDesc.value = !sortDesc.value;
        } else {
            sortBy.value = field;
            sortDesc.value = false;
        }
    }

    const filteredClaims = computed(() => {
        const list = claims.value.filter((claim) => {
            const matchesSearch =
                !searchQuery.value ||
                claim.id.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                (claim.description && claim.description.toLowerCase().includes(searchQuery.value.toLowerCase()));
            const matchesStatus = selectedStatus.value === "" || claim.status.toString() === selectedStatus.value;
            const matchesType = selectedType.value === "" || claim.claim_type === selectedType.value;
            return matchesSearch && matchesStatus && matchesType;
        });

        list.sort((a, b) => {
            let aVal: any = a[sortBy.value];
            let bVal: any = b[sortBy.value];
            if (typeof aVal === "string") {
                aVal = aVal.toLowerCase();
                bVal = String(bVal).toLowerCase();
            }
            if (aVal < bVal) return sortDesc.value ? 1 : -1;
            if (aVal > bVal) return sortDesc.value ? -1 : 1;
            return 0;
        });

        return list;
    });

    const paginatedClaims = computed(() => {
        const start = (currentPage.value - 1) * itemsPerPage.value;
        return filteredClaims.value.slice(start, start + itemsPerPage.value);
    });

    const totalPages = computed(() => Math.ceil(filteredClaims.value.length / itemsPerPage.value) || 1);

    const paginationData = computed(() => {
        const total = filteredClaims.value.length;
        const from = total === 0 ? 0 : (currentPage.value - 1) * itemsPerPage.value + 1;
        const to = Math.min(currentPage.value * itemsPerPage.value, total);
        return { from, to, total };
    });

    function validateClaim() {
        const errors: Record<string, string> = {};
        const data = formData.value;
        if (!data.claim_type) errors.claim_type = "Please select benefit claim type.";
        if (!data.amount || data.amount <= 0) errors.amount = "Please enter valid claim amount.";
        if (!data.claim_date) {
            errors.claim_date = "Claim date is required.";
        } else if (new Date(data.claim_date) > new Date()) {
            errors.claim_date = "Claim date cannot be in the future.";
        }
        if (!data.description || data.description.trim().length < 10) {
            errors.description = "Reason must explain the claim detail (min 10 chars).";
        }
        formErrors.value = errors;
        return Object.keys(errors).length === 0;
    }

    function simulateDocUpload(fileObj: any) {
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.floor(Math.random() * 20) + 15;
            if (progress >= 100) {
                progress = 100;
                fileObj.status = "done";
                fileObj.progress = 100;
                clearInterval(interval);
            } else {
                fileObj.progress = progress;
            }
        }, 150);
    }

    function addClaimDocuments(filesList: FileList) {
        formErrors.value.documents = null;
        const maxFileSize = 5 * 1024 * 1024;
        const allowedTypes = ["application/pdf", "image/jpeg", "image/png", "image/jpg"];

        for (let i = 0; i < filesList.length; i++) {
            const file = filesList[i];
            if (!allowedTypes.includes(file.type)) {
                toast?.add({ severity: "warn", summary: "Invalid File", detail: `${file.name} is not supported.`, life: 3000 });
                continue;
            }
            if (file.size > maxFileSize) {
                toast?.add({ severity: "warn", summary: "File Too Large", detail: `${file.name} exceeds 5MB.`, life: 3000 });
                continue;
            }
            if (formData.value.documents.some((doc: any) => doc.name === file.name)) continue;

            const fileObj: any = {
                name: file.name,
                size: (file.size / 1024).toFixed(1) + " KB",
                type: file.type,
                progress: 0,
                status: "uploading",
                file,
            };
            formData.value.documents.push(fileObj);
            simulateDocUpload(fileObj);
        }
    }

    function removeClaimDocument(index: number) {
        formData.value.documents.splice(index, 1);
    }

    function resetForm() {
        formData.value = createInitialClaimFormData();
        formErrors.value = {};
    }

    async function submitClaim() {
        if (!validateClaim()) return;
        isSubmitting.value = true;
        try {
            const payload = {
                claim_type: formData.value.claim_type,
                amount: Number(formData.value.amount),
                claim_date: formData.value.claim_date,
                description: formData.value.description,
                receipt: formData.value.documents.map((doc: any) => doc.name).join(", "),
            };

            const result = await apiRequest.submitClaim(payload);
            if (result.success) {
                toast?.add({ severity: "success", summary: "Claim Submitted", detail: result.message || "Reimbursement filed successfully.", life: 4000 });
                claims.value.unshift(result.data);
                isModalOpen.value = false;
                resetForm();
            }
        } catch (error) {
            console.error(error);
            toast?.add({ severity: "error", summary: "Filing Failed", detail: "Unable to process claim submission.", life: 4000 });
        } finally {
            isSubmitting.value = false;
        }
    }

    function clearFilters() {
        searchInput.value = "";
        searchQuery.value = "";
        selectedStatus.value = "";
        selectedType.value = "";
        currentPage.value = 1;
    }

    return {
        activeTab,
        isLoading,
        compensation,
        claims,
        searchInput,
        searchQuery,
        selectedStatus,
        selectedType,
        sortBy,
        sortDesc,
        currentPage,
        totalPages,
        paginationData,
        toggleSort,
        clearFilters,
        isModalOpen,
        isSubmitting,
        formData,
        formErrors,
        validateClaim,
        addClaimDocuments,
        removeClaimDocument,
        resetForm,
        submitClaim,
        fetchCompensationData,
        fetchClaims,
        filteredClaims,
        paginatedClaims,
    };
});