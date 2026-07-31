<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Overtime Report Data..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Overtime Report"
      description="Track, audit, and analyze rendered overtime hours, employee overtime summaries, and payroll processing statuses across departments."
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
      <!-- Total Incidents Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total OT Incidents
            </p>
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">
              {{ stats.total_ot_count }} <span class="text-sm font-semibold">Incidents</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
          >
            <i class="mdi mdi-clock-check-outline text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-amber-600 dark:text-amber-400">Across {{ stats.total_employees_ot }} Personnel</span>
          <span>in current period</span>
        </div>
      </div>

      <!-- Overtime Hours Rendered Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total OT Hours
            </p>
            <h3 class="mt-1 text-2xl font-black text-cyan-600 dark:text-cyan-400">
              {{ stats.total_ot_hours }} <span class="text-sm font-semibold">Hrs</span>
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40"
          >
            <i class="mdi mdi-timer-sand text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-cyan-600 dark:text-cyan-400">Avg {{ stats.avg_ot_hours_per_employee }} hrs</span>
          <span>per employee</span>
        </div>
      </div>

      <!-- Affected Personnel Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Active OT Staff
            </p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
              {{ stats.total_employees_ot }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-200/60 dark:border-slate-600"
          >
            <i class="mdi mdi-account-group text-2xl"></i>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
          <span class="font-semibold text-slate-700 dark:text-slate-300">Unique Personnel</span>
          <span>rendered overtime</span>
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
              {{ stats.processed_ot_count }}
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
              <span>Overtime Logs</span>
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
        </div>

        <!-- Filters Toolbar -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2">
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

          <!-- Status Filter -->
          <CSelect
            v-model="selectedStatus"
            :options="statusesList"
            placeholder="All Statuses"
          />

          <!-- Pay Period Filter -->
          <CSelect
            v-model="selectedPayPeriod"
            :options="payPeriodsList.map(p => p.period_label)"
            placeholder="All Pay Periods"
          />
        </div>
      </div>

      <!-- Tab 1: Overtime Logs Table -->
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
                <th class="py-3.5 px-4">Date & Shift</th>
                <th class="py-3.5 px-4">Time Range</th>
                <th class="py-3.5 px-4 text-center">OT Hours</th>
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

                <!-- Date & Shift -->
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="font-bold text-slate-800 dark:text-slate-200">{{ row.date }}</div>
                  <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ row.shift }}</div>
                </td>

                <!-- Time Range -->
                <td class="py-3.5 px-4 whitespace-nowrap font-mono text-xs text-slate-700 dark:text-slate-300">
                  {{ row.time_range }}
                </td>

                <!-- OT Hours -->
                <td class="py-3.5 px-4 text-center whitespace-nowrap font-black text-cyan-600 dark:text-cyan-400">
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-cyan-50 dark:bg-cyan-950/60 border border-cyan-200/60 dark:border-cyan-800/40">
                    <i class="mdi mdi-clock-outline text-xs"></i>
                    {{ row.ot_hours }} hrs
                  </span>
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
          icon="mdi-clock-outline"
          title="No Overtime Logs Found"
          description="There are no employee overtime logs recorded for the selected filters or pay period."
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
        <TableSkeleton v-if="isLoading && employeeSummaries.length === 0" :rows="5" :cols="5" />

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
                <th class="py-3.5 px-4 text-center">Overtime Incidents</th>
                <th class="py-3.5 px-4 text-center">Total OT Hours</th>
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
                  {{ emp.total_ot_count }} incidents
                </td>
                <td class="py-3.5 px-4 text-center whitespace-nowrap font-black text-cyan-600 dark:text-cyan-400">
                  {{ emp.total_ot_hours }} hrs
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <EmptyState
          v-else
          icon="mdi-account-off-outline"
          title="No Employee Summaries Available"
          description="No employee overtime summary data found for the active criteria."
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

      <!-- Tab 3: Department Breakdown Cards Grid -->
      <div v-else-if="activeTab === 'department_summary'" class="p-6">
        <div v-if="departmentStats.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          <div
            v-for="dept in departmentStats"
            :key="dept.department"
            class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm space-y-4 hover:border-cyan-500/50 transition-all duration-300"
          >
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700/60 pb-3">
              <h4 class="font-bold text-slate-900 dark:text-white text-sm flex items-center gap-2">
                <i class="mdi mdi-office-building text-cyan-600 dark:text-cyan-400 text-base"></i>
                <span>{{ dept.department }}</span>
              </h4>
              <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200/60 dark:border-cyan-800/40">
                {{ dept.total_employees }} Personnel
              </span>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
              <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800">
                <span class="text-slate-500 dark:text-slate-400 block font-medium">Total Incidents</span>
                <p class="text-base font-black text-amber-600 dark:text-amber-400 mt-0.5">{{ dept.total_ot_count }} Incidents</p>
              </div>

              <div class="p-3 rounded-xl bg-cyan-50/50 dark:bg-cyan-950/30 border border-cyan-100 dark:border-cyan-900/40">
                <span class="text-cyan-600 dark:text-cyan-400 block font-medium">Total OT Hours</span>
                <p class="text-base font-black text-cyan-700 dark:text-cyan-300 mt-0.5">{{ dept.total_ot_hours }} hrs</p>
              </div>
            </div>
          </div>
        </div>

        <EmptyState
          v-else
          icon="mdi-domain-off"
          title="No Department Stats"
          description="No department overtime data available."
        />
      </div>
    </div>

    <!-- Overtime Incident Audit Details Modal -->
    <Modal
      :show="isDetailModalOpen"
      @update:show="isDetailModalOpen = $event"
      dialogClass="max-w-2xl"
    >
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-clock-outline text-cyan-600 dark:text-cyan-400 text-lg"></i>
          <span>Overtime Incident Audit Details</span>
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
              Overtime Time Range
            </p>
            <div class="mt-1 flex items-center gap-2 font-bold text-slate-900 dark:text-white text-base font-mono">
              <i class="mdi mdi-clock-outline text-cyan-600 dark:text-cyan-400"></i>
              <span>{{ selectedRecord.time_range }}</span>
            </div>
            <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">{{ selectedRecord.shift }}</p>
          </div>

          <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 p-3.5 bg-white dark:bg-slate-800">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Rendered Overtime Hours
            </p>
            <div class="mt-1 flex items-center gap-2 font-bold text-cyan-600 dark:text-cyan-400 text-base">
              <i class="mdi mdi-timer-sand text-cyan-600 dark:text-cyan-400"></i>
              <span>{{ selectedRecord.ot_hours }} Hours</span>
            </div>
            <p class="mt-1 text-[11px] font-semibold text-cyan-600 dark:text-cyan-400">
              Logged & Verified
            </p>
          </div>
        </div>

        <!-- Details List -->
        <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 divide-y divide-slate-200/60 dark:divide-slate-700/60 text-xs">
          <div class="p-3.5 flex justify-between items-center">
            <span class="text-slate-500 dark:text-slate-400 font-medium">Incident Date</span>
            <span class="font-bold text-slate-900 dark:text-white">{{ selectedRecord.date }}</span>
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
            <span class="text-slate-500 dark:text-slate-400 font-medium block mb-1">Remarks / Note</span>
            <p class="text-slate-800 dark:text-slate-200 italic bg-slate-50 dark:bg-slate-900 p-2.5 rounded-lg border border-slate-200/60 dark:border-slate-700">
              {{ selectedRecord.remarks || 'No remarks provided.' }}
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
import LoadingState from '@/src/components/LoadingState.vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import Modal from '@/src/components/Modal.vue';
import { useOvertimeReport } from '../../../composables/useOvertimeReport';

const {
  isLoading,
  activeTab,
  records,
  employeeSummaries,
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
} = useOvertimeReport();
</script>