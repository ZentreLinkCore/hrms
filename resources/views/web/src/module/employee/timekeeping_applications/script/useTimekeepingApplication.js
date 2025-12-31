import { ref } from "vue";
import { useApiRequest } from "./useApiRequest";
import { format, parse, parseISO } from 'date-fns';
import { useToast } from "vue-toastification";

export function useTimekeepingApplication() {
    
    const apiRequest = useApiRequest();
    const toast = useToast();
    
    const formatHours = (hours) => {
        if (!hours || hours === 0) return "0h";
        
        const totalHours = parseFloat(hours);
        const h = Math.floor(totalHours);
        const m = Math.round((totalHours - h) * 60);
        
        return m === 0 ? `${h}h` : `${h}h ${m}m`;
    };
    
    const formatDateRange = (startDate, endDate) => {
        if (!startDate || !endDate) return '';
        
        const start = new Date(startDate);
        const end = new Date(endDate);
        
        // If same date, show single date format
        if (startDate === endDate || start.getTime() === end.getTime()) {
            return format(start, 'MMM d, yyyy');
        }
        
        // If same year, show year only once at the end
        const startYear = start.getFullYear();
        const endYear = end.getFullYear();
        
        if (startYear === endYear) {
            const startFormatted = format(start, 'MMM d');
            const endFormatted = format(end, 'MMM d, yyyy');
            return `${startFormatted} - ${endFormatted}`;
        }
        
        // Different years, show full dates
        return `${format(start, 'MMM d, yyyy')} - ${format(end, 'MMM d, yyyy')}`;
    };
    
    const currentTab = ref('cs');
    const showApplicationModal = ref(false);
    const showNewRequestForm = ref(false);
    const isLoading = ref(false);
    const isLoadingMore = ref(false);
    const cutoff_period = ref(null);
    const selectedDate = ref({ startDate: null, endDate: null });
    const appview = ref({ from: 0, to: 0, total: 0, data: [] });
    const eventDetails = ref({});
    const currentText = ref('Change Shift');
    const appDetails = ref(false);
    const fileInput = ref(null);
    const selectedFile = ref(null);
    const availableLeaves = ref(false);
    const appleaves = ref({
        from: 0,
        to: 0,
        total: 0,
        data: []
    });
    
    const viewApplication = async (info, tab, page = 1, cutoff, event, append = false) => {    
        showApplicationModal.value = true;
        showNewRequestForm.value = false;
        appDetails.value = false;
        
        // Use different loading states for initial load vs infinite scroll
        if (append) {
            isLoadingMore.value = true;
        } else {
            isLoading.value = true;
        }

        const params = {
            'cutoff' : cutoff,
            'type' : tab,
            'page' : page,
        }
        
        if (event === 'eventClick') {
            params['type'] = info.extendedProps.type;
            params['app_id'] = info.extendedProps.id;
        }
        
        const startDate = new Date(info.startStr);
        const endDate = new Date(info.end ?? info.startStr);

        selectedDate.value = { 
            startDate: startDate.toISOString().split("T")[0],
            endDate: endDate.toISOString().split("T")[0]
        };
        
        if (!append) {
            appview.value.from = 0;
            appview.value.to = 0;
            appview.value.total = 0;
        }

        const res = await apiRequest.viewApplication(params);
        
        if (append && appview.value.data) {
            // Append new data for infinite scroll
            appview.value.data.push(...res.data.data);
            appview.value.current_page = res.data.current_page;
            appview.value.last_page = res.data.last_page;
            appview.value.to = res.data.to;
            appview.value.total = res.data.total;
            isLoadingMore.value = false;
        } else {
            appview.value = res.data;
            isLoading.value = false;
        }

        if(appview.value.from === null && appview.value.to === null){
            appview.value.from = 0;
            appview.value.to = 0;
        }
        
        if (event === 'eventClick') {
            showNewRequestForm.value = true;
            appDetails.value = true;
            const app_details = res.app_details;

            eventDetails.value = {
                'id': app_details.id,
                'docnumber': app_details.docnumber,
                'date': app_details.date ? format(new Date(app_details.date), "MMMM d, yyyy") : null,
                'remarks': app_details.remarks,
                'status': app_details.status,
                'approver': app_details.approver,
                'cancel_at': app_details.cancel_at ? format(new Date(app_details.cancel_at), "MMMM d, yyyy hh:mm a") : null,
                'date_approve': app_details.date_approve ? format(new Date(app_details.date_approve), "MMMM d, yyyy hh:mm a") : null,
            };
            
            if(info.extendedProps.type === 'cs'){
                eventDetails.value['old_shift'] = app_details.oldshift_str;
                eventDetails.value['new_shift'] = app_details.newshift_str;
                currentText.value = 'Change Shift';
            }
            
            if(info.extendedProps.type === 'aa'){     
                eventDetails.value['timein'] = app_details.stime ? format(parse(app_details.stime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['timeout'] = app_details.etime ? format(parse(app_details.etime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['hrs'] = formatHours(app_details.hrs);
                currentText.value = 'Missed Logs';
            }   

            if(info.extendedProps.type === 'ot'){    
                eventDetails.value['stime'] = app_details.stime ? format(parse(app_details.stime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['etime'] = app_details.etime ? format(parse(app_details.etime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['planhrs'] = formatHours(app_details.planhrs);
                currentText.value = 'Overtime';
            }

            if(info.extendedProps.type === 'obt'){    
                eventDetails.value['obt_type'] = app_details.obt_type;
                eventDetails.value['hrs'] = formatHours(app_details.hrs);
                currentText.value = 'Official Business Trip';
            }

            if(info.extendedProps.type === 'leave'){    
                eventDetails.value['shift'] = app_details.shift_str;
                eventDetails.value['stime'] = app_details.stime ? format(parse(app_details.stime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['etime'] = app_details.etime ? format(parse(app_details.etime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['hrs'] = formatHours(app_details.hrs);
                eventDetails.value['type'] = app_details.type;
                currentText.value = 'Leave Application';
            }

            return eventDetails.value;
        }
    }
    
    const cancelApplication = async (type) => {
        if (eventDetails.value.status != 0) {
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
            const params = {
                'id': eventDetails.value.id,
                'type': type,
            };
            
            const result = await apiRequest.cancelApplication(params);
            return result;
        }
    };
    
    const calculateHours = (breakDuration, timein, timeout) => {
        if (!timein || !timeout) return "0.00";

        const parseTime = (time) => {
            const [hour, minute, period] = time.match(/(\d+):(\d+)\s*(AM|PM)/i).slice(1);
            let hours = parseInt(hour, 10);
            if (period.toUpperCase() === "PM" && hours !== 12) hours += 12;
            if (period.toUpperCase() === "AM" && hours === 12) hours = 0;
            return { hours, minutes: parseInt(minute, 10) };
        };

        const timeIn = parseTime(timein);
        const timeOut = parseTime(timeout);

        // Convert to minutes
        const timeInMinutes = timeIn.hours * 60 + timeIn.minutes;
        const timeOutMinutes = timeOut.hours * 60 + timeOut.minutes;

        // Calculate duration in minutes
        let totalMinutes = timeOutMinutes - timeInMinutes;
        if (totalMinutes < 0) totalMinutes += 24 * 60;

        // Convert back to hours and subtract break duration
        const totalHours = totalMinutes / 60 - breakDuration;

        return totalHours > 0 ? totalHours.toFixed(2) : "0.00";
    }
    
    const checkExistingApplication = async (type, selectedDate) => {
        isLoading.value = true;
        if(type === 'leave'){
            availableLeaves.value = true;
            showNewRequestForm.value = true;
            apiRequest.leavesCredit().then((res) => {
                appleaves.value = res;
            });
            return;
        }
        
        if(type === 'cs' || type === 'obt' || type === 'aa'){
            showNewRequestForm.value = true;
            return;
        }
        
        if(type === 'ot'){
            const startDate = new Date(selectedDate.startDate);
            const endDate = new Date(selectedDate.endDate);
            
            const diffInTime = endDate.getTime() - startDate.getTime();
            const diffInDays = diffInTime / (1000 * 3600 * 24);
            
            if (diffInDays >= 2) {
                toast.warning('Not allowed to file more than 2 days', { timeout: 3000 });
                return;
            }
        }
        
        const params = {
            'date' : selectedDate,
            'type' : type,
        }
        
        const res = await apiRequest.checkExistingLogs(params);
        if(res.status){
            toast.warning(res.message, { timeout: 3000 });
            isLoading.value = false;
            return { success: false };
        }else{
            showNewRequestForm.value = true;
            appDetails.value = false;
            return { success: true };
        }
    }
    
    const setFormattedDate = (dateStr) => {
        return format(parseISO(dateStr), 'MMM d, yyyy');
    }
    
    const setAppSelected = (app, tab) => {
        appDetails.value = true;
        showNewRequestForm.value = true;
        isLoading.value = true;

        eventDetails.value = {
            'id': app.id,
            'docnumber': app.docnumber,
            'date': app.date,
            'remarks': app.remarks,
            'status': app.status,
            'approver': app.approver,
            'date_approve': app.date_approve ? format(new Date(app.date_approve), "MMM d, yyyy hh:mm a") : null,
        }
        
        if(tab === 'cs'){
            eventDetails.value['old_shift'] = app.oldshift_str;
            eventDetails.value['new_shift'] = app.newshift_str;
        }
        
        if(tab === 'aa'){
            eventDetails.value['timein'] = app.stime ? format(parse(app.stime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
            eventDetails.value['timeout'] = app.etime ? format(parse(app.etime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
            eventDetails.value['hrs'] = formatHours(app.hrs);
        }

        if(tab === 'ot'){
            eventDetails.value['stime'] = app.stime ? format(parse(app.stime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
            eventDetails.value['etime'] = app.etime ? format(parse(app.etime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
            eventDetails.value['planhrs'] = formatHours(app.planhrs);
        }

        if(tab === 'obt'){    
            eventDetails.value['obt_type'] = app.obt_type;
            eventDetails.value['hrs'] = formatHours(app.hrs);
        }

        if(tab === 'leave'){    
            eventDetails.value['shift'] = app.shift_str;
            eventDetails.value['stime'] = app.stime ? format(parse(app.stime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
            eventDetails.value['etime'] = app.etime ? format(parse(app.etime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
            eventDetails.value['hrs'] = formatHours(app.hrs);
            eventDetails.value['type'] = app.type;
        }
    }
    
    return {
        currentTab,
        viewApplication,
        cancelApplication,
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
        calculateHours,
        checkExistingApplication,
        setFormattedDate,
        formatDateRange,
        appleaves,
        availableLeaves,
        setAppSelected,
    };
}