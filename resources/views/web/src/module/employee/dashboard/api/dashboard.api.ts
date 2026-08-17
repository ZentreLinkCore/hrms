import http from '@/app/axios/axiosInstance';
import { DashboardResponse } from '../types/dashboard.types';

export function useDashboardApi() {
  /**
   * Fetch all aggregated dashboard data for the authenticated employee.
   * GET /api/employee/dashboard -> DashboardController@index -> GetEmployeeDashboardQuery
   */
  const getDashboardData = async (): Promise<DashboardResponse> => {
    const response = await http.get('api/employee/dashboard');
    return response.data;
  };

  /**
   * Pull-to-refresh or manual refresh call.
   * GET /api/employee/dashboard/refresh -> DashboardController@refresh
   */
  const refreshDashboardData = async (): Promise<DashboardResponse> => {
    const response = await http.get('api/employee/dashboard/refresh');
    return response.data;
  };

  /**
   * Cancel a pending application.
   * POST /api/employee/cancel_application -> TKApplicationController@cancel_application
   */
  const cancelApplication = async (id: number, type: string): Promise<{ success: boolean; message: string }> => {
    const response = await http.post('api/employee/cancel_application', { id, type });
    return {
      success: true,
      message: response.data?.message || 'Application cancelled successfully.',
    };
  };

  /**
   * Mark an announcement as read.
   * POST /api/employee/announcements/{id}/read -> AnnouncementController@markAsRead
   */
  const markAnnouncementRead = async (id: number): Promise<{ success: boolean }> => {
    try {
      await http.post(`api/employee/announcements/${id}/read`);
      return { success: true };
    } catch {
      return { success: false };
    }
  };

  return {
    getDashboardData,
    refreshDashboardData,
    cancelApplication,
    markAnnouncementRead,
  };
}
