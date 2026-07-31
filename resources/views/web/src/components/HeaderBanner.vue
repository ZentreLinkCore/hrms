<template>
  <header class="space-y-6">
    <!-- Breadcrumbs -->
    <nav v-if="breadcrumbs && breadcrumbs.length > 0" aria-label="Breadcrumb" class="no-print">
      <ol class="flex items-center gap-2 text-xs md:text-sm">
        <li>
          <a href="#" @click.prevent="handleNavigate({ link: portalHomeLink })"
            class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors cursor-pointer"
            title="Portal Dashboard">
            <i class="mdi mdi-home text-base"></i>
          </a>
        </li>
        <template v-for="(crumb, index) in breadcrumbs" :key="index">
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <a v-if="getCrumbLink(crumb, index)" href="#" @click.prevent="handleNavigate(crumb, index)"
              class="text-slate-400 dark:text-slate-500 hover:text-cyan-600 dark:hover:text-cyan-400 font-bold uppercase tracking-wider text-[10px] transition-colors cursor-pointer">
              {{ getCrumbLabel(crumb) }}
            </a>
            <span v-else class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">
              {{ getCrumbLabel(crumb) }}
            </span>
          </li>
        </template>
      </ol>
    </nav>

    <!-- Header Banner -->
    <div :class="[
      'relative overflow-hidden rounded-2xl border p-6 md:p-8 shadow-sm transition-all duration-300',
      colorClasses.bg,
      colorClasses.border,
    ]">
      <!-- Ambient Glow Flares -->
      <div :class="[
        'absolute -right-16 -top-16 w-80 h-80 rounded-full blur-3xl pointer-events-none opacity-60',
        colorClasses.glow,
      ]"></div>
      <div
        class="absolute right-1/3 -bottom-12 w-52 h-52 rounded-full blur-2xl pointer-events-none bg-white/10 opacity-40">
      </div>

      <!-- Top-Right Organic Liquid Wave Curves -->
      <svg class="absolute -right-12 -top-12 w-96 h-96 text-white/10 pointer-events-none" viewBox="0 0 500 500"
        fill="none">
        <path d="M500,0 L150,0 C220,120 380,180 500,320 Z" fill="rgba(255,255,255,0.06)" />
        <path d="M100,0 C220,180 340,100 500,280" stroke="rgba(255,255,255,0.2)" stroke-width="2" fill="none" />
        <path d="M180,0 C280,220 380,140 500,340" stroke="rgba(255,255,255,0.12)" stroke-width="1.5"
          stroke-dasharray="6 6" fill="none" />
        <circle cx="360" cy="140" r="6" fill="rgba(255,255,255,0.25)" />
        <circle cx="420" cy="80" r="3" fill="rgba(255,255,255,0.3)" />
      </svg>

      <!-- Bottom-Left Curvilinear Flare & Wave Lines -->
      <svg class="absolute -left-12 -bottom-12 w-80 h-80 text-white/10 pointer-events-none" viewBox="0 0 400 400"
        fill="none">
        <path d="M0,180 C140,80 260,280 400,160" stroke="rgba(255,255,255,0.18)" stroke-width="2" fill="none" />
        <path d="M0,240 C160,140 280,340 400,220" stroke="rgba(255,255,255,0.08)" stroke-width="1.5" fill="none" />
        <circle cx="160" cy="220" r="4" fill="rgba(255,255,255,0.2)" />
      </svg>

      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex items-center gap-5">
          <!-- Icon container -->
          <div
            class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0 shadow-inner">
            <slot name="icon">
              <i :class="[
                'mdi text-3xl text-white',
                iconClass || 'mdi-text-box-outline',
              ]"></i>
            </slot>
          </div>
          <div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">
              {{ title }}
            </h1>
            <p v-if="description" :class="[
              'mt-1 text-xs md:text-sm max-w-2xl leading-relaxed',
              colorClasses.textTint,
            ]">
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

<script setup lang="ts">
import { computed } from "vue";
import { useRouter } from "vue-router";

export interface BreadcrumbItem {
  label: string;
  link?: string;
  to?: string;
  active?: boolean;
}

export interface HeaderBannerProps {
  portal?: "employee" | "manager" | "hr" | "timekeeping" | "payroll" | "admin" | string;
  breadcrumbs?: Array<string | BreadcrumbItem>;
  title: string;
  description?: string;
  iconClass?: string;
}

const props = withDefaults(defineProps<HeaderBannerProps>(), {
  portal: "timekeeping",
  breadcrumbs: () => [],
  description: "",
  iconClass: "",
});

defineSlots<{
  icon?: (props: Record<string, never>) => any;
  actions?: (props: Record<string, never>) => any;
  bottom?: (props: Record<string, never>) => any;
}>();

const router = useRouter();

const handleNavigate = (crumb: string | BreadcrumbItem, index?: number) => {
  const link = getCrumbLink(crumb, index);
  if (link && router) {
    router.push(link);
  }
};

// Compute portal home route so Home icon navigates to the portal dashboard instead of / (login)
const portalHomeLink = computed(() => {
  const map: Record<string, string> = {
    payroll: '/payroll/dashboard',
    timekeeping: '/timekeeping/dashboard',
    employee: '/employee/dashboard',
    hr: '/hr/dashboard',
    manager: '/manager/dashboard',
    admin: '/admin/dashboard',
  };
  return map[props.portal || 'timekeeping'] || '/payroll/dashboard';
});

// Route link resolver for breadcrumb items — only clickable if link/to is explicitly provided AND not the active current page
const getCrumbLink = (crumb: string | BreadcrumbItem, index?: number) => {
  // Never make the active (last) page item clickable
  if (typeof index === 'number' && index === (props.breadcrumbs?.length || 0) - 1) {
    return null;
  }
  if (typeof crumb === 'object' && crumb !== null) {
    return crumb.link || crumb.to || null;
  }
  return null;
};

const getCrumbLabel = (crumb: string | BreadcrumbItem) => {
  return typeof crumb === 'string' ? crumb : crumb?.label || '';
};

// Gradient configurations matching professional modules
const colorClasses = computed(() => {
  const map: Record<string, { bg: string; border: string; glow: string; textTint: string }> = {
    employee: {
      bg: "bg-gradient-to-br from-amber-700 via-amber-600 to-orange-600",
      border: "border-amber-500/20",
      glow: "bg-amber-500/20",
      textTint: "text-amber-100/90",
    },
    manager: {
      bg: "bg-gradient-to-br from-red-700 via-red-600 to-rose-600",
      border: "border-red-500/20",
      glow: "bg-rose-500/20",
      textTint: "text-red-100/90",
    },
    hr: {
      bg: "bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600",
      border: "border-emerald-500/20",
      glow: "bg-teal-500/20",
      textTint: "text-emerald-100/90",
    },
    timekeeping: {
      bg: "bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600",
      border: "border-blue-500/20",
      glow: "bg-indigo-500/20",
      textTint: "text-blue-50/90",
    },
    payroll: {
      bg: "bg-gradient-to-br from-cyan-700 via-cyan-600 to-teal-600",
      border: "border-cyan-500/20",
      glow: "bg-teal-500/20",
      textTint: "text-cyan-100/90",
    },
    admin: {
      bg: "bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950",
      border: "border-slate-700/50",
      glow: "bg-indigo-500/20",
      textTint: "text-slate-200/90",
    },
  };
  return map[props.portal || 'timekeeping'] || map.timekeeping;
});
</script>
