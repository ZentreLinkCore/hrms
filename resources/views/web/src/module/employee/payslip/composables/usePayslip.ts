import { storeToRefs } from 'pinia';
import { usePayslipStore } from '../store/payslip.store';
export { fmt, PAYSLIP_PERIODS } from '../utils/payslip.utils';

export function usePayslip() {
    const store = usePayslipStore();
    return { ...storeToRefs(store) };
}
