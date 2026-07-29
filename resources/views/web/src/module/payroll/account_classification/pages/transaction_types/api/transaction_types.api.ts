import http from '@/app/axios/axiosInstance';
import type {
  OptionItem,
  TransactionTypeFilters,
  TransactionTypePayload,
  TransactionTypeResponse,
} from '../types/types.transaction_types';

// Gate 2: hard-coded mock data replaced with live HTTP calls.
// Endpoint prefix: api/payroll/ (auth:sanctum group in routes/api/payroll.php)

export function useTransactionTypesApi() {
  return {
    /**
     * GET api/payroll/transactionTypes
     * Returns: { list, transtypes: <Laravel paginator>, filter, column }
     */
    getTransactionTypes: async (
      params: TransactionTypeFilters = {}
    ): Promise<TransactionTypeResponse> => {
      const response = await http.get('api/payroll/transactionTypes', { params });
      return response.data;
    },

    /**
     * POST api/payroll/transactionTypes        — create
     * PUT  api/payroll/transactionTypes/{id}   — update
     * Returns: { success, message, tclass? }
     */
    saveTransactionType: async (
      payload: TransactionTypePayload
    ): Promise<any> => {
      const { id, ...data } = payload;
      if (id) {
        const response = await http.put(`api/payroll/transactionTypes/${id}`, data);
        return response.data;
      }
      const response = await http.post('api/payroll/transactionTypes', data);
      return response.data;
    },

    /**
     * DELETE api/payroll/transactionTypes/{id}
     * Returns: { success, message }
     */
    deleteTransactionType: async (id: number): Promise<any> => {
      const response = await http.delete(`api/payroll/transactionTypes/${id}`);
      return response.data;
    },

    /**
     * POST api/payroll/uploadTransactionType
     * Returns: { success, message } | { success: false, duplicates: [] }
     */
    uploadTransactionType: async (file: File): Promise<any> => {
      const formData = new FormData();
      formData.append('file', file);
      const response = await http.post('api/payroll/uploadTransactionType', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      return response.data;
    },

    /**
     * GET api/payroll/transactionClass
     * Backend index returns: { list, transclass: <paginator data[]>, filter, column }
     * Fetch all active classes as dropdown options.
     * Maps each to: { id, value, label: "desc (code)", code, desc }
     */
    getTransactionClassOptions: async (): Promise<OptionItem[]> => {
      const response = await http.get('api/payroll/transactionClass', {
        params: { entries: 500, status: 1 },
      });
      const items: any[] = response.data?.transclass?.data ?? [];
      return items.map((item: any) => ({
        id: item.id,
        value: item.id,
        label: item.code ? `${item.desc} (${item.code})` : item.desc,
        code: item.code,
        desc: item.desc,
      }));
    },

    /**
     * GET api/payroll/chartOfAccount
     * Backend index returns: { list, coa: <paginator data[]>, filter, column }
     * Fetch all active COA entries as dropdown options.
     * Maps each to: { id, value, label: "code — desc", code, desc }
     */
    getChartOfAccountOptions: async (): Promise<OptionItem[]> => {
      const response = await http.get('api/payroll/chartOfAccount', {
        params: { entries: 500, status: 1 },
      });
      const items: any[] = response.data?.coa?.data ?? [];
      return items.map((item: any) => ({
        id: item.id,
        value: item.id,
        label: item.code ? `${item.code} — ${item.desc}` : item.desc,
        code: item.code,
        desc: item.desc,
      }));
    },
  };
}
