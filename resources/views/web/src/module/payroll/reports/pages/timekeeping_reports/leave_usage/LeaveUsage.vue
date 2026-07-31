<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Leave Usage Data..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Leave Usage Report"
      description="Comprehensive audit of employee leave applications, leave type breakdown, paid vs. unpaid leave days, and balance tracking across pay periods."
      icon-class="mdi-account-arrow-right"
    >
      <template #actions>
        <div class="flex flex-wrap items-center gap-2.5">
          <button
            @click="exportToExcel"
            class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 px-3.5 py-2 text-xs font-bold text-white border border-white/20 backdrop-blur-md transition-all cursor-pointer"
            title="Export to Excel"
          >
            <i class="mdi mdi-file-excel text-emerald-300 text-sm"></i>
            <span>Export Excel</span>
          </button>

          <button
            @click="printReport"
            class="inline-flex items-center gap-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition-all cursor-pointer"
            title="Print Report"
          >
            <i class="mdi mdi-printer text-sm"></i>
            <span>Print Report</span>
          </button>
        </div>
      </template>
    </HeaderBanner>

    <!-- Stat Cards Overview Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Applications Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total Applications
            </p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
              {{ stats.total_applications }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40"
          >
            <i class="mdi mdi-file-document-check-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="inline-flex items-center gap-1 font-semibold text-cyan-600 dark:text-cyan-400">
            <i class="mdi mdi-account-clock text-xs"></i>
            {{ stats.active_employees_on_leave }} On Leave Currently
          </span>
        </div>
      </div>

      <!-- Total Days Rendered Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Days Rendered
            </p>
            <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">
              {{ stats.total_days_used }} <span class="text-sm font-semibold">Days</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40"
          >
            <i class="mdi mdi-calendar-range text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-emerald-600 dark:text-emerald-400">{{ stats.total_paid_days }} Paid</span>
          <span>•</span>
          <span class="font-semibold text-amber-600 dark:text-amber-400">{{ stats.total_unpaid_days }} Unpaid</span>
        </div>
      </div>

      <!-- Paid vs Unpaid Ratio Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Paid Leave Ratio
            </p>
            <h3 class="mt-1 text-2xl font-black text-purple-600 dark:text-purple-400">
              {{ Math.round((stats.total_paid_days / (stats.total_days_used || 1)) * 100) }}%
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/60 dark:border-purple-800/40"
          >
            <i class="mdi mdi-cash-check text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <i class="mdi mdi-shield-check text-emerald-500 text-xs"></i>
          <span>Statutory & Company Entitled</span>
        </div>
      </div>

      <!-- Avg Remaining Balance Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Avg Remaining Bal.
            </p>
            <h3 class="mt-1 text-2xl font-black text-teal-600 dark:text-teal-400">
              {{ stats.avg_remaining_balance }} <span class="text-sm font-semibold">Days</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200/60 dark:border-teal-800/40"
          >
            <i class="mdi mdi-chart-donut text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
          <i class="mdi mdi-information-outline text-teal-500 text-xs"></i>
          <span>Per Active Employee</span>
        </div>
      </div>
    </div>

    <!-- View Mode Tabs & Filter Container -->
    <div
      class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm space-y-4"
    >
      <!-- Top Navigation Tabs -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 dark:border-slate-700/60 pb-4">
        <div class="flex items-center gap-1.5 bg-slate-100 dark:bg-slate-700/60 p-1 rounded-xl">
          <button
            @click="activeTab = 'logs'"
            :class="[
              'inline-flex items-center gap-2 rounded-lg px-3.5 py-1.5 text-xs font-bold transition-all cursor-pointer',
              activeTab === 'logs'
                ? 'bg-cyan-600 text-white shadow-sm'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <i class="mdi mdi-format-list-bulleted text-sm"></i>
            <span>Leave Applications Log</span>
            <span
              :class="[
                'rounded-full px-2 py-0.2 text-[10px] font-black',
                activeTab === 'logs' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-slate-600 text-slate-700 dark:text-slate-200'
              ]"
            >
              {{ filteredRecords.length }}
            </span>
          </button>

          <button
            @click="activeTab = 'employee_summary'"
            :class="[
              'inline-flex items-center gap-2 rounded-lg px-3.5 py-1.5 text-xs font-bold transition-all cursor-pointer',
              activeTab === 'employee_summary'
                ? 'bg-cyan-600 text-white shadow-sm'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <i class="mdi mdi-account-group-outline text-sm"></i>
            <span>Employee Balances</span>
            <span
              :class="[
                'rounded-full px-2 py-0.2 text-[10px] font-black',
                activeTab === 'employee_summary' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-slate-600 text-slate-700 dark:text-slate-200'
              ]"
            >
              {{ filteredEmployeeSummaries.length }}
            </span>
          </button>

          <button
            @click="activeTab = 'type_summary'"
            :class="[
              'inline-flex items-center gap-2 rounded-lg px-3.5 py-1.5 text-xs font-bold transition-all cursor-pointer',
              activeTab === 'type_summary'
                ? 'bg-cyan-600 text-white shadow-sm'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <i class="mdi mdi-chart-pie-outline text-sm"></i>
            <span>Leave Type Stats</span>
          </button>
        </div>

        <!-- Quick Search & Reset Filters -->
        <div class="flex items-center gap-2.5">
          <div class="relative flex-1 sm:w-64">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search employee, ID, doc..."
              class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 pl-10 pr-9 py-2 text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-cyan-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/20 transition-all"
            />
            <button
              v-if="searchQuery"
              @click="searchQuery = ''"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <button
            v-if="hasActiveFilters"
            @click="resetFilters"
            class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 px-3 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 transition-all cursor-pointer"
            title="Reset Filters"
          >
            <i class="mdi mdi-refresh text-sm"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>

      <!-- Secondary Filter Bar (Dropdowns using global CSelect) -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <!-- Department Select -->
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
            Department
          </label>
          <CSelect
            v-model="selectedDepartment"
            :options="departmentOptions"
            placeholder="All Departments"
          />
        </div>

        <!-- Leave Type Select -->
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
            Leave Type
          </label>
          <CSelect
            v-model="selectedLeaveType"
            :options="leaveTypeOptions"
            placeholder="All Leave Types"
          />
        </div>

        <!-- Status Filter -->
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
            Approval / Payment Status
          </label>
          <CSelect
            v-model="selectedStatus"
            :options="statusOptions"
            placeholder="All Statuses"
          />
        </div>

        <!-- Pay Period Filter -->
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
            Pay Period
          </label>
          <CSelect
            v-model="selectedPayPeriod"
            :options="payPeriodOptions"
            placeholder="Select Cutoff Period"
          />
        </div>
      </div>
    </div>

    <!-- TAB 1: Detailed Applications Log -->
    <div v-if="activeTab === 'logs'" class="space-y-4">
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden"
      >
        <!-- Table skeleton when loading -->
        <TableSkeleton v-if="isLoading" :rows="5" :cols="8" />

        <!-- Table Container with Mouse Drag-to-Scroll -->
        <div
          v-else-if="filteredRecords.length > 0"
          ref="tableContainerRef"
          @mousedown="startDrag"
          class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
        >
          <table class="w-full text-left border-collapse min-w-237.5">
            <thead>
              <tr class="border-b border-slate-200/60 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-900/50 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <th class="py-3.5 px-4">Doc #</th>
                <th class="py-3.5 px-4">Employee</th>
                <th class="py-3.5 px-4">Department</th>
                <th class="py-3.5 px-4">Leave Type</th>
                <th class="py-3.5 px-4">Date / Duration</th>
                <th class="py-3.5 px-4">Paid Status</th>
                <th class="py-3.5 px-4">Approval</th>
                <th class="py-3.5 px-4">Remaining Bal.</th>
                <th class="py-3.5 px-4 text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
              <tr
                v-for="rec in filteredRecords"
                :key="rec.id"
                class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
              >
                <!-- Doc Number -->
                <td class="py-3.5 px-4">
                  <span class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200">
                    {{ rec.docnumber }}
                  </span>
                  <p class="text-[10px] text-slate-400 mt-0.5">{{ rec.created_at }}</p>
                </td>

                <!-- Employee ID & Name -->
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-700 dark:text-cyan-300 font-bold text-xs">
                      {{ rec.fullname.charAt(0) }}
                    </div>
                    <div>
                      <p class="font-bold text-slate-900 dark:text-white">{{ rec.fullname }}</p>
                      <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1">
                        <i class="mdi mdi-account-badge-outline text-xs"></i>
                        {{ rec.empid }}
                      </span>
                    </div>
                  </div>
                </td>

                <!-- Department -->
                <td class="py-3.5 px-4">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                    {{ rec.department }}
                  </span>
                  <p class="text-[10px] text-slate-400 mt-0.5">{{ rec.position }}</p>
                </td>

                <!-- Leave Type Badge -->
                <td class="py-3.5 px-4">
                  <span
                    :class="[
                      'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider border',
                      getLeaveBadgeClasses(rec.leave_alias)
                    ]"
                  >
                    <span>{{ rec.leave_alias }}</span>
                    <span class="text-[10px] font-normal normal-case opacity-90">({{ rec.leave_type }})</span>
                  </span>
                </td>

                <!-- Date / Duration -->
                <td class="py-3.5 px-4">
                  <p class="font-semibold text-slate-900 dark:text-white">
                    {{ rec.date }} <span v-if="rec.date_to && rec.date_to !== rec.date">to {{ rec.date_to }}</span>
                  </p>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                    <span class="font-bold text-cyan-600 dark:text-cyan-400">{{ rec.days }} Day(s)</span> ({{ rec.hrs }} hrs)
                  </p>
                </td>

                <!-- Paid Status -->
                <td class="py-3.5 px-4">
                  <span
                    v-if="rec.paid"
                    class="inline-flex items-center gap-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 px-2.5 py-0.5 text-[11px] font-bold text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40"
                  >
                    <i class="mdi mdi-check-circle-outline text-xs"></i>
                    Paid Leave
                  </span>
                  <span
                    v-else
                    class="inline-flex items-center gap-1 rounded-full bg-amber-50 dark:bg-amber-950/60 px-2.5 py-0.5 text-[11px] font-bold text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
                  >
                    <i class="mdi mdi-alert-circle-outline text-xs"></i>
                    Unpaid Leave
                  </span>
                </td>

                <!-- Approval Status using Global StatusBadge -->
                <td class="py-3.5 px-4">
                  <StatusBadge :status="rec.approval_status" />
                </td>

                <!-- Remaining Balance -->
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-2">
                    <span class="font-bold text-slate-900 dark:text-white">{{ rec.remaining_balance }} / {{ rec.entitlement }}</span>
                    <div class="w-16 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                      <div
                        class="h-full bg-cyan-500 rounded-full"
                        :style="{ width: Math.min(100, Math.max(0, (rec.remaining_balance / rec.entitlement) * 100)) + '%' }"
                      ></div>
                    </div>
                  </div>
                </td>

                <!-- Actions -->
                <td class="py-3.5 px-4 text-right">
                  <button
                    @click="openDetailModal(rec)"
                    class="inline-flex items-center gap-1 rounded-lg bg-slate-100 dark:bg-slate-700/60 hover:bg-cyan-600 hover:text-white px-2.5 py-1.5 text-xs font-bold text-slate-700 dark:text-slate-200 transition-all cursor-pointer"
                  >
                    <i class="mdi mdi-eye-outline text-xs"></i>
                    View
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Global EmptyState when no records -->
        <div v-else class="p-8">
          <EmptyState
            title="No Leave Applications Found"
            message="No leave records match your search or selected filters. Try resetting filters."
            icon="mdi-account-arrow-right"
          />
        </div>

        <!-- Global Pagination Footer -->
        <div
          v-if="filteredRecords.length > 0"
          class="border-t border-slate-100 dark:border-slate-700/60 p-4 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4"
        >
          <!-- Left Side: Rows per page selector -->
          <div class="flex items-center gap-2 shrink-0 order-2 sm:order-1">
            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
            <select
              v-model="perPage"
              class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer font-semibold"
            >
              <option :value="10">10</option>
              <option :value="15">15</option>
              <option :value="25">25</option>
              <option :value="50">50</option>
              <option :value="100">100</option>
            </select>
          </div>

          <!-- Right Side: Pagination component -->
          <div class="flex-1 w-full order-1 sm:order-2">
            <Pagination
              :data="pagination"
              :currentPage="pagination.current_page"
              :totalPages="pagination.last_page"
              :isLoading="isLoading"
              @page-changed="changePage"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 2: Employee Balances Summary -->
    <div v-else-if="activeTab === 'employee_summary'" class="space-y-4">
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden"
      >
        <div
          ref="tableContainerRef"
          @mousedown="startDrag"
          class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
        >
          <table class="w-full text-left border-collapse min-w-225">
            <thead>
              <tr class="border-b border-slate-200/60 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-900/50 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <th class="py-3.5 px-4">Employee</th>
                <th class="py-3.5 px-4">Department & Position</th>
                <th class="py-3.5 px-4 text-center">VL Bal</th>
                <th class="py-3.5 px-4 text-center">SL Bal</th>
                <th class="py-3.5 px-4 text-center">EL Bal</th>
                <th class="py-3.5 px-4 text-center">PL Bal</th>
                <th class="py-3.5 px-4 text-center">ML Bal</th>
                <th class="py-3.5 px-4 text-center">SPL Bal</th>
                <th class="py-3.5 px-4 text-right">Total Used</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-xs">
              <tr
                v-for="emp in filteredEmployeeSummaries"
                :key="emp.idacct"
                class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
              >
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-3">
                    <div class="h-8 w-8 rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-700 dark:text-cyan-300 flex items-center justify-center font-bold text-xs shrink-0">
                      {{ emp.fullname.charAt(0) }}
                    </div>
                    <div>
                      <p class="font-bold text-slate-900 dark:text-white">{{ emp.fullname }}</p>
                      <p class="font-mono text-[11px] text-slate-500 dark:text-slate-400">{{ emp.empid }}</p>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4">
                  <span class="font-semibold text-slate-700 dark:text-slate-300">{{ emp.department }}</span>
                </td>
                <td class="py-3.5 px-4 text-center font-bold text-cyan-600 dark:text-cyan-400">{{ emp.vl_used }}d</td>
                <td class="py-3.5 px-4 text-center font-bold text-rose-600 dark:text-rose-400">{{ emp.sl_used }}d</td>
                <td class="py-3.5 px-4 text-center font-bold text-amber-600 dark:text-amber-400">{{ emp.el_used }}d</td>
                <td class="py-3.5 px-4 text-center font-black text-slate-900 dark:text-white">{{ emp.total_days_used }}d</td>
                <td class="py-3.5 px-4 text-center">
                  <span class="font-semibold text-emerald-600 dark:text-emerald-400">{{ emp.total_paid_days }}p</span>
                  /
                  <span class="font-semibold text-amber-600 dark:text-amber-400">{{ emp.total_unpaid_days }}u</span>
                </td>
                <td class="py-3.5 px-4 text-right font-bold text-slate-600 dark:text-slate-300">{{ emp.entitlement }} days</td>
                <td class="py-3.5 px-4 text-right">
                  <span
                    :class="[
                      'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black',
                      emp.remaining_balance > 5
                        ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40'
                        : 'bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/40'
                    ]"
                  >
                    {{ emp.remaining_balance }} Days Left
                  </span>
                </td>
              </tr>
              <tr v-if="employeeSummaries.length === 0">
                <td colspan="9" class="p-0">
                  <EmptyState
                    title="No Employee Balances Found"
                    description="No employee leave balance records match your search query or department filter."
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination for Employee Balances -->
        <div v-if="empPagination.total > 0" class="p-4 border-t border-slate-200/60 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4">
          <!-- Left Side: Rows per page selector -->
          <div class="flex items-center gap-2 shrink-0 order-2 sm:order-1">
            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
            <select
              v-model="perPage"
              class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer font-semibold"
            >
              <option :value="10">10</option>
              <option :value="15">15</option>
              <option :value="25">25</option>
              <option :value="50">50</option>
              <option :value="100">100</option>
            </select>
          </div>

          <!-- Right Side: Pagination component -->
          <div class="flex-1 w-full order-1 sm:order-2">
            <Pagination
              :data="empPagination"
              :currentPage="empPagination.current_page"
              :totalPages="empPagination.last_page"
              :isLoading="isLoading"
              @page-changed="changeEmpPage"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 3: Leave Type Distribution Stats -->
    <div v-else-if="activeTab === 'type_summary'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
      <div
        v-for="stat in typeStats"
        :key="stat.idleave"
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm space-y-4 hover:border-cyan-500/50 transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <span
            :class="[
              'inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border',
              getLeaveBadgeClasses(stat.leave_alias)
            ]"
          >
            {{ stat.leave_alias }} - {{ stat.leave_type }}
          </span>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400">
            {{ stat.total_applications }} Applications
          </span>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-2">
          <div class="bg-slate-50 dark:bg-slate-900/60 p-3 rounded-xl border border-slate-100 dark:border-slate-700/60">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Days Rendered</p>
            <h4 class="text-lg font-black text-slate-900 dark:text-white mt-0.5">{{ stat.total_days_used }} Days</h4>
          </div>

          <div class="bg-slate-50 dark:bg-slate-900/60 p-3 rounded-xl border border-slate-100 dark:border-slate-700/60">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Hours Rendered</p>
            <h4 class="text-lg font-black text-cyan-600 dark:text-cyan-400 mt-0.5">{{ stat.total_hours_used }} Hrs</h4>
          </div>
        </div>

        <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-100 dark:border-slate-700/60">
          <span class="text-slate-500 dark:text-slate-400">Paid / Unpaid Applications:</span>
          <span class="font-bold text-slate-800 dark:text-slate-200">
            <span class="text-emerald-600 dark:text-emerald-400">{{ stat.paid_count }} Paid</span> /
            <span class="text-amber-600 dark:text-amber-400">{{ stat.unpaid_count }} Unpaid</span>
          </span>
        </div>
      </div>
    </div>

    <!-- Leave Detail Modal (Imported Modal.vue) -->
    <Modal
      :show="isDetailModalOpen"
      @update:show="isDetailModalOpen = $event"
      dialogClass="max-w-2xl"
    >
      <div v-if="selectedRecord" class="p-6 space-y-6 text-xs text-slate-700 dark:text-slate-300">
        <!-- Modal Title Header with Close Button -->
        <div class="flex items-center justify-between border-b border-slate-200/60 dark:border-slate-700/60 pb-4">
          <div class="flex items-center gap-2">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400">
              <i class="mdi mdi-file-document-outline text-xl"></i>
            </div>
            <div>
              <h3 class="text-base font-bold text-slate-900 dark:text-white">Leave Application Details</h3>
              <p class="text-[11px] text-slate-400">View complete audit trail and leave balance stats</p>
            </div>
          </div>
          <button
            @click="closeDetailModal"
            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          >
            <i class="mdi mdi-close text-xl"></i>
          </button>
        </div>
        <!-- Header Info Box -->
        <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 p-4 space-y-3">
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/60 dark:border-slate-700/60 pb-3">
            <div>
              <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Document Number</p>
              <h4 class="font-mono text-base font-black text-cyan-600 dark:text-cyan-400">
                {{ selectedRecord.docnumber }}
              </h4>
            </div>
            <div class="flex items-center gap-2">
              <StatusBadge :status="selectedRecord.approval_status" />
              <span
                :class="[
                  'px-2.5 py-0.5 rounded-full text-[11px] font-bold border',
                  selectedRecord.paid
                    ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border-emerald-200/60'
                    : 'bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border-amber-200/60'
                ]"
              >
                {{ selectedRecord.paid_status }}
              </span>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-[10px] font-bold uppercase text-slate-400">Employee Name</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.fullname }}</p>
              <p class="font-mono text-[11px] text-slate-500">{{ selectedRecord.empid }}</p>
            </div>
            <div>
              <p class="text-[10px] font-bold uppercase text-slate-400">Department / Position</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.department }}</p>
              <p class="text-slate-500">{{ selectedRecord.position }}</p>
            </div>
          </div>
        </div>

        <!-- Duration & Leave Type Details -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
          <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase text-slate-400">Leave Type</p>
            <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.leave_type }} ({{ selectedRecord.leave_alias }})</p>
          </div>

          <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase text-slate-400">Duration</p>
            <p class="font-bold text-cyan-600 dark:text-cyan-400 mt-0.5">{{ selectedRecord.days }} Day(s) ({{ selectedRecord.hrs }} hrs)</p>
          </div>

          <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase text-slate-400">Pay Period</p>
            <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.pay_period }}</p>
          </div>
        </div>

        <!-- Remarks -->
        <div class="p-3.5 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 space-y-1">
          <p class="text-[10px] font-bold uppercase text-slate-400">Reason / Remarks</p>
          <p class="italic text-slate-800 dark:text-slate-200">"{{ selectedRecord.remarks }}"</p>
        </div>

        <!-- Approvers Workflow Trail -->
        <div class="space-y-2">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Approver Sign-off History
          </p>
          <div class="space-y-2">
            <div
              v-for="(app, idx) in selectedRecord.approvers"
              :key="idx"
              class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30"
            >
              <div class="flex items-center gap-2.5">
                <div class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs">
                  {{ idx + 1 }}
                </div>
                <div>
                  <p class="font-bold text-slate-900 dark:text-white">{{ app.name }}</p>
                  <p class="text-[10px] text-slate-400">{{ app.role }}</p>
                </div>
              </div>

              <div class="text-right">
                <StatusBadge :status="app.status" />
                <p class="text-[10px] text-slate-400 mt-0.5">{{ app.date }}</p>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal Footer Actions -->
        <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100 dark:border-slate-700/60">
          <button
            @click="closeDetailModal"
            class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-xs font-bold text-slate-700 dark:text-slate-200 transition-all cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import LoadingState from "@/src/components/LoadingState.vue";
