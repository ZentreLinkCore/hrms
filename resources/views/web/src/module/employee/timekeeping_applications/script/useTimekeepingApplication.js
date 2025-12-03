import { ref } from "vue";
import { useApiRequest } from "./useApiRequest";
import { format, parse, parseISO } from 'date-fns';

export function useTimekeepingApplication() {
    
    const apiRequest = useApiRequest();
    
    const currentTab = ref('cs');
    const showApplicationModal = ref(false);
    const showNewRequestForm = ref(false);
    const isLoading = ref(false);
    const cutoff_period = ref(null);
    const selectedDate = ref({ startDate: null, endDate: null });
    const appview = ref({ from: 0, to: 0, total: 0, data: [] });
    const eventDetails = ref({});
    const currentText = ref('');
    const appDetails = ref(false);
    
    const addNewRequest = (type) => {
        console.log('Adding new request for type:', type);
    };
    
    const viewApplication = async (info, page = 1, event, cutoff) => {    
        showApplicationModal.value = true;
        showNewRequestForm.value = false;

        const params = {
            'cutoff' : cutoff,
            'type' : currentTab.value,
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
        
        appview.value.from = 0;
        appview.value.to = 0;
        appview.value.total = 0;

        const res = await apiRequest.viewApplication(params);
        appview.value = res.data;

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
                eventDetails.value['hrs'] = app_details.hrs;
                currentText.value = 'Missed Logs';
            }   

            if(info.extendedProps.type === 'ot'){    
                eventDetails.value['stime'] = app_details.stime ? format(parse(app_details.stime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['etime'] = app_details.etime ? format(parse(app_details.etime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['planhrs'] = app_details.planhrs;
                currentText.value = 'Overtime';
            }

            if(info.extendedProps.type === 'obt'){    
                eventDetails.value['obt_type'] = app_details.obt_type;
                eventDetails.value['hrs'] = app_details.hrs;
                currentText.value = 'Official Business Trip';
            }

            if(info.extendedProps.type === 'leave'){    
                eventDetails.value['shift'] = app_details.shift_str;
                eventDetails.value['stime'] = app_details.stime ? format(parse(app_details.stime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['etime'] = app_details.etime ? format(parse(app_details.etime, 'HH:mm:ss', new Date()), 'hh:mm a') : null;
                eventDetails.value['hrs'] = app_details.hrs;
                eventDetails.value['type'] = app_details.type;
                currentText.value = 'Leave Application';
            }
        }
    }
    
    return {
        addNewRequest,
        currentTab,
        viewApplication,
        showApplicationModal,
        showNewRequestForm,
        isLoading,
        cutoff_period,
        selectedDate,
        appview,
        eventDetails,
        currentText,
        appDetails
    };
}