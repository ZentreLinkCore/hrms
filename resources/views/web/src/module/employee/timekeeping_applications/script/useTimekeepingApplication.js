import { ref } from "vue";
import { useApiRequest } from "./useApiRequest";

export function useTimekeepingApplication() {
    
    const apiRequest = useApiRequest();
    
    const currentTab = ref('cs');
    
    const addNewRequest = (type) => {
        console.log('Adding new request for type:', type);
    };
    
    return {
        addNewRequest,
        currentTab
    };
}