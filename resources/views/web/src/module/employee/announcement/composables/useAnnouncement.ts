import { onMounted } from "vue";
import { storeToRefs } from "pinia";
import { useAnnouncementStore } from "../store/announcement.store";

export function useAnnouncement() {
  const store = useAnnouncementStore();
  const refs = storeToRefs(store);

  onMounted(() => {
    store.initViewMode();
    if (!refs.announcements.value.length) {
      void store.fetchAnnouncements();
    }
  });

  return {
    ...refs,
    toggleViewMode: store.toggleViewMode,
    fetchAnnouncements: store.fetchAnnouncements,
    markAsRead: store.markAsRead,
    markAllAsRead: store.markAllAsRead,
    openDetails: store.openDetails,
    closeDetails: store.closeDetails,
    getCategoryUnreadCount: store.getUnreadCountForCategory,
  };
}
