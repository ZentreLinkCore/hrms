import { useApiRequest } from "@/src/module/employee/timekeeping_applications/script/useApiRequest";
import { useAppRefresh } from '@mobile/src/composables/useAppRefresh.js';
import { useToast } from "vue-toastification";

export function useMobileTimekeepingApplication() {
    const apiRequest = useApiRequest();
    const { triggerRefresh } = useAppRefresh();
    const toast = useToast();
    
    const cancelApplication = async (params) => {
        const result = await Swal.fire({
            title: 'Are you sure?',
            text: 'You want to cancel this application?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, cancel it!',
            cancelButtonText: 'No'
        });

        if (result.isConfirmed) {
            const res = await apiRequest.cancelApplication(params.id, params.type);
            if (res) {
                toast.success(res.message, { timeout: 3000 });
                triggerRefresh('application-cancelled');
                return res;
            }
        }
    };
    
    return {
        cancelApplication,
    }
}