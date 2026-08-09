<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  announcements: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

defineEmits(['select-announcement']);

const activeFilter = ref('all');

const filters = computed(() => {
  const unreadCount = props.announcements.filter(a => !a.read).length;
  return [
    { id: 'all', label: 'All' },
    { id: 'unread', label: unreadCount > 0 ? `Unread (${unreadCount})` : 'Unread' },
    { id: 'pinned', label: 'Pinned' }
  ];
});

const filteredAnnouncements = computed(() => {
  let list = props.announcements;
  if (activeFilter.value === 'unread') list = list.filter(a => !a.read);
  else if (activeFilter.value === 'pinned') list = list.filter(a => a.pinned);
  return list.slice(0, 4);
});

const getImportanceClass = (importance) => {
  if (importance === 'Critical') return 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400';
  if (importance === 'High') return 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400';
  return 'bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400';
};

const stripHtml = (html) => {
  if (!html) return '';
  return html.replace(/<[^>]*>/g, '');
};
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Announcements</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Stay updated with company news</p>
        </div>

        <div class="flex items-center gap-1 overflow-x-auto pb-1 -mb-1">
          <button
            v-for="filter in filters"
            :key="filter.id"
            @click="activeFilter = filter.id"
            :class="[
              'px-3 py-1.5 text-xs font-medium rounded-full whitespace-nowrap transition-all duration-200',
              activeFilter === filter.id
                ? 'bg-teal-50 dark:bg-teal-900/50 text-teal-700 dark:text-teal-400'
                : 'bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'
            ]"
          >
            {{ filter.label }}
          </button>
        </div>
      </div>
    </div>

    <div class="p-5 md:p-6 flex-1 flex flex-col gap-4 overflow-y-auto max-h-[520px]">
      <div v-if="loading" class="space-y-4">
        <div v-for="i in 2" :key="i" class="animate-pulse p-4 rounded-xl border border-slate-100 dark:border-slate-800">
          <div class="flex gap-2 mb-3">
            <div class="h-4 w-16 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-4 w-12 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
          <div class="h-5 w-3/4 bg-slate-200 dark:bg-slate-700 rounded mb-2"></div>
          <div class="h-3.5 w-full bg-slate-200 dark:bg-slate-700 rounded"></div>
        </div>
      </div>

      <div v-else-if="filteredAnnouncements.length === 0" class="flex flex-col items-center justify-center py-12 text-center">
        <div class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center mb-3">
          <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">No announcements here</p>
        <p class="text-xs text-slate-400 mt-1">Check back later for company updates</p>
      </div>

      <article
        v-for="item in filteredAnnouncements"
        :key="item.id"
        class="relative p-4 rounded-xl border transition-all duration-200 flex flex-col cursor-pointer group hover:shadow-md"
        :class="[
          item.pinned
            ? 'border-teal-200 dark:border-teal-900/40 bg-teal-50/30 dark:bg-teal-950/10'
            : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/50 hover:border-teal-200 dark:hover:border-teal-800',
          !item.read ? 'ring-1 ring-teal-200/50 dark:ring-teal-800/50' : ''
        ]"
        @click="$emit('select-announcement', item)"
      >
        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
          <div class="flex items-center gap-1.5 flex-wrap">
            <svg v-if="item.pinned" class="w-3.5 h-3.5 text-teal-600 dark:text-teal-400 rotate-45" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001.707.707L10 15.414l4.293 4.293a1 1 0 001.707-.707v-6.586l.707-.707a1 1 0 00-1.414-1.414l-7 7z" />
            </svg>
            <span :class="['px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider', getImportanceClass(item.importance)]">
              {{ item.importance }}
            </span>
            <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[9px] font-semibold">
              {{ item.category }}
            </span>
          </div>
          <span class="text-[10px] text-slate-400 font-medium">{{ item.published_at }}</span>
        </div>

        <h4 class="text-sm font-semibold text-slate-900 dark:text-white leading-snug group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
          {{ item.title }}
        </h4>

        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 line-clamp-2 leading-relaxed">
          {{ item.summary || stripHtml(item.content) }}
        </p>

        <div class="flex items-center justify-between mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80">
          <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
              <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400 truncate max-w-[140px]">
              {{ item.author?.name || 'HR' }}
            </span>
          </div>
          <span class="text-xs font-medium text-teal-600 dark:text-teal-400 group-hover:underline flex items-center gap-0.5">
            Read more
            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </span>
        </div>

        <span
          v-if="!item.read"
          class="absolute top-4 right-4 w-2 h-2 rounded-full bg-teal-500 animate-pulse"
          title="Unread"
        />
      </article>
    </div>

    <div class="p-4 md:px-6 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
      <router-link
        to="/employee/announcement"
        class="w-full py-2 text-sm font-medium text-teal-600 hover:text-teal-700 dark:text-teal-400 transition-colors flex items-center justify-center gap-1"
      >
        View All Announcements
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>
  </div>
</template>
