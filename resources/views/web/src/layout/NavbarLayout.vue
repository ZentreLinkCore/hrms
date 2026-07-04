<template>
  <header class="shrink-0 h-14 md:h-16 bg-white/90 dark:bg-slate-800/90 backdrop-blur-md border-b border-slate-200 dark:border-slate-700 shadow-xs z-20 sticky top-0 transition-all duration-300">
    <div class="flex items-center justify-between h-full px-3 lg:px-3">
      <!-- Left Section: Menu + Page Title -->
      <div class="flex items-center gap-3 min-w-0 flex-1">
        <!-- Mobile: Menu button + Logo -->
        <div v-if="!route.meta?.hideSidebar" class="lg:hidden flex items-center gap-3">
          <button
            @click="emit('toggle-sidebar')"
            class="p-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors"
            aria-label="Toggle sidebar"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
        <div v-else class="lg:hidden text-teal-600 dark:text-teal-400 p-2 shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
        </div>

        <!-- Desktop: Minimize button + Page Title -->
        <div class="hidden lg:flex items-center gap-4 min-w-0 flex-1">
          <button 
            v-if="!route.meta?.hideSidebar"
            @click="emit('toggle-minimize')"
            class="shrink-0 p-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-all"
            :aria-label="isMinimized ? 'Expand sidebar' : 'Minimize sidebar'"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <div v-else class="text-teal-600 dark:text-teal-400 p-2 shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
          </div>

          <!-- Page Title -->
          <h1 class="text-lg lg:text-xl font-bold text-slate-900 dark:text-white tracking-tight truncate">
            {{ activeNav }}
          </h1>
        </div>

        <!-- Mobile: Page Title -->
        <h1 class="lg:hidden text-base font-semibold text-slate-900 dark:text-white truncate">
          {{ activeNav }}
        </h1>
      </div>
      <header-bar-componets :isDark="isDark" @toggle-dark="emit('toggle-dark')" />
    </div>
  </header>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import HeaderBarComponets from '../components/custom/Navbar/HeaderBarComponets.vue';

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
const activeNav = computed(() => route.meta?.title || 'Dashboard');
</script>