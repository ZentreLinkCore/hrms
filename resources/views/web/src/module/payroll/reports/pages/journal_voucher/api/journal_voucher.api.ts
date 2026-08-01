import http from '@/app/axios/axiosInstance';
import type {
  JournalVoucherHeaderRow,
  JournalVoucherDetailRow,
  JournalVoucherListResponse,
  EligiblePayRunRow,
  JvFilterParams,
  JvGeneratePayload,
} from '../types/types.journal_voucher';

/**
 * Journal Voucher (JV) & SAP Exporter API Service
 * GATE 2: Strictly returns live backend data from /api/payroll/journalVoucher/...
 */
export function useJournalVoucherApi() {
  return {
    /**
     * Get pay periods list for filter dropdown
     */
    getPayPeriods: async (params: Record<string, any> = {}): Promise<any[]> => {
      try {
        const response = await http.get('api/payroll/journalVoucher/pay-periods', { params });
        return response.data || [];
      } catch (err) {
        console.error('Error loading pay periods:', err);
        return [];
      }
    },

    /**
     * Get list of Journal Voucher Headers
     */
    getJournalVouchers: async (params: JvFilterParams = {}): Promise<JournalVoucherListResponse> => {
      try {
        const response = await http.get('api/payroll/journalVoucher', { params });
        return response.data;
      } catch (err) {
        console.error('Error loading journal vouchers:', err);
        return {
          list: 0,
          jvs: {
            data: [],
            total: 0,
            current_page: params.page || 1,
            per_page: params.per_page || 10,
          },
        };
      }
    },

    /**
     * Get Journal Voucher Detail Breakdown
     */
    getJournalVoucherDetail: async (
      jvId: number
    ): Promise<{ header: JournalVoucherHeaderRow; details: JournalVoucherDetailRow[] }> => {
      const response = await http.get(`api/payroll/journalVoucher/${jvId}`);
      return response.data;
    },

    /**
     * Get Eligible Payroll Runs without JVs
     */
    getEligiblePayRuns: async (): Promise<EligiblePayRunRow[]> => {
      try {
        const response = await http.get('api/payroll/journalVoucher/eligible-runs');
        return response.data || [];
      } catch (err) {
        console.error('Error loading eligible pay runs:', err);
        return [];
      }
    },

    /**
     * Generate Journal Voucher for Payroll Run
     */
    generateJournalVoucher: async (payload: JvGeneratePayload): Promise<{ success: boolean; jv_id: number; message: string }> => {
      const response = await http.post('api/payroll/journalVoucher/generate', payload);
      return response.data;
    },

    /**
     * Export Journal Voucher to Excel
     */
    exportExcel: async (jvId: number): Promise<boolean> => {
      const response = await http.get(`api/payroll/journalVoucher/${jvId}/export-excel`, { responseType: 'blob' });
      const url = window.URL.createObjectURL(new Blob([response.data]));
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `JV_Report_${jvId}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      return true;
    },

    /**
     * Export Journal Voucher to SAP File (CSV/Text format)
     */
    exportSap: async (jvId: number, format: 'csv' | 'txt' = 'csv'): Promise<boolean> => {
      const response = await http.get(`api/payroll/journalVoucher/${jvId}/export-sap`, {
        params: { format },
        responseType: 'blob',
      });
      const ext = format === 'txt' ? 'txt' : 'csv';
      const url = window.URL.createObjectURL(new Blob([response.data]));
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `SAP_FI_EXPORT_JV_${jvId}.${ext}`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      return true;
    },
  };
}
