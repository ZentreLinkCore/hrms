<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none min-h-screen">
    <!-- Header Banner using HRMS System Component -->
    <HeaderBanner portal="admin" :breadcrumbs="[
      { label: 'Admin', link: '/admin/dashboard' },
      { label: 'System Settings' },
      { label: 'Payroll Policy Controls' }
    ]" title="Payroll Policy Controls"
      description="Configure system-level payroll calculation rules, processing cycle modes, and tax behavior."
      icon-class="mdi-tune-vertical" />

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
      <i class="fas fa-circle-notch animate-spin text-2xl text-indigo-600"></i>
      <span class="text-xs font-bold uppercase tracking-wider">Loading Policy Settings...</span>
    </div>

    <!-- Enterprise Admin Settings Layout -->
    <div v-else class="flex flex-col lg:flex-row gap-6 items-start">

      <!-- Admin Sidebar Navigation (Sticky top-6) -->
      <aside class="w-full lg:w-72 sticky top-6 z-10 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-3.5 shadow-sm shrink-0 space-y-4">
        <div>
          <div class="px-3 py-1.5 text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
            Policy Categories
          </div>
          <nav class="space-y-1 mt-1">
            <button @click="activeTab = 'all'" :class="[
              'w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left',
              activeTab === 'all'
                ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30'
                : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60'
            ]">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-view-dashboard-outline text-base" :class="activeTab === 'all' ? 'text-white' : 'text-indigo-600'"></i>
                <span>All Settings</span>
              </div>
              <span :class="[
                'px-2 py-0.5 rounded-full text-[10px] font-bold',
                activeTab === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400'
              ]">5</span>
            </button>

            <button @click="activeTab = 'cycles'" :class="[
              'w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left',
              activeTab === 'cycles'
                ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30'
                : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60'
            ]">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-sync text-base" :class="activeTab === 'cycles' ? 'text-white' : 'text-indigo-600'"></i>
                <span>Processing Cycles</span>
              </div>
              <span :class="[
                'px-2 py-0.5 rounded-full text-[10px] font-bold',
                activeTab === 'cycles' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400'
              ]">2</span>
            </button>

            <button @click="activeTab = 'rates'" :class="[
              'w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left',
              activeTab === 'rates'
                ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30'
                : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60'
            ]">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-calculator text-base" :class="activeTab === 'rates' ? 'text-white' : 'text-indigo-600'"></i>
                <span>Calculations & Rates</span>
              </div>
              <span :class="[
                'px-2 py-0.5 rounded-full text-[10px] font-bold',
                activeTab === 'rates' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400'
              ]">2</span>
            </button>

            <button @click="activeTab = 'statutory'" :class="[
              'w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left',
              activeTab === 'statutory'
                ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-500/30'
                : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60'
            ]">
              <div class="flex items-center gap-2.5">
                <i class="mdi mdi-shield-account text-base" :class="activeTab === 'statutory' ? 'text-white' : 'text-indigo-600'"></i>
                <span>Statutory Timing</span>
              </div>
              <span :class="[
                'px-2 py-0.5 rounded-full text-[10px] font-bold',
                activeTab === 'statutory' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400'
              ]">1</span>
            </button>
          </nav>
        </div>

        <!-- Sticky Sidebar Save Action Card -->
        <div class="pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2">
          <button @click="saveSettings" :disabled="isSaving || isLoading"
            class="w-full flex items-center justify-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white py-2.5 text-xs font-bold uppercase tracking-wider transition-all cursor-pointer shadow-sm shadow-indigo-500/20 disabled:opacity-50">
            <i v-if="isSaving" class="fas fa-circle-notch animate-spin"></i>
            <i v-else class="fas fa-save"></i>
            <span>{{ isSaving ? 'Saving...' : 'Save Settings' }}</span>
          </button>
          <p class="text-[10px] text-center text-slate-400 dark:text-slate-500 font-medium">
            Applies changes globally to HRMS payroll calculations
          </p>
        </div>
      </aside>

      <!-- Main Admin Policy Settings Content -->
      <main class="flex-1 w-full space-y-6">

        <!-- SECTION 1: PROCESSING CYCLES -->
        <section v-if="activeTab === 'all' || activeTab === 'cycles'"
          class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm divide-y divide-slate-100 dark:divide-slate-700/80 overflow-hidden">
          
          <div class="p-6 bg-slate-50/50 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700/80">
            <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
              <i class="mdi mdi-sync text-indigo-600 dark:text-indigo-400 text-lg"></i>
              <span>Payroll Processing Cycle Rules</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
              Define how special pay bonuses and retroactive salary adjustments interact with regular payroll cycles.
            </p>
          </div>

          <!-- Setting Row 1: Special Pay Mode -->
          <div class="p-6 grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-5 space-y-1">
              <label class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                <i class="mdi mdi-gift-outline text-indigo-600 dark:text-indigo-400"></i>
                <span>Special Pay Processing Mode</span>
              </label>
              <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                Choose whether bonus pay runs have their own dedicated off-cycle run and payslips or are automatically folded into regular payroll runs.
              </p>
            </div>

            <div class="xl:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3">
              <!-- Option A: Separate -->
              <div @click="formValues.special_pay_mode = 'separate'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.special_pay_mode === 'separate'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">Separate Off-Cycle Run</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.special_pay_mode === 'separate' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.special_pay_mode === 'separate'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Independent off-cycle run with dedicated bonus payslips.
                </p>
              </div>

              <!-- Option B: Merged -->
              <div @click="formValues.special_pay_mode = 'merged'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.special_pay_mode === 'merged'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">Merged Regular Cycle</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.special_pay_mode === 'merged' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.special_pay_mode === 'merged'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Hides Special Pay route; bonus auto-folds into regular payroll.
                </p>
              </div>
            </div>
          </div>

          <!-- Setting Row 2: Retro Active Pay Mode -->
          <div class="p-6 grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-5 space-y-1">
              <label class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                <i class="mdi mdi-history text-indigo-600 dark:text-indigo-400"></i>
                <span>Retro Active Pay Mode</span>
              </label>
              <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                Controls whether backdated pay adjustments are reviewed as a separate cycle or automatically merged into regular payroll.
              </p>
            </div>

            <div class="xl:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3">
              <!-- Option A: Separate -->
              <div @click="formValues.retro_pay_mode = 'separate'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.retro_pay_mode === 'separate'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">Separate Cycle (Default)</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.retro_pay_mode === 'separate' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.retro_pay_mode === 'separate'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Shows Retro Active tab for manual review & audit logs.
                </p>
              </div>

              <!-- Option B: Merged -->
              <div @click="formValues.retro_pay_mode = 'merged'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.retro_pay_mode === 'merged'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">Merged Regular Cycle</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.retro_pay_mode === 'merged' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.retro_pay_mode === 'merged'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Hides Retro tab; differentials auto-merge into regular run.
                </p>
              </div>
            </div>
          </div>

        </section>

        <!-- SECTION 2: CALCULATIONS & RATES -->
        <section v-if="activeTab === 'all' || activeTab === 'rates'"
          class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm divide-y divide-slate-100 dark:divide-slate-700/80 overflow-hidden">
          
          <div class="p-6 bg-slate-50/50 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700/80">
            <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
              <i class="mdi mdi-calculator text-indigo-600 dark:text-indigo-400 text-lg"></i>
              <span>Calculations & Taxation Rates</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
              Configure withholding tax methods on retroactive pay and standard working days divisors.
            </p>
          </div>

          <!-- Setting Row 3: Retro Tax Rate -->
          <div class="p-6 grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-5 space-y-1">
              <label class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                <i class="mdi mdi-percent text-indigo-600 dark:text-indigo-400"></i>
                <span>Retro Pay Tax Rate</span>
              </label>
              <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                Determines withholding tax rules applied when processing backdated salary raise differentials.
              </p>
            </div>

            <div class="xl:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3">
              <!-- Option A: Flat 10% -->
              <div @click="formValues.retro_tax_method = 'flat_10'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.retro_tax_method === 'flat_10'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">Flat 10% Supplemental Tax</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.retro_tax_method === 'flat_10' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.retro_tax_method === 'flat_10'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Flat 10% rate for supplemental back-pay calculations.
                </p>
              </div>

              <!-- Option B: Progressive -->
              <div @click="formValues.retro_tax_method = 'progressive'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.retro_tax_method === 'progressive'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">BIR Progressive Tax Table</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.retro_tax_method === 'progressive' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.retro_tax_method === 'progressive'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Combines earnings into standard semi-monthly BIR tax table.
                </p>
              </div>
            </div>
          </div>

          <!-- Setting Row 4: Monthly Working Days Divisor -->
          <div class="p-6 grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-5 space-y-1">
              <label class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                <i class="mdi mdi-calendar-month text-indigo-600 dark:text-indigo-400"></i>
                <span>Monthly Days Divisor</span>
              </label>
              <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                Default fallback daily rate divisor used when an individual employee's custom days factor is unassigned.
              </p>
            </div>

            <div class="xl:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-3">
              <!-- 26 Days -->
              <div @click="formValues.default_days_per_month = '26'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.default_days_per_month === '26'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">26 Days</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.default_days_per_month === '26' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.default_days_per_month === '26'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  6-day work week (313 days / year).
                </p>
              </div>

              <!-- 21.75 Days -->
              <div @click="formValues.default_days_per_month = '21.75'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.default_days_per_month === '21.75'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">21.75 Days</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.default_days_per_month === '21.75' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.default_days_per_month === '21.75'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  5-day work week (261 days / year).
                </p>
              </div>

              <!-- 30 Days -->
              <div @click="formValues.default_days_per_month = '30'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.default_days_per_month === '30'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">30 Days</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.default_days_per_month === '30' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.default_days_per_month === '30'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Flat 30-day basis.
                </p>
              </div>
            </div>
          </div>

        </section>

        <!-- SECTION 3: STATUTORY TIMING -->
        <section v-if="activeTab === 'all' || activeTab === 'statutory'"
          class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-sm divide-y divide-slate-100 dark:divide-slate-700/80 overflow-hidden">
          
          <div class="p-6 bg-slate-50/50 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700/80">
            <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
              <i class="mdi mdi-shield-account text-indigo-600 dark:text-indigo-400 text-lg"></i>
              <span>Statutory Contribution Cutoff Schedule</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
              Configure cutoff timing rules for SSS, PhilHealth, and Pag-IBIG employee contributions.
            </p>
          </div>

          <!-- Setting Row 5: Statutory Cutoff Timing -->
          <div class="p-6 grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-5 space-y-1">
              <label class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                <i class="mdi mdi-clock-outline text-indigo-600 dark:text-indigo-400"></i>
                <span>Deduction Allocation Timing</span>
              </label>
              <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                Defines whether statutory monthly deductions are split 50/50 or applied 100% on the 1st or 2nd semi-monthly cutoffs.
              </p>
            </div>

            <div class="xl:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-3">
              <!-- 50/50 Split -->
              <div @click="formValues.statutory_deduction_timing = 'split_equal'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.statutory_deduction_timing === 'split_equal'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">50/50 Split</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.statutory_deduction_timing === 'split_equal' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.statutory_deduction_timing === 'split_equal'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Splits monthly contributions evenly across both cutoffs.
                </p>
              </div>

              <!-- 2nd Cutoff -->
              <div @click="formValues.statutory_deduction_timing = 'second_cutoff'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.statutory_deduction_timing === 'second_cutoff'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">2nd Cutoff Only</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.statutory_deduction_timing === 'second_cutoff' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.statutory_deduction_timing === 'second_cutoff'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Deducts 100% on 2nd half (end-of-month) cutoff.
                </p>
              </div>

              <!-- 1st Cutoff -->
              <div @click="formValues.statutory_deduction_timing = 'first_cutoff'" :class="[
                'relative p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col justify-between space-y-2',
                formValues.statutory_deduction_timing === 'first_cutoff'
                  ? 'border-indigo-600 dark:border-indigo-500 bg-indigo-50/60 dark:bg-indigo-950/40 ring-1 ring-indigo-500/30'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 hover:border-slate-300 dark:hover:border-slate-600'
              ]">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-xs text-slate-900 dark:text-slate-100">1st Cutoff Only</span>
                  <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                    :class="formValues.statutory_deduction_timing === 'first_cutoff' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800'">
                    <i v-if="formValues.statutory_deduction_timing === 'first_cutoff'" class="fas fa-check text-[8px]"></i>
                  </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal">
                  Deducts 100% on 1st half (mid-month) cutoff.
                </p>
              </div>
            </div>
          </div>

        </section>

      </main>

    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { usePayrollSettings } from '../composables/usePayrollSettings';

const activeTab = ref('all');

const {
  formValues,
  isLoading,
  isSaving,
  saveSuccess,
  errorMessage,
  saveSettings,
} = usePayrollSettings();
</script>
