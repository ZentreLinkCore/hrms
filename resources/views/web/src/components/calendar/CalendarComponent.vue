<template>
    <div
        class="relative w-full bg-white dark:bg-slate-800 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">

        <!-- ── Loading Overlay ──────────────────────────── -->
        <Transition enter-active-class="transition-opacity duration-200"
            leave-active-class="transition-opacity duration-200" enter-from-class="opacity-0"
            leave-to-class="opacity-0">
            <div v-if="loading"
                class="absolute inset-0 bg-white/85 dark:bg-slate-800/85 backdrop-blur-sm z-50 flex items-center justify-center">
                <div class="flex flex-col items-center gap-3">
                    <div
                        class="w-10 h-10 border-[3px] border-indigo-100 dark:border-indigo-900 border-t-indigo-600 dark:border-t-indigo-400 rounded-full animate-spin">
                    </div>
                    <span
                        class="text-[10px] font-bold text-slate-500 dark:text-slate-400 tracking-widest uppercase">Loading
                        Calendar...</span>
                </div>
            </div>
        </Transition>

        <!-- ── Header: Navigation + Controls ───────────── -->
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                <!-- Left: Prev/Next + Today + Title -->
                <div class="flex items-center gap-3">
                    <!-- Prev / Next arrows -->
                    <div
                        class="flex items-center bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-1 shadow-sm gap-0.5">
                        <button @click="handlePrev" type="button" title="Previous"
                            class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white transition-all">
                            <i class="mdi mdi-chevron-left text-xl leading-none"></i>
                        </button>
                        <button @click="handleNext" type="button" title="Next"
                            class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white transition-all">
                            <i class="mdi mdi-chevron-right text-xl leading-none"></i>
                        </button>
                    </div>

                    <!-- Today -->
                    <button @click="handleToday" type="button"
                        class="px-3 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-indigo-600 dark:hover:text-indigo-400 active:scale-95 transition-all">
                        Today
                    </button>

                    <!-- Month / week title -->
                    <h2 class="text-lg md:text-xl font-black text-slate-800 dark:text-white tracking-tight">
                        {{ currentTitle }}
                    </h2>
                </div>

                <!-- Right: View selector -->
                <div v-if="showViewSelector"
                    class="flex items-center p-0.5 bg-slate-100 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700/60 shadow-inner gap-0.5 self-start md:self-auto">
                    <button v-for="view in availableViews" :key="view.value" @click="changeView(view.value)"
                        class="px-3.5 py-1.5 text-xs font-semibold rounded-lg transition-all" :class="currentView === view.value
                            ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-white shadow-sm ring-1 ring-slate-200/50 dark:ring-transparent'
                            : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200'">
                        {{ view.text.replace(' View', '') }}
                    </button>
                </div>
            </div>

            <!-- Filter tags + monthly summary -->
            <div class="flex flex-wrap items-center justify-between gap-2 mt-3">
                <div class="flex flex-wrap gap-2">
                    <button v-for="filter in filters" :key="filter.id" @click="toggleFilter(filter.id)"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border transition-all"
                        :class="isFilterActive(filter.id)
                            ? filter.activeClass
                            : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700'">
                        <span class="w-1.5 h-1.5 rounded-full shrink-0" :class="filter.dotClass"></span>
                        {{ filter.label }}
                    </button>
                </div>

                <!-- Monthly app summary -->
                <div class="flex items-center gap-3 text-[10px] font-bold">
                    <span class="flex items-center gap-1 text-amber-600 dark:text-amber-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        {{ monthlySummary.pending }} Pending
                    </span>
                    <span class="flex items-center gap-1 text-emerald-600 dark:text-emerald-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        {{ monthlySummary.approved }} Approved
                    </span>
                    <span class="flex items-center gap-1 text-rose-600 dark:text-rose-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        {{ monthlySummary.declined }} Declined
                    </span>
                </div>
            </div>
        </div>

        <!-- ── Calendar Views ───────────────────────────── -->
        <div class="p-4">

            <!-- 1. MONTH VIEW -->
            <div v-if="currentView === 'dayGridMonth'" class="w-full">
                <!-- Weekday headers -->
                <div class="grid grid-cols-7 mb-2">
                    <div v-for="(day, idx) in weekHeaders" :key="day"
                        class="py-2 text-center text-[10px] font-bold uppercase tracking-wider"
                        :class="idx === 0 || idx === 6 ? 'text-rose-400 dark:text-rose-500' : 'text-slate-400 dark:text-slate-500'">
                        {{ day }}
                    </div>
                </div>

                <!-- Month grid -->
                <div class="grid grid-cols-7 gap-1.5">
                    <div v-for="(day, idx) in days" :key="idx" @click="handleDayClick(day)"
                        class="min-h-[100px] md:min-h-[120px] p-2 rounded-xl border transition-all duration-200 flex flex-col"
                        :class="[
                            !day.isCurrentMonth
                                ? 'bg-transparent opacity-25 pointer-events-none border-transparent'
                                : idx % 7 === 0 || idx % 7 === 6
                                    ? 'bg-slate-50/80 dark:bg-slate-900/40 border-slate-100 dark:border-slate-700/40'
                                    : 'bg-white dark:bg-slate-800 border-slate-100 dark:border-slate-700/50',
                            day.isToday
                                ? 'border-indigo-400! dark:border-indigo-500! ring-1 ring-indigo-400/40 dark:ring-indigo-500/40'
                                : '',
                            day.isCurrentMonth && day.isValid
                                ? 'hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-sm cursor-pointer'
                                : day.isCurrentMonth ? 'opacity-50 cursor-not-allowed' : '',
                            selectedDayDateStr === day.dateStr && day.isCurrentMonth
                                ? 'ring-2 ring-indigo-500 ring-offset-1 dark:ring-offset-slate-900'
                                : '',
                        ]">

                        <!-- Day number -->
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="w-6 h-6 flex items-center justify-center text-xs font-black rounded-lg" :class="day.isToday
                                ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-300/50'
                                : idx % 7 === 0 || idx % 7 === 6
                                    ? 'text-rose-500 dark:text-rose-400'
                                    : 'text-slate-700 dark:text-slate-200'">
                                {{ day.dayNum }}
                            </span>
                            <span v-if="day.events.applications.length > 0 && isFilterActive('applications')"
                                class="text-[8px] font-black text-indigo-400 dark:text-indigo-500 tabular-nums">
                                {{ day.events.applications.length }}
                            </span>
                        </div>

                        <!-- Day events -->
                        <div class="flex-1 flex flex-col gap-1 overflow-hidden">
                            <!-- Holiday -->
                            <div v-if="day.events.holiday && isFilterActive('holidays')"
                                class="px-2 py-0.5 rounded-lg text-[9px] font-bold bg-rose-50/85 dark:bg-rose-950/30 text-rose-700 dark:text-rose-300 border border-rose-100/50 dark:border-rose-900/50 flex items-center gap-1.5 cursor-pointer transition-all hover:scale-[1.02] truncate"
                                :title="day.events.holiday.title">
                                <i class="mdi mdi-gift text-[11px] shrink-0 text-rose-500"></i>
                                <span class="truncate">{{ day.events.holiday.title }}</span>
                            </div>

                            <!-- Shift schedule (hidden if holiday shown) -->
                            <div v-if="day.events.schedule && !day.events.holiday && isFilterActive('schedule')"
                                class="px-2 py-0.5 rounded-lg text-[9px] font-bold border flex items-center gap-1.5 cursor-pointer transition-all hover:scale-[1.02] truncate"
                                :class="isRestDayTitle(day.events.schedule.title)
                                    ? 'bg-emerald-50/80 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 border-emerald-200/60 dark:border-emerald-800/50'
                                    : 'bg-amber-50/80 dark:bg-amber-950/30 text-amber-800 dark:text-amber-300 border-amber-200/50 dark:border-amber-900/50'"
                                :title="day.events.schedule.title">
                                <i class="mdi text-[11px] shrink-0"
                                    :class="isRestDayTitle(day.events.schedule.title) ? 'mdi-sofa-single-outline text-emerald-500 dark:text-emerald-400' : 'mdi-briefcase-outline text-amber-600 dark:text-amber-400'"></i>
                                <span class="truncate">{{ day.events.schedule.title }}</span>
                            </div>

                            <!-- Logs (Time In / Time Out) -->
                            <div v-if="day.events.logs && day.events.logs.length > 0" class="flex flex-col gap-0.5">
                                <div v-for="log in day.events.logs" :key="log.title"
                                    class="px-2 py-0.5 rounded-lg text-[9px] font-bold bg-emerald-50/85 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/50 flex items-center gap-1.5 cursor-pointer transition-all hover:scale-[1.02] truncate"
                                    :title="log.title">
                                    <i class="mdi mdi-clock-outline text-[11px] shrink-0 text-emerald-500"></i>
                                    <span class="truncate">{{ log.title }}</span>
                                </div>
                            </div>

                            <!-- Applications -->
                            <template v-if="isFilterActive('applications') && day.events.applications.length > 0">
                                <div v-for="app in day.events.applications.slice(0, 2)" :key="app.id"
                                    @click.stop="handleAppClick(app)"
                                    @contextmenu.prevent.stop="handleAppRightClick(app, $event)"
                                    class="px-2 py-0.5 rounded-lg text-[9px] font-bold border flex items-center justify-between cursor-pointer transition-all hover:scale-[1.02] active:scale-95"
                                    :class="getApplicationCellClass(app.extendedProps?.status)" :title="app.title">
                                    <div class="flex items-center gap-1 min-w-0">
                                        <i class="mdi text-[11px] shrink-0"
                                            :class="getAppTypeIcon(app.extendedProps?.type)"></i>
                                        <span class="truncate">{{ app.title }}</span>
                                    </div>
                                    <i class="mdi text-[10px] shrink-0"
                                        :class="getStatusIcon(app.extendedProps?.status)"></i>
                                </div>
                                <div v-if="day.events.applications.length > 2"
                                    class="text-[8px] font-extrabold text-indigo-500 dark:text-indigo-400 px-1 flex items-center gap-1 mt-0.5">
                                    <i class="mdi mdi-plus-box-outline"></i>
                                    <span>{{ day.events.applications.length - 2 }} more</span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. WEEK VIEW -->
            <div v-else-if="currentView === 'timeGridWeek'" class="w-full">
                <div class="grid grid-cols-7 gap-2">
                    <div v-for="(day, idx) in weekDays" :key="idx" @click="handleDayClick(day)"
                        class="min-h-[200px] p-3 rounded-xl border transition-all duration-200 flex flex-col" :class="[
                            idx === 0 || idx === 6
                                ? 'bg-slate-50/80 dark:bg-slate-900/40'
                                : 'bg-white dark:bg-slate-800',
                            day.isToday
                                ? 'border-indigo-400 dark:border-indigo-500 ring-1 ring-indigo-400/30'
                                : 'border-slate-100 dark:border-slate-700/50',
                            day.isValid
                                ? 'hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-sm cursor-pointer'
                                : 'opacity-50 cursor-not-allowed',
                            selectedDayDateStr === day.dateStr
                                ? 'ring-2 ring-indigo-500 ring-offset-1 dark:ring-offset-slate-900'
                                : '',
                        ]">
                        <!-- Column header -->
                        <div class="pb-2 mb-2 border-b border-slate-100 dark:border-slate-700/60 shrink-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider"
                                :class="idx === 0 || idx === 6 ? 'text-rose-400 dark:text-rose-500' : 'text-slate-400 dark:text-slate-500'">
                                {{ weekHeaders[idx] }}
                            </span>
                            <div class="w-8 h-8 flex items-center justify-center text-sm font-black rounded-xl mt-1"
                                :class="day.isToday ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-800 dark:text-slate-100'">
                                {{ day.dayNum }}
                            </div>
                        </div>

                        <!-- Events -->
                        <div class="flex-1 flex flex-col gap-1.5 overflow-y-auto scrollbar-none">
                            <div v-if="day.events.holiday && isFilterActive('holidays')"
                                class="p-2 rounded-xl text-[10px] font-bold bg-rose-50/85 dark:bg-rose-950/30 text-rose-700 dark:text-rose-300 border border-rose-100/50 dark:border-rose-900/50 flex items-center gap-1.5 leading-snug">
                                <i class="mdi mdi-gift text-xs text-rose-500"></i>
                                <span>{{ day.events.holiday.title }}</span>
                            </div>
                            <div v-if="day.events.schedule && !day.events.holiday && isFilterActive('schedule')"
                                class="p-2 rounded-xl text-[10px] font-bold border flex items-center gap-1.5 leading-snug"
                                :class="isRestDayTitle(day.events.schedule.title)
                                    ? 'bg-emerald-50/80 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 border-emerald-200/60 dark:border-emerald-800/50'
                                    : 'bg-amber-50/80 dark:bg-amber-950/30 text-amber-800 dark:text-amber-300 border-amber-200/50 dark:border-amber-900/50'">
                                <i class="mdi text-xs shrink-0"
                                    :class="isRestDayTitle(day.events.schedule.title) ? 'mdi-sofa-single-outline text-emerald-500 dark:text-emerald-400' : 'mdi-briefcase-outline text-amber-600 dark:text-amber-400'"></i>
                                <span class="truncate">{{ day.events.schedule.title }}</span>
                            </div>

                            <!-- Logs (Time In / Time Out) -->
                            <div v-if="day.events.logs && day.events.logs.length > 0" class="flex flex-col gap-1 mt-1">
                                <div v-for="log in day.events.logs" :key="log.title"
                                    class="p-2 rounded-xl text-[10px] font-bold bg-emerald-50/80 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/50 flex items-center gap-1.5 leading-snug"
                                    :title="log.title">
                                    <i class="mdi mdi-clock-outline text-xs shrink-0 text-emerald-500"></i>
                                    <span class="truncate">{{ log.title }}</span>
                                </div>
                            </div>
                            <template v-if="isFilterActive('applications')">
                                <div v-for="app in day.events.applications" :key="app.id"
                                    @click.stop="handleAppClick(app)"
                                    class="p-2 rounded-xl text-[10px] font-bold border flex items-center justify-between cursor-pointer hover:brightness-95 transition-all leading-snug"
                                    :class="getApplicationCellClass(app.extendedProps?.status)">
                                    <div class="flex items-center gap-1.5 min-w-0">
                                        <i class="mdi text-xs shrink-0"
                                            :class="getAppTypeIcon(app.extendedProps?.type)"></i>
                                        <span class="truncate">{{ app.title }}</span>
                                    </div>
                                    <i class="mdi text-[10px] shrink-0"
                                        :class="getStatusIcon(app.extendedProps?.status)"></i>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. LIST VIEW -->
            <div v-else-if="currentView === 'listWeek' || currentView === 'listYear'"
                class="w-full max-h-[560px] overflow-y-auto scrollbar pr-1">
                <!-- Empty state -->
                <div v-if="filteredListEvents.length === 0"
                    class="flex flex-col items-center justify-center py-16 text-center">
                    <div
                        class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center mb-3 shadow-inner">
                        <i class="mdi mdi-calendar-blank text-slate-400 dark:text-slate-500 text-2xl"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">No entries for this period</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Try a different month or adjust filters.
                    </p>
                </div>

                <div v-else class="divide-y divide-slate-100 dark:divide-slate-700/60">
                    <div v-for="(group, idx) in filteredListEvents" :key="idx" class="flex gap-4 py-4">
                        <!-- Date sidebar -->
                        <div class="w-14 shrink-0 text-right pt-0.5">
                            <div
                                class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                                {{ group.monthName }}
                            </div>
                            <div class="text-3xl font-black text-indigo-600 dark:text-indigo-400 leading-none my-0.5">
                                {{ group.dayNum }}
                            </div>
                            <div class="text-[10px] font-semibold text-slate-500 dark:text-slate-400">
                                {{ group.dayName.substring(0, 3) }}
                            </div>
                        </div>

                        <!-- Events list -->
                        <div class="flex-1 space-y-2 min-w-0">
                            <!-- Holiday -->
                            <div v-if="group.holiday && isFilterActive('holidays')"
                                class="flex items-center gap-3 p-3 bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-800/50 rounded-xl border-l-4 border-l-rose-500">
                                <i class="mdi mdi-beach text-rose-500 text-base shrink-0"></i>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-rose-800 dark:text-rose-300 truncate">
                                        {{ group.holiday.title }}
                                    </p>
                                    <p v-if="group.holiday.description"
                                        class="text-[10px] text-rose-500 dark:text-rose-400 mt-0.5 truncate">
                                        {{ group.holiday.description }}
                                    </p>
                                </div>
                                <span
                                    class="ml-auto text-[9px] font-black uppercase px-2 py-0.5 bg-rose-500 text-white rounded-full shrink-0">
                                    Holiday
                                </span>
                            </div>

                            <!-- Shift schedule -->
                            <div v-if="group.schedule && !group.holiday && isFilterActive('schedule')"
                                class="flex items-center gap-3 p-3 border rounded-xl border-l-4"
                                :class="isRestDayTitle(group.schedule.title)
                                    ? 'bg-emerald-50/90 dark:bg-emerald-950/30 border-emerald-200/80 dark:border-emerald-800/50 border-l-emerald-500'
                                    : 'bg-amber-50 dark:bg-amber-900/20 border-amber-100 dark:border-amber-800/50 border-l-amber-500'">
                                <i class="mdi text-base shrink-0" :class="isRestDayTitle(group.schedule.title)
                                    ? 'mdi-sofa-single-outline text-emerald-500 dark:text-emerald-400'
                                    : 'mdi-briefcase-outline text-amber-600 dark:text-amber-400'"></i>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold truncate" :class="isRestDayTitle(group.schedule.title)
                                        ? 'text-emerald-800 dark:text-emerald-300'
                                        : 'text-amber-800 dark:text-amber-300'">
                                        {{ group.schedule.title }}
                                    </p>
                                    <p class="text-[10px] mt-0.5 opacity-70">Shift Schedule</p>
                                </div>
                            </div>

                            <!-- Logs (Time In / Time Out) -->
                            <div v-if="group.logs && group.logs.length > 0" class="space-y-2">
                                <div v-for="log in group.logs" :key="log.title"
                                    class="flex items-center gap-3 p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800/50 rounded-xl border-l-4 border-l-emerald-500">
                                    <i class="mdi mdi-clock-outline text-base shrink-0 text-emerald-500"></i>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-emerald-800 dark:text-emerald-300 truncate">
                                            {{ log.title }}
                                        </p>
                                        <p class="text-[10px] mt-0.5 opacity-70">Timesheet Log</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Applications -->
                            <template v-if="isFilterActive('applications')">
                                <div v-for="app in group.applications" :key="app.id" @click="handleAppClick(app)"
                                    class="flex items-center gap-3 p-3 border rounded-xl border-l-4 cursor-pointer hover:shadow-sm transition-all"
                                    :class="getApplicationListClass(app.extendedProps?.status)">
                                    <span class="w-2 h-2 rounded-full shrink-0"
                                        :class="getStatusDotClass(app.extendedProps?.status)"></span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold truncate">{{ app.title }}</p>
                                        <p class="text-[10px] opacity-70 mt-0.5">Doc: {{ app.extendedProps?.docnumber ||
                                            'N/A' }}</p>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase text-white shrink-0"
                                        :class="getStatusBadgeClass(app.extendedProps?.status)">
                                        {{ getStatusLabel(app.extendedProps?.status) }}
                                    </span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Mobile Selected Day Drawer ───────────────── -->
        <div v-if="selectedDay && currentView !== 'listWeek' && currentView !== 'listYear'"
            class="lg:hidden border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20 p-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">
                        Selected
                    </p>
                    <h3 class="text-sm font-black text-slate-800 dark:text-white">
                        {{ formatSelectedDay(selectedDay.date) }}
                    </h3>
                </div>
                <button @click="openAddRequestForSelectedDay"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-sm shadow-indigo-500/20 transition-all active:scale-95">
                    <i class="mdi mdi-plus text-sm leading-none"></i>
                    Add Request
                </button>
            </div>

            <div class="space-y-2">
                <div v-if="selectedDay.events.holiday"
                    class="flex items-center gap-2.5 p-3 bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-800/50 rounded-xl border-l-4 border-l-rose-500">
                    <i class="mdi mdi-beach text-rose-500 text-sm shrink-0"></i>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-rose-800 dark:text-rose-300 truncate">
                            {{ selectedDay.events.holiday.title }}
                        </p>
                        <p class="text-[10px] text-rose-500 dark:text-rose-400 mt-0.5">
                            {{ selectedDay.events.holiday.description }}
                        </p>
                    </div>
                </div>

                <div v-if="selectedDay.events.schedule"
                    class="flex items-center gap-2.5 p-3 border rounded-xl border-l-4"
                    :class="isRestDayTitle(selectedDay.events.schedule.title)
                        ? 'bg-emerald-50/90 dark:bg-emerald-950/30 border-emerald-200/80 dark:border-emerald-800/50 border-l-emerald-500'
                        : 'bg-amber-50 dark:bg-amber-900/20 border-amber-100 dark:border-amber-800/50 border-l-amber-500'">
                    <i class="mdi text-sm shrink-0" :class="isRestDayTitle(selectedDay.events.schedule.title)
                        ? 'mdi-sofa-single-outline text-emerald-500 dark:text-emerald-400'
                        : 'mdi-briefcase-outline text-amber-600 dark:text-amber-400'"></i>
                    <div>
                        <p class="text-xs font-bold" :class="isRestDayTitle(selectedDay.events.schedule.title)
                            ? 'text-emerald-800 dark:text-emerald-300'
                            : 'text-amber-800 dark:text-amber-300'">
                            {{ selectedDay.events.schedule.title }}
                        </p>
                        <p class="text-[10px] mt-0.5 opacity-70">Shift Schedule</p>
                    </div>
                </div>

                <!-- Logs (Time In / Time Out) -->
                <template v-if="selectedDay.events.logs && selectedDay.events.logs.length > 0">
                    <div v-for="log in selectedDay.events.logs" :key="log.title"
                        class="flex items-center gap-2.5 p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800/50 rounded-xl border-l-4 border-l-emerald-500"
                        :title="log.title">
                        <i class="mdi mdi-clock-outline text-sm shrink-0 text-emerald-500"></i>
                        <div>
                            <p class="text-xs font-bold text-emerald-800 dark:text-emerald-300">
                                {{ log.title }}
                            </p>
                            <p class="text-[10px] mt-0.5 opacity-70">Timesheet Log</p>
                        </div>
                    </div>
                </template>

                <template v-if="selectedDay.events.applications.length > 0">
                    <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider pt-1">
                        Applications
                    </p>
                    <div v-for="app in selectedDay.events.applications" :key="app.id" @click="handleAppClick(app)"
                        class="flex items-center gap-2.5 p-3 border rounded-xl border-l-4 cursor-pointer hover:shadow-sm transition-all"
                        :class="getApplicationListClass(app.extendedProps?.status)">
                        <span class="w-2 h-2 rounded-full shrink-0"
                            :class="getStatusDotClass(app.extendedProps?.status)"></span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold truncate">{{ app.title }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase text-white shrink-0"
                            :class="getStatusBadgeClass(app.extendedProps?.status)">
                            {{ getStatusLabel(app.extendedProps?.status) }}
                        </span>
                    </div>
                </template>

                <div v-if="!selectedDay.events.holiday && !selectedDay.events.schedule && selectedDay.events.applications.length === 0 && (!selectedDay.events.logs || selectedDay.events.logs.length === 0)"
                    class="py-6 text-center">
                    <i class="mdi mdi-calendar-blank text-slate-300 dark:text-slate-600 text-3xl mb-2 block"></i>
                    <p class="text-xs font-semibold text-slate-400 dark:text-slate-500">No entries for this day.</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { format, isSameDay, startOfMonth, endOfMonth, startOfWeek, endOfWeek, eachDayOfInterval } from 'date-fns'

