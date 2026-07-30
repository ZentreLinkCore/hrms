<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" :message="agency.loadingMessage" />
    </Teleport>

    <!-- Floating Feedback Toast -->
    <Transition name="fade">
      <div
        v-if="toastMessage"
        :class="[
          'fixed bottom-6 right-6 z-50 flex items-center gap-3 rounded-2xl px-4 py-3 text-xs font-bold shadow-xl border backdrop-blur-md transition-all',
          toastMessage.type === 'success'
            ? 'bg-emerald-900/90 text-emerald-100 border-emerald-500/40'
            : toastMessage.type === 'error'
            ? 'bg-rose-900/90 text-rose-100 border-rose-500/40'
            : 'bg-cyan-900/90 text-cyan-100 border-cyan-500/40'
        ]"
      >
        <i
          :class="[
            'mdi text-lg',
            toastMessage.type === 'success'
              ? 'mdi-check-circle-outline text-emerald-400'
              : toastMessage.type === 'error'
              ? 'mdi-alert-circle-outline text-rose-400'
              : 'mdi-information-outline text-cyan-400'
          ]"
        ></i>
        <span>{{ toastMessage.text }}</span>
      </div>
    </Transition>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="agency.breadcrumbs"
      :title="agency.title"
      :description="agency.description"
      :icon-class="agency.icon"
    >
      <template #actions>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3.5 py-1.5 text-xs font-black uppercase tracking-[0.15em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
          <i class="mdi mdi-shield-check-outline text-sm"></i>
          {{ agency.complianceBadge }}
        </span>
      </template>
    </HeaderBanner>

    <!-- Employer Form Card -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-6 shadow-sm space-y-6">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700/60">
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i :class="['mdi', agency.icon, accent.text, 'text-xl']"></i>
            {{ agency.cardTitle }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
            {{ agency.cardSubtitle }}
          </p>
        </div>
        <span :class="['inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold rounded-lg border', accent.badge]">
          <i class="mdi mdi-certificate text-sm"></i>
          {{ agency.cardBadge }}
        </span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Statutory Registration Number -->
        <div
          :class="[
            'space-y-2 rounded-xl border p-4',
            accent.panel,
            agency.showRdo ? '' : 'md:col-span-2'
          ]"
        >
          <div class="flex items-center justify-between">
            <label class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
              <i :class="['mdi', agency.icon, accent.text, 'text-base']"></i>
              {{ agency.idLabel }} <span class="text-rose-500">*</span>
            </label>
            <span
              :class="[
                'inline-flex items-center gap-1 px-2.5 py-0.5 text-[10px] font-black uppercase rounded-full',
                company[agency.idField]
                  ? 'bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300'
                  : 'bg-amber-100 dark:bg-amber-950 text-amber-700 dark:text-amber-300'
              ]"
            >
              <i :class="['mdi text-xs', company[agency.idField] ? 'mdi-check-circle' : 'mdi-alert-circle']"></i>
              {{ company[agency.idField] ? 'Configured' : agency.missingIdLabel }}
            </span>
          </div>

          <input
            v-model="company[agency.idField]"
            type="text"
            :placeholder="agency.idPlaceholder"
            :class="[
              'w-full h-11 px-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-base font-mono font-black focus:outline-none focus:ring-2 transition-all',
              accent.ring
            ]"
          />
          <p class="text-xs text-slate-500 dark:text-slate-400">{{ agency.idHint }}</p>
        </div>

        <!-- BIR Revenue District Office -->
        <div v-if="agency.showRdo" :class="['space-y-2 rounded-xl border p-4', accent.panel]">
          <div class="flex items-center justify-between">
            <label class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
              <i :class="['mdi mdi-map-marker-outline', accent.text, 'text-base']"></i>
              BIR Revenue District Office (RDO) <span class="text-rose-500">*</span>
            </label>
            <span :class="['text-xs font-mono font-bold', accent.text]">Code: {{ company.rdo || '---' }}</span>
          </div>

          <input
            v-model="company.rdo"
            type="text"
            placeholder="e.g. 044"
            :class="[
              'w-full h-11 px-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-base font-mono font-black focus:outline-none focus:ring-2 transition-all',
              accent.ring
            ]"
          />
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Jurisdictional BIR Revenue District Office code where the employer files withholding tax returns.
          </p>
        </div>

        <!-- Registered Employer Name -->
        <div class="space-y-1.5">
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
            {{ agency.companyNameLabel }}
          </label>
          <input
            v-model="company.companyname"
            type="text"
            placeholder="e.g. Acme Corporation"
            :class="[
              'w-full h-10 px-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 text-slate-900 dark:text-white text-sm font-semibold focus:outline-none focus:ring-2 transition-all',
              accent.ring
            ]"
          />
        </div>

        <!-- Trade Name / DBA -->
        <div v-if="agency.showTradeName" class="space-y-1.5">
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
            Trade Name / DBA
          </label>
          <input
            v-model="company.trade_name"
            type="text"
            placeholder="e.g. Acme Grand Hotel"
            :class="[
              'w-full h-10 px-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 transition-all',
              accent.ring
            ]"
          />
        </div>

        <!-- Authorized Signatory Name -->
        <div class="space-y-1.5">
          <div class="h-5 flex items-center justify-between">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
              {{ agency.signatoryLabel }} <span v-if="agency.signatoryPicker" class="text-rose-500">*</span>
            </label>
          </div>

          <CSelect
            v-if="agency.signatoryPicker"
            v-model="company.employername"
            :options="signatoryOptions"
            placeholder="Search & Select Authorized Employee..."
            :searchable="true"
            :clearable="true"
            @change="selectSignatory"
          />
          <input
            v-else
            v-model="company.employername"
            type="text"
            placeholder="e.g. Maria Santos-Cruz"
            :class="[
              'w-full h-10 px-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 text-slate-900 dark:text-white text-sm font-semibold focus:outline-none focus:ring-2 transition-all',
              accent.ring
            ]"
          />
          <p v-if="agency.signatoryPicker" class="text-[11px] text-slate-500 dark:text-slate-400">
            Selecting an executive or department head auto-fills their official position.
          </p>
        </div>

        <!-- Authorized Signatory Title / Position (auto-filled, read-only) -->
        <div v-if="agency.signatoryPicker" class="space-y-1.5">
          <div class="h-5 flex items-center justify-between">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
              Authorized Signatory Title / Position
            </label>
            <span :class="['inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full border', accent.chip]">
              <i class="mdi mdi-lock-outline text-xs"></i>
              <span>Auto-Synced</span>
            </span>
          </div>
          <div class="relative min-h-[40px]">
            <i :class="['mdi mdi-badge-account-horizontal-outline absolute left-3 top-1/2 -translate-y-1/2 text-base font-bold pointer-events-none', accent.text]"></i>
            <input
              :value="company.signatory_position || 'Auto-filled upon selecting signatory'"
              type="text"
              disabled
              readonly
              :class="[
                'w-full min-h-[40px] h-[40px] pl-9 pr-3.5 rounded-lg border text-sm font-bold shadow-xs cursor-not-allowed select-none transition-all',
                accent.readonly
              ]"
            />
          </div>
          <p class="text-[11px] text-slate-500 dark:text-slate-400">
            Auto-synced directly from the selected signatory's official position record.
          </p>
        </div>
      </div>
    </div>

    <!-- Bottom Save Action Bar -->
    <div class="sticky bottom-6 z-40 bg-white/90 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700/80 rounded-2xl p-4 shadow-xl backdrop-blur-md flex items-center justify-between">
      <div class="flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300">
        <i :class="['mdi mdi-information-outline text-base', accent.text]"></i>
        <span>{{ agency.footerNote }}</span>
      </div>
      <button
        type="button"
        @click="saveDetails"
        :disabled="isSaving"
        :class="[
          'inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-xs font-bold transition-colors shadow-sm cursor-pointer disabled:opacity-50',
          accent.button
        ]"
      >
        <i :class="['mdi text-base', isSaving ? 'mdi-loading mdi-spin' : 'mdi-check-all']"></i>
        <span>{{ isSaving ? 'Saving...' : agency.saveLabel }}</span>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import CSelect from '@/src/components/select/CSelect.vue';
