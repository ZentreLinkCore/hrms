<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl flex flex-col h-full shadow-xs overflow-hidden">
    <!-- Card Header with Category Filter Pills (matching HR RecentActivity) -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2.5">
            <h3 class="text-base md:text-lg font-bold text-slate-900 dark:text-white tracking-tight">Company Broadcasts</h3>
            <span
              v-if="unreadCount > 0"
              class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 dark:bg-red-950/60 text-red-700 dark:text-red-300"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
              {{ unreadCount }} Unread
            </span>
          </div>
          <p class="text-xs md:text-sm text-slate-500 dark:text-slate-400 mt-0.5">Management circulars, policy broadcasts & memorandums</p>
        </div>

        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 -mb-1">
          <button
            v-for="filter in filters"
            :key="filter.id"
            type="button"
            @click="activeFilter = filter.id"
            :class="[
              'px-3 py-1.5 text-xs font-semibold rounded-lg whitespace-nowrap transition-all duration-200 cursor-pointer',
              activeFilter === filter.id
                ? 'bg-red-50 dark:bg-red-950/60 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800 shadow-2xs font-bold'
                : 'bg-slate-50 dark:bg-slate-900/60 text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 border border-transparent'
            ]"
          >
            {{ filter.label }}
          </button>
        </div>
      </div>
    </div>

    <!-- Broadcasts Stream -->
    <div class="flex-1 divide-y divide-slate-100 dark:divide-slate-700/60 overflow-y-auto max-h-[440px]">
      <!-- Loading Skeleton -->
      <div v-if="loading" class="p-6 space-y-4">
        <div v-for="i in 3" :key="i" class="animate-pulse flex items-start gap-3.5 py-2">
          <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-xl shrink-0"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3.5 w-48 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-3 w-full bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else-if="filteredAnnouncements.length === 0" class="py-10">
        <EmptyState
          title="No Broadcasts"
          description="There are no active company announcements matching this filter."
          icon="mdi mdi-bullhorn-outline"
        />
      </div>

      <!-- Broadcast Items -->
      <article
        v-else
        v-for="item in filteredAnnouncements"
        :key="item.id"
        class="p-4 md:px-6 hover:bg-slate-50/60 dark:hover:bg-slate-750 transition-colors group cursor-pointer relative"
        @click="$emit('selectAnnouncement', item)"
      >
        <div class="flex items-start gap-3.5">
          <!-- Avatar Icon Block -->
          <div class="relative shrink-0">
            <div
              :class="[
                'w-10 h-10 rounded-xl flex items-center justify-center text-xs font-bold font-mono shadow-2xs border',
                item.importance === 'Critical'
                  ? 'bg-gradient-to-br from-rose-100 to-red-100 dark:from-rose-950 dark:to-red-950 text-rose-800 dark:text-rose-200 border-rose-200/60 dark:border-rose-800/60'
                  : item.importance === 'High'
                  ? 'bg-gradient-to-br from-amber-100 to-yellow-100 dark:from-amber-950 dark:to-yellow-950 text-amber-800 dark:text-amber-200 border-amber-200/60 dark:border-amber-800/60'
                  : 'bg-gradient-to-br from-red-100 to-rose-100 dark:from-red-950 dark:to-rose-950 text-red-800 dark:text-red-200 border-red-200/60 dark:border-red-800/60'
              ]"
            >
              {{ getInitials(item.author?.name || 'HR') }}
            </div>

            <!-- Pin / Unread indicator badge -->
            <div
              v-if="item.pinned"
              class="absolute -top-1 -left-1 w-4 h-4 rounded-full bg-red-600 text-white flex items-center justify-center text-[9px] shadow-2xs ring-2 ring-white dark:ring-slate-800"
              title="Pinned Broadcast"
            >
              <i class="mdi mdi-pin text-[10px]"></i>
            </div>
            <div
              v-else-if="!item.read"
              class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-red-600 ring-2 ring-white dark:ring-slate-800 animate-pulse"
              title="Unread Broadcast"
            ></div>
          </div>

          <!-- Description & Details -->
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-2">
              <div class="min-w-0">
                <div class="flex items-center gap-1.5 flex-wrap">
                  <span :class="['px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider', getImportanceBadge(item.importance)]">
                    {{ item.importance }}
                  </span>
                  <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[9px] font-semibold border border-slate-200/60 dark:border-slate-700">
                    {{ item.category }}
                  </span>
                  <span class="text-xs font-normal text-slate-400 dark:text-slate-500">
                    &middot; {{ item.author?.name || 'Management' }}
                  </span>
                </div>

                <h4 class="text-xs md:text-sm font-bold text-slate-900 dark:text-white mt-1 group-hover:text-red-600 dark:group-hover:text-red-400 transition-colors leading-snug">
                  {{ item.title }}
                </h4>

                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 line-clamp-2 leading-relaxed">
                  {{ item.summary || stripHtml(item.content) }}
                </p>
              </div>

              <span class="shrink-0 text-[11px] font-mono text-slate-400 dark:text-slate-500 whitespace-nowrap mt-0.5">
                {{ item.published_at }}
              </span>
            </div>
          </div>
        </div>
      </article>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { Announcement } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    announcements?: Announcement[];
    loading?: boolean;
  }>(),
  {
    announcements: () => [],
    loading: false,
  }
);

defineEmits<{
  (e: 'selectAnnouncement', announcement: Announcement): void;
}>();

const activeFilter = ref<'all' | 'unread' | 'pinned'>('all');

const safeAnnouncements = computed(() =>
  Array.isArray(props.announcements) ? props.announcements : []
);

const unreadCount = computed(
  () => safeAnnouncements.value.filter((a) => !a.read).length
);

const filters = computed(() => [
  { id: 'all' as const, label: 'All Broadcasts' },
  { id: 'unread' as const, label: unreadCount.value > 0 ? `Unread (${unreadCount.value})` : 'Unread' },
  { id: 'pinned' as const, label: 'Pinned' },
]);

const filteredAnnouncements = computed(() => {
  let list = safeAnnouncements.value;
  if (activeFilter.value === 'unread') list = list.filter((a) => !a.read);
  else if (activeFilter.value === 'pinned') list = list.filter((a) => a.pinned);
  return list.slice(0, 6);
});

const getImportanceBadge = (importance: string) => {
  if (importance === 'Critical') return 'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/60';
  if (importance === 'High') return 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/60';
  return 'bg-red-50 dark:bg-red-950/60 text-red-700 dark:text-red-400 border border-red-200/60 dark:border-red-800/60';
};

const getInitials = (name: string) => {
  if (!name) return 'HR';
  const parts = name.split(' ').filter(Boolean);
  if (parts.length >= 2) return `${parts[0][0]}${parts[parts.length - 1][0]}`.toUpperCase();
  return name.slice(0, 2).toUpperCase();
};

const stripHtml = (html: string) => {
  if (!html) return '';
  return html.replace(/<[^>]*>/g, '');
};
</script>