// ── Props ─────────────────────────────────────────────
const props = defineProps({
    initialView: { type: String, default: 'dayGridMonth' },
    height: { type: Number, default: 800 },
    calendarId: { type: String, default: 'calendar' },
    events: { type: Array, default: () => [] },
    eventSources: { type: Array, default: () => [] },
    editable: { type: Boolean, default: true },
    selectable: { type: Boolean, default: true },
    droppable: { type: Boolean, default: false },
    dayMaxEvents: { type: Number, default: 3 },
    showViewSelector: { type: Boolean, default: true },
    availableViews: {
        type: Array,
        default: () => [
            { value: 'dayGridMonth', text: 'Month View' },
            { value: 'timeGridWeek', text: 'Week View' },
            { value: 'listWeek', text: 'List View' }
        ]
    },
    loading: { type: Boolean, default: false },
    customOptions: { type: Object, default: () => ({}) },
    dateValidator: { type: Function, default: null },
    eventContentRenderer: { type: Function, default: null }
})

// ── Emits ─────────────────────────────────────────────
const emit = defineEmits(['date-select', 'event-click', 'event-contextmenu', 'event-drop', 'event-resize', 'dates-set', 'prev', 'next', 'today', 'view-change'])

// ── State ─────────────────────────────────────────────
const currentDate = ref(new Date())
const currentView = ref(props.initialView)
const selectedDayDateStr = ref(format(new Date(), 'yyyy-MM-dd'))

