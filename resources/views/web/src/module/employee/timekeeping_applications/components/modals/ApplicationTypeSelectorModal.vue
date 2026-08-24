<template>
    <Modal :show="show" @update:show="handleCancel" dialog-class="max-w-2xl">
        <div class="flex flex-col bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl" style="max-height: 90vh;">

            <!-- ── Sleek Dark Header ────────────────── -->
            <div class="relative shrink-0 px-6 pt-5 pb-4 bg-slate-900 text-white border-b border-slate-800">
                <div class="relative flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div
                            class="w-10 h-10 rounded-xl border flex items-center justify-center shrink-0"
                            :class="isManager ? 'bg-red-500/20 border-red-500/30 text-red-400' : 'bg-teal-500/20 border-teal-500/30 text-teal-400'"
                        >
                            <i class="mdi mdi-file-document-edit text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-white tracking-tight truncate">
                                {{ step === 1 ? (isManager ? 'File Application on Behalf' : 'File Application') : selectedOption?.label }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-0.5 flex items-center gap-1.5 font-medium truncate">
                                <i :class="['mdi mdi-calendar-check text-sm leading-none', isManager ? 'text-red-400' : 'text-teal-400']"></i>
                                <span v-if="currentEmployee" class="truncate font-semibold text-slate-300 mr-1">
                                    {{ currentEmployee.fullname || currentEmployee.name }} ({{ currentEmployee.empid }}):
                                </span>
                                <span>Selected Date:</span>
                                <strong :class="isManager ? 'text-red-300 font-semibold' : 'text-teal-300 font-semibold'">{{ formattedDate || 'Select in next step' }}</strong>
                            </p>
                        </div>
                    </div>
                    <button @click="handleCancel"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-all shrink-0 cursor-pointer">
                        <i class="mdi mdi-close text-lg leading-none"></i>
                    </button>
                </div>

                <!-- 2-Step Progress Indicator -->
                <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-800/80">
                    <div v-for="s in 2" :key="s" class="flex items-center gap-2" :class="s === 1 ? '' : 'flex-1'">
                        <div class="flex items-center justify-center w-6 h-6 rounded-full text-[10px] font-black shrink-0 transition-all"
                            :class="step >= s
                                ? (isManager ? 'bg-red-500 text-white shadow-sm shadow-red-500/30' : 'bg-teal-500 text-white shadow-sm shadow-teal-500/30')
                                : 'bg-slate-800 text-slate-400'">
                            <i v-if="step > s" class="mdi mdi-check text-xs leading-none"></i>
                            <span v-else>{{ s }}</span>
                        </div>
                        <span class="text-[11px] font-bold uppercase tracking-wider shrink-0"
                            :class="step >= s ? (isManager ? 'text-red-300' : 'text-teal-300') : 'text-slate-500'">
                            {{ s === 1 ? (isManager ? 'Select Member & Type' : 'Select Type') : 'Fill Details' }}
                        </span>
                        <div v-if="s === 1" class="flex-1 h-0.5 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full transition-all duration-300"
                                :class="[isManager ? 'bg-red-500' : 'bg-teal-500', step > 1 ? 'w-full' : 'w-0']"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Scrollable Body ─────────────────────── -->
            <div class="flex-1 overflow-y-auto min-h-0 scrollbar px-6 py-5 bg-white dark:bg-slate-900">
                <!-- Manager Mode: Team Member Selector Banner -->
                <div v-if="isManager" class="mb-4">
                    <div v-if="!currentEmployee" class="p-4 rounded-2xl border border-red-200 dark:border-red-950/80 bg-red-50/40 dark:bg-red-950/20 space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-wider text-red-700 dark:text-red-400 flex items-center gap-1.5">
                            <i class="mdi mdi-account-search text-base"></i> Select Team Member
                        </label>
                        <c-select
                            v-model="selectedEmpId"
                            :options="employeeSelectOptions"
                            placeholder="Search and select team member..."
                            searchable
                            class="w-full text-xs"
                            @change="onEmployeeSelectChange"
                            @update:model-value="onEmployeeSelectChange"
                        />
                    </div>
                    <div v-else class="flex items-center justify-between p-3 rounded-xl border border-red-200/80 dark:border-red-900/50 bg-red-50/60 dark:bg-red-950/20">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-full bg-red-600 text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">
                                {{ (currentEmployee.fullname || currentEmployee.name || 'E').slice(0, 2).toUpperCase() }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ currentEmployee.fullname || currentEmployee.name }}</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate">{{ currentEmployee.empid || currentEmployee.id }} · {{ currentEmployee.position || currentEmployee.unit || 'Team Member' }}</p>
                            </div>
                        </div>
                        <button type="button" @click="handleClearEmployee"
                            class="text-[11px] font-bold text-red-600 dark:text-red-400 hover:underline flex items-center gap-1 shrink-0 cursor-pointer">
                            <i class="mdi mdi-account-switch text-xs"></i> Change Member
                        </button>
                    </div>
                </div>

                <Transition name="step-fade" mode="out-in">

                    <!-- STEP 1: Select Type / Choose Leave Type -->
                    <div v-if="step === 1" key="step1">
                        <!-- 1A: Choose Application Type -->
                        <div v-if="!selectedType || selectedType !== 'leave'">
                            <h4 class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-3">
                                Choose Application Type
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <button v-for="option in typeOptions" :key="option.type" type="button"
                                    @click="selectType(option.type)"
                                    class="relative text-left p-4 rounded-xl border transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md active:scale-[0.98] cursor-pointer"
                                    :class="[
                                        COLOR_STYLES[option.color].bg,
                                        'border-slate-200 dark:border-slate-800',
                                        isManager
                                            ? (!currentEmployee ? 'hover:border-red-400 dark:hover:border-red-500' : 'hover:border-red-500 dark:hover:border-red-500 hover:ring-2 hover:ring-red-500/20')
                                            : 'hover:border-teal-500 dark:hover:border-teal-500 hover:ring-2 hover:ring-teal-500/20'
                                    ]">
                                    <span v-if="filedTypes.includes(option.type)"
                                        class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-full bg-slate-800/90 text-teal-300 text-[8px] font-bold uppercase tracking-wide">
                                        Filed
                                    </span>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-110 shadow-2xs"
                                            :class="COLOR_STYLES[option.color].iconBg">
                                            <i class="text-xl leading-none" :class="[option.icon, COLOR_STYLES[option.color].iconText]"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ option.label }}</p>
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug mt-0.5 line-clamp-1">{{ option.description }}</p>
                                        </div>
                                        <i class="mdi mdi-chevron-right text-slate-400 text-lg shrink-0"></i>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <!-- 1B: Choose Leave Type (Before entering Step 2 details form) -->
                        <div v-else class="space-y-3">
                            <div class="flex items-center justify-between">
                                <h4 class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 flex items-center gap-1.5">
                                    <i :class="['mdi mdi-calendar-multiselect text-sm', isManager ? 'text-red-500' : 'text-teal-500']"></i>
                                    Choose Leave Type
                                </h4>
                                <button type="button" @click="selectedType = null"
                                    :class="['text-xs font-semibold hover:underline flex items-center gap-1 cursor-pointer', isManager ? 'text-red-600 dark:text-red-400' : 'text-teal-600 dark:text-teal-400']">
                                    <i class="mdi mdi-arrow-left text-xs"></i> Back
                                </button>
                            </div>

                            <div
                                class="rounded-2xl border overflow-hidden shadow-2xs bg-white dark:bg-slate-900"
                                :class="isManager ? 'border-red-100 dark:border-red-900/40' : 'border-teal-100 dark:border-teal-900/40'"
                            >
                                <div v-if="isLoadingLeaveCredits" class="p-4 space-y-2">
                                    <div v-for="n in 3" :key="n" class="h-12 rounded-xl bg-slate-100 dark:bg-slate-800/60 animate-pulse"></div>
                                </div>
                                <div v-else class="divide-y divide-slate-100 dark:divide-slate-800 max-h-64 overflow-y-auto">
                                    <button v-for="credit in leaveCredits" :key="credit.idleave" type="button" @click="selectLeaveCredit(credit)"
                                        class="w-full flex items-center justify-between gap-3 px-4 py-3.5 transition-all text-left group cursor-pointer"
                                        :class="isManager ? 'hover:bg-red-50/60 dark:hover:bg-red-950/20' : 'hover:bg-teal-50/60 dark:hover:bg-teal-950/20'"
                                    >
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-800 dark:text-slate-100 transition-colors truncate"
                                                :class="isManager ? 'group-hover:text-red-600 dark:group-hover:text-red-400' : 'group-hover:text-teal-600 dark:group-hover:text-teal-400'"
                                            >{{ credit.leavetype }}</p>
                                            <p class="text-[10.5px] text-slate-400">Pending: {{ credit.pending }} · Used: {{ credit.used }}</p>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="text-xs font-semibold text-slate-400">Balance:</span>
                                            <span class="text-sm font-black px-2.5 py-0.5 rounded-full"
                                                :class="credit.balance > 0
                                                    ? (isManager ? 'bg-red-50 dark:bg-red-950/60 text-red-600 dark:text-red-400 border border-red-200/60 dark:border-red-800/40' : 'bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200/60 dark:border-teal-800/40')
                                                    : 'bg-slate-100 dark:bg-slate-800 text-slate-400'">
                                                {{ credit.balance }}
                                            </span>
                                        </div>
                                    </button>

                                    <button type="button" @click="selectLeaveCredit({ idleave: 3, leavetype: 'Leave Without Pay', balance: 999 })"
                                        class="w-full flex items-center gap-2 px-4 py-3.5 hover:bg-amber-50/60 dark:hover:bg-amber-950/20 transition-all text-left text-amber-700 dark:text-amber-400 group cursor-pointer">
                                        <i class="mdi mdi-hand-pointing-right text-base"></i>
                                        <span class="text-xs font-bold">Apply Leave Without Pay (LWOP)</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Details & Filing Form -->
                    <div v-else key="step2" class="space-y-4">
                        <!-- Chosen type recap chip -->
                        <div class="flex items-center justify-between p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0" :class="COLOR_STYLES[selectedOption?.color || 'blue']?.iconBg">
                                    <i class="text-base leading-none" :class="[selectedOption?.icon, COLOR_STYLES[selectedOption?.color || 'blue']?.iconText]"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ selectedOption?.label }}</p>
                                    <p class="text-[10px] text-slate-400">Complete application details</p>
                                </div>
                            </div>
                            <button type="button" @click="step = 1"
                                :class="['text-[11px] font-semibold hover:underline flex items-center gap-1 shrink-0 cursor-pointer', isManager ? 'text-red-600 dark:text-red-400' : 'text-teal-600 dark:text-teal-400']">
                                <i class="mdi mdi-pencil-outline text-xs"></i> Change Type
                            </button>
                        </div>

                        <!-- 1. Date Range Section -->
                        <div class="p-3.5 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-800 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 flex items-center gap-1.5">
                                    <i :class="['mdi mdi-calendar-range text-sm', isManager ? 'text-red-500' : 'text-teal-500']"></i>
                                    Application Date Range
                                </label>
                                <span
                                    class="text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full border"
                                    :class="isManager ? 'text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950/60 border-red-200/60 dark:border-red-800/40' : 'text-teal-600 dark:text-teal-400 bg-teal-50 dark:bg-teal-950/60 border-teal-200/60 dark:border-teal-800/40'"
                                >
                                    <i class="mdi mdi-calendar-clock"></i> {{ totalDays }} {{ totalDays === 1 ? 'Day' : 'Days' }} Selected
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-3 pt-1">
                                <div class="relative">
                                    <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-1 flex items-center gap-1">
                                        <i :class="['mdi mdi-calendar-start', isManager ? 'text-red-500' : 'text-teal-500']"></i> From Date
                                    </span>
                                    <v-date-picker v-model:value="startDate" format="YYYY-MM-DD" valueType="format"
                                        placeholder="Start date"
                                        :inputClass="['w-full px-3 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 transition-all', isManager ? 'focus:border-red-500 focus:ring-2 focus:ring-red-500/20' : 'focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20']" />
                                </div>
                                <div class="relative">
                                    <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-1 flex items-center gap-1">
                                        <i :class="['mdi mdi-calendar-end', isManager ? 'text-red-500' : 'text-teal-500']"></i> To Date
                                    </span>
                                    <v-date-picker v-model:value="endDate" format="YYYY-MM-DD" valueType="format"
                                        placeholder="End date"
                                        :inputClass="['w-full px-3 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 transition-all', isManager ? 'focus:border-red-500 focus:ring-2 focus:ring-red-500/20' : 'focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20']" />
                                </div>
                            </div>
                            <p v-if="totalDays > 1" class="text-[10px] font-semibold pt-1 flex items-center gap-1"
                                :class="isManager ? 'text-red-600 dark:text-red-400' : 'text-teal-600 dark:text-teal-400'">
                                <i class="mdi mdi-information-outline text-sm"></i>
                                This application will cover all <strong>{{ totalDays }} days</strong> ({{ startDate }} → {{ endDate }}).
                            </p>
                        </div>

                        <!-- 2. Application-Specific Fields -->
                        
                        <!-- Change Shift (cs) -->
                        <div v-if="selectedType === 'cs'"
                            class="rounded-2xl border overflow-hidden"
                            :class="isManager ? 'border-red-100 dark:border-red-900/40 bg-gradient-to-b from-red-50/70 to-white dark:from-red-950/20 dark:to-slate-900/40' : 'border-teal-100 dark:border-teal-900/40 bg-gradient-to-b from-teal-50/70 to-white dark:from-teal-950/20 dark:to-slate-900/40'">

                            <!-- Section Header -->
                            <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b"
                                :class="isManager ? 'border-red-100/80 dark:border-red-900/30' : 'border-teal-100/80 dark:border-teal-900/30'">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-xl border flex items-center justify-center shrink-0 shadow-2xs"
                                        :class="isManager ? 'bg-red-500/10 border-red-500/20 text-red-600 dark:text-red-400' : 'bg-teal-500/10 border-teal-500/20 text-teal-600 dark:text-teal-400'">
                                        <i class="mdi mdi-swap-horizontal text-lg"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-black text-slate-800 dark:text-slate-100 uppercase tracking-wide">Shift Change Setup</p>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">Set the new shift for each day in range</p>
                                    </div>
                                </div>
                                <button type="button" @click="generateSchedule" :disabled="!startDate || isGenerating"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 disabled:opacity-50 disabled:cursor-not-allowed text-white text-[11px] font-bold rounded-xl shadow-sm transition-all active:scale-95 shrink-0 cursor-pointer"
                                    :class="isManager ? 'bg-red-600 hover:bg-red-700 shadow-red-600/20' : 'bg-teal-600 hover:bg-teal-700 shadow-teal-600/20'">
                                    <i class="mdi text-sm leading-none" :class="isGenerating ? 'mdi-loading mdi-spin' : 'mdi-calendar-sync-outline'"></i>
                                    <span>{{ isGenerating ? 'Generating...' : 'Generate Schedule' }}</span>
                                </button>
                            </div>

                            <div class="p-4">
                                <!-- Empty State -->
                                <div v-if="!showGeneratedTable"
                                    class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed bg-white/60 dark:bg-slate-900/30"
                                    :class="isManager ? 'border-red-200 dark:border-red-900/50' : 'border-teal-200 dark:border-teal-900/50'">
                                    <div class="w-11 h-11 rounded-full flex items-center justify-center mb-2"
                                        :class="isManager ? 'bg-red-50 dark:bg-red-950/50 text-red-500' : 'bg-teal-50 dark:bg-teal-950/50 text-teal-500'">
                                        <i class="mdi mdi-calendar-search text-xl"></i>
                                    </div>
                                    <p class="text-xs font-bold text-slate-600 dark:text-slate-300">No shift comparison yet</p>
                                    <p class="text-[10.5px] text-slate-400 mt-0.5 max-w-[240px]">
                                        Pick a date range above, then tap <strong>Generate Schedule</strong> to preview current vs. new shifts.
                                    </p>
                                </div>

                                <!-- Loading Skeleton -->
                                <div v-else-if="isGenerating" class="space-y-2">
                                    <div v-for="n in 3" :key="n" class="h-14 rounded-xl bg-slate-100 dark:bg-slate-800/60 animate-pulse"></div>
                                </div>

                                <!-- Generated Result -->
                                <div v-else class="space-y-3">
                                    <!-- Bulk Apply Bar -->
                                    <div class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-800">
                                        <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0"
                                            :class="isManager ? 'bg-red-50 dark:bg-red-950/50 text-red-500' : 'bg-indigo-50 dark:bg-indigo-950/50 text-indigo-500'">
                                            <i class="mdi mdi-lightning-bolt-outline text-sm"></i>
                                        </div>
                                        <span class="text-[10.5px] font-bold text-slate-500 dark:text-slate-400 shrink-0 hidden sm:inline">Apply to all:</span>
                                        <c-select :model-value="newShift" @update:model-value="handleMasterShiftChange"
                                            :options="shiftOptions" placeholder="Choose a shift for every day" searchable class="flex-1 text-xs" />
                                    </div>

                                    <!-- Progress -->
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex-1 h-1.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                            <div class="h-full transition-all duration-300"
                                                :class="isManager ? 'bg-red-500' : 'bg-teal-500'"
                                                :style="{ width: configuredPercent + '%' }"></div>
                                        </div>
                                        <span class="text-[10px] font-bold text-slate-400 shrink-0">{{ configuredCount }}/{{ generatedEvents.length }} set</span>
                                    </div>

                                    <!-- Day Cards -->
                                    <div class="space-y-2 max-h-60 overflow-y-auto pr-0.5 scrollbar">
                                        <div v-for="(ev, idx) in generatedEvents" :key="idx"
                                            class="flex items-center gap-3 p-2.5 rounded-xl border transition-all"
                                            :class="ev.newshift
                                                ? (isManager ? 'border-red-200 dark:border-red-800/60 bg-red-50/40 dark:bg-red-950/20' : 'border-teal-200 dark:border-teal-800/60 bg-teal-50/40 dark:bg-teal-950/20')
                                                : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40'">

                                            <!-- Date Badge -->
                                            <div class="flex flex-col items-center justify-center w-11 h-11 rounded-lg shrink-0 transition-colors shadow-2xs"
                                                :class="ev.newshift
                                                    ? (isManager ? 'bg-red-600 text-white' : 'bg-teal-600 text-white')
                                                    : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400'">
                                                <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
                                                <span class="text-sm font-black leading-tight">{{ ev.start?.slice(-2) }}</span>
                                            </div>

                                            <!-- Current -> New -->
                                            <div class="flex-1 min-w-0 flex items-center gap-2">
                                                <div class="min-w-0 flex-1">
                                                    <p class="text-[8px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wide">Current</p>
                                                    <p class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 truncate">{{ ev.title }}</p>
                                                </div>
                                                <i class="mdi mdi-arrow-right text-slate-300 dark:text-slate-600 shrink-0"></i>
                                                <div class="min-w-0 flex-1">
                                                    <p class="text-[8px] font-extrabold uppercase tracking-wide"
                                                        :class="isManager ? 'text-red-500 dark:text-red-400' : 'text-teal-500 dark:text-teal-400'">New</p>
                                                    <c-select v-if="!ev.newshift" v-model="ev.newshift" :options="shiftOptions" placeholder="Select" searchable class="w-full text-xs" />
                                                    <p v-else class="text-[11px] font-bold truncate"
                                                        :class="isManager ? 'text-red-700 dark:text-red-300' : 'text-teal-700 dark:text-teal-300'">
                                                        {{ getShiftLabel(ev.newshift) }}
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Clear button -->
                                            <button v-if="ev.newshift" type="button" @click="ev.newshift = null"
                                                class="text-slate-300 hover:text-rose-500 p-1 rounded-lg transition-colors shrink-0 cursor-pointer" title="Clear selection">
                                                <i class="mdi mdi-close-circle text-base leading-none"></i>
                                            </button>
                                            <div v-else class="w-3 h-3 rounded-full border-2 border-dashed border-slate-300 dark:border-slate-600 shrink-0" title="Pending"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Missed Logs (aa) -->
                        <div v-else-if="selectedType === 'aa'"
                            class="rounded-2xl border overflow-hidden"
                            :class="isManager ? 'border-red-100 dark:border-red-900/40 bg-gradient-to-b from-red-50/70 to-white dark:from-red-950/20 dark:to-slate-900/40' : 'border-teal-100 dark:border-teal-900/40 bg-gradient-to-b from-teal-50/70 to-white dark:from-teal-950/20 dark:to-slate-900/40'">
                            <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b"
                                :class="isManager ? 'border-red-100/80 dark:border-red-900/30' : 'border-teal-100/80 dark:border-teal-900/30'">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-xl border flex items-center justify-center shrink-0 shadow-2xs"
                                        :class="isManager ? 'bg-red-500/10 border-red-500/20 text-red-600 dark:text-red-400' : 'bg-teal-500/10 border-teal-500/20 text-teal-600 dark:text-teal-400'">
                                        <i class="mdi mdi-clock-alert-outline text-lg"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-black text-slate-800 dark:text-slate-100 uppercase tracking-wide">Time Log Correction</p>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">Set the actual time in / out for each day</p>
                                    </div>
                                </div>
                                <button type="button" @click="generateAaSchedule" :disabled="!startDate || isGeneratingAa"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 disabled:opacity-50 disabled:cursor-not-allowed text-white text-[11px] font-bold rounded-xl shadow-sm transition-all active:scale-95 shrink-0 cursor-pointer"
                                    :class="isManager ? 'bg-red-600 hover:bg-red-700 shadow-red-600/20' : 'bg-teal-600 hover:bg-teal-700 shadow-teal-600/20'">
                                    <i class="mdi text-sm leading-none" :class="isGeneratingAa ? 'mdi-loading mdi-spin' : 'mdi-calendar-sync-outline'"></i>
                                    <span>{{ isGeneratingAa ? 'Generating...' : 'Generate Schedule' }}</span>
                                </button>
                            </div>

                            <div class="p-4">
                                <div v-if="!showAaTable"
                                    class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed bg-white/60 dark:bg-slate-900/30"
                                    :class="isManager ? 'border-red-200 dark:border-red-900/50' : 'border-teal-200 dark:border-teal-900/50'">
                                    <div class="w-11 h-11 rounded-full flex items-center justify-center mb-2"
                                        :class="isManager ? 'bg-red-50 dark:bg-red-950/50 text-red-500' : 'bg-teal-50 dark:bg-teal-950/50 text-teal-500'">
                                        <i class="mdi mdi-calendar-search text-xl"></i>
                                    </div>
                                    <p class="text-xs font-bold text-slate-600 dark:text-slate-300">No time logs yet</p>
                                    <p class="text-[10.5px] text-slate-400 mt-0.5 max-w-[240px]">
                                        Pick a date range above, then tap <strong>Generate Schedule</strong> to set the actual time in/out per day.
                                    </p>
                                </div>

                                <div v-else-if="isGeneratingAa" class="space-y-2">
                                    <div v-for="n in 3" :key="n" class="h-14 rounded-xl bg-slate-100 dark:bg-slate-800/60 animate-pulse"></div>
                                </div>

                                <div v-else class="space-y-2 max-h-64 overflow-y-auto pr-0.5 scrollbar">
                                    <div v-for="(ev, idx) in aaEvents" :key="idx"
                                        class="flex items-center gap-3 p-2.5 rounded-xl border transition-all"
                                        :class="(ev.timein && ev.timeout)
                                            ? (isManager ? 'border-red-200 dark:border-red-800/60 bg-red-50/40 dark:bg-red-950/20' : 'border-teal-200 dark:border-teal-800/60 bg-teal-50/40 dark:bg-teal-950/20')
                                            : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40'">
                                        <div class="flex flex-col items-center justify-center w-11 h-11 rounded-lg shrink-0 transition-colors shadow-2xs"
                                            :class="(ev.timein && ev.timeout) ? (isManager ? 'bg-red-600 text-white' : 'bg-teal-600 text-white') : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400'">
                                            <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
                                            <span class="text-sm font-black leading-tight">{{ ev.start?.slice(-2) }}</span>
                                        </div>
                                        <div class="flex-1 min-w-0 grid grid-cols-3 gap-2 items-end">
                                            <div class="min-w-0">
                                                <p class="text-[8px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wide mb-0.5">Time In</p>
                                                <input v-model="ev.timein" type="time"
                                                    :class="['w-full px-2 py-1.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-[11px] font-semibold text-slate-800 dark:text-slate-100 focus:outline-none', isManager ? 'focus:border-red-500' : 'focus:border-teal-500']" />
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[8px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wide mb-0.5">Time Out</p>
                                                <input v-model="ev.timeout" type="time"
                                                    :class="['w-full px-2 py-1.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-[11px] font-semibold text-slate-800 dark:text-slate-100 focus:outline-none', isManager ? 'focus:border-red-500' : 'focus:border-teal-500']" />
                                            </div>
                                            <div class="min-w-0 text-right">
                                                <p class="text-[8px] font-extrabold uppercase tracking-wide mb-0.5"
                                                    :class="isManager ? 'text-red-500 dark:text-red-400' : 'text-teal-500 dark:text-teal-400'">Hours</p>
                                                <p class="text-xs font-black font-mono"
                                                    :class="isManager ? 'text-red-700 dark:text-red-300' : 'text-teal-700 dark:text-teal-300'">{{ aaHours(ev) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Overtime (ot) -->
                        <div v-else-if="selectedType === 'ot'"
                            class="rounded-2xl border overflow-hidden"
                            :class="isManager ? 'border-red-100 dark:border-red-900/40 bg-gradient-to-b from-red-50/70 to-white dark:from-red-950/20 dark:to-slate-900/40' : 'border-teal-100 dark:border-teal-900/40 bg-gradient-to-b from-teal-50/70 to-white dark:from-teal-950/20 dark:to-slate-900/40'">
                            <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b"
                                :class="isManager ? 'border-red-100/80 dark:border-red-900/30' : 'border-teal-100/80 dark:border-teal-900/30'">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-xl border flex items-center justify-center shrink-0 shadow-2xs"
                                        :class="isManager ? 'bg-red-500/10 border-red-500/20 text-red-600 dark:text-red-400' : 'bg-teal-500/10 border-teal-500/20 text-teal-600 dark:text-teal-400'">
                                        <i class="mdi mdi-account-clock-outline text-lg"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-black text-slate-800 dark:text-slate-100 uppercase tracking-wide">Overtime Summary</p>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">Pulled from shift & time logs</p>
                                    </div>
                                </div>
                                <button type="button" @click="generateOtSchedule" :disabled="!startDate || isGeneratingOt"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 disabled:opacity-50 disabled:cursor-not-allowed text-white text-[11px] font-bold rounded-xl shadow-sm transition-all active:scale-95 shrink-0 cursor-pointer"
                                    :class="isManager ? 'bg-red-600 hover:bg-red-700 shadow-red-600/20' : 'bg-teal-600 hover:bg-teal-700 shadow-teal-600/20'">
                                    <i class="mdi text-sm leading-none" :class="isGeneratingOt ? 'mdi-loading mdi-spin' : 'mdi-calendar-sync-outline'"></i>
                                    <span>{{ isGeneratingOt ? 'Generating...' : 'Generate Schedule' }}</span>
                                </button>
                            </div>

                            <div class="p-4">
                                <div v-if="!showOtSummary || otError"
                                    class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed"
                                    :class="otError ? 'border-rose-200 dark:border-rose-900/50 bg-rose-50/60 dark:bg-rose-950/20' : (isManager ? 'border-red-200 dark:border-red-900/50 bg-white/60 dark:bg-slate-900/30' : 'border-teal-200 dark:border-teal-900/50 bg-white/60 dark:bg-slate-900/30')">
                                    <div class="w-11 h-11 rounded-full flex items-center justify-center mb-2"
                                        :class="otError ? 'bg-rose-100 dark:bg-rose-950/50 text-rose-500' : (isManager ? 'bg-red-50 dark:bg-red-950/50 text-red-500' : 'bg-teal-50 dark:bg-teal-950/50 text-teal-500')">
                                        <i class="mdi text-xl" :class="otError ? 'mdi-alert-circle-outline' : 'mdi-calendar-search'"></i>
                                    </div>
                                    <p class="text-xs font-bold" :class="otError ? 'text-rose-600 dark:text-rose-400' : 'text-slate-600 dark:text-slate-300'">
                                        {{ otError || 'No overtime summary yet' }}
                                    </p>
                                    <p v-if="!otError" class="text-[10.5px] text-slate-400 mt-0.5 max-w-[240px]">
                                        Pick a date (max +1 day range), then tap <strong>Generate Schedule</strong> to pull shift and time logs.
                                    </p>
                                </div>

                                <div v-else-if="isGeneratingOt" class="h-20 rounded-xl bg-slate-100 dark:bg-slate-800/60 animate-pulse"></div>

                                <div v-else-if="otEvent" class="grid grid-cols-3 gap-2.5">
                                    <div class="p-2.5 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-800 shadow-2xs">
                                        <p class="text-[8px] font-extrabold uppercase text-slate-400 tracking-wide mb-0.5">Shift</p>
                                        <p class="text-xs font-bold text-slate-700 dark:text-slate-200 truncate">{{ otEvent.title }}</p>
                                    </div>
                                    <div class="p-2.5 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-800 shadow-2xs">
                                        <p class="text-[8px] font-extrabold uppercase text-slate-400 tracking-wide mb-0.5">Reference Time</p>
                                        <p class="text-xs font-bold text-slate-700 dark:text-slate-200 font-mono">{{ formatTimeDisplay(otEvent.stime) }} – {{ formatTimeDisplay(otEvent.etime) }}</p>
                                    </div>
                                    <div class="p-2.5 rounded-xl border shadow-2xs"
                                        :class="otPlanHours < 1
                                            ? 'bg-rose-50/60 dark:bg-rose-950/30 border-rose-200/70 dark:border-rose-800/50'
                                            : (isManager ? 'bg-red-50/60 dark:bg-red-950/30 border-red-200/70 dark:border-red-800/50' : 'bg-teal-50/60 dark:bg-teal-950/30 border-teal-200/70 dark:border-teal-800/50')">
                                        <p class="text-[8px] font-extrabold uppercase tracking-wide mb-0.5" :class="otPlanHours < 1 ? 'text-rose-500' : (isManager ? 'text-red-500' : 'text-teal-500')">Est. OT Hours</p>
                                        <p class="text-xs font-black font-mono" :class="otPlanHours < 1 ? 'text-rose-700 dark:text-rose-300' : (isManager ? 'text-red-700 dark:text-red-300' : 'text-teal-700 dark:text-teal-300')">{{ otPlanHours }}h</p>
                                    </div>

                                    <div v-if="otPlanHours < 1" class="col-span-3 flex items-start gap-1.5 p-2.5 rounded-xl bg-rose-50/70 dark:bg-rose-950/20 border border-rose-200/70 dark:border-rose-800/40">
                                        <i class="mdi mdi-alert-circle-outline text-rose-500 text-sm shrink-0 mt-px"></i>
                                        <p class="text-[10.5px] font-semibold text-rose-600 dark:text-rose-400">
                                            Overtime must be at least 1 hour beyond regular shift hours.
                                        </p>
                                    </div>
                                    <p v-else class="col-span-3 text-[10px] text-slate-400 flex items-center gap-1">
                                        <i class="mdi mdi-information-outline"></i>
                                        Final overtime hours are recomputed from actual time logs upon submission.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Official Business Trip (obt) -->
                        <div v-else-if="selectedType === 'obt'" class="space-y-3">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">Trip Type</label>
                                <c-select v-model="obtTripType" :options="obtTripTypeOptions" placeholder="Select trip type" searchable class="w-full" />
                            </div>

                            <div class="rounded-2xl border overflow-hidden"
                                :class="isManager ? 'border-red-100 dark:border-red-900/40 bg-gradient-to-b from-red-50/70 to-white dark:from-red-950/20 dark:to-slate-900/40' : 'border-teal-100 dark:border-teal-900/40 bg-gradient-to-b from-teal-50/70 to-white dark:from-teal-950/20 dark:to-slate-900/40'">
                                <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b"
                                    :class="isManager ? 'border-red-100/80 dark:border-red-900/30' : 'border-teal-100/80 dark:border-teal-900/30'">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-9 h-9 rounded-xl border flex items-center justify-center shrink-0 shadow-2xs"
                                            :class="isManager ? 'bg-red-500/10 border-red-500/20 text-red-600 dark:text-red-400' : 'bg-teal-500/10 border-teal-500/20 text-teal-600 dark:text-teal-400'">
                                            <i class="mdi mdi-briefcase-outline text-lg"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-black text-slate-800 dark:text-slate-100 uppercase tracking-wide">Trip Schedule</p>
                                            <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">Confirm the covered period for each day</p>
                                        </div>
                                    </div>
                                    <button type="button" @click="generateObtSchedule" :disabled="!startDate || isGeneratingObt"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 disabled:opacity-50 disabled:cursor-not-allowed text-white text-[11px] font-bold rounded-xl shadow-sm transition-all active:scale-95 shrink-0 cursor-pointer"
                                        :class="isManager ? 'bg-red-600 hover:bg-red-700 shadow-red-600/20' : 'bg-teal-600 hover:bg-teal-700 shadow-teal-600/20'">
                                        <i class="mdi text-sm leading-none" :class="isGeneratingObt ? 'mdi-loading mdi-spin' : 'mdi-calendar-sync-outline'"></i>
                                        <span>{{ isGeneratingObt ? 'Generating...' : 'Generate Schedule' }}</span>
                                    </button>
                                </div>

                                <div class="p-4">
                                    <div v-if="!showObtTable"
                                        class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed bg-white/60 dark:bg-slate-900/30"
                                        :class="isManager ? 'border-red-200 dark:border-red-900/50' : 'border-teal-200 dark:border-teal-900/50'">
                                        <div class="w-11 h-11 rounded-full flex items-center justify-center mb-2"
                                            :class="isManager ? 'bg-red-50 dark:bg-red-950/50 text-red-500' : 'bg-teal-50 dark:bg-teal-950/50 text-teal-500'">
                                            <i class="mdi mdi-calendar-search text-xl"></i>
                                        </div>
                                        <p class="text-xs font-bold text-slate-600 dark:text-slate-300">No trip schedule yet</p>
                                        <p class="text-[10.5px] text-slate-400 mt-0.5 max-w-[240px]">
                                            Pick a date range above, then tap <strong>Generate Schedule</strong> to set the covered period per day.
                                        </p>
                                    </div>

                                    <div v-else-if="isGeneratingObt" class="space-y-2">
                                        <div v-for="n in 3" :key="n" class="h-14 rounded-xl bg-slate-100 dark:bg-slate-800/60 animate-pulse"></div>
                                    </div>

                                    <div v-else class="space-y-2 max-h-60 overflow-y-auto pr-0.5 scrollbar">
                                        <div v-for="(ev, idx) in obtEvents" :key="idx"
                                            class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 transition-all shadow-2xs"
                                            :class="isManager ? 'hover:border-red-400 dark:hover:border-red-500' : 'hover:border-teal-400 dark:hover:border-teal-500'">
                                            <div class="flex flex-col items-center justify-center w-11 h-11 rounded-lg shrink-0 text-white shadow-2xs"
                                                :class="isManager ? 'bg-red-600' : 'bg-teal-600'">
                                                <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
                                                <span class="text-sm font-black leading-tight">{{ ev.start ? ev.start.split('T')[0].split(' ')[0].split('-').pop() : '' }}</span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ ev.title }}</p>
                                                <p class="text-[10.5px] font-bold mt-0.5 font-mono"
                                                    :class="isManager ? 'text-red-600 dark:text-red-400' : 'text-teal-600 dark:text-teal-400'">
                                                    {{ ev.reghrs }}h · {{ formatTimeDisplay(ev.stime) }} – {{ formatTimeDisplay(ev.ftime) }}
                                                </p>
                                            </div>
                                            <div class="w-32 shrink-0">
                                                <c-select v-model="ev.period" :options="periodOptions" placeholder="Period" class="w-full text-xs" @change="changeObtPeriod(ev)" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Leave (leave) -->
                        <div v-else-if="selectedType === 'leave'" class="space-y-3">
                            <!-- Leave Credit Info Header Chip -->
                            <div v-if="selectedLeaveCredit" class="flex items-center justify-between p-3 rounded-xl border"
                                :class="isManager ? 'border-red-200 dark:border-red-800/60 bg-red-50/50 dark:bg-red-950/20' : 'border-teal-200 dark:border-teal-800/60 bg-teal-50/50 dark:bg-teal-950/20'">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <i :class="['mdi mdi-check-circle text-lg', isManager ? 'text-red-600 dark:text-red-400' : 'text-teal-600 dark:text-teal-400']"></i>
                                    <div class="min-w-0">
                                        <p class="text-xs font-black text-slate-800 dark:text-slate-100 truncate">{{ selectedLeaveCredit.leavetype }}</p>
                                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Balance: <strong>{{ selectedLeaveCredit.balance }}</strong></p>
                                    </div>
                                </div>
                                <button type="button" @click="selectedLeaveCredit = null; step = 1"
                                    :class="['text-[11px] font-bold hover:underline flex items-center gap-1 shrink-0 cursor-pointer', isManager ? 'text-red-600 dark:text-red-400' : 'text-teal-600 dark:text-teal-400']">
                                    <i class="mdi mdi-pencil-outline text-xs"></i> Change Leave Type
                                </button>
                            </div>

                            <!-- Generated Leave Schedule Card -->
                            <div class="rounded-2xl border overflow-hidden shadow-2xs"
                                :class="isManager ? 'border-red-100 dark:border-red-900/40 bg-gradient-to-b from-red-50/70 to-white dark:from-red-950/20 dark:to-slate-900/40' : 'border-teal-100 dark:border-teal-900/40 bg-gradient-to-b from-teal-50/70 to-white dark:from-teal-950/20 dark:to-slate-900/40'">
                                <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b"
                                    :class="isManager ? 'border-red-100/80 dark:border-red-900/30' : 'border-teal-100/80 dark:border-teal-900/30'">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-9 h-9 rounded-xl border flex items-center justify-center shrink-0 shadow-2xs"
                                            :class="isManager ? 'bg-red-500/10 border-red-500/20 text-red-600 dark:text-red-400' : 'bg-teal-500/10 border-teal-500/20 text-teal-600 dark:text-teal-400'">
                                            <i class="mdi mdi-calendar-minus text-lg"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-black text-slate-800 dark:text-slate-100 uppercase tracking-wide truncate">Leave Schedule</p>
                                            <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">Confirm the covered period for each day</p>
                                        </div>
                                    </div>
                                    <button type="button" @click="generateLeaveSchedule" :disabled="!startDate || isGeneratingLeave"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 disabled:opacity-50 disabled:cursor-not-allowed text-white text-[11px] font-bold rounded-xl shadow-sm transition-all active:scale-95 shrink-0 cursor-pointer"
                                        :class="isManager ? 'bg-red-600 hover:bg-red-700 shadow-red-600/20' : 'bg-teal-600 hover:bg-teal-700 shadow-teal-600/20'">
                                        <i class="mdi text-sm leading-none" :class="isGeneratingLeave ? 'mdi-loading mdi-spin' : 'mdi-calendar-sync-outline'"></i>
                                        <span>{{ isGeneratingLeave ? 'Generating...' : 'Generate Schedule' }}</span>
                                    </button>
                                </div>

                                <div class="p-4">
                                    <div v-if="!showLeaveTable"
                                        class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed bg-white/60 dark:bg-slate-900/30"
                                        :class="isManager ? 'border-red-200 dark:border-red-900/50' : 'border-teal-200 dark:border-teal-900/50'">
                                        <div class="w-11 h-11 rounded-full flex items-center justify-center mb-2"
                                            :class="isManager ? 'bg-red-50 dark:bg-red-950/50 text-red-500' : 'bg-teal-50 dark:bg-teal-950/50 text-teal-500'">
                                            <i class="mdi mdi-calendar-search text-xl"></i>
                                        </div>
                                        <p class="text-xs font-bold text-slate-600 dark:text-slate-300">No leave schedule yet</p>
                                        <p class="text-[10.5px] text-slate-400 mt-0.5 max-w-[240px]">Tap <strong>Generate Schedule</strong> to set the covered period per day.</p>
                                    </div>

                                    <div v-else-if="isGeneratingLeave" class="space-y-2">
                                        <div v-for="n in 3" :key="n" class="h-14 rounded-xl bg-slate-100 dark:bg-slate-800/60 animate-pulse"></div>
                                    </div>

                                    <div v-else class="space-y-2 max-h-56 overflow-y-auto pr-0.5 scrollbar">
                                        <div v-for="(ev, idx) in leaveEvents" :key="idx"
                                            class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 transition-all shadow-2xs"
                                            :class="isManager ? 'hover:border-red-400 dark:hover:border-red-500' : 'hover:border-teal-400 dark:hover:border-teal-500'">
                                            <div class="flex flex-col items-center justify-center w-11 h-11 rounded-lg shrink-0 text-white shadow-2xs"
                                                :class="isManager ? 'bg-red-600' : 'bg-teal-600'">
                                                <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
                                                <span class="text-sm font-black leading-tight">{{ ev.start ? ev.start.split('T')[0].split(' ')[0].split('-').pop() : '' }}</span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ ev.title }}</p>
                                                <p class="text-[10.5px] font-bold mt-0.5 font-mono"
                                                    :class="isManager ? 'text-red-600 dark:text-red-400' : 'text-teal-600 dark:text-teal-400'">
                                                    {{ ev.days }} day(s) · {{ ev.reghrs }}h
                                                </p>
                                            </div>
                                            <div class="w-32 shrink-0">
                                                <c-select v-model="ev.period" :options="periodOptions" placeholder="Period" class="w-full text-xs" @change="changeLeavePeriod(ev)" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Reason / Description Section -->
                        <div class="p-3.5 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-800 space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 flex items-center gap-1.5">
                                <i :class="['mdi mdi-text-box-outline text-sm', isManager ? 'text-red-500' : 'text-teal-500']"></i>
                                Reason / Justification
                            </label>
                            <textarea v-model="reason" rows="3"
                                :class="['w-full px-3.5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none transition-all resize-none shadow-xs', isManager ? 'focus:border-red-500 focus:ring-2 focus:ring-red-500/20' : 'focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20']"
                                placeholder="Briefly describe the reason for this application..."></textarea>
                        </div>

                        <!-- 4. Attachment Section (Hidden for Change Shift 'cs' and Overtime 'ot') -->
                        <div v-if="selectedType !== 'cs' && selectedType !== 'ot'" class="p-3.5 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-800 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 flex items-center gap-1.5">
                                    <i :class="['mdi mdi-paperclip text-sm', isManager ? 'text-red-500' : 'text-teal-500']"></i>
                                    Supporting Attachment
                                </label>
                                <span class="text-[9px] font-semibold text-slate-400">Optional</span>
                            </div>
                            <label
                                class="flex items-center gap-3 px-4 py-3 bg-white dark:bg-slate-800 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl cursor-pointer transition-all group shadow-xs"
                                :class="isManager ? 'hover:border-red-500 dark:hover:border-red-500' : 'hover:border-teal-500 dark:hover:border-teal-500'"
                            >
                                <div class="w-9 h-9 rounded-xl border flex items-center justify-center shadow-xs shrink-0 group-hover:scale-105 transition-transform"
                                    :class="isManager ? 'bg-red-50 dark:bg-red-950/60 border-red-200/60 dark:border-red-800/40 text-red-600 dark:text-red-400' : 'bg-teal-50 dark:bg-teal-950/60 border-teal-200/60 dark:border-teal-800/40 text-teal-600 dark:text-teal-400'">
                                    <i class="mdi mdi-cloud-upload-outline text-lg"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-700 dark:text-slate-200 transition-colors truncate"
                                        :class="isManager ? 'group-hover:text-red-600 dark:group-hover:text-red-400' : 'group-hover:text-teal-600 dark:group-hover:text-teal-400'">
                                        {{ attachment ? attachment.name : 'Click or drop file to upload' }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Supports PDF, JPG, PNG up to 10MB</p>
                                </div>
                                <button v-if="attachment" type="button" @click.stop.prevent="attachment = null"
                                    class="text-xs text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40 p-1.5 rounded-lg transition-colors shrink-0 cursor-pointer">
                                    <i class="mdi mdi-trash-can-outline text-base"></i>
                                </button>
                                <input type="file" accept="image/*,application/pdf" class="hidden" @change="handleFileChange" />
                            </label>
                        </div>
                    </div>
                </Transition>
            </div>

            <!-- ── Actions Footer ─────────────────────────── -->
            <div class="flex items-center justify-between gap-3 px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/80 shrink-0">
                <button v-if="step === 2" @click="step = 1" type="button"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-all shadow-xs active:scale-95 cursor-pointer">
                    <i class="mdi mdi-arrow-left text-sm leading-none"></i>
                    <span>Back to Types</span>
                </button>

                <div class="flex items-center gap-2.5 ml-auto">
                    <button @click="handleCancel" type="button"
                        class="px-4 py-2 text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer">
                        Cancel
                    </button>
                    <button v-if="step === 2" @click="handleProceed" type="button" :disabled="isProceedDisabled"
                        class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-extrabold rounded-xl transition-all shadow-md active:scale-95 cursor-pointer"
                        :class="isProceedDisabled
                            ? 'bg-slate-200 dark:bg-slate-800 text-slate-400 cursor-not-allowed shadow-none'
                            : (isManager
                                ? 'bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white shadow-red-500/25'
                                : 'bg-gradient-to-r from-teal-500 to-emerald-600 hover:from-teal-600 hover:to-emerald-700 text-white shadow-teal-500/25')">
                        <i class="mdi mdi-send text-sm leading-none"></i>
                        <span>Submit Application</span>
                    </button>
                </div>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useToast } from 'vue-toastification';
