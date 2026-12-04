<template>
  <header v-if="!hideForMobileMessages" class="shrink-0 h-14 md:h-16 backdrop-blur-md border-b shadow-xs z-40 sticky top-0 transition-all duration-300" style="background-color: var(--color-slate-800); border-color: var(--color-slate-700);">
    <!-- Messages View Navbar Mode -->
    <div v-if="isMessagesRoute" class="relative flex items-center justify-between h-full px-3 lg:px-4">
      <!-- Left: ZentreLink Core HRMS Brand (Same as Mobapp Header) -->
      <div class="flex items-center gap-3 shrink-0 z-10">
        <router-link to="/employee/dashboard" class="flex items-center gap-2.5 group select-none">
          <img
            src="/public/zentre-link.png"
            alt="ZentreLink Core"
            class="w-7 h-7 md:w-8 md:h-8 object-contain shrink-0 group-hover:scale-105 transition-transform"
          />
          <div class="flex flex-col">
            <div class="flex items-center gap-1.5 leading-none">
              <span class="text-xs md:text-sm font-extrabold text-white tracking-tight">
                ZentreLink <span class="font-bold text-sky-400">Core</span>
              </span>
              <span class="text-[8.5px] font-bold tracking-wider px-1 py-0.5 rounded bg-sky-500/15 text-sky-300 border border-sky-400/30 uppercase">
                HRMS
              </span>
            </div>
            <span class="text-[8px] md:text-[9px] font-semibold tracking-widest uppercase text-slate-400 mt-0.5">
              Enterprise Ecosystem
            </span>
          </div>
        </router-link>

        <div class="hidden xl:flex items-center gap-2 pl-3 border-l border-slate-700 text-slate-200">
          <div class="w-2 h-2 rounded-full bg-teal-400 animate-pulse"></div>
          <span class="text-xs font-semibold tracking-wide text-slate-300">Messages</span>
        </div>
      </div>

      <!-- Center: Global Search Bar (Dead Center in Navbar) -->
      <div class="absolute left-1/2 -translate-x-1/2 w-full max-w-sm sm:max-w-md md:max-w-lg lg:max-w-xl xl:max-w-2xl px-3 pointer-events-none z-20 flex justify-center">
        <div class="w-full pointer-events-auto">
          <MessagesGlobalSearchBar />
        </div>
      </div>

      <!-- Right: Realigned Portal Switcher, Theme Switcher, and User Profile -->
      <div class="shrink-0 z-10 flex items-center">
        <header-bar-componets
          :isDark="isDark"
          :isMessagesMode="true"
          @toggle-dark="emit('toggle-dark')"
        />
      </div>
    </div>

    <!-- Standard Dashboard Navbar Mode -->
    <div v-else class="flex items-center justify-between h-full px-3 lg:px-3">
      <!-- Left Section: Menu + Page Title -->
      <div class="flex items-center gap-3 min-w-0 flex-1">
        <!-- Mobile: Menu button + Logo -->
        <div v-if="!route.meta?.hideSidebar" class="lg:hidden flex items-center gap-3">
          <button
            @click="emit('toggle-sidebar')"
            class="p-2 text-slate-300 hover:text-white hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer"
            aria-label="Toggle sidebar"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
        <div v-else class="lg:hidden text-teal-400 p-2 shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
        </div>

        <!-- Desktop: Minimize button + Page Title -->
        <div class="hidden lg:flex items-center gap-4 min-w-0 flex-1">
          <button 
            v-if="!route.meta?.hideSidebar"
            @click="emit('toggle-minimize')"
            class="shrink-0 p-2 text-slate-300 hover:text-white hover:bg-slate-700/60 rounded-lg transition-all cursor-pointer"
            :aria-label="isMinimized ? 'Expand sidebar' : 'Minimize sidebar'"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <div v-else class="text-teal-400 p-2 shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
          </div>

          <!-- Page Title -->
          <h1 class="text-lg lg:text-xl font-bold text-white tracking-tight truncate">
            {{ activeNav }}
          </h1>
        </div>

        <!-- Mobile: Page Title -->
        <h1 class="lg:hidden text-base font-semibold text-white truncate">
          {{ activeNav }}
        </h1>
      </div>
      <header-bar-componets :isDark="isDark" :isMessagesMode="false" @toggle-dark="emit('toggle-dark')" />
    </div>
  </header>
</template>

<script setup>
import { computed, ref, watch, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import HeaderBarComponets from '../components/custom/Navbar/HeaderBarComponets.vue';
import MessagesGlobalSearchBar from '../module/employee/messages/components/search/MessagesGlobalSearchBar.vue';

defineProps({
  isDark: {
    type: Boolean,
    default: false
  },
  isMinimized: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['toggle-sidebar', 'toggle-minimize', 'toggle-dark'])

const route = useRoute();

const isMessagesRoute = computed(() => {
  return route.name === 'messages' || (route.path && route.path.startsWith('/messages'));
});

// Below lg, Messages is its own full-screen app: the chat carries its own header and the list
// carries the portal and theme switchers, so this navbar would only stack a second one on top.
const viewportWidth = ref(typeof window !== 'undefined' ? window.innerWidth : 1280);
const onViewportResize = () => {
  viewportWidth.value = window.innerWidth;
};
onMounted(() => window.addEventListener('resize', onViewportResize));
onUnmounted(() => window.removeEventListener('resize', onViewportResize));

const hideForMobileMessages = computed(() => isMessagesRoute.value && viewportWidth.value < 1024);

const activeNav = computed(() => route.meta?.title || 'Dashboard');
</script>