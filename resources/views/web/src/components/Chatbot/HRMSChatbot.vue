<template>
  <div>
    <!-- Global Chat Launcher FAB -->
    <button @click="toggleChat"
      class="fixed bottom-6 right-6 z-999 flex items-center justify-center p-0.5 rounded-full shadow-[0_10px_30px_rgba(0,229,255,0.25)] hover:shadow-[0_15px_40px_rgba(0,229,255,0.4)] hover:scale-105 active:scale-95 transition-all duration-300 group"
      aria-label="Toggle HRMS Assistant">
      <!-- Gradient border ring -->
      <span
        class="absolute inset-0 rounded-full bg-linear-to-tr from-cyan-400 via-blue-500 to-indigo-600 animate-pulse duration-3000"></span>
      <!-- Pulsing outer ring -->
      <span
        class="absolute -inset-1.5 rounded-full bg-cyan-400/20 animate-ping opacity-75 group-hover:opacity-100 duration-1500"></span>

      <!-- Inner Button Core -->
      <div
        class="relative flex items-center gap-2.5 px-4 py-3 bg-slate-900 text-white rounded-full transition-colors duration-300">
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
        <div class="flex flex-col items-start pr-1 text-left">
          <span class="text-xs font-semibold tracking-wider text-cyan-400 uppercase">HRMS Copilot</span>
          <span class="text-[10px] text-slate-400 font-medium tracking-tight">Active: {{ currentRoleLabel }}</span>
        </div>
      </div>

      <!-- Suggestion Badge -->
      <span v-if="notificationsCount > 0"
        class="absolute -top-2 -right-2 flex h-5.5 w-5.5 items-center justify-center rounded-full bg-linear-to-tr from-pink-500 via-rose-500 to-red-550 text-[10px] font-black text-white ring-2 ring-slate-900 shadow-[0_0_12px_rgba(244,63,94,0.7)] animate-bounce">
        {{ notificationsCount }}
      </span>
    </button>

    <!-- Chat Drawer Side Overlay -->
    <Transition enter-active-class="transform transition ease-in-out duration-300"
      enter-from-class="translate-x-full opacity-0" enter-to-class="translate-x-0 opacity-100"
      leave-active-class="transform transition ease-in-out duration-300" leave-from-class="translate-x-0 opacity-100"
      leave-to-class="translate-x-full opacity-0">
      <div v-show="isOpen" :class="[
        'fixed right-0 z-1000 flex flex-col bg-white/80 dark:bg-slate-900/90 backdrop-blur-xl border-l border-slate-200/50 dark:border-slate-700/50 shadow-2xl transition-all duration-300',
        isMinimized ? 'bottom-6 right-6 rounded-2xl h-[450px] w-[350px] border border-slate-200 dark:border-slate-700' : 'top-0 h-dvh w-full sm:w-[480px]'
      ]">
        <!-- Header -->
        <div
          class="flex flex-col border-b border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-950/40 p-4">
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
                class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800/60 rounded-lg text-slate-500 dark:text-slate-400 transition-colors"
                title="Search conversation">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </button>

              <!-- Settings (Dev override panel) -->
              <button @click="settingsOpen = !settingsOpen"
                class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800/60 rounded-lg text-slate-500 dark:text-slate-400 transition-colors"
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
                class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800/60 rounded-lg text-slate-500 dark:text-slate-400 transition-colors hidden sm:inline-block"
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
                class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800/60 rounded-lg text-slate-500 dark:text-slate-400 transition-colors"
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
              class="w-full pl-8 pr-4 py-1.5 bg-slate-100 dark:bg-slate-800 border border-transparent dark:border-slate-700/60 rounded-lg text-base sm:text-xs focus:ring-1 focus:ring-cyan-500 outline-none text-slate-800 dark:text-slate-200" />
            <svg class="w-3.5 h-3.5 absolute left-2.5 top-2.5 text-slate-400" fill="none" stroke="currentColor"
              viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <button v-if="searchQuery" @click="searchQuery = ''"
              class="absolute right-2.5 top-2 text-slate-400 hover:text-slate-600">
              ×
            </button>
          </div>
        </div>

        <!-- Dev Mode Override Config Overlay -->
        <div v-show="settingsOpen"
          class="absolute top-[72px] inset-x-0 bg-white/95 dark:bg-slate-900/95 border-b border-slate-200 dark:border-slate-800 p-4 z-50 shadow-md">
          <div class="flex justify-between items-center mb-3">
            <h4 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-wider">Assistant Settings
            </h4>
            <button @click="settingsOpen = false" class="text-xs text-slate-400 hover:text-slate-600">Close</button>
          </div>

          <div class="space-y-3 text-xs">
            <div class="p-2.5 bg-slate-50 dark:bg-slate-950/20 border border-slate-250/20 rounded-xl leading-relaxed">
              <span class="block text-[9px] uppercase font-bold text-slate-500 dark:text-slate-400 mb-1">Active Portal
                Connection</span>
              <p class="text-xs font-semibold text-slate-850 dark:text-slate-200 flex items-center gap-1.5">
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
        <div ref="chatContainer" class="flex-1 overflow-y-auto px-4 py-4 space-y-4">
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
                  ? 'bg-linear-to-r from-slate-800 to-slate-900 dark:from-slate-700 dark:to-slate-850 text-white rounded-tr-none'
                  : msg.isContextual
                    ? 'bg-indigo-50/70 dark:bg-indigo-950/20 border border-indigo-200/50 dark:border-indigo-800/40 text-slate-850 dark:text-slate-200 rounded-tl-none'
                    : 'bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/60 text-slate-850 dark:text-slate-200 rounded-tl-none'
              ]">
                <!-- Markdown parser for bold elements -->
                <p v-html="parseMessageText(msg.text)"></p>

                <!-- ================= RICH INTERACTIVE CARDS ================= -->

                <!-- 1. Employee Leave Balances -->
                <div v-if="msg.type === 'leave-balance'"
                  class="mt-3 grid grid-cols-3 gap-2 pt-3 border-t border-slate-100 dark:border-slate-700/80">
                  <div v-for="leave in mockLeaveBalances" :key="leave.name"
                    class="flex flex-col items-center bg-slate-50 dark:bg-slate-900 p-2 rounded-xl text-center">
                    <span class="text-[9px] text-slate-400 uppercase font-bold">{{ leave.name }}</span>
                    <!-- Simulated Radial chart -->
                    <div class="relative w-11 h-11 flex items-center justify-center my-1.5">
                      <svg class="w-full h-full transform -rotate-90">
                        <circle cx="22" cy="22" r="18" stroke="currentColor" class="text-slate-250 dark:text-slate-850"
                          stroke-width="3" fill="transparent" />
                        <circle cx="22" cy="22" r="18" stroke="currentColor" :class="leave.color" stroke-width="3"
                          fill="transparent" :stroke-dasharray="2 * Math.PI * 18"
                          :stroke-dashoffset="2 * Math.PI * 18 * (1 - leave.value / leave.total)" />
                      </svg>
                      <span class="absolute text-[10px] font-black">{{ leave.value }}</span>
                    </div>
                    <span class="text-[9px] text-slate-500 font-semibold">{{ leave.value }}/{{ leave.total }}
                      days</span>
                  </div>
                </div>

                <!-- 1b. Employee Attendance Summary -->
                <div v-if="msg.type === 'attendance-summary'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-3">
                  <div
                    class="bg-slate-50 dark:bg-slate-900 p-3 rounded-2xl border border-slate-100 dark:border-slate-800/80 space-y-2.5">
                    <div class="flex justify-between items-center">
                      <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Today's Shift</span>
                      <span
                        class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-cyan-500/10 text-cyan-500 border border-cyan-500/20">
                        {{ employeeAttendance.shift_type || 'Regular' }}
                      </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-[11px]">
                      <div
                        class="flex flex-col bg-white dark:bg-slate-850 p-2 rounded-xl border border-slate-200/40 dark:border-slate-800/40">
                        <span class="text-[9px] text-slate-400 font-semibold mb-0.5">Shift Schedule</span>
                        <span class="font-bold text-slate-800 dark:text-white" v-if="employeeAttendance.shift_start">
                          {{ employeeAttendance.shift_start }} - {{ employeeAttendance.shift_end }}
                        </span>
                        <span class="font-bold text-slate-400" v-else>Off-duty Roster</span>
                      </div>
                      <div
                        class="flex flex-col bg-white dark:bg-slate-850 p-2 rounded-xl border border-slate-200/40 dark:border-slate-800/40 text-center items-center justify-center">
                        <span class="text-[9px] text-slate-400 font-semibold mb-0.5">Clock In Log</span>
                        <span class="font-black text-cyan-500 flex items-center gap-1"
                          v-if="employeeAttendance.time_in_log">
                          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                          {{ employeeAttendance.time_in_log }}
                        </span>
                        <span class="font-bold text-slate-400" v-else>No Log</span>
                      </div>
                    </div>

                    <div class="space-y-1">
                      <div class="flex justify-between text-[10px] font-bold text-slate-400 uppercase">
                        <span>Duration ({{ employeeAttendance.worked_hours || '0h 0m' }} / {{
                          employeeAttendance.total_hours || '8h' }})</span>
                        <span>{{ employeeAttendance.progress_percent || 0 }}%</span>
                      </div>
                      <div class="w-full bg-slate-200 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div class="bg-linear-to-r from-cyan-400 to-blue-500 h-full transition-all duration-500"
                          :style="{ width: (employeeAttendance.progress_percent || 0) + '%' }"></div>
                      </div>
                    </div>

                    <div class="flex justify-between text-[11px] pt-1.5 border-t border-dashed dark:border-slate-800">
                      <span class="text-slate-400 font-medium">Clock Out Log:</span>
                      <span class="font-bold text-slate-850 dark:text-slate-200" v-if="employeeAttendance.time_out_log">
                        {{ employeeAttendance.time_out_log }}
                      </span>
                      <span class="font-medium text-slate-400 italic" v-else-if="employeeAttendance.is_clocked_in">
                        Currently clocked-in
                      </span>
                      <span class="font-medium text-slate-400 italic" v-else>
                        Not clocked-out
                      </span>
                    </div>
                  </div>
                </div>

                <!-- 2. Interactive Leave Application Form -->
                <div v-if="msg.type === 'leave-form'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2.5">
                  <div v-if="!leaveSubmitted">
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Leave Type</label>
                        <select v-model="leaveForm.type"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200">
                          <option value="Sick Leave">Sick Leave</option>
                          <option value="Vacation Leave">Vacation Leave</option>
                          <option value="Emergency Leave">Emergency Leave</option>
                        </select>
                      </div>
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Start Date</label>
                        <input type="date" v-model="leaveForm.start"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">End Date</label>
                        <input type="date" v-model="leaveForm.end"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Reason</label>
                        <input type="text" v-model="leaveForm.reason" placeholder="Personal emergency..."
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                    </div>

                    <button @click="triggerLeaveSubmit" :disabled="leaveLoading"
                      class="w-full mt-2.5 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-bold text-[10px] tracking-wider uppercase transition-colors flex items-center justify-center gap-1">
                      <span v-if="leaveLoading"
                        class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                      Submit Leave Request
                    </button>
                    <p v-if="leaveError" class="text-[9.5px] text-red-500 font-semibold mt-1">{{ leaveError }}</p>
                  </div>

                  <!-- Success State -->
                  <div v-else
                    class="flex items-center gap-2.5 p-2 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 rounded-xl border border-emerald-100 dark:border-emerald-900/50">
                    <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                      <h4 class="font-bold text-[11px]">Application Received</h4>
                      <p class="text-[9px] leading-snug">Sent request for <strong>{{ leaveForm.type }}</strong> to
                        manager queue.</p>
                    </div>
                  </div>
                </div>

                <!-- 2b. Interactive Change Shift Form -->
                <div v-if="msg.type === 'changeshift-form'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2.5">
                  <div v-if="!changeShiftSubmitted">
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Effective Date</label>
                        <input type="date" v-model="changeShiftForm.date"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Reason</label>
                        <input type="text" v-model="changeShiftForm.reason" placeholder="Personal shift change..."
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Current Shift</label>
                        <select v-model="changeShiftForm.old_shift_id"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200">
                          <option v-for="opt in shiftOptions" :key="'old-' + opt.id" :value="opt.id">{{ opt.text }}
                          </option>
                        </select>
                      </div>
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Desired Shift</label>
                        <select v-model="changeShiftForm.new_shift_id"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200">
                          <option v-for="opt in shiftOptions" :key="'new-' + opt.id" :value="opt.id">{{ opt.text }}
                          </option>
                        </select>
                      </div>
                    </div>

                    <button @click="triggerChangeShiftSubmit" :disabled="changeShiftLoading"
                      class="w-full mt-2.5 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-bold text-[10px] tracking-wider uppercase transition-colors flex items-center justify-center gap-1">
                      <span v-if="changeShiftLoading"
                        class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                      Submit Shift Change
                    </button>
                    <p v-if="changeShiftError" class="text-[9.5px] text-red-500 font-semibold mt-1">{{ changeShiftError
                      }}</p>
                  </div>

                  <!-- Success State -->
                  <div v-else
                    class="flex items-center gap-2.5 p-2 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 rounded-xl border border-emerald-100 dark:border-emerald-900/50">
                    <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                      <h4 class="font-bold text-[11px]">Shift Change Submitted</h4>
                      <p class="text-[9px] leading-snug">Your change shift request has been sent for approval.</p>
                    </div>
                  </div>
                </div>

                <!-- 2c. Interactive Overtime Form -->
                <div v-if="msg.type === 'overtime-form'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2.5">
                  <div v-if="!overtimeSubmitted">
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Date</label>
                        <input type="date" v-model="overtimeForm.date"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Reason</label>
                        <input type="text" v-model="overtimeForm.reason" placeholder="Project completion..."
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Start Time</label>
                        <input type="time" v-model="overtimeForm.start_time"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">End Time</label>
                        <input type="time" v-model="overtimeForm.end_time"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                    </div>

                    <button @click="triggerOvertimeSubmit" :disabled="overtimeLoading"
                      class="w-full mt-2.5 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-bold text-[10px] tracking-wider uppercase transition-colors flex items-center justify-center gap-1">
                      <span v-if="overtimeLoading"
                        class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                      Submit Overtime Request
                    </button>
                    <p v-if="overtimeError" class="text-[9.5px] text-red-500 font-semibold mt-1">{{ overtimeError }}</p>
                  </div>

                  <!-- Success State -->
                  <div v-else
                    class="flex items-center gap-2.5 p-2 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 rounded-xl border border-emerald-100 dark:border-emerald-900/50">
                    <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                      <h4 class="font-bold text-[11px]">Overtime Submitted</h4>
                      <p class="text-[9px] leading-snug">Your overtime request has been sent for approval.</p>
                    </div>
                  </div>
                </div>

                <!-- 2d. Interactive Business Trip Form -->
                <div v-if="msg.type === 'businesstrip-form'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2.5">
                  <div v-if="!businessTripSubmitted">
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Date</label>
                        <input type="date" v-model="businessTripForm.date"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Trip Type</label>
                        <select v-model="businessTripForm.type"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200">
                          <option value="Client Visit">Client Visit</option>
                          <option value="Training">Training</option>
                          <option value="Seminar">Seminar</option>
                          <option value="Partner Meeting">Partner Meeting</option>
                          <option value="Other">Other</option>
                        </select>
                      </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Start Time</label>
                        <input type="time" v-model="businessTripForm.start_time"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                      <div>
                        <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">End Time</label>
                        <input type="time" v-model="businessTripForm.end_time"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                    </div>
                    <div>
                      <label class="block text-[9px] font-bold text-slate-400 uppercase mb-0.5">Reason / Remarks</label>
                      <input type="text" v-model="businessTripForm.reason" placeholder="Provide detailed remarks..."
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[11px] outline-none text-slate-800 dark:text-slate-200" />
                    </div>

                    <button @click="triggerBusinessTripSubmit" :disabled="businessTripLoading"
                      class="w-full mt-2.5 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-bold text-[10px] tracking-wider uppercase transition-colors flex items-center justify-center gap-1">
                      <span v-if="businessTripLoading"
                        class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                      Submit Business Trip
                    </button>
                    <p v-if="businessTripError" class="text-[9.5px] text-red-500 font-semibold mt-1">{{
                      businessTripError }}</p>
                  </div>

                  <!-- Success State -->
                  <div v-else
                    class="flex items-center gap-2.5 p-2 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 rounded-xl border border-emerald-100 dark:border-emerald-900/50">
                    <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                      <h4 class="font-bold text-[11px]">Business Trip Submitted</h4>
                      <p class="text-[9px] leading-snug">Your official business trip request has been sent for approval.
                      </p>
                    </div>
                  </div>
                </div>

                <!-- 3. Shift Schedule / Roster weekly view -->
                <div v-if="msg.type === 'roster'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-1.5">
                  <div v-for="roster in rosterSchedule" :key="roster.day"
                    class="flex justify-between items-center text-[10px] border-b border-slate-50 dark:border-slate-900 pb-1">
                    <span class="font-bold text-slate-500">{{ roster.day }}</span>
                    <span
                      :class="['px-1.5 py-0.5 rounded font-medium', roster.off ? 'bg-slate-100 text-slate-400' : 'bg-cyan-50 dark:bg-cyan-950/25 text-cyan-600']">
                      {{ roster.shift }}
                    </span>
                  </div>
                </div>

                <!-- 4. Payslip summary & download tracker -->
                <div v-if="msg.type === 'payslip'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2">
                  <div class="bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-[11px] space-y-1">
                    <div class="flex justify-between"><span class="text-slate-450">Pay Period:</span><span
                        class="font-bold text-slate-750 dark:text-white">{{ employeePayslip.pay_period }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-450">Basic Salary:</span><span
                        class="font-medium">${{ Number(employeePayslip.basic_salary).toLocaleString(undefined, {
                          minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-450">Allowances:</span><span
                        class="font-medium text-emerald-500">+${{
                          Number(employeePayslip.allowances).toLocaleString(undefined, {
                            minimumFractionDigits: 2,
                        maximumFractionDigits: 2 }) }}</span></div>
                    <div class="flex justify-between border-b border-dashed dark:border-slate-800 pb-1"><span
                        class="text-slate-450">Deductions:</span><span class="font-medium text-red-500">-${{
                          Number(employeePayslip.deductions).toLocaleString(undefined, {
                            minimumFractionDigits: 2,
                        maximumFractionDigits: 2 }) }}</span></div>
                    <div class="flex justify-between pt-1 font-bold text-slate-900 dark:text-white"><span
                        class="text-xs">Net Take Home:</span><span class="text-xs text-cyan-500">${{
                          Number(employeePayslip.net_pay).toLocaleString(undefined, {
                            minimumFractionDigits: 2,
                        maximumFractionDigits: 2 }) }}</span></div>
                  </div>

                  <button v-if="payslipDownloadState === 'idle'" @click="triggerPayslipDownload"
                    class="w-full py-1.5 bg-slate-900 hover:bg-slate-850 dark:bg-slate-800 dark:hover:bg-slate-700 text-white rounded font-bold text-[10px] tracking-wider uppercase transition-all flex items-center justify-center gap-1.5 border border-slate-700/40">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download Payslip PDF
                  </button>

                  <div v-else-if="payslipDownloadState === 'loading'"
                    class="w-full py-1 text-center bg-slate-100 dark:bg-slate-900 rounded border dark:border-slate-800">
                    <span class="text-[9px] text-slate-500 font-bold block mb-1">Retrieving securely...</span>
                    <div class="w-[85%] mx-auto bg-slate-200 dark:bg-slate-800 h-1.5 rounded-full overflow-hidden">
                      <div class="bg-cyan-500 h-full animate-marquee" style="width: 40%"></div>
                    </div>
                  </div>

                  <div v-else
                    class="py-1 text-center bg-emerald-50 dark:bg-emerald-950/20 text-emerald-500 rounded border border-emerald-100 dark:border-emerald-900/60 font-bold text-[9px] uppercase tracking-wider">
                    Payslip Downloaded Successfully!
                  </div>
                </div>

                <!-- 5. policy FAQ view -->
                <div v-if="msg.type === 'policy'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2">
                  <div v-for="(policy, index) in mockPolicies" :key="index"
                    class="border border-slate-100 dark:border-slate-850 rounded-xl overflow-hidden text-[10px]">
                    <button @click="togglePolicy(index)"
                      class="w-full flex justify-between items-center p-2 font-bold text-slate-700 dark:text-slate-350 bg-slate-50/50 dark:bg-slate-950/20 text-left">
                      <span>{{ policy.q }}</span>
                      <svg class="w-3 h-3 transition-transform" :class="{ 'rotate-180': openPolicyIndex === index }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </button>
                    <div v-show="openPolicyIndex === index"
                      class="p-2 text-[10px] text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800/40 border-t border-slate-50 dark:border-slate-850">
                      {{ policy.a }}
                    </div>
                  </div>
                </div>

                <!-- 6. Manager Pending Approvals Card -->
                <div v-if="msg.type === 'approval-list'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-3">
                  <div v-for="app in mockApprovals" :key="app.id"
                    class="bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800 p-2.5 rounded-xl space-y-2 text-[11px]">
                    <div class="flex justify-between items-start">
                      <div>
                        <h4 class="font-bold text-slate-800 dark:text-white leading-snug">{{ app.employee }}</h4>
                        <span class="text-[9px] text-slate-500 font-semibold">{{ app.type }} — {{ app.details }}</span>
                      </div>
                      <span
                        :class="['text-[8px] px-1.5 py-0.5 rounded font-bold uppercase', getApprovalStatusClass(app.status)]">
                        {{ app.status }}
                      </span>
                    </div>

                    <!-- Action buttons -->
                    <div v-if="app.status === 'pending'" class="flex gap-2">
                      <button @click="triggerApprovalConfirm(app.id, 'reject')"
                        class="flex-1 py-1 border border-red-500/30 text-red-500 hover:bg-red-500/10 rounded text-[10px] font-bold transition-all">
                        Reject
                      </button>
                      <button @click="triggerApprovalConfirm(app.id, 'approve')"
                        class="flex-1 py-1 bg-cyan-600 hover:bg-cyan-700 text-white rounded text-[10px] font-bold transition-all">
                        Approve
                      </button>
                    </div>
                  </div>
                </div>

                <!-- 7. Team Attendance Analytics -->
                <div v-if="msg.type === 'team-attendance'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2.5">
                  <div class="grid grid-cols-2 gap-2">
                    <div class="bg-slate-50 dark:bg-slate-900 p-2 rounded-xl text-center">
                      <span class="text-[8px] text-slate-400 font-bold block uppercase">Attendance Rate</span>
                      <span class="text-lg font-black text-cyan-500 leading-none block my-1">94.2%</span>
                      <span class="text-[8px] text-emerald-500 font-bold">▲ +1.5% this week</span>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-900 p-2 rounded-xl text-center">
                      <span class="text-[8px] text-slate-400 font-bold block uppercase">Active Team Status</span>
                      <span class="text-xs font-semibold block my-1.5 text-slate-800 dark:text-white">12 Present / 2
                        Leave</span>
                      <span class="text-[8px] text-slate-500">Shift A (08:00 - 17:00)</span>
                    </div>
                  </div>

                  <!-- Mock Bar Graph -->
                  <div class="bg-slate-50 dark:bg-slate-900 p-2 rounded-xl">
                    <span class="text-[9px] font-bold text-slate-400 block mb-2 uppercase">Weekly Attendance
                      Chart</span>
                    <div class="flex items-end justify-between h-14 pt-2 px-1">
                      <div v-for="item in mockChartData" :key="item.day" class="flex flex-col items-center flex-1">
                        <div class="w-3 bg-linear-to-t from-blue-500 to-cyan-500 rounded-t-sm"
                          :style="{ height: `${item.val}%` }"></div>
                        <span class="text-[8px] text-slate-400 font-medium mt-1">{{ item.day }}</span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- 8. HR Employee Lookup Panel -->
                <div v-if="msg.type === 'employee-lookup'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2">
                  <input v-model="employeeSearchKey" type="text" placeholder="Search by name or department..."
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded p-1.5 text-base sm:text-[10px] outline-none text-slate-800 dark:text-slate-200" />
                  <div class="max-h-36 overflow-y-auto space-y-1.5 pr-1">
                    <div v-for="emp in filteredMockEmployees" :key="emp.id"
                      class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 hover:bg-slate-100 dark:hover:bg-slate-850 transition-colors text-[10px]">
                      <div>
                        <h4 class="font-bold text-slate-800 dark:text-white">{{ emp.name }}</h4>
                        <span class="text-[8px] text-slate-500 font-semibold">{{ emp.role }} — {{ emp.dept }}</span>
                      </div>
                      <span
                        class="text-[8px] bg-emerald-500/10 text-emerald-500 px-1.5 py-0.5 rounded font-bold uppercase">
                        {{ emp.status }}
                      </span>
                    </div>
                  </div>
                </div>

                <!-- 9. HR Incident Reports Card -->
                <div v-if="msg.type === 'incident-management'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2">
                  <div v-for="inc in mockIncidents" :key="inc.id"
                    class="bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl space-y-1.5 text-[10px]">
                    <div
                      class="flex justify-between items-center border-b border-slate-200/50 dark:border-slate-800 pb-1">
                      <span class="font-bold text-slate-800 dark:text-white">{{ inc.code }}</span>
                      <span class="text-[8px] bg-red-500/10 text-red-500 px-1.5 py-0.5 rounded font-bold uppercase">{{
                        inc.severity }}</span>
                    </div>
                    <div>
                      <p class="font-semibold text-slate-700 dark:text-slate-300">{{ inc.title }}</p>
                      <p class="text-[8px] text-slate-500">Reported by: {{ inc.reporter }} • Status: {{ inc.status }}
                      </p>
                    </div>
                  </div>
                </div>

                <!-- 10. Timekeeping Missing Logs Adjustment -->
                <div v-if="msg.type === 'logs-adjustment'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2.5">
                  <div v-if="!logSubmitted" class="space-y-2">
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[8px] font-bold text-slate-400 uppercase mb-0.5">Adjustment
                          Date</label>
                        <input type="date" v-model="logForm.date"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[10px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                      <div>
                        <label class="block text-[8px] font-bold text-slate-400 uppercase mb-0.5">Adjustment
                          Type</label>
                        <select v-model="logForm.type"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[10px] outline-none text-slate-800 dark:text-slate-200">
                          <option value="Time In">Missing Time In</option>
                          <option value="Time Out">Missing Time Out</option>
                          <option value="Both">Double Log Correction</option>
                        </select>
                      </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="block text-[8px] font-bold text-slate-400 uppercase mb-0.5">Correct Time</label>
                        <input type="time" v-model="logForm.time"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[10px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                      <div>
                        <label class="block text-[8px] font-bold text-slate-400 uppercase mb-0.5">Reason</label>
                        <input type="text" v-model="logForm.reason" placeholder="Forgot to biometric tap..."
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded p-1 text-base sm:text-[10px] outline-none text-slate-800 dark:text-slate-200" />
                      </div>
                    </div>

                    <button @click="triggerLogSubmit" :disabled="logLoading"
                      class="w-full py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-bold text-[10px] tracking-wider uppercase transition-colors flex items-center justify-center gap-1">
                      <span v-if="logLoading"
                        class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                      Submit Log Adjustment
                    </button>
                    <p v-if="logError" class="text-[9.5px] text-red-500 font-semibold mt-1">{{ logError }}</p>
                  </div>

                  <div v-else
                    class="flex items-center gap-2.5 p-2 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 rounded-xl border border-emerald-100 dark:border-emerald-900/50">
                    <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                      <h4 class="font-bold text-[11px]">Adjustment Request Queued</h4>
                      <p class="text-[9px] leading-snug">Timesheet adjustment sent to approval manager.</p>
                    </div>
                  </div>
                </div>

                <!-- 11. Timekeeping Roster Validation anomalies -->
                <div v-if="msg.type === 'roster-validation'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2">
                  <div v-for="anom in mockAnomalies" :key="anom.id"
                    class="bg-red-50/50 dark:bg-red-950/15 border border-red-200/50 dark:border-red-900/30 p-2 rounded-xl text-[10px] flex items-start gap-2">
                    <svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                      viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                      <span class="font-bold text-red-650 dark:text-red-400 block">{{ anom.employee }}</span>
                      <span class="text-[8.5px] text-slate-500">{{ anom.issue }} — Shift: {{ anom.shift }}</span>
                    </div>
                  </div>
                </div>

                <!-- 12. Payroll Run status -->
                <div v-if="msg.type === 'payroll-run'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2.5">
                  <div class="bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-[11px] space-y-1.5">
                    <div class="flex justify-between font-bold"><span>Run Phase:</span><span
                        class="text-cyan-500">Computation Verification</span></div>
                    <div class="flex justify-between"><span>Total Employees:</span><span>246 active</span></div>
                    <div class="flex justify-between"><span>Payroll Cycle:</span><span>June 15 - June 30, 2026</span>
                    </div>

                    <div class="pt-1">
                      <div class="flex justify-between text-[9px] font-bold text-slate-450 mb-1">
                        <span>Computing progress:</span>
                        <span>85% (209/246)</span>
                      </div>
                      <div class="w-full bg-slate-200 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div class="bg-cyan-500 h-full rounded-full" style="width: 85%"></div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- 13. Payroll Contributions details -->
                <div v-if="msg.type === 'contributions-review'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2">
                  <table class="w-full text-[10px] text-left">
                    <thead>
                      <tr class="border-b dark:border-slate-800 text-slate-400 font-bold">
                        <th class="pb-1.5">Category</th>
                        <th class="pb-1.5 text-right">Employer Share</th>
                        <th class="pb-1.5 text-right">Employee Share</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-850">
                      <tr>
                        <td class="py-1">Social Security</td>
                        <td class="py-1 text-right">$85.00</td>
                        <td class="py-1 text-right">$42.50</td>
                      </tr>
                      <tr>
                        <td class="py-1">Health Care Insurance</td>
                        <td class="py-1 text-right">$35.00</td>
                        <td class="py-1 text-right">$17.50</td>
                      </tr>
                      <tr>
                        <td class="py-1">Mutual Fund Contribution</td>
                        <td class="py-1 text-right">$20.00</td>
                        <td class="py-1 text-right">$20.00</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- 14. Admin Roles and Permissions matrix -->
                <div v-if="msg.type === 'admin-permissions'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2">
                  <div class="bg-slate-50 dark:bg-slate-900 p-2 rounded-xl space-y-2 text-[10px]">
                    <div v-for="perm in mockPermissions" :key="perm.role"
                      class="flex justify-between items-center pb-1.5 border-b border-slate-200/50 dark:border-slate-850 last:border-0 last:pb-0">
                      <div>
                        <span class="font-bold text-slate-800 dark:text-white block">{{ perm.role }}</span>
                        <span class="text-[8px] text-slate-400 uppercase font-semibold">Active module locks: {{
                          perm.locks }}</span>
                      </div>
                      <button @click="triggerPermConfirm(perm.role)"
                        class="px-2 py-1 bg-slate-900 hover:bg-slate-850 dark:bg-slate-800 text-white font-bold rounded text-[8px]">
                        Edit Matrix
                      </button>
                    </div>
                  </div>
                </div>

                <!-- 15. Admin audit logs list -->
                <div v-if="msg.type === 'audit-logs'"
                  class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2">
                  <div class="space-y-1.5 max-h-36 overflow-y-auto">
                    <div v-for="log in mockAuditLogs" :key="log.id"
                      class="p-1.5 rounded bg-slate-50 dark:bg-slate-900 text-[9px] leading-snug">
                      <div class="flex justify-between font-bold text-slate-750 dark:text-slate-350">
                        <span>{{ log.action }}</span>
                        <span class="text-slate-400">{{ log.time }}</span>
                      </div>
                      <p class="text-slate-500 font-semibold mt-0.5">User ID: {{ log.user }} • {{ log.details }}</p>
                    </div>
                  </div>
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
          class="px-4 py-2 bg-slate-50/50 dark:bg-slate-950/20 border-t border-slate-100 dark:border-slate-800 flex items-center gap-1.5 overflow-x-auto scrollbar-none whitespace-nowrap cursor-grab active:cursor-grabbing">
          <button v-for="act in currentQuickActions" :key="act.id" @click="handleQuickAction(act.action)"
            class="px-3 py-1 bg-white hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-750 border border-slate-200/50 dark:border-slate-700/50 hover:border-slate-300 dark:hover:bg-slate-750 text-slate-700 dark:text-slate-200 rounded-full text-[10px] font-semibold transition-all shadow-sm">
            {{ act.label }}
          </button>
        </div>

        <!-- Chat Input Footer -->
        <form @submit.prevent="handleSend"
          class="p-3 border-t border-slate-150/70 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-950/20 flex gap-2">
          <input v-model="inputMsg" type="text" placeholder="Type a message or policy question..."
            class="flex-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-base sm:text-xs focus:ring-1 focus:ring-cyan-500 outline-none text-slate-800 dark:text-slate-100"
            :disabled="isLoading" />
          <button type="submit"
            class="px-4 bg-linear-to-tr from-cyan-600 to-blue-600 hover:from-cyan-700 hover:to-blue-700 text-white font-bold rounded-xl text-xs transition-colors flex items-center justify-center gap-1 shadow-md hover:shadow-cyan-500/10"
            :disabled="isLoading || !inputMsg.trim()">
            <svg class="w-4 h-4 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
            </svg>
          </button>
        </form>
      </div>
    </Transition>

    <!-- Secure Action Confirmation Dialog Portal -->
    <div v-if="confirmDialog.visible"
      class="fixed inset-0 z-10001 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 animate-in fade-in duration-200">
      <div
        class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 max-w-sm w-full p-5 shadow-2xl transform animate-in zoom-in-95 duration-200">
        <div class="flex items-start gap-3">
          <div class="p-2 bg-amber-500/10 rounded-xl text-amber-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
          <div>
            <h4 class="text-sm font-bold text-slate-900 dark:text-white">Verify Action Authorization</h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
              {{ confirmDialog.prompt }}
            </p>
          </div>
        </div>

        <div class="flex gap-3 justify-end mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
          <button @click="cancelConfirm"
            class="px-3.5 py-1.5 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-650 dark:text-slate-350 rounded font-semibold text-xs transition-colors">
            Cancel
          </button>
          <button @click="approveConfirm"
            class="px-3.5 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-bold text-xs transition-colors shadow-md shadow-cyan-500/10">
            Authorize Change
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, nextTick, watch, onMounted } from 'vue';
import { useHRMSChatbot } from './script/useHRMSChatbot';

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
  getFilteredMessages,
  sendMessage,
  handleQuickAction,
  clearChat
} = useHRMSChatbot();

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
  if (!inputMsg.value.trim()) return;
  const txt = inputMsg.value;
  inputMsg.value = '';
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

// Employee Dynamic Attendance Summary, Weekly Roster, and Payslip
const employeeAttendance = ref({
  shift_start: '08:00 AM',
  shift_end: '05:00 PM',
  is_clocked_in: false,
  worked_hours: '0h 0m',
  total_hours: '8h',
  progress_percent: 0,
  time_in_log: null,
  time_out_log: null,
  shift_type: 'Regular',
  working_day: true
});

const employeePayslip = ref({
  pay_period: 'June 01 - June 15, 2026',
  basic_salary: 1250.00,
  allowances: 150.00,
  deductions: 85.50,
  net_pay: 1314.50
});

const rosterSchedule = ref([
  { day: 'Mon', shift: '08:00 AM - 05:00 PM', off: false },
  { day: 'Tue', shift: '08:00 AM - 05:00 PM', off: false },
  { day: 'Wed', shift: '08:00 AM - 05:00 PM', off: false },
  { day: 'Thu', shift: 'Off-duty Roster', off: true },
  { day: 'Fri', shift: '08:00 AM - 05:00 PM', off: false }
]);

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
  try {
    const res = await window.http.get('api/employee/shift_schedule');
    if (res.data) {
      if (res.data.options && res.data.options.shift) {
        shiftOptions.value = res.data.options.shift;
      }
      if (res.data.cutoff_period && res.data.cutoff_period.id) {
        activePayPeriodId.value = res.data.cutoff_period.id;
      }
      if (res.data.schedule && res.data.schedule.length) {
        const weekEvents = getCurrentWeekEvents(res.data.schedule);
        if (weekEvents.length) {
          rosterSchedule.value = weekEvents;
        }
      }
    }
  } catch (err) {
    console.warn('Failed to load shift schedule data in chatbot:', err);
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
  }
};

onMounted(() => {
  // Data fetched lazily when chatbot is opened
});

// 1. Leave Form State & Submission
const leaveSubmitted = ref(false);
const leaveLoading = ref(false);
const leaveError = ref('');
const leaveForm = ref({
  type: 'Sick Leave',
  start: new Date().toISOString().split('T')[0],
  end: new Date().toISOString().split('T')[0],
  reason: ''
});

const triggerLeaveSubmit = async () => {
  leaveError.value = '';
  leaveLoading.value = true;
  try {
    const idleave = leaveForm.value.type === 'Vacation Leave' ? 2 : (leaveForm.value.type === 'Sick Leave' ? 1 : 3);

    // Generate dates range
    const start = new Date(leaveForm.value.start);
    const end = new Date(leaveForm.value.end);
    const items = [];
    let curr = new Date(start);
    while (curr <= end) {
      items.push({
        start: curr.toISOString().split('T')[0],
        idleave: idleave,
        idshift: 1,
        period: 1,
        stime: '08:00',
        etime: '17:00',
        reghrs: 8,
        days: 1,
        idpayperiod: activePayPeriodId.value || 1
      });
      curr.setDate(curr.getDate() + 1);
    }

    const payload = {
      data: items,
      additional: {
        type: 'leave',
        remarks: leaveForm.value.reason
      }
    };

    const res = await window.http.post('/api/employee/submit_application', payload);
    if (res.status === 200 || res.status === 201) {
      leaveSubmitted.value = true;
    } else {
      leaveError.value = res.data?.message || 'Submission failed.';
    }
  } catch (err) {
    leaveError.value = err.response?.data?.message || 'Error submitting leave request.';
  } finally {
    leaveLoading.value = false;
  }
};

// 2. Change Shift Form State & Submission
const changeShiftSubmitted = ref(false);
const changeShiftLoading = ref(false);
const changeShiftError = ref('');
const changeShiftForm = ref({
  date: new Date().toISOString().split('T')[0],
  old_shift_id: 1,
  new_shift_id: 2,
  reason: ''
});

const triggerChangeShiftSubmit = async () => {
  changeShiftError.value = '';
  changeShiftLoading.value = true;
  try {
    const payload = {
      data: [
        {
          start: changeShiftForm.value.date,
          oldshift: changeShiftForm.value.old_shift_id,
          newshift: changeShiftForm.value.new_shift_id,
          idpayperiod: activePayPeriodId.value || 1
        }
      ],
      additional: {
        type: 'cs',
        remarks: changeShiftForm.value.reason
      }
    };
    const res = await window.http.post('/api/employee/submit_application', payload);
    if (res.status === 200 || res.status === 201) {
      changeShiftSubmitted.value = true;
    } else {
      changeShiftError.value = res.data?.message || 'Submission failed.';
    }
  } catch (err) {
    changeShiftError.value = err.response?.data?.message || 'Error submitting Shift Change request.';
  } finally {
    changeShiftLoading.value = false;
  }
};

// 3. Overtime Form State & Submission
const overtimeSubmitted = ref(false);
const overtimeLoading = ref(false);
const overtimeError = ref('');
const overtimeForm = ref({
  date: new Date().toISOString().split('T')[0],
  start_time: '18:00',
  end_time: '21:00',
  reason: ''
});

const triggerOvertimeSubmit = async () => {
  overtimeError.value = '';
  overtimeLoading.value = true;
  try {
    const payload = {
      data: {
        dfrom: overtimeForm.value.date,
        dto: overtimeForm.value.date,
        stime: overtimeForm.value.start_time,
        etime: overtimeForm.value.end_time,
        idshift: 1,
        idpayperiod: activePayPeriodId.value || 1,
        reghrs: 0.00
      },
      additional: {
        type: 'ot',
        remarks: overtimeForm.value.reason
      }
    };
    const res = await window.http.post('/api/employee/submit_application', payload);
    if (res.status === 200 || res.status === 201) {
      overtimeSubmitted.value = true;
    } else {
      overtimeError.value = res.data?.message || 'Submission failed.';
    }
  } catch (err) {
    overtimeError.value = err.response?.data?.message || 'Error submitting Overtime request.';
  } finally {
    overtimeLoading.value = false;
  }
};

// 4. Business Trip Form State & Submission
const businessTripSubmitted = ref(false);
const businessTripLoading = ref(false);
const businessTripError = ref('');
const businessTripForm = ref({
  date: new Date().toISOString().split('T')[0],
  start_time: '08:00',
  end_time: '17:00',
  type: 'Client Visit',
  reason: ''
});

const triggerBusinessTripSubmit = async () => {
  businessTripError.value = '';
  businessTripLoading.value = true;
  try {
    const payload = {
      data: [
        {
          start: businessTripForm.value.date,
          idshift: 1,
          stime: businessTripForm.value.start_time,
          ftime: businessTripForm.value.end_time,
          reghrs: 8,
          idpayperiod: activePayPeriodId.value || 1
        }
      ],
      additional: {
        type: 'obt',
        remarks: businessTripForm.value.reason,
        obt_type: businessTripForm.value.type
      }
    };
    const res = await window.http.post('/api/employee/submit_application', payload);
    if (res.status === 200 || res.status === 201) {
      businessTripSubmitted.value = true;
    } else {
      businessTripError.value = res.data?.message || 'Submission failed.';
    }
  } catch (err) {
    businessTripError.value = err.response?.data?.message || 'Error submitting Business Trip request.';
  } finally {
    businessTripLoading.value = false;
  }
};

// 5. Logs Adjustment State & Submission
const logSubmitted = ref(false);
const logLoading = ref(false);
const logError = ref('');
const logForm = ref({
  date: new Date().toISOString().split('T')[0],
  type: 'Time In',
  time: '08:00',
  reason: ''
});

const triggerLogSubmit = async () => {
  logError.value = '';
  logLoading.value = true;
  try {
    const timein = logForm.value.type === 'Time In' || logForm.value.type === 'Both' ? logForm.value.time : '00:00:00';
    const timeout = logForm.value.type === 'Time Out' || logForm.value.type === 'Both' ? logForm.value.time : '00:00:00';

    const payload = {
      data: [
        {
          start: logForm.value.date,
          timein: timein,
          timeout: timeout,
          idshift: 1,
          hrs: 8,
          idpayperiod: activePayPeriodId.value || 1
        }
      ],
      additional: {
        type: 'aa',
        remarks: logForm.value.reason
      }
    };
    const res = await window.http.post('/api/employee/submit_application', payload);
    if (res.status === 200 || res.status === 201) {
      logSubmitted.value = true;
    } else {
      logError.value = res.data?.message || 'Submission failed.';
    }
  } catch (err) {
    logError.value = err.response?.data?.message || 'Error submitting Log Adjustment request.';
  } finally {
    logLoading.value = false;
  }
};

// Payslips download
const payslipDownloadState = ref('idle');
const triggerPayslipDownload = () => {
  payslipDownloadState.value = 'loading';
  setTimeout(() => {
    payslipDownloadState.value = 'complete';
  }, 1800);
};

// Policy faq toggler
const openPolicyIndex = ref(null);
const togglePolicy = (index) => {
  openPolicyIndex.value = openPolicyIndex.value === index ? null : index;
};

// Employee lookup key search
const employeeSearchKey = ref('');
const filteredMockEmployees = computed(() => {
  const query = employeeSearchKey.value.toLowerCase().trim();
  if (!query) return mockEmployees;
  return mockEmployees.filter(emp =>
    emp.name.toLowerCase().includes(query) ||
    emp.role.toLowerCase().includes(query) ||
    emp.dept.toLowerCase().includes(query)
  );
});

// Confirmation overlay Dialog state
const confirmDialog = ref({
  visible: false,
  prompt: '',
  onAccept: null
});

const triggerApprovalConfirm = (id, action) => {
  confirmDialog.value = {
    visible: true,
    prompt: `You are about to securely ${action} this employee application request. This operation will write to the timesheet audit logs. Continue?`,
    onAccept: () => {
      const idx = mockApprovals.value.findIndex(a => a.id === id);
      if (idx !== -1) {
        mockApprovals.value[idx].status = action === 'approve' ? 'approved' : 'rejected';
      }
    }
  };
};

const triggerPermConfirm = (role) => {
  confirmDialog.value = {
    visible: true,
    prompt: `Modify the default authorization locks and permission matrix for "${role}"? This alters access parameters globally.`,
    onAccept: () => {
      alert(`Permission adjustments simulated successfully for ${role}.`);
    }
  };
};

const cancelConfirm = () => {
  confirmDialog.value.visible = false;
};

const approveConfirm = () => {
  if (confirmDialog.value.onAccept) {
    confirmDialog.value.onAccept();
  }
  confirmDialog.value.visible = false;
};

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

// Auto scroll behavior when messages arrive
watch(getFilteredMessages, () => {
  nextTick(() => {
    if (chatContainer.value) {
      chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
    }
  });
}, { deep: true });

// Formatter to support markdown style bolding
const parseMessageText = (text) => {
  if (!text) return '';
  return text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
};

// Quick action pills by role
const actionsByRole = {
  // Employee
  3: [
    { id: 1, label: 'Apply Leave', action: 'apply_leave' },
    { id: 2, label: 'Apply Change Shift', action: 'apply_changeshift' },
    { id: 3, label: 'Apply Overtime', action: 'apply_overtime' },
    { id: 4, label: 'Apply Business Trip', action: 'apply_businesstrip' },
    { id: 5, label: 'Leave Balance', action: 'leave_balance' },
    { id: 6, label: 'Attendance Summary', action: 'attendance_summary' },
    { id: 7, label: 'My Schedule', action: 'my_schedule' },
    { id: 8, label: 'My Payslips', action: 'my_payslips' }
  ],
  // Manager
  2: [
    { id: 1, label: 'Pending Approvals', action: 'pending_approvals' },
    { id: 2, label: 'Team Attendance', action: 'team_attendance' },
    { id: 3, label: 'Team Leave Requests', action: 'team_leaves' },
    { id: 4, label: 'Overtime Requests', action: 'overtime_requests' }
  ],
  // HR
  4: [
    { id: 1, label: 'Employee Lookup', action: 'employee_lookup' },
    { id: 2, label: 'Leave Monitoring', action: 'leave_monitoring' },
    { id: 3, label: 'Incident Reports', action: 'incident_reports' },
    { id: 4, label: 'Policy Search', action: 'policy_search' }
  ],
  // Timekeeping
  5: [
    { id: 1, label: 'Missing Logs Form', action: 'missing_logs' },
    { id: 2, label: 'Timesheet Adjustments', action: 'attendance_adjustments' },
    { id: 3, label: 'Roster Overlaps', action: 'duty_roster_val' },
    { id: 4, label: 'Rules Verification', action: 'attendance_validation' }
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

// Helper styles for approvals
const getApprovalStatusClass = (status) => {
  if (status === 'approved') return 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20';
  if (status === 'rejected') return 'bg-red-500/10 text-red-500 border border-red-500/20';
  return 'bg-amber-500/10 text-amber-500 border border-amber-500/20 animate-pulse';
};

// Static mock data definitions
const mockLeaveBalances = [
  { name: 'Vacation', value: 12, total: 15, color: 'text-cyan-500' },
  { name: 'Sick', value: 8, total: 10, color: 'text-indigo-500' },
  { name: 'Emergency', value: 5, total: 5, color: 'text-blue-500' }
];

const mockRoster = [
  { day: 'Mon', shift: '08:00 AM - 05:00 PM', off: false },
  { day: 'Tue', shift: '08:00 AM - 05:00 PM', off: false },
  { day: 'Wed', shift: '08:00 AM - 05:00 PM', off: false },
  { day: 'Thu', shift: 'Off-duty Roster', off: true },
  { day: 'Fri', shift: '08:00 AM - 05:00 PM', off: false }
];

const mockPolicies = [
  { q: 'How is Sick Leave validated?', a: 'Sick leaves extending beyond 2 consecutive days require a certified medical practitioner note submitted via the HR portal within 48 hours of return.' },
  { q: 'What is the cutoff for timesheets?', a: 'Timesheets automatically finalize on the 15th and 30th of each calendar month. Adjustments must be requested at least 24 hours prior.' },
  { q: 'Are overtime rates standard?', a: 'Regular overtime pays 1.25x the hourly rate. Rest days or holidays pay 1.3x to 2.0x, subject to validation by the department lead.' }
];

const mockChartData = [
  { day: 'M', val: 95 },
  { day: 'T', val: 92 },
  { day: 'W', val: 98 },
  { day: 'T', val: 90 },
  { day: 'F', val: 96 }
];

const mockEmployees = [
  { id: 1, name: 'Jane Watson', role: 'Staff Developer', dept: 'Engineering', status: 'Active' },
  { id: 2, name: 'Robert Downey', role: 'Lead QA Engineer', dept: 'Quality Assurance', status: 'Active' },
  { id: 3, name: 'Peter Parker', role: 'Associate Designer', dept: 'Creative', status: 'On Leave' }
];

const mockIncidents = [
  { id: 1, code: 'INC-2026-08', title: 'Unauthorized Biometrics Shift Bypass', reporter: 'Sys Guard', severity: 'High', status: 'Unassigned' },
  { id: 2, code: 'INC-2026-11', title: 'Overtime Clock-in Discrepancy', reporter: 'TK Daemon', severity: 'Medium', status: 'Investigating' }
];

const mockAnomalies = [
  { id: 1, employee: 'Tony Stark', issue: 'Missing Time-out Log', shift: '08:00 - 17:00' },
  { id: 2, employee: 'Bruce Banner', issue: 'Overlapping Shift Assignment', shift: 'Night Duty / Double Standby' }
];

const mockPermissions = [
  { role: 'Employee', locks: '4 modules restricted' },
  { role: 'Manager', locks: '2 modules restricted' },
  { role: 'HR Officer', locks: '1 module restricted' }
];

const mockAuditLogs = [
  { id: 1, action: 'Role Override Trigger', user: 'Admin-7', time: '10:14', details: 'Authorized dev switcher override config' },
  { id: 2, action: 'Leave System Sync', user: 'AI-Daemon', time: '09:45', details: 'Recomputed leave balance vectors for June run' }
];

const mockApprovals = ref([
  { id: 101, employee: 'Peter Parker', type: 'Vacation Leave', details: '2 days (June 28-29)', status: 'pending' },
  { id: 102, employee: 'Bruce Banner', type: 'Overtime Request', details: '3 hours (June 24)', status: 'pending' }
]);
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

@keyframes marquee {
  0% {
    transform: translateX(-100%);
  }

  100% {
    transform: translateX(250%);
  }
}

.animate-marquee {
  animation: marquee 1.8s infinite linear;
}
</style>
