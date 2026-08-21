import type { PreferenceItem, PreferenceFilters } from '../types/types.preference';
import { getCurrentInstance, inject, onMounted, ref } from "vue";
import Swal from "sweetalert2";
import * as XLSX from "xlsx";
import { usePreferenceApi } from "../api/preference.api";

export function usePreferences() {
    const { proxy } = getCurrentInstance() as any;
    const printContent = inject<any>("printContent");
    const api = usePreferenceApi();

    const data = ref<Record<string, any>>({ data: [] });
    const isLoading = ref<boolean>(false);
    const entriesPerPage = ref("10");

    const isSearchModalVisible = ref<boolean>(false);
    const isAddModalVisible = ref<boolean>(false);
    const isListView = ref<boolean>(true);

    const totalItems = ref(0);
    const columnCount = ref(0);

    const add = ref({
        code: "",
        name: "",
        remarks: "",
        measure: "",
        value: ""
    });

    const edit = ref({
        id: "",
        code: "",
        name: "",
        remarks: "",
        measure: "",
        value: "",
        status: ""
    });

    const errors = ref({
        code: "",
        name: "",
        measure: "",
        value: ""
    });

    const filter = ref({
        code: "",
        description: "",
        measure: "",
        status: ""
    });

    const filterOptions = ref({
        measure: []
    });

    // Alert for add and update
    const showAlert = (icon: any, title: string, text: string) => {
        Swal.fire({
            icon,
            title,
            text,
            width: "250px",
            timer: 3000,
            didOpen: () => {
                const popup = Swal.getPopup();
                if (!popup) return;
                Object.assign(popup.style, {
                    position: "fixed",
                    top: "175px",
                    borderRadius: "8px",
                    fontSize: "12px",
                    zIndex: "9999",
                });
            },
        });
    };

    async function getPreference(params: Record<string, any> = {}) {
        isLoading.value = true;
        try {
            const res = await api.getPreference(params);
            data.value = res.preferences;
            filterOptions.value = res.filter || { measure: [] };
            totalItems.value = res.list;
            columnCount.value = res.column;
            isSearchModalVisible.value = false;
        } catch (error) {
            console.error("Failed to load preferences:", error);
            showAlert("error", "Error", "Failed to fetch preferences list.");
        } finally {
            isLoading.value = false;
        }
    }

    async function handleSearch() {
        const urlData = {
            code: filter.value.code,
            description: filter.value.description,
            measure: filter.value.measure,
            status: filter.value.status,
            entries: entriesPerPage.value
        };
        await getPreference(urlData);
    }

    async function handleReset() {
        filter.value = {
            code: "",
            description: "",
            measure: "",
            status: ""
        };
        await getPreference({ entries: entriesPerPage.value });
    }

    async function changePage(page: number) {
        const urlData = {
            page,
            entries: entriesPerPage.value,
            code: filter.value.code,
            description: filter.value.description,
            measure: filter.value.measure,
            status: filter.value.status
        };
        await getPreference(urlData);
    }

    async function updateEntries(entries: string) {
        entriesPerPage.value = entries;
        const urlData = {
            entries,
            code: filter.value.code,
            description: filter.value.description,
            measure: filter.value.measure,
            status: filter.value.status
        };
        await getPreference(urlData);
    }

    const editPreference = (preference: any) => {
        edit.value = {
            id: preference.id,
            code: preference.alias,
            name: preference.prefname,
            remarks: preference.remarks || "",
            measure: preference.idmeasure,
            value: preference.value || "",
            status: preference.flags
        };
    };

    const cancelEdit = () => {
        edit.value = {
            id: "",
            code: "",
            name: "",
            remarks: "",
            measure: "",
            value: "",
            status: ""
        };
    };

    const savePreference = async () => {
        try {
            const response = await api.savePreference({
                id: edit.value.id,
                code: edit.value.code,
                name: edit.value.name,
                remarks: edit.value.remarks,
                measure: edit.value.measure,
                value: edit.value.value,
                status: edit.value.status
            });

            if (response.success) {
                cancelEdit();
                await getPreference({
                    entries: entriesPerPage.value,
                    code: filter.value.code,
                    description: filter.value.description,
                    measure: filter.value.measure,
                    status: filter.value.status
                });
                showAlert("success", "Preferences Updated", response.message);
            } else {
                showAlert("error", "Error", response.message);
            }
        } catch (error) {
            console.error("Error updating preference:", error);
            showAlert("error", "Error", "An error occurred while updating the preference.");
        }
    };

    const handleAddPreference = async () => {
        const fields = ["code", "name", "measure", "value"] as const;
        errors.value = Object.fromEntries(fields.map(f => [f, ""])) as any;

        const valid = fields.every(field => {
            const val = add.value[field];
            if (!val) errors.value[field] = `${field.charAt(0).toUpperCase() + field.slice(1)} is required.`;
            return !!val;
        });

        if (!valid) {
            showAlert("error", "Validation Error", Object.values(errors.value).filter(Boolean).join("\n"));
            return;
        }

        try {
            const resData = await api.addPreference(add.value);
            if (resData.success) {
                add.value = {
                    code: "",
                    name: "",
                    remarks: "",
                    measure: "",
                    value: ""
                };
                await getPreference({ entries: entriesPerPage.value });
                isAddModalVisible.value = false;
                showAlert("success", "Success!", resData.message);
            } else {
                showAlert("error", "Error!", resData.message);
            }
        } catch (error: any) {
            console.error("Error adding preference:", error);
            const msg = error.response?.data?.message || "An error occurred while adding the preference.";
            showAlert("error", "Error", msg);
        }
    };

    const deletePreference = async (preference: any) => {
        const confirmDelete = await Swal.fire({
            title: "Are you sure?",
            text: `You want to delete the "${preference.prefname}" preference?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#0f766e", // Teal-700
            cancelButtonColor: "#be123c", // Rose-700
            confirmButtonText: "Yes, delete it!"
        });

        if (confirmDelete.isConfirmed) {
            try {
                const response = await api.deletePreference({
                    id: preference.id,
                    name: preference.prefname
                });

                if (response.success) {
                    await getPreference({ entries: entriesPerPage.value });
                    showAlert("success", "Deleted!", response.message);
                } else {
                    showAlert("error", "Error!", response.message);
                }
            } catch (error) {
                console.error("Error deleting preference:", error);
                showAlert("error", "Error", "An error occurred while deleting the preference.");
            }
        }
    };

    const toggleView = () => {
        isListView.value = !isListView.value;
        localStorage.setItem("preferences_isListView", String(isListView.value));
    };

    const printTable = () => {
        if (printContent) {
            printContent("printTable");
        }
    };

    const exportTable = () => {
        const table = document.getElementById("printTable");
        if (table) {
            const workbook = XLSX.utils.table_to_book(table, { sheet: "preference" });
            XLSX.writeFile(workbook, "preference.xlsx");
        } else {
            console.error("Table element not found!");
            showAlert("error", "Export Error", "Print table element not found.");
        }
    };

    onMounted(async () => {
        await getPreference({ entries: entriesPerPage.value });
        const savedView = localStorage.getItem("preferences_isListView");
        if (savedView !== null) {
            isListView.value = savedView === "true";
        }
    });

    return {
        data,
        isLoading,
        entriesPerPage,
        isSearchModalVisible,
        isAddModalVisible,
        isListView,
        totalItems,
        columnCount,
        add,
        edit,
        errors,
        filter,
        filterOptions,
        getPreference,
        handleSearch,
        handleReset,
        changePage,
        updateEntries,
        editPreference,
        cancelEdit,
        savePreference,
        handleAddPreference,
        deletePreference,
        toggleView,
        printTable,
        exportTable
    };
}
