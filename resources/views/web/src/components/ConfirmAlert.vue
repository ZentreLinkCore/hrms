<template>
  <Teleport to="body">
    <!-- Backdrop Overlay -->
    <Transition
      appear
      enter-active-class="transition-opacity ease-out duration-300"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity ease-in duration-200"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="show" class="fixed inset-0 bg-black/50 z-[100] transition-opacity" @click="close" aria-hidden="true"></div>
    </Transition>

    <!-- Alert Dialog -->
    <Transition
      appear
      enter-active-class="transition ease-out duration-300 transform"
      enter-from-class="opacity-0 scale-95 translate-y-4"
      enter-to-class="opacity-100 scale-100 translate-y-0"
      leave-active-class="transition ease-in duration-200 transform"
      leave-from-class="opacity-100 scale-100 translate-y-0"
      leave-to-class="opacity-0 scale-95 translate-y-4"
    >
      <div v-if="show" class="fixed inset-0 z-[110] flex items-center justify-center p-4 pointer-events-none">
        <div
          class="relative w-full max-w-[380px] pointer-events-auto overflow-hidden"
          @click.stop
        >
          <!-- Card -->
          <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200/60 dark:border-slate-700/60 overflow-hidden">

            <!-- Colored header stripe + icon -->
            <div :class="['relative px-8 pt-10 pb-8 flex flex-col items-center text-center', themeConfig.headerBg]">
              <!-- Subtle grid/pattern overlay -->
              <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle, currentColor 1px, transparent 1px); background-size: 18px 18px;"></div>

              <!-- Icon badge -->
              <div :class="['relative z-10 w-14 h-14 rounded-2xl flex items-center justify-center mb-5 shadow-lg ring-4', themeConfig.iconBadge]">
                <i :class="['text-2xl', themeConfig.icon, themeConfig.iconColor]"></i>
              </div>

              <!-- Title -->
              <h3 :class="['relative z-10 text-lg font-bold tracking-tight mb-1', themeConfig.titleColor]">
                {{ title }}
              </h3>
              <!-- Type label pill -->
              <span :class="['relative z-10 text-[10px] font-black uppercase tracking-[0.15em] px-2.5 py-0.5 rounded-full', themeConfig.pill]">
                {{ type }}
              </span>
            </div>

            <!-- Body -->
            <div class="px-8 py-6 text-center">
              <p class="text-[13px] text-slate-500 dark:text-slate-400 leading-relaxed font-medium">
                <slot name="message">{{ message }}</slot>
              </p>
            </div>

            <!-- Divider -->
            <div class="h-px bg-slate-100 dark:bg-slate-800 mx-6"></div>

            <!-- Footer Buttons -->
            <div class="flex items-center gap-3 px-6 py-5">
              <!-- Cancel -->
              <button
                @click="close"
                class="flex-1 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/60 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-slate-600 dark:text-slate-300 font-semibold text-sm transition-all active:scale-[0.97]"
              >
                {{ cancelText }}
              </button>
              <!-- Confirm -->
              <button
                @click="confirm"
                :class="[
                  'flex-1 py-2.5 rounded-xl text-white font-bold text-sm shadow-md transition-all active:scale-[0.97] hover:shadow-lg',
                  themeConfig.btn
                ]"
              >
                {{ confirmText }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  show: { type: Boolean, required: true },
  type: { type: String, default: 'danger' }, // danger, update, success, warning, info
  title: { type: String, default: 'Confirm Action' },
  message: { type: String, default: 'Are you sure you want to proceed?' },
  confirmText: { type: String, default: 'Confirm' },
  cancelText: { type: String, default: 'Cancel' }
});

const emit = defineEmits(['update:show', 'confirm']);

const close = () => {
  emit('update:show', false);
};

const confirm = () => {
  emit('confirm');
};

const themeConfig = computed(() => {
  const themes = {
    danger: {
      headerBg: 'bg-rose-50 dark:bg-rose-950/40',
      iconBadge: 'bg-white dark:bg-slate-900 ring-rose-100 dark:ring-rose-900/50',
      icon: 'fa fa-trash-alt',
      iconColor: 'text-rose-500 dark:text-rose-400',
      titleColor: 'text-rose-700 dark:text-rose-300',
      pill: 'bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400',
      btn: 'bg-rose-500 hover:bg-rose-600 shadow-rose-500/30',
    },
    update: {
      headerBg: 'bg-indigo-50 dark:bg-indigo-950/40',
      iconBadge: 'bg-white dark:bg-slate-900 ring-indigo-100 dark:ring-indigo-900/50',
      icon: 'fa fa-pencil-alt',
      iconColor: 'text-indigo-600 dark:text-indigo-400',
      titleColor: 'text-indigo-700 dark:text-indigo-300',
      pill: 'bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400',
      btn: 'bg-indigo-600 hover:bg-indigo-700 shadow-indigo-600/30',
    },
    success: {
      headerBg: 'bg-emerald-50 dark:bg-emerald-950/40',
      iconBadge: 'bg-white dark:bg-slate-900 ring-emerald-100 dark:ring-emerald-900/50',
      icon: 'fa fa-check-circle',
      iconColor: 'text-emerald-600 dark:text-emerald-400',
      titleColor: 'text-emerald-700 dark:text-emerald-300',
      pill: 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400',
      btn: 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/30',
    },
    warning: {
      headerBg: 'bg-amber-50 dark:bg-amber-950/40',
      iconBadge: 'bg-white dark:bg-slate-900 ring-amber-100 dark:ring-amber-900/50',
      icon: 'fa fa-exclamation-triangle',
      iconColor: 'text-amber-500 dark:text-amber-400',
      titleColor: 'text-amber-700 dark:text-amber-300',
      pill: 'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400',
      btn: 'bg-amber-500 hover:bg-amber-600 shadow-amber-500/30',
    },
    info: {
      headerBg: 'bg-cyan-50 dark:bg-cyan-950/40',
      iconBadge: 'bg-white dark:bg-slate-900 ring-cyan-100 dark:ring-cyan-900/50',
      icon: 'fa fa-info-circle',
      iconColor: 'text-cyan-500 dark:text-cyan-400',
      titleColor: 'text-cyan-700 dark:text-cyan-300',
      pill: 'bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400',
      btn: 'bg-cyan-500 hover:bg-cyan-600 shadow-cyan-500/30',
    }
  };
  return themes[props.type] || themes.info;
});
</script>
