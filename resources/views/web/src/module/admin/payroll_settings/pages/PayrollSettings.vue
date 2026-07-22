<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none min-h-screen">
    <!-- Header Banner using HRMS System Component -->
    <HeaderBanner portal="admin" :breadcrumbs="[
      { label: 'Admin', link: '/admin/dashboard' },
      { label: 'System Settings' },
      { label: 'Payroll Policy Controls' }
    ]" title="Payroll Policy Controls"
      description="Configure system-level payroll calculation rules, processing cycle modes, and tax behavior."
      icon-class="mdi-tune-vertical">
      <template #actions>
        <button @click="saveSettings" :disabled="isSaving || isLoading"
          class="inline-flex items-center gap-2 rounded-xl bg-white/20 hover:bg-white/30 active:bg-white/40 border border-white/25 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white backdrop-blur-sm transition-all cursor-pointer shadow-sm disabled:opacity-50">
          <i v-if="isSaving" class="fas fa-circle-notch animate-spin"></i>
          <i v-else class="fas fa-save"></i>
          <span>{{ isSaving ? 'Saving...' : 'Save Settings' }}</span>
        </button>
      </template>
    </HeaderBanner>

    <!-- Alert Banners -->
    <div v-if="saveSuccess"
      class="p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-2xl text-emerald-700 dark:text-emerald-300 text-xs font-semibold flex items-center gap-3 shadow-sm">
      <i class="mdi mdi-check-circle text-lg text-emerald-500"></i>
      <span>Policy settings updated successfully. System cache refreshed.</span>
    </div>

    <div v-if="errorMessage"
      class="p-4 bg-rose-500/10 border border-rose-500/30 rounded-2xl text-rose-700 dark:text-rose-300 text-xs font-semibold flex items-center gap-3 shadow-sm">
      <i class="mdi mdi-alert-circle text-lg text-rose-500"></i>
      <span>{{ errorMessage }}</span>
    </div>

    <!-- Loading State -->
    <div v-if="isLoading"
      class="p-16 text-center text-slate-400 dark:text-slate-500 flex flex-col items-center justify-center gap-3">
      <i class="fas fa-circle-notch animate-spin text-2xl text-purple-500"></i>
      <span class="text-xs font-bold uppercase tracking-wider">Loading Policy Settings...</span>
    </div>

    <!-- Settings Options Grid -->
    <div v-else class="space-y-6 max-w-5xl">

      <!-- Card 1: Retro Active Pay Processing Mode -->
      <section
        class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 shadow-sm space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/80 pb-4">
          <div class="flex items-center gap-3">
            <div
              class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center font-bold">
              <i class="mdi mdi-history text-xl"></i>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 dark:text-white">
                Retro Active Pay Processing Mode
              </h2>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Controls whether retroactive salary adjustments are processed as a separate cycle or auto-merged into
                regular payroll runs.
              </p>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
          <!-- Option A: Separate -->
          <div @click="formValues.retro_pay_mode = 'separate'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.retro_pay_mode === 'separate'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-view-headline text-lg"
                  :class="formValues.retro_pay_mode === 'separate' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">Separate Cycle (Default)</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.retro_pay_mode === 'separate' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.retro_pay_mode === 'separate'" class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Shows the <strong class="text-slate-900 dark:text-white">Retro Active</strong> tab in Payroll Processing.
              Allows explicit manual review, batch processing, and dedicated audit log entries under cycle <code
                class="text-purple-600 dark:text-purple-400 font-mono text-[11px]">retro</code>.
            </p>
          </div>

          <!-- Option B: Merged -->
          <div @click="formValues.retro_pay_mode = 'merged'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.retro_pay_mode === 'merged'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-merge text-lg"
                  :class="formValues.retro_pay_mode === 'merged' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">Merged Regular Cycle</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.retro_pay_mode === 'merged' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.retro_pay_mode === 'merged'" class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Hides the Retro Active tab. Backdated differentials are <strong
                class="text-slate-900 dark:text-white">automatically detected and merged</strong> as adjustments
              directly
              into the regular payroll run.
            </p>
          </div>
        </div>
      </section>

      <!-- Card 2: Retro Tax Calculation Method -->
      <section
        class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 shadow-sm space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/80 pb-4">
          <div class="flex items-center gap-3">
            <div
              class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center font-bold">
              <i class="mdi mdi-percent text-xl"></i>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 dark:text-white">
                Retro Pay Tax Calculation Rate
              </h2>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Determines how withholding tax is calculated on retroactive raise differentials.
              </p>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
          <!-- Option A: Flat 10% -->
          <div @click="formValues.retro_tax_method = 'flat_10'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.retro_tax_method === 'flat_10'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-calculator text-lg"
                  :class="formValues.retro_tax_method === 'flat_10' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">Flat 10% Supplemental Tax
                  (Default)</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.retro_tax_method === 'flat_10' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.retro_tax_method === 'flat_10'" class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Applies a standard flat 10% withholding tax rate to retroactive gross back-pay amounts. Recommended for
              supplemental pay calculations.
            </p>
          </div>

          <!-- Option B: Progressive Table -->
          <div @click="formValues.retro_tax_method = 'progressive'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.retro_tax_method === 'progressive'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-table-large text-lg"
                  :class="formValues.retro_tax_method === 'progressive' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">BIR Progressive Tax Bracket</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.retro_tax_method === 'progressive' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.retro_tax_method === 'progressive'" class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Combines retroactive pay into total taxable gross earnings and applies the standard semi-monthly BIR Train
              Law
              progressive tax table.
            </p>
          </div>
        </div>
      </section>

      <!-- Card 3: Standard Monthly Days Divisor -->
      <section
        class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 shadow-sm space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/80 pb-4">
          <div class="flex items-center gap-3">
            <div
              class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center font-bold">
              <i class="mdi mdi-calendar-month text-xl"></i>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 dark:text-white">
                Standard Monthly Working Days Divisor
              </h2>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Fallback daily rate divisor used when an individual employee's <code
                  class="text-purple-600 dark:text-purple-400 font-mono text-[11px]">accountjob.daysmonth</code>
                parameter
                is unspecified.
              </p>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-1">
          <!-- Option A: 26 Days -->
          <div @click="formValues.default_days_per_month = '26'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.default_days_per_month === '26'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-briefcase text-lg"
                  :class="formValues.default_days_per_month === '26' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">26 Days / Month</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.default_days_per_month === '26' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.default_days_per_month === '26'" class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Standard for 6-day work week schedules (313 paid days / 12 months).
            </p>
          </div>

          <!-- Option B: 21.75 Days -->
          <div @click="formValues.default_days_per_month = '21.75'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.default_days_per_month === '21.75'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-office-building text-lg"
                  :class="formValues.default_days_per_month === '21.75' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">21.75 Days / Month</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.default_days_per_month === '21.75' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.default_days_per_month === '21.75'" class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Standard for 5-day work week schedules (261 paid days / 12 months).
            </p>
          </div>

          <!-- Option C: 30 Days -->
          <div @click="formValues.default_days_per_month = '30'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.default_days_per_month === '30'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-calendar text-lg"
                  :class="formValues.default_days_per_month === '30' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">30 Days / Month</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.default_days_per_month === '30' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.default_days_per_month === '30'" class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Flat 30-day calendar basis.
            </p>
          </div>
        </div>
      </section>

      <!-- Card 4: Statutory Deductions Cutoff Timing -->
      <section
        class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-6 shadow-sm space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/80 pb-4">
          <div class="flex items-center gap-3">
            <div
              class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center font-bold">
              <i class="mdi mdi-shield-account text-xl"></i>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 dark:text-white">
                Statutory Contributions Schedule (SSS / PhilHealth / Pag-IBIG)
              </h2>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Default cutoff allocation rule for mandatory government contributions when not overridden per employee.
              </p>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-1">
          <!-- Option A: Split Equal -->
          <div @click="formValues.statutory_deduction_timing = 'split_equal'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.statutory_deduction_timing === 'split_equal'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-call-split text-lg"
                  :class="formValues.statutory_deduction_timing === 'split_equal' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">50/50 Split (Default)</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.statutory_deduction_timing === 'split_equal' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.statutory_deduction_timing === 'split_equal'" class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Splits monthly contributions evenly between 1st half and 2nd half cutoffs.
            </p>
          </div>

          <!-- Option B: 2nd Cutoff -->
          <div @click="formValues.statutory_deduction_timing = 'second_cutoff'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.statutory_deduction_timing === 'second_cutoff'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-arrow-collapse-right text-lg"
                  :class="formValues.statutory_deduction_timing === 'second_cutoff' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">100% on 2nd Cutoff</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.statutory_deduction_timing === 'second_cutoff' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.statutory_deduction_timing === 'second_cutoff'"
                  class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Deducts full monthly contributions on the 2nd half (end-of-month) cutoff.
            </p>
          </div>

          <!-- Option C: 1st Cutoff -->
          <div @click="formValues.statutory_deduction_timing = 'first_cutoff'" :class="[
            'relative p-5 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-3',
            formValues.statutory_deduction_timing === 'first_cutoff'
              ? 'border-purple-600 dark:border-purple-500 bg-purple-50/60 dark:bg-purple-950/40 ring-1 ring-purple-500/30 shadow-sm'
              : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-600'
          ]">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-arrow-collapse-left text-lg"
                  :class="formValues.statutory_deduction_timing === 'first_cutoff' ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500'"></i>
                <span class="font-bold text-sm text-slate-900 dark:text-slate-100">100% on 1st Cutoff</span>
              </div>
              <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                :class="formValues.statutory_deduction_timing === 'first_cutoff' ? 'border-purple-600 bg-purple-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                <i v-if="formValues.statutory_deduction_timing === 'first_cutoff'" class="fas fa-check text-[10px]"></i>
              </div>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
              Deducts full monthly contributions on the 1st half (mid-month) cutoff.
            </p>
          </div>
        </div>
      </section>

    </div>
  </div>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { usePayrollSettings } from '../composables/usePayrollSettings';

const {
  formValues,
  isLoading,
  isSaving,
  saveSuccess,
  errorMessage,
  saveSettings,
} = usePayrollSettings();
</script>
