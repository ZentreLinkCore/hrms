export type { PayslipLineItem, PayslipPeriod, PayslipYearSummary } from '../../../../../../employee/payslip/types/types.payslip';

export interface RosterEmployee {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  employee_type: string;
  net_pay: number;
  released: boolean;
  payslip_id: string;
}
