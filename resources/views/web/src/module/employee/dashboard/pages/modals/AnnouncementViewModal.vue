<template>
  <Modal :show="show" dialog-class="max-w-2xl" @update:show="$emit('close', $event)">
    <div v-if="announcement">
      <!-- Modal Header -->
      <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-teal-100 dark:bg-teal-900/40 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-800">
            {{ announcement.category || 'Announcement' }}
          </span>
          <span class="text-xs text-slate-400 font-medium">Published {{ announcement.published_at }}</span>
        </div>
        <button
          type="button"
          class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
          @click="$emit('close')"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 space-y-5 max-h-[70vh] overflow-y-auto">
        <div>
          <h3 class="text-xl font-extrabold text-slate-900 dark:text-white leading-snug">
            {{ announcement.title }}
          </h3>
          <div class="flex items-center gap-2 mt-2 text-xs text-slate-500 dark:text-slate-400">
            <div class="w-7 h-7 rounded-full bg-[#CB793A]/20 text-[#CB793A] dark:text-[#E2A35A] flex items-center justify-center font-bold">
              {{ announcement.author?.name?.charAt(0) || 'H' }}
            </div>
            <div>
              <span class="font-bold text-slate-800 dark:text-slate-200">{{ announcement.author?.name || 'HR Management' }}</span>
              <span class="mx-1.5 text-slate-300">&bull;</span>
              <span class="text-slate-400">{{ announcement.author?.role || 'Human Resources' }}</span>
            </div>
          </div>
        </div>

        <div
          class="prose prose-slate dark:prose-invert max-w-none text-xs leading-relaxed text-slate-700 dark:text-slate-300 border-t border-b border-slate-100 dark:border-slate-800 py-4 my-2"
          v-html="announcement.content"
        />

        <!-- Attachments Section -->
        <div v-if="announcement.attachments && announcement.attachments.length > 0" class="space-y-2">
          <h5 class="text-xs font-bold uppercase tracking-wider text-slate-400">Attachments</h5>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <a
              v-for="(file, idx) in announcement.attachments"
              :key="idx"
              :href="file.url"
              download
              class="flex items-center justify-between p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/40 hover:border-[#CB793A]/50 dark:hover:border-[#E2A35A]/50 transition-colors group text-xs font-semibold"
            >
              <div class="flex items-center gap-2 truncate">
                <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <span class="truncate text-slate-700 dark:text-slate-300 group-hover:text-[#CB793A] dark:group-hover:text-[#E2A35A]">{{ file.name }}</span>
              </div>
              <span class="text-[10px] text-slate-400 ml-2 shrink-0">{{ file.size }}</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex items-center justify-end px-6 py-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
        <button
          type="button"
          class="px-4 py-2 text-xs font-bold rounded-xl bg-slate-800 text-white dark:bg-slate-700 hover:bg-slate-900 dark:hover:bg-slate-600 transition-colors"
          @click="$emit('close')"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import { AnnouncementItem } from '../../types/dashboard.types';

defineProps<{
  show: boolean;
  announcement: AnnouncementItem | null;
}>();

defineEmits<{
  (e: 'close', val?: boolean): void;
}>();
</script>