import Modal from '@/src/components/Modal.vue';
import { APPLICATION_TYPE_OPTIONS, APPLICATION_TYPE_COLOR_STYLES, setFormattedDate } from '../../utils/timekeeping_applications.utils';
import { useTimekeepingApplicationsApi } from '../../api/timekeeping_applications.api';
import { useMyTeamApi } from '@/src/module/manager/myteam/api/myteam.api';
import type { EmployeeApplicationType } from '../../types/types.timekeeping_applications';

const employeeApi = useTimekeepingApplicationsApi();
const managerApi = useMyTeamApi();
const toast = useToast();

const props = defineProps({
    show: { type: Boolean, default: false },
    portal: { type: String as () => 'employee' | 'manager', default: 'employee' },
    themeColor: { type: String, default: null },
    employees: { type: Array as () => any[], default: () => [] },
    selectedEmployee: { type: Object as () => any, default: null },
    date: { type: String, default: null },
    selectedDate: { type: Object, default: () => ({}) },
    filedTypes: { type: Array as () => EmployeeApplicationType[], default: () => [] },
    presetType: { type: String as () => EmployeeApplicationType | null, default: null },
    options: { type: Object, default: () => ({}) },
});

const emit = defineEmits<{
    'update:show': [value: boolean];
    'update:selectedEmployee': [value: any];
    cancel: [];
    proceed: [payload: any];
}>();