import { useEmployerDetails } from '../composables/useEmployerDetails';
import type { EmployerAccent, EmployerAgencyConfig } from '../types/types.employer_details';

const props = defineProps<{ agency: EmployerAgencyConfig }>();

const { isLoading, isSaving, toastMessage, company, signatoryOptions, selectSignatory, saveDetails } =
  useEmployerDetails();

/**
 * Full Tailwind class strings per accent. They MUST stay literal — the JIT
 * compiler cannot resolve interpolated class names like `bg-${accent}-600`.
 */
const ACCENTS: Record<EmployerAccent, Record<string, string>> = {
  blue: {
    text: 'text-blue-600 dark:text-blue-400',
    ring: 'focus:ring-blue-500/50 focus:border-blue-500',
    panel: 'border-blue-200/70 dark:border-blue-900/50 bg-blue-50/30 dark:bg-blue-950/20',
    badge: 'bg-blue-50 dark:bg-blue-950 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800',
    chip: 'bg-blue-100 dark:bg-blue-950/80 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800',
    readonly: 'bg-blue-50/60 dark:bg-slate-900/90 border-blue-200/80 dark:border-blue-800/60 text-blue-950 dark:text-blue-200',
    button: 'bg-blue-600 hover:bg-blue-500',
  },
  cyan: {
    text: 'text-cyan-600 dark:text-cyan-400',
    ring: 'focus:ring-cyan-500/50 focus:border-cyan-500',
    panel: 'border-cyan-200/70 dark:border-cyan-900/50 bg-cyan-50/30 dark:bg-cyan-950/20',
    badge: 'bg-cyan-50 dark:bg-cyan-950 text-cyan-700 dark:text-cyan-300 border-cyan-200 dark:border-cyan-800',
    chip: 'bg-cyan-100 dark:bg-cyan-950/80 text-cyan-700 dark:text-cyan-300 border-cyan-200 dark:border-cyan-800',
    readonly: 'bg-cyan-50/60 dark:bg-slate-900/90 border-cyan-200/80 dark:border-cyan-800/60 text-cyan-950 dark:text-cyan-200',
    button: 'bg-cyan-600 hover:bg-cyan-500',
  },
  emerald: {
    text: 'text-emerald-600 dark:text-emerald-400',
    ring: 'focus:ring-emerald-500/50 focus:border-emerald-500',
    panel: 'border-emerald-200/70 dark:border-emerald-900/50 bg-emerald-50/30 dark:bg-emerald-950/20',
    badge: 'bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
    chip: 'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
    readonly: 'bg-emerald-50/60 dark:bg-slate-900/90 border-emerald-200/80 dark:border-emerald-800/60 text-emerald-950 dark:text-emerald-200',
    button: 'bg-emerald-600 hover:bg-emerald-500',
  },
  amber: {
    text: 'text-amber-600 dark:text-amber-400',
    ring: 'focus:ring-amber-500/50 focus:border-amber-500',
    panel: 'border-amber-200/70 dark:border-amber-900/50 bg-amber-50/30 dark:bg-amber-950/20',
    badge: 'bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800',
    chip: 'bg-amber-100 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800',
    readonly: 'bg-amber-50/60 dark:bg-slate-900/90 border-amber-200/80 dark:border-amber-800/60 text-amber-950 dark:text-amber-200',
    button: 'bg-amber-600 hover:bg-amber-500',
  },
};

const accent = computed(() => ACCENTS[props.agency.accent]);
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(10px);
}
</style>
