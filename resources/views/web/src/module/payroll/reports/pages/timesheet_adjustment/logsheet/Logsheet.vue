<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Logsheet Adjustment Reports..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Logsheet Attendance Adjustment Report"
      description="Audit of biometric punch corrections, missed in/out logsheets, manual time entries, department breakdown, and payroll cut-off crediting."
      icon-class="mdi-account-edit"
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
      <!-- Total Requests Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total Logsheets
            </p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
              {{ stats.total_requests }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40"
          >
            <i class="mdi mdi-account-edit-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="inline-flex items-center gap-1 font-semibold text-cyan-600 dark:text-cyan-400">
            <i class="mdi mdi-account-group-outline text-xs"></i>
            {{ stats.unique_employees_count }} Employees Affected
          </span>
        </div>
      </div>

      <!-- Total Approved Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Approved Logsheets
            </p>
            <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">
              {{ stats.total_approved }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40"
          >
            <i class="mdi mdi-check-decagram-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-emerald-600 dark:text-emerald-400">
            {{ Math.round((stats.total_approved / (stats.total_requests || 1)) * 100) }}% Approval Rate
          </span>
        </div>
      </div>

      <!-- Pending Approval Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Pending Approval
            </p>
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">
              {{ stats.total_pending }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
          >
            <i class="mdi mdi-clock-alert-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <i class="mdi mdi-information-outline text-amber-500 text-xs"></i>
          <span>Awaiting Supervisor Action</span>
        </div>
      </div>

      <!-- Processed Payroll Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Payroll Credited
            </p>
            <h3 class="mt-1 text-2xl font-black text-purple-600 dark:text-purple-400">
              {{ stats.processed_payroll_count }} <span class="text-sm font-semibold">Processed</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/60 dark:border-purple-800/40"
          >
            <i class="mdi mdi-cash-check text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
          <i class="mdi mdi-shield-check text-purple-500 text-xs"></i>
          <span>Applied to Timesheet Cut-off</span>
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
            <span>Adjustment Logs</span>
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
            <span>Employee Summary</span>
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
            @click="activeTab = 'dept_summary'"
            :class="[
              'inline-flex items-center gap-2 rounded-lg px-3.5 py-1.5 text-xs font-bold transition-all cursor-pointer',
              activeTab === 'dept_summary'
                ? 'bg-cyan-600 text-white shadow-sm'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <i class="mdi mdi-office-building-outline text-sm"></i>
            <span>Department Breakdown</span>
          </button>
        </div>

        <!-- Quick Search & Reset Filters -->
        <div class="flex items-center gap-2.5">
          <div class="relative flex-1 sm:w-64">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search employee, ID, doc #..."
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

        <!-- Approval Status Select -->
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
            Approval Status
          </label>
          <CSelect
            v-model="selectedStatus"
            :options="statusOptions"
            placeholder="All Statuses"
          />
        </div>

        <!-- Payroll Status Select -->
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
            Payroll Status
          </label>
          <CSelect
            v-model="selectedPayrollStatus"
            :options="payrollStatusOptions"
            placeholder="All Payroll Statuses"
          />
        </div>

        <!-- Pay Period Select -->
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
            Pay Period
          </label>
          <CSelect
            v-model="selectedPayPeriod"
            :options="payPeriodOptions"
            placeholder="All Pay Periods"
          />
        </div>
      </div>
    </div>

    <!-- Tab 1: Detailed Adjustment Logs -->
    <div v-if="activeTab === 'logs'" class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
      <!-- Loading Skeleton -->
      <TableSkeleton v-if="isLoading" :rows="5" :columns="8" />

      <!-- Empty State -->
      <EmptyState
        v-else-if="filteredRecords.length === 0"
        title="No Logsheet Records Found"
        description="There are no biometric or logsheet adjustment records matching your current filter criteria."
        icon="mdi-account-edit"
      />

      <!-- Drag to Scroll Table Container -->
      <div
        v-else
        ref="tableContainerRef"
        @mousedown="startDrag"
        class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
      >
        <table class="w-full text-left border-collapse min-w-250">
          <thead>
            <tr class="border-b border-slate-200/60 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-900/50 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
              <th class="py-3.5 px-4">Doc #</th>
              <th class="py-3.5 px-4">Employee</th>
              <th class="py-3.5 px-4">Department</th>
              <th class="py-3.5 px-4">Attendance Date</th>
              <th class="py-3.5 px-4">Adjustment Type</th>
              <th class="py-3.5 px-4">Corrected Time (In / Out)</th>
              <th class="py-3.5 px-4">Approval Status</th>
              <th class="py-3.5 px-4">Payroll Credit</th>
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
              <td class="py-3.5 px-4 whitespace-nowrap">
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
                    <p class="font-bold text-slate-900 dark:text-white whitespace-nowrap">{{ rec.fullname }}</p>
                    <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1">
                      <i class="mdi mdi-account-badge-outline text-xs"></i>
                      {{ rec.empid }}
                    </span>
                  </div>
                </div>
              </td>

              <!-- Department -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                  {{ rec.department }}
                </span>
                <p class="text-[10px] text-slate-400 mt-0.5">{{ rec.position }}</p>
              </td>

              <!-- Attendance Date -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <p class="font-bold text-slate-900 dark:text-white">
                  {{ rec.date }}
                </p>
                <p class="text-[10px] text-slate-400 mt-0.5">{{ rec.pay_period }}</p>
              </td>

              <!-- Adjustment Type Badge -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="space-y-1">
                  <span
                    :class="[
                      'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold border shadow-2xs whitespace-nowrap',
                      getAdjustmentTypeClasses(rec.adjustment_type)
                    ]"
                  >
                    <i :class="['mdi text-xs', getAdjustmentTypeIcon(rec.adjustment_type)]"></i>
                    <span>{{ rec.adjustment_type }}</span>
                  </span>
                  <p class="text-[10px] font-medium text-slate-400 truncate max-w-45" :title="rec.shift_name">
                    {{ rec.shift_name }}
                  </p>
                </div>
              </td>

              <!-- Corrected Time (In / Out) -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="space-y-1.5">
                  <div class="flex items-center gap-2 whitespace-nowrap">
                    <!-- Time In Block -->
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/60 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-300 font-mono text-xs font-bold whitespace-nowrap shrink-0">
                      <i class="mdi mdi-login text-emerald-500 text-xs"></i>
                      <span>{{ rec.stime }}</span>
                    </div>

                    <i class="mdi mdi-arrow-right text-slate-300 dark:text-slate-600 text-xs shrink-0"></i>

                    <!-- Time Out Block -->
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/60 border border-rose-200/60 dark:border-rose-800/40 text-rose-700 dark:text-rose-300 font-mono text-xs font-bold whitespace-nowrap shrink-0">
                      <i class="mdi mdi-logout text-rose-500 text-xs"></i>
                      <span>{{ rec.etime }}</span>
                    </div>
                  </div>

                  <!-- Hours Badge -->
                  <div class="flex items-center gap-1 text-[10px] text-slate-400 font-medium">
                    <i class="mdi mdi-clock-outline text-slate-400 text-xs"></i>
                    <span>Adjusted Work:</span>
                    <span class="font-black text-cyan-600 dark:text-cyan-400">{{ rec.hrs }} hrs</span>
                  </div>
                </div>
              </td>

              <!-- Approval Status using Global StatusBadge -->
              <td class="py-3.5 px-4">
                <StatusBadge :status="rec.status_label" />
                <p v-if="rec.approved_by" class="text-[10px] text-slate-400 mt-0.5">
                  by {{ rec.approved_by }}
                </p>
              </td>

              <!-- Payroll Credit -->
              <td class="py-3.5 px-4">
                <span
                  v-if="rec.payroll_status === 'Processed'"
                  class="inline-flex items-center gap-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 px-2.5 py-0.5 text-[11px] font-bold text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40"
                >
                  <i class="mdi mdi-check-circle-outline text-xs"></i>
                  Processed
                </span>
                <span
                  v-else
                  class="inline-flex items-center gap-1 rounded-full bg-amber-50 dark:bg-amber-950/60 px-2.5 py-0.5 text-[11px] font-bold text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
                >
                  <i class="mdi mdi-clock-outline text-xs"></i>
                  Pending Cut-off
                </span>
              </td>

              <!-- Actions -->
              <td class="py-3.5 px-4 text-right">
                <button
                  @click="openDetailModal(rec)"
                  class="inline-flex items-center gap-1 rounded-lg bg-slate-100 dark:bg-slate-700/60 hover:bg-cyan-600 hover:text-white dark:hover:bg-cyan-600 px-2.5 py-1 text-xs font-bold text-slate-700 dark:text-slate-200 transition-all cursor-pointer"
                >
                  <i class="mdi mdi-eye-outline text-sm"></i>
                  <span>Details</span>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div
        v-if="filteredRecords.length > 0"
        class="border-t border-slate-100 dark:border-slate-700/60 p-4 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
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

    <!-- Tab 2: Employee Summary -->
    <div v-else-if="activeTab === 'employee_summary'" class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-200">
          <thead>
            <tr class="border-b border-slate-200/60 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-900/50 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
              <th class="py-3.5 px-4">Employee</th>
              <th class="py-3.5 px-4">Department</th>
              <th class="py-3.5 px-4">Total Adjustments</th>
              <th class="py-3.5 px-4">Approved Logsheets</th>
              <th class="py-3.5 px-4">Pending Filings</th>
              <th class="py-3.5 px-4">Total Hrs Credited</th>
              <th class="py-3.5 px-4">Latest Adjustment</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
            <tr
              v-for="emp in filteredEmployeeSummaries"
              :key="emp.idacct"
              class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
            >
              <td class="py-3.5 px-4">
                <div class="flex items-center gap-2.5">
                  <div class="flex h-8 w-8 items-center justify-center rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-700 dark:text-cyan-300 font-bold text-xs">
                    {{ emp.fullname.charAt(0) }}
                  </div>
                  <div>
                    <p class="font-bold text-slate-900 dark:text-white">{{ emp.fullname }}</p>
                    <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1">
                      <i class="mdi mdi-account-badge-outline text-xs"></i>
                      {{ emp.empid }}
                    </span>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4">
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                  {{ emp.department }}
                </span>
              </td>
              <td class="py-3.5 px-4 font-bold text-slate-900 dark:text-white">
                {{ emp.total_adjustment_count }}
              </td>
              <td class="py-3.5 px-4 font-bold text-emerald-600 dark:text-emerald-400">
                {{ emp.approved_count }}
              </td>
              <td class="py-3.5 px-4 font-bold text-amber-600 dark:text-amber-400">
                {{ emp.pending_count }}
              </td>
              <td class="py-3.5 px-4 font-bold text-cyan-600 dark:text-cyan-400">
                {{ emp.total_hrs_adjusted }} hrs
              </td>
              <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                {{ emp.latest_adjustment_date }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Employee Summary Pagination -->
      <div
        v-if="filteredEmployeeSummaries.length > 0"
        class="border-t border-slate-100 dark:border-slate-700/60 p-4 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <div class="flex-1 w-full">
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

    <!-- Tab 3: Department Breakdown -->
    <div v-else-if="activeTab === 'dept_summary'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div
        v-for="dept in departmentStats"
        :key="dept.department"
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm space-y-3"
      >
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/60 pb-3">
          <div>
            <h4 class="font-bold text-sm text-slate-900 dark:text-white">{{ dept.department }}</h4>
            <p class="text-[11px] text-slate-400">{{ dept.total_employees }} Total Headcount</p>
          </div>
          <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40">
            <i class="mdi mdi-office-building text-xl"></i>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-2 text-center pt-1">
          <div class="rounded-xl bg-slate-50 dark:bg-slate-900/60 p-2">
            <p class="text-[10px] font-bold text-slate-500 uppercase">Logsheets</p>
            <p class="text-base font-black text-slate-900 dark:text-white mt-0.5">{{ dept.total_requests }}</p>
          </div>
          <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950/50 p-2 border border-emerald-200/50 dark:border-emerald-800/40">
            <p class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase">Approved</p>
            <p class="text-base font-black text-emerald-600 dark:text-emerald-400 mt-0.5">{{ dept.approved_requests }}</p>
          </div>
          <div class="rounded-xl bg-amber-50 dark:bg-amber-950/50 p-2 border border-amber-200/50 dark:border-amber-800/40">
            <p class="text-[10px] font-bold text-amber-600 dark:text-amber-400 uppercase">Pending</p>
            <p class="text-base font-black text-amber-600 dark:text-amber-400 mt-0.5">{{ dept.pending_requests }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Detail Modal -->
    <Modal
      :show="isDetailModalOpen"
      dialogClass="max-w-2xl"
      @update:show="isDetailModalOpen = $event"
    >
      <div v-if="selectedRecord" class="p-6 space-y-5">
        <!-- Modal Header -->
        <div class="flex items-center justify-between border-b border-slate-200/60 dark:border-slate-700/60 pb-4">
          <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40">
              <i class="mdi mdi-account-edit text-xl"></i>
            </div>
            <div>
              <h3 class="text-base font-bold text-slate-900 dark:text-white">Logsheet Adjustment Details</h3>
              <p class="text-xs font-mono text-slate-500 dark:text-slate-400">Doc # {{ selectedRecord.docnumber }}</p>
            </div>
          </div>
          <button
            @click="closeDetailModal"
            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          >
            <i class="mdi mdi-close text-xl"></i>
          </button>
        </div>

        <!-- Header Info Box (Employee & Document metadata) -->
        <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 p-4 space-y-3">
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/60 dark:border-slate-700/60 pb-3">
            <div>
              <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Filing Control Number</p>
              <h4 class="font-mono text-base font-black text-cyan-600 dark:text-cyan-400">
                {{ selectedRecord.docnumber }}
              </h4>
            </div>
            <div class="flex items-center gap-2">
              <StatusBadge :status="selectedRecord.status_label" />
              <span
                :class="[
                  'px-2.5 py-0.5 rounded-full text-[11px] font-bold border',
                  selectedRecord.payroll_status === 'Processed'
                    ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border-emerald-200/60'
                    : 'bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border-amber-200/60'
                ]"
              >
                {{ selectedRecord.payroll_status === 'Processed' ? 'Processed in Payroll' : 'Pending Cut-off' }}
              </span>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <p class="text-[10px] font-bold uppercase text-slate-400">Employee Name</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.fullname }}</p>
              <p class="font-mono text-[11px] text-slate-500">{{ selectedRecord.empid }}</p>
            </div>
            <div>
              <p class="text-[10px] font-bold uppercase text-slate-400">Department / Position</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.department }}</p>
              <p class="text-slate-500 text-xs">{{ selectedRecord.position }}</p>
            </div>
          </div>
        </div>

        <!-- Punch Comparison Section (Original vs Corrected) -->
        <div>
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
            Time Log Correction Breakdown
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Original Punch Card -->
            <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 space-y-2 relative overflow-hidden">
              <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Original Biometric Logs</span>
                <span class="rounded bg-slate-100 dark:bg-slate-700 px-2 py-0.5 text-[10px] font-bold text-slate-700 dark:text-slate-300">
                  Unadjusted
                </span>
              </div>
              <div class="flex items-center justify-between pt-1">
                <div>
                  <p class="text-[10px] font-bold text-slate-400">Time In</p>
                  <p class="font-bold text-xs text-slate-700 dark:text-slate-300">{{ selectedRecord.original_stime }}</p>
                </div>
                <div class="text-right">
                  <p class="text-[10px] font-bold text-slate-400">Time Out</p>
                  <p class="font-bold text-xs text-slate-700 dark:text-slate-300">{{ selectedRecord.original_etime }}</p>
                </div>
              </div>
            </div>

            <!-- Corrected Punch Card -->
            <div class="rounded-xl border border-cyan-200/60 dark:border-cyan-800/60 bg-cyan-50/30 dark:bg-cyan-950/30 p-4 space-y-2 relative overflow-hidden">
              <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Corrected Logsheet</span>
                <span class="rounded bg-cyan-600 text-white px-2 py-0.5 text-[10px] font-bold">
                  {{ selectedRecord.hrs }} hrs Credited
                </span>
              </div>
              <div class="flex items-center justify-between pt-1">
                <div>
                  <p class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400">Corrected Time In</p>
                  <p class="font-bold text-xs text-slate-900 dark:text-white flex items-center gap-1">
                    <i class="mdi mdi-login text-emerald-500"></i>
                    {{ selectedRecord.stime }}
                  </p>
                </div>
                <div class="text-right">
                  <p class="text-[10px] font-bold text-rose-600 dark:text-rose-400">Corrected Time Out</p>
                  <p class="font-bold text-xs text-slate-900 dark:text-white flex items-center gap-1 justify-end">
                    <i class="mdi mdi-logout text-rose-500"></i>
                    {{ selectedRecord.etime }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Details Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
          <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase text-slate-400">Attendance Date</p>
            <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.date }}</p>
          </div>

          <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase text-slate-400">Pay Period</p>
            <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.pay_period }}</p>
          </div>

          <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase text-slate-400">Approver</p>
            <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.approved_by || 'Pending' }}</p>
          </div>

          <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase text-slate-400">Approved Date</p>
            <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.date_approve || 'Pending' }}</p>
          </div>
        </div>

        <!-- Filing Reason & Remarks -->
        <div class="p-3.5 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 space-y-1">
          <p class="text-[10px] font-bold uppercase text-slate-400">Reason / Filing Remarks</p>
          <p class="italic text-slate-800 dark:text-slate-200 text-xs">"{{ selectedRecord.remarks }}"</p>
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
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import Modal from '@/src/components/Modal.vue';
import { useLogsheetReport } from '../../../composables/useLogsheetReport';

