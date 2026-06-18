import { onMounted, ref, computed } from "vue";

export function useCompanyProfile() {
    const data = ref([]);
    const fileInput = ref(null);
    const attachment = ref({});
    const isLoading = ref(false);
    const isUploading = ref(false);

    const selectedFile = ref(null);
    const canEdit = ref(false);
    const isEditingProfile = ref(false);
    const editingAttachmentId = ref(null);
    const isSpinner = ref(true);

    const getAttachmentPath = (filename) => `/assets/documents/emp_handbook/${filename}`;

    const isEditingAttachment = (id) => editingAttachmentId.value === id;

    const editAttachment = (item) => {
        editingAttachmentId.value = item.id;
    };

    const cancelEditAttachment = () => {
        editingAttachmentId.value = "";
    };

    const handleFileUpload = (event) => {
        fileInput.value = event.target;
    };

    const uploadAttachment = async (event, item) => {
        const file = fileInput.value.files[0];
        const formData = new FormData();
        formData.append("attachment", file);
        formData.append("id", item.id);
        formData.append("doctype", item.doctype);

        try {
            const res = await http.post("api/hr/uploadAttachment", formData);
            if (res.data.success) {
                showAlert("success", "Attachment Uploaded", `Attachment for ${item.doctype} uploaded!`);
                isSpinner.value = true;
                fetchCompany();
                editingAttachmentId.value = "";
            } else {
                showAlert("error", "Upload Failed", res.data.message || "There was an issue with the upload.");
            }
        } catch (error) {
            showAlert(
                "error",
                "Upload Failed",
                error.response ? error.response.data.message : "An unexpected error occurred."
            );
        }
    };

    const isSaved = ref(false);
    const isSavedAttachement = ref(false);

    const currentTab = ref("contact_gov");
    const isDisabled = ref({
        contact_gov: true,
        address: true,
        mission_vision: true,
        emp_handbook: true,
    });

    const filterOptions = ref({ industry: [] });
    const edit = ref({});
    const add = ref({ doctype: "" });
    const errors = ref({});
    const originalData = ref({});
    const activeRow = ref(null);
    const handbookSubTab = ref("documents");
    const attachmentError = ref("");

    const highlightRow = (index) => {
        activeRow.value = index;
    };

    async function fetchCompany(params = {}) {
        isLoading.value = true;
        try {
            const res = await http.get("api/hr/companyProfile", { params });
            data.value = res.data.company;
            attachment.value = res.data.attachment;
            edit.value = { ...data.value };
            originalData.value = { ...data.value };
            filterOptions.value = res.data.filter;
        } catch (err) {
            console.error("Error fetching company profile:", err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        fetchCompany();
    });

    const formatTIN = (tin) => {
        if (!tin) return "";
        return tin.replace(/(\d{3})(\d{3})(\d{3})(\d{3})/, "$1-$2-$3-$4");
    };

    const formatInputTIN = (event) => {
        const input = event.target.value.replace(/\D/g, "");
        if (input.length <= 12) {
            edit.value.idbir = input.replace(/(\d{3})(\d{0,3})(\d{0,3})(\d{0,3})/, (_, g1, g2, g3, g4) => {
                return [g1, g2, g3, g4].filter(Boolean).join("-");
            });
        }
    };

    const formatSSS = (sss) => {
        if (!sss) return "";
        return sss.replace(/(\d{2})(\d{7})(\d{1})/, "$1-$2-$3");
    };

    const formatInputSSS = (event) => {
        const input = event.target.value.replace(/\D/g, "");
        if (input.length <= 10) {
            edit.value.idsss = input.replace(/(\d{2})(\d{0,7})(\d{0,1})/, (_, g1, g2, g3) => {
                return [g1, g2, g3].filter(Boolean).join("-");
            });
        }
    };

    const formatPhilhealth = (philhealth) => {
        if (!philhealth) return "";
        return philhealth.replace(/(\d{2})(\d{9})(\d{1})/, "$1-$2-$3");
    };

    const formatInputPhilhealth = (event) => {
        const input = event.target.value.replace(/\D/g, "");
        if (input.length <= 10) {
            edit.value.idhealth = input.replace(/(\d{2})(\d{0,9})(\d{0,1})/, (_, g1, g2, g3) => {
                return [g1, g2, g3].filter(Boolean).join("-");
            });
        }
    };

    const formatPagIbig = (pagibig) => {
        if (!pagibig) return "";
        return pagibig.replace(/(\d{4})(\d{4})(\d{4})/, "$1-$2-$3");
    };

    const formatInputPagIbig = (event) => {
        const input = event.target.value.replace(/\D/g, "");
        if (input.length <= 10) {
            edit.value.idibig = input.replace(/(\d{4})(\d{0,4})(\d{0,4})/, (_, g1, g2, g3) => {
                return [g1, g2, g3].filter(Boolean).join("-");
            });
        }
    };

    const formatPhoneNumber = () => {
        let number = edit.value.cnumber.trim();

        if (number.startsWith("+639")) {
            number = "09" + number.slice(4);
        }

        number = number.replace(/\D/g, "").slice(0, 11);

        if (number.length === 11) {
            edit.value.cnumber = `${number.slice(0, 4)}-${number.slice(4, 7)}-${number.slice(7)}`;
        } else {
            edit.value.cnumber = number;
        }
    };

    const validate = () => {
        errors.value = {};

        if (!edit.value.companyname || edit.value.companyname.trim() === "") {
            errors.value.companyname = "Company name is required.";
        }

        if (!edit.value.idind || String(edit.value.idind).trim() === "") {
            errors.value.idind = "Industry is required.";
        }

        if (!edit.value.unittype || String(edit.value.unittype).trim() === "") {
            errors.value.unittype = "Unit Type is required.";
        }

        if (!edit.value.idsize || String(edit.value.idsize).trim() === "") {
            errors.value.idsize = "Company Size is required.";
        }

        if (!edit.value.idbir || edit.value.idbir.trim() === "") {
            edit.value.idbir = "N/A";
        } else if (edit.value.idbir.replace(/-/g, "").length > 12) {
            errors.value.idbir = "TIN Number cannot exceed 12 digits.";
        }

        if (!edit.value.idsss || edit.value.idsss.trim() === "") {
            edit.value.idsss = "N/A";
        } else if (edit.value.idsss.replace(/-/g, "").length > 10) {
            errors.value.idsss = "SSS Number cannot exceed 10 digits.";
        }

        if (!edit.value.idhealth || edit.value.idhealth.trim() === "") {
            edit.value.idhealth = "N/A";
        } else if (edit.value.idhealth.replace(/-/g, "").length > 12) {
            errors.value.idhealth = "Philhealth Number cannot exceed 12 digits.";
        }

        if (!edit.value.idibig || edit.value.idibig.trim() === "") {
            edit.value.idibig = "N/A";
        } else if (edit.value.idibig.replace(/-/g, "").length > 12) {
            errors.value.idibig = "Philhealth Number cannot exceed 12 digits.";
        }

        if (!edit.value.cnumber || String(edit.value.cnumber).trim() === "") {
            edit.value.cnumber = "N/A";
        } else {
            const phonePattern = /^[\d-]+$/;
            if (!phonePattern.test(edit.value.cnumber) || edit.value.cnumber.length > 13) {
                errors.value.cnumber =
                    "Phone number must only contain numbers and hyphens, and cannot exceed 11 characters.";
            }
        }

        if (!edit.value.email || String(edit.value.email).trim() === "") {
            edit.value.email = "N/A";
        } else {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(edit.value.email)) {
                errors.value.email = "Please enter a valid email address.";
            }
        }

        if (!edit.value.website || String(edit.value.website).trim() === "") {
            edit.value.website = "N/A";
        } else {
            const websitePattern = /^(https?:\/\/)?(www\.)?[a-zA-Z0-9-]+\.[a-zA-Z]{2,}([\/\w .-]*)*\/?$/;
            if (!websitePattern.test(edit.value.website)) {
                errors.value.website = "Please enter a valid website URL.";
            }
        }

        return Object.keys(errors.value).length === 0;
    };

    const profileImage = computed(() =>
        selectedFile.value
            ? URL.createObjectURL(selectedFile.value)
            : edit.value.profile
              ? `/assets/images/profile/${edit.value.profile}`
              : "/assets/images/profile/company_revised.webp"
    );

    const handleFileChange = (event) => {
        const file = event.target.files[0];
        if (file) {
            selectedFile.value = file;
            isEditingProfile.value = true;
        }
    };

    const uploadProfileImage = async () => {
        if (!selectedFile.value) return;
        const formData = new FormData();
        formData.append("profile_image", selectedFile.value);

        await http.post("api/hr/uploadProfileImage", formData).then(() => {
            showAlert("success", "Update Image Successful", "Company profile image updated!");
            isSpinner.value = true;
            fetchCompany();
            isEditingProfile.value = false;
            selectedFile.value = null;
        });
    };

    const saveProfile = () => {
        isUploading.value = true;
        uploadProfileImage();
        setTimeout(() => {
            isUploading.value = false;
            isSaved.value = true;
        }, 2000);
    };

    const changeTab = (tab) => {
        currentTab.value = tab;
        isDisabled.value[tab] = true;
        errors.value = {};
    };

    function toggleEdit() {
        if (!canEdit.value) {
            edit.value = { ...data.value };
        }
        canEdit.value = !canEdit.value;
    }

    function cancelEdit() {
        edit.value = { ...originalData.value };
        canEdit.value = false;
    }

    async function saveData() {
        const res = await http.post("api/hr/updateCompanyProfile", edit.value);
        if (res.data.success) {
            data.value = { ...edit.value };
            originalData.value = { ...edit.value };
            canEdit.value = false;
            showAlert("success", "Success", res.data.message);
        } else {
            console.error("Update failed:", res.data.message);
            showAlert("error", "Error", res.data.message);
        }
    }

    const showAlert = (icon, title, text) => {
        Swal.fire({
            icon,
            title,
            text,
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
    };

    const handleSubmit = () => {
        if (validate()) {
            saveData();
        }
    };

    const handleAttachment = async () => {
        attachmentError.value = "";

        if (!add.value.doctype?.trim()) {
            attachmentError.value = "Document type is required.";
            showAlert("error", "Validation Error", attachmentError.value);
            return;
        }

        try {
            const { data: resData } = await http.post("api/hr/addCompanyAttachment", add.value);
            if (resData.success) {
                add.value = { doctype: "" };
                attachmentError.value = "";
                handbookSubTab.value = "documents";
                await fetchCompany();
                showAlert("success", "Success!", resData.message);
            } else {
                showAlert("error", "Error!", resData.message);
            }
        } catch (error) {
            showAlert(
                "error",
                error.response?.status === 422 ? "Validation Error" : error.response ? "Server Error" : "Network Error",
                error.response?.data?.message || "An error occurred while adding the position. Please try again."
            );
        }
    };

    const cancelCreateStatement = () => {
        add.value = { doctype: "" };
        attachmentError.value = "";
        handbookSubTab.value = "documents";
    };

    const deleteAttachment = async (item) => {
        const confirmDelete = await Swal.fire({
            title: "Are you sure?",
            text: "You want to delete the attachment for company employee's handbook?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
        });

        if (confirmDelete.isConfirmed) {
            try {
                const response = await http.post("/api/hr/deleteAttachment", {
                    id: item.id,
                    attachment: item.doctype,
                });

                if (response.data.success) {
                    await fetchCompany();
                    showAlert("success", "Deleted!", response.data.message);
                } else {
                    showAlert("error", "Error!", response.data.message);
                }
            } catch (error) {
                console.error("Error deleting position:", error);
                showAlert("error", "Error", "An error occurred while deleting the attachment.");
            }
        }
    };

    const inputClass =
        "w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm";

    const summaryStats = computed(() => [
        {
            label: "Industry",
            value: data.value.indname || "—",
            icon: "mdi-factory",
            color: "teal",
        },
        {
            label: "Company Type",
            value: data.value.unittype_desc || "—",
            icon: "mdi-domain",
            color: "emerald",
        },
        {
            label: "Company Size",
            value: data.value.size || "—",
            icon: "mdi-account-group",
            color: "purple",
        },
        {
            label: "Location",
            value: data.value.addr_city || "—",
            icon: "mdi-map-marker",
            color: "orange",
        },
    ]);

    return {
        data,
        edit,
        add,
        errors,
        attachment,
        filterOptions,
        isLoading,
        isUploading,
        canEdit,
        isEditingProfile,
        isSavedAttachement,
        currentTab,
        activeRow,
        handbookSubTab,
        attachmentError,
        profileImage,
        fileInput,
        inputClass,
        summaryStats,
        getAttachmentPath,
        isEditingAttachment,
        editAttachment,
        cancelEditAttachment,
        handleFileUpload,
        uploadAttachment,
        highlightRow,
        formatTIN,
        formatInputTIN,
        formatSSS,
        formatInputSSS,
        formatPhilhealth,
        formatInputPhilhealth,
        formatPagIbig,
        formatInputPagIbig,
        formatPhoneNumber,
        handleFileChange,
        saveProfile,
        changeTab,
        toggleEdit,
        cancelEdit,
        handleSubmit,
        handleAttachment,
        cancelCreateStatement,
        deleteAttachment,
    };
}