// ── Filters ───────────────────────────────────────────
const filters = [
    { id: 'schedule', label: 'Shift Schedules', dotClass: 'bg-orange-500', activeClass: 'bg-orange-50 dark:bg-orange-900/30 border-orange-200 dark:border-orange-700/50 text-orange-700 dark:text-orange-400' },
    { id: 'applications', label: 'Applications', dotClass: 'bg-indigo-500', activeClass: 'bg-indigo-50 dark:bg-indigo-900/30 border-indigo-200 dark:border-indigo-700/50 text-indigo-700 dark:text-indigo-400' },
    { id: 'holidays', label: 'Holidays', dotClass: 'bg-rose-500', activeClass: 'bg-rose-50 dark:bg-rose-900/30 border-rose-200 dark:border-rose-700/50 text-rose-700 dark:text-rose-400' }
]
const activeFilters = ref(['schedule', 'applications', 'holidays'])
const toggleFilter = (id) => {
    const idx = activeFilters.value.indexOf(id)
    idx > -1 ? activeFilters.value.splice(idx, 1) : activeFilters.value.push(id)
}
const isFilterActive = (id) => activeFilters.value.includes(id)

// ── Static helpers ────────────────────────────────────
const weekHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
const formatSelectedDay = (date) => format(date, 'MMMM d, yyyy')
const isRestDayTitle = (title) => {
    if (!title) return false
    return title.toLowerCase().includes('rest')
}

