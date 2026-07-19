// api/bir_form_2316.api.ts
// Field names match the spec's data contract / YtdDetail.$fillable / AccountDetailVW.
// Backend: GetBir2316RosterQuery / GetBir2316CertificateQuery (app/Domain/Queries/Payroll),
// exposed via PayrollReportsController@bir2316Roster / @bir2316Certificate.
//
// Note: employer header is bundled directly into getCertificate's response by the backend
// (reads the `company` table server-side), so no separate /hr/companyProfile call is needed here.

import http from '@/app/axios/axiosInstance';
import type { Bir2316RosterResponse, Bir2316Certificate } from '../types/types.bir_form_2316';

export function useBirForm2316Api() {
  return {
    getRoster: async (params: Record<string, any> = {}): Promise<Bir2316RosterResponse> => {
      const response = await http.get('api/payroll/payroll-reports/bir-2316/roster', { params });
      return response.data;
    },

    getCertificate: async (params: Record<string, any> = {}): Promise<Bir2316Certificate> => {
      const response = await http.get('api/payroll/payroll-reports/bir-2316/detail', { params });
      return response.data;
    },
  };
}
