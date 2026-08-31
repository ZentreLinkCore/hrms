<template>
  <div
    class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 bg-slate-50/40 dark:bg-slate-900/10 min-h-screen">

    <!-- 1. Global Header Banner -->
    <HeaderBanner
      portal="employee"
      :breadcrumbs="['Employee', 'Announcements']"
      title="Announcements & Holidays"
      description="Stay updated with company bulletins, policy updates, official memorandums, and Philippine national holidays."
      iconClass="mdi-bullhorn-outline"
    >
      <template #actions>
        <button
          v-if="unreadCount > 0"
          type="button"
          class="px-4.5 py-2.5 bg-white hover:bg-slate-50 active:bg-slate-100 text-module-employee-strong font-black rounded-xl text-xs transition-all flex items-center gap-2 shadow-md hover:shadow-lg cursor-pointer border-none active:scale-[0.98]"
          @click="markAllAsRead"
        >
          <i class="mdi mdi-email-open-outline text-base font-bold"></i>
          <span>Mark All as Read</span>
        </button>
      </template>
    </HeaderBanner>

    <!-- 2. Metrics Summary Dashboard -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
      <!-- Total Combined Records -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md cursor-pointer"
        :class="{ 'ring-2 ring-module-employee': selectedCategory === 'All' }"
        @click="selectedCategory = 'All'"
      >
        <div
          class="w-10 h-10 rounded-xl bg-module-employee/10 dark:bg-module-employee/20 text-module-employee-strong dark:text-module-employee-dark flex items-center justify-center shrink-0">
          <i class="mdi mdi-view-grid-plus text-xl font-bold"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ announcements.length + holidays.length }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">All Records</p>
        </div>
      </div>

      <!-- Bulletins Count -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-bulletin-board text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ announcements.length }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Company Bulletins</p>
        </div>
      </div>

      <!-- Upcoming Holidays Count -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md cursor-pointer"
        :class="{ 'ring-2 ring-amber-500': selectedCategory === 'Upcoming Holidays' }"
        @click="selectedCategory = 'Upcoming Holidays'"
      >
        <div
          class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-star text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ holidays.length }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Upcoming Holidays</p>
        </div>
      </div>

      <!-- Unread Updates -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md relative">
        <div
          class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-bell-badge-outline text-xl" :class="{ 'animate-swing': unreadCount > 0 }"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ unreadCount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Unread Updates</p>
        </div>
        <!-- Pulse ring for active unread notifications -->
        <span v-if="unreadCount > 0" class="absolute top-4 right-4 flex h-2 w-2">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span>
        </span>
      </div>
    </div>

    <!-- 3. Category Filter Tabs including All & Upcoming Holidays -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1.5 scrollbar-thin">
      <!-- Standard Announcement Categories (All, Company Policy, etc.) -->
      <button v-for="cat in categories" :key="cat" @click="selectedCategory = cat"
        class="relative px-4 py-2.5 text-xs font-black rounded-xl transition-all cursor-pointer whitespace-nowrap shrink-0 border border-transparent"
        :class="selectedCategory === cat
          ? 'bg-module-employee text-white shadow-sm'
          : 'bg-white dark:bg-slate-800 text-slate-650 dark:text-slate-400 border-slate-200/60 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-module-employee/30'">
        <span>{{ cat === 'All' ? 'All Records' : cat }}</span>
        <!-- Category unread count bubble -->
        <span v-if="getCategoryUnreadCount(cat) > 0"
          class="ml-1.5 px-1.5 py-0.5 rounded-full text-[9px] font-extrabold leading-none" :class="selectedCategory === cat
            ? 'bg-white text-module-employee-strong'
            : 'bg-module-employee text-white'">
          {{ getCategoryUnreadCount(cat) }}
        </span>
      </button>

      <!-- Dedicated UPCOMING HOLIDAYS Tab -->
      <button
        type="button"
        @click="selectedCategory = 'Upcoming Holidays'"
        class="relative px-4 py-2.5 text-xs font-black rounded-xl transition-all cursor-pointer whitespace-nowrap shrink-0 border flex items-center gap-1.5"
        :class="selectedCategory === 'Upcoming Holidays'
          ? 'bg-gradient-to-r from-[#9A3412] via-[#C2410C] to-[#EA580C] text-white shadow-sm border-transparent'
          : 'bg-white dark:bg-slate-800 text-slate-650 dark:text-slate-400 border-slate-200/60 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-amber-500/30'"
      >
        <i class="mdi mdi-calendar-star text-sm" :class="selectedCategory === 'Upcoming Holidays' ? 'text-white' : 'text-amber-500'"></i>
        <span>Upcoming Holidays</span>
        <span
          class="ml-1 px-1.5 py-0.5 rounded-full text-[9px] font-extrabold leading-none"
          :class="selectedCategory === 'Upcoming Holidays'
            ? 'bg-white text-amber-800'
            : 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/40'"
        >
          {{ holidays.length }}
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
              placeholder="Search all records & holidays..."
              class="w-full pl-9 pr-4 py-2.5 text-xs font-semibold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none focus:ring-2 focus:ring-module-employee/20 focus:border-module-employee transition-all text-slate-750 dark:text-slate-250 placeholder-slate-400"
            />
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
              <i class="mdi mdi-magnify text-base"></i>
            </div>
          </div>

          <!-- Sorting dropdown (For announcements) -->
          <div v-if="selectedCategory !== 'Upcoming Holidays'" class="relative w-full sm:max-w-xs">
            <select v-model="selectedSort"
              class="w-full pl-3 pr-8 py-2.5 text-xs font-bold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none appearance-none cursor-pointer text-slate-700 dark:text-slate-350 focus:border-module-employee focus:ring-2 focus:ring-module-employee/20">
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
          <button v-if="searchQuery || selectedCategory !== 'All'" @click="searchQuery = ''; selectedCategory = 'All';"
            class="px-3.5 py-2.5 text-xs font-black text-module-employee-strong dark:text-module-employee-dark hover:bg-module-employee/10 rounded-xl transition-all flex items-center gap-1.5 cursor-pointer border-none bg-transparent">
            <i class="mdi mdi-filter-remove-outline text-sm"></i>
            <span>Clear Filters</span>
          </button>
        </div>

        <!-- View mode switcher -->
        <div class="flex items-center gap-3 self-end md:self-auto">
          <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500">
            Showing {{ combinedFeed.length }} record(s)
          </span>
          <button @click="toggleViewMode"
            class="w-9 h-9 flex items-center justify-center bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-550 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-module-employee/30 transition-colors cursor-pointer"
            :title="viewMode === 'grid' ? 'Switch to List View' : 'Switch to Grid View'">
            <i class="mdi text-lg font-bold"
              :class="viewMode === 'grid' ? 'mdi-format-list-bulleted' : 'mdi-view-grid-outline'"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- 5. Unified Feed Layout (Displays All Announcements + Holidays when 'All' is selected) -->
    <div class="relative flex-1 flex flex-col min-h-[350px]">

      <!-- Loading State Overlay -->
      <LoadingState :isVisible="isLoading" message="Retrieving bulletins and official holidays..." :absolute="true" />

      <!-- Empty State -->
      <div v-if="!isLoading && combinedFeed.length === 0"
        class="flex-1 flex flex-col items-center justify-center py-16 px-6 text-center bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl">
        <div
          class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-900/50 text-slate-400 dark:text-slate-600 flex items-center justify-center mb-4 border border-slate-150/80 dark:border-slate-800">
          <i class="mdi mdi-bullhorn-variant-outline text-3xl"></i>
        </div>
        <h4 class="text-sm font-extrabold text-slate-800 dark:text-slate-200">No records found</h4>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 max-w-sm">
          We couldn't find any announcements or holidays matching your current filters or search criteria.
        </p>
        <div class="mt-4.5 flex gap-3">
          <button v-if="searchQuery || selectedCategory !== 'All'" @click="searchQuery = ''; selectedCategory = 'All';"
            class="px-4 py-2 bg-slate-100 hover:bg-slate-250 dark:bg-slate-700 dark:hover:bg-slate-655 text-slate-700 dark:text-slate-300 font-bold text-xs rounded-xl transition-all cursor-pointer border-none">
            Clear Filters
          </button>
        </div>
      </div>

      <!-- Grid View Mode (Unified Feed) -->
      <div v-else-if="!isLoading && viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <template v-for="(item, idx) in combinedFeed" :key="item.isHoliday ? 'hol-' + (item.id || idx) : 'ann-' + item.id">
          <!-- Holiday Card in Grid -->
          <div
            v-if="item.isHoliday"
            class="group relative flex flex-col justify-between p-5 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 hover:border-amber-500/40 dark:hover:border-amber-500/40 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 overflow-hidden cursor-default"
          >
            <!-- Top Accent Glow -->
            <div
              class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r"
              :class="item.is_special || (item.type && item.type.includes('Special'))
                ? 'from-amber-500 to-orange-500'
                : 'from-rose-500 to-red-500'"
            ></div>

            <div>
              <div class="flex items-start justify-between gap-3 mb-3.5">
                <!-- Large Calendar Box -->
                <div
                  class="w-13 h-13 rounded-2xl flex flex-col items-center justify-center shrink-0 shadow-sm transition-transform duration-200 group-hover:scale-105"
                  :class="idx === 0 && selectedCategory === 'Upcoming Holidays'
                    ? 'bg-gradient-to-br from-[#9A3412] to-[#EA580C] text-white shadow-orange-500/20'
                    : 'bg-amber-50 dark:bg-amber-950/40 border border-amber-200/80 dark:border-amber-800/50 text-amber-800 dark:text-amber-300'"
                >
                  <span class="text-[9px] font-extrabold uppercase tracking-wider leading-none opacity-85">
                    {{ item.month || (item.formatted_date ? item.formatted_date.split(' ')[0] : 'HOL') }}
                  </span>
                  <span class="text-lg font-black font-mono leading-none mt-1">
                    {{ item.day || (item.formatted_date ? item.formatted_date.split(' ')[1]?.replace(',', '') : '—') }}
                  </span>
                </div>

                <!-- Status Tags & Days Away -->
                <div class="flex flex-col items-end gap-1.5">
                  <span
                    class="px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider border"
                    :class="item.is_special || (item.type && item.type.includes('Special'))
                      ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/60'
                      : 'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/60'"
                  >
                    {{ item.type || (item.is_special ? 'Special Non-Working' : 'Regular Holiday') }}
                  </span>

                  <!-- Countdown Tag -->
                  <span
                    v-if="item.days_away !== undefined"
                    class="text-[10.5px] font-bold"
                    :class="item.days_away === 0
                      ? 'text-emerald-600 dark:text-emerald-400 font-extrabold'
                      : item.days_away <= 7
                      ? 'text-amber-600 dark:text-amber-400 font-extrabold'
                      : 'text-slate-400 dark:text-slate-500'"
                  >
                    {{ item.days_away === 0 ? 'Today' : item.days_away === 1 ? 'Tomorrow' : (item.days_away > 0 ? `In ${item.days_away} days` : `${item.days_away} days ago`) }}
                  </span>
                </div>
              </div>

              <!-- Holiday Title -->
              <h3 class="text-xs font-black text-slate-900 dark:text-white leading-snug group-hover:text-amber-600 dark:group-hover:text-amber-400 transition-colors">
                {{ item.name || item.title }}
              </h3>

              <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 font-medium flex items-center gap-1.5">
                <i class="mdi mdi-calendar-clock text-xs text-slate-400"></i>
                <span>{{ item.formatted_date || item.date }}</span>
              </p>
            </div>

            <!-- Bottom Badge -->
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
              <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-500">
                Philippine Official Holiday
              </span>
              <span class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                Holiday Notice
              </span>
            </div>
          </div>

          <!-- Announcement Card in Grid -->
          <AnnouncementCard
            v-else
            :announcement="item"
            viewMode="grid"
            @click="openDetails(item)"
          />
        </template>
      </div>

      <!-- List View Mode (Unified Feed) -->
      <div v-else-if="!isLoading && viewMode === 'list'"
        class="flex flex-col bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl overflow-hidden divide-y divide-slate-150/80 dark:divide-slate-700/80 shadow-sm">
        <template v-for="(item, idx) in combinedFeed" :key="item.isHoliday ? 'hol-' + (item.id || idx) : 'ann-' + item.id">
          <!-- Holiday Row in List View -->
          <div
            v-if="item.isHoliday"
            class="flex items-center justify-between p-4 hover:bg-amber-50/40 dark:hover:bg-amber-950/20 transition-colors gap-4"
          >
            <div class="flex items-center gap-3.5 min-w-0">
              <!-- Calendar badge -->
              <div
                class="w-10 h-10 rounded-xl flex flex-col items-center justify-center shrink-0 shadow-xs bg-gradient-to-br from-amber-500 to-orange-500 text-white"
              >
                <span class="text-[8.5px] font-bold uppercase leading-none opacity-85">
                  {{ item.month || (item.formatted_date ? item.formatted_date.split(' ')[0] : 'HOL') }}
                </span>
                <span class="text-xs font-black font-mono leading-none mt-0.5">
                  {{ item.day || (item.formatted_date ? item.formatted_date.split(' ')[1]?.replace(',', '') : '—') }}
                </span>
              </div>

              <div class="min-w-0">
                <div class="flex items-center gap-2 mb-0.5">
                  <span class="px-1.5 py-0.2 rounded text-[8px] font-extrabold uppercase bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300">
                    Official Holiday
                  </span>
                  <span class="text-[9px] font-semibold text-slate-400 dark:text-slate-500">
                    {{ item.formatted_date || item.date }}
                  </span>
                </div>
                <h4 class="text-xs font-black text-slate-900 dark:text-white truncate">
                  {{ item.name || item.title }}
                </h4>
              </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
              <span
                class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase border"
                :class="item.is_special || (item.type && item.type.includes('Special'))
                  ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/60'
                  : 'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/60'"
              >
                {{ item.type || (item.is_special ? 'Special Holiday' : 'Regular Holiday') }}
              </span>

              <span
                v-if="item.days_away !== undefined"
                class="text-[11px] font-bold min-w-[65px] text-right"
                :class="item.days_away === 0 ? 'text-emerald-600 font-extrabold' : 'text-slate-500'"
              >
                {{ item.days_away === 0 ? 'Today' : (item.days_away > 0 ? `In ${item.days_away}d` : `${item.days_away}d`) }}
              </span>
            </div>
          </div>

          <!-- Announcement Row in List View -->
          <AnnouncementCard
            v-else
            :announcement="item"
            viewMode="list"
            @click="openDetails(item)"
          />
        </template>
      </div>

    </div>

    <!-- 6. Announcement Details Modal -->
    <AnnouncementDetailsModal v-model:show="isModalOpen" :announcement="selectedAnnouncement" />

  </div>
