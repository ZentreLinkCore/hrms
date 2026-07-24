import http from '@/app/axios/axiosInstance';
import { formatDate } from '@/src/utils/dateFormatter';
import type {
  PayrollEntryBatch,
  PayrollEntry,
  PayPeriodOption,
  TransactionTypeOption,
  BatchEntriesFilterParams,
  BatchUploadResponse,
  BatchPreviewRow,
} from '../types/types.batch_entries';

export function useBatchEntriesApi() {
  return {
    /**
     * Fetch past batch header records with filtering and pagination
     */
    getBatches: async (params: BatchEntriesFilterParams = {}): Promise<{ data: PayrollEntryBatch[]; total: number; page: number; per_page: number }> => {
      const response = await http.get('api/payroll/batch-entries', { params });
      return response.data;
    },

    /**
     * Fetch pay periods list (formatted matching Bonus / Special Pay)
     */
    getPayPeriods: async (): Promise<PayPeriodOption[]> => {
      const response = await http.get('api/payroll/batch-entries/pay-periods');
      const raw: any[] = Array.isArray(response.data) ? response.data : (response.data?.data ?? []);

      // Filter for open/unclosed periods (status !== 1 && pay_process_status !== 1)
      const openPeriods = raw.filter((p: any) => !p.is_closed && Number(p.pay_process_status) !== 1 && Number(p.status) !== 1);
      const targetList = openPeriods.length > 0 ? openPeriods : raw;

      return targetList.map((p: any) => {
        const startFormatted = p.period_start ? formatDate(p.period_start) : '';
        const endFormatted = p.period_end ? formatDate(p.period_end) : '';
        const name = (startFormatted && endFormatted)
          ? `${startFormatted} - ${endFormatted}`
          : (p.period_name || (p.period_start && p.period_end ? `${p.period_start} - ${p.period_end}` : `Period ${p.id}`));

        const isClosed = Boolean(p.is_closed || Number(p.pay_process_status) === 1 || Number(p.status) === 1);

        return {
          id: p.id,
          period_name: name,
          period_start: p.period_start,
          period_end: p.period_end,
          is_closed: isClosed,
          pay_process_status: isClosed ? 1 : 0,
        };
      });
    },

    /**
     * Fetch transaction types
     */
    getTransactionTypes: async (): Promise<TransactionTypeOption[]> => {
      const response = await http.get('api/payroll/batch-entries/transaction-types');
      return response.data;
    },

    /**
     * Fetch detailed entries inside a specific committed batch
     */
    getBatchDetails: async (id: number): Promise<{ batch: PayrollEntryBatch; entries: PayrollEntry[] }> => {
      const response = await http.get(`api/payroll/batch-entries/${id}`);
      return response.data;
    },

    /**
     * Upload structured Excel file to validate and generate preview
     */
    uploadBatchFile: async (file: File, idpayperiod: number): Promise<BatchUploadResponse> => {
      const formData = new FormData();
      formData.append('file', file);
      formData.append('idpayperiod', String(idpayperiod));

      const response = await http.post('api/payroll/batch-entries/upload', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      return response.data;
    },

    /**
     * Commit valid staged rows into canonical payroll_entry records
     */
    commitBatch: async (payload: { idpayperiod: number; filename: string; rows: BatchPreviewRow[] }): Promise<PayrollEntryBatch> => {
      const response = await http.post('api/payroll/batch-entries/commit', payload);
      return response.data;
    },

    /**
     * Delete a batch header and its created payroll_entry records
     */
    deleteBatch: async (id: number): Promise<boolean> => {
      await http.delete(`api/payroll/batch-entries/${id}`);
      return true;
    },
  };
}
