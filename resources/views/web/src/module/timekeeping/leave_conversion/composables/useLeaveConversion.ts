import { ref, onMounted } from 'vue';
import { useLeaveConversionApi } from '../api/leave_conversion.api';
import { useToast } from 'vue-toastification';
import type { 
  LeaveTypeConfigItem, 
  LeaveTypeAuditLog 
} from '../types/types.leave_conversion';

export function useLeaveConversion() {
  const api = useLeaveConversionApi();
  const toast = useToast();

  const isLoading = ref<boolean>(false);
  const leaveTypesList = ref<LeaveTypeConfigItem[]>([]);
  const leaveTypeAuditLogs = ref<LeaveTypeAuditLog[]>([]);

  // Load Initial Data
  async function loadInitialData() {
    isLoading.value = true;
    try {
      const [types, logs] = await Promise.all([
        api.getLeaveTypes(),
        api.getLeaveTypeAuditLogs()
      ]);

      leaveTypesList.value = types;
      leaveTypeAuditLogs.value = logs;
    } catch (err) {
      console.error(err);
      toast.error('Failed to load leave conversion configuration data.');
    } finally {
      isLoading.value = false;
    }
  }

  // Update Leave Type Rules & Log Change
  async function updateLeaveTypeConfig(id: number | string, field: string, value: any) {
    const found = leaveTypesList.value.find(t => t.id === id);
    if (found) {
      (found as any)[field] = value;
      const logText = `Updated ${found.name} ${field} to ${value}`;
      leaveTypeAuditLogs.value.unshift({
        id: Date.now(),
        idleave: found.id,
        leaveName: found.name,
        action: logText,
        user: 'Alexander Wright (Timekeeper)',
        timestamp: new Date().toLocaleString()
      });
      await api.updateLeaveTypeConfig(id, { [field]: value }, logText);
      toast.success(`Updated ${found.name} configuration.`);
    }
  }

  onMounted(() => {
    loadInitialData();
  });

  return {
    isLoading,
    leaveTypesList,
    leaveTypeAuditLogs,
    updateLeaveTypeConfig
  };
}
