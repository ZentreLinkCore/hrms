<template>
  <header class="flex-shrink-0 h-14 md:h-16 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 shadow-sm z-20 sticky top-0">
    <div class="flex items-center justify-between h-full px-3 lg:px-3">
      <!-- Left Section: Menu + Page Title -->
      <div class="flex items-center gap-3 min-w-0 flex-1">
        <!-- Mobile: Menu button + Logo -->
        <div class="lg:hidden flex items-center gap-3">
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

        <!-- Desktop: Minimize button + Page Title -->
        <div class="hidden lg:flex items-center gap-4 min-w-0 flex-1">
          <button 
            @click="emit('toggle-minimize')"
            class="flex-shrink-0 p-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-all"
            :aria-label="isMinimized ? 'Expand sidebar' : 'Minimize sidebar'"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>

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
import { ref } from 'vue'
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

const activeNav = ref('Dashboard');
</script>