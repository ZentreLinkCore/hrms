<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Teleport Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Overtime Report Data..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Overtime Report"
      description="Comprehensive audit of employee overtime applications, approved overtime hours, department breakdown, and pay period processing."
      icon-class="mdi-clock-outline"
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
      <!-- Total OT Applications Card -->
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
            <i class="mdi mdi-clock-check-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="inline-flex items-center gap-1 font-semibold text-cyan-600 dark:text-cyan-400">
            <i class="mdi mdi-account-clock text-xs"></i>
            {{ stats.active_employees_on_ot }} Staff Rendered OT
          </span>
        </div>
      </div>

      <!-- Total OT Hours Rendered Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total OT Hours
            </p>
            <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">
              {{ stats.total_ot_hours }} <span class="text-sm font-semibold">Hrs</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40"
          >
            <i class="mdi mdi-timer-sand text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-emerald-600 dark:text-emerald-400">{{ stats.avg_ot_per_employee }} hrs</span>
          <span>/ employee average</span>
        </div>
      </div>

      <!-- Approved OT Hours Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Approved OT Hours
            </p>
            <h3 class="mt-1 text-2xl font-black text-blue-600 dark:text-blue-400">
              {{ stats.approved_ot_hours }} <span class="text-sm font-semibold">Hrs</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/60 dark:border-blue-800/40"
          >
            <i class="mdi mdi-check-decagram-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <i class="mdi mdi-shield-check text-emerald-500 text-xs"></i>
          <span>Payable Payroll Overtime</span>
        </div>
      </div>

      <!-- Pending OT Hours Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Pending Approval
            </p>
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">
              {{ stats.pending_ot_hours }} <span class="text-sm font-semibold">Hrs</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
          >
            <i class="mdi mdi-clock-alert-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
          <i class="mdi mdi-information-outline text-amber-500 text-xs"></i>
          <span>Awaiting Manager Sign-off</span>
        </div>
      </div>
    </div>

    <!-- View Mode Tabs & Filter Container -->
    <div
      class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm space-y-4"
    >
      <!-- Top Navigation Tabs & Quick Search -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 dark:border-slate-700/60 pb-4">
        <!-- View Mode Navigation Pills -->
        <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-900/60 p-1 border border-slate-200/60 dark:border-slate-700">
          <button
            @click="activeTab = 'logs'"
            :class="[
              'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer',
              activeTab === 'logs'
                ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-sm'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <i class="mdi mdi-format-list-bulleted text-sm"></i>
            <span>Overtime Logs</span>
          </button>

          <button
            @click="activeTab = 'employee_summary'"
            :class="[
              'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer',
              activeTab === 'employee_summary'
                ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-sm'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <i class="mdi mdi-account-group-outline text-sm"></i>
            <span>Employee Summaries</span>
          </button>

          <button
            @click="activeTab = 'department_summary'"
            :class="[
              'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer',
              activeTab === 'department_summary'
                ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-sm'
                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            <i class="mdi mdi-domain text-sm"></i>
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

      <!-- Secondary Filters Bar -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="space-y-1">
          <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Department</label>
          <CSelect
            v-model="selectedDepartment"
            :options="departmentOptions"
            placeholder="All Departments"
          />
        </div>

        <div class="space-y-1">
          <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Approval Status</label>
          <CSelect
            v-model="selectedStatus"
            :options="statusOptions"
            placeholder="All Statuses"
          />
        </div>

        <div class="space-y-1">
          <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pay Period</label>
          <CSelect
            v-model="selectedPayPeriod"
            :options="payPeriodOptions"
            placeholder="All Pay Periods"
          />
        </div>
      </div>
    </div>

    <!-- TAB 1: Overtime Logs Table -->
    <div v-if="activeTab === 'logs'" class="space-y-4">
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden"
      >
        <!-- Mouse Drag-to-Scroll Container -->
        <div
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
                <th class="py-3.5 px-4">Date</th>
                <th class="py-3.5 px-4 text-center">Time Range</th>
                <th class="py-3.5 px-4 text-center">Plan Hrs</th>
                <th class="py-3.5 px-4 text-center">Approved OT</th>
                <th class="py-3.5 px-4 text-center">Status</th>
                <th class="py-3.5 px-4">Pay Period</th>
                <th class="py-3.5 px-4 text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
              <tr
                v-for="rec in filteredRecords"
                :key="rec.id"
                class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
              >
                <!-- Monospace Doc Number -->
                <td class="py-3.5 px-4 font-mono font-bold text-cyan-600 dark:text-cyan-400 whitespace-nowrap">
                  {{ rec.docnumber }}
                </td>

                <!-- Employee Badge -->
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-700 dark:text-cyan-300 font-bold text-xs shrink-0">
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

                <!-- Department & Position -->
                <td class="py-3.5 px-4">
                  <p class="font-semibold text-slate-800 dark:text-slate-200">{{ rec.department }}</p>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ rec.position }}</p>
                </td>

                <!-- Date -->
                <td class="py-3.5 px-4 font-semibold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                  {{ rec.date }}
                </td>

                <!-- Time Range -->
                <td class="py-3.5 px-4 text-center font-mono text-xs text-slate-700 dark:text-slate-300 whitespace-nowrap">
                  {{ rec.stime }} - {{ rec.etime }}
                </td>

                <!-- Plan Hrs -->
                <td class="py-3.5 px-4 text-center font-bold text-slate-600 dark:text-slate-400">
                  {{ rec.planhrs }} hrs
                </td>

                <!-- Actual Approved OT Hrs -->
                <td class="py-3.5 px-4 text-center font-black text-cyan-600 dark:text-cyan-400 text-sm">
                  {{ rec.hrs }} hrs
                </td>

                <!-- Status Badge -->
                <td class="py-3.5 px-4 text-center">
                  <StatusBadge :status="rec.approval_status" />
                </td>

                <!-- Pay Period -->
                <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300 whitespace-nowrap">
                  {{ rec.pay_period }}
                </td>

                <!-- Actions -->
                <td class="py-3.5 px-4 text-right">
                  <button
                    @click="openDetailModal(rec)"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 hover:bg-cyan-100 text-cyan-700 dark:text-cyan-300 font-bold text-xs transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-eye-outline text-sm"></i>
                    <span>Details</span>
                  </button>
                </td>
              </tr>

              <tr v-if="filteredRecords.length === 0">
                <td colspan="10" class="p-0">
                  <EmptyState
                    title="No Overtime Logs Found"
                    description="No overtime application records match your current search query or date range."
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination Bar -->
        <div v-if="pagination.total > 0" class="p-4 border-t border-slate-200/60 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4">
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

    <!-- TAB 2: Employee Summaries Table -->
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
                <th class="py-3.5 px-4">Department</th>
                <th class="py-3.5 px-4 text-center">Applications</th>
                <th class="py-3.5 px-4 text-center">Approved OT</th>
                <th class="py-3.5 px-4 text-center">Pending OT</th>
                <th class="py-3.5 px-4 text-center">Disapproved OT</th>
                <th class="py-3.5 px-4 text-right">Total OT Rendered</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
              <tr
                v-for="emp in employeeSummaries"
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
                  <span class="font-semibold text-slate-700 dark:text-slate-300">{{ emp.department }}</span>
                </td>
                <td class="py-3.5 px-4 text-center font-bold text-slate-900 dark:text-white">{{ emp.total_applications }}</td>
                <td class="py-3.5 px-4 text-center font-bold text-emerald-600 dark:text-emerald-400">{{ emp.approved_ot_hrs }} hrs</td>
                <td class="py-3.5 px-4 text-center font-bold text-amber-600 dark:text-amber-400">{{ emp.pending_ot_hrs }} hrs</td>
                <td class="py-3.5 px-4 text-center font-bold text-rose-600 dark:text-rose-400">{{ emp.disapproved_ot_hrs }} hrs</td>
                <td class="py-3.5 px-4 text-right font-black text-cyan-600 dark:text-cyan-400 text-sm">{{ emp.total_ot_hrs }} hrs</td>
              </tr>
              <tr v-if="employeeSummaries.length === 0">
                <td colspan="7" class="p-0">
                  <EmptyState
                    title="No Employee Overtime Summaries Found"
                    description="No employee overtime summary records match your search query or department filter."
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination for Employee Summaries -->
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

    <!-- TAB 3: Department Breakdown Cards -->
    <div v-else-if="activeTab === 'department_summary'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
      <div
        v-for="dept in departmentStats"
        :key="dept.department"
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm space-y-4 hover:border-cyan-500/50 hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200/60 dark:border-cyan-800/40">
            <i class="mdi mdi-domain text-sm"></i>
            {{ dept.department }}
          </span>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400">
            {{ dept.total_applications }} Applications
          </span>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-2">
          <div class="bg-slate-50 dark:bg-slate-900/60 p-3 rounded-xl border border-slate-100 dark:border-slate-700/60">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Approved OT</p>
            <h4 class="text-lg font-black text-emerald-600 dark:text-emerald-400 mt-0.5">{{ dept.approved_hrs }} hrs</h4>
          </div>

          <div class="bg-slate-50 dark:bg-slate-900/60 p-3 rounded-xl border border-slate-100 dark:border-slate-700/60">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Rendered</p>
            <h4 class="text-lg font-black text-cyan-600 dark:text-cyan-400 mt-0.5">{{ dept.total_ot_hrs }} hrs</h4>
          </div>
        </div>

        <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-100 dark:border-slate-700/60">
          <span class="text-slate-500 dark:text-slate-400">Pending Approval:</span>
          <span class="font-bold text-amber-600 dark:text-amber-400">{{ dept.pending_hrs }} hrs</span>
        </div>
      </div>
    </div>

    <!-- Overtime Detail Modal -->
    <Modal
      :show="isDetailModalOpen"
      @update:show="isDetailModalOpen = $event"
      dialogClass="max-w-2xl"
    >
      <div v-if="selectedRecord" class="flex flex-col">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-slate-200/60 dark:border-slate-700/60 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i class="mdi mdi-clock-check-outline text-cyan-600 dark:text-cyan-400 text-xl"></i>
            <h3 class="font-black text-slate-900 dark:text-white text-base">Overtime Application Details</h3>
          </div>
          <button
            @click="closeDetailModal"
            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          >
            <i class="mdi mdi-close text-xl"></i>
          </button>
        </div>

        <!-- Body Content -->
        <div class="px-6 py-5 space-y-5 text-xs text-slate-700 dark:text-slate-200 max-h-[75vh] overflow-y-auto">
          <!-- Document Header -->
          <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/60 dark:border-slate-700">
            <div>
              <p class="text-[10px] font-bold uppercase text-slate-400">Document Number</p>
              <p class="font-mono text-sm font-black text-cyan-600 dark:text-cyan-400">{{ selectedRecord.docnumber }}</p>
            </div>
            <StatusBadge :status="selectedRecord.approval_status" />
          </div>

          <!-- Employee Information -->
          <div class="grid grid-cols-2 gap-3">
            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Employee</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.fullname }}</p>
              <p class="font-mono text-[11px] text-slate-500">{{ selectedRecord.empid }}</p>
            </div>

            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Department / Position</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.department }}</p>
              <p class="text-[11px] text-slate-500">{{ selectedRecord.position }}</p>
            </div>
          </div>

          <!-- Schedule & Duration Details -->
          <div class="grid grid-cols-3 gap-3">
            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Date</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.date }}</p>
            </div>

            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Time Range</p>
              <p class="font-mono font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.stime }} - {{ selectedRecord.etime }}</p>
            </div>

            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Approved OT</p>
              <p class="font-bold text-cyan-600 dark:text-cyan-400 mt-0.5">{{ selectedRecord.hrs }} Hrs (Plan: {{ selectedRecord.planhrs }}h)</p>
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
              Approvers Approval Trail
            </p>
            <div class="divide-y divide-slate-100 dark:divide-slate-700/60 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden">
              <div
                v-for="(app, idx) in selectedRecord.approvers"
                :key="idx"
                class="p-3 flex items-center justify-between"
              >
                <div>
                  <p class="font-bold text-slate-900 dark:text-white">{{ app.name }}</p>
                  <p class="text-[11px] text-slate-500">{{ app.role }}</p>
                </div>
                <div class="text-right space-y-0.5">
                  <StatusBadge :status="app.status" />
                  <p class="text-[10px] text-slate-400 font-mono">{{ app.date }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer Actions -->
        <div class="px-6 py-3.5 border-t border-slate-200/60 dark:border-slate-700/60 flex items-center justify-end bg-slate-50/50 dark:bg-slate-800/50">
          <button
            @click="closeDetailModal"
            class="px-4 py-2 rounded-xl bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 text-xs font-bold text-slate-700 dark:text-slate-200 transition-all cursor-pointer"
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
import { useOvertimeReport } from "../../../composables/useOvertimeReport";

const breadcrumbs = [
  { label: "PAYROLL ACCESS", link: "/payroll/dashboard" },
  { label: "Reports", link: "/payroll/reports" },
  { label: "Timekeeping Reports", link: "/payroll/timekeeping-reports" },
  { label: "Overtime Report", active: true }
];

const {
  isLoading,
  activeTab,
  filteredRecords,
  employeeSummaries,
  empPagination,
  changeEmpPage,
  departmentStats,
  stats,
  departmentsList,
  payPeriodsList,
  pagination,
  searchQuery,
  selectedDepartment,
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
} = useOvertimeReport();

// Option formatters for global <CSelect>
const departmentOptions = computed(() => {
  return departmentsList.value.map(dept => ({
    value: dept === "All Departments" ? "" : dept,
    label: dept
  }));
});

const statusOptions = [
  { value: "", label: "All Statuses" },
  { value: "Approved", label: "Approved Only" },
  { value: "Pending", label: "Pending Approval" },
  { value: "Disapproved", label: "Disapproved" }
];

const payPeriodOptions = computed(() => {
  const options = [{ value: "", label: "All Pay Periods" }];
  payPeriodsList.value.forEach(p => {
    options.push({ value: String(p.id), label: p.period_label });
  });
  return options;
});
</script>

<style scoped></style>