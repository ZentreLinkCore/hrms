<template>
  <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-4 md:p-5 shadow-sm">
    <div>
      <!-- Header -->
      <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-750">
        <div class="flex items-center gap-2.5">
          <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Announcements</h3>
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

      <!-- Announcement Items List -->
      <div class="space-y-2.5 mt-3.5">
        <div v-if="announcements.length === 0" class="py-6 text-center text-xs text-slate-400">
          No active announcements available.
        </div>

        <article
          v-for="item in announcements.slice(0, 2)"
          :key="item.id"
          class="p-3 rounded-xl border border-slate-200/70 dark:border-slate-700/70 bg-slate-50/50 dark:bg-slate-900/30 hover:border-[#CB793A]/50 dark:hover:border-[#E2A35A]/50 hover:bg-white dark:hover:bg-slate-750 hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200 cursor-pointer group"
          @click="$emit('select-announcement', item)"
        >
          <div class="flex items-center justify-between gap-2 mb-1">
            <span class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider bg-teal-100 dark:bg-teal-900/40 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-800/60">
              {{ item.category }}
            </span>
            <span class="text-[10px] text-slate-400 font-medium">{{ item.published_at }}</span>
          </div>

          <h4 class="text-xs font-extrabold text-slate-800 dark:text-slate-200 group-hover:text-[#CB793A] dark:group-hover:text-[#E2A35A] transition-colors line-clamp-1 leading-snug">
            {{ item.title }}
          </h4>

          <div class="flex items-center justify-between mt-2 pt-1.5 border-t border-slate-200/60 dark:border-slate-750 text-[10px] text-slate-400">
            <span class="truncate max-w-[160px]">By {{ item.author?.name || 'HR Management' }}</span>
            <span v-if="!item.read" class="inline-flex items-center gap-1 text-[9px] font-black text-rose-500">
              <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Unread
            </span>
            <span v-else class="text-[9px] text-slate-400 font-medium">Read</span>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { AnnouncementItem } from '../../types/dashboard.types';

defineProps<{
  announcements: AnnouncementItem[];
  unreadCount: number;
}>();

defineEmits<{
  (e: 'select-announcement', item: AnnouncementItem): void;
}>();
</script>
