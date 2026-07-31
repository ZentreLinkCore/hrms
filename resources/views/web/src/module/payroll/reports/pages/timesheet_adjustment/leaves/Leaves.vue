<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Leave Application Adjustment Reports..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Leave Application Adjustment Report"
      description="Audit of employee leave applications, vacation & sick leave credits, paid vs unpaid (LWOP) status, department summaries, and payroll cut-off crediting."
      icon-class="mdi-calendar-remove"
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
              Total Leave Applications
            </p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
              {{ stats.total_requests }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40"
          >
            <i class="mdi mdi-calendar-remove text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="inline-flex items-center gap-1 font-semibold text-cyan-600 dark:text-cyan-400">
            <i class="mdi mdi-account-group-outline text-xs"></i>
            {{ stats.unique_employees_count }} Employees Filed
          </span>
        </div>
      </div>

      <!-- Approved Applications Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Approved Leaves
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

      <!-- Total Approved Leave Days Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total Approved Leave Days
            </p>
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">
              {{ stats.total_approved_days }} <span class="text-sm font-semibold">days</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
          >
            <i class="mdi mdi-clock-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
          <i class="mdi mdi-information-outline text-amber-500 text-xs"></i>
          <span>Credited to Timesheet</span>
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
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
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
            Leave Category
          </label>
          <CSelect
            v-model="selectedLeaveType"
            :options="leaveTypeOptions"
            placeholder="All Leave Types"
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
        title="No Leave Application Records Found"
        description="There are no leave application adjustment records matching your current filter criteria."
        icon="mdi-calendar-remove"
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
              <th class="py-3.5 px-4 whitespace-nowrap">Doc #</th>
              <th class="py-3.5 px-4">Employee</th>
              <th class="py-3.5 px-4 whitespace-nowrap">Department</th>
              <th class="py-3.5 px-4 whitespace-nowrap">Leave Date</th>
              <th class="py-3.5 px-4 whitespace-nowrap">Leave Category</th>
              <th class="py-3.5 px-4 whitespace-nowrap">Duration & Pay Status</th>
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

              <!-- Leave Date -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <p class="font-bold text-slate-900 dark:text-white">
                  {{ rec.date }}
                </p>
                <p class="text-[10px] text-slate-400 mt-0.5">{{ rec.pay_period }}</p>
              </td>

              <!-- Leave Category Badge -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="space-y-1">
                  <span
                    :class="[
                      'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold border shadow-2xs whitespace-nowrap',
                      getLeaveTypeClasses(rec.leave_name)
                    ]"
                  >
                    <i :class="['mdi text-xs', getLeaveTypeIcon(rec.leave_name)]"></i>
                    <span>{{ rec.leave_name }}</span>
                  </span>
                  <p class="text-[10px] font-medium text-slate-400 truncate max-w-45" :title="rec.remarks">
                    {{ rec.remarks }}
                  </p>
                </div>
              </td>

              <!-- Duration & Pay Status Badge -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="space-y-1">
                  <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700/60 text-slate-800 dark:text-slate-200 font-mono text-xs font-bold border border-slate-200/60 dark:border-slate-600 shrink-0">
                    <i class="mdi mdi-clock-outline text-cyan-600 dark:text-cyan-400 text-xs"></i>
                    <span>{{ rec.duration_label }}</span>
                  </div>
                  <div>
                    <span
                      v-if="rec.with_pay"
                      class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 dark:text-emerald-400"
                    >
                      <i class="mdi mdi-cash-check text-xs"></i>
                      With Pay ({{ rec.days }} Day)
                    </span>
                    <span
                      v-else
                      class="inline-flex items-center gap-1 text-[10px] font-bold text-rose-600 dark:text-rose-400"
                    >
                      <i class="mdi mdi-cash-minus text-xs"></i>
                      Without Pay (LWOP)
                    </span>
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
              <th class="py-3.5 px-4">Total Filings</th>
              <th class="py-3.5 px-4">Approved Leaves</th>
              <th class="py-3.5 px-4">Pending Requests</th>
              <th class="py-3.5 px-4">Total Approved Days</th>
              <th class="py-3.5 px-4">Latest Leave Date</th>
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
                {{ emp.total_leave_requests }}
              </td>
              <td class="py-3.5 px-4 font-bold text-emerald-600 dark:text-emerald-400">
                {{ emp.approved_leave_requests }}
              </td>
              <td class="py-3.5 px-4 font-bold text-amber-600 dark:text-amber-400">
                {{ emp.pending_leave_requests }}
              </td>
              <td class="py-3.5 px-4 font-bold text-cyan-600 dark:text-cyan-400">
                {{ emp.total_leave_days }} days
              </td>
              <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                {{ emp.latest_leave_date }}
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
            <p class="text-[10px] font-bold text-slate-500 uppercase">Leave Filings</p>
            <p class="text-base font-black text-slate-900 dark:text-white mt-0.5">{{ dept.total_requests }}</p>
          </div>
          <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950/50 p-2 border border-emerald-200/50 dark:border-emerald-800/40">
            <p class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase">Approved</p>
            <p class="text-base font-black text-emerald-600 dark:text-emerald-400 mt-0.5">{{ dept.approved_requests }}</p>
          </div>
          <div class="rounded-xl bg-amber-50 dark:bg-amber-950/50 p-2 border border-amber-200/50 dark:border-amber-800/40">
            <p class="text-[10px] font-bold text-amber-600 dark:text-amber-400 uppercase">Leave Days</p>
            <p class="text-base font-black text-amber-600 dark:text-amber-400 mt-0.5">{{ dept.total_leave_days }}d</p>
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
              <i class="mdi mdi-calendar-remove text-xl"></i>
            </div>
            <div>
              <h3 class="text-base font-bold text-slate-900 dark:text-white">Leave Application Details</h3>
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

        <!-- Leave Type & Duration Breakdown -->
        <div>
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
            Leave Classification & Duration
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Leave Category Card -->
            <div class="rounded-xl border border-cyan-200/60 dark:border-cyan-800/60 bg-cyan-50/30 dark:bg-cyan-950/30 p-4 space-y-2 relative overflow-hidden">
              <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Category</span>
                <span
                  v-if="selectedRecord.with_pay"
                  class="rounded bg-emerald-600 text-white px-2 py-0.5 text-[10px] font-bold"
                >
                  With Pay
                </span>
                <span
                  v-else
                  class="rounded bg-rose-600 text-white px-2 py-0.5 text-[10px] font-bold"
                >
                  Without Pay (LWOP)
                </span>
              </div>
              <p class="font-bold text-sm text-slate-900 dark:text-white flex items-center gap-1.5 pt-1">
                <i :class="['mdi text-cyan-600', getLeaveTypeIcon(selectedRecord.leave_name)]"></i>
                <span>{{ selectedRecord.leave_name }}</span>
              </p>
            </div>

            <!-- Duration Card -->
            <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 space-y-2 relative overflow-hidden">
              <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Leave Duration</span>
                <span class="rounded bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 px-2 py-0.5 text-[10px] font-bold">
                  {{ selectedRecord.days }} Day ({{ selectedRecord.hrs }} hrs)
                </span>
              </div>
              <p class="font-bold text-sm text-slate-900 dark:text-white flex items-center gap-1.5">
                <i class="mdi mdi-clock-outline text-cyan-500"></i>
                <span>{{ selectedRecord.duration_label }}</span>
              </p>
            </div>
          </div>
        </div>

        <!-- Details Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
          <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase text-slate-400">Leave Date</p>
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

        <!-- Filing Reason / Remarks -->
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
import { useLeaveAdjustmentReport } from '../../../composables/useLeaveAdjustmentReport';