const isManager = computed(() => props.portal === 'manager' || props.themeColor === 'red');

const currentEmployee = ref<any>(props.selectedEmployee);
const selectedEmpId = ref<any>(props.selectedEmployee?.id ?? props.selectedEmployee?.empid ?? props.selectedEmployee?.emp_id ?? null);

watch(() => props.selectedEmployee, (val) => {
    if (val) {
        currentEmployee.value = val;
        selectedEmpId.value = val.id ?? val.empid ?? val.emp_id ?? null;
    } else {
        currentEmployee.value = null;
        selectedEmpId.value = null;
    }
}, { immediate: true });

const employeeSelectOptions = computed(() => {
    return (props.employees || []).map((e: any) => {
        const id = e.id ?? e.empid ?? e.emp_id;
        const empid = e.empid ?? e.emp_id ?? e.id;
        const name = e.fullname || e.name || 'Employee';
        const pos = e.position || e.unit || 'Team Member';
        return {
            id,
            value: id,
            label: `${name} (${empid})`,
            text: `${name} (${empid}) - ${pos}`,
            raw: e,
        };
    });
});

function onEmployeeSelectChange(val: any) {
    if (!val) {
        currentEmployee.value = null;
        emit('update:selectedEmployee', null);
        resetGeneratedState();
        return;
    }
    const targetVal = typeof val === 'object' && val !== null ? (val.raw || val.value || val.id) : val;
    let found = null;
    if (typeof targetVal === 'object' && targetVal !== null && (targetVal.id || targetVal.empid || targetVal.fullname)) {
        found = targetVal;
    } else {
        found = (props.employees || []).find((e: any) =>
            e.id === targetVal ||
            e.empid === targetVal ||
            e.emp_id === targetVal ||
            e.idacct === targetVal ||
            String(e.id) === String(targetVal) ||
            String(e.empid) === String(targetVal) ||
            String(e.emp_id) === String(targetVal) ||
            String(e.idacct) === String(targetVal)
        );
    }
    currentEmployee.value = found || null;
    if (found) {
        selectedEmpId.value = found.id ?? found.empid;
    }
    emit('update:selectedEmployee', currentEmployee.value);
    resetGeneratedState();
}

