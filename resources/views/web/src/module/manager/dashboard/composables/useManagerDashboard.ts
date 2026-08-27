import { onMounted } from 'vue';
import { storeToRefs } from 'pinia';
import { useManagerDashboardStore } from '../store/dashboard.store';

/**
 * Composable wrapper over the manager dashboard store.
 * Exposes reactive state via storeToRefs and triggers initialize on mount.
 */
export function useManagerDashboard() {
    const store = useManagerDashboardStore();

    onMounted(() => {
        store.initialize();
    });

    return {
        ...storeToRefs(store),
        initialize: store.initialize,
        refresh: store.refresh,
        fetchSummary: store.fetchSummary,
        fetchAnalytics: store.fetchAnalytics,
        submitApproval: store.submitApproval,
        markAnnouncementRead: store.markAnnouncementRead,
    };
}
