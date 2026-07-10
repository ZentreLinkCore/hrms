<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/40 dark:bg-slate-900/10 min-h-screen">
    
    <!-- 1. Breadcrumbs & Hero Banner -->
    <header class="space-y-6">
      <nav aria-label="Breadcrumb" class="select-none">
        <ol class="flex items-center gap-2 text-sm">
          <li>
            <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-indigo-650 dark:hover:text-indigo-400 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </a>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Employee</span>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Announcements</span>
          </li>
        </ol>
      </nav>

      <div class="relative overflow-hidden rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-gradient-to-r from-indigo-700 via-indigo-850 to-slate-900 p-6 md:p-8 shadow-sm">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.06%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
        
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center shrink-0 border border-white/10">
              <i class="mdi mdi-bullhorn-outline text-3xl text-white"></i>
            </div>
            <div>
              <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Announcements</h1>
              <p class="mt-1 text-sm text-indigo-100/90 max-w-2xl leading-relaxed">
                Stay updated with the latest company news, policy guidelines, wellness bulletins, and scheduled IT maintenance alerts.
              </p>
            </div>
          </div>
          
          <div v-if="unreadCount > 0" class="shrink-0 flex items-center">
            <button 
              type="button" 
              class="px-4.5 py-2.5 bg-white hover:bg-slate-50 active:bg-slate-100 text-indigo-900 font-extrabold rounded-xl text-xs transition-all flex items-center gap-2 shadow-md hover:shadow-lg cursor-pointer border-none"
              @click="markAllAsRead"
            >
              <i class="mdi mdi-email-open-outline text-base font-bold"></i>
              <span>Mark All as Read</span>
            </button>
          </div>
        </div>
      </div>
    </header>

    <!-- 2. Metrics Summary Dashboard -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <!-- Total Bulletins -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-650 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-bulletin-board text-xl font-bold"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ announcements.length }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Bulletins</p>
        </div>
      </div>

      <!-- Pinned Bulletins -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-pin text-xl rotate-45"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ pinnedCount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Pinned Updates</p>
        </div>
      </div>

      <!-- Unread Updates -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md relative">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-455 flex items-center justify-center shrink-0">
          <i class="mdi mdi-bell-badge-outline text-xl" :class="{ 'animate-swing': unreadCount > 0 }"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ unreadCount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Unread Updates</p>
        </div>
        <!-- Pulse ring for active unread notifications -->
        <span 
          v-if="unreadCount > 0" 
          class="absolute top-4 right-4 flex h-2 w-2"
        >
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span>
        </span>
      </div>
    </div>

    <!-- 3. Category Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1.5 scrollbar-thin select-none">
      <button 
        v-for="cat in categories" 
        :key="cat"
        @click="selectedCategory = cat"
        class="relative px-4 py-2.5 text-xs font-black rounded-xl transition-all cursor-pointer whitespace-nowrap shrink-0 border border-transparent"
        :class="selectedCategory === cat 
          ? 'bg-indigo-650 text-white shadow-sm' 
          : 'bg-white dark:bg-slate-800 text-slate-650 dark:text-slate-400 border-slate-200/60 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-750'"
      >
        <span>{{ cat }}</span>
        <!-- Category unread count bubble -->
        <span 
          v-if="getCategoryUnreadCount(cat) > 0"
          class="ml-1.5 px-1.5 py-0.5 rounded-full text-[9px] font-extrabold leading-none"
          :class="selectedCategory === cat 
            ? 'bg-white text-indigo-700' 
            : 'bg-indigo-600 text-white'"
        >
          {{ getCategoryUnreadCount(cat) }}
        </span>
      </button>
    </div>

    <!-- 4. Integrated Control Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Search and sorting -->
        <div class="flex flex-wrap items-center gap-3 flex-1">
          <!-- Search field -->
          <div class="relative w-full sm:max-w-xs">
            <input 
              type="text" 
              v-model="searchQuery" 
              placeholder="Search announcements..."
              class="w-full pl-9 pr-4 py-2.5 text-xs font-semibold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500/10 focus:border-indigo-650 transition-all text-slate-750 dark:text-slate-250 placeholder-slate-400"
            />
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
              <i class="mdi mdi-magnify text-base"></i>
            </div>
          </div>

          <!-- Sorting dropdown -->
          <div class="relative w-full sm:max-w-xs">
            <select 
              v-model="selectedSort"
              class="w-full pl-3 pr-8 py-2.5 text-xs font-bold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none appearance-none cursor-pointer text-slate-700 dark:text-slate-350"
            >
              <option value="newest">Newest First</option>
              <option value="oldest">Oldest First</option>
              <option value="importance">Most Important</option>
              <option value="unread">Unread First</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-slate-400">
              <i class="mdi mdi-chevron-down text-base"></i>
            </div>
          </div>

          <!-- Reset Filter Button -->
          <button 
            v-if="searchQuery || selectedCategory !== 'All'"
            @click="searchQuery = ''; selectedCategory = 'All';"
            class="px-3.5 py-2.5 text-xs font-black text-indigo-650 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/20 rounded-xl transition-all flex items-center gap-1.5 cursor-pointer border-none bg-transparent"
          >
            <i class="mdi mdi-filter-remove-outline text-sm"></i>
            <span>Clear Filters</span>
          </button>
        </div>

        <!-- View mode switcher -->
        <div class="flex items-center gap-3 self-end md:self-auto">
          <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500">
            Showing {{ filteredAnnouncements.length }} update(s)
          </span>
          <button 
            @click="toggleViewMode"
            class="w-9 h-9 flex items-center justify-center bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-550 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-750 transition-colors cursor-pointer"
            :title="viewMode === 'grid' ? 'Switch to List View' : 'Switch to Grid View'"
          >
            <i class="mdi text-lg font-bold" :class="viewMode === 'grid' ? 'mdi-format-list-bulleted' : 'mdi-view-grid-outline'"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- 5. Content Layout Grid/List -->
    <div class="relative flex-1 flex flex-col min-h-[350px]">
      
      <!-- Loading State Overlay -->
      <LoadingState :isVisible="isLoading" message="Retrieving announcements bulletin..." :absolute="true" />

      <!-- Empty State -->
      <div v-if="!isLoading && filteredAnnouncements.length === 0" class="flex-1 flex flex-col items-center justify-center py-16 px-6 text-center bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl">
        <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-900/50 text-slate-400 dark:text-slate-600 flex items-center justify-center mb-4 border border-slate-150/80 dark:border-slate-800">
          <i class="mdi mdi-bullhorn-variant-outline text-3xl"></i>
        </div>
        <h4 class="text-sm font-extrabold text-slate-800 dark:text-slate-200">No announcements found</h4>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 max-w-sm">
          We couldn't find any announcements matching your current filters or search criteria.
        </p>
        <div class="mt-4.5 flex gap-3">
          <button 
            v-if="searchQuery || selectedCategory !== 'All'"
            @click="searchQuery = ''; selectedCategory = 'All';"
            class="px-4 py-2 bg-slate-100 hover:bg-slate-250 dark:bg-slate-700 dark:hover:bg-slate-655 text-slate-700 dark:text-slate-300 font-bold text-xs rounded-xl transition-all cursor-pointer border-none"
          >
            Clear Filters
          </button>
        </div>
      </div>

      <!-- Grid View mode -->
      <div 
        v-else-if="!isLoading && viewMode === 'grid'" 
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
      >
        <AnnouncementCard 
          v-for="item in filteredAnnouncements" 
          :key="item.id" 
          :announcement="item" 
          viewMode="grid"
          @click="openDetails(item)"
        />
      </div>

      <!-- List View mode -->
      <div 
        v-else-if="!isLoading && viewMode === 'list'" 
        class="flex flex-col bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl overflow-hidden divide-y divide-slate-150/80 dark:divide-slate-700/80"
      >
        <AnnouncementCard 
          v-for="item in filteredAnnouncements" 
          :key="item.id" 
          :announcement="item" 
          viewMode="list"
          @click="openDetails(item)"
        />
      </div>

    </div>

    <!-- 6. Announcement Details Modal -->
    <AnnouncementDetailsModal 
      v-model:show="isModalOpen" 
      :announcement="selectedAnnouncement"
    />

  </div>
</template>

<script setup>
import { useAnnouncement } from "../composables/useAnnouncement";
import AnnouncementCard from "../components/AnnouncementCard.vue";
import AnnouncementDetailsModal from "../components/AnnouncementDetailsModal.vue";

// Global Reusable components
import LoadingState from "@/src/components/LoadingState.vue";

const {
  announcements,
  isLoading,
  searchQuery,
  selectedCategory,
  selectedSort,
  viewMode,
  isModalOpen,
  selectedAnnouncement,
  categories,
  unreadCount,
  pinnedCount,
  filteredAnnouncements,
  toggleViewMode,
  markAllAsRead,
  openDetails,
  getCategoryUnreadCount
} = useAnnouncement();
</script>

<style scoped>
@keyframes swing {
  0%, 100% { transform: rotate(0deg); }
  20% { transform: rotate(15deg); }
  40% { transform: rotate(-10deg); }
  60% { transform: rotate(5deg); }
  80% { transform: rotate(-5deg); }
}

.animate-swing {
  animation: swing 1s ease-in-out infinite;
  transform-origin: top center;
}
</style>