// ── All events aggregated ─────────────────────────────
const allEvents = computed(() => {
    const list = []
    if (props.events) list.push(...props.events)
    if (props.eventSources) {
        props.eventSources.forEach(source => {
            if (Array.isArray(source)) list.push(...source)
            else if (source && Array.isArray(source.events)) list.push(...source.events)
        })
    }
    return list
})

// ── Events indexed by date ────────────────────────────
const eventsByDate = computed(() => {
    const groups = {}
    allEvents.value.forEach(event => {
        if (!event?.start) return
        const startStr = event.start.split(/[T ]/)[0]
        const endStr = event.end ? event.end.split(/[T ]/)[0] : startStr
        let curr = new Date(startStr)
        const end = new Date(endStr)
        let safety = 0
        while (curr <= end && safety < 100) {
            const key = format(curr, 'yyyy-MM-dd')
            if (!groups[key]) groups[key] = { schedule: null, applications: [], holiday: null, logs: [] }

            const isLog = typeof event.title === 'string' && (event.title.startsWith('Time In:') || event.title.startsWith('Time Out:'));

            if (event.extendedProps?.isApplication) {
                groups[key].applications.push(event)
            } else if (isLog) {
                groups[key].logs.push(event)
            } else if (event.h_flag === 1 || event.description) {
                groups[key].holiday = event
                groups[key].schedule = event
            } else {
                groups[key].schedule = event
            }
            curr.setDate(curr.getDate() + 1)
            safety++
        }
    })
    return groups
})

