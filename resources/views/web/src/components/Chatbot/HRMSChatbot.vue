<template>
  <div>
    <!-- Global Chat Launcher FAB -->
    <!-- z-30 puts it above page content but below the mobile sidebar (z-50),
         the drawer (z-[60]) and every modal (z-[100]+), so a dialog can cover
         the assistant rather than the other way round. -->
    <div class="fixed bottom-6 right-6 z-30 group">
      <!-- Hover label — a sibling of the button, never a child, so it adds
           nothing to the clickable area. -->
      <span
        class="pointer-events-none absolute right-full top-1/2 -translate-y-1/2 mr-3 whitespace-nowrap rounded-lg bg-slate-900 dark:bg-slate-800 px-2.5 py-1.5 text-[10px] font-semibold uppercase tracking-wider text-cyan-400 opacity-0 shadow-lg transition-opacity duration-200 group-hover:opacity-100">
        Ask the Copilot
      </span>

      <button @click="toggleChat"
        class="relative flex items-center justify-center p-0.5 rounded-full shadow-[0_10px_30px_rgba(0,229,255,0.25)] hover:shadow-[0_15px_40px_rgba(0,229,255,0.4)] hover:scale-105 active:scale-95 transition-all duration-300"
        aria-label="Toggle HRMS Assistant">
        <!-- Gradient border ring — decorative. `pointer-events-none` matters:
             these are children of <button>, so without it a click up to ~6px
             outside the visible circle still opened the drawer. -->
        <span
          class="pointer-events-none absolute inset-0 rounded-full bg-linear-to-tr from-cyan-400 via-blue-500 to-indigo-600 animate-pulse duration-3000"></span>
        <!-- Pulsing outer ring -->
        <span
          class="pointer-events-none absolute -inset-1.5 rounded-full bg-cyan-400/20 animate-ping opacity-75 group-hover:opacity-100 duration-1500"></span>

        <!-- Inner Button Core — icon only (~56px). The two label lines that
             used to sit here were ~200x60px of permanently occluded screen;
             the drawer header already shows the name and the portal badge. -->
        <div
          class="relative flex items-center justify-center p-2.5 bg-slate-900 text-white rounded-full transition-colors duration-300">
        <!-- Role-specific avatar/icon -->
        <div
          class="relative w-8 h-8 rounded-full bg-linear-to-br from-cyan-400 to-blue-600 flex items-center justify-center text-white overflow-hidden shadow-inner font-black text-sm">
          <svg v-if="activeRole === 1 || activeRole === 7" class="w-5 h-5" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
          </svg>
          <svg v-else-if="activeRole === 2" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          <svg v-else-if="activeRole === 4" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
          </svg>
          <svg v-else-if="activeRole === 5" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <svg v-else-if="activeRole === 6" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span v-else>AI</span>
        </div>
        </div>

        <!-- Suggestion Badge — decorative overlay, so it must not be clickable either. -->
        <span v-if="notificationsCount > 0"
          class="pointer-events-none absolute -top-2 -right-2 flex h-5.5 w-5.5 items-center justify-center rounded-full bg-linear-to-tr from-pink-500 via-rose-500 to-red-550 text-[10px] font-black text-white ring-2 ring-slate-900 shadow-[0_0_12px_rgba(244,63,94,0.7)] animate-bounce">
          {{ notificationsCount }}
        </span>
      </button>
    </div>

    <!-- Chat Drawer Side Overlay -->
    <Transition enter-active-class="transform transition ease-in-out duration-300"
      enter-from-class="translate-x-full opacity-0" enter-to-class="translate-x-0 opacity-100"
      leave-active-class="transform transition ease-in-out duration-300" leave-from-class="translate-x-0 opacity-100"
      leave-to-class="translate-x-full opacity-0">
      <div v-show="isOpen" :class="[
        'fixed right-0 z-60 flex flex-col bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl border-l border-slate-200/60 dark:border-slate-800 shadow-2xl transition-all duration-300',
        isMinimized ? 'bottom-6 right-6 rounded-2xl h-112.5 w-87.5 border border-slate-200 dark:border-slate-800' : 'top-0 h-dvh w-full sm:w-120'
      ]">
        <!-- Header -->
        <div
          class="flex flex-col border-b border-slate-150/80 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-950/60 p-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <!-- Animated Avatar -->
              <div
                class="relative w-10 h-10 rounded-xl bg-linear-to-tr from-cyan-400 via-blue-500 to-indigo-600 flex items-center justify-center text-white shadow-md overflow-hidden">
                <div class="absolute inset-0 bg-black/10"></div>
                <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9.813 15.904L9 21l3.813-1.096L16 16m-6.187-.096l-.375-2.625M16 16l2.25 2.25M16 16v-2.625M10.875 3h2.25M9 7.5h6m-7.5 3h9M6 19.5h12" />
                </svg>
              </div>
              <div>
                <h3 class="font-bold text-slate-800 dark:text-white flex items-center gap-2 leading-tight">
                  HRMS Copilot
                  <span
                    :class="['text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider', roleBadgeClass]">
                    {{ currentPortalName }}
                  </span>
                </h3>
                <p
                  class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold tracking-wide flex items-center gap-1 mt-0.5">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block animate-ping"></span>
                  Online • role-aware assistant
                </p>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-1.5">
              <!-- Search conversations toggler -->
              <button @click="showSearch = !showSearch"
                class="p-1.5 hover:bg-slate-200/60 dark:hover:bg-slate-800 rounded-lg text-slate-500 dark:text-slate-400 transition-colors"
                title="Search conversation">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </button>

              <!-- Settings (Dev override panel) -->
              <button @click="settingsOpen = !settingsOpen"
                class="p-1.5 hover:bg-slate-200/60 dark:hover:bg-slate-800 rounded-lg text-slate-500 dark:text-slate-400 transition-colors"
                title="Assistant Settings">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </button>

              <!-- Minimize -->
              <button @click="isMinimized = !isMinimized"
                class="p-1.5 hover:bg-slate-200/60 dark:hover:bg-slate-800 rounded-lg text-slate-500 dark:text-slate-400 transition-colors hidden sm:inline-block"
                :title="isMinimized ? 'Expand window' : 'Minimize window'">
                <svg v-if="!isMinimized" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                </svg>
              </button>

              <!-- Close -->
              <button @click="isOpen = false"
                class="p-1.5 hover:bg-slate-200/60 dark:hover:bg-slate-800 rounded-lg text-slate-500 dark:text-slate-400 transition-colors"
                title="Close Assistant">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Active Search Input -->
          <div v-show="showSearch" class="mt-3 relative">
            <input v-model="searchQuery" type="text" placeholder="Search chat transcript..."
              class="w-full pl-8 pr-4 py-1.5 bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl text-base sm:text-xs focus:ring-1 focus:ring-cyan-500 outline-none text-slate-800 dark:text-slate-200" />
            <svg class="w-3.5 h-3.5 absolute left-2.5 top-2.5 text-slate-400" fill="none" stroke="currentColor"
              viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <button v-if="searchQuery" @click="searchQuery = ''"
              class="absolute right-2.5 top-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
              ×
            </button>
          </div>
        </div>

        <!-- Dev Mode Override Config Overlay -->
        <div v-show="settingsOpen"
          class="absolute top-18 inset-x-0 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 p-4 z-50 shadow-md">
          <div class="flex justify-between items-center mb-3">
            <h4 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-wider">Assistant Settings
            </h4>
            <button @click="settingsOpen = false" class="text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">Close</button>
          </div>

          <div class="space-y-3 text-xs">
            <div class="p-2.5 bg-slate-50 dark:bg-slate-950/40 border border-slate-200/60 dark:border-slate-800 rounded-xl leading-relaxed">
              <span class="block text-[9px] uppercase font-bold text-slate-500 dark:text-slate-400 mb-1">Active Portal
                Connection</span>
              <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                Automatically synchronized with **{{ currentPortalName }}**
              </p>
            </div>

            <div class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-slate-800">
              <span class="text-[10px] text-slate-400">Clear thread history:</span>
              <button @click="clearChat"
                class="px-2.5 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-[10px] font-bold tracking-wider uppercase transition-colors">
                Clear History
              </button>
            </div>
          </div>
        </div>

        <!-- Chat messages area -->
        <div ref="chatContainer" @click="handleChatClick" class="flex-1 overflow-y-auto px-4 py-4 space-y-4 bg-slate-50/40 dark:bg-slate-950/70">
          <div v-if="getFilteredMessages.length === 0"
            class="flex flex-col items-center justify-center h-full text-center p-6 text-slate-400">
            <svg class="w-12 h-12 text-slate-300 dark:text-slate-700 mb-2" fill="none" stroke="currentColor"
              viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <p class="text-xs">No matching messages found.</p>
          </div>

          <div v-for="msg in getFilteredMessages" :key="msg.id" class="flex flex-col">
            <!-- Timestamp banner (conditionally spaced) -->
            <div class="text-[9px] text-slate-400 dark:text-slate-500 mb-1 flex items-center gap-1.5"
              :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'">
              <span v-if="msg.isContextual" class="text-indigo-400 italic">Page Alert •</span>
              {{ msg.timestamp }}
            </div>

            <!-- Message bubble row -->
            <div class="flex gap-2" :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'">
              <!-- AI Profile Pic -->
              <div v-if="msg.sender === 'ai'"
                class="w-7 h-7 rounded-lg bg-linear-to-br from-cyan-400 to-blue-500 shrink-0 flex items-center justify-center text-white text-[10px] font-bold shadow-inner">
                AI
              </div>

              <!-- Message Core -->
              <div :class="[
                'max-w-[85%] rounded-2xl px-4 py-3 text-xs leading-relaxed shadow-sm',
                msg.sender === 'user'
                  ? 'bg-linear-to-r from-slate-900 to-slate-800 dark:from-cyan-600 dark:to-blue-600 text-white rounded-tr-none'
                  : msg.type === 'error'
                    ? 'bg-rose-50 dark:bg-rose-950/40 border border-rose-200/70 dark:border-rose-900/60 text-rose-900 dark:text-rose-200 rounded-tl-none'
                    : msg.isContextual
                      ? 'bg-indigo-50/70 dark:bg-indigo-950/40 border border-indigo-200/50 dark:border-indigo-800/60 text-slate-800 dark:text-slate-100 rounded-tl-none'
                      : 'bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 text-slate-800 dark:text-slate-100 rounded-tl-none shadow-sm'
              ]">
                <!-- ================= FAILURE STATE ================= -->
                <!-- An outage is shown as an outage. This bubble replaces a
                     fabricated answer that was indistinguishable from a real
                     one, so the reason and the retry are both explicit. -->
                <div v-if="msg.type === 'error'" class="flex flex-col gap-2">
                  <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 shrink-0 mt-0.5 text-rose-500 dark:text-rose-400" fill="none"
                      stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                    <p class="font-medium" v-html="parseMessageText(msg.text)"></p>
                  </div>
                  <div class="flex items-center justify-between gap-2 pt-1">
                    <StatusBadge v-if="msg.errorCode" :status="msg.errorCode" />
                    <button v-if="msg.retryOf" type="button" @click="retryMessage(msg.retryOf)"
                      :disabled="isLoading"
                      class="inline-flex items-center gap-1.5 rounded-lg border border-rose-300/70 dark:border-rose-800/60 bg-white dark:bg-slate-800 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-300 transition-colors hover:bg-rose-100 dark:hover:bg-rose-950/40 disabled:opacity-50 disabled:cursor-not-allowed">
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                      </svg>
                      Retry
                    </button>
                  </div>
                </div>

                <!-- Markdown parser for bold elements -->
                <p v-else v-html="parseMessageText(msg.text)"></p>

                <!-- ================= RICH INTERACTIVE CARDS ================= -->

                <!-- 1. Employee Leave Balances -->
                <LeaveBalanceCard v-if="msg.type === 'leave-balance'" :data="msg.data" />

                <!-- 1b. Employee / Workforce Timesheet Summary Card with in-place pagination -->
                <AttendanceSummaryCard v-if="msg.type === 'attendance-summary'" :data="msg.data"
                  :attendance="employeeAttendance" />

                <!-- 1c. Pending Approvals Card (Manager / Approver) -->
                <PendingApprovalsCard v-if="msg.type === 'pending-approvals'" :data="msg.data" />

                <!-- 1d. Interactive Workforce Attendance Logs Card with in-place pagination -->
                <AttendanceLogsCard v-if="msg.type === 'attendance-logs'" :data="msg.data" />

                <!-- 2. Interactive Leave Application Form -->
                <LeaveFormCard v-if="msg.type === 'leave-form'" :msg="msg"
                  :leave-type-options="leaveTypeOptions" :leave-types-loading="leaveTypesLoading"
                  @submitted="handleFormSubmitted" />

                <!-- 2b. Interactive Change Shift Form -->
                <ChangeShiftFormCard v-if="msg.type === 'changeshift-form'" :msg="msg"
                  :shift-options="shiftOptions" @submitted="handleFormSubmitted" />

                <!-- 2c. Interactive Overtime Form -->
                <OvertimeFormCard v-if="msg.type === 'overtime-form'" :msg="msg"
                  @submitted="handleFormSubmitted" />

                <!-- 2d. Interactive Business Trip Form -->
                <BusinessTripFormCard v-if="msg.type === 'businesstrip-form'" :msg="msg"
                  @submitted="handleFormSubmitted" />

                <!-- 2e. Interactive Attendance Adjustment Form -->
                <AdjustmentFormCard v-if="msg.type === 'adjustment-form'" :msg="msg"
                  @submitted="handleFormSubmitted" />

                <!-- 3. Shift Schedule / Roster weekly view -->
                <RosterScheduleCard v-if="msg.type === 'roster' && rosterSchedule.length"
                  :schedule="rosterSchedule" />

                <!-- 4. Payslip summary & download tracker -->
                <PayslipCard v-if="msg.type === 'payslip' && employeePayslip"
                  :payslip="employeePayslip" />

                <!-- A self-service card whose data never loaded says so, rather
                     than silently vanishing or — as it used to — rendering a
                     hardcoded shift week and a $1,314.50 payslip. -->
                <div v-if="isSelfServiceCard(msg.type) && !hasSelfServiceData(msg.type)"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 flex items-start gap-1.5 text-[10px] italic text-slate-500 dark:text-slate-400">
                  <svg class="w-3 h-3 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <span>{{ cardDataError || 'No data is on record for you yet, so the summary card is not shown.' }}</span>
                </div>

                <!-- ========================================================== -->
              </div>
            </div>
          </div>

          <!-- Typing state Loader Indicator -->
          <div v-if="isLoading" class="flex gap-2 justify-start items-center">
            <div
              class="w-7 h-7 rounded-lg bg-linear-to-br from-cyan-400 to-blue-500 shrink-0 flex items-center justify-center text-white text-[10px] font-bold">
              AI
            </div>
            <div
              class="bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/60 rounded-2xl rounded-tl-none px-4 py-3 shadow-sm flex items-center gap-1.5">
              <span class="w-1.5 h-1.5 bg-cyan-500 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
              <span class="w-1.5 h-1.5 bg-cyan-500 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
              <span class="w-1.5 h-1.5 bg-cyan-500 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
            </div>
          </div>
        </div>

        <!-- Role-based Adaptive Quick Actions Panel -->
        <div ref="quickActionsContainer" @mousedown="startDrag" @mousemove="onDrag" @mouseup="endDrag"
          @mouseleave="endDrag" @wheel="onWheel"
          class="px-4 py-2 bg-slate-50/80 dark:bg-slate-950/50 border-t border-slate-150/80 dark:border-slate-800 flex items-center gap-1.5 overflow-x-auto scrollbar-none whitespace-nowrap cursor-grab active:cursor-grabbing">
          <button v-for="act in currentQuickActions" :key="act.id" @click="handleQuickAction(act.action)"
            :disabled="isLoading"
            class="px-3 py-1 bg-white hover:bg-slate-50 dark:bg-slate-850 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-slate-750 text-slate-700 dark:text-slate-200 rounded-full text-[10px] font-semibold transition-all shadow-xs disabled:opacity-50 disabled:cursor-not-allowed">
            {{ act.label }}
          </button>
        </div>

        <!-- Chat Input Footer -->
        <form @submit.prevent="handleSend"
          class="p-3 border-t border-slate-150/80 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-950/60 flex gap-2">
          <input v-model="inputMsg" type="text" placeholder="Type a message or policy question..."
            class="flex-1 bg-white dark:bg-slate-850 border border-slate-200 dark:border-slate-750 rounded-xl px-3 py-2 text-base sm:text-xs focus:ring-1 focus:ring-cyan-500 outline-none text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500"
            :disabled="isLoading" />
          <button type="submit"
            class="px-4 bg-linear-to-tr from-cyan-600 to-blue-600 hover:from-cyan-700 hover:to-blue-700 text-white font-bold rounded-xl text-xs transition-colors flex items-center justify-center gap-1 shadow-md hover:shadow-cyan-500/10 disabled:opacity-50 disabled:cursor-not-allowed"
            :disabled="isLoading || !inputMsg.trim()">
            <svg class="w-4 h-4 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
            </svg>
          </button>
        </form>
      </div>
    </Transition>

  </div>
