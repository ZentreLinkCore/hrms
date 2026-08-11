import { defineStore } from "pinia";
import { computed, ref, watch } from "vue";
import { useToast } from "primevue/usetoast";
import { useLoansApi } from "../api/loans.api";
import type { LoanFormData, LoanMetrics, LoanRecord } from "../types/types.loans";
import { createInitialLoanFormData, INTEREST_RATES } from "../utils/loans.utils";

export const useLoansStore = defineStore("employeeLoans", () => {
    const apiRequest = useLoansApi();
    const toast = useToast();

    const loans = ref<LoanRecord[]>([]);
    const dbLoanTypes = ref<{ id: number; code: string; name: string; type: number }[]>([]);
    const dbPayPeriods = ref<{ id: number; value: string; label: string }[]>([]);
    const searchInput = ref("");
    const searchQuery = ref("");
    const selectedStatus = ref("");
    const selectedType = ref("");
    const isLoading = ref(false);

    const sortBy = ref("created_at");
    const sortDesc = ref(true);

    const currentPage = ref(1);
    const itemsPerPage = ref(5);

    const isModalOpen = ref(false);
    const currentStep = ref(1);
    const isSubmitting = ref(false);

    const formData = ref<LoanFormData>(createInitialLoanFormData());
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

    watch(() => formData.value.loan_type, () => { formErrors.value.loan_type = null; });
    watch(() => formData.value.amount_requested, () => { formErrors.value.amount_requested = null; });
    watch(() => formData.value.reason, () => { formErrors.value.reason = null; });
    watch(() => formData.value.tenure, () => { formErrors.value.tenure = null; });
    watch(() => formData.value.start_date, () => { formErrors.value.start_date = null; });
    watch(() => formData.value.agree_to_terms, () => { formErrors.value.agree_to_terms = null; });

    const calculations = computed(() => {
        const amount = Number(formData.value.amount_requested) || 0;
        const tenure = Number(formData.value.tenure) || 0;
        const type = formData.value.loan_type;
        
        // Match rate from DB transactiontype.rate column
        const dbType = dbLoanTypes.value.find((lt: any) => lt.name === type);
        const rate = dbType && typeof (dbType as any).rate === "number" ? (dbType as any).rate : (INTEREST_RATES[type] || 0.02);

        if (amount <= 0 || tenure <= 0) {
            return {
                ratePercentage: (rate * 100).toFixed(1),
                totalInterest: 0,
                totalRepayment: 0,
                monthlyDeduction: 0,
                principalDeduction: 0,
                interestDeduction: 0,
            };
        }

        const years = tenure / 12;
        const totalInterest = amount * rate * years;
        const totalRepayment = amount + totalInterest;
        const monthlyDeduction = totalRepayment / tenure;
        const principalDeduction = amount / tenure;
        const interestDeduction = totalInterest / tenure;

        return {
            ratePercentage: (rate * 100).toFixed(1),
            totalInterest,
            totalRepayment,
            monthlyDeduction,
            principalDeduction,
            interestDeduction,
        };
    });

    async function fetchLoans() {
        isLoading.value = true;
        try {
            const response = await apiRequest.getLoans();
            loans.value = response.data || [];
            if (response.loan_types && response.loan_types.length > 0) {
                dbLoanTypes.value = response.loan_types;
            }
            if (response.open_pay_periods && response.open_pay_periods.length > 0) {
                dbPayPeriods.value = response.open_pay_periods;
            }
        } catch (error) {
            console.error("Failed to load loans:", error);
            toast?.add({ severity: "error", summary: "Load Error", detail: "Unable to retrieve loan history.", life: 3000 });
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

    const filteredLoans = computed(() => {
        const list = loans.value.filter((loan) => {
            const matchesSearch =
                !searchQuery.value ||
                loan.id.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                (loan.reason && loan.reason.toLowerCase().includes(searchQuery.value.toLowerCase()));

            const matchesStatus = selectedStatus.value === "" || loan.status.toString() === selectedStatus.value;
            const matchesType = selectedType.value === "" || loan.loan_type === selectedType.value;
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

    const paginatedLoans = computed(() => {
        const start = (currentPage.value - 1) * itemsPerPage.value;
        return filteredLoans.value.slice(start, start + itemsPerPage.value);
    });

    const totalPages = computed(() => Math.ceil(filteredLoans.value.length / itemsPerPage.value) || 1);

    const paginationData = computed(() => {
        const total = filteredLoans.value.length;
        const from = total === 0 ? 0 : (currentPage.value - 1) * itemsPerPage.value + 1;
        const to = Math.min(currentPage.value * itemsPerPage.value, total);
        return { from, to, total };
    });

    const metrics = computed<LoanMetrics>(() => {
        const approvedLoans = loans.value.filter((loan) => loan.status === 1);
        return {
            activeBalance: approvedLoans.reduce((sum, loan) => sum + (loan.amount_requested - (loan.paid_amount || 0)), 0),
            totalApprovedCount: approvedLoans.length,
            totalPendingCount: loans.value.filter((loan) => loan.status === 0).length,
            nextDeductionAmount: approvedLoans.reduce((sum, loan) => sum + loan.monthly_deduction, 0),
        };
    });

    function validateStep(step: number) {
        const errors: Record<string, string> = {};
        const data = formData.value;

        if (step === 1) {
            if (!data.loan_type) errors.loan_type = "Loan type is required.";
            if (!data.amount_requested || data.amount_requested <= 0) {
                errors.amount_requested = "Please enter a valid amount greater than 0.";
            } else if (data.amount_requested > 500000) {
                errors.amount_requested = "Maximum loan amount allowed is ₱500,000.";
            }
            if (!data.reason || data.reason.trim().length < 10) {
                errors.reason = "Reason must be at least 10 characters long.";
            } else if (data.reason.length > 250) {
                errors.reason = "Reason cannot exceed 250 characters.";
            }
        } else if (step === 2) {
            if (!data.tenure) errors.tenure = "Please select tenure.";
            if (!data.start_date) {
                errors.start_date = "Please select a start pay period.";
            }
        } else if (step === 3) {
            if (!data.agree_to_terms) errors.agree_to_terms = "You must agree to the Terms & Conditions to proceed.";
            if (
                data.documents.length === 0 &&
                ["Housing Loan", "Car Loan", "Educational Loan"].includes(data.loan_type)
            ) {
                errors.documents = "Supporting documents are required for this loan type.";
            }
        }

        formErrors.value = errors;
        return Object.keys(errors).length === 0;
    }

    function nextStep() {
        if (validateStep(currentStep.value) && currentStep.value < 3) currentStep.value++;
    }

    function prevStep() {
        if (currentStep.value > 1) currentStep.value--;
    }

    function simulateFileUpload(fileObj: any) {
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.floor(Math.random() * 20) + 10;
            if (progress >= 100) {
                progress = 100;
                fileObj.status = "done";
                fileObj.progress = 100;
                clearInterval(interval);
            } else {
                fileObj.progress = progress;
            }
        }, 200);
    }

    function addDocuments(filesList: FileList) {
        formErrors.value.documents = null;
        const maxFileSize = 5 * 1024 * 1024;
        const allowedTypes = ["application/pdf", "image/jpeg", "image/png", "image/jpg"];

        for (let i = 0; i < filesList.length; i++) {
            const file = filesList[i];
            if (!allowedTypes.includes(file.type)) {
                toast?.add({ severity: "warn", summary: "Invalid File Type", detail: `${file.name} is not a PDF, PNG, or JPG.`, life: 3000 });
                continue;
            }
            if (file.size > maxFileSize) {
                toast?.add({ severity: "warn", summary: "File Too Large", detail: `${file.name} exceeds the 5MB size limit.`, life: 3000 });
                continue;
            }
            if (formData.value.documents.some((doc) => doc.name === file.name)) continue;

            const fileObj: any = {
                name: file.name,
                size: (file.size / 1024).toFixed(1) + " KB",
                type: file.type,
                progress: 0,
                status: "uploading",
                file,
            };
            formData.value.documents.push(fileObj);
            simulateFileUpload(fileObj);
        }
    }

    function removeDocument(index: number) {
        formData.value.documents.splice(index, 1);
    }

    function resetForm() {
        formData.value = createInitialLoanFormData();
        formErrors.value = {};
        currentStep.value = 1;
    }

    function clearFilters() {
        searchInput.value = "";
        searchQuery.value = "";
        selectedStatus.value = "";
        selectedType.value = "";
        currentPage.value = 1;
    }

    async function submitApplication() {
        if (!validateStep(3)) return;

        isSubmitting.value = true;
        try {
            const payload = {
                loan_type: formData.value.loan_type,
                amount_requested: Number(formData.value.amount_requested),
                reason: formData.value.reason,
                tenure: Number(formData.value.tenure),
                interest_rate: Number(calculations.value.ratePercentage),
                monthly_deduction: Number(calculations.value.monthlyDeduction.toFixed(2)),
                start_date: formData.value.start_date,
                documents: formData.value.documents.map((doc) => doc.name),
            };

            const result = await apiRequest.submitLoan(payload);
            if (result.success) {
                toast?.add({ severity: "success", summary: "Application Submitted", detail: result.message || "Loan applied successfully.", life: 4000 });
                loans.value.unshift(result.data);
                isModalOpen.value = false;
                resetForm();
            }
        } catch (error) {
            console.error("Submission failed:", error);
            toast?.add({ severity: "error", summary: "Submission Failed", detail: "An error occurred while submitting your application. Please try again.", life: 4000 });
        } finally {
            isSubmitting.value = false;
        }
    }

    return {
        loans,
        dbLoanTypes,
        dbPayPeriods,
        searchInput,
        searchQuery,
        selectedStatus,
        selectedType,
        isLoading,
        fetchLoans,
        filteredLoans,
        paginatedLoans,
        currentPage,
        totalPages,
        paginationData,
        sortBy,
        sortDesc,
        toggleSort,
        metrics,
        clearFilters,
        isModalOpen,
        currentStep,
        isSubmitting,
        formData,
        formErrors,
        calculations,
        interestRates: INTEREST_RATES,
        nextStep,
        prevStep,
        addDocuments,
        removeDocument,
        resetForm,
        submitApplication,
    };
});