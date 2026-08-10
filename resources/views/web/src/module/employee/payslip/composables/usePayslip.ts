import { storeToRefs } from 'pinia';
import { usePayslipStore } from '../store/payslip.store';
export { fmt, PAYSLIP_PERIODS } from '../utils/payslip.utils';

export function usePayslip() {
    const store = usePayslipStore();
    const refs = storeToRefs(store);
    return {
        ...refs,
        fetchPeriods: store.fetchPeriods,
        resetFilters: store.resetFilters,
    };
}

