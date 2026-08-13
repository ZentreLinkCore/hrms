<template>
  <div
    class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 bg-slate-50/40 dark:bg-slate-900/10 min-h-screen">

    <!-- 1. Header Banner component -->
    <CompensationHeader :activeTab="activeTab" @open-modal="isModalOpen = true" />

    <!-- 2. Dashboard View Content Cards -->
    <div v-if="isLoading && !compensation" class="flex-1 flex flex-col items-center justify-center py-16 space-y-3">
      <i class="mdi mdi-loading mdi-spin text-4xl text-amber-600 dark:text-amber-400"></i>
      <p class="text-xs font-bold text-slate-400 dark:text-slate-500">Retrieving compensation records...</p>
    </div>

    <div v-else class="space-y-6 flex-1 flex flex-col">
      <!-- Tabs Navigation Selector -->
      <div class="flex border-b border-slate-200 dark:border-slate-700/80 gap-6">
        <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id"
          class="pb-3.5 text-xs font-black uppercase tracking-wider relative transition-all duration-200 border-none bg-transparent cursor-pointer"
          :class="activeTab === tab.id ? 'text-amber-600 dark:text-amber-400 font-extrabold' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-300'">
          <span class="flex items-center gap-2">
            <i class="mdi text-base" :class="tab.icon"></i>
            {{ tab.name }}
          </span>
          <div v-if="activeTab === tab.id"
            class="absolute bottom-0 left-0 w-full h-0.5 bg-amber-600 dark:bg-amber-400 rounded-full"></div>
        </button>
      </div>

      <!-- TAB 1: SALARY STRUCTURE & CONTRIBUTIONS -->
      <div v-if="activeTab === 'salary' && compensation" class="space-y-6">

        <!-- Metrics Row -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
          <!-- Basic Base Salary -->
          <div
            class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
            <div
              class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 border border-amber-500/10">
              <i class="mdi mdi-cash text-xl"></i>
            </div>
            <div class="min-w-0">
              <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
                {{ formatCurrency(compensation.salary.basic_salary) }}
              </p>
              <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">Basic Base Salary</p>
            </div>
          </div>

          <!-- Gross Salary -->
          <div
            class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
            <div
              class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 border border-blue-500/10">
              <i class="mdi mdi-calculator text-xl"></i>
            </div>
            <div class="min-w-0">
              <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
                {{ formatCurrency(compensation.salary.gross_salary) }}
              </p>
              <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">Gross Pay / Month</p>
            </div>
          </div>

          <!-- Total Allowances -->
          <div
            class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
            <div
              class="w-10 h-10 rounded-xl bg-orange-500/10 dark:bg-orange-500/20 text-orange-600 dark:text-orange-400 flex items-center justify-center shrink-0 border border-orange-500/10">
              <i class="mdi mdi-gift-outline text-xl"></i>
            </div>
            <div class="min-w-0">
              <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
                {{ formatCurrency(compensation.salary.allowance_total) }}
              </p>
              <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">Recurring Allowances</p>
            </div>
          </div>

          <!-- Estimated Monthly Net -->
          <div
            class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
            <div
              class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/10">
              <i class="mdi mdi-wallet-outline text-xl"></i>
            </div>
            <div class="min-w-0">
              <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
                {{ formatCurrency(compensation.salary.net_salary) }}
              </p>
              <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">Estimated Net Salary</p>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <!-- Left side: Detailed Salary Structure Breakdown -->
          <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-6 space-y-4 lg:col-span-2">
            <h3
              class="text-sm font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 dark:border-slate-700/65 pb-3">
              <i class="mdi mdi-chart-donut text-amber-600 dark:text-amber-400"></i>
              Monthly Compensation Profile
            </h3>
            <div class="space-y-3.5 text-xs">
              <div class="flex justify-between items-center py-1">
                <span class="text-slate-500 dark:text-slate-400 font-bold">Monthly Basic Pay</span>
                <span class="font-extrabold text-slate-900 dark:text-white font-mono">{{ formatCurrency(compensation.salary.basic_salary) }}</span>
              </div>
              <div
                class="flex justify-between items-center px-3 py-2 text-emerald-600 dark:text-emerald-400 bg-emerald-50/30 dark:bg-emerald-950/20 rounded-xl border border-emerald-500/10">
                <span class="font-black">Add: Monthly Allowances</span>
                <span class="font-black font-mono">+ {{ formatCurrency(compensation.salary.allowance_total) }}</span>
              </div>
              <div
                class="flex justify-between items-center px-3 py-2 text-rose-600 dark:text-rose-400 bg-rose-50/30 dark:bg-rose-950/20 rounded-xl border border-rose-500/10">
                <span class="font-black">Subtract: Monthly Statutory Deductions</span>
                <span class="font-black font-mono">- {{ formatCurrency(getTotalDeductions()) }}</span>
              </div>
              <div class="h-[1px] bg-slate-200 dark:bg-slate-700 my-2"></div>
              <div
                class="flex justify-between items-center p-3 bg-slate-50 dark:bg-slate-900/50 rounded-xl border border-slate-200/60 dark:border-slate-700 text-sm">
                <span
                  class="font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider text-[11px]">Estimated Take-Home (Net)</span>
                <span class="text-lg font-black text-amber-600 dark:text-amber-400 font-mono">{{ formatCurrency(compensation.salary.net_salary) }}</span>
              </div>
            </div>
          </div>

          <!-- Right side: Allowance Breakdown -->
          <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-6 space-y-4">
            <h3
              class="text-sm font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 dark:border-slate-700/65 pb-3">
              <i class="mdi mdi-gift-open-outline text-orange-500 dark:text-orange-400"></i>
              Allowances Breakout
            </h3>
            <div class="space-y-3">
              <div v-for="allow in compensation.allowances" :key="allow.id"
                class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 text-xs font-semibold hover:border-slate-200 dark:hover:border-slate-600 transition-colors">
                <div class="flex items-center gap-2.5">
                  <div
                    class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="mdi" :class="getAllowanceIcon(allow.name)"></i>
                  </div>
                  <div>
                    <span class="font-extrabold text-slate-800 dark:text-slate-200 block">{{ allow.name }}</span>
                    <span class="text-[9px] text-slate-400 block">{{ allow.frequency }}</span>
                  </div>
                </div>
                <span class="font-black text-slate-900 dark:text-white font-mono">{{ formatCurrency(allow.amount) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Government Deductions Section with EE/ER Splits -->
        <div
          class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-6 space-y-5">
          <div>
            <h3
              class="text-sm font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-2">
              <i class="mdi mdi-shield-account-outline text-indigo-600 dark:text-indigo-400"></i>
              Government Statutory Contribution Splits
            </h3>
            <p class="text-xs text-slate-450 dark:text-slate-400 mt-1">Review the monthly premium portions paid by you (EE) vs the company (ER).</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Contribution Cards SSS, PhilHealth, Pag-IBIG -->
            <div v-for="(contrib, name) in compensation.contributions" :key="name"
              class="border border-slate-200/80 dark:border-slate-700 bg-slate-50/40 dark:bg-slate-900/30 rounded-2xl p-5 space-y-4">
              <div class="flex items-center justify-between border-b border-slate-200/60 dark:border-slate-700/80 pb-3">
                <span
                  class="text-xs font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-1.5 font-mono">
                  <i class="mdi text-base text-indigo-500" :class="getContributionIcon(name)"></i>
                  {{ getContributionLabel(name) }}
                </span>
                <span class="text-xs font-black text-slate-800 dark:text-white font-mono">
                  {{ formatCurrency(contrib.total) }}
                </span>
              </div>

              <!-- EE/ER Splits Progress Bar layout -->
              <div class="space-y-3 text-xs">
                <div class="flex justify-between items-center">
                  <span class="text-slate-500 dark:text-slate-400 font-bold">Employee Share (EE):</span>
                  <span class="font-extrabold text-slate-800 dark:text-slate-200 font-mono">{{ formatCurrency(contrib.employee) }}</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-slate-500 dark:text-slate-400 font-bold">Employer Share (ER):</span>
                  <span class="font-extrabold text-slate-800 dark:text-slate-200 font-mono">{{ formatCurrency(contrib.employer) }}</span>
                </div>

                <!-- Graphic bar showing ratio -->
                <div
                  class="w-full h-2 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden flex mt-2 shadow-inner">
                  <div class="h-full bg-indigo-500 transition-all duration-300"
                    :style="{ width: getShareRatio(contrib.employee, contrib.total) + '%' }" title="Employee portion">
                  </div>
                  <div class="h-full bg-emerald-500 transition-all duration-300"
                    :style="{ width: getShareRatio(contrib.employer, contrib.total) + '%' }" title="Employer portion">
                  </div>
                </div>

                <div class="flex items-center justify-between text-[9px] text-slate-400 font-semibold pt-1">
                  <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span> EE Share ({{ getShareRatio(contrib.employee, contrib.total).toFixed(0) }}%)</span>
                  <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> ER Share ({{ getShareRatio(contrib.employer, contrib.total).toFixed(0) }}%)</span>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- TAB 2: HEALTH & LIFE INSURANCE DETAILS -->
      <div v-else-if="activeTab === 'benefits' && compensation" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: HMO coverage, maximum benefit limit, and policy summary -->
        <div class="lg:col-span-1 space-y-6">

          <!-- HMO Health Insurance Cover -->
          <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-6 space-y-4">
            <h3
              class="text-sm font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 dark:border-slate-700/80 pb-3">
              <i class="mdi mdi-hospital-box-outline text-rose-500"></i>
              HMO Health Insurance
            </h3>

            <template v-if="compensation.hmo">
              <div class="space-y-4 text-xs">
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Provider & Plan</span>
                  <span class="font-extrabold text-slate-800 dark:text-slate-200 text-sm block">{{ compensation.hmo.plan_name }}</span>
                </div>

                <div class="grid grid-cols-2 gap-4 border-t border-b border-slate-100 dark:border-slate-700/85 py-3">
                  <div class="space-y-0.5">
                    <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Member ID</span>
                    <span class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                      <i class="mdi mdi-card-account-details-outline shrink-0 text-amber-500"></i>
                      {{ compensation.hmo.member_id }}
                    </span>
                  </div>
                  <div class="space-y-0.5">
                    <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Enrollment Type</span>
                    <span class="font-extrabold text-slate-800 dark:text-slate-300">{{ compensation.hmo.coverage }}</span>
                  </div>
                </div>

                <!-- MBL Progress bar -->
                <div class="space-y-1.5 pt-1">
                  <div class="flex justify-between items-center font-bold">
                    <span class="text-slate-450 block text-[9px] uppercase tracking-wide">Max Benefit Limit (MBL)</span>
                    <span class="text-emerald-500 font-mono">{{ formatCurrency(compensation.hmo.max_limit) }} / yr</span>
                  </div>
                  <div class="w-full h-2.5 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden shadow-inner">
                    <div class="h-full bg-emerald-500 rounded-full w-full"></div>
                  </div>
                  <span class="text-[9px] text-slate-400 block mt-1">100% of maximum benefit limit currently available.</span>
                </div>
              </div>
            </template>
            <div v-else class="flex flex-col items-center justify-center py-6 text-center gap-2">
              <i class="mdi mdi-hospital-box-outline text-3xl text-slate-300 dark:text-slate-600"></i>
              <p class="text-xs text-slate-400 dark:text-slate-500">No HMO enrollment on record.<br>Please contact HR for details.</p>
            </div>
          </div>

          <!-- Life Insurance Policies -->
          <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-6 space-y-4">
            <h3
              class="text-sm font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 dark:border-slate-700/80 pb-3">
              <i class="mdi mdi-heart-pulse text-amber-600 dark:text-amber-400"></i>
              Group Life Insurance
            </h3>

            <template v-if="compensation.insurance">
              <div class="space-y-3.5 text-xs">
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Insurance Provider</span>
                  <span class="font-extrabold text-slate-800 dark:text-slate-200 text-sm block">{{ compensation.insurance.provider }}</span>
                </div>

                <div class="grid grid-cols-2 gap-4 border-t border-slate-100 dark:border-slate-700/85 pt-3 pb-1">
                  <div class="space-y-0.5">
                    <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Policy ID</span>
                    <span class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                      <i class="mdi mdi-shield-key-outline shrink-0 text-amber-500"></i>
                      {{ compensation.insurance.policy_id }}
                    </span>
                  </div>
                  <div class="space-y-0.5">
                    <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Date Enrolled</span>
                    <span class="font-extrabold text-slate-800 dark:text-slate-300">{{ formatDate(compensation.insurance.enrolled_date) }}</span>
                  </div>
                </div>

                <div
                  class="p-3.5 bg-amber-500/5 dark:bg-amber-500/10 rounded-xl border border-amber-500/10 dark:border-amber-500/20">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Total Coverage Sum Insured</span>
                  <span class="text-lg font-black text-amber-600 dark:text-amber-400 block mt-0.5 font-mono">{{ formatCurrency(compensation.insurance.coverage_amount) }}</span>
                </div>

                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Designated Beneficiary</span>
                  <span class="font-bold text-slate-600 dark:text-slate-400 italic block">{{ compensation.insurance.beneficiaries }}</span>
                </div>
              </div>
            </template>
            <div v-else class="flex flex-col items-center justify-center py-6 text-center gap-2">
              <i class="mdi mdi-heart-pulse text-3xl text-slate-300 dark:text-slate-600"></i>
              <p class="text-xs text-slate-400 dark:text-slate-500">No insurance policy on record.<br>Please contact HR for details.</p>
            </div>
          </div>

        </div>

        <!-- Right Column: Active Benefits Package & HMO Dependents -->
        <div class="lg:col-span-2 space-y-6">

          <!-- Enrolled Benefits Package Card -->
          <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/80 pb-3">
              <div>
                <h3 class="text-sm font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-2">
                  <i class="mdi mdi-package-variant-closed text-amber-600 dark:text-amber-400"></i>
                  Enrolled Benefits Package
                </h3>
                <p class="text-xs text-slate-400 dark:text-slate-400 mt-1">Company-provided employee benefits, perks, and entitlement programs.</p>
              </div>
              <span class="text-[10px] font-black px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 uppercase tracking-wider border border-emerald-500/20">
                {{ compensation.benefits?.length ?? 0 }} Enrolled
              </span>
            </div>

            <div v-if="compensation.benefits && compensation.benefits.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
              <div
                v-for="benefit in compensation.benefits"
                :key="benefit.id"
                class="flex items-center gap-3.5 p-3.5 rounded-xl border border-slate-200/70 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 hover:border-amber-500/40 transition-colors"
              >
                <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                  <i class="mdi text-lg" :class="getBenefitIcon(benefit.code, benefit.icon)"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <span class="font-extrabold text-xs text-slate-800 dark:text-slate-200 block truncate">{{ benefit.name }}</span>
                  <span class="text-[10px] text-slate-400 font-mono block">Code: {{ benefit.code }}</span>
                </div>
                <StatusBadge status="active" customLabel="Enrolled" />
              </div>
            </div>
            <div v-else class="py-6 text-center text-xs text-slate-400 dark:text-slate-500">
              No active benefit package assigned to your employee account.
            </div>
          </div>

          <!-- HMO Dependent Lines -->
          <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col h-fit">
            <div class="p-6 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
              <div>
                <h3
                  class="text-sm font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-2">
                  <i class="mdi mdi-account-group-outline text-amber-600 dark:text-amber-400"></i>
                  HMO Dependent Lines
                </h3>
                <p class="text-xs text-slate-400 dark:text-slate-400 mt-1">Review the details and active validation status of your dependents coverage.</p>
              </div>
              <span
                class="text-[10px] font-black px-2.5 py-0.5 rounded-full bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 uppercase tracking-wider border border-amber-500/20">
                {{ compensation.hmo?.dependents?.length ?? 0 }} Enrolled
              </span>
            </div>

            <div
              class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
              @mousedown="startDrag">
              <table class="w-full border-collapse text-left">
                <thead>
                  <tr
                    class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 text-[10px] uppercase font-bold text-slate-400 dark:text-slate-400 tracking-wider">
                    <th class="px-6 py-4.5">Dependent Name</th>
                    <th class="px-6 py-4.5">Relationship</th>
                    <th class="px-6 py-4.5 text-center">Enrollment Date</th>
                    <th class="px-6 py-4.5 text-center">Status</th>
                  </tr>
                </thead>
                <tbody
                  class="divide-y divide-slate-200 dark:divide-slate-700/80 text-xs font-semibold text-slate-750 dark:text-slate-300">
                  <tr v-for="dep in (compensation.hmo?.dependents ?? [])" :key="dep.name"
                    class="hover:bg-slate-50/40 dark:hover:bg-slate-700/30 transition-colors">
                    <td class="px-6 py-4.5 whitespace-nowrap font-black text-slate-800 dark:text-slate-200">{{ dep.name }}</td>
                    <td class="px-6 py-4.5 whitespace-nowrap font-bold text-slate-600 dark:text-slate-400">{{ dep.relationship }}</td>
                    <td class="px-6 py-4.5 whitespace-nowrap text-center text-slate-500 font-mono">{{ formatDate(dep.enrolled_date) }}</td>
                    <td class="px-6 py-4.5 whitespace-nowrap text-center">
                      <StatusBadge :status="dep.status.toLowerCase()" :customLabel="dep.status" />
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>

      <!-- TAB 3: REIMBURSEMENTS & BENEFIT CLAIMS -->
      <div v-else-if="activeTab === 'claims'" class="space-y-6 flex-1 flex flex-col">

        <!-- Filter Toolbar -->
        <div
          class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
          <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

            <div class="flex flex-wrap items-center gap-3 flex-1">
              <!-- Search query -->
              <div class="relative w-full sm:max-w-xs">
                <input type="text" v-model="searchInput" placeholder="Search claim ID or description..."
                  class="w-full pl-9 pr-4 py-2 text-xs font-semibold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all text-slate-800 dark:text-slate-200 placeholder-slate-400" />
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                  <i class="mdi mdi-magnify text-base"></i>
                </div>
              </div>

              <!-- Type select filter using global CSelect -->
              <div class="w-full sm:w-48">
                <CSelect
                  v-model="selectedType"
                  :options="benefitTypeOptions"
                  placeholder="All Benefit Types"
                  :clearable="true"
                  :searchable="false"
                  class="text-xs font-semibold"
                />
              </div>

              <!-- Status select filter using global CSelect -->
              <div class="w-full sm:w-40">
                <CSelect
                  v-model="selectedStatus"
                  :options="statusFilterOptions"
                  placeholder="All Statuses"
                  :clearable="true"
                  :searchable="false"
                  class="text-xs font-semibold"
                />
              </div>

              <!-- Reset Filters -->
              <button v-if="searchInput || selectedStatus !== '' || selectedType !== ''" @click="clearFilters"
                class="px-3.5 py-2 text-xs font-bold text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/30 rounded-xl transition-all flex items-center gap-1.5 cursor-pointer border-none bg-transparent">
                <i class="mdi mdi-filter-remove-outline text-sm"></i>
                <span>Clear Filters</span>
              </button>
            </div>

            <!-- Page counts -->
            <div class="text-[11px] font-bold text-slate-400 dark:text-slate-500 shrink-0 font-mono">
              Showing {{ paginationData.from }} - {{ paginationData.to }} of {{ paginationData.total }} claim(s)
            </div>
          </div>
        </div>

        <!-- Claims List Box -->
        <div
          class="relative bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex-1 flex flex-col min-h-[350px]">

          <!-- Existing Global LoadingState applied -->
          <LoadingState :isVisible="isLoading" message="Retrieving claims list..." :absolute="true" />

          <!-- Reused Global EmptyState component -->
          <EmptyState
            v-if="!isLoading && filteredClaims.length === 0"
            title="No reimbursement claims filed"
            description="We couldn't find any benefit reimbursement applications matching your current filter settings."
            icon="mdi mdi-receipt-outline"
            :showAction="true"
            :actionText="searchInput || selectedStatus !== '' || selectedType !== '' ? 'Clear Filters' : 'File Claim'"
            :actionIcon="searchInput || selectedStatus !== '' || selectedType !== '' ? 'mdi mdi-filter-remove-outline' : 'mdi mdi-plus'"
            @action="searchInput || selectedStatus !== '' || selectedType !== '' ? clearFilters() : (isModalOpen = true)"
          />

          <!-- Claims list Table -->
          <div v-else-if="!isLoading" class="flex-1 flex flex-col justify-between">
            <div
              class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
              @mousedown="startDrag">
              <table class="w-full border-collapse text-left">
                <thead>
                  <tr
                    class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 text-[10px] uppercase font-bold text-slate-400 dark:text-slate-400 tracking-wider">

                    <th @click="toggleSort('id')"
                      class="px-6 py-4.5 cursor-pointer hover:text-slate-700 dark:hover:text-slate-200 transition-colors">
                      <div class="flex items-center gap-1">
                        <span>Claim ID</span>
                        <i class="mdi text-xs" :class="getSortIcon('id')"></i>
                      </div>
                    </th>

                    <th @click="toggleSort('claim_type')"
                      class="px-6 py-4.5 cursor-pointer hover:text-slate-700 dark:hover:text-slate-200 transition-colors">
                      <div class="flex items-center gap-1">
                        <span>Type & Details</span>
                        <i class="mdi text-xs" :class="getSortIcon('claim_type')"></i>
                      </div>
                    </th>

                    <th @click="toggleSort('amount')"
                      class="px-6 py-4.5 cursor-pointer hover:text-slate-700 dark:hover:text-slate-200 transition-colors text-right">
                      <div class="flex items-center justify-end gap-1">
                        <span>Amount Claimed</span>
                        <i class="mdi text-xs" :class="getSortIcon('amount')"></i>
                      </div>
                    </th>

                    <th @click="toggleSort('date_filed')"
                      class="px-6 py-4.5 cursor-pointer hover:text-slate-700 dark:hover:text-slate-200 transition-colors text-center">
                      <div class="flex items-center justify-center gap-1">
                        <span>Filing Date</span>
                        <i class="mdi text-xs" :class="getSortIcon('date_filed')"></i>
                      </div>
                    </th>

                    <th @click="toggleSort('status')"
                      class="px-6 py-4.5 cursor-pointer hover:text-slate-700 dark:hover:text-slate-200 transition-colors text-center">
                      <div class="flex items-center justify-center gap-1">
                        <span>Status</span>
                        <i class="mdi text-xs" :class="getSortIcon('status')"></i>
                      </div>
                    </th>

                    <th class="px-6 py-4.5 text-center">Details</th>
                  </tr>
                </thead>
                <tbody
                  class="divide-y divide-slate-200 dark:divide-slate-700/80 text-xs font-semibold text-slate-700 dark:text-slate-300">
                  <template v-for="claim in paginatedClaims" :key="claim.id">
                    <tr class="hover:bg-slate-50/40 dark:hover:bg-slate-700/30 transition-colors">
                      <!-- Claim ID -->
                      <td class="px-6 py-4.5 whitespace-nowrap">
                        <span class="font-mono text-xs font-bold text-amber-700 dark:text-amber-400 flex items-center gap-1.5">
                          <i class="mdi mdi-pound shrink-0 text-amber-500"></i>
                          {{ claim.id }}
                        </span>
                      </td>

                      <!-- Type and Description -->
                      <td class="px-6 py-4.5 max-w-xs">
                        <span class="font-extrabold text-slate-800 dark:text-slate-200 block">{{ claim.claim_type }}</span>
                        <span class="text-[10px] text-slate-400 block truncate mt-0.5" :title="claim.description">{{ claim.description }}</span>
                      </td>

                      <!-- Amount -->
                      <td class="px-6 py-4.5 text-right font-black whitespace-nowrap font-mono text-slate-900 dark:text-white">
                        {{ formatCurrency(claim.amount) }}
                      </td>

                      <!-- Date Filed -->
                      <td class="px-6 py-4.5 text-center text-slate-500 font-mono whitespace-nowrap">
                        {{ formatDate(claim.date_filed) }}
                      </td>

                      <!-- Status Badge using Global StatusBadge component -->
                      <td class="px-6 py-4.5 text-center whitespace-nowrap">
                        <StatusBadge :status="getClaimStatusKey(claim.status)" :customLabel="getClaimStatusLabel(claim.status)" />
                      </td>

                      <!-- Action click -->
                      <td class="px-6 py-4.5 text-center whitespace-nowrap">
                        <button @click="toggleClaimDetails(claim.id)"
                          class="p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-400 hover:text-amber-600 dark:hover:text-amber-400 transition-colors cursor-pointer border-none bg-transparent">
                          <i class="mdi text-base"
                            :class="expandedClaimId === claim.id ? 'mdi-chevron-up' : 'mdi-chevron-down'"></i>
                        </button>
                      </td>
                    </tr>

                    <!-- Collapsed Details row -->
                    <tr v-if="expandedClaimId === claim.id" class="bg-slate-50/70 dark:bg-slate-900/40">
                      <td colspan="6" class="px-8 py-5 border-t border-b border-slate-200 dark:border-slate-700">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">

                          <!-- Col 1: Summary -->
                          <div class="space-y-1.5 border-r border-slate-200 dark:border-slate-700/80 pr-6 col-span-1">
                            <p
                              class="font-extrabold text-[10px] text-slate-400 dark:text-slate-400 uppercase tracking-wider">
                              Filing Details</p>
                            <div class="space-y-1 mt-2 text-slate-600 dark:text-slate-400">
                              <p><span class="font-bold">Date Processed:</span> {{ claim.status === 0 ? 'Pending Evaluation' : formatDate(claim.date_filed) }}</p>
                              <p><span class="font-bold">Claim Limit Category:</span> HMO Benefit Policy</p>
                            </div>
                          </div>

                          <!-- Col 2: Text description -->
                          <div class="space-y-1.5 border-r border-slate-200 dark:border-slate-700/80 pr-6 col-span-1">
                            <p
                              class="font-extrabold text-[10px] text-slate-400 dark:text-slate-400 uppercase tracking-wider">
                              Invoice Purpose</p>
                            <p class="text-slate-600 dark:text-slate-300 font-semibold italic mt-1.5 leading-relaxed">
                              "{{ claim.description }}"
                            </p>
                          </div>

                          <!-- Col 3: Attached receipt links -->
                          <div class="space-y-1.5">
                            <p
                              class="font-extrabold text-[10px] text-slate-400 dark:text-slate-400 uppercase tracking-wider">
                              Attached Proof of Payment</p>
                            <div v-if="claim.receipt" class="mt-2.5">
                              <a href="#" @click.prevent
                                class="inline-flex items-center gap-2 p-2 rounded-lg bg-white hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition-colors text-slate-700 dark:text-slate-300 font-bold max-w-xs">
                                <i class="mdi mdi-file-pdf-box text-red-500 text-base"
                                  v-if="claim.receipt.endsWith('.pdf')"></i>
                                <i class="mdi mdi-file-image text-blue-500 text-base" v-else></i>
                                <span class="truncate pr-2" :title="claim.receipt">{{ claim.receipt }}</span>
                              </a>
                            </div>
                            <div v-else class="text-slate-400 dark:text-slate-500 italic font-semibold mt-1">
                              No receipts uploaded.
                            </div>
                          </div>

                        </div>
                      </td>
                    </tr>
                  </template>
                </tbody>
              </table>
            </div>

            <!-- Reused Global Pagination component -->
            <div class="px-6 border-t border-slate-100 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/20">
              <Pagination :data="paginationData" :currentPage="currentPage" :totalPages="totalPages"
                :isLoading="isLoading" @page-changed="currentPage = $event" />
            </div>
          </div>

        </div>

      </div>

    </div>

    <!-- Floating action button for mobile filing -->
    <div class="lg:hidden fixed bottom-6 right-6 z-40" v-if="activeTab === 'claims'">
      <button type="button" @click="isModalOpen = true"
        class="w-12 h-12 rounded-full bg-amber-600 hover:bg-amber-500 active:bg-amber-700 text-white flex items-center justify-center shadow-lg shadow-amber-500/30 cursor-pointer border-none">
        <i class="mdi mdi-plus text-2xl font-bold"></i>
      </button>
    </div>

    <!-- Claim Filing Modal -->
    <ClaimReimbursementModal :show="isModalOpen" @update:show="isModalOpen = $event" :formData="formData"
      :formErrors="formErrors" :isSubmitting="isSubmitting" @add-docs="addClaimDocuments"
      @remove-doc="removeClaimDocument" @reset="resetForm" @submit="submitClaim" />
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from "vue";
import CompensationHeader from "../components/CompensationHeader.vue";
import ClaimReimbursementModal from "../components/ClaimReimbursementModal.vue";
import { useCompensationBenefits } from "../composables/useCompensationBenefits";

// Import global utilities
import { formatCurrency } from "@/src/utils/currency";
import { formatDate } from "@/src/utils/dateFormatter";

// Import existing global components
import LoadingState from "@/src/components/LoadingState.vue";
import Pagination from "@/src/components/Pagination.vue";
import EmptyState from "@/src/components/EmptyState.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import CSelect from "@/src/components/select/CSelect.vue";

const {
  activeTab,
  isLoading,
  compensation,
  claims,
  searchInput,
  searchQuery,
  selectedStatus,
  selectedType,
  sortBy,
  sortDesc,
  currentPage,
  totalPages,
  paginationData,
  toggleSort,
  clearFilters,

  isModalOpen,
  isSubmitting,
  formData,
  formErrors,
  addClaimDocuments,
  removeClaimDocument,
  resetForm,
  submitClaim,
  fetchCompensationData,
  fetchClaims,
  filteredClaims,
  paginatedClaims
} = useCompensationBenefits();

const tabs = [
  { id: "salary", name: "Salary & Contributions", icon: "mdi-chart-donut" },
  { id: "benefits", name: "Health & Coverages", icon: "mdi-hospital-box-outline" },
  { id: "claims", name: "Reimbursements & Claims", icon: "mdi-receipt" }
];

const benefitTypeOptions = [
  { value: "", label: "All Benefit Types" },
  { value: "Medical Reimbursement", label: "Medical Reimbursement" },
  { value: "Dental Claim", label: "Dental Claim" },
  { value: "Optical Claim", label: "Optical Claim" },
  { value: "Wellness Benefit", label: "Wellness Benefit" }
];

const statusFilterOptions = [
  { value: "", label: "All Statuses" },
  { value: "0", label: "Pending" },
  { value: "1", label: "Approved" },
  { value: "2", label: "Rejected" }
];

const expandedClaimId = ref(null);

// Table drag-to-scroll functionality
const isDraggingTable = ref(false);
const startX = ref(0);
const scrollLeft = ref(0);
let activeTableEl = null;

function startDrag(e) {
  const target = e.currentTarget;
  if (!target) return;
  isDraggingTable.value = true;
  activeTableEl = target;
  startX.value = e.pageX - target.offsetLeft;
  scrollLeft.value = target.scrollLeft;
  window.addEventListener("mousemove", onMouseMove);
  window.addEventListener("mouseup", stopDrag);
}

function onMouseMove(e) {
  if (!isDraggingTable.value || !activeTableEl) return;
  e.preventDefault();
  const x = e.pageX - activeTableEl.offsetLeft;
  const walk = (x - startX.value) * 1.5;
  activeTableEl.scrollLeft = scrollLeft.value - walk;
}

function stopDrag() {
  isDraggingTable.value = false;
  activeTableEl = null;
  window.removeEventListener("mousemove", onMouseMove);
  window.removeEventListener("mouseup", stopDrag);
}

onMounted(() => {
  fetchCompensationData();
});

onUnmounted(() => {
  stopDrag();
});

// Watch tabs to fetch claim entries when switching
watch(activeTab, (tabId) => {
  if (tabId === "claims" && claims.value.length === 0) {
    fetchClaims();
  }
});

function toggleClaimDetails(id) {
  if (expandedClaimId.value === id) {
    expandedClaimId.value = null;
  } else {
    expandedClaimId.value = id;
  }
}

function getTotalDeductions() {
  if (!compensation.value) return 0;
  const contribs = compensation.value.contributions;
  return contribs.sss.employee + contribs.philhealth.employee + contribs.pagibig.employee;
}

function getShareRatio(share, total) {
  if (!total) return 0;
  return (share / total) * 100;
}

// Allowance Icon mapping
function getAllowanceIcon(name) {
  if (name.includes("Rice")) return "mdi-food-variant";
  if (name.includes("Meal")) return "mdi-silverware-fork-knife";
  if (name.includes("Clothing")) return "mdi-tshirt-crew-outline";
  return "mdi-car-side";
}

// Benefit Type Icon mapping
function getBenefitIcon(code, iconStr) {
  if (iconStr && iconStr.startsWith('mdi')) return iconStr;
  const map = {
    HEALTH: 'mdi-hospital-box-outline',
    LIFE: 'mdi-heart-pulse',
    RETIREMENT: 'mdi-piggy-bank-outline',
    STOCK: 'mdi-chart-timeline-variant',
    HMO: 'mdi-medical-bag',
    DENTAL: 'mdi-tooth-outline',
    VISION: 'mdi-eye-outline',
    MEAL: 'mdi-food-outline',
  };
  return map[code] || 'mdi-gift-outline';
}

// Contribution Icons
function getContributionIcon(name) {
  if (name === "sss") return "mdi-shield-check-outline";
  if (name === "philhealth") return "mdi-heart-pulse";
  return "mdi-home-outline";
}

function getContributionLabel(name) {
  if (name === "sss") return "SSS Contribution";
  if (name === "philhealth") return "PhilHealth Premium";
  return "Pag-IBIG Contribution";
}

// Sorting caret icon helper
function getSortIcon(field) {
  if (sortBy.value !== field) return "mdi-arrow-down-up opacity-20";
  return sortDesc.value ? "mdi-arrow-down text-amber-600 dark:text-amber-400 font-bold" : "mdi-arrow-up text-amber-600 dark:text-amber-400 font-bold";
}

// Status badge mapping helper
function getClaimStatusKey(status) {
  if (status === 0) return "pending";
  if (status === 1) return "approved";
  return "rejected";
}

function getClaimStatusLabel(status) {
  if (status === 0) return "Pending";
  if (status === 1) return "Approved";
  return "Rejected";
}
</script>

<style scoped>
.page-content {
  width: 100%;
}
</style>