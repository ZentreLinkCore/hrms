export type { PayslipLineItem, PayslipPeriod, PayslipYearSummary } from '../../../../../../employee/payslip/types/types.payslip';

export interface RosterEmployee {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  pay_group?: string;
  employee_type: string;
  profile?: string | null;
  gross_pay?: number;
  total_deductions?: number;
  net_pay: number;
  released: boolean;
  payslip_id: string;
}