const {
  isLoading,
  activeTab,
  departmentStats,
  stats,
  departmentsList,
  statusesList,
  payPeriodsList,
  pagination,
  empPagination,
  perPage,
  searchQuery,
  selectedDepartment,
  selectedStatus,
  selectedPayrollStatus,
  selectedPayPeriod,
  isDetailModalOpen,
  selectedRecord,
  tableContainerRef,
  startDrag,
  filteredRecords,
  filteredEmployeeSummaries,
  hasActiveFilters,
  resetFilters,
  openDetailModal,
  closeDetailModal,
  changePage,
  changeEmpPage,
  exportToExcel,
  printReport
} = useLogsheetReport();

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Reports', link: '#' },
  { label: 'Timesheet Adjustment', link: '/payroll/timesheet-adjustment' },
  { label: 'Logsheet', active: true }
];

const departmentOptions = computed(() => {
  return [
    { value: '', label: 'All Departments' },
    ...departmentsList.value.map((d: string) => ({ value: d, label: d }))
  ];
});

const statusOptions = computed(() => {
  return [
    { value: '', label: 'All Statuses' },
    ...statusesList.value.map((s: string) => ({ value: s, label: s }))
  ];
});

const payrollStatusOptions = [
  { value: '', label: 'All Payroll Statuses' },
  { value: 'Processed', label: 'Processed' },
  { value: 'Pending', label: 'Pending Cut-off' }
];

const payPeriodOptions = computed(() => {
  return [
    { value: '', label: 'All Pay Periods' },
    ...payPeriodsList.value.map((p: { id: number; period_label: string }) => ({ value: p.id, label: p.period_label }))
  ];
});

function getAdjustmentTypeClasses(type: string) {
  switch (type) {
    case 'Missed Punch (In/Out)':
      return 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200/60';
    case 'Time In Correction':
      return 'bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border-cyan-200/60';
    case 'Time Out Correction':
      return 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border-indigo-200/60';
    case 'Biometric Failure':
      return 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200/60';
    default:
      return 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200';
  }
}

function getAdjustmentTypeIcon(type: string) {
  switch (type) {
    case 'Missed Punch (In/Out)':
      return 'mdi-clock-alert-outline';
    case 'Time In Correction':
      return 'mdi-login-variant';
    case 'Time Out Correction':
      return 'mdi-logout-variant';
    case 'Biometric Failure':
      return 'mdi-fingerprint-off';
    default:
      return 'mdi-clock-edit-outline';
  }
}
</script>

<style scoped></style>