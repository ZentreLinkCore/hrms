import type { BusinessUnitsItem, BusinessUnitsFilters, ApproverMatrixPayload } from '../types/types.business_units';
import { computed, onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import { useToast } from "primevue/usetoast";
import { useBusinessUnitsApi } from "../api/business_units.api";

declare const Swal: any;

export function useApproverMatrix() {
    const toast = useToast();
    const route = useRoute();
    const api = useBusinessUnitsApi();

    const appmatrix = ref<BusinessUnitsItem[] | ApproverMatrixPayload>([]);
    const subApprover = ref<Record<string, any>>({});
    const isLoading = ref<boolean>(false);
    const showSubApprover = ref<boolean[]>([]);
    const addNewApprover = ref<boolean>(false);
    const approverList = ref<any[]>([]);
    const approvalSetup = ref<any>({});
    const approver = ref<Record<string, any>>({});
    const addSubApproverForm = ref<boolean[]>([]);
    const editApproverForm = ref<boolean[]>([]);
    const filter = ref<any>({});
    const text = ref<any[]>([]);
    const newapprover = ref<any>({});
    const deleteIds = ref<number[]>([]);
    const showModalDialog = ref<boolean>(false);
    const isSaving = ref<boolean>(false);

    const classification = computed(() => (route.query.classification as string) || "");

    const matrixRows = computed(() => {
        if (Array.isArray(appmatrix.value)) {
            return appmatrix.value;
        }
        if (appmatrix.value && Array.isArray(appmatrix.value.data)) {
            return appmatrix.value.data;
        }
        return [];
    });

    const stats = computed(() => ({
        total: matrixRows.value.length,
        active: matrixRows.value.filter((r: any) => r.status === 1).length,
        inactive: matrixRows.value.filter((r: any) => r.status !== 1).length,
    }));

    const getProfileSrc = (pic: string | null) => {
        if (!pic) return "/assets/images/profile/default.webp";
        if (pic.startsWith("http") || pic.startsWith("/")) return pic;
        return `/assets/images/profile/${pic}`;
    };

    const getApproverMatrix = async () => {
        isLoading.value = true;
        try {
            const res = await api.getApproverMatrix({ unit: route.query.classification });
            appmatrix.value = res;
        } catch {
            appmatrix.value = [];
        } finally {
            isLoading.value = false;
        }
    };

    const showModal = (type: string, row: any) => {
        showModalDialog.value = true;
        api.showFilter().then((res: any) => {
            filter.value = res;

            if (type === "update_approver") {
                approvalSetup.value = row;
                approverList.value = approvalSetup.value.approver_list?.map((item: any) => ({ ...item })) ?? [];
                approvalSetup.value.position_ids = approvalSetup.value.positions?.map((pos: any) => pos.id) ?? [];
                approvalSetup.value.stat = row.status;
                addSubApproverForm.value = [];
                editApproverForm.value = [];
            } else {
                approvalSetup.value = {
                    id: 0,
                    unitid: Array.isArray(appmatrix.value) ? undefined : appmatrix.value.idunit,
                    lvlid: null,
                    stat: 1,
                    position_ids: [],
                };
                approverList.value = [];
            }
        });
    };

    const closeModal = () => {
        showModalDialog.value = false;
    };

    const showForm = (type: string, index: number) => {
        if (!filter.value.originalEmployees) {
            filter.value.originalEmployees = [...filter.value.employees];
        }

        filter.value.employees =
            filter.value.originalEmployees?.filter(
                (employee: any) => !approverList.value.some((a) => a.idacct === employee.id)
            ) || [];

        if (type === "add_approver") {
            addNewApprover.value = true;
            addSubApproverForm.value = [];
            editApproverForm.value = [];
            newapprover.value = {};

            const approverTypeList = [
                { id: 1, text: "Approver 1" },
                { id: 2, text: "Approver 2" },
                { id: 3, text: "Approver 3" },
                { id: 4, text: "Approver 4" },
                { id: 5, text: "Approver 5" },
            ];

            filter.value.approver_type = approverTypeList.filter(
                (t) => !approverList.value.some((a) => a.sort === t.id)
            );
        } else if (type === "delete_approver") {
            approverList.value.splice(index, 1);
        } else if (type === "delete_sub") {
            showSubApprover.value[index] = false;
        } else if (type === "add_sub_app") {
            text.value[index] = { title: "Add Sub Approver", button: "Add", checker: "addSub" };
            subApprover.value["id" + index] = null;
            subApprover.value["name" + index] = null;
            subApprover.value["startDate" + index] = null;
            subApprover.value["endDate" + index] = null;
            addSubApproverForm.value[index] = true;
            editApproverForm.value[index] = false;
        } else if (type === "edit_app") {
            approver.value["name" + index] = approverList.value[index].account.id;
            editApproverForm.value[index] = true;
            addSubApproverForm.value[index] = false;
        }
    };

    const cancelButton = (type: string, index: number) => {
        addSubApproverForm.value[index] = false;
        editApproverForm.value[index] = false;
        if (type === "new_approver") addNewApprover.value = false;
    };

    const saveForm = async (type: string, data: any, index: number) => {
        if (isSaving.value) return;
        isSaving.value = true;

        let params: Record<string, any> = {};
        if (type === "new_approver") {
            params = { id: data.approver };
        } else {
            if (!data["name" + index]) {
                toast.add({
                    severity: "warn",
                    summary: "Warning",
                    detail: `Approver ${index + 1} cannot be empty!`,
                    life: 3000,
                });
                isSaving.value = false;
                return;
            }
            params = { id: data["name" + index] };
        }

        try {
            const response = await api.approverFormControl(params);

            if (type === "new_approver") {
                approverList.value.push({
                    account: response,
                    id: 0,
                    approver_matrix_id: approvalSetup.value.id,
                    approver_sub: [],
                    sort: data.approver_type,
                    idacct: data.approver,
                });
                editApproverForm.value.push(false);
                addSubApproverForm.value.push(false);
                addNewApprover.value = false;
            }
            if (type === "main") {
                approverList.value[index].account = response;
                editApproverForm.value[index] = false;
            }
            if (type === "addSub") {
                if (!approverList.value[index]?.approver_sub) approverList.value[index].approver_sub = [];
                approverList.value[index].approver_sub.push({
                    account: response,
                    id: 0,
                    sdate: data["startDate" + index],
                    edate: data["endDate" + index],
                });
                addSubApproverForm.value[index] = false;
            }
            if (type === "editSub") {
                approverList.value[index].approver_sub = [
                    {
                        account: response,
                        id: data["id" + index],
                        sdate: data["startDate" + index],
                        edate: data["endDate" + index],
                    },
                ];
                addSubApproverForm.value[index] = false;
            }
        } catch (error) {
            console.error("Error saving form:", error);
        } finally {
            isSaving.value = false;
        }
    };

    const deleteForm = (data: any, index: number, type: string) => {
        if (type === "delete_approver") {
            approverList.value[index].delete_app_id = data.id;
            approverList.value[index].approver_sub = [];
            approverList.value.splice(index, 1);
            if (data.id !== 0) deleteIds.value.push(data.id);
        }
        if (type === "delete_sub") {
            showSubApprover.value[index] = false;
            approverList.value[index].approver_sub_id = data.id;
            approverList.value[index].approver_sub = [];
        }
    };

    const editSubApprover = (data: any, index: number) => {
        text.value[index] = { title: "Edit Sub Approver", button: "Update", checker: "editSub" };
        addSubApproverForm.value[index] = true;
        addNewApprover.value = false;
        editApproverForm.value[index] = false;
        subApprover.value["id" + index] = data.id;
        subApprover.value["name" + index] = data.account.id;
        subApprover.value["startDate" + index] = data.sdate;
        subApprover.value["endDate" + index] = data.edate;
    };

    const validateForm = (data: any) => {
        const validationMessages = [
            { condition: !data.lvlid, message: "Job Level cannot be empty!" },
            { condition: data.stat === null || data.stat === undefined, message: "Status cannot be empty!" },
            { condition: !data.position_ids || data.position_ids.length < 1, message: "Positions Under Approval cannot be empty!" },
            { condition: approverList.value.length < 1, message: "Approver List cannot be empty!" },
        ];

        for (const { condition, message } of validationMessages) {
            if (condition) {
                toast.add({ severity: "warn", summary: "Warning", detail: message, life: 3000 });
                return false;
            }
        }
        return true;
    };

    const saveAppmatrix = async () => {
        if (!validateForm(approvalSetup.value)) return;

        if (addNewApprover.value || addSubApproverForm.value.some(Boolean) || editApproverForm.value.some(Boolean)) {
            toast.add({
                severity: "warn",
                summary: "Warning",
                detail: "Please close or save the form before saving the approver matrix!",
                life: 3000,
            });
            return;
        }

        const params: Record<string, any> = {
            approverList: approverList.value,
            approvalSetup: approvalSetup.value,
        };
        delete params.approvalSetup.status;

        if (Array.isArray(deleteIds.value) && deleteIds.value.length > 0) {
            params.deleteIds = deleteIds.value.filter((id) => typeof id === "number" && id > 0);
        }

        try {
            await api.saveAppMatrix(params);
            showModalDialog.value = false;
            await getApproverMatrix();
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Approver Matrix saved successfully!",
                life: 3000,
            });
        } catch (error: any) {
            toast.add({
                severity: "warn",
                summary: "Warning",
                detail: error?.original?.response?.data?.message ?? "Save failed",
                life: 3000,
            });
        }
    };

    const deleteRowType = async (id: string | number) => {
        const result = await Swal.fire({
            title: "Are you sure",
            text: "You want to delete this Approver Setup?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        });

        if (result.isConfirmed) {
            await api.saveAppMatrix({ delete_setup: id });
            await getApproverMatrix();
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Approver Setup Deleted Successfully",
                life: 3000,
            });
        }
    };

    onMounted(() => {
        getApproverMatrix();
    });

    return {
        classification,
        appmatrix,
        matrixRows,
        stats,
        isLoading,
        showModalDialog,
        filter,
        approvalSetup,
        approverList,
        approver,
        subApprover,
        newapprover,
        text,
        addNewApprover,
        addSubApproverForm,
        editApproverForm,
        getProfileSrc,
        showModal,
        closeModal,
        showForm,
        cancelButton,
        saveForm,
        deleteForm,
        editSubApprover,
        saveAppmatrix,
        deleteRowType,
    };
}
