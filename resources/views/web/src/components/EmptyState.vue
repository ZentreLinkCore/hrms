<template>
  <div class="flex flex-col items-center justify-center text-center p-8 md:p-12 my-2 min-h-[320px]">
    <!-- Icon Container with Decorative Badge & Ring -->
    <div class="relative mb-5">
      <slot name="icon">
        <div class="w-20 h-20 rounded-3xl bg-linear-to-br from-cyan-500/15 via-teal-500/10 to-blue-500/15 dark:from-cyan-500/20 dark:to-blue-500/20 text-cyan-600 dark:text-cyan-400 border border-cyan-500/30 flex items-center justify-center ring-8 ring-cyan-500/5 shadow-inner">
          <i :class="['text-4xl', formatIconClass(icon)]"></i>
        </div>
        <div v-if="subIcon" class="absolute -bottom-1 -right-1 w-8 h-8 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 flex items-center justify-center shadow-md">
          <i :class="['text-base', formatIconClass(subIcon)]"></i>
        </div>
      </slot>
    </div>

    <!-- Title -->
    <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider mb-1.5 flex items-center gap-2 justify-center">
      <span>{{ title }}</span>
    </h3>

    <!-- Description -->
    <p class="max-w-md text-xs text-slate-500 dark:text-slate-400 leading-relaxed mb-5">
      {{ description }}
    </p>

    <!-- Action Slot/Button -->
    <div v-if="$slots.action || showAction">
      <slot name="action">
        <button
          type="button"
          @click="$emit('action')"
          class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-bold shadow-md hover:shadow-lg transition-all active:scale-[0.97] cursor-pointer"
        >
          <i v-if="actionIcon" :class="['text-sm', formatIconClass(actionIcon)]"></i>
          <span>{{ actionText }}</span>
        </button>
      </slot>
    </div>
  </div>
</template>

<script setup lang="ts">
const props = defineProps({
  title: {
    type: String,
    default: 'No Records Found'
  },
  description: {
    type: String,
    default: 'There are no active items to display here at the moment. Try adjusting your filters or search terms.'
  },
  icon: {
    type: String,
    default: 'mdi mdi-database-off-outline'
  },
  subIcon: {
    type: String,
    default: 'mdi mdi-file-search-outline'
  },
  showAction: {
    type: Boolean,
    default: false
  },
  actionText: {
    type: String,
    default: 'Create New'
  },
  actionIcon: {
    type: String,
    default: 'mdi mdi-plus'
  }
});

defineEmits(['action']);

function formatIconClass(iconStr?: string): string {
  if (!iconStr) return 'mdi mdi-database-off-outline';
  const str = iconStr.trim();
  if (str.startsWith('mdi-') && !str.includes('mdi ')) {
    return `mdi ${str}`;
  }
  if (str.startsWith('fa-') && !str.includes('fa ')) {
    return `fa ${str}`;
  }
  return str;
}
</script>