function handleClearEmployee() {
    currentEmployee.value = null;
    selectedEmpId.value = null;
    emit('update:selectedEmployee', null);
    resetGeneratedState();
}

watch(() => props.employees, (emps) => {
    if (emps?.length && selectedEmpId.value && !currentEmployee.value) {
        onEmployeeSelectChange(selectedEmpId.value);
    }
}, { immediate: true });

const COLOR_STYLES = APPLICATION_TYPE_COLOR_STYLES;
const typeOptions = APPLICATION_TYPE_OPTIONS;

const step = ref(1);
const selectedType = ref<EmployeeApplicationType | null>(null);

// Form Fields
const startDate = ref('');
const endDate = ref('');
const reason = ref('');
const attachment = ref<File | null>(null);

// Change Shift Fields & Generated Table
const newShift = ref('');
const generatedEvents = ref<any[]>([]);
const isGenerating = ref(false);
const showGeneratedTable = ref(false);
const apiShiftOptions = ref<any[]>([]);

function dayNameOf(dateStr: string) {
    if (!dateStr) return '';
    return new Date(`${dateStr}T00:00:00`).toLocaleDateString('en-US', { weekday: 'short' });
}

async function generateSchedule() {
    if (!startDate.value) return;
    if (isManager.value && !currentEmployee.value) {
        toast.warning('Please select a team member first.');
        return;
    }
    isGenerating.value = true;
    showGeneratedTable.value = true;
    try {
        const payload: any = {
            type: 'cs',
            date: { startDate: startDate.value, endDate: endDate.value || startDate.value },
        };
        if (isManager.value && currentEmployee.value) {
            payload.idacct = currentEmployee.value.id;
            payload.empid = currentEmployee.value.empid;
        }

        const res = isManager.value
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        generatedEvents.value = res.generated_events || [];
        if (res.shifts?.length) apiShiftOptions.value = res.shifts;
        if (newShift.value) generatedEvents.value.forEach((ev) => { ev.newshift = newShift.value; });
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate schedule.');
    } finally {
        isGenerating.value = false;
    }
}

