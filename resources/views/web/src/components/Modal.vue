<template>
  <Teleport to="body">
    <!-- Backdrop Overlay -->
    <Transition
      enter-active-class="transition-opacity ease-out duration-300"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity ease-in duration-200"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="show" class="fixed inset-0 bg-black/50 z-[100] transition-opacity" @click="close" aria-hidden="true"></div>
    </Transition>

    <!-- Modal Dialog -->
    <Transition
      enter-active-class="transition ease-out duration-300 transform"
      enter-from-class="opacity-0 scale-95 translate-y-4 sm:translate-y-0 sm:scale-95"
      enter-to-class="opacity-100 scale-100 translate-y-0 sm:scale-100"
      leave-active-class="transition ease-in duration-200 transform"
      leave-from-class="opacity-100 scale-100 translate-y-0 sm:scale-100"
      leave-to-class="opacity-0 scale-95 translate-y-4 sm:translate-y-0 sm:scale-95"
    >
      <div v-if="show" class="fixed inset-0 z-[110] overflow-y-auto pointer-events-none">
        <div class="flex min-h-full items-center justify-center p-4 sm:p-6 text-center">
          <div 
            class="relative w-full text-left bg-white dark:bg-slate-900 rounded-2xl shadow-2xl ring-1 ring-slate-900/5 dark:ring-white/10 overflow-hidden pointer-events-auto transition-all"
            :class="computedDialogClass"
            @click.stop
          >
            <slot>
              <!-- Default Content if no slot provided -->
              <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Modal Title</h3>
                <button @click="close" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
                  <i class="mdi mdi-close text-2xl"></i>
                </button>
              </div>
              
              <div class="px-6 py-6 text-slate-600 dark:text-slate-400 text-sm">
                Default body content
              </div>

              <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
                <button 
                  @click="close"
                  class="px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors border border-transparent dark:border-slate-700"
                >
                  Close
                </button>
              </div>
            </slot>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, watch, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  dialogClass: {
    type: String,
    default: ''
  },
  maxWidth: {
    type: String,
    default: ''
  }
});

const computedDialogClass = computed(() => {
  if (props.maxWidth) {
    const map = {
      sm: 'max-w-sm',
      md: 'max-w-md',
      lg: 'max-w-lg',
      xl: 'max-w-xl',
      '2xl': 'max-w-2xl',
      '3xl': 'max-w-3xl',
      '4xl': 'max-w-4xl',
      '5xl': 'max-w-5xl',
      '6xl': 'max-w-6xl',
      '7xl': 'max-w-7xl',
    };
    const maxCls = map[props.maxWidth] || props.maxWidth;
    return [maxCls, props.dialogClass].filter(Boolean).join(' ');
  }
  return props.dialogClass || 'max-w-md';
});

const emit = defineEmits(['update:show', 'close']);

function close() {
  emit('update:show', false);
  emit('close');
}

function onKeydown(e) {
  if (e.key === 'Escape' && props.show) {
    close();
  }
}

// Global scroll lock handle
watch(
  () => props.show,
  (val) => {
    if (val) {
      document.body.style.overflow = 'hidden';
      const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
      if (scrollbarWidth > 0) {
        document.body.style.paddingRight = `${scrollbarWidth}px`;
      }
    } else {
      // Small delay to keep scrollbar fixed until transition ends
      setTimeout(() => {
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
      }, 300);
    }
  },
  { immediate: true }
);

onMounted(() => {
  window.addEventListener('keydown', onKeydown);
});

onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKeydown);
  document.body.style.overflow = '';
  document.body.style.paddingRight = '';
});
</script>
