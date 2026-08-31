<template>
  <div class="h-full rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-4 md:p-5 shadow-sm flex flex-col justify-between hover:shadow-md transition-all duration-300">
    <!-- Header -->
    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-750">
      <div class="flex items-center gap-2.5">
        <div class="w-7 h-7 rounded-lg bg-amber-500/10 dark:bg-amber-400/15 flex items-center justify-center text-[#CB793A] dark:text-[#E2A35A]">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
          </svg>
        </div>
        <h3 class="text-base font-extrabold text-slate-900 dark:text-white tracking-tight">
          Announcements & Highlights
        </h3>
        <span
          v-if="unreadCount > 0"
          class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white shadow-sm animate-pulse"
        >
          {{ unreadCount }} Unread
        </span>
      </div>

      <router-link
        to="/employee/announcement"
        class="inline-flex items-center gap-1 text-xs font-extrabold text-[#CB793A] dark:text-[#E2A35A] hover:underline"
      >
        <span>View All</span>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>

    <!-- Banner Carousel Container -->
    <div class="mt-3.5 flex-1 flex flex-col justify-between">
      <!-- Empty State -->
      <div
        v-if="displayBanners.length === 0"
        class="py-10 text-center text-xs text-slate-400 bg-slate-50 dark:bg-slate-900/40 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 flex flex-col items-center justify-center h-full min-h-[190px]"
      >
        <svg class="w-8 h-8 text-slate-300 dark:text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
        </svg>
        No active announcements or highlights.
      </div>

      <!-- Active Carousel Viewport -->
      <div
        v-else
        class="relative w-full rounded-2xl overflow-hidden shadow-md group flex-1 min-h-[190px]"
        @mouseenter="pauseAutoplay"
        @mouseleave="resumeAutoplay"
      >
        <!-- Horizontal Sliding Track -->
        <div
          class="flex h-full transition-transform duration-500 ease-in-out"
          :style="{ transform: `translateX(-${currentIndex * 100}%)` }"
        >
          <div
            v-for="(banner, idx) in displayBanners"
            :key="idx"
            class="min-w-full w-full shrink-0 h-full relative p-5 flex flex-col justify-between cursor-pointer select-none"
            :class="getBannerGradientClass(banner.type)"
            @click="handleBannerClick(banner)"
          >
            <!-- Background Ambient Glow Orbs -->
            <div class="absolute -right-6 -top-6 w-36 h-36 rounded-full bg-white/15 blur-sm pointer-events-none"></div>
            <div class="absolute -left-6 -bottom-6 w-28 h-28 rounded-full bg-white/10 blur-sm pointer-events-none"></div>

            <!-- Top Glass Badge -->
            <div class="relative z-10 self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white shadow-sm">
              <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
              <span class="text-[10.5px] font-extrabold uppercase tracking-wider">
                {{ banner.badge || banner.type }}
              </span>
            </div>

            <!-- Right-Side 3D Glassmorphic Emblem Card -->
            <div class="absolute right-4 top-1/2 -translate-y-1/2 z-10 hidden sm:flex items-center justify-center">
              <div class="w-15 h-15 rounded-2xl bg-white/20 backdrop-blur-md border border-white/35 shadow-lg flex items-center justify-center transform -rotate-6 transition-transform group-hover:rotate-0 group-hover:scale-105 duration-300">
                <!-- Holiday Party Popper Icon -->
                <svg
                  v-if="isHoliday(banner.type)"
                  class="w-7 h-7 text-white drop-shadow"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>

                <!-- Payroll Wallet Icon -->
                <svg
                  v-else-if="isPayroll(banner.type)"
                  class="w-7 h-7 text-white drop-shadow"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>

                <!-- Admin Shield Icon -->
                <svg
                  v-else-if="isAdmin(banner.type)"
                  class="w-7 h-7 text-white drop-shadow"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>

                <!-- Sparkles / Announcement Default Icon -->
                <svg
                  v-else
                  class="w-7 h-7 text-white drop-shadow"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
              </div>
            </div>

            <!-- Bottom Title & Details -->
            <div class="relative z-10 pr-2 sm:pr-20">
              <h4 class="text-base sm:text-lg font-black text-white leading-tight tracking-tight line-clamp-2 drop-shadow-sm mb-1.5">
                {{ banner.title }}
              </h4>

              <div class="flex items-center gap-1.5 text-xs font-semibold text-white/90">
                <svg class="w-3.5 h-3.5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>{{ banner.date }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Prev / Next Navigation Buttons (Visible on Hover) -->
        <button
          v-if="displayBanners.length > 1"
          type="button"
          class="absolute left-2 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-xs focus:outline-hidden"
          title="Previous banner"
          @click.stop="prevBanner"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
          </svg>
        </button>

        <button
          v-if="displayBanners.length > 1"
          type="button"
          class="absolute right-2 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-xs focus:outline-hidden"
          title="Next banner"
          @click.stop="nextBanner"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>

      <!-- Modern Interactive Pill Indicators -->
      <div v-if="displayBanners.length > 1" class="flex items-center justify-center gap-1.5 mt-3">
        <button
          v-for="(_, idx) in displayBanners"
          :key="idx"
          type="button"
          class="h-1.5 rounded-full transition-all duration-300 focus:outline-hidden cursor-pointer"
          :class="idx === currentIndex ? 'w-6 bg-[#CB793A] dark:bg-[#E2A35A]' : 'w-1.5 bg-slate-300 dark:bg-slate-700 hover:bg-slate-400'"
          :title="`Go to slide ${idx + 1}`"
          @click="currentIndex = idx"
        ></button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { AnnouncementItem, BannerItem } from '../../types/dashboard.types';