function getShiftLabel(val: any) {
    if (val === null || val === undefined || val === '') return '';
    const opts = shiftOptions.value || [];
    for (const opt of opts) {
        if (typeof opt === 'object' && opt !== null) {
            const optVal = opt.value ?? opt.id ?? opt;
            if (optVal === val || optVal == val || opt.label === val || opt.name === val || opt.text === val) {
                return opt.label || opt.name || opt.text || String(optVal);
            }
        } else if (opt === val || opt == val) {
            return String(opt);
        }
    }
    return String(val);
}

function handleMasterShiftChange(val: any) {
    newShift.value = val;
    if (generatedEvents.value.length) {
        generatedEvents.value.forEach((ev) => { ev.newshift = val; });
    } else {
        generateSchedule();
    }
}

// Missed Logs (aa) Fields
const aaEvents = ref<any[]>([]);
const isGeneratingAa = ref(false);
const showAaTable = ref(false);

async function generateAaSchedule() {
    if (!startDate.value) return;
    if (isManager.value && !currentEmployee.value) {
        toast.warning('Please select a team member first.');
        return;
    }
    isGeneratingAa.value = true;
    showAaTable.value = true;
    try {
        const payload: any = {
            type: 'aa',
            date: { startDate: startDate.value, endDate: endDate.value || startDate.value },
        };
        if (isManager.value && currentEmployee.value) {
            payload.idacct = currentEmployee.value.id;
            payload.empid = currentEmployee.value.empid;
        }

        const res = isManager.value
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        aaEvents.value = (res.generated_events || []).map((ev: any) => ({ ...ev, timein: '', timeout: '' }));
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate missed logs schedule.');
    } finally {
        isGeneratingAa.value = false;
    }
}

