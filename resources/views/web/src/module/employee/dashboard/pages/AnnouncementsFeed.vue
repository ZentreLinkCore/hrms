<template>
  <div class="card bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col h-full overflow-hidden">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
      <div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Announcements</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Stay updated with latest company news</p>
      </div>
      <router-link 
        to="/employee/announcement" 
        class="inline-flex items-center gap-1 text-xs font-bold text-indigo-650 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors"
      >
        <span>View All</span>
        <i class="mdi mdi-arrow-right text-sm"></i>
      </router-link>
    </div>

    <!-- Feed Content -->
    <div class="p-5 md:p-6 flex-1 flex flex-col gap-4 overflow-y-auto max-h-[480px]">
      <div v-if="loading" class="space-y-4">
        <div v-for="i in 2" :key="i" class="animate-pulse p-4 rounded-xl border border-slate-100 dark:border-slate-750 flex flex-col gap-2">
          <div class="flex gap-2">
            <div class="h-4 w-16 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-4 w-12 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
          <div class="h-5 w-3/4 bg-slate-200 dark:bg-slate-700 rounded mt-1"></div>
          <div class="h-3.5 w-full bg-slate-200 dark:bg-slate-700 rounded mt-1"></div>
          <div class="h-3.5 w-5/6 bg-slate-200 dark:bg-slate-700 rounded"></div>
        </div>
      </div>

      <div v-else-if="announcements.length === 0" class="flex flex-col items-center justify-center py-12 text-center text-slate-400 dark:text-slate-500">
        <i class="mdi mdi-bullhorn-outline text-4xl mb-2"></i>
        <p class="text-sm font-semibold">No announcements posted</p>
      </div>

      <div v-else class="flex flex-col gap-4">
        <div 
          v-for="item in announcements.slice(0, 4)" 
          :key="item.id" 
          class="relative p-4 rounded-xl border transition-all duration-300 flex flex-col bg-slate-50/50 dark:bg-slate-900/10 hover:shadow-md cursor-pointer group"
          :class="[
            item.pinned 
              ? 'border-indigo-100 dark:border-indigo-900/40 bg-indigo-50/5 dark:bg-indigo-950/5' 
              : 'border-slate-100 dark:border-slate-750'
          ]"
          @click="$emit('select-announcement', item)"
        >
          <!-- Badge and Meta -->
          <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
            <div class="flex items-center gap-1.5">
              <!-- Pin Icon -->
              <i v-if="item.pinned" class="mdi mdi-pin text-indigo-600 dark:text-indigo-400 text-sm rotate-45" title="Pinned Announcement"></i>
              
              <!-- Importance Badge -->
              <span 
                :class="[
                  'px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider',
                  getImportanceClass(item.importance)
                ]"
              >
                {{ item.importance }}
              </span>
              
              <!-- Category Badge -->
              <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[9px] font-bold">
                {{ item.category }}
              </span>
            </div>

            <!-- Published Date -->
            <span class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold">
              {{ item.published_at }}
            </span>
          </div>

          <!-- Title -->
          <h4 class="text-xs font-black text-slate-900 dark:text-white leading-snug group-hover:text-indigo-650 dark:group-hover:text-indigo-400 transition-colors">
            {{ item.title }}
          </h4>

          <!-- Summary/Snippet -->
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 line-clamp-2 leading-relaxed">
            {{ item.summary || stripHtml(item.content) }}
          </p>

          <!-- Footer/Author info -->
          <div class="flex items-center justify-between mt-3.5 pt-2.5 border-t border-slate-100 dark:border-slate-750/50">
            <div class="flex items-center gap-1.5">
              <div class="w-5 h-5 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-400 flex items-center justify-center shrink-0">
                <i class="mdi mdi-account text-xs"></i>
              </div>
              <span class="text-[10px] font-semibold text-slate-600 dark:text-slate-350 truncate max-w-[120px]">
                {{ item.author?.name || 'HR' }}
              </span>
            </div>
            
            <span class="text-[10px] font-bold text-indigo-650 dark:text-indigo-400 group-hover:underline flex items-center gap-0.5">
              <span>Read Full</span>
              <i class="mdi mdi-chevron-right text-xs"></i>
            </span>
          </div>
          
          <!-- Unread indicator dot -->
          <span 
            v-if="!item.read" 
            class="absolute top-4 right-4 w-2 h-2 rounded-full bg-indigo-600 animate-pulse"
            title="Unread Announcement"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  announcements: {
    type: Array,
    default: () => []
  },
  loading: {
    type: Boolean,
    default: false
  }
});

defineEmits(['select-announcement']);

const getImportanceClass = (importance) => {
  if (importance === 'Critical') return 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-455';
  if (importance === 'High') return 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-455';
  return 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400';
};

const stripHtml = (html) => {
  if (!html) return '';
  return html.replace(/<[^>]*>/g, '');
};
</script>