// ── Day/Week grid builders ────────────────────────────
const buildDay = (date) => {
    const dateStr = format(date, 'yyyy-MM-dd')
    return {
        dayNum: date.getDate(),
        date,
        dateStr,
        isCurrentMonth: date.getMonth() === currentDate.value.getMonth(),
        isToday: isSameDay(date, new Date()),
        isValid: props.dateValidator ? props.dateValidator({ startStr: dateStr }) : true,
        events: eventsByDate.value[dateStr] || { schedule: null, applications: [], holiday: null, logs: [] }
    }
}

const days = computed(() => {
    const start = startOfWeek(startOfMonth(currentDate.value))
    const end = endOfWeek(endOfMonth(currentDate.value))
    return eachDayOfInterval({ start, end }).map(buildDay)
})

const weekDays = computed(() => {
    const start = startOfWeek(currentDate.value)
    const end = endOfWeek(currentDate.value)
    return eachDayOfInterval({ start, end }).map(date => {
        const dateStr = format(date, 'yyyy-MM-dd')
        return {
            dayNum: date.getDate(),
            date,
            dateStr,
            isToday: isSameDay(date, new Date()),
            isValid: props.dateValidator ? props.dateValidator({ startStr: dateStr }) : true,
            events: eventsByDate.value[dateStr] || { schedule: null, applications: [], holiday: null, logs: [] }
        }
    })
})