import Modal from "@/src/components/Modal.vue";
import { useLeaveUsage } from "../../../composables/useLeaveUsage";

const breadcrumbs = [
  { label: "PAYROLL ACCESS", link: "/payroll/dashboard" },
  { label: "Reports", link: "/payroll/reports" },
  { label: "Timekeeping Reports", link: "/payroll/timekeeping-reports" },
  { label: "Leave Usage", active: true }
];

const {
  isLoading,
  activeTab,
  filteredRecords,
  employeeSummaries,
  filteredEmployeeSummaries,
  empPagination,
  changeEmpPage,
  typeStats,
  stats,
  departmentsList,
  leaveTypesList,
  payPeriodsList,
  pagination,
  searchQuery,
  selectedDepartment,
  selectedLeaveType,
  selectedStatus,
  selectedPayPeriod,
  perPage,
  hasActiveFilters,
  isDetailModalOpen,
  selectedRecord,
  tableContainerRef,
  startDrag,
  resetFilters,
  changePage,
  openDetailModal,
  closeDetailModal,
  exportToExcel,
  printReport
} = useLeaveUsage();

// Option formatters for global <CSelect>
const departmentOptions = computed(() => {
  return departmentsList.value.map(dept => ({
    value: dept === "All Departments" ? "" : dept,
    label: dept
  }));
});

