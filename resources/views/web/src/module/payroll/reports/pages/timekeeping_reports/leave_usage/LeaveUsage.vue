<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Leave Usage Report Data..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Leave Usage Report"
      description="Track, audit, and analyze employee leave applications, paid vs unpaid leave days, and payroll processing statuses across departments."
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
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">
              {{ stats.total_applications }} <span class="text-sm font-semibold">Logs</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
          >
            <i class="mdi mdi-file-document-check-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-amber-600 dark:text-amber-400">{{ stats.active_employees_on_leave }} On Leave Currently</span>
          <span>in active period</span>
        </div>
      </div>

      <!-- Days Used Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total Days Rendered
            </p>
            <h3 class="mt-1 text-2xl font-black text-cyan-600 dark:text-cyan-400">
              {{ stats.total_days_used }} <span class="text-sm font-semibold">Days</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40"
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

      <!-- Active Leave Personnel Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Leave Personnel
            </p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
              {{ stats.active_employees_on_leave }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-200/60 dark:border-slate-600"
          >
            <i class="mdi mdi-account-group text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-slate-700 dark:text-slate-300">Unique Staff</span>
          <span>with filed leaves</span>
        </div>
      </div>

      <!-- Processed Status Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Payroll Processed
            </p>
            <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">
              {{ stats.total_paid_days }} <span class="text-sm font-semibold">Days</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40"
          >
            <i class="mdi mdi-check-decagram text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-emerald-600 dark:text-emerald-400">Locked Status</span>
          <span>verified in payroll</span>
        </div>
      </div>
    </div>

    <!-- Main Content Container -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
      <!-- Tabs Navigation & Filter Controls Toolbar -->
      <div class="p-4 md:p-6 border-b border-slate-200/60 dark:border-slate-700 space-y-4">
        <!-- Top Toolbar: Navigation Tabs -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div class="flex items-center p-1 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800">
            <button
              @click="activeTab = 'logs'"
              :class="[
                'px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer flex items-center gap-2',
                activeTab === 'logs'
                  ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-sm'
                  : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              <i class="mdi mdi-format-list-bulleted text-sm"></i>
              <span>Leave Logs</span>
            </button>

            <button
              @click="activeTab = 'employee_summary'"
              :class="[
                'px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer flex items-center gap-2',
                activeTab === 'employee_summary'
                  ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-sm'
                  : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              <i class="mdi mdi-account-group text-sm"></i>
              <span>Employee Balances</span>
            </button>

            <button
              @click="activeTab = 'type_summary'"
              :class="[
                'px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer flex items-center gap-2',
                activeTab === 'type_summary'
                  ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-sm'
                  : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              <i class="mdi mdi-chart-pie-outline text-sm"></i>
              <span>Leave Type Stats</span>
            </button>
          </div>
        </div>

        <!-- Filters Toolbar -->
        <div v-if="activeTab !== 'type_summary'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2">
          <!-- Search Input with Clear Button -->
          <div class="relative flex items-center">
            <i class="mdi mdi-magnify absolute left-3 text-slate-400 text-base pointer-events-none"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search employee, ID..."
              class="w-full h-9.5 pl-9 pr-8 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 focus:bg-white dark:focus:bg-slate-900 transition-all"
            />
            <button
              v-if="searchQuery"
              @click="searchQuery = ''"
              type="button"
              class="absolute right-2.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer p-0.5"
              title="Clear search"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- Department Filter -->
          <CSelect
            v-model="selectedDepartment"
            :options="departmentsList"
            placeholder="All Departments"
          />

          <!-- Leave Type Filter -->
          <CSelect
            v-model="selectedLeaveType"
            :options="leaveTypesList"
            placeholder="All Leave Types"
          />

          <!-- Pay Period Filter -->
          <CSelect
            v-model="selectedPayPeriod"
            :options="payPeriodsList.map(p => p.period_label)"
            placeholder="All Pay Periods"
          />
        </div>
      </div>

      <!-- Tab 1: Leave Applications Logs Table -->
      <div v-if="activeTab === 'logs'" class="relative">
        <TableSkeleton v-if="isLoading && records.length === 0" :rows="5" :cols="8" />

        <div
          v-else-if="records.length > 0"
          ref="tableContainerRef"
          @mousedown="startDrag"
          class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
        >
          <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300">
            <thead class="bg-slate-50 dark:bg-slate-800/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200/60 dark:border-slate-700">
              <tr>
                <th class="py-3.5 px-4">Employee ID</th>
                <th class="py-3.5 px-4">Employee Name</th>
                <th class="py-3.5 px-4">Department & Position</th>
                <th class="py-3.5 px-4">Leave Dates</th>
                <th class="py-3.5 px-4 text-center">Leave Type</th>
                <th class="py-3.5 px-4 text-center">Paid / Unpaid</th>
                <th class="py-3.5 px-4 text-center">Days</th>
                <th class="py-3.5 px-4 text-center">Payroll Status</th>
                <th class="py-3.5 px-4 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60">
              <tr
                v-for="row in records"
                :key="row.id"
                class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors"
              >
                <!-- Emp ID -->
                <td class="py-3.5 px-4">
                  <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-900 dark:text-white">
                    <i class="mdi mdi-card-account-details-outline shrink-0 text-cyan-600 dark:text-cyan-400 text-sm"></i>
                    <span>{{ row.empid }}</span>
                  </div>
                </td>

                <!-- Employee Name -->
                <td class="py-3.5 px-4 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                  {{ row.fullname }}
                </td>

                <!-- Department & Position -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="font-medium text-slate-800 dark:text-slate-200">{{ row.department }}</div>
                  <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ row.position }}</div>
                </td>

                <!-- Leave Dates -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="font-bold text-slate-800 dark:text-slate-200">{{ row.date_from }}</div>
                  <div v-if="row.date_to && row.date_to !== row.date_from" class="text-[11px] text-slate-500 dark:text-slate-400">To: {{ row.date_to }}</div>
                </td>

                <!-- Leave Type Badge -->
                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                  <span
                    :class="[
                      'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold border',
                      getLeaveBadgeClasses(row.leavetype_alias || row.leave_alias)
                    ]"
                  >
                    <span>{{ row.leavetype_alias || row.leave_alias }} - {{ row.leavetype_name || row.leave_type }}</span>
                  </span>
                </td>

                <!-- Paid / Unpaid Badge -->
                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                  <span
                    :class="[
                      'inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full border shadow-xs',
                      (row.is_paid || row.paid)
                        ? 'bg-emerald-100 text-emerald-800 border-emerald-300 dark:bg-emerald-950/80 dark:text-emerald-300 dark:border-emerald-800'
                        : 'bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-950/80 dark:text-amber-300 dark:border-amber-800'
                    ]"
                  >
                    <i :class="(row.is_paid || row.paid) ? 'mdi mdi-cash-check text-xs' : 'mdi mdi-cash-minus text-xs'"></i>
                    <span>{{ (row.is_paid || row.paid) ? 'Paid Benefit' : 'Unpaid Leave' }}</span>
                  </span>
                </td>

                <!-- Days -->
                <td class="py-3.5 px-4 text-center whitespace-nowrap font-black text-cyan-600 dark:text-cyan-400">
                  {{ row.days }} Days
                </td>

                <!-- Payroll Status -->
                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                  <span
                    :class="[
                      'inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full border',
                      row.payroll_status === 'Processed'
                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400 dark:border-emerald-800'
                        : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-400 dark:border-amber-800'
                    ]"
                  >
                    <i :class="row.payroll_status === 'Processed' ? 'mdi mdi-check-circle' : 'mdi mdi-clock-outline'"></i>
                    <span>{{ row.payroll_status }}</span>
                  </span>
                </td>

                <!-- Action Button -->
                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                  <button
                    @click="openDetailModal(row)"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold text-cyan-600 dark:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-950/60 border border-cyan-200/60 dark:border-cyan-800/40 transition-all cursor-pointer"
                  >
                    <i class="mdi mdi-eye text-sm"></i>
                    <span>Audit Details</span>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <EmptyState
          v-else
          icon="mdi-account-arrow-right"
          title="No Leave Logs Found"
          description="There are no employee leave records found for the selected filters or pay period."
        />

        <!-- Pagination Footer Toolbar -->
        <div v-if="records.length > 0" class="p-4 border-t border-slate-200/60 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4">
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

      <!-- Tab 2: Employee Summaries Table -->
      <div v-else-if="activeTab === 'employee_summary'" class="relative">
        <TableSkeleton v-if="isLoading && employeeSummaries.length === 0" :rows="5" :cols="6" />

        <div
          v-else-if="employeeSummaries.length > 0"
          ref="tableContainerRef"
          @mousedown="startDrag"
          class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
        >
          <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300">
            <thead class="bg-slate-50 dark:bg-slate-800/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200/60 dark:border-slate-700">
              <tr>
                <th class="py-3.5 px-4">Employee ID</th>
                <th class="py-3.5 px-4">Employee Name</th>
                <th class="py-3.5 px-4">Department & Position</th>
                <th class="py-3.5 px-4 text-center">Total Filed Leaves</th>
                <th class="py-3.5 px-4 text-center">Total Paid Days</th>
                <th class="py-3.5 px-4 text-center">Total Unpaid Days</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60">
              <tr
                v-for="emp in employeeSummaries"
                :key="emp.idacct"
                class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors"
              >
                <td class="py-3.5 px-4">
                  <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-900 dark:text-white">
                    <i class="mdi mdi-card-account-details-outline shrink-0 text-cyan-600 dark:text-cyan-400 text-sm"></i>
                    <span>{{ emp.empid }}</span>
                  </div>
                </td>
                <td class="py-3.5 px-4 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                  {{ emp.fullname }}
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="font-medium text-slate-800 dark:text-slate-200">{{ emp.department }}</div>
                  <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ emp.position }}</div>
                </td>
                <td class="py-3.5 px-4 text-center whitespace-nowrap font-bold text-amber-600 dark:text-amber-400">
                  {{ emp.total_applications }} leaves
                </td>
                <td class="py-3.5 px-4 text-center whitespace-nowrap font-bold text-emerald-600 dark:text-emerald-400">
                  {{ emp.total_paid_days }} days
                </td>
                <td class="py-3.5 px-4 text-center whitespace-nowrap font-black text-amber-600 dark:text-amber-400">
                  {{ emp.total_unpaid_days }} days
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <EmptyState
          v-else
          icon="mdi-account-off-outline"
          title="No Employee Balances Available"
          description="No employee leave summary data found for the active criteria."
        />

        <!-- Pagination Footer Toolbar -->
        <div v-if="employeeSummaries.length > 0" class="p-4 border-t border-slate-200/60 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4">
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

      <!-- Tab 3: High-Contrast Leave Type Breakdown Cards Grid & Summary Table -->
      <div v-else-if="activeTab === 'type_summary'" class="p-6 space-y-6">
        <!-- Overview Banner Bar for Leave Types -->
        <div class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white p-5 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div>
            <h3 class="font-black text-white text-base flex items-center gap-2.5 tracking-wide">
              <i class="mdi mdi-chart-pie text-cyan-400 text-xl"></i>
              <span>Leave Type Usage & Distribution Breakdown</span>
            </h3>
            <p class="text-xs text-slate-300 mt-1">
              High-contrast metrics showing total applications, total days used, and paid benefit classification per leave type.
            </p>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            <span class="px-3.5 py-1.5 rounded-xl bg-cyan-500/20 text-cyan-300 font-black text-xs border border-cyan-400/30 backdrop-blur-md">
              {{ typeStats.length }} Configured Types
            </span>
          </div>
        </div>

        <!-- High-Contrast Leave Type Cards Grid -->
        <div v-if="typeStats.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          <div
            v-for="stat in typeStats"
            :key="stat.leavetype_alias || stat.leave_alias"
            class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm space-y-4 hover:border-cyan-500/80 transition-all duration-300"
          >
            <!-- Card Header -->
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-3.5">
              <div class="flex items-center gap-2.5">
                <span :class="['px-3 py-1 rounded-xl text-xs font-black border uppercase tracking-wider shadow-xs', getLeaveTheme(stat.leavetype_alias || stat.leave_alias).badge]">
                  {{ stat.leavetype_alias || stat.leave_alias }}
                </span>
                <span class="font-extrabold text-slate-900 dark:text-white text-sm truncate max-w-40" :title="stat.leavetype_name || stat.leave_type">
                  {{ stat.leavetype_name || stat.leave_type }}
                </span>
              </div>

              <!-- Bold High-Contrast Paid/Unpaid Badge -->
              <span
                :class="[
                  'px-3 py-1 rounded-full text-xs font-extrabold border shrink-0 shadow-xs flex items-center gap-1',
                  stat.is_paid
                    ? 'bg-emerald-100 text-emerald-900 border-emerald-300 dark:bg-emerald-950 dark:text-emerald-300 dark:border-emerald-700'
                    : 'bg-amber-100 text-amber-900 border-amber-300 dark:bg-amber-950 dark:text-amber-300 dark:border-amber-700'
                ]"
              >
                <i :class="stat.is_paid ? 'mdi mdi-cash-check text-xs' : 'mdi mdi-cash-minus text-xs'"></i>
                <span>{{ stat.is_paid ? 'Paid Benefit' : 'Unpaid' }}</span>
              </span>
            </div>

            <!-- High-Contrast Metrics Grid -->
            <div class="grid grid-cols-2 gap-3 text-xs">
              <div class="p-3.5 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                <span class="text-slate-600 dark:text-slate-300 font-bold flex items-center gap-1.5">
                  <i class="mdi mdi-file-document-outline text-amber-500 text-sm"></i>
                  <span>Applications</span>
                </span>
                <p class="text-lg font-black text-amber-600 dark:text-amber-400 mt-1">
                  {{ stat.total_applications }} <span class="text-xs font-bold">Logs</span>
                </p>
              </div>

              <div :class="['p-3.5 rounded-xl border', getLeaveTheme(stat.leavetype_alias || stat.leave_alias).bgBox]">
                <span :class="['font-bold flex items-center gap-1.5', getLeaveTheme(stat.leavetype_alias || stat.leave_alias).text]">
                  <i class="mdi mdi-calendar-range text-sm"></i>
                  <span>Days Rendered</span>
                </span>
                <p :class="['text-lg font-black mt-1', getLeaveTheme(stat.leavetype_alias || stat.leave_alias).text]">
                  {{ stat.total_days_used }} <span class="text-xs font-bold">Days</span>
                </p>
              </div>
            </div>

            <!-- Additional Detail Strip -->
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 flex items-center justify-between text-xs">
              <span class="text-slate-600 dark:text-slate-300 font-bold">Hours Equivalent:</span>
              <span class="font-black text-slate-900 dark:text-white font-mono text-sm">{{ stat.total_hours_used }} Hrs</span>
            </div>

            <!-- Progress Bar Share -->
            <div class="space-y-1.5 pt-1">
              <div class="flex justify-between text-xs font-bold text-slate-700 dark:text-slate-300">
                <span>Usage Share</span>
                <span :class="['font-black', getLeaveTheme(stat.leavetype_alias || stat.leave_alias).text]">
                  {{ getUsagePercentage(stat.total_days_used) }}%
                </span>
              </div>
              <div class="h-2.5 w-full rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                <div
                  :class="['h-full rounded-full transition-all duration-500', getLeaveTheme(stat.leavetype_alias || stat.leave_alias).bar]"
                  :style="{ width: getUsagePercentage(stat.total_days_used) + '%' }"
                ></div>
              </div>
            </div>
          </div>
        </div>

        <EmptyState
          v-else
          icon="mdi-chart-pie-off"
          title="No Leave Type Statistics"
          description="No leave type breakdown data available."
        />

        <!-- High-Contrast Leave Type Table Matrix View -->
        <div v-if="typeStats.length > 0" class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden shadow-sm">
          <div class="px-5 py-3.5 bg-slate-900 text-white font-bold text-xs flex items-center gap-2">
            <i class="mdi mdi-table text-cyan-400 text-base"></i>
            <span class="uppercase tracking-wider font-black">Leave Type Summary Matrix</span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700 dark:text-slate-200">
              <thead class="bg-slate-100 dark:bg-slate-900 text-[11px] font-black uppercase tracking-wider text-slate-800 dark:text-slate-200 border-b border-slate-200 dark:border-slate-700">
                <tr>
                  <th class="py-3.5 px-4">Code</th>
                  <th class="py-3.5 px-4">Leave Type Name</th>
                  <th class="py-3.5 px-4 text-center">Classification</th>
                  <th class="py-3.5 px-4 text-center">Applications</th>
                  <th class="py-3.5 px-4 text-center">Total Days</th>
                  <th class="py-3.5 px-4 text-center">Total Hours</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                <tr v-for="stat in typeStats" :key="'tbl_' + (stat.leavetype_alias || stat.leave_alias)" class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                  <td class="py-3.5 px-4 font-mono font-bold">
                    <span :class="['px-2.5 py-1 rounded-lg text-xs font-black border uppercase tracking-wider', getLeaveTheme(stat.leavetype_alias || stat.leave_alias).badge]">
                      {{ stat.leavetype_alias || stat.leave_alias }}
                    </span>
                  </td>
                  <td class="py-3.5 px-4 font-extrabold text-slate-900 dark:text-white">
                    {{ stat.leavetype_name || stat.leave_type }}
                  </td>
                  <td class="py-3.5 px-4 text-center">
                    <span
                      :class="[
                        'px-3 py-1 rounded-full text-xs font-extrabold border',
                        stat.is_paid
                          ? 'bg-emerald-100 text-emerald-900 border-emerald-300 dark:bg-emerald-950 dark:text-emerald-300 dark:border-emerald-700'
                          : 'bg-amber-100 text-amber-900 border-amber-300 dark:bg-amber-950 dark:text-amber-300 dark:border-amber-700'
                      ]"
                    >
                      {{ stat.is_paid ? 'Paid Benefit' : 'Unpaid' }}
                    </span>
                  </td>
                  <td class="py-3.5 px-4 text-center font-black text-amber-600 dark:text-amber-400 text-sm">
                    {{ stat.total_applications }}
                  </td>
                  <td class="py-3.5 px-4 text-center font-black text-cyan-700 dark:text-cyan-300 text-sm">
                    {{ stat.total_days_used }} Days
                  </td>
                  <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-900 dark:text-white">
                    {{ stat.total_hours_used }} hrs
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Leave Application Audit Details Modal -->
    <Modal
      :show="isDetailModalOpen"
      @update:show="isDetailModalOpen = $event"
      dialogClass="max-w-2xl"
    >
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-account-arrow-right text-cyan-600 dark:text-cyan-400 text-lg"></i>
          <span>Leave Application Audit Details</span>
        </h3>
        <button @click="closeDetailModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <div v-if="selectedRecord" class="p-6 space-y-6">
        <!-- Top Profile Banner Card -->
        <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 p-4 flex items-center gap-4">
          <div class="h-12 w-12 rounded-full bg-cyan-600 text-white flex items-center justify-center font-bold text-base shadow-sm">
            {{ selectedRecord.fullname ? selectedRecord.fullname.charAt(0) : 'E' }}
          </div>
          <div class="flex-1 min-w-0">
            <h4 class="text-sm font-bold text-slate-900 dark:text-white truncate">
              {{ selectedRecord.fullname }}
            </h4>
            <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
              <span class="font-mono font-bold text-cyan-600 dark:text-cyan-400">ID: {{ selectedRecord.empid }}</span>
              <span>•</span>
              <span>{{ selectedRecord.department }}</span>
              <span>•</span>
              <span>{{ selectedRecord.position }}</span>
            </div>
          </div>
        </div>

        <!-- Incident Timing Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 p-3.5 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Leave Duration
            </p>
            <div class="mt-1 flex items-center gap-2 font-bold text-slate-900 dark:text-white text-base">
              <i class="mdi mdi-calendar-range text-cyan-600 dark:text-cyan-400"></i>
              <span>{{ selectedRecord.date_from }} to {{ selectedRecord.date_to }}</span>
            </div>
            <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">{{ selectedRecord.days }} Total Days</p>
          </div>

          <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 p-3.5 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Leave Classification
            </p>
            <div class="mt-1 flex items-center gap-2 font-bold text-cyan-600 dark:text-cyan-400 text-base">
              <span :class="['px-2 py-0.5 rounded-md text-xs font-extrabold border', getLeaveBadgeClasses(selectedRecord.leavetype_alias || selectedRecord.leave_alias)]">
                {{ selectedRecord.leavetype_alias || selectedRecord.leave_alias }}
              </span>
              <span>{{ selectedRecord.leavetype_name || selectedRecord.leave_type }}</span>
            </div>
            <p class="mt-1 text-[11px] font-semibold text-emerald-600 dark:text-emerald-400">
              {{ selectedRecord.is_paid ? 'Paid Leave Benefit' : 'Unpaid Leave' }}
            </p>
          </div>
        </div>

        <!-- Details List -->
        <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 divide-y divide-slate-200/60 dark:divide-slate-700/60 text-xs">
          <div class="p-3.5 flex justify-between items-center">
            <span class="text-slate-500 dark:text-slate-400 font-medium">Document Reference</span>
            <span class="font-mono font-bold text-slate-900 dark:text-white">{{ selectedRecord.docnumber }}</span>
          </div>

          <div class="p-3.5 flex justify-between items-center">
            <span class="text-slate-500 dark:text-slate-400 font-medium">Pay Period</span>
            <span class="font-bold text-slate-900 dark:text-white">{{ selectedRecord.pay_period }}</span>
          </div>

          <div class="p-3.5 flex justify-between items-center">
            <span class="text-slate-500 dark:text-slate-400 font-medium">Payroll Processing Status</span>
            <span
              :class="[
                'inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full border',
                selectedRecord.payroll_status === 'Processed'
                  ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400 dark:border-emerald-800'
                  : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-400 dark:border-amber-800'
              ]"
            >
              <i :class="selectedRecord.payroll_status === 'Processed' ? 'mdi mdi-check-circle' : 'mdi mdi-clock-outline'"></i>
              <span>{{ selectedRecord.payroll_status }}</span>
            </span>
          </div>

          <div class="p-3.5">
            <span class="text-slate-500 dark:text-slate-400 font-medium block mb-1">Reason / Justification</span>
            <p class="text-slate-800 dark:text-slate-200 italic bg-slate-50 dark:bg-slate-900 p-2.5 rounded-lg border border-slate-200/60 dark:border-slate-700">
              {{ selectedRecord.reason || selectedRecord.remarks || 'No specific leave reason provided.' }}
            </p>
          </div>
        </div>
      </div>

      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
        <button
          @click="closeDetailModal"
          class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-300 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 transition-all cursor-pointer"
        >
          Close
        </button>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import Modal from '@/src/components/Modal.vue';
