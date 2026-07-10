import { ref } from "vue";
import { useTimekeepingApplicationsApi } from "../api/timekeeping_applications.api";
import { format, parse, parseISO } from 'date-fns';
import { useToast } from "vue-toastification";

// Constants
const APP_TYPES = {
    CS: 'cs',
    AA: 'aa',
    OT: 'ot',
    OBT: 'obt',
    LEAVE: 'leave'
};

const TYPE_LABELS = {
    [APP_TYPES.CS]: 'Change Shift',
    [APP_TYPES.AA]: 'Missed Logs',
    [APP_TYPES.OT]: 'Overtime',
    [APP_TYPES.OBT]: 'Official Business Trip',
    [APP_TYPES.LEAVE]: 'Leave Application'
};

const STATUS_PENDING = 0;

export function useTimekeepingApplication() {
    const apiRequest = useTimekeepingApplicationsApi();
    const toast = useToast();
    
    // State
    const currentTab = ref(APP_TYPES.CS);
    const showApplicationModal = ref(false);
    const showNewRequestForm = ref(false);
    const isLoading = ref(false);
    const isLoadingMore = ref(false);
    const cutoff_period = ref(null);
    const selectedDate = ref({ startDate: null, endDate: null });
    const appview = ref({ from: 0, to: 0, total: 0, data: [] });
    const eventDetails = ref({});
    const currentText = ref(TYPE_LABELS[APP_TYPES.CS]);
    const appDetails = ref(false);
    const fileInput = ref(null);
    const selectedFile = ref(null);
    const availableLeaves = ref(false);
    const appleaves = ref({ from: 0, to: 0, total: 0, data: [] });
    
    // ============ Helper Functions ============
    
    const formatHours = (hours) => {
        if (!hours || hours === 0) return "0h";
        const totalHours = parseFloat(hours);
        const h = Math.floor(totalHours);
        const m = Math.round((totalHours - h) * 60);
        return m === 0 ? `${h}h` : `${h}h ${m}m`;
    };
    
    const formatTime = (timeStr) => {
        if (!timeStr) return null;
        return format(parse(timeStr, 'HH:mm:ss', new Date()), 'hh:mm a');
    };
    
    const formatDateTime = (dateStr) => {
        if (!dateStr) return null;
        return format(new Date(dateStr), "MMM d, yyyy hh:mm a");
    };
    
    const formatDate = (dateStr, pattern = "MMMM d, yyyy") => {
        if (!dateStr) return null;
        return format(new Date(dateStr), pattern);
    };
    
    const formatDateRange = (startDate, endDate) => {
        if (!startDate || !endDate) return '';
        
        const start = new Date(startDate);
        const end = new Date(endDate);
        
        if (startDate === endDate || start.getTime() === end.getTime()) {
            return format(start, 'MMM d, yyyy');
        }
        
        if (start.getFullYear() === end.getFullYear()) {
            return `${format(start, 'MMM d')} - ${format(end, 'MMM d, yyyy')}`;
        }
        
        return `${format(start, 'MMM d, yyyy')} - ${format(end, 'MMM d, yyyy')}`;
    };
    
    const setFormattedDate = (dateStr) => format(parseISO(dateStr), 'MMM d, yyyy');
    
    const calculateHours = (breakDuration, timein, timeout) => {
        if (!timein || !timeout) return "0.00";

        const parseTime = (time) => {
            const [, hour, minute, period] = time.match(/(\d+):(\d+)\s*(AM|PM)/i);
            let hours = parseInt(hour, 10);
            if (period.toUpperCase() === "PM" && hours !== 12) hours += 12;
            if (period.toUpperCase() === "AM" && hours === 12) hours = 0;
            return hours * 60 + parseInt(minute, 10);
        };

        let totalMinutes = parseTime(timeout) - parseTime(timein);
        if (totalMinutes < 0) totalMinutes += 24 * 60;

        const totalHours = totalMinutes / 60 - breakDuration;
        return totalHours > 0 ? totalHours.toFixed(2) : "0.00";
    };
    
    // Build type-specific event details
    const buildTypeDetails = (app, type) => {
        const details = {};
        
        switch (type) {
            case APP_TYPES.CS:
                details.old_shift = app.oldshift_str;
                details.new_shift = app.newshift_str;
                break;
                
            case APP_TYPES.AA:
                details.timein = formatTime(app.stime);
                details.timeout = formatTime(app.etime);
                details.hrs = formatHours(app.hrs);
                break;
                
            case APP_TYPES.OT:
                details.stime = formatTime(app.stime);
                details.etime = formatTime(app.etime);
                details.planhrs = formatHours(app.planhrs);
                break;
                
            case APP_TYPES.OBT:
                details.obt_type = app.obt_type;
                details.hrs = formatHours(app.hrs);
                break;
                
            case APP_TYPES.LEAVE:
                details.shift = app.shift_str;
                details.stime = formatTime(app.stime);
                details.etime = formatTime(app.etime);
                details.hrs = formatHours(app.hrs);
                details.type = app.type;
                break;
        }
        
        return details;
    };
    
    const resetAppView = () => {
        appview.value.from = 0;
        appview.value.to = 0;
        appview.value.total = 0;
    };
    
    // ============ Main Functions ============
    
    const viewApplication = async (info, tab, page = 1, cutoff, event, append = false) => {    
        showApplicationModal.value = true;
        showNewRequestForm.value = false;
        appDetails.value = false;
        
        // Set loading state
        append ? (isLoadingMore.value = true) : (isLoading.value = true);

        const isEventClick = event === 'eventClick';
        const params = {
            cutoff,
            type: isEventClick ? info.extendedProps.type : tab,
            page,
            ...(isEventClick && { app_id: info.extendedProps.id })
        };
        
        // Handle date extraction with fallback for missing values
        const getLocalDateString = (date) => {
            if (!date || isNaN(date.getTime())) {
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const day = String(today.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        };
        
        const isEvent = !!(info && (info.extendedProps !== undefined || info.title !== undefined));
        let startDate, endDate;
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
            endDate: getLocalDateString(endDate)
        };
        
        if (!append) resetAppView();

        const res = await apiRequest.viewApplication(params);
        
        if (append && appview.value.data) {
            appview.value.data.push(...res.data.data);
            Object.assign(appview.value, {
                current_page: res.data.current_page,
                last_page: res.data.last_page,
                to: res.data.to,
                total: res.data.total
            });
            isLoadingMore.value = false;
        } else {
            appview.value = res.data;
            isLoading.value = false;
        }

        // Handle null values
        if (appview.value.from === null) appview.value.from = 0;
        if (appview.value.to === null) appview.value.to = 0;
        
        // Handle event click - show application details
        if (isEventClick) {
            showNewRequestForm.value = true;
            appDetails.value = true;
            
            const app = res.app_details;
            const type = info.extendedProps.type;
            
            eventDetails.value = {
                id: app.id,
                docnumber: app.docnumber,
                date: formatDate(app.date),
                remarks: app.remarks,
                status: app.status,
                approver: app.approver,
                cancel_at: formatDateTime(app.cancel_at),
                date_approve: formatDateTime(app.date_approve),
                ...buildTypeDetails(app, type)
            };
            
            currentText.value = TYPE_LABELS[type] || 'Application';
            return eventDetails.value;
        }
    };
    
    const cancelApplication = async (type) => {
        if (eventDetails.value.status !== STATUS_PENDING) {
            toast.warning('Only pending applications can be cancelled.', { timeout: 3000 });
            return;
        }
        
        const result = await Swal.fire({
            title: 'Are you sure?',
            text: 'you want to cancel this Application?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, cancel it!',
            cancelButtonText: 'Cancel',
        });
        
        if (result.isConfirmed) {
            showApplicationModal.value = false;
            isLoading.value = true;
            return await apiRequest.cancelApplication(eventDetails.value.id, type);
        }
    };
    
    const checkExistingApplication = async (type, selectedDate) => {
        isLoading.value = true;
        
        // Handle leave type
        if (type === APP_TYPES.LEAVE) {
            availableLeaves.value = true;
            showNewRequestForm.value = true;
            appleaves.value = await apiRequest.leavesCredit();
            return;
        }
        
        // Types that don't need existing check
        if ([APP_TYPES.CS, APP_TYPES.OBT, APP_TYPES.AA].includes(type)) {
            showNewRequestForm.value = true;
            return;
        }
        
        // OT validation - max 2 days
        if (type === APP_TYPES.OT) {
            const diffInDays = (new Date(selectedDate.endDate) - new Date(selectedDate.startDate)) / (1000 * 3600 * 24);
            if (diffInDays >= 2) {
                toast.warning('Not allowed to file more than 2 days', { timeout: 3000 });
                return;
            }
        }
        
        const res = await apiRequest.checkExistingLogs({ date: selectedDate, type });
        
        if (res.status) {
            toast.warning(res.message, { timeout: 3000 });
            isLoading.value = false;
            return { success: false };
        }
        
        showNewRequestForm.value = true;
        appDetails.value = false;
        return { success: true };
    };
    
    const setAppSelected = (app, tab) => {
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
            ...buildTypeDetails(app, tab)
        };
    };
    
    return {
        // Constants
        APP_TYPES,
        // State
        currentTab,
        showApplicationModal,
        showNewRequestForm,
        isLoading,
        isLoadingMore,
        cutoff_period,
        selectedDate,
        appview,
        eventDetails,
        currentText,
        appDetails,
        appleaves,
        availableLeaves,
        // Methods
        viewApplication,
        cancelApplication,
        calculateHours,
        formatHours,
        checkExistingApplication,
        setFormattedDate,
        formatDateRange,
        setAppSelected,
    };
}