const props = withDefaults(
  defineProps<{
    banners?: BannerItem[];
    announcements?: AnnouncementItem[];
    unreadCount?: number;
  }>(),
  {
    banners: () => [],
    announcements: () => [],
    unreadCount: 0,
  }
);

const emit = defineEmits<{
  (e: 'select-announcement', item: AnnouncementItem): void;
}>();

const router = useRouter();
const currentIndex = ref(0);
let autoplayTimer: any = null;

const displayBanners = computed<BannerItem[]>(() => {
  if (props.banners && props.banners.length > 0) {
    return props.banners;
  }
  if (props.announcements && props.announcements.length > 0) {
    return props.announcements.map((ann) => ({
      id: ann.id,
      type: (ann.category || 'COMPANY EVENT').toUpperCase(),
      title: ann.title,
      date: ann.published_at || 'Company Notice',
      badge: (ann.category || 'COMPANY EVENT').toUpperCase(),
      rawAnnouncement: ann,
    }));
  }
  return [];
});

const isHoliday = (type: string) => type?.toUpperCase() === 'HOLIDAY';
const isPayroll = (type: string) => type?.toUpperCase() === 'PAYROLL';
const isAdmin = (type: string) => type?.toUpperCase() === 'ADMIN';

const getBannerGradientClass = (type: string) => {
  const t = (type || '').toUpperCase();
  switch (t) {
    case 'HOLIDAY':
      // Vibrant Philippine Festive Orange / Warm Amber Glow
      return 'bg-gradient-to-br from-[#9A3412] via-[#C2410C] to-[#EA580C] text-white';
    case 'PAYROLL':
      // Deep Cyan / Electric Teal Glow
      return 'bg-gradient-to-br from-[#0E7490] via-[#0891B2] to-[#22D3EE] text-white';
    case 'ADMIN':
      // Royal Violet / Purple Glow
      return 'bg-gradient-to-br from-[#6D28D9] via-[#8B5CF6] to-[#A78BFA] text-white';
    case 'EVENT':
    case 'COMPANY EVENT':
    case 'ANNOUNCEMENT':
    case 'EMPLOYEE':
    default:
      // Golden Chestnut Warm Glow
      return 'bg-gradient-to-br from-[#8D4617] via-[#B96627] to-[#CB793A] text-white';
  }
};

const nextBanner = () => {
  if (displayBanners.value.length <= 1) return;
  currentIndex.value = (currentIndex.value + 1) % displayBanners.value.length;
};

const prevBanner = () => {
  if (displayBanners.value.length <= 1) return;
  currentIndex.value = (currentIndex.value - 1 + displayBanners.value.length) % displayBanners.value.length;
};

const startAutoplay = () => {
  stopAutoplay();
  if (displayBanners.value.length > 1) {
    autoplayTimer = setInterval(() => {
      nextBanner();
    }, 4000); // Smooth 4-second auto-slide cycle
  }
};

const stopAutoplay = () => {
  if (autoplayTimer) {
    clearInterval(autoplayTimer);
    autoplayTimer = null;
  }
};

const pauseAutoplay = () => {
  stopAutoplay();
};

const resumeAutoplay = () => {
  startAutoplay();
};

const handleBannerClick = (banner: BannerItem) => {
  if (banner.rawAnnouncement) {
    emit('select-announcement', banner.rawAnnouncement);
  } else if (banner.id && props.announcements) {
    const found = props.announcements.find((a) => a.id === banner.id);
    if (found) {
      emit('select-announcement', found);
      return;
    }
    router.push('/employee/announcement');
  } else {
    router.push('/employee/announcement');
  }
};

// Start or restart autoplay whenever banners change or arrive from API
watch(
  () => displayBanners.value.length,
  (len) => {
    if (currentIndex.value >= len) {
      currentIndex.value = 0;
    }
    if (len > 1) {
      startAutoplay();
    } else {
      stopAutoplay();
    }
  },
  { immediate: true }
);

onMounted(() => {
  if (displayBanners.value.length > 1) {
    startAutoplay();
  }
});

onUnmounted(() => {
  stopAutoplay();
});
</script>
