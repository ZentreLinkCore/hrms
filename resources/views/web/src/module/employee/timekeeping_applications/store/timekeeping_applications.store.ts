import { defineStore } from "pinia";
import { ref } from "vue";
import { useToast } from "vue-toastification";
import { useTimekeepingApplicationsApi } from "../api/timekeeping_applications.api";
import type {
    ApplicationDraft,
    ApplicationViewPage,
    EmployeeApplicationType,
    TimekeepingDateRange,
    TimekeepingEventDetails,
} from "../types/types.timekeeping_applications";
import {
    APP_TYPES,
    buildTypeDetails,
    calculateHours,
    formatDate,
    formatDateRange,
    formatDateTime,
    formatHours,
    setFormattedDate,
    STATUS_PENDING,
    TYPE_LABELS,
} from "../utils/timekeeping_applications.utils";
import Swal from "sweetalert2";

export const useTimekeepingApplicationsStore = defineStore("employeeTimekeepingApplications", () => {
    const apiRequest = useTimekeepingApplicationsApi();
    const toast = useToast();

    const currentTab = ref<EmployeeApplicationType>(APP_TYPES.CS);
    const showApplicationModal = ref(false);
    const showTypeSelectorModal = ref(false);
    const applicationDraft = ref<ApplicationDraft>({ date: null, type: null, reason: "", attachment: null });
    const showNewRequestForm = ref(false);
    const isLoading = ref(false);
    const isLoadingMore = ref(false);
    const cutoff_period = ref<any>(null);
    const selectedDate = ref<TimekeepingDateRange>({ startDate: null, endDate: null });
    const appview = ref<ApplicationViewPage>({ from: 0, to: 0, total: 0, data: [] });
    const eventDetails = ref<TimekeepingEventDetails>({});
    const currentText = ref(TYPE_LABELS[APP_TYPES.CS]);
    const appDetails = ref(false);
    const fileInput = ref<any>(null);
    const selectedFile = ref<any>(null);
    const availableLeaves = ref(false);
    const appleaves = ref<ApplicationViewPage>({ from: 0, to: 0, total: 0, data: [] });

    function resetAppView() {
        appview.value.from = 0;
        appview.value.to = 0;
        appview.value.total = 0;
    }

    async function viewApplication(info: any, tab: EmployeeApplicationType, page = 1, cutoff?: any, event?: string, append = false) {
        showApplicationModal.value = true;
        showNewRequestForm.value = false;
        appDetails.value = false;
        append ? (isLoadingMore.value = true) : (isLoading.value = true);

        const isEventClick = event === "eventClick";
        const params = {
            cutoff,
            type: isEventClick ? info.extendedProps.type : tab,
            page,
            ...(isEventClick && { app_id: info.extendedProps.id }),
        };

        const getLocalDateString = (date: Date | null | undefined) => {
            if (!date || Number.isNaN(date.getTime())) {
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, "0");
                const day = String(today.getDate()).padStart(2, "0");
                return `${year}-${month}-${day}`;
            }

            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, "0");
            const day = String(date.getDate()).padStart(2, "0");
            return `${year}-${month}-${day}`;
        };

        const isEvent = !!(info && (info.extendedProps !== undefined || info.title !== undefined));
        let startDate: Date;
        let endDate: Date;

        if (isEvent) {
            startDate = info?.start ? new Date(info.start) : new Date();
            endDate = info?.end ? new Date(info.end) : new Date(startDate);
            if (info?.allDay && info?.end) {
                const startDay = new Date(startDate).setHours(0, 0, 0, 0);
                const endDay = new Date(endDate).setHours(0, 0, 0, 0);
                if (endDay > startDay) {
                    endDate.setDate(endDate.getDate() - 1);
                }
            }
        } else {
            startDate = info?.start ? new Date(info.start) : new Date();
            endDate = info?.end ? new Date(info.end) : new Date(startDate);
            endDate.setDate(endDate.getDate() - 1);
        }

        selectedDate.value = {
            startDate: getLocalDateString(startDate),
            endDate: getLocalDateString(endDate),
        };

        if (!append) {
            resetAppView();
        }

        const response = await apiRequest.viewApplication(params);

        if (append && appview.value.data) {
            appview.value.data.push(...response.data.data);
            Object.assign(appview.value, {
                current_page: response.data.current_page,
                last_page: response.data.last_page,
                to: response.data.to,
                total: response.data.total,
            });
            isLoadingMore.value = false;
        } else {
            appview.value = response.data;
            isLoading.value = false;
        }

        if (appview.value.from === null) appview.value.from = 0;
        if (appview.value.to === null) appview.value.to = 0;

        if (isEventClick) {
            showNewRequestForm.value = true;
            appDetails.value = true;

            const app = response.app_details;
            const type = info.extendedProps.type as EmployeeApplicationType;

            eventDetails.value = {
                id: app.id,
                docnumber: app.docnumber,
                date: formatDate(app.date),
                remarks: app.remarks,
                status: app.status,
                approver: app.approver,
                cancel_at: formatDateTime(app.cancel_at),
                date_approve: formatDateTime(app.date_approve),
                ...buildTypeDetails(app, type),
            };

            currentText.value = TYPE_LABELS[type] || "Application";
            return eventDetails.value;
        }
    }

    async function cancelApplication(type: EmployeeApplicationType) {
        if (eventDetails.value.status !== STATUS_PENDING) {
            toast.warning("Only pending applications can be cancelled.", { timeout: 3000 });
            return;
        }

        const result = await Swal.fire({
            title: "Are you sure?",
            text: "you want to cancel this Application?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, cancel it!",
            cancelButtonText: "Cancel",
        });

        if (result.isConfirmed) {
            showApplicationModal.value = false;
            isLoading.value = true;
            return apiRequest.cancelApplication(eventDetails.value.id, type);
        }
    }

    async function checkExistingApplication(type: EmployeeApplicationType, dateRange: TimekeepingDateRange) {
        isLoading.value = true;

        if (type === APP_TYPES.LEAVE) {
            availableLeaves.value = true;
            showNewRequestForm.value = true;
            appleaves.value = await apiRequest.leavesCredit();
            return;
        }

        if (([APP_TYPES.CS, APP_TYPES.OBT, APP_TYPES.AA] as EmployeeApplicationType[]).includes(type)) {
            showNewRequestForm.value = true;
            return;
        }

        if (type === APP_TYPES.OT && dateRange.startDate && dateRange.endDate) {
            const diffInDays = (new Date(dateRange.endDate).getTime() - new Date(dateRange.startDate).getTime()) / (1000 * 3600 * 24);
            if (diffInDays >= 2) {
                toast.warning("Not allowed to file more than 2 days", { timeout: 3000 });
                return;
            }
        }

        const response = await apiRequest.checkExistingLogs({ date: dateRange, type });

        if (response.status) {
            toast.warning(response.message, { timeout: 3000 });
            isLoading.value = false;
            return { success: false };
        }

        showNewRequestForm.value = true;
        appDetails.value = false;
        return { success: true };
    }

    // Date-Click Filing Flow — calendar date-click opens the type selector before the detailed form
    function openTypeSelectorModal(dateStr: string) {
        applicationDraft.value = { date: dateStr, type: null, reason: "", attachment: null };
        selectedDate.value = { startDate: dateStr, endDate: dateStr };
        showTypeSelectorModal.value = true;
    }

    function closeTypeSelectorModal() {
        showTypeSelectorModal.value = false;
        applicationDraft.value = { date: null, type: null, reason: "", attachment: null };
    }

    function setAppSelected(app: any, tab: EmployeeApplicationType) {
        appDetails.value = true;
        showNewRequestForm.value = true;
        isLoading.value = true;

        eventDetails.value = {
            id: app.id,
            docnumber: app.docnumber,
            date: app.date,
            remarks: app.remarks,
            status: app.status,
            approver: app.approver,
            date_approve: formatDateTime(app.date_approve),
            ...buildTypeDetails(app, tab),
        };
    }

    return {
        APP_TYPES,
        currentTab,
        showApplicationModal,
        showTypeSelectorModal,
        applicationDraft,
        showNewRequestForm,
        isLoading,
        isLoadingMore,
        cutoff_period,
        selectedDate,
        appview,
        eventDetails,
        currentText,
        appDetails,
        fileInput,
        selectedFile,
        availableLeaves,
        appleaves,
        viewApplication,
        openTypeSelectorModal,
        closeTypeSelectorModal,
        cancelApplication,
        calculateHours,
        formatHours,
        checkExistingApplication,
        setFormattedDate,
        formatDateRange,
        setAppSelected,
    };
});