<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Absences Report Data..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Absences Report"
      description="Comprehensive audit of employee unexcused absences, AWOL cases, unpaid leave deductions, and payroll processing statuses."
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
      <!-- Total Absences Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total Absences
            </p>
            <h3 class="mt-1 text-2xl font-black text-rose-600 dark:text-rose-400">
              {{ stats.total_absences_count }} <span class="text-sm font-semibold">Days</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/40"
          >
            <i class="mdi mdi-calendar-remove text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-rose-600 dark:text-rose-400">{{ stats.unexcused_absences_count }} Unexcused</span>
          <span>across current pay period</span>
        </div>
      </div>

      <!-- Absent Employees Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Absent Employees
            </p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
              {{ stats.total_employees_absent }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
          >
            <i class="mdi mdi-account-group text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-amber-600 dark:text-amber-400">Unique Personnel</span>
          <span>with logged absences</span>
        </div>
      </div>

      <!-- Total Deducted Hours Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Deducted Hours
            </p>
            <h3 class="mt-1 text-2xl font-black text-cyan-600 dark:text-cyan-400">
              {{ stats.total_deducted_hours }} <span class="text-sm font-semibold">Hrs</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40"
          >
            <i class="mdi mdi-clock-minus-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-cyan-600 dark:text-cyan-400">8.0 hrs/day</span>
          <span>standard log deduction</span>
        </div>
      </div>

      <!-- Processed Absences Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Processed Logs
            </p>
            <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">
              {{ stats.processed_absences_count }}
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
          <span>payroll verified</span>
        </div>
      </div>
    </div>

    <!-- Main Content Container -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
      <!-- Tabs Navigation & Filter Controls Toolbar -->
      <div class="p-4 md:p-6 border-b border-slate-200/60 dark:border-slate-700 space-y-4">
        <!-- Top Toolbar: Tabs & Active Filter Reset -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <!-- Navigation Tabs -->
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
              <span>Absence Logs</span>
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
              <span>Employee Summaries</span>
            </button>

            <button
              @click="activeTab = 'department_summary'"
              :class="[
                'px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer flex items-center gap-2',
                activeTab === 'department_summary'
                  ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-sm'
                  : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              <i class="mdi mdi-domain text-sm"></i>
              <span>Department Stats</span>
            </button>
          </div>

          <!-- Reset Filters Button -->
          <div v-if="hasActiveFilters" class="flex items-center gap-2">
            <button
              @click="resetFilters"
              class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline cursor-pointer"
            >
              <i class="mdi mdi-refresh text-sm"></i>
              <span>Reset Filters</span>
            </button>
          </div>
        </div>

        <!-- Filter Controls Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
          <!-- Search Input -->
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
          <div>
            <CSelect
              v-model="selectedDepartment"
              :options="departmentOptions"
              placeholder="Department"
            />
          </div>

          <!-- Absence Type Filter -->
          <div>
            <CSelect
              v-model="selectedAbsenceType"
              :options="absenceTypeOptions"
              placeholder="Absence Type"
            />
          </div>

          <!-- Status Filter -->
          <div>
            <CSelect
              v-model="selectedStatus"
              :options="statusOptions"
              placeholder="Payroll Status"
            />
          </div>

          <!-- Pay Period Filter -->
          <div>
            <CSelect
              v-model="selectedPayPeriod"
              :options="payPeriodOptions"
              placeholder="Pay Period"
            />
          </div>
        </div>
      </div>

      <!-- Tab 1: Absence Logs Table -->
      <div v-if="activeTab === 'logs'">
        <div v-if="isLoading" class="p-6">
          <TableSkeleton :rows="5" :columns="8" />
        </div>

        <div v-else-if="filteredRecords.length === 0" class="p-8">
          <EmptyState
            icon="mdi-calendar-remove"
            title="No Absence Records Found"
            message="No employee absence logs match your selected filters."
          />
        </div>

        <div v-else>
          <!-- Table Container with Mouse Drag-to-Scroll -->
          <div
            ref="tableContainerRef"
            @mousedown="startDrag"
            class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
          >
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200/60 dark:border-slate-700 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                  <th class="py-3.5 px-4 whitespace-nowrap">Employee</th>
                  <th class="py-3.5 px-4 whitespace-nowrap">Department & Position</th>
                  <th class="py-3.5 px-4 whitespace-nowrap">Attendance Date</th>
                  <th class="py-3.5 px-4 whitespace-nowrap">Absence Type</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Deduction (Hrs)</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Payroll Status</th>
                  <th class="py-3.5 px-4 whitespace-nowrap">Pay Period</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-right">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-xs">
                <tr
                  v-for="rec in filteredRecords"
                  :key="rec.id"
                  class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
                >
                  <!-- Employee Info -->
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <div class="flex items-center gap-3">
                      <div class="h-8 w-8 rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-700 dark:text-cyan-300 flex items-center justify-center font-bold text-xs shrink-0">
                        {{ rec.fullname.charAt(0) }}
                      </div>
                      <div>
                        <p class="font-bold text-slate-900 dark:text-white">{{ rec.fullname }}</p>
                        <p class="font-mono text-[11px] text-slate-500 dark:text-slate-400">{{ rec.empid }}</p>
                      </div>
                    </div>
                  </td>

                  <!-- Department & Position -->
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <p class="font-semibold text-slate-800 dark:text-slate-200">{{ rec.department }}</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ rec.position }}</p>
                  </td>

                  <!-- Date & Shift -->
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <p class="font-bold text-slate-900 dark:text-white">{{ rec.date }}</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ rec.shift }}</p>
                  </td>

                  <!-- Absence Type Badge -->
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <span
                      :class="[
                        'inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold border',
                        rec.absence_type === 'AWOL'
                          ? 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-400 border-rose-200/60 dark:border-rose-800/40'
                          : rec.absence_type === 'Unexcused Absence'
                          ? 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border-amber-200/60 dark:border-amber-800/40'
                          : 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-400 border-blue-200/60 dark:border-blue-800/40'
                      ]"
                    >
                      <i class="mdi mdi-calendar-alert text-xs"></i>
                      <span>{{ rec.absence_type }}</span>
                    </span>
                  </td>

                  <!-- Deduction Hours -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-center">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/40 font-bold text-xs">
                      {{ rec.deduction_hrs }} hrs
                    </span>
                  </td>

                  <!-- Payroll Status -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-center">
                    <StatusBadge :status="rec.payroll_status" />
                  </td>

                  <!-- Pay Period -->
                  <td class="py-3.5 px-4 whitespace-nowrap font-semibold text-slate-700 dark:text-slate-300">
                    {{ rec.pay_period }}
                  </td>

                  <!-- Actions -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-right">
                    <button
                      @click="openDetailModal(rec)"
                      class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-cyan-600 dark:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-950/60 border border-cyan-200 dark:border-cyan-800/40 transition-all cursor-pointer"
                    >
                      <i class="mdi mdi-eye-outline text-sm"></i>
                      <span>Details</span>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination Footer Toolbar -->
          <div v-if="filteredRecords.length > 0" class="p-4 border-t border-slate-200/60 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4">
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

      <!-- Tab 2: Employee Summaries Table -->
      <div v-else-if="activeTab === 'employee_summary'">
        <div v-if="isLoading" class="p-6">
          <TableSkeleton :rows="5" :columns="6" />
        </div>

        <div v-else-if="filteredEmployeeSummaries.length === 0" class="p-8">
          <EmptyState
            icon="mdi-account-group"
            title="No Employee Summaries Found"
            message="No employee absence summary records match your search or filter criteria."
          />
        </div>

        <div v-else>
          <div
            ref="tableContainerRef"
            @mousedown="startDrag"
            class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
          >
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200/60 dark:border-slate-700 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                  <th class="py-3.5 px-4 whitespace-nowrap">Employee</th>
                  <th class="py-3.5 px-4 whitespace-nowrap">Department & Position</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Total Absences</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Unexcused Days</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Unpaid Leave Days</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-right">Deducted Hours</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-xs">
                <tr
                  v-for="emp in filteredEmployeeSummaries"
                  :key="emp.idacct"
                  class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
                >
                  <td class="py-3.5 px-4 whitespace-nowrap">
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

                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <p class="font-semibold text-slate-800 dark:text-slate-200">{{ emp.department }}</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ emp.position }}</p>
                  </td>

                  <td class="py-3.5 px-4 whitespace-nowrap text-center font-black text-slate-900 dark:text-white">
                    {{ emp.total_absences }} Days
                  </td>

                  <td class="py-3.5 px-4 whitespace-nowrap text-center font-bold text-rose-600 dark:text-rose-400">
                    {{ emp.unexcused_days }} Days
                  </td>

                  <td class="py-3.5 px-4 whitespace-nowrap text-center font-bold text-blue-600 dark:text-blue-400">
                    {{ emp.unpaid_leave_days }} Days
                  </td>

                  <td class="py-3.5 px-4 whitespace-nowrap text-right font-black text-rose-600 dark:text-rose-400 text-sm">
                    {{ emp.total_deduction_hrs }} hrs
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination Footer Toolbar -->
          <div v-if="empPagination.total > 0" class="p-4 border-t border-slate-200/60 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4">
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

      <!-- Tab 3: Department Breakdown Stats Grid -->
      <div v-else-if="activeTab === 'department_summary'" class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          <div
            v-for="dept in departmentStats"
            :key="dept.department"
            class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm space-y-4 hover:border-cyan-500/50 transition-all duration-300"
          >
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/60 pb-3">
              <h4 class="font-bold text-slate-900 dark:text-white text-sm">{{ dept.department }}</h4>
              <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200/60 dark:border-cyan-800/40">
                {{ dept.total_employees }} Personnel
              </span>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
              <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800">
                <span class="text-slate-500 dark:text-slate-400 block font-medium">Total Absences</span>
                <p class="text-base font-black text-slate-900 dark:text-white mt-0.5">{{ dept.total_absences }} Days</p>
              </div>

              <div class="p-3 rounded-xl bg-rose-50/50 dark:bg-rose-950/30 border border-rose-100 dark:border-rose-900/40">
                <span class="text-rose-600 dark:text-rose-400 block font-medium">Total Deductions</span>
                <p class="text-base font-black text-rose-700 dark:text-rose-400 mt-0.5">{{ dept.total_deduction_hrs }} hrs</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Absence Log Audit Details Modal -->
    <Modal
      :show="isDetailModalOpen"
      @update:show="isDetailModalOpen = $event"
      dialogClass="max-w-2xl"
    >
      <div v-if="selectedRecord" class="flex flex-col">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-slate-200/60 dark:border-slate-700/60 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i class="mdi mdi-calendar-remove text-cyan-600 dark:text-cyan-400 text-xl"></i>
            <h3 class="font-black text-slate-900 dark:text-white text-base">Absence Application & Audit Details</h3>
          </div>
          <button
            @click="closeDetailModal"
            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          >
            <i class="mdi mdi-close text-xl"></i>
          </button>
        </div>

        <!-- Modal Body Content -->
        <div class="px-6 py-5 space-y-5 text-xs text-slate-700 dark:text-slate-200 max-h-[75vh] overflow-y-auto">
          <!-- Document Reference Header Banner -->
          <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/60 dark:border-slate-700">
            <div>
              <p class="text-[10px] font-bold uppercase text-slate-400">Document Reference Number</p>
              <p class="font-mono text-sm font-black text-rose-600 dark:text-rose-400">
                ABS-{{ selectedRecord.date.replace(/-/g, '') }}-{{ selectedRecord.empid }}
              </p>
            </div>
            <StatusBadge :status="selectedRecord.payroll_status" />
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
              <p class="text-[10px] font-bold uppercase text-slate-400">Attendance Date</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.date }}</p>
            </div>

            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Absence Type</p>
              <p class="font-bold text-rose-600 dark:text-rose-400 mt-0.5">{{ selectedRecord.absence_type }}</p>
            </div>

            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Deduction Hours</p>
              <p class="font-bold text-rose-600 dark:text-rose-400 mt-0.5">{{ selectedRecord.deduction_hrs }} Hrs</p>
            </div>
          </div>

          <!-- Shift & Pay Period Details -->
          <div class="grid grid-cols-2 gap-3">
            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Assigned Shift Schedule</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.shift }}</p>
            </div>

            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Cutoff / Pay Period</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.pay_period }}</p>
            </div>
          </div>

          <!-- Reason / Remarks -->
          <div class="p-3.5 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 space-y-1">
            <p class="text-[10px] font-bold uppercase text-slate-400">Reason / Audit Remarks</p>
            <p class="italic text-slate-800 dark:text-slate-200">"{{ selectedRecord.remarks || 'No additional remarks recorded.' }}"</p>
          </div>

          <!-- Approvers / Verification Trail -->
          <div class="space-y-2">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Payroll Verification & Audit Trail
            </p>
            <div class="divide-y divide-slate-100 dark:divide-slate-700/60 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden">
              <div class="p-3 flex items-center justify-between">
                <div>
                  <p class="font-bold text-slate-900 dark:text-white">Timekeeping Log Auditor</p>
                  <p class="text-[11px] text-slate-500">Automated Logsheet Audit</p>
                </div>
                <div class="text-right space-y-0.5">
                  <StatusBadge :status="selectedRecord.payroll_status" />
                  <p class="text-[10px] text-slate-400 font-mono">{{ selectedRecord.created_at || selectedRecord.date }}</p>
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
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import Modal from '@/src/components/Modal.vue';
import { useAbsencesReport } from '../../../composables/useAbsencesReport';

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Reports', link: '/payroll/reports' },
  { label: 'Timekeeping Reports', link: '/payroll/timekeeping-reports' },
  { label: 'Absences Report', active: true }
];

const {
  isLoading,
  activeTab,
  filteredRecords,
  employeeSummaries,
  filteredEmployeeSummaries,
  empPagination,
  changeEmpPage,
  departmentStats,
  stats,
  departmentsList,
  absenceTypesList,
  statusesList,
  payPeriodsList,
  pagination,
  searchQuery,
  selectedDepartment,
  selectedAbsenceType,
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
} = useAbsencesReport();

// Option formatters for global <CSelect>
const departmentOptions = computed(() => {
  return departmentsList.value.map((dept) => ({
    value: dept === 'All Departments' ? '' : dept,
    label: dept
  }));
});

const absenceTypeOptions = computed(() => {
  return absenceTypesList.value.map((type) => ({
    value: type === 'All Absence Types' ? '' : type,
    label: type
  }));
});

const statusOptions = computed(() => {
  return statusesList.value.map((status) => ({
    value: status === 'All Statuses' ? '' : status,
    label: status
  }));
});

const payPeriodOptions = computed(() => {
  const options = [{ value: '', label: 'All Pay Periods' }];
  payPeriodsList.value.forEach((p) => {
    options.push({ value: String(p.id), label: p.period_label });
  });
  return options;
});
</script>

<style scoped></style>