function aaHours(ev: any) {
    if (!ev?.timein || !ev?.timeout) return '0.00';
    const [ih, im] = String(ev.timein).split(':').map(Number);
    const [oh, om] = String(ev.timeout).split(':').map(Number);
    let total = (oh * 60 + om) - (ih * 60 + im);
    if (total < 0) total += 24 * 60;
    const hours = total / 60 - (ev.break || 0);
    return hours > 0 ? hours.toFixed(2) : '0.00';
}

// Overtime (ot) Fields
const otEvent = ref<any>(null);
const isGeneratingOt = ref(false);
const showOtSummary = ref(false);
const otError = ref('');

async function generateOtSchedule() {
    if (!startDate.value) return;
    if (isManager.value && !currentEmployee.value) {
        toast.warning('Please select a team member first.');
        return;
    }
    const diffDays = (new Date(endDate.value || startDate.value).getTime() - new Date(startDate.value).getTime()) / (1000 * 3600 * 24);
    if (diffDays > 1) {
        otError.value = 'Overtime date range cannot exceed 2 days.';
        return;
    }
    isGeneratingOt.value = true;
    showOtSummary.value = true;
    otError.value = '';
    try {
        const payload: any = {
            type: 'ot',
            date: { startDate: startDate.value, endDate: endDate.value || startDate.value },
        };
        if (isManager.value && currentEmployee.value) {
            payload.idacct = currentEmployee.value.id;
            payload.empid = currentEmployee.value.empid;
        }

        const res = isManager.value
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        otEvent.value = res.generated_events || null;
    } catch (err: any) {
        otError.value = err?.original?.response?.data?.message || err?.message || 'Failed to generate overtime summary.';
        showOtSummary.value = false;
    } finally {
        isGeneratingOt.value = false;
    }
}