</template>

<script setup>
import { ref, computed, nextTick, watch, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useHRMSChatbot } from './script/useHRMSChatbot';
import StatusBadge from '@/src/components/StatusBadge.vue';

const router = useRouter();

const handleChatClick = (e) => {
  const link = e.target.closest('a[data-nav-link]');
  if (link) {
    const routePath = link.getAttribute('data-nav-link') || link.getAttribute('href');
    if (routePath && routePath.startsWith('/')) {
      e.preventDefault();
      router.push(routePath);
    }
  }
};

// Subcomponents
import LeaveFormCard from './components/forms/LeaveFormCard.vue';
import ChangeShiftFormCard from './components/forms/ChangeShiftFormCard.vue';
import OvertimeFormCard from './components/forms/OvertimeFormCard.vue';
import BusinessTripFormCard from './components/forms/BusinessTripFormCard.vue';
import AdjustmentFormCard from './components/forms/AdjustmentFormCard.vue';

import LeaveBalanceCard from './components/cards/LeaveBalanceCard.vue';
import AttendanceSummaryCard from './components/cards/AttendanceSummaryCard.vue';
import PendingApprovalsCard from './components/cards/PendingApprovalsCard.vue';
import AttendanceLogsCard from './components/cards/AttendanceLogsCard.vue';
import RosterScheduleCard from './components/cards/RosterScheduleCard.vue';
import PayslipCard from './components/cards/PayslipCard.vue';