// ── List view data ────────────────────────────────────
const filteredListEvents = computed(() => {
    const start = startOfMonth(currentDate.value)
    const end = endOfMonth(currentDate.value)
    return eachDayOfInterval({ start, end })
        .map(date => {
            const dateStr = format(date, 'yyyy-MM-dd')
            const ev = eventsByDate.value[dateStr]
            if (!ev) return null
            if (!ev.holiday && !ev.schedule && !ev.applications.length && !ev.logs.length) return null
            return {
                date, dateStr,
                dayNum: date.getDate(),
                dayName: format(date, 'EEEE'),
                monthName: format(date, 'MMM'),
                holiday: ev.holiday,
                schedule: ev.schedule,
                applications: ev.applications,
                logs: ev.logs
            }
        })
        .filter(Boolean)
})

// ── Monthly summary for header ────────────────────────
const monthlySummary = computed(() => {
    let pending = 0, approved = 0, declined = 0
    days.value.forEach(day => {
        day.events.applications.forEach(app => {
            const s = app.extendedProps?.status
            if (s == 1) approved++
            else if (s == 2) declined++
            else pending++
        })
    })
    return { pending, approved, declined }
})

// ── Title ─────────────────────────────────────────────
const currentTitle = computed(() => {
    const year = currentDate.value.getFullYear()
    const monthName = format(currentDate.value, 'MMMM')
    if (currentView.value === 'dayGridMonth' || currentView.value.startsWith('list')) {
        return `${monthName} ${year}`
    }
    if (currentView.value === 'timeGridWeek') {
        const start = startOfWeek(currentDate.value)
        const end = endOfWeek(currentDate.value)
        const sm = format(start, 'MMM'), em = format(end, 'MMM')
        return sm === em
            ? `${sm} ${start.getDate()} – ${end.getDate()}, ${year}`
            : `${sm} ${start.getDate()} – ${em} ${end.getDate()}, ${year}`
    }
    return `${monthName} ${year}`
})

