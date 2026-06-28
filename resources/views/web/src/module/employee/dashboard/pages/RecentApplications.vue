<template>
  <div class="card bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col h-full overflow-hidden">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
      <div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Recent Applications</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Status of your recently submitted request forms</p>
      </div>
      <router-link 
        to="/employee/application-status" 
        class="inline-flex items-center gap-1 text-xs font-bold text-indigo-650 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors"
      >
        <span>View History</span>
        <i class="mdi mdi-arrow-right text-sm"></i>
      </router-link>
    </div>

    <!-- Table Content -->
    <div class="flex-1 overflow-x-auto min-h-[300px]">
      <div v-if="loading" class="p-6 space-y-4">
        <div v-for="i in 3" :key="i" class="animate-pulse flex items-center justify-between py-2 border-b border-slate-100 dark:border-slate-750">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-slate-200 dark:bg-slate-700 rounded-lg"></div>
            <div>
              <div class="h-3.5 w-28 bg-slate-200 dark:bg-slate-700 rounded"></div>
              <div class="h-3 w-16 bg-slate-200 dark:bg-slate-700 rounded mt-1.5"></div>
            </div>
          </div>
          <div class="h-6 w-16 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
        </div>
      </div>

      <div v-else-if="applications.length === 0" class="flex flex-col items-center justify-center py-16 text-center text-slate-450 dark:text-slate-550">
        <div class="w-16 h-16 rounded-full bg-slate-50 dark:bg-slate-900/50 flex items-center justify-center border border-slate-200/50 dark:border-slate-750 mb-3 shadow-inner">
          <i class="mdi mdi-folder-open text-3xl text-slate-400"></i>
        </div>
        <p class="text-sm font-semibold">No recent applications found</p>
        <p class="text-xs text-slate-400 mt-0.5">Submit new requests from the Quick Actions panel</p>
      </div>

      <table v-else class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50/50 dark:bg-slate-900/20 text-[10px] font-black text-slate-450 dark:text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-750">
            <th class="px-5 py-3.5">Type</th>
            <th class="px-5 py-3.5">Date / Duration</th>
            <th class="px-5 py-3.5">Details</th>
            <th class="px-5 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-750">
          <tr 
            v-for="app in applications.slice(0, 5)" 
            :key="app.id" 
            class="hover:bg-slate-50/40 dark:hover:bg-slate-900/10 transition-colors"
          >
            <!-- Type -->
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <div 
                  :class="[
                    'w-9 h-9 rounded-xl flex items-center justify-center shrink-0 shadow-sm border border-slate-100/50 dark:border-slate-750',
                    getIconBg(app.type)
                  ]"
                >
                  <i :class="['mdi', getAppIcon(app.type), 'text-lg']"></i>
                </div>
                <div class="min-w-0">
                  <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                    {{ app.str_type }}
                  </p>
                  <p class="text-[10px] text-slate-400 mt-0.5">
                    Ref ID: #{{ app.id }}
                  </p>
                </div>
              </div>
            </td>

            <!-- Date -->
            <td class="px-5 py-3.5">
              <p class="text-xs font-semibold text-slate-800 dark:text-slate-350">
                {{ app.date }}
              </p>
              <p v-if="app.sub_text" class="text-[10px] text-slate-400 mt-0.5">
                {{ app.sub_text }}
              </p>
            </td>

            <!-- Details -->
            <td class="px-5 py-3.5 max-w-[200px]">
              <p class="text-xs text-slate-600 dark:text-slate-400 font-medium truncate" :title="app.reason || app.notes">
                {{ app.reason || app.notes || '---' }}
              </p>
            </td>

            <!-- Status -->
            <td class="px-5 py-3.5">
              <span 
                :class="[
                  'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider',
                  getStatusClass(app.status)
                ]"
              >
                <span class="w-1.5 h-1.5 rounded-full shrink-0" :class="getStatusDotClass(app.status)"></span>
                {{ getStatusText(app.status) }}
              </span>
            </td>

            <!-- Actions -->
            <td class="px-5 py-3.5 text-right">
              <button 
                @click="$emit('view-details', app)"
                class="inline-flex items-center justify-center p-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-650 dark:text-slate-350 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all hover:text-indigo-650 dark:hover:text-indigo-400"
                title="View Details"
              >
                <i class="mdi mdi-eye text-sm leading-none"></i>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
defineProps({
  applications: {
    type: Array,
    default: () => []
  },
  loading: {
    type: Boolean,
    default: false
  }
});

defineEmits(['view-details']);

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
    cs: 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
    ot: 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400',
    obt: 'bg-purple-500/10 text-purple-600 dark:text-purple-400',
    leave: 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
    aa: 'bg-blue-500/10 text-blue-600 dark:text-blue-400'
  };
  return backgrounds[type] || 'bg-slate-500/10 text-slate-600';
};

const getStatusText = (status) => {
  const statuses = {
    0: 'Pending',
    1: 'Approved',
    2: 'Declined',
    3: 'Cancelled'
  };
  return statuses[status] || 'Unknown';
};

const getStatusClass = (status) => {
  if (status === 0) return 'bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400';
  if (status === 1) return 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400';
  if (status === 2) return 'bg-rose-100 dark:bg-rose-900/40 text-rose-750 dark:text-rose-400';
  return 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400';
};

const getStatusDotClass = (status) => {
  if (status === 0) return 'bg-amber-500 dark:bg-amber-400';
  if (status === 1) return 'bg-emerald-500 dark:bg-emerald-400';
  if (status === 2) return 'bg-rose-500 dark:bg-rose-400';
  return 'bg-slate-400 dark:bg-slate-500';
};
</script>