const otPlanHours = computed(() => {
    if (!otEvent.value?.stime || !otEvent.value?.etime) return 0;
    const [sh, sm] = String(otEvent.value.stime).split(':').map(Number);
    const [eh, em] = String(otEvent.value.etime).split(':').map(Number);
    let diff = (eh * 60 + em) - (sh * 60 + sm);
    if (diff < 0) diff += 24 * 60;
    return Math.round((diff / 60) * 100) / 100;
});

// Official Business Trip (obt) Fields
const obtTripType = ref('');
const obtEvents = ref<any[]>([]);
const isGeneratingObt = ref(false);
const showObtTable = ref(false);

const obtTripTypeOptions = ['Convention', 'Exhibitions', 'Meeting', 'Out of Town', 'Out of Country', 'Product Expo', 'Seminar', 'Training', 'Others'];
const periodOptions = [
    { label: 'Whole', value: 1, id: 1, text: 'Whole' },
    { label: '1st Half', value: 2, id: 2, text: '1st Half' },
    { label: '2nd Half', value: 3, id: 3, text: '2nd Half' },
];

async function generateObtSchedule() {
    if (!startDate.value) return;
    if (isManager.value && !currentEmployee.value) {
        toast.warning('Please select a team member first.');
        return;
    }
    isGeneratingObt.value = true;
    showObtTable.value = true;
    try {
        const payload: any = {
            type: 'obt',
            date: { startDate: startDate.value, endDate: endDate.value || startDate.value },
        };
        if (isManager.value && currentEmployee.value) {
            payload.idacct = currentEmployee.value.id;
            payload.empid = currentEmployee.value.empid;
        }

        const res = isManager.value
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        obtEvents.value = (res.generated_events || []).map((ev: any) => ({
            ...ev,
            period: 1,
            origstime: ev.stime,
            origftime: ev.ftime,
            origreghrs: ev.reghrs || 8,
        }));
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate trip schedule.');
    } finally {
        isGeneratingObt.value = false;
    }
}

function changeObtPeriod(data: any) {
    const raw = typeof data.period === 'object' && data.period !== null ? (data.period.value ?? data.period.id) : data.period;
    const p = Number(raw);
    if (p === 2) {
        data.reghrs = (data.origreghrs || 8) / 2;
        data.ftime = data.breakin || data.origftime;
        data.stime = data.origstime;
    } else if (p === 3) {
        data.reghrs = (data.origreghrs || 8) / 2;
        data.stime = data.breakout || data.origstime;
        data.ftime = data.origftime;
    } else {
        data.reghrs = data.origreghrs;
        data.stime = data.origstime;
        data.ftime = data.origftime;
    }
}

// Leave Fields
const leaveCredits = ref<any[]>([]);
const isLoadingLeaveCredits = ref(false);
const selectedLeaveCredit = ref<any>(null);
const leaveEvents = ref<any[]>([]);
const isGeneratingLeave = ref(false);
const showLeaveTable = ref(false);

async function fetchLeaveCredits() {
    isLoadingLeaveCredits.value = true;
    try {
        const res = isManager.value
            ? await managerApi.getLeavesCredit({ empid: currentEmployee.value?.empid || currentEmployee.value?.id })
            : await employeeApi.leavesCredit();
        leaveCredits.value = (res as any).data || [];
    } catch (err) {
        console.error('Error fetching leave credits:', err);
    } finally {
        isLoadingLeaveCredits.value = false;
    }
}

