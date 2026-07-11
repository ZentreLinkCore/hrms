import type { DatabaseSummaryPayload, ArtisanActionResponse } from '../types/types.database';
import http from '@/app/axios/axiosInstance';

export function useDatabaseApi() {
  return {
    getMigrations: async (): Promise<DatabaseSummaryPayload> => {
      const response = await http.get('api/admin/database/migrations');
      return response.data.data;
    },

    runMigration: async (): Promise<ArtisanActionResponse> => {
      const response = await http.post('api/admin/database/migrate');
      return response.data;
    },

    runSeeder: async (seederClass: string): Promise<ArtisanActionResponse> => {
      const response = await http.post('api/admin/database/seed', { class: seederClass });
      return response.data;
    }
  };
}
