import { ref, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { storeToRefs } from "pinia";
import { useProfileStore } from "../store/profile.store";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

export function useProfile() {
  const route = useRoute();
  const router = useRouter();
  const store = useProfileStore();
  const { isLoading, data, quickStats } = storeToRefs(store);
  const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

  const activeTab = ref(route.query.tab || "overview");

  watch(activeTab, (newTab) => {
    router.replace({
      query: {
        ...route.query,
        tab: newTab,
      },
    });
  });

  const fetchProfile = store.fetchProfile;

  onMounted(() => {
    fetchProfile();
  });

  return {
    isLoading,
    data,
    activeTab,
    quickStats,
    fetchProfile,
    getInitials,
    getProfileImage,
    hasCustomProfile,
  };
}