// ── Selected day (mobile) ─────────────────────────────
const selectedDay = computed(() => days.value.find(d => d.dateStr === selectedDayDateStr.value) || null)

// ── Navigation ────────────────────────────────────────
const emitNavigationDates = () => {
    const start = startOfMonth(currentDate.value)
    const end = endOfMonth(currentDate.value)
    emit('dates-set', { start, end, startStr: format(start, 'yyyy-MM-dd'), endStr: format(end, 'yyyy-MM-dd') })
}

const handlePrev = () => {
    if (currentView.value === 'dayGridMonth' || currentView.value.startsWith('list')) {
        currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() - 1, 1)
    } else {
        const d = new Date(currentDate.value)
        d.setDate(d.getDate() - 7)
        currentDate.value = d
    }
    emitNavigationDates()
    emit('prev')
}
const handleNext = () => {
    if (currentView.value === 'dayGridMonth' || currentView.value.startsWith('list')) {
        currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() + 1, 1)
    } else {
        const d = new Date(currentDate.value)
        d.setDate(d.getDate() + 7)
        currentDate.value = d
    }
    emitNavigationDates()
    emit('next')
}
const handleToday = () => {
    currentDate.value = new Date()
    selectedDayDateStr.value = format(new Date(), 'yyyy-MM-dd')
    emitNavigationDates()
    emit('today')
}
const changeView = (viewType) => {
    currentView.value = viewType
    emit('view-change', viewType)
    emitNavigationDates()
}

