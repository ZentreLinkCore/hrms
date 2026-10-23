<template>
  <Teleport to="body">
    <!-- Backdrop -->
    <Transition
      enter-active-class="transition-opacity ease-out duration-300"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity ease-in duration-200"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="show" class="fixed inset-0 bg-slate-900/50 z-[100]" aria-hidden="true" @click="close"></div>
    </Transition>

    <!-- Panel -->
    <Transition
      enter-active-class="transition-transform ease-out duration-300"
      :enter-from-class="offscreenClass"
      enter-to-class="translate-x-0"
      leave-active-class="transition-transform ease-in duration-200"
      leave-from-class="translate-x-0"
      :leave-to-class="offscreenClass"
    >
      <div
        v-if="show"
        role="dialog"
        aria-modal="true"
        class="fixed inset-y-0 z-[110] w-full flex flex-col bg-slate-50 dark:bg-slate-900 shadow-2xl"
        :class="[side === 'left' ? 'left-0' : 'right-0', maxWidth, panelClass]"
      >
        <!-- Structured use: header / body / footer slots -->
        <template v-if="hasStructuredSlots">
          <div
            v-if="$slots.header"
            class="px-4 py-3 border-b border-slate-200 dark:border-slate-700/80 bg-white dark:bg-slate-800 shrink-0"
          >
            <slot name="header" :close="close" />
          </div>

          <div class="flex-1 min-h-0 overflow-y-auto">
            <slot name="body" :close="close" />
          </div>

          <div
            v-if="$slots.footer"
            class="px-4 py-3 border-t border-slate-200 dark:border-slate-700/80 bg-white dark:bg-slate-800 shrink-0"
          >
            <slot name="footer" :close="close" />
          </div>
        </template>

        <!-- Plain use: the caller owns the whole panel -->
        <slot v-else :close="close" />
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { computed, useSlots, watch, onMounted, onBeforeUnmount } from 'vue';

const props = withDefaults(
  defineProps<{
    show: boolean;
    /** Edge the panel slides in from. */
    side?: 'left' | 'right';
    /** Tailwind max-width for the panel; it is full width below that. */
    maxWidth?: string;
    /** Extra classes for the panel itself. */
    panelClass?: string;
  }>(),
  { side: 'right', maxWidth: 'max-w-md', panelClass: '' }
);

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'close'): void;
}>();

const slots = useSlots();
const hasStructuredSlots = computed(() => Boolean(slots.header || slots.body || slots.footer));
const offscreenClass = computed(() => (props.side === 'left' ? '-translate-x-full' : 'translate-x-full'));

function close() {
  emit('update:show', false);
  emit('close');
}

function onKeydown(e: KeyboardEvent) {
  if (e.key === 'Escape' && props.show) close();
}

// Scroll lock, released after the leave transition so the page does not jump.
watch(
  () => props.show,
  (val) => {
    if (val) {
      document.body.style.overflow = 'hidden';
    } else {
      setTimeout(() => {
        document.body.style.overflow = '';
      }, 300);
    }
  },
  { immediate: true }
);

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKeydown);
  document.body.style.overflow = '';
});
</script>
