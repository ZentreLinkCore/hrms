import http from '@/app/axios/axiosInstance';
import type { 
  LeaveTypeConfigItem, 
  LeaveTypeAuditLog 
} from '../types/types.leave_conversion';

/**
 * Leave Conversion API Client (Leave Convertible Policy Rules)
 * Endpoint prefix: api/timekeeping/leave-conversion/...
 */
export function useLeaveConversionApi() {
  return {
    // Get leave configurations
    getLeaveTypes: async (): Promise<LeaveTypeConfigItem[]> => {
      const response = await http.get('api/timekeeping/leave-conversion/types');
      return response.data;
    },

    // Update configuration rule
    updateLeaveTypeConfig: async (id: any, updatedConfig: any, auditLogText: string): Promise<{ success: boolean }> => {
      const response = await http.post('api/timekeeping/leave-conversion/types/config', {
        id,
        updated: updatedConfig,
        auditLogText
      });
      return response.data;
    },

    // Get audit logs
    getLeaveTypeAuditLogs: async (): Promise<LeaveTypeAuditLog[]> => {
      const response = await http.get('api/timekeeping/leave-conversion/types/audit-logs');
      return response.data;
    }
  };
}