const leaveTypeOptions = computed(() => {
  return leaveTypesList.value.map(type => ({
    value: type === "All Leave Types" ? "" : type,
    label: type
  }));
});

const statusOptions = [
  { value: "", label: "All Statuses" },
  { value: "Approved", label: "Approved Only" },
  { value: "Pending", label: "Pending Approval" },
  { value: "Rejected", label: "Rejected" },
  { value: "Paid", label: "Paid Leaves Only" },
  { value: "Unpaid", label: "Unpaid Leaves Only" }
];

const payPeriodOptions = computed(() => {
  const options: Array<{ value: string | number; label: string }> = [{ value: "", label: "All Pay Periods" }];
  payPeriodsList.value.forEach(p => {
    options.push({ value: p.id, label: p.period_label });
  });
  return options;
});

function getLeaveBadgeClasses(alias: string) {
  switch (alias) {
    case "VL":
      return "bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border-cyan-200/60 dark:border-cyan-800/40";
    case "SL":
      return "bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200/60 dark:border-rose-800/40";
    case "EL":
      return "bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200/60 dark:border-amber-800/40";
    case "PL":
      return "bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border-blue-200/60 dark:border-blue-800/40";
    case "ML":
      return "bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border-purple-200/60 dark:border-purple-800/40";
    case "SPL":
      return "bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200/60 dark:border-emerald-800/40";
    default:
      return "bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700";
  }
}
</script>

<style scoped></style>