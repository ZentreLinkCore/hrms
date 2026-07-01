<template>
  <div class="w-full bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/60 dark:border-slate-800/80 overflow-hidden shadow-sm">
    <!-- Header Skeleton -->
    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800/80 flex items-center justify-between gap-4">
      <div class="h-5 w-40 bg-slate-200 dark:bg-slate-800 animate-pulse rounded-md"></div>
      <div class="flex gap-2">
        <div class="h-8 w-24 bg-slate-200 dark:bg-slate-800 animate-pulse rounded-lg"></div>
        <div class="h-8 w-24 bg-slate-200 dark:bg-slate-800 animate-pulse rounded-lg"></div>
      </div>
    </div>

    <!-- Table Header Skeletons -->
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-100 dark:border-slate-800/80">
            <th v-for="col in columns" :key="col" class="px-6 py-3.5">
              <div class="h-4 bg-slate-200 dark:bg-slate-800 animate-pulse rounded-md" :style="{ width: getRandomWidth(30, 70) + '%' }"></div>
            </th>
          </tr>
        </thead>
        
        <!-- Table Body Skeletons -->
        <tbody>
          <tr v-for="row in rows" :key="row" class="border-b border-slate-100 dark:border-slate-800/60 last:border-0">
            <td v-for="col in columns" :key="col" class="px-6 py-4">
              <!-- Render avatar-like circle for the first column sometimes -->
              <div v-if="col === 1 && hasAvatar" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-slate-200 dark:bg-slate-800 animate-pulse shrink-0"></div>
                <div class="flex flex-col gap-1.5 w-full">
                  <div class="h-4 bg-slate-200 dark:bg-slate-800 animate-pulse rounded-md w-28"></div>
                  <div class="h-3 bg-slate-200 dark:bg-slate-800/60 animate-pulse rounded-md w-20"></div>
                </div>
              </div>
              <!-- Standard cell loader -->
              <div v-else class="h-4 bg-slate-200 dark:bg-slate-800 animate-pulse rounded-md" :style="{ width: getRandomWidth(40, 90) + '%' }"></div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Footer Skeleton -->
    <div class="px-6 py-4 flex items-center justify-between border-t border-slate-100 dark:border-slate-800/80">
      <div class="h-4 w-36 bg-slate-200 dark:bg-slate-800 animate-pulse rounded-md"></div>
      <div class="flex gap-1.5">
        <div class="w-8 h-8 rounded-lg bg-slate-200 dark:bg-slate-800 animate-pulse"></div>
        <div class="w-8 h-8 rounded-lg bg-slate-200 dark:bg-slate-800 animate-pulse"></div>
        <div class="w-8 h-8 rounded-lg bg-slate-200 dark:bg-slate-800 animate-pulse"></div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  columns: {
    type: Number,
    default: 5
  },
  rows: {
    type: Number,
    default: 5
  },
  hasAvatar: {
    type: Boolean,
    default: false
  }
});

// Seeded random width generator to look natural
function getRandomWidth(min, max) {
  return Math.floor(Math.random() * (max - min + 1)) + min;
}
</script>