</template>

<script setup>
import { computed } from "vue";
import { useAnnouncement } from "../composables/useAnnouncement";
import AnnouncementCard from "../components/AnnouncementCard.vue";
import AnnouncementDetailsModal from "../components/AnnouncementDetailsModal.vue";

// Global Reusable components
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import LoadingState from "@/src/components/LoadingState.vue";

const {
  announcements,
  holidays,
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
  filteredHolidays,
  toggleViewMode,
  markAllAsRead,
  openDetails,
  getCategoryUnreadCount
} = useAnnouncement();

// Unified combined feed — displays ALL announcements and upcoming holidays when 'All' is active
const combinedFeed = computed(() => {
  if (selectedCategory.value === 'Upcoming Holidays') {
    return filteredHolidays.value.map(h => ({ ...h, isHoliday: true }));
  }

  if (selectedCategory.value !== 'All') {
    return filteredAnnouncements.value.map(a => ({ ...a, isHoliday: false }));
  }

  // 'All' is active: Combine all announcements and holidays together!
  return [
    ...filteredAnnouncements.value.map(a => ({ ...a, isHoliday: false })),
    ...filteredHolidays.value.map(h => ({ ...h, isHoliday: true })),
  ];
});
</script>

<style scoped>
@keyframes swing {

  0%,
  100% {
    transform: rotate(0deg);
  }

  20% {
    transform: rotate(15deg);
  }

  40% {
    transform: rotate(-10deg);
  }

  60% {
    transform: rotate(5deg);
  }

  80% {
    transform: rotate(-5deg);
  }
}

.animate-swing {
  animation: swing 1s ease-in-out infinite;
  transform-origin: top center;
}
</style>