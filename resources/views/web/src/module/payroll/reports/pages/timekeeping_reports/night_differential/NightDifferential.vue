<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Night Differential Data..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Night Differential Report"
      description="Automatic audit of employee night shift attendance logs, 10:00 PM – 6:00 AM premium calculations, rate factors, and payroll processing status."
      icon-class="mdi-weather-night"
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
      <!-- Headcount on Night Shift Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Processed Headcount
            </p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
              {{ stats.total_headcount }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40"
          >
            <i class="mdi mdi-account-group text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="inline-flex items-center gap-1 font-semibold text-cyan-600 dark:text-cyan-400">
            <i class="mdi mdi-account-clock text-xs"></i>
            Staff Rendered Night Hours
          </span>
        </div>
      </div>

      <!-- Total ND Hours Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total ND Hours
            </p>
            <h3 class="mt-1 text-2xl font-black text-indigo-600 dark:text-indigo-400">
              {{ stats.total_nd_hours }} <span class="text-sm font-semibold">Hrs</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200/60 dark:border-indigo-800/40"
          >
            <i class="mdi mdi-weather-night text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ stats.avg_nd_per_employee }} hrs</span>
          <span>/ employee average</span>
        </div>
      </div>

      <!-- Regular ND Hours Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Regular ND Hours
            </p>
            <h3 class="mt-1 text-2xl font-black text-teal-600 dark:text-teal-400">
              {{ stats.regular_nd_hours }} <span class="text-sm font-semibold">Hrs</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200/60 dark:border-teal-800/40"
          >
            <i class="mdi mdi-clock-check-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-teal-600 dark:text-teal-400">10% Premium</span>
          <span>Standard Night Shift</span>
        </div>
      </div>

      <!-- Holiday / Rest Day ND Hours Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Holiday / Rest Day ND
            </p>
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">
              {{ stats.holiday_nd_hours }} <span class="text-sm font-semibold">Hrs</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
          >
            <i class="mdi mdi-star-circle-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-amber-600 dark:text-amber-400">30% - 50% Premium</span>
          <span>Special & Rest Day ND</span>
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
              <span>Timesheet ND Logs</span>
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

          <!-- Status Filter -->
          <div>
            <CSelect
              v-model="selectedStatus"
              :options="statusOptions"
              placeholder="Payroll Status"
            />
          </div>

          <!-- ND Type Filter -->
          <div>
            <CSelect
              v-model="selectedNdType"
              :options="ndTypeOptions"
              placeholder="ND Type"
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

      <!-- Tab 1: Timesheet ND Logs Table -->
      <div v-if="activeTab === 'logs'">
        <div v-if="isLoading" class="p-6">
          <TableSkeleton :rows="5" :columns="8" />
        </div>

        <div v-else-if="filteredRecords.length === 0" class="p-8">
          <EmptyState
            icon="mdi-weather-night"
            title="No Night Differential Records Found"
            message="No night differential timesheet records match your selected filters."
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
                  <th class="py-3.5 px-4 whitespace-nowrap">Clock In / Clock Out</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">ND Hours</th>
                  <th class="py-3.5 px-4 whitespace-nowrap">ND Type</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Payroll Status</th>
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

                  <!-- Clock In / Clock Out -->
                  <td class="py-3.5 px-4 whitespace-nowrap font-mono text-xs text-slate-700 dark:text-slate-300">
                    {{ rec.clock_in }} — {{ rec.clock_out }}
                  </td>

                  <!-- ND Hours -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-center">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-200/60 dark:border-indigo-800/40 font-bold text-xs">
                      {{ rec.nd_hours }} hrs
                    </span>
                  </td>

                  <!-- ND Type Badge -->
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <span :class="['inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold border', getNdBadgeClasses(rec.nd_type)]">
                      <i class="mdi mdi-moon-waning-crescent text-xs"></i>
                      <span>{{ rec.nd_type }}</span>
                    </span>
                  </td>

                  <!-- Payroll Status -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-center">
                    <StatusBadge :status="rec.payroll_status" />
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

          <!-- Pagination Footer -->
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
                @page-changed="changePage"
              />
            </div>
          </div>
        </div>
      </div>

      <!-- Tab 2: Employee Summaries Table -->
      <div v-else-if="activeTab === 'employee_summary'">
        <div v-if="filteredEmployeeSummaries.length === 0" class="p-8">
          <EmptyState
            icon="mdi-account-search"
            title="No Employee Summaries Found"
            message="No employee night differential summaries match your search filter."
          />
        </div>

        <div v-else>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200/60 dark:border-slate-700 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                  <th class="py-3.5 px-4 whitespace-nowrap">Employee ID</th>
                  <th class="py-3.5 px-4 whitespace-nowrap">Employee Name</th>
                  <th class="py-3.5 px-4 whitespace-nowrap">Department & Position</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Days Worked</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Regular ND Hrs</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Rest Day ND Hrs</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-center">Holiday ND Hrs</th>
                  <th class="py-3.5 px-4 whitespace-nowrap text-right">Total ND Hrs</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-xs">
                <tr
                  v-for="emp in filteredEmployeeSummaries"
                  :key="emp.idacct"
                  class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
                >
                  <!-- Emp ID -->
                  <td class="py-3.5 px-4 whitespace-nowrap font-mono text-xs font-bold text-slate-700 dark:text-slate-300">
                    {{ emp.empid }}
                  </td>

                  <!-- Employee Name -->
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <p class="font-bold text-slate-900 dark:text-white">{{ emp.fullname }}</p>
                  </td>

                  <!-- Dept & Position -->
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <p class="font-semibold text-slate-800 dark:text-slate-200">{{ emp.department }}</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ emp.position }}</p>
                  </td>

                  <!-- Days Worked -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-center font-bold text-slate-700 dark:text-slate-300">
                    {{ emp.total_days_worked }} days
                  </td>

                  <!-- Regular ND Hrs -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-center font-semibold text-teal-600 dark:text-teal-400">
                    {{ emp.regular_nd_hrs }} hrs
                  </td>

                  <!-- Rest Day ND Hrs -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-center font-semibold text-blue-600 dark:text-blue-400">
                    {{ emp.rest_day_nd_hrs }} hrs
                  </td>

                  <!-- Holiday ND Hrs -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-center font-semibold text-amber-600 dark:text-amber-400">
                    {{ emp.holiday_nd_hrs }} hrs
                  </td>

                  <!-- Total ND Hrs -->
                  <td class="py-3.5 px-4 whitespace-nowrap text-right font-black text-indigo-600 dark:text-indigo-400 text-sm">
                    {{ emp.total_nd_hrs }} hrs
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination Footer -->
          <div v-if="filteredEmployeeSummaries.length > 0" class="p-4 border-t border-slate-200/60 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex flex-col sm:flex-row items-center justify-between gap-4">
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
                @page-changed="changeEmpPage"
              />
            </div>
          </div>
        </div>
      </div>

      <!-- Tab 3: Department Stats Table -->
      <div v-else-if="activeTab === 'department_summary'">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200/60 dark:border-slate-700 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <th class="py-3.5 px-4 whitespace-nowrap">Department Name</th>
                <th class="py-3.5 px-4 whitespace-nowrap text-center">Employees</th>
                <th class="py-3.5 px-4 whitespace-nowrap text-center">Regular ND Hours</th>
                <th class="py-3.5 px-4 whitespace-nowrap text-center">Holiday / Rest Day ND Hours</th>
                <th class="py-3.5 px-4 whitespace-nowrap text-right">Total ND Hours</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-xs">
              <tr
                v-for="dept in departmentStats"
                :key="dept.department"
                class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
              >
                <!-- Department Name -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <i class="mdi mdi-domain text-cyan-600 dark:text-cyan-400 text-base"></i>
                    <span class="font-bold text-slate-900 dark:text-white">{{ dept.department }}</span>
                  </div>
                </td>

                <!-- Employees -->
                <td class="py-3.5 px-4 whitespace-nowrap text-center font-semibold text-slate-700 dark:text-slate-300">
                  {{ dept.total_employees }}
                </td>

                <!-- Regular ND Hours -->
                <td class="py-3.5 px-4 whitespace-nowrap text-center font-bold text-teal-600 dark:text-teal-400">
                  {{ dept.regular_nd_hrs }} hrs
                </td>

                <!-- Holiday / Rest Day Hours -->
                <td class="py-3.5 px-4 whitespace-nowrap text-center font-bold text-amber-600 dark:text-amber-400">
                  {{ dept.holiday_nd_hrs }} hrs
                </td>

                <!-- Total ND Hours -->
                <td class="py-3.5 px-4 whitespace-nowrap text-right font-black text-indigo-600 dark:text-indigo-400 text-sm">
                  {{ dept.total_nd_hrs }} hrs
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Timesheet Log Details Modal -->
    <Modal
      :show="isDetailModalOpen"
      @update:show="isDetailModalOpen = $event"
      dialogClass="max-w-2xl"
    >
      <div v-if="selectedRecord" class="flex flex-col">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-slate-200/60 dark:border-slate-700/60 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i class="mdi mdi-weather-night text-cyan-600 dark:text-cyan-400 text-xl"></i>
            <h3 class="font-black text-slate-900 dark:text-white text-base">Night Differential Audit Details</h3>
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
              <p class="font-mono text-sm font-black text-indigo-600 dark:text-indigo-400">
                ND-{{ selectedRecord.date.replace(/-/g, '') }}-{{ selectedRecord.empid }}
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

          <!-- Schedule & Log Details Grid -->
          <div class="grid grid-cols-3 gap-3">
            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Attendance Date</p>
              <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.date }}</p>
            </div>

            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Clock In / Clock Out</p>
              <p class="font-mono font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedRecord.clock_in }} — {{ selectedRecord.clock_out }}</p>
            </div>

            <div class="p-3 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800">
              <p class="text-[10px] font-bold uppercase text-slate-400">Computed ND Hours</p>
              <p class="font-bold text-indigo-600 dark:text-indigo-400 mt-0.5">{{ selectedRecord.nd_hours }} Hrs</p>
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

          <!-- ND Premium Rate & Calculation Standard -->
          <div class="p-3.5 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 space-y-1">
            <p class="text-[10px] font-bold uppercase text-slate-400">ND Premium Rate Standard</p>
            <p class="italic text-slate-800 dark:text-slate-200 font-medium">
              "{{ selectedRecord.nd_type }} with {{ (selectedRecord.nd_rate_factor * 100).toFixed(0) }}% rate factor multiplier pursuant to Philippine Labor Code standards (10:00 PM – 06:00 AM)."
            </p>
          </div>

          <!-- Verification & Audit Trail -->
          <div class="space-y-2">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Payroll Verification & Audit Trail
            </p>
            <div class="divide-y divide-slate-100 dark:divide-slate-700/60 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden">
              <div class="p-3 flex items-center justify-between">
                <div>
                  <p class="font-bold text-slate-900 dark:text-white">Timekeeping Log Auditor</p>
                  <p class="text-[11px] text-slate-500">Automated Night Shift Log Audit</p>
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
import { computed } from "vue";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import LoadingState from "@/src/components/LoadingState.vue";
import Modal from "@/src/components/Modal.vue";
import { useNightDifferential } from "../../../composables/useNightDifferential";

