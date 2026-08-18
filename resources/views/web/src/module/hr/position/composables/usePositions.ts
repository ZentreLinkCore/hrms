import type { PositionItem, PositionFilters } from '../types/types.position';
import { computed, getCurrentInstance, inject, nextTick, onMounted, ref, watch } from "vue";
import { useToast } from "primevue/usetoast";
import * as XLSX from "xlsx";
import { jsPDF } from "jspdf";
import html2canvas from "html2canvas";
import { usePositionApi } from "../api/position.api";

declare const $: any;
declare const Swal: any;

const emptyPosition = () => ({
    position: "",
    units: null as number | string | null,
});

export function usePositions() {
    const toast = useToast();
    const printContent = inject<any>("printContent");
    const { proxy } = getCurrentInstance() as any;
    const api = usePositionApi();

    const isLoading = ref<boolean>(false);
    const positions = ref<Record<string, any>>({ data: [] });
    const options = ref<any>({ units: [] });
    const entriesPerPage = ref("10");
    const filterPos = ref({ search: "" });
    const filterParams = ref<Record<string, any>>({});

    const add = ref(emptyPosition());
    const edit = ref<any>({});

    const isCreateModalOpen = ref<boolean>(false);
    const isEditModalOpen = ref<boolean>(false);
    const isUploadModalOpen = ref<boolean>(false);
    const isPreviewModalOpen = ref<boolean>(false);
    const isDeleteModalOpen = ref<boolean>(false);
    const deletingId = ref<string | number | null>(null);

    const fileInput = ref<HTMLInputElement | null>(null);
    const selectedFile = ref<File | null>(null);
    const filePreview = ref("");
    const fileType = ref("");
    const csvHeaders = ref<any[]>([]);
    const csvData = ref<any[]>([]);

    const inputClass =
        "w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-xs";

    const statusOptions = [
        { id: 1, text: "Active" },
        { id: 2, text: "Inactive" },
    ];

    const expectedHeaders = ["POSITION", "BUSINESS UNIT"];

    async function getPosition(params: Record<string, any> = {}) {
        isLoading.value = true;
        try {
            const res = await api.getPosition(params);
            positions.value = res.positions;
            options.value = res.filter;
        } catch {
            positions.value = { data: [] };
        } finally {
            isLoading.value = false;
        }
    }

    const stats = computed(() => {
        const rows = positions.value?.data ?? [];
        return {
            total: positions.value?.total ?? rows.length,
            active: rows.filter((r: any) => r.status === 1).length,
            inactive: rows.filter((r: any) => r.status !== 1).length,
        };
    });

    const pageNumbers = computed(() => {
        const total = positions.value?.last_page || 1;
        const current = positions.value?.current_page || 1;
        const pages = [];
        const maxVisible = 5;
        let start = Math.max(1, current - Math.floor(maxVisible / 2));
        let end = Math.min(total, start + maxVisible - 1);
        if (end - start + 1 < maxVisible) start = Math.max(1, end - maxVisible + 1);
        for (let i = start; i <= end; i++) pages.push(i);
        return pages;
    });

    async function updateEntries(entries: string | number) {
        filterParams.value = { entries, ...filterPos.value };
        await getPosition(filterParams.value);
    }

    async function changePage(page: number) {
        await getPosition({ page, entries: entriesPerPage.value, ...filterPos.value });
    }

    async function filterPosition(filterVal: any, type: string) {
        (filterPos.value as Record<string, any>)[type] = filterVal;
        filterParams.value = { [type]: (filterPos.value as Record<string, any>)[type] };
        await getPosition(filterParams.value);
    }

    function openCreateModal() {
        add.value = emptyPosition();
        isCreateModalOpen.value = true;
    }

    function closeCreateModal() {
        add.value = emptyPosition();
        isCreateModalOpen.value = false;
    }

    function openEditModal(row: any) {
        edit.value = {
            position: row.position,
            units: row.unitid,
            status: row.status,
            posid: row.posid,
        };
        isEditModalOpen.value = true;
    }

    function closeEditModal() {
        edit.value = {};
        isEditModalOpen.value = false;
    }

    function openUploadModal() {
        isUploadModalOpen.value = true;
    }

    function closeUploadModal() {
        isUploadModalOpen.value = false;
        selectedFile.value = null;
        if ($(".dropify").data("dropify")) {
            $(".dropify").data("dropify").clearElement();
        }
    }

    function closePreviewModal() {
        isPreviewModalOpen.value = false;
    }

    const exportPosition = () => proxy.$exportTable("printTable", "Position.xlsx", "position");

    const exportTemplate = () => {
        const positionTable = document.getElementById("tempsample");
        const sheet2TemplateTable = document.getElementById("sheet2temp");
        if (positionTable && sheet2TemplateTable) {
            const positionSheet = XLSX.utils.table_to_sheet(positionTable);
            const buSheet = XLSX.utils.table_to_sheet(sheet2TemplateTable);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, positionSheet, "Position");
            XLSX.utils.book_append_sheet(workbook, buSheet, "Business Unit Ref");
            XLSX.writeFile(workbook, "PositionTemp.xlsx");
        }
    };

    const showAlert = (icon: string, title: string, text: string) => {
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

    const addPosition = async () => {
        try {
            const res = await api.createPosition(add.value);
            if (res.data.success) {
                closeCreateModal();
                toast.add({
                    severity: "success",
                    summary: "Success",
                    detail: "Position Created Successfully",
                    life: 3000,
                });
                await getPosition();
            }
        } catch (error: any) {
            showAlert("warning", "Warning!", error?.original?.response?.data?.message ?? "Create failed");
        }
    };

    const updatePosition = async () => {
        try {
            await api.updatePosition(edit.value.posid, edit.value);
            await getPosition({ ...filterPos.value });
            closeEditModal();
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Position Updated Successfully",
                life: 3000,
            });
        } catch (error: any) {
            showAlert("warning", "Warning!", error?.original?.response?.data?.message ?? "Update failed");
        }
    };

    const promptDelete = (id: string | number) => {
        deletingId.value = id;
        isDeleteModalOpen.value = true;
    };

    const confirmDelete = async () => {
        if (!deletingId.value) return;
        try {
            await api.deletePosition(deletingId.value);
            isDeleteModalOpen.value = false;
            deletingId.value = null;
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Position Deleted Successfully",
                life: 3000,
            });
            await getPosition();
        } catch (error: any) {
            showAlert("warning", "Warning!", error?.original?.response?.data?.message ?? "Delete failed");
        }
    };

    const deleteRowType = async (id: string | number) => {
        promptDelete(id);
    };

    const handleFileChange = (event: any) => {
        if (event.target.files?.length > 0) {
            selectedFile.value = event.target.files[0];
        } else {
            selectedFile.value = null;
        }
    };

    const previewFile = async () => {
        if (!selectedFile.value) {
            showAlert("error", "No File Selected", "Please select a file before previewing.");
            return;
        }

        const file = selectedFile.value;
        const fileExtension = file.name.split(".").pop()?.toLowerCase() ?? "";

        if (["png", "jpg", "jpeg"].includes(fileExtension)) {
            fileType.value = "image";
            filePreview.value = URL.createObjectURL(file);
        } else if (fileExtension === "pdf") {
            fileType.value = "pdf";
            filePreview.value = URL.createObjectURL(file);
        } else if (["csv", "xls", "xlsx"].includes(fileExtension)) {
            fileType.value = "csv";
            const reader = new FileReader();
            reader.onload = (e: any) => {
                const data = new Uint8Array(e.target.result);
                const workbook = XLSX.read(data, { type: "array" });
                const sheetName = workbook.SheetNames[0];
                const sheet = XLSX.utils.sheet_to_json<any[]>(workbook.Sheets[sheetName], { header: 1 });
                csvHeaders.value = sheet[0] || [];
                csvData.value = sheet.slice(1, 500);
            };
            reader.readAsArrayBuffer(file);
        } else {
            fileType.value = "unknown";
            filePreview.value = "";
        }

        isPreviewModalOpen.value = true;
    };

    const validateHeaders = (uploaded: string[], expected: string[]) => expected.every((header) => uploaded.includes(header));

    const handleUploadError = async (responseData: any) => {
        const showError = await Swal.fire({
            title: "Duplicate Entries",
            text: responseData.message,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Show Error",
            cancelButtonText: "OK",
            reverseButtons: true,
        });

        if (showError.isConfirmed && responseData.duplicates?.length > 0) {
            let duplicateMessage = `<div style="max-height: 1200px; overflow-y: auto;">
                <table class="table table-bordered">
                    <thead><tr><th>Row</th><th>Position</th><th>Error</th></tr></thead>
                    <tbody>`;
            responseData.duplicates.forEach((row: any) => {
                duplicateMessage += `<tr><td>${row.row}</td><td>${row.data.position}</td><td>${row.error}</td></tr>`;
            });
            duplicateMessage += `</tbody></table></div>`;
            await Swal.fire({ title: "Error Logs", html: duplicateMessage, width: "700px" });
        }
    };

    const uploadFile = async () => {
        if (!selectedFile.value) {
            showAlert("error", "No File Selected", "Please select a file before uploading.");
            return;
        }

        const file = selectedFile.value;
        const fileExtension = file.name.split(".").pop()?.toLowerCase() ?? "";

        if (!["csv", "xls", "xlsx"].includes(fileExtension)) {
            showAlert("error", "Invalid File Type", "Please upload a valid Excel or CSV file.");
            return;
        }

        const reader = new FileReader();
        reader.onload = async (e: any) => {
            const data = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, { type: "array" });
            const sheetName = workbook.SheetNames[0];
            const sheet = XLSX.utils.sheet_to_json<any[]>(workbook.Sheets[sheetName], { header: 1 });

            if (!sheet.length) {
                showAlert("error", "Invalid File", "The selected file is empty.");
                return;
            }

            const uploadedHeaders = sheet[0].map((header: any) => String(header).trim().toUpperCase());
            if (!validateHeaders(uploadedHeaders, expectedHeaders)) {
                showAlert("error", "Invalid File Format", "The uploaded file does not match the required template.");
                return;
            }

            const formData = new FormData();
            formData.append("file", file);

            const response = await api.uploadPosition(formData);

            if (response.data.success) {
                showAlert("success", "Upload Successful", response.data.message);
                closeUploadModal();
                await getPosition();
            } else {
                await handleUploadError(response.data);
            }
        };
        reader.readAsArrayBuffer(file);
    };

    function initDropify() {
        const $el = $(".dropify");
        if (!$el.length) return;

        if ($el.data("dropify")) {
            $el.data("dropify").destroy();
            $el.off("change");
        }

        const dropifyInstance = $el.dropify({
            messages: {
                default: "Drag and drop a file here or click to upload",
                replace: "Drag and drop or click to replace",
                remove: "Remove",
            },
        });

        dropifyInstance.on("dropify.error.fileSize", () => {
            showAlert("error", "File Too Large", "The file size exceeds the 10MB limit!");
        });

        dropifyInstance.on("dropify.error.fileExtension", () => {
            showAlert("error", "Invalid File Type", "Only XLS, XLSX, and CSV files are allowed!");
        });

        $el.on("change", handleFileChange);
    }

    watch(isUploadModalOpen, async (open) => {
        if (open) {
            await nextTick();
            initDropify();
        }
    });

    onMounted(async () => {
        await getPosition();
    });

    return {
        isLoading,
        positions,
        options,
        entriesPerPage,
        filterPos,
        add,
        edit,
        stats,
        pageNumbers,
        inputClass,
        statusOptions,
        isCreateModalOpen,
        isEditModalOpen,
        isUploadModalOpen,
        isPreviewModalOpen,
        isDeleteModalOpen,
        fileInput,
        selectedFile,
        filePreview,
        fileType,
        csvHeaders,
        csvData,
        printContent,
        getPosition,
        updateEntries,
        changePage,
        filterPosition,
        openCreateModal,
        closeCreateModal,
        openEditModal,
        closeEditModal,
        openUploadModal,
        closeUploadModal,
        closePreviewModal,
        promptDelete,
        confirmDelete,
        addPosition,
        updatePosition,
        deleteRowType,
        exportPosition,
        exportTemplate,
        handleFileChange,
        previewFile,
        uploadFile,
    };
}
