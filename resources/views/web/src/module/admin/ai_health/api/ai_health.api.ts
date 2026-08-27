import http from '@/app/axios/axiosInstance';
import type { AiHealth } from '../types/types.ai_health';

export function useAiHealthApi() {
  return {
    getAiHealth: async (params: Record<string, any> = {}): Promise<AiHealth> => {
      const response = await http.get('api/admin/ai-health', { params });
      return response.data;
    },
  };
}
