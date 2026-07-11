import { onMounted } from 'vue';
import { storeToRefs } from 'pinia';
import { useManagerDashboardStore } from '../store/dashboard.store';

/**
 * Thin composable wrapper over the manager dashboard store.
 * Exposes reactive state via storeToRefs and triggers initialization on mount.
 */
export function useManagerDashboard() {
    const store = useManagerDashboardStore();

    onMounted(() => store.initialize());

    return {
        ...storeToRefs(store),
        initialize: store.initialize,
        refresh: store.refresh,
        fetchPendingApprovals: store.fetchPendingApprovals,
        markAnnouncementRead: store.markAnnouncementRead,
    };
}
