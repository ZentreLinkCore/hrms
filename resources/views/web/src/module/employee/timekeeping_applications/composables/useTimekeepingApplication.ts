import { storeToRefs } from "pinia";
import { useTimekeepingApplicationsStore } from "../store/timekeeping_applications.store";

export function useTimekeepingApplication() {
    const store = useTimekeepingApplicationsStore();
    const refs = storeToRefs(store);

    return {
        ...refs,
        APP_TYPES: store.APP_TYPES,
        viewApplication: store.viewApplication,
        cancelApplication: store.cancelApplication,
        calculateHours: store.calculateHours,
        formatHours: store.formatHours,
        checkExistingApplication: store.checkExistingApplication,
        setFormattedDate: store.setFormattedDate,
        formatDateRange: store.formatDateRange,
        setAppSelected: store.setAppSelected,
    };
}