function selectLeaveCredit(credit: any) {
    const isUnpaid = credit.idleave === 3 || credit.idleave === 34;
    if (!isUnpaid && !credit.balance) {
        toast.warning('No available leave credit.', { timeout: 3000 });
        return;
    }
    selectedLeaveCredit.value = credit;
    step.value = 2;
    if (startDate.value) {
        generateLeaveSchedule();
    }
}

async function generateLeaveSchedule() {
    if (!startDate.value || !selectedLeaveCredit.value) return;
    if (isManager.value && !currentEmployee.value) {
        toast.warning('Please select a team member first.');
        return;
    }
    isGeneratingLeave.value = true;
    showLeaveTable.value = true;
    try {
        const payload: any = {
            type: 'leave',
            date: { startDate: startDate.value, endDate: endDate.value || startDate.value },
        };
        if (isManager.value && currentEmployee.value) {
            payload.idacct = currentEmployee.value.id;
            payload.empid = currentEmployee.value.empid;
        }

        const res = isManager.value
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        leaveEvents.value = (res.generated_events || []).map((ev: any) => ({
            ...ev, period: 1, origstime: ev.stime, origetime: ev.etime, origreghrs: ev.reghrs, origdays: ev.days,
        }));
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate leave schedule.');
    } finally {
        isGeneratingLeave.value = false;
    }
}

function changeLeavePeriod(data: any) {
    if (data.period == 2) { data.reghrs = data.origreghrs / 2; data.days = data.origdays / 2; data.etime = data.breakin; data.stime = data.origstime; }
    else if (data.period == 3) { data.reghrs = data.origreghrs / 2; data.days = data.origdays / 2; data.stime = data.breakout; data.etime = data.origetime; }
    else { data.days = data.origdays; data.stime = data.origstime; data.etime = data.origetime; }
}

// Shared time formatter
function formatTimeDisplay(t: any) {
    if (!t) return '—';
    const parts = String(t).split(':');
    if (parts.length < 2) return String(t);
    let h = parseInt(parts[0], 10);
    const m = parts[1];
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 === 0 ? 12 : h % 12;
    return `${h}:${m} ${ampm}`;
}

// Shift options for Change Shift dropdown
const shiftOptions = computed(() => {
    if (apiShiftOptions.value.length) return apiShiftOptions.value;
    if (props.options?.shift?.length) return props.options.shift;
    return [
        { label: 'Morning Shift (06:00 AM - 03:00 PM)', value: 'Morning Shift' },
        { label: 'Regular Shift (08:00 AM - 05:00 PM)', value: 'Regular Shift' },
        { label: 'Mid Shift (02:00 PM - 11:00 PM)', value: 'Mid Shift' },
        { label: 'Night Shift (10:00 PM - 07:00 AM)', value: 'Night Shift' },
        { label: 'Day Off / Rest Day', value: 'Rest Day' },
    ];
});

const totalDays = computed(() => {
    if (!startDate.value) return 0;
    if (!endDate.value || startDate.value === endDate.value) return 1;
    const start = new Date(startDate.value);
    const end = new Date(endDate.value);
    const diffTime = Math.abs(end.getTime() - start.getTime());
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
    return isNaN(diffDays) ? 1 : diffDays;
});

const configuredCount = computed(() => generatedEvents.value.filter((ev) => !!ev.newshift).length);
const configuredPercent = computed(() => (generatedEvents.value.length ? Math.round((configuredCount.value / generatedEvents.value.length) * 100) : 0));

const selectedOption = computed(() => typeOptions.find((o) => o.type === selectedType.value) || null);
const formattedDate = computed(() => (props.date ? setFormattedDate(props.date) : ''));
const isProceedDisabled = computed(() => {
    if (isManager.value && !currentEmployee.value) return true;
    if (!selectedType.value || !reason.value.trim()) return true;
    switch (selectedType.value) {
        case 'cs':
            return !generatedEvents.value.length || generatedEvents.value.some((ev) => !ev.newshift);
        case 'aa':
            return !aaEvents.value.length || aaEvents.value.some((ev) => !ev.timein || !ev.timeout);
        case 'ot':
            return !otEvent.value || otPlanHours.value < 1;
        case 'obt':
            return !obtTripType.value || !obtEvents.value.length || obtEvents.value.some((ev) => !ev.period);
        case 'leave':
            return !selectedLeaveCredit.value || !leaveEvents.value.length;
        default:
            return false;
    }
});

function resetGeneratedState() {
    newShift.value = '';
    generatedEvents.value = [];
    apiShiftOptions.value = [];
    showGeneratedTable.value = false;

    aaEvents.value = [];
    showAaTable.value = false;

    otEvent.value = null;
    showOtSummary.value = false;
    otError.value = '';

    obtTripType.value = '';
    obtEvents.value = [];
    showObtTable.value = false;

    selectedLeaveCredit.value = null;
    leaveEvents.value = [];
    showLeaveTable.value = false;
}

function resetDraft() {
    step.value = 1;
    selectedType.value = null;
    startDate.value = props.selectedDate?.startDate || props.date || '';
    endDate.value = props.selectedDate?.endDate || props.selectedDate?.startDate || props.date || '';
    reason.value = '';
    attachment.value = null;
    resetGeneratedState();
}

function selectType(type: EmployeeApplicationType) {
    if (isManager.value && !currentEmployee.value) {
        toast.warning('Please select a team member first before choosing an application type.', { timeout: 3000 });
        return;
    }
    selectedType.value = type;
    if (props.selectedDate?.startDate) {
        startDate.value = props.selectedDate.startDate;
        endDate.value = props.selectedDate.endDate || props.selectedDate.startDate;
    } else if (props.date) {
        startDate.value = props.date;
        endDate.value = props.date;
    }
    if (type === 'leave') {
        fetchLeaveCredits();
        selectedLeaveCredit.value = null;
        step.value = 1;
    } else {
        step.value = 2;
    }
}

watch(startDate, (newVal) => {
    if (newVal && (!endDate.value || endDate.value < newVal)) {
        endDate.value = newVal;
    }
});

// Quick Filing Shortcuts pass a presetType so the wizard opens straight to Step 2 details form
watch(() => props.show, (val) => {
    if (val) {
        const sDate = props.selectedDate?.startDate || props.date || '';
        const eDate = props.selectedDate?.endDate || sDate;
        startDate.value = sDate;
        endDate.value = eDate;

        if (props.presetType) {
            selectedType.value = props.presetType;
            step.value = 2;
        }
    } else {
        resetDraft();
    }
}, { immediate: true });

function handleFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    attachment.value = target.files?.[0] || null;
}

function handleCancel() {
    emit('update:show', false);
    emit('cancel');
}

// Builds the exact { additional, data } shape expected per type.
function buildSubmissionPayload() {
    const remarks = reason.value.trim();
    switch (selectedType.value) {
        case 'cs':
            return { additional: { type: 'cs', remarks }, data: generatedEvents.value };
        case 'aa':
            return { additional: { type: 'aa', remarks }, data: aaEvents.value.map((ev) => ({ ...ev, hrs: aaHours(ev) })) };
        case 'ot':
            return { additional: { type: 'ot', remarks }, data: otEvent.value };
        case 'obt':
            return { additional: { type: 'obt', remarks, obt_type: obtTripType.value }, data: obtEvents.value };
        case 'leave':
            return {
                additional: { type: 'leave', remarks },
                data: leaveEvents.value.map((ev) => ({ ...ev, idleave: selectedLeaveCredit.value?.idleave })),
            };
        default:
            return null;
    }
}

function handleProceed() {
    if (!selectedType.value || isProceedDisabled.value) return;
    emit('proceed', {
        type: selectedType.value,
        startDate: startDate.value,
        endDate: endDate.value,
        reason: reason.value.trim(),
        attachment: attachment.value,
        submission: buildSubmissionPayload(),
        employee: currentEmployee.value,
    });
}
</script>

<style scoped>
.scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(156, 163, 175, 0.3) transparent;
}

.scrollbar::-webkit-scrollbar {
    width: 4px;
}

.scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.scrollbar::-webkit-scrollbar-thumb {
    background: rgba(156, 163, 175, 0.3);
    border-radius: 10px;
}

.step-fade-enter-active,
.step-fade-leave-active {
    transition: opacity 0.18s ease, transform 0.18s ease;
}

.step-fade-enter-from {
    opacity: 0;
    transform: translateX(8px);
}

.step-fade-leave-to {
    opacity: 0;
    transform: translateX(-8px);
}
</style>