// ── Click handlers ────────────────────────────────────
const handleDayClick = (day) => {
    if (!day.isValid) return
    selectedDayDateStr.value = day.dateStr
    const endExclusive = new Date(day.date)
    endExclusive.setDate(endExclusive.getDate() + 1)
    emit('date-select', {
        start: day.date, end: endExclusive,
        startStr: day.dateStr, endStr: format(endExclusive, 'yyyy-MM-dd'),
        view: { type: currentView.value }
    })
}
const handleAppClick = (app) => {
    emit('event-click', {
        event: {
            id: app.id, title: app.title, start: app.start, end: app.end,
            extendedProps: {
                id: app.extendedProps?.id || app.id,
                type: app.extendedProps?.type || 'cs',
                isApplication: true,
                icon: app.extendedProps?.icon || ''
            }
        }
    })
}

const handleAppRightClick = (app, jsEvent) => {
    if (jsEvent) jsEvent.preventDefault();
    emit('event-contextmenu', {
        event: {
            id: app.id, title: app.title, start: app.start, end: app.end,
            extendedProps: {
                id: app.extendedProps?.id || app.id,
                type: app.extendedProps?.type || 'cs',
                status: app.extendedProps?.status,
                isApplication: true,
                icon: app.extendedProps?.icon || ''
            }
        },
        jsEvent
    })
}
const openAddRequestForSelectedDay = () => { if (selectedDay.value) handleDayClick(selectedDay.value) }

const getAppTypeIcon = (type) => {
    switch (type) {
        case 'cs': return 'mdi-swap-horizontal text-indigo-500'
        case 'aa': return 'mdi-alert-circle-outline text-amber-500'
        case 'ot': return 'mdi-clock-fast text-orange-500'
        case 'obt': return 'mdi-airplane text-sky-500'
        case 'leave': return 'mdi-calendar-remove text-emerald-500'
        default: return 'mdi-file-document-outline text-slate-500'
    }
}

const getStatusIcon = (status) => {
    switch (status) {
        case 1: return 'mdi-check-circle text-emerald-500'
        case 2: return 'mdi-close-circle text-rose-500'
        default: return 'mdi-clock-outline text-amber-500'
    }
}

// ── Status helpers ────────────────────────────────────
const getStatusLabel = (status) => status == 1 ? 'Approved' : status == 2 ? 'Declined' : 'Pending'

const getApplicationCellClass = (status) => {
    switch (status) {
        case 1: return 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 border-l-emerald-400'
        case 2: return 'bg-rose-50 dark:bg-rose-900/20 text-rose-700 dark:text-rose-400 border-l-rose-400'
        default: return 'bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 border-l-amber-400'
    }
}
const getApplicationListClass = (status) => {
    switch (status) {
        case 1: return 'bg-emerald-50 dark:bg-emerald-900/20 border-emerald-100 dark:border-emerald-800/50 border-l-emerald-500 text-emerald-800 dark:text-emerald-300'
        case 2: return 'bg-rose-50 dark:bg-rose-900/20 border-rose-100 dark:border-rose-800/50 border-l-rose-500 text-rose-800 dark:text-rose-300'
        default: return 'bg-amber-50 dark:bg-amber-900/20 border-amber-100 dark:border-amber-800/50 border-l-amber-500 text-amber-800 dark:text-amber-300'
    }
}
const getApplicationClass = getApplicationCellClass // backward compat alias
const getStatusBadgeClass = (status) => {
    switch (status) {
        case 1: return 'bg-emerald-500'
        case 2: return 'bg-rose-500'
        default: return 'bg-amber-500'
    }
}
const getStatusDotClass = (status) => {
    switch (status) {
        case 1: return 'bg-emerald-500'
        case 2: return 'bg-rose-500'
        default: return 'bg-amber-500'
    }
}

// ── Watchers ──────────────────────────────────────────
watch(() => props.initialView, (val) => { currentView.value = val })

// ── Exposed API (FullCalendar compatibility) ──────────
defineExpose({
    getApi: () => null, refetch: () => { }, addEvent: () => { }, removeEvent: () => { }, updateEvent: () => { },
    gotoDate: (date) => {
        currentDate.value = new Date(date)
        selectedDayDateStr.value = format(new Date(date), 'yyyy-MM-dd')
        emitNavigationDates()
    },
    changeView: (viewType) => { currentView.value = viewType },
    prev: handlePrev, next: handleNext, today: handleToday
})

onMounted(() => { emitNavigationDates() })
</script>

<style scoped>
.scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(99, 102, 241, 0.2) transparent;
}

.scrollbar::-webkit-scrollbar {
    width: 4px;
}

.scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.scrollbar::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.2);
    border-radius: 10px;
}

.scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(99, 102, 241, 0.4);
}

.scrollbar-none {
    scrollbar-width: none;
}

.scrollbar-none::-webkit-scrollbar {
    display: none;
}
</style>
