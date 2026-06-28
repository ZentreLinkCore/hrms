import { ref, computed, watch } from "vue";
import { useApiRequest } from "./useApiRequest";
import { useToast } from "primevue/usetoast";

export function useLoans() {
  const apiRequest = useApiRequest();
  const toast = useToast();

  // Dashboard state
  const loans = ref([]);
  const searchInput = ref("");
  const searchQuery = ref("");
  const selectedStatus = ref("");
  const selectedType = ref("");
  const isLoading = ref(false);

  // Sorting state
  const sortBy = ref("created_at");
  const sortDesc = ref(true);

  // Pagination state
  const currentPage = ref(1);
  const itemsPerPage = ref(5);

  // Modal Wizard state
  const isModalOpen = ref(false);
  const currentStep = ref(1);
  const isSubmitting = ref(false);

  const initialFormData = {
    loan_type: "",
    amount_requested: null,
    reason: "",
    tenure: null,
    start_date: "",
    agree_to_terms: false,
    documents: []
  };

  const formData = ref(JSON.parse(JSON.stringify(initialFormData)));
  const formErrors = ref({});

  // Interest Rates mapping by Loan Type
  const interestRates = {
    "Salary Loan": 0.02,     // 2% flat annual interest
    "Emergency Loan": 0.015,  // 1.5% flat annual interest
    "Educational Loan": 0.01,  // 1% flat annual interest
    "Calamity Loan": 0.00,     // 0% interest
    "Housing Loan": 0.035,   // 3.5% flat annual interest
    "Car Loan": 0.04         // 4% flat annual interest
  };

  // Search input debouncer
  let debounceTimeout = null;
  watch(searchInput, (newVal) => {
    if (debounceTimeout) clearTimeout(debounceTimeout);
    debounceTimeout = setTimeout(() => {
      searchQuery.value = newVal;
    }, 400);
  });

  // Reset pagination to page 1 on filter changes
  watch([searchQuery, selectedStatus, selectedType], () => {
    currentPage.value = 1;
  });

  // Dynamic calculations for step 2
  const calculations = computed(() => {
    const amount = Number(formData.value.amount_requested) || 0;
    const tenure = Number(formData.value.tenure) || 0;
    const type = formData.value.loan_type;
    const rate = interestRates[type] || 0;

    if (amount <= 0 || tenure <= 0) {
      return {
        ratePercentage: (rate * 100).toFixed(1),
        totalInterest: 0,
        totalRepayment: 0,
        monthlyDeduction: 0,
        principalDeduction: 0,
        interestDeduction: 0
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
      interestDeduction
    };
  });

  // Fetch all loans logic
  async function fetchLoans() {
    isLoading.value = true;
    try {
      const response = await apiRequest.getLoans();
      loans.value = response.data || [];
    } catch (error) {
      console.error("Failed to load loans:", error);
      toast?.add({
        severity: "error",
        summary: "Load Error",
        detail: "Unable to retrieve loan history.",
        life: 3000
      });
    } finally {
      isLoading.value = false;
    }
  }

  // Sorting trigger method
  function toggleSort(field) {
    if (sortBy.value === field) {
      sortDesc.value = !sortDesc.value;
    } else {
      sortBy.value = field;
      sortDesc.value = false;
    }
  }

  // Filtered and Sorted list
  const filteredLoans = computed(() => {
    let list = loans.value.filter(loan => {
      const matchesSearch =
        !searchQuery.value ||
        loan.id.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        (loan.reason && loan.reason.toLowerCase().includes(searchQuery.value.toLowerCase()));

      const matchesStatus =
        selectedStatus.value === "" ||
        loan.status.toString() === selectedStatus.value;

      const matchesType =
        selectedType.value === "" ||
        loan.loan_type === selectedType.value;

      return matchesSearch && matchesStatus && matchesType;
    });

    // Apply sorting
    list.sort((a, b) => {
      let aVal = a[sortBy.value];
      let bVal = b[sortBy.value];

      if (typeof aVal === "string") {
        aVal = aVal.toLowerCase();
        bVal = bVal.toLowerCase();
      }

      if (aVal < bVal) return sortDesc.value ? 1 : -1;
      if (aVal > bVal) return sortDesc.value ? -1 : 1;
      return 0;
    });

    return list;
  });

  // Paginated display subset
  const paginatedLoans = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage.value;
    const end = start + itemsPerPage.value;
    return filteredLoans.value.slice(start, end);
  });

  // Pagination stats matching global component props
  const totalPages = computed(() => {
    return Math.ceil(filteredLoans.value.length / itemsPerPage.value) || 1;
  });

  const paginationData = computed(() => {
    const total = filteredLoans.value.length;
    const from = total === 0 ? 0 : (currentPage.value - 1) * itemsPerPage.value + 1;
    const to = Math.min(currentPage.value * itemsPerPage.value, total);
    return {
      from,
      to,
      total
    };
  });

  // Metrics computed properties
  const metrics = computed(() => {
    const approvedLoans = loans.value.filter(l => l.status === 1);
    const activeBalance = approvedLoans.reduce((sum, l) => sum + (l.amount_requested - (l.paid_amount || 0)), 0);
    const totalApprovedCount = approvedLoans.length;
    const totalPendingCount = loans.value.filter(l => l.status === 0).length;
    const nextDeductionAmount = approvedLoans.reduce((sum, l) => sum + l.monthly_deduction, 0);

    return {
      activeBalance,
      totalApprovedCount,
      totalPendingCount,
      nextDeductionAmount
    };
  });

  // Wizard Navigation & Validation
  function validateStep(step) {
    const errors = {};
    const data = formData.value;

    if (step === 1) {
      if (!data.loan_type) {
        errors.loan_type = "Loan type is required.";
      }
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
      if (!data.tenure) {
        errors.tenure = "Please select tenure.";
      }
      if (!data.start_date) {
        errors.start_date = "Repayment start date is required.";
      } else {
        const selected = new Date(data.start_date);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (selected < today) {
          errors.start_date = "Start date cannot be in the past.";
        }
      }
    } else if (step === 3) {
      if (!data.agree_to_terms) {
        errors.agree_to_terms = "You must agree to the Terms & Conditions to proceed.";
      }
      if (data.documents.length === 0 && (data.loan_type === "Housing Loan" || data.loan_type === "Car Loan" || data.loan_type === "Educational Loan")) {
        errors.documents = "Supporting documents are required for this loan type.";
      }
    }

    formErrors.value = errors;
    return Object.keys(errors).length === 0;
  }

  function nextStep() {
    if (validateStep(currentStep.value)) {
      if (currentStep.value < 3) {
        currentStep.value++;
      }
    }
  }

  function prevStep() {
    if (currentStep.value > 1) {
      currentStep.value--;
    }
  }

  // File Upload Handlers
  function addDocuments(filesList) {
    formErrors.value.documents = null;
    const maxFileSize = 5 * 1024 * 1024; // 5MB limit
    const allowedTypes = ["application/pdf", "image/jpeg", "image/png", "image/jpg"];

    for (let i = 0; i < filesList.length; i++) {
      const file = filesList[i];
      
      if (!allowedTypes.includes(file.type)) {
        toast?.add({
          severity: "warn",
          summary: "Invalid File Type",
          detail: `${file.name} is not a PDF, PNG, or JPG.`,
          life: 3000
        });
        continue;
      }

      if (file.size > maxFileSize) {
        toast?.add({
          severity: "warn",
          summary: "File Too Large",
          detail: `${file.name} exceeds the 5MB size limit.`,
          life: 3000
        });
        continue;
      }

      if (formData.value.documents.some(doc => doc.name === file.name)) {
        continue;
      }

      const fileObj = {
        name: file.name,
        size: (file.size / 1024).toFixed(1) + " KB",
        type: file.type,
        progress: 0,
        status: "uploading",
        file: file
      };

      formData.value.documents.push(fileObj);
      simulateFileUpload(fileObj);
    }
  }

  function simulateFileUpload(fileObj) {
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

  function removeDocument(index) {
    formData.value.documents.splice(index, 1);
  }

  // Reset modal state
  function resetForm() {
    formData.value = JSON.parse(JSON.stringify(initialFormData));
    formData.value.documents = [];
    formErrors.value = {};
    currentStep.value = 1;
  }

  // Reset filter controls
  function clearFilters() {
    searchInput.value = "";
    searchQuery.value = "";
    selectedStatus.value = "";
    selectedType.value = "";
    currentPage.value = 1;
  }

  // Submit Application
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
        documents: formData.value.documents.map(doc => doc.name)
      };

      const result = await apiRequest.submitLoan(payload);
      
      if (result.success) {
        toast?.add({
          severity: "success",
          summary: "Application Submitted",
          detail: result.message || "Loan applied successfully.",
          life: 4000
        });

        loans.value.unshift(result.data);
        isModalOpen.value = false;
        resetForm();
      }
    } catch (error) {
      console.error("Submission failed:", error);
      toast?.add({
        severity: "error",
        summary: "Submission Failed",
        detail: "An error occurred while submitting your application. Please try again.",
        life: 4000
      });
    } finally {
      isSubmitting.value = false;
    }
  }

  // Watch for amount/type/tenure changes to clear error
  watch(() => formData.value.loan_type, () => { formErrors.value.loan_type = null; });
  watch(() => formData.value.amount_requested, () => { formErrors.value.amount_requested = null; });
  watch(() => formData.value.reason, () => { formErrors.value.reason = null; });
  watch(() => formData.value.tenure, () => { formErrors.value.tenure = null; });
  watch(() => formData.value.start_date, () => { formErrors.value.start_date = null; });
  watch(() => formData.value.agree_to_terms, () => { formErrors.value.agree_to_terms = null; });

  return {
    loans,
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
    interestRates,
    nextStep,
    prevStep,
    addDocuments,
    removeDocument,
    resetForm,
    submitApplication
  };
}