const {
  isLoading,
  activeTab,
  departmentStats,
  stats,
  departmentsList,
  leaveTypesList,
  statusesList,
  payPeriodsList,
  pagination,
  empPagination,
  perPage,
  searchQuery,
  selectedDepartment,
  selectedLeaveType,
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
} = useLeaveAdjustmentReport();

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Reports', link: '#' },
  { label: 'Timesheet Adjustment', link: '/payroll/timesheet-adjustment' },
  { label: 'Leave Application', active: true }
];

const departmentOptions = computed(() => {
  return [
    { value: '', label: 'All Departments' },
    ...departmentsList.value.map((d: string) => ({ value: d, label: d }))
  ];
});

const leaveTypeOptions = computed(() => {
  return [
    { value: '', label: 'All Leave Types' },
    ...leaveTypesList.value.map((l: string) => ({ value: l, label: l }))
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

function getLeaveTypeClasses(type: string) {
  switch (type) {
    case 'Vacation Leave':
      return 'bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border-cyan-200/60';
    case 'Sick Leave':
      return 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200/60';
    case 'Emergency Leave':
      return 'bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border-purple-200/60';
    case 'Bereavement Leave':
      return 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 border-slate-300';
    case 'Leave Without Pay (LWOP)':
      return 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200/60';
    default:
      return 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border-indigo-200/60';
  }
}

function getLeaveTypeIcon(type: string) {
  switch (type) {
    case 'Vacation Leave':
      return 'mdi-beach';
    case 'Sick Leave':
      return 'mdi-medical-bag';
    case 'Emergency Leave':
      return 'mdi-alert-circle-outline';
    case 'Bereavement Leave':
      return 'mdi-ribbon';
    case 'Leave Without Pay (LWOP)':
      return 'mdi-cash-minus';
    default:
      return 'mdi-calendar-account-outline';
  }
}
</script>

<style scoped></style>