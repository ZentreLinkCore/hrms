<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  applications: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

defineEmits(['view-details']);

const activeFilter = ref('all');

const filters = [
  { id: 'all', label: 'All' },
  { id: 'pending', label: 'Pending' },
  { id: 'approved', label: 'Approved' },
  { id: 'declined', label: 'Declined' }
];

const filteredApplications = computed(() => {
  let list = props.applications;
  if (activeFilter.value === 'pending') list = list.filter(a => a.status === 0);
  else if (activeFilter.value === 'approved') list = list.filter(a => a.status === 1);
  else if (activeFilter.value === 'declined') list = list.filter(a => a.status === 2);
  return list.slice(0, 5);
});

const getAppIcon = (type) => {
  const icons = {
    cs: 'mdi-swap-horizontal',
    ot: 'mdi-clock-fast',
    obt: 'mdi-briefcase-outline',
    leave: 'mdi-calendar-check',
    aa: 'mdi-clock-alert-outline'
  };
  return icons[type] || 'mdi-file-document-outline';
};

const getIconBg = (type) => {
  const backgrounds = {
    cs: 'bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400',
    ot: 'bg-teal-100 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400',
    obt: 'bg-purple-100 dark:bg-purple-900/50 text-purple-600 dark:text-purple-400',
    leave: 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400',
    aa: 'bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400'
  };
  return backgrounds[type] || 'bg-slate-100 dark:bg-slate-800 text-slate-600';
};

const getStatusText = (status) => {
  const statuses = { 0: 'Pending', 1: 'Approved', 2: 'Declined', 3: 'Cancelled' };
  return statuses[status] || 'Unknown';
};

const getStatusClass = (status) => {
  if (status === 0) return 'bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400';
  if (status === 1) return 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400';
  if (status === 2) return 'bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-400';
  return 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400';
};

const getStatusDotClass = (status) => {
  if (status === 0) return 'bg-amber-500';
  if (status === 1) return 'bg-emerald-500';
  if (status === 2) return 'bg-rose-500';
  return 'bg-slate-400';
};
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Recent Applications</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Status of your recently submitted requests</p>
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

    <div class="flex-1 overflow-x-auto min-h-[280px]">
      <div v-if="loading" class="p-6 space-y-4">
        <div v-for="i in 3" :key="i" class="animate-pulse flex items-center gap-4 py-3">
          <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3.5 w-32 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-3 w-20 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
          <div class="h-6 w-16 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
        </div>
      </div>

      <div v-else-if="filteredApplications.length === 0" class="flex flex-col items-center justify-center py-16 text-center px-6">
        <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center border border-slate-200 dark:border-slate-700 mb-4">
          <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">No applications found</p>
        <p class="text-xs text-slate-400 mt-1">Try a different filter or submit a new request</p>
      </div>

      <!-- Desktop table -->
      <table v-else class="w-full text-left border-collapse hidden md:table">
        <thead>
          <tr class="bg-slate-50/50 dark:bg-slate-900/20 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-800">
            <th class="px-5 py-3.5">Type</th>
            <th class="px-5 py-3.5">Date / Duration</th>
            <th class="px-5 py-3.5">Details</th>
            <th class="px-5 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          <tr
            v-for="app in filteredApplications"
            :key="app.id"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors group cursor-pointer"
            @click="$emit('view-details', app)"
          >
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <div :class="['w-9 h-9 rounded-xl flex items-center justify-center shrink-0', getIconBg(app.type)]">
                  <i :class="['mdi', getAppIcon(app.type), 'text-lg']"></i>
                </div>
                <div class="min-w-0">
                  <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ app.str_type }}</p>
                  <p class="text-xs text-slate-400 mt-0.5">#{{ app.id }}</p>
                </div>
              </div>
            </td>
            <td class="px-5 py-3.5">
              <p class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ app.date }}</p>
              <p v-if="app.sub_text" class="text-xs text-slate-400 mt-0.5">{{ app.sub_text }}</p>
            </td>
            <td class="px-5 py-3.5 max-w-[200px]">
              <p class="text-sm text-slate-600 dark:text-slate-400 truncate" :title="app.reason || app.notes">
                {{ app.reason || app.notes || '—' }}
              </p>
            </td>
            <td class="px-5 py-3.5">
              <span :class="['inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider', getStatusClass(app.status)]">
                <span class="w-1.5 h-1.5 rounded-full shrink-0" :class="getStatusDotClass(app.status)"></span>
                {{ getStatusText(app.status) }}
              </span>
            </td>
            <td class="px-5 py-3.5 text-right">
              <button
                @click.stop="$emit('view-details', app)"
                class="inline-flex items-center justify-center p-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-500 hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:border-teal-200 dark:hover:border-teal-800 hover:text-teal-600 transition-all opacity-0 group-hover:opacity-100"
                title="View Details"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Mobile card list -->
      <div v-if="!loading && filteredApplications.length > 0" class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
        <article
          v-for="app in filteredApplications"
          :key="app.id"
          class="p-4 hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer"
          @click="$emit('view-details', app)"
        >
          <div class="flex items-start gap-3">
            <div :class="['w-10 h-10 rounded-xl flex items-center justify-center shrink-0', getIconBg(app.type)]">
              <i :class="['mdi', getAppIcon(app.type)]"></i>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between gap-2">
                <div>
                  <p class="text-sm font-medium text-slate-900 dark:text-white">{{ app.str_type }}</p>
                  <p class="text-xs text-slate-400 mt-0.5">{{ app.date }}</p>
                </div>
                <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase', getStatusClass(app.status)]">
                  {{ getStatusText(app.status) }}
                </span>
              </div>
              <p v-if="app.reason || app.notes" class="text-xs text-slate-500 mt-2 line-clamp-1">{{ app.reason || app.notes }}</p>
            </div>
          </div>
        </article>
      </div>
    </div>

    <div class="p-4 md:px-6 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
      <router-link
        to="/employee/application-status"
        class="w-full py-2 text-sm font-medium text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300 transition-colors flex items-center justify-center gap-1"
      >
        View All Applications
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>
  </div>
</template>
