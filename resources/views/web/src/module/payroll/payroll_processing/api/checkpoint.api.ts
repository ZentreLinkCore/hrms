import http from '@/app/axios/axiosInstance';
import type { ProcessingCheckpointData } from '../types/types.checkpoint';

export function useCheckpointApi() {
  return {
    /**
     * Fetch active interrupted checkpoint for current user and scope key.
     */
    getActiveCheckpoint: async (params: { task_type: string; scope_key: string }): Promise<{ checkpoint: ProcessingCheckpointData | null }> => {
      const response = await http.get('api/payroll/checkpoint/active', { params });
      return response.data;
    },

    /**
     * Persist or update processing checkpoint progress after a batch chunk completes.
     */
    saveCheckpoint: async (payload: Partial<ProcessingCheckpointData>): Promise<{ checkpoint: ProcessingCheckpointData }> => {
      const response = await http.post('api/payroll/checkpoint/save', payload);
      return response.data;
    },

    /**
     * Cancel / discard an interrupted checkpoint when user chooses to restart clean.
     */
    cancelCheckpoint: async (params: { task_type: string; scope_key: string }): Promise<{ success: boolean }> => {
      const response = await http.post('api/payroll/checkpoint/cancel', params);
      return response.data;
    }
  };
}
