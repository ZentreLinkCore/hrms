import { onMounted, watch } from "vue";
import { useRoute } from "vue-router";
import { storeToRefs } from "pinia";
import { useAnnouncementStore } from "../store/announcement.store";

export function useAnnouncement() {
  const store = useAnnouncementStore();
  const refs = storeToRefs(store);
  const route = useRoute();

  onMounted(() => {
    store.initViewMode();
    if (route.query?.tab === 'holidays') {
      refs.selectedCategory.value = 'Upcoming Holidays';
    }
    if (!refs.announcements.value.length) {
      void store.fetchAnnouncements();
    }
  });

  watch(
    () => route.query?.tab,
    (tab) => {
      if (tab === 'holidays') {
        refs.selectedCategory.value = 'Upcoming Holidays';
      }
    }
  );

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