import { useLeaveUsage } from '../../../composables/useLeaveUsage';

const {
  isLoading,
  activeTab,
  records,
  employeeSummaries,
  typeStats,
  stats,
  departmentsList,
  leaveTypesList,
  payPeriodsList,
  pagination,
  empPagination,
  searchQuery,
  selectedDepartment,
  selectedLeaveType,
  selectedStatus,
  selectedPayPeriod,
  perPage,
  isDetailModalOpen,
  selectedRecord,
  tableContainerRef,
  startDrag,
  breadcrumbs,
  changePage,
  changeEmpPage,
  openDetailModal,
  closeDetailModal,
  exportToExcel,
  printReport
} = useLeaveUsage();

function getLeaveTheme(alias: string) {
  switch (alias) {
    case 'VL':
      return {
        badge: 'bg-cyan-100 dark:bg-cyan-950 text-cyan-900 dark:text-cyan-200 border-cyan-300 dark:border-cyan-700 font-black',
        bar: 'bg-cyan-500',
        text: 'text-cyan-800 dark:text-cyan-300 font-extrabold',
        bgBox: 'bg-cyan-50 dark:bg-cyan-950/50 border-cyan-200 dark:border-cyan-800/60'
      };
    case 'SL':
      return {
        badge: 'bg-rose-100 dark:bg-rose-950 text-rose-900 dark:text-rose-200 border-rose-300 dark:border-rose-700 font-black',
        bar: 'bg-rose-500',
        text: 'text-rose-800 dark:text-rose-300 font-extrabold',
        bgBox: 'bg-rose-50 dark:bg-rose-950/50 border-rose-200 dark:border-rose-800/60'
      };
    case 'EL':
      return {
        badge: 'bg-amber-100 dark:bg-amber-950 text-amber-900 dark:text-amber-200 border-amber-300 dark:border-amber-700 font-black',
        bar: 'bg-amber-500',
        text: 'text-amber-800 dark:text-amber-300 font-extrabold',
        bgBox: 'bg-amber-50 dark:bg-amber-950/50 border-amber-200 dark:border-amber-800/60'
      };
    case 'PL':
      return {
        badge: 'bg-blue-100 dark:bg-blue-950 text-blue-900 dark:text-blue-200 border-blue-300 dark:border-blue-700 font-black',
        bar: 'bg-blue-500',
        text: 'text-blue-800 dark:text-blue-300 font-extrabold',
        bgBox: 'bg-blue-50 dark:bg-blue-950/50 border-blue-200 dark:border-blue-800/60'
      };
    case 'ML':
      return {
        badge: 'bg-purple-100 dark:bg-purple-950 text-purple-900 dark:text-purple-200 border-purple-300 dark:border-purple-700 font-black',
        bar: 'bg-purple-500',
        text: 'text-purple-800 dark:text-purple-300 font-extrabold',
        bgBox: 'bg-purple-50 dark:bg-purple-950/50 border-purple-200 dark:border-purple-800/60'
      };
    case 'SPL':
      return {
        badge: 'bg-emerald-100 dark:bg-emerald-950 text-emerald-900 dark:text-emerald-200 border-emerald-300 dark:border-emerald-700 font-black',
        bar: 'bg-emerald-500',
        text: 'text-emerald-800 dark:text-emerald-300 font-extrabold',
        bgBox: 'bg-emerald-50 dark:bg-emerald-950/50 border-emerald-200 dark:border-emerald-800/60'
      };
    default:
      return {
        badge: 'bg-indigo-100 dark:bg-indigo-950 text-indigo-900 dark:text-indigo-200 border-indigo-300 dark:border-indigo-700 font-black',
        bar: 'bg-indigo-500',
        text: 'text-indigo-800 dark:text-indigo-300 font-extrabold',
        bgBox: 'bg-indigo-50 dark:bg-indigo-950/50 border-indigo-200 dark:border-indigo-800/60'
      };
  }
}

function getLeaveBadgeClasses(alias: string) {
  return getLeaveTheme(alias).badge;
}

function getUsagePercentage(days: number): number {
  if (!stats.value || !stats.value.total_days_used || stats.value.total_days_used === 0) return 0;
  return Math.round((days / stats.value.total_days_used) * 100);
}
</script>