import { ref, watch } from 'vue';

const STORAGE_KEY = 'hrms_employee_dashboard_hide_financials';

export function useDashboardPrivacy() {
  const isMasked = ref<boolean>(false);

  // Initialize from localStorage safely
  try {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved !== null) {
      isMasked.value = JSON.parse(saved);
    }
  } catch (e) {
    console.warn('Failed to load dashboard privacy preference', e);
  }

  // Toggle mask state
  const toggleMask = () => {
    isMasked.value = !isMasked.value;
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(isMasked.value));
    } catch (e) {
      console.warn('Failed to save dashboard privacy preference', e);
    }
  };

  /**
   * Format currency with optional privacy mask
   * e.g. "₱ 33,679.50" or "₱ ••••••"
   */
  const formatCurrency = (amount: number | undefined | null, forceShow: boolean = false): string => {
    if (amount === undefined || amount === null) return '₱ 0.00';
    if (isMasked.value && !forceShow) {
      return '₱ ••••••';
    }
    return `₱ ${Number(amount).toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    })}`;
  };

  return {
    isMasked,
    toggleMask,
    formatCurrency,
  };
}