const {
  isOpen,
  isMinimized,
  settingsOpen,
  isLoading,
  searchQuery,
  notificationsCount,
  activeRole,
  currentPortalName,
  roleBadgeClass,
  currentRoleLabel,
  messages,
  getFilteredMessages,
  sendMessage,
  retryMessage,
  handleQuickAction,
  clearChat,
  saveHistory
} = useHRMSChatbot();

/**
 * The three cards fed by the dashboard endpoints rather than by a tool payload.
 * They render only for the signed-in user; the backend withholds the card type
 * when a tool was asked about someone else.
 */
const SELF_SERVICE_CARDS = ['roster', 'payslip', 'attendance-summary'];

const isSelfServiceCard = (type) => SELF_SERVICE_CARDS.includes(type);

const hasSelfServiceData = (type) => {
  if (type === 'roster') return rosterSchedule.value.length > 0;
  if (type === 'payslip') return !!employeePayslip.value;
  if (type === 'attendance-summary') return !!employeeAttendance.value;
  return false;
};

const inputMsg = ref('');
const chatContainer = ref(null);
const showSearch = ref(false);

const quickActionsContainer = ref(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

const startDrag = (e) => {
  isDragging = true;
  startX = e.pageX - quickActionsContainer.value.offsetLeft;
  scrollLeft = quickActionsContainer.value.scrollLeft;
};

const onDrag = (e) => {
  if (!isDragging) return;
  e.preventDefault();
  const x = e.pageX - quickActionsContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  quickActionsContainer.value.scrollLeft = scrollLeft - walk;
};

const endDrag = () => {
  isDragging = false;
};

const onWheel = (e) => {
  if (quickActionsContainer.value) {
    e.preventDefault();
    quickActionsContainer.value.scrollLeft += e.deltaY;
  }
};

// Submits inputs
const handleSend = () => {
  if (isLoading.value || !inputMsg.value.trim()) return;
  const txt = inputMsg.value;
  inputMsg.value = '';
  fetchShiftScheduleData();
  sendMessage(txt);
};

// Unified Application configuration options (shifts, active payperiods)
const activePayPeriodId = ref(1);
const shiftOptions = ref([
  { id: 1, text: 'Regular Shift (08:00 AM - 05:00 PM)' },
  { id: 2, text: 'Morning Shift (06:00 AM - 03:00 PM)' },
  { id: 3, text: 'Evening Shift (02:00 PM - 11:00 PM)' },
  { id: 4, text: 'Night Shift (10:00 PM - 07:00 AM)' }
]);

const leaveTypeOptions = ref([]);
const leaveTypesLoading = ref(false);

// Employee Dynamic Attendance Summary, Weekly Roster, and Payslip
const employeeAttendance = ref(null);
const employeePayslip = ref(null);
const rosterSchedule = ref([]);

// Set when the lazy fetch behind the self-service cards fails
const cardDataError = ref('');

const getCurrentWeekEvents = (events) => {
  if (!events || !events.length) return [];
  const now = new Date();
  const currentDay = now.getDay();
  const monday = new Date(now);
  const diff = currentDay === 0 ? -6 : 1 - currentDay;
  monday.setDate(now.getDate() + diff);
  monday.setHours(0, 0, 0, 0);

  const sunday = new Date(monday);
  sunday.setDate(monday.getDate() + 6);
  sunday.setHours(23, 59, 59, 999);

  const weekEvents = events.filter(evt => {
    const evtDate = new Date(evt.start);
    return evtDate >= monday && evtDate <= sunday;
  });

  return weekEvents.map(evt => {
    const dateObj = new Date(evt.start);
    const dayLabel = dateObj.toLocaleDateString('en-US', { weekday: 'short' });
    const isRest = evt.title === 'Restday';

    let shiftText = evt.title;
    if (evt.idshift && shiftOptions.value) {
      const match = shiftOptions.value.find(s => s.id === evt.idshift);
      if (match) {
        shiftText = match.text;
      }
    }
    return {
      day: dayLabel,
      shift: isRest ? 'Off-duty Roster' : shiftText,
      off: isRest
    };
  });
};

const fetchShiftScheduleData = async () => {
  leaveTypesLoading.value = true;
  try {
    const res = await window.http.get('/api/employee/shift_schedule', {
      params: { _t: Date.now() }
    });
    if (res.data) {
      if (res.data.options && res.data.options.shift) {
        shiftOptions.value = res.data.options.shift;
        messages.value.forEach((m) => {
          if (m.type === 'changeshift-form' && m.formData && !m.formData.new_shift_id) {
            m.formData.new_shift_id = res.data.options.shift[0]?.id ?? null;
          }
        });
      }
      if (res.data.cutoff_period && res.data.cutoff_period.id) {
        activePayPeriodId.value = res.data.cutoff_period.id;
      }
      
      const accountLeaves = Array.isArray(res.data.leaves)
        ? [...res.data.leaves]
        : (res.data.leaves?.data ? [...res.data.leaves.data] : []);

      const hasLWOP = accountLeaves.some((l) => l.idleave === 3 || l.leavetype?.toLowerCase().includes('without pay') || l.leavetype?.toLowerCase().includes('lwop'));
      if (!hasLWOP) {
        accountLeaves.push({
          idleave: 3,
          leavetype: 'Leave Without Pay (LWOP)',
          entitle: 0,
          used: 0,
          pending: 0,
          balance: 0,
          isUnpaid: true,
          color: '#525050'
        });
      }

      leaveTypeOptions.value = accountLeaves;
      messages.value.forEach((m) => {
        if (m.type === 'leave-form' && m.formData && !m.formData.idleave) {
          m.formData.idleave = accountLeaves[0]?.idleave ?? null;
        }
      });
      if (res.data.schedule && res.data.schedule.length) {
        const weekEvents = getCurrentWeekEvents(res.data.schedule);
        if (weekEvents.length) {
          rosterSchedule.value = weekEvents;
        }
      }
    }
  } catch (err) {
    console.warn('Failed to load shift schedule data in chatbot:', err);
    cardDataError.value = 'Your schedule could not be loaded right now.';
  } finally {
    leaveTypesLoading.value = false;
  }
};

const fetchDashboardData = async () => {
  try {
    const res = await window.http.get('/api/employee/dashboard');
    if (res.data) {
      if (res.data.attendance) {
        employeeAttendance.value = res.data.attendance;
      }
      if (res.data.payslip) {
        employeePayslip.value = res.data.payslip;
      }
    }
  } catch (err) {
    console.warn('Failed to load dashboard attendance data in chatbot:', err);
    cardDataError.value = 'Your attendance and payslip data could not be loaded right now.';
  }
};

const handleFormSubmitted = async (msg) => {
  saveHistory();
  if (msg.type === 'leave-form') {
    await fetchShiftScheduleData();
  }
};

onMounted(() => {
  fetchShiftScheduleData();
  fetchDashboardData();
});

// Toggle chatbot drawer visibility
const toggleChat = () => {
  isOpen.value = !isOpen.value;
  notificationsCount.value = 0; // Clear badges when opened
};

// Auto scroll behavior when drawer is opened
watch(isOpen, (newVal) => {
  if (newVal) {
    fetchShiftScheduleData();
    fetchDashboardData();
    nextTick(() => {
      setTimeout(() => {
        if (chatContainer.value) {
          chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
        }
      }, 100);
    });
  }
});

/** Initialize or fill defaults for any form message card */
const ensureMsgFormData = (msg) => {
  if (!msg) return;
  if (!msg.formData) {
    const today = new Date().toISOString().split('T')[0];
    if (msg.type === 'leave-form') {
      msg.formData = {
        idleave: leaveTypeOptions.value[0]?.idleave ?? null,
        start: today,
        end: today,
        reason: '',
        file: null,
        fileName: ''
      };
      // Always fetch live leave credits/balances from backend
      fetchShiftScheduleData();
    } else if (msg.type === 'changeshift-form') {
      msg.formData = {
        date: today,
        new_shift_id: shiftOptions.value[0]?.id ?? null,
        reason: ''
      };
      if (!shiftOptions.value.length && !leaveTypesLoading.value) {
        fetchShiftScheduleData();
      }
    } else if (msg.type === 'overtime-form') {
      msg.formData = {
        date: today,
        start_time: '18:00',
        end_time: '21:00',
        reason: ''
      };
    } else if (msg.type === 'businesstrip-form') {
      msg.formData = {
        date: today,
        type: 'Client Visit',
        start_time: '08:00',
        end_time: '17:00',
        reason: '',
        file: null,
        fileName: ''
      };
    } else if (msg.type === 'adjustment-form') {
      msg.formData = {
        date: today,
        timein: '',
        timeout: '',
        reason: '',
        file: null,
        fileName: ''
      };
    }
  } else {
    if (msg.type === 'leave-form') {
      if (!msg.submitted) {
        fetchShiftScheduleData();
      }
      if (!msg.formData.idleave && leaveTypeOptions.value.length) {
        msg.formData.idleave = leaveTypeOptions.value[0]?.idleave ?? null;
      }
    } else if (msg.type === 'changeshift-form') {
      if (!shiftOptions.value.length && !leaveTypesLoading.value) {
        fetchShiftScheduleData();
      } else if (!msg.formData.new_shift_id && shiftOptions.value.length) {
        msg.formData.new_shift_id = shiftOptions.value[0]?.id ?? null;
      }
    }
  }
};

// Auto scroll behavior when messages arrive & ensure per-message form data is initialized
watch(getFilteredMessages, (msgs) => {
  nextTick(() => {
    if (chatContainer.value) {
      chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
    }
  });

  if (Array.isArray(msgs)) {
    msgs.forEach((m) => {
      if (m && m.type && m.type.endsWith('-form')) {
        ensureMsgFormData(m);
      }
    });
  }
}, { immediate: true, deep: true });

// Formatter: converts markdown-style text into structured HTML.
// Handles bullet lists (* item), bold (**text**), italic (*text*), and line breaks.
/**
 * Render the assistant's markdown into the chat bubble.
 *
 * The result goes through v-html, and the model routinely echoes values that
 * came from the database (employee names, incident titles), so EVERYTHING is
 * HTML-escaped before any markup is added. Without that, an incident titled
 * `<img src=x onerror=...>` executes in the browser of every user who asks the
 * assistant to list incidents.
 *
 * Supports the subset the model is instructed to emit (see CopilotInstructions):
 * headings, `-`/`*`/`•` and numbered lists, pipe tables, bold, italic, `code`.
 */
const parseMessageText = (text) => {
  if (!text) return '';

  const escapeHtml = (value) =>
    String(value).replace(/[&<>"']/g, (ch) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    })[ch]);

  // Escape first, then add our own markup — model-supplied tags stay inert.
  const inlineFormat = (str) =>
    escapeHtml(str)
      .replace(/`([^`]+)`/g, '<code class="px-1 py-0.5 rounded bg-slate-100 dark:bg-slate-900 font-mono text-[10px]">$1</code>')
      .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
      .replace(/(^|[^*])\*(?!\s)([^*]+?)(?<!\s)\*(?!\*)/g, '$1<em>$2</em>')
      .replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" data-nav-link="$2" class="text-cyan-600 dark:text-cyan-400 font-semibold underline underline-offset-2 hover:text-cyan-700 dark:hover:text-cyan-300 transition-colors inline-flex items-center gap-0.5 cursor-pointer">$1 <svg class="w-2.5 h-2.5 inline-block shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg></a>');

  const lines = text.split('\n');
  const output = [];
  let listItems = [];

  const flushList = () => {
    if (!listItems.length) return;
    output.push(`<ul class="mt-2 mb-1 space-y-1">${listItems.join('')}</ul>`);
    listItems = [];
  };

  const pushItem = (marker, content) =>
    listItems.push(
      `<li class="flex items-start gap-2 text-[11px] leading-snug bg-slate-50 dark:bg-slate-900/90 rounded-lg px-2.5 py-1.5 border border-slate-200/60 dark:border-slate-700/80">` +
      marker +
      `<span>${inlineFormat(content)}</span>` +
      `</li>`
    );

  const isRow = (l) => /^\|.*\|$/.test(l);
  const isDivider = (l) => /^\|[\s:|-]+\|$/.test(l);
  const cells = (l) => l.replace(/^\||\|$/g, '').split('|').map((c) => c.trim());

  for (let i = 0; i < lines.length; i++) {
    const line = lines[i].trim();

    // Pipe table — a header row followed by a |---|---| divider.
    if (isRow(line) && isDivider((lines[i + 1] || '').trim())) {
      flushList();

      const header = cells(line);
      const body = [];
      let j = i + 2;
      while (j < lines.length && isRow(lines[j].trim()) && !isDivider(lines[j].trim())) {
        body.push(cells(lines[j].trim()));
        j++;
      }
      i = j - 1;

      const head = header.map((h) => `<th class="text-left font-bold py-1.5 pr-3 whitespace-nowrap text-slate-800 dark:text-slate-100">${inlineFormat(h)}</th>`).join('');
      const rows = body.map((r) =>
        `<tr class="border-t border-slate-200/70 dark:border-slate-750/80">` +
        r.map((c) => `<td class="py-1.5 pr-3 align-top whitespace-nowrap text-slate-700 dark:text-slate-200">${inlineFormat(c)}</td>`).join('') +
        `</tr>`
      ).join('');

      // Narrow bubble: the table scrolls rather than forcing the page to.
      output.push(
        `<div class="mt-2.5 mb-1 overflow-x-auto rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/80 dark:bg-slate-900/90 px-3 py-2 shadow-xs">` +
        `<table class="w-full text-[10.5px] leading-snug"><thead>${head ? `<tr>${head}</tr>` : ''}</thead><tbody>${rows}</tbody></table>` +
        `</div>`
      );
      continue;
    }

    // Heading
    const heading = line.match(/^#{1,4}\s+(.+)/);
    if (heading) {
      flushList();
      output.push(`<p class="mt-2 mb-0.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">${inlineFormat(heading[1])}</p>`);
      continue;
    }

    // Bullet — the model emits "-" at least as often as "*".
    const bullet = line.match(/^[-*•]\s+(.+)/);
    if (bullet) {
      pushItem('<span class="mt-1 w-1.5 h-1.5 rounded-full bg-cyan-400 shrink-0"></span>', bullet[1]);
      continue;
    }

    // Numbered item
    const numbered = line.match(/^(\d{1,2})[.)]\s+(.+)/);
    if (numbered) {
      pushItem(`<span class="mt-px text-[10px] font-black text-cyan-500 shrink-0 tabular-nums">${numbered[1]}.</span>`, numbered[2]);
      continue;
    }

    flushList();

    if (line === '') {
      output.push('<div class="h-1"></div>');
    } else {
      output.push(`<p class="leading-relaxed">${inlineFormat(line)}</p>`);
    }
  }

  flushList();

  return output.join('');
};

// Quick action pills by role
const actionsByRole = {
  // Employee
  3: [
    { id: 1, label: 'Apply Leave', action: 'apply_leave' },
    { id: 2, label: 'Apply Change Shift', action: 'apply_changeshift' },
    { id: 3, label: 'Apply Overtime', action: 'apply_overtime' },
    { id: 4, label: 'Apply Business Trip', action: 'apply_businesstrip' },
    { id: 9, label: 'Fix Attendance Log', action: 'apply_adjustment' },
    { id: 5, label: 'Leave Balance', action: 'leave_balance' },
    { id: 6, label: 'Attendance Summary', action: 'attendance_summary' },
    { id: 7, label: 'My Schedule', action: 'my_schedule' },
    { id: 8, label: 'My Payslips', action: 'my_payslips' }
  ],
  // Manager
  2: [
    { id: 1, label: 'Pending Approvals', action: 'pending_approvals' },
    { id: 2, label: 'Approve Requests', action: 'approve_requests' },
    { id: 3, label: 'Team Attendance', action: 'team_attendance' },
    { id: 4, label: 'Team Leave Requests', action: 'team_leaves' },
    { id: 5, label: 'Overtime Requests', action: 'overtime_requests' }
  ],
  // HR
  4: [
    { id: 1, label: 'Pending Approvals', action: 'pending_approvals' },
    { id: 2, label: 'Approve Requests', action: 'approve_requests' },
    { id: 3, label: 'Employee Lookup', action: 'employee_lookup' },
    { id: 4, label: 'Leave Monitoring', action: 'leave_monitoring' },
    { id: 5, label: 'Incident Reports', action: 'incident_reports' }
  ],
  // Timekeeping
  5: [
    { id: 1, label: 'Pending Approvals', action: 'pending_approvals' },
    { id: 2, label: 'Approve Requests', action: 'approve_requests' },
    { id: 3, label: 'Daily Attendance Logs', action: 'attendance_logs' },
    { id: 4, label: 'Timesheet Summary', action: 'timesheet_summary' },
    { id: 5, label: 'Shift & Duty Roster', action: 'duty_roster' },
    { id: 6, label: 'Missing Biometric Logs', action: 'missing_logs' }
  ],
  // Payroll
  6: [
    { id: 1, label: 'Payroll Run Status', action: 'payroll_status' },
    { id: 2, label: 'Final Pay Processing', action: 'final_pay' },
    { id: 3, label: 'Payslips Schedule', action: 'payslip_gen' },
    { id: 4, label: 'Contribution Reports', action: 'contribution_reports' }
  ],
  // Admin
  1: [
    { id: 1, label: 'User Accounts', action: 'user_management' },
    { id: 2, label: 'Permission Matrix', action: 'permissions' },
    { id: 3, label: 'Audit Logs', action: 'audit_logs' },
    { id: 4, label: 'System Settings', action: 'system_settings' }
  ],
  7: [
    { id: 1, label: 'User Accounts', action: 'user_management' },
    { id: 2, label: 'Permission Matrix', action: 'permissions' },
    { id: 3, label: 'Audit Logs', action: 'audit_logs' },
    { id: 4, label: 'System Settings', action: 'system_settings' }
  ]
};

const currentQuickActions = computed(() => actionsByRole[activeRole.value] || actionsByRole[3]);
</script>

<style scoped>
/* Scrollbar removal utilities */
.scrollbar-none::-webkit-scrollbar {
  display: none;
}

.scrollbar-none {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
