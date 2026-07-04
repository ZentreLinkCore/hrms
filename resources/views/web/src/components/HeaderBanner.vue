<template>
  <header class="space-y-6">
    <!-- Breadcrumbs -->
    <nav v-if="breadcrumbs && breadcrumbs.length > 0" aria-label="Breadcrumb" class="no-print">
      <ol class="flex items-center gap-2 text-xs md:text-sm">
        <li>
          <router-link to="/" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
            <i class="mdi mdi-home text-base"></i>
          </router-link>
        </li>
        <template v-for="(crumb, index) in breadcrumbs" :key="index">
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <router-link
              v-if="crumb.link"
              :to="crumb.link"
              class="text-slate-400 dark:text-slate-500 hover:text-teal-600 font-bold uppercase tracking-wider text-[10px]"
            >
              {{ crumb.label }}
            </router-link>
            <span
              v-else
              class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]"
            >
              {{ crumb.label }}
            </span>
          </li>
        </template>
      </ol>
    </nav>

    <!-- Header Banner -->
    <div :class="[
      'relative overflow-hidden rounded-2xl border p-6 md:p-8 shadow-sm transition-all duration-300',
      colorClasses.bg,
      colorClasses.border
    ]">
      <!-- Background pattern -->
      <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-45 pointer-events-none"></div>
      <div :class="['absolute -right-24 -top-24 w-80 h-80 rounded-full blur-3xl pointer-events-none', colorClasses.glow]"></div>

      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex items-center gap-5">
          <!-- Icon container -->
          <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0 shadow-inner">
            <slot name="icon">
              <i :class="['mdi text-3xl text-white', iconClass || 'mdi-text-box-outline']"></i>
            </slot>
          </div>
          <div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">{{ title }}</h1>
            <p v-if="description" :class="['mt-1 text-xs md:text-sm max-w-2xl leading-relaxed', colorClasses.textTint]">
              {{ description }}
            </p>
          </div>
        </div>

        <!-- Actions Slot -->
        <div class="flex items-center gap-3 shrink-0 no-print">
          <slot name="actions" />
        </div>
      </div>

      <!-- Bottom message Slot (e.g., status/loading banner) -->
      <div v-if="$slots.bottom" class="relative mt-4">
        <slot name="bottom" />
      </div>
    </div>
  </header>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  portal: {
    type: String,
    default: 'timekeeping',
    validator: (v) => ['employee', 'manager', 'hr', 'timekeeping', 'payroll', 'admin'].includes(v)
  },
  breadcrumbs: {
    type: Array,
    default: () => []
  },
  title: {
    type: String,
    required: true
  },
  description: {
    type: String,
    default: ''
  },
  iconClass: {
    type: String,
    default: ''
  }
});

// Gradient configurations matching professional modules
const colorClasses = computed(() => {
  const map = {
    employee: {
      bg: 'bg-gradient-to-br from-amber-700 via-amber-600 to-orange-600',
      border: 'border-amber-500/20',
      glow: 'bg-amber-500/20',
      textTint: 'text-amber-100/90'
    },
    manager: {
      bg: 'bg-gradient-to-br from-red-700 via-red-600 to-rose-600',
      border: 'border-red-500/20',
      glow: 'bg-rose-500/20',
      textTint: 'text-red-100/90'
    },
    hr: {
      bg: 'bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600',
      border: 'border-emerald-500/20',
      glow: 'bg-teal-500/20',
      textTint: 'text-emerald-100/90'
    },
    timekeeping: {
      bg: 'bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600',
      border: 'border-blue-500/20',
      glow: 'bg-indigo-500/20',
      textTint: 'text-blue-50/90'
    },
    payroll: {
      bg: 'bg-gradient-to-br from-cyan-700 via-cyan-600 to-teal-600',
      border: 'border-cyan-500/20',
      glow: 'bg-teal-500/20',
      textTint: 'text-cyan-100/90'
    },
    admin: {
      bg: 'bg-gradient-to-br from-purple-750 via-purple-600 to-indigo-650',
      border: 'border-purple-500/20',
      glow: 'bg-indigo-500/20',
      textTint: 'text-purple-100/90'
    }
  };
  return map[props.portal] || map.timekeeping;
});
</script>