const breadcrumbs = [
  { label: "PAYROLL ACCESS", link: "/payroll/dashboard" },
  { label: "Reports", link: "/payroll/reports" },
  { label: "Timekeeping Reports", link: "/payroll/timekeeping-reports" },
  { label: "Night Differential", active: true }
];

const {
  isLoading,
  activeTab,
  filteredRecords,
  employeeSummaries,
  filteredEmployeeSummaries,
  departmentStats,
  stats,
  departmentsList,
  statusesList,
  payPeriodsList,
  pagination,
  empPagination,
  searchQuery,
  selectedDepartment,
  selectedStatus,
  selectedNdType,
  selectedPayPeriod,
  perPage,
  perPageOptions,
  hasActiveFilters,
  isDetailModalOpen,
  selectedRecord,
  tableContainerRef,
  startDrag,
  resetFilters,
  changePage,
  changeEmpPage,
  openDetailModal,
  closeDetailModal,
  exportToExcel,
  printReport
} = useNightDifferential();

// Option formatters for global <CSelect>
const departmentOptions = computed(() => {
  return departmentsList.value.map(dept => ({
    value: dept === "All Departments" ? "" : dept,
    label: dept
  }));
});

const statusOptions = [
  { value: "", label: "All Statuses" },
  { value: "Processed", label: "Processed in Payroll" },
  { value: "Pending", label: "Pending Processing" }
];

const ndTypeOptions = [
  { value: "", label: "All ND Types" },
  { value: "Regular ND", label: "Regular ND (10%)" },
  { value: "Rest Day ND", label: "Rest Day ND (30%)" },
  { value: "Holiday ND", label: "Holiday ND (50%)" },
  { value: "Special Holiday ND", label: "Special Holiday ND" }
];

const payPeriodOptions = computed(() => {
  const options: Array<{ value: string | number; label: string }> = [{ value: "", label: "All Pay Periods" }];
  payPeriodsList.value.forEach(p => {
    options.push({ value: p.id, label: p.period_label });
  });
  return options;
});

function getNdBadgeClasses(type: string) {
  switch (type) {
    case "Regular ND":
      return "bg-teal-50 dark:bg-teal-950/60 text-teal-700 dark:text-teal-300 border-teal-200/60 dark:border-teal-800/40";
    case "Rest Day ND":
      return "bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border-blue-200/60 dark:border-blue-800/40";
    case "Holiday ND":
    case "Special Holiday ND":
      return "bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200/60 dark:border-amber-800/40";
    default:
      return "bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700";
  }
}
</script>

<style scoped></style>