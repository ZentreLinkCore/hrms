import { ref, onMounted } from 'vue';
import { usePayrollSettingsApi } from '../api/payroll_settings.api';
import type { PayrollPolicySetting } from '../types/types.payroll_settings';

export function usePayrollSettings() {
  const api = usePayrollSettingsApi();

  const settings = ref<PayrollPolicySetting[]>([]);
  const formValues = ref<Record<string, string>>({
    special_pay_mode: 'separate',
    retro_pay_mode: 'separate',
    retro_tax_method: 'flat_10',
    default_days_per_month: '26',
    statutory_deduction_timing: 'split_equal',
  });

  const isLoading = ref(false);
  const isSaving = ref(false);
  const saveSuccess = ref(false);
  const errorMessage = ref('');

  async function loadSettings() {
    isLoading.value = true;
    errorMessage.value = '';
    try {
      const data = await api.fetchSettings();
      settings.value = data.settings || [];
      if (data.map) {
        formValues.value = { ...data.map };
      }
    } catch (err: any) {
      errorMessage.value = err?.response?.data?.message || err?.message || 'Failed to load policy settings.';
    } finally {
      isLoading.value = false;
    }
  }

  async function saveSettings() {
    isSaving.value = true;
    saveSuccess.value = false;
    errorMessage.value = '';
    try {
      await api.updateSettings({ settings: formValues.value });
      saveSuccess.value = true;
      setTimeout(() => {
        saveSuccess.value = false;
      }, 3000);
    } catch (err: any) {
      errorMessage.value = err?.response?.data?.message || err?.message || 'Failed to save policy settings.';
    } finally {
      isSaving.value = false;
    }
  }

  onMounted(() => {
    loadSettings();
  });

  return {
    settings,
    formValues,
    isLoading,
    isSaving,
    saveSuccess,
    errorMessage,
    loadSettings,
    saveSettings,
  };
}
