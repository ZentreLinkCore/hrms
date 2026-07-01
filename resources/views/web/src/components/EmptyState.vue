<template>
  <div class="flex flex-col items-center justify-center text-center p-8 md:p-12 bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-200 dark:border-slate-800/80 my-4">
    <!-- Icon Container -->
    <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800/60 flex items-center justify-center mb-4 text-slate-400 dark:text-slate-500 ring-8 ring-slate-100/50 dark:ring-slate-800/20">
      <slot name="icon">
        <i :class="['text-3xl', icon]"></i>
      </slot>
    </div>

    <!-- Title -->
    <h3 class="text-base font-bold text-slate-800 dark:text-slate-200 mb-1">
      {{ title }}
    </h3>

    <!-- Description -->
    <p class="max-w-md text-xs font-medium text-slate-500 dark:text-slate-400 leading-relaxed mb-6">
      {{ description }}
    </p>

    <!-- Action Slot/Button -->
    <div v-if="$slots.action || showAction">
      <slot name="action">
        <button
          @click="$emit('action')"
          class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-primary hover:bg-primary-hover text-white text-xs font-bold shadow-md hover:shadow-lg transition-all active:scale-[0.97]"
        >
          <i v-if="actionIcon" :class="actionIcon"></i>
          {{ actionText }}
        </button>
      </slot>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  title: {
    type: String,
    default: 'No Records Found'
  },
  description: {
    type: String,
    default: 'There are no active items to display here at the moment. Try adjusting your filters or adding a new record.'
  },
  icon: {
    type: String,
    default: 'mdi mdi-database-off-outline'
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
</script>

<style scoped>
/* Ensure primary colors fallback gracefully */
.bg-primary {
  background-color: var(--bs-primary, #3b82f6);
}
.hover\:bg-primary-hover:hover {
  background-color: var(--bs-primary-dark, #2563eb);
}
</style>
