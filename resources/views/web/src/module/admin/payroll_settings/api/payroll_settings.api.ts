import http from '@/app/axios/axiosInstance';
import type { PayrollPolicyIndexResponse, PayrollPolicyUpdatePayload } from '../types/types.payroll_settings';

export function usePayrollSettingsApi() {
  async function fetchSettings(): Promise<PayrollPolicyIndexResponse> {
    const res = await http.get('/api/admin/payroll-settings');
    return res.data;
  }

  async function updateSettings(payload: PayrollPolicyUpdatePayload) {
    const res = await http.post('/api/admin/payroll-settings', payload);
    return res.data;
  }

  return {
    fetchSettings,
    updateSettings,
  };
}
