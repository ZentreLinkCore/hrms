<template>
    <Modal :show="show" @update:show="handleCancel" dialog-class="max-w-2xl">
        <div class="flex flex-col bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl" style="max-height: 90vh;">

            <!-- ── Sleek Dark Header (Mirrors Mobile Filing Header & Modal) ────────────────── -->
            <div class="relative shrink-0 px-6 pt-5 pb-4 bg-slate-900 text-white border-b border-slate-800">
                <div class="relative flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div
                            class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 text-white shadow-sm transition-transform duration-200"
                            :class="step === 1 ? (isManager ? 'bg-gradient-to-br from-rose-600 to-red-600' : 'bg-slate-800 border border-slate-700 text-slate-300') : activeGradientClass"
                        >
                            <i class="text-xl" :class="step === 1 ? 'mdi mdi-file-document-edit-outline' : (selectedOption?.icon || 'mdi mdi-file-document-edit')"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-white tracking-tight truncate">
                                {{ step === 1 ? (isManager ? 'File Application on Behalf' : 'New Application') : selectedOption?.label }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-0.5 flex items-center gap-1.5 font-medium truncate">
                                <span v-if="step === 1">What would you like to apply for?</span>
                                <template v-else>
                                    <i class="mdi mdi-calendar-check text-sm leading-none" :style="{ color: activeAccentColor }"></i>
                                    <span v-if="currentEmployee" class="truncate font-semibold text-slate-300 mr-1">
                                        {{ currentEmployee.fullname || currentEmployee.name }} ({{ currentEmployee.empid }}):
                                    </span>
                                    <span>Selected Date:</span>
                                    <strong class="font-semibold" :style="{ color: activeAccentColor }">{{ readableDateRange }}</strong>
                                </template>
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
                                ? (isManager ? 'bg-red-500 text-white shadow-sm shadow-red-500/30' : 'bg-blue-600 text-white shadow-sm shadow-blue-500/30')
                                : 'bg-slate-800 text-slate-400'">
                            <i v-if="step > s" class="mdi mdi-check text-xs leading-none"></i>
                            <span v-else>{{ s }}</span>
                        </div>
                        <span class="text-[11px] font-bold uppercase tracking-wider shrink-0"
                            :class="step >= s ? (isManager ? 'text-red-300' : 'text-blue-300') : 'text-slate-500'">
                            {{ s === 1 ? (isManager ? 'Select Member & Type' : 'Select Type') : 'Fill Details' }}
                        </span>
                        <div v-if="s === 1" class="flex-1 h-0.5 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full transition-all duration-300"
                                :class="[isManager ? 'bg-red-500' : 'bg-blue-600', step > 1 ? 'w-full' : 'w-0']"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Scrollable Body ─────────────────────── -->
            <div class="flex-1 overflow-y-auto min-h-0 scrollbar px-6 py-5 bg-slate-50/60 dark:bg-slate-950/50">
                <!-- Manager Mode: Team Member Selector Banner -->
                <div v-if="isManager" class="mb-4">
                    <div v-if="!currentEmployee" class="p-4 rounded-2xl border border-red-200 dark:border-red-900/60 bg-red-50/60 dark:bg-red-950/40 space-y-2">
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
                    <div v-else class="flex items-center justify-between p-3 rounded-xl border border-red-200/80 dark:border-red-900/60 bg-red-50/60 dark:bg-red-950/30">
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
                        <!-- 1A: Choose Application Type (Mirrors Mobile NewApplicationModal cards) -->
                        <div v-if="!selectedType || selectedType !== 'leave'">
                            <div class="flex items-center justify-between mb-3.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-1.5 h-4 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-100">
                                        Choose Application Type
                                    </h4>
                                </div>
                                <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                    Select a request type to continue
                                </span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <button v-for="option in typeOptions" :key="option.type" type="button"
                                    @click="selectType(option.type)"
                                    class="group relative text-left p-4 rounded-2xl border border-slate-200 dark:border-slate-700/80 bg-white dark:bg-slate-800 hover:bg-slate-50/80 dark:hover:bg-slate-750 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 dark:hover:border-slate-600 active:scale-[0.98] cursor-pointer shadow-2xs">
                                    
                                    <span v-if="filedTypes.includes(option.type)"
                                        class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 text-[8.5px] font-bold uppercase tracking-wider border border-emerald-300 dark:border-emerald-600/60 shadow-2xs">
                                        Filed
                                    </span>

                                    <div class="flex items-center gap-3.5">
                                        <!-- Vibrant Gradient Icon Badge (Matches Mobile NewApplicationModal) -->
                                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br flex items-center justify-center shrink-0 shadow-sm transition-transform duration-200 group-hover:scale-105 text-white ring-1 ring-white/20"
                                            :class="option.gradient">
                                            <i class="text-xl leading-none" :class="option.icon"></i>
                                        </div>
                                        
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                                {{ option.label }}
                                            </p>
                                            <p class="text-xs text-slate-500 dark:text-slate-300 leading-snug mt-0.5 line-clamp-1 group-hover:text-slate-600 dark:group-hover:text-slate-200">
                                                {{ option.description }}
                                            </p>
                                        </div>

                                        <i class="mdi mdi-chevron-right text-slate-400 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-white text-xl shrink-0 transition-all group-hover:translate-x-1"></i>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <!-- 1B: Choose Leave Type (Step 1 Sub-flow) -->
                        <div v-else class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-1.5 h-4 rounded-full bg-rose-500"></span>
                                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-100 flex items-center gap-1.5">
                                        <i class="mdi mdi-calendar-multiselect text-sm text-rose-500"></i>
                                        Choose Leave Type
                                    </h4>
                                </div>
                                <button type="button" @click="selectedType = null"
                                    class="text-xs font-bold text-rose-600 dark:text-rose-400 hover:underline flex items-center gap-1 cursor-pointer">
                                    <i class="mdi mdi-arrow-left text-xs"></i> Back to Types
                                </button>
                            </div>

                            <div class="rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-xs bg-white dark:bg-slate-800">
                                <div v-if="isLoadingLeaveCredits" class="p-4 space-y-2.5">
                                    <div v-for="n in 3" :key="n" class="h-14 rounded-xl bg-slate-100 dark:bg-slate-700/60 animate-pulse"></div>
                                </div>
                                <div v-else class="divide-y divide-slate-100 dark:divide-slate-700 max-h-72 overflow-y-auto scrollbar">
                                    <button v-for="credit in leaveCredits" :key="credit.idleave" type="button" @click="selectLeaveCredit(credit)"
                                        class="w-full flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-rose-50/50 dark:hover:bg-slate-700/60 transition-all text-left group cursor-pointer">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors truncate">
                                                {{ credit.leavetype }}
                                            </p>
                                            <p class="text-[11px] text-slate-500 dark:text-slate-300 mt-0.5">
                                                Pending: <strong class="text-slate-700 dark:text-slate-200">{{ credit.pending || 0 }}</strong> · 
                                                Used: <strong class="text-slate-700 dark:text-slate-200">{{ credit.used || 0 }}</strong> · 
                                                Entitled: <strong class="text-slate-700 dark:text-slate-200">{{ credit.entitle || 0 }}</strong>
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="text-xs font-semibold text-slate-400 dark:text-slate-400">Balance:</span>
                                            <span class="text-xs font-black px-2.5 py-1 rounded-full"
                                                :class="credit.balance > 0
                                                    ? 'bg-emerald-50 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-700/60'
                                                    : 'bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-600'">
                                                {{ credit.balance }} day(s)
                                            </span>
                                            <i class="mdi mdi-chevron-right text-slate-400 dark:text-slate-400 group-hover:text-slate-600 dark:group-hover:text-white text-lg"></i>
                                        </div>
                                    </button>

                                    <button type="button" @click="selectLeaveCredit({ idleave: 3, leavetype: 'Leave Without Pay', balance: 999 })"
                                        class="w-full flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-amber-50/70 dark:hover:bg-amber-950/30 transition-all text-left text-amber-700 dark:text-amber-300 border-t border-slate-100 dark:border-slate-700 bg-amber-50/30 dark:bg-amber-950/20 group cursor-pointer">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                                                <i class="mdi mdi-hand-pointing-right text-base"></i>
                                            </div>
                                            <div>
                                                <span class="text-xs font-bold block text-slate-900 dark:text-white group-hover:text-amber-600 dark:group-hover:text-amber-300">Apply Leave Without Pay (LWOP)</span>
                                                <span class="text-[10.5px] text-amber-600 dark:text-amber-400">Unpaid time off request</span>
                                            </div>
                                        </div>
                                        <i class="mdi mdi-chevron-right text-amber-500 dark:text-amber-400 text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Details & Filing Form -->
                    <div v-else key="step2" class="space-y-4">
                        
                        <!-- Chosen Type Recap Chip -->
                        <div class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br flex items-center justify-center shrink-0 text-white shadow-xs ring-1 ring-white/20"
                                    :class="activeGradientClass">
                                    <i class="text-lg leading-none" :class="selectedOption?.icon"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ selectedOption?.label }}</p>
                                    <p class="text-[10.5px] text-slate-500 dark:text-slate-300">Complete application details</p>
                                </div>
                            </div>
                            <button type="button" @click="step = 1"
                                class="text-xs font-bold hover:underline flex items-center gap-1 shrink-0 cursor-pointer"
                                :style="{ color: activeAccentColor }">
                                <i class="mdi mdi-pencil-outline text-xs"></i> Change Type
                            </button>
                        </div>

                        <!-- Filing Guidelines & Policy Banner (Top Notice matching Mobile App) -->
                        <div class="flex items-start gap-3 p-3.5 rounded-2xl border transition-all"
                            :style="{ backgroundColor: `${activeAccentColor}14`, borderColor: `${activeAccentColor}33` }">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 mt-0.5"
                                :style="{ backgroundColor: `${activeAccentColor}24`, color: activeAccentColor }">
                                <i class="mdi mdi-information-outline text-base"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold" :style="{ color: activeAccentColor }">
                                    Filing Notice & Guidelines
                                </p>
                                <p class="text-[11px] text-slate-600 dark:text-slate-300 leading-relaxed mt-0.5">
                                    Requests are sent directly to your supervisor for review. You can monitor the real-time status under Application Status.
                                </p>
                            </div>
                        </div>

                        <!-- 1. Date Range Recap Card (Mirrors Mobile FilingDateRecapCard.tsx) -->
                        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="mdi mdi-calendar-range text-base" :style="{ color: activeAccentColor }"></i>
                                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Application Date Range</span>
                                </div>
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full"
                                    :style="{ backgroundColor: `${activeAccentColor}18`, color: activeAccentColor }">
                                    {{ totalDays }} {{ totalDays === 1 ? 'Day' : 'Days' }} Selected
                                </span>
                            </div>

                            <!-- Display readable date -->
                            <div class="pt-0.5">
                                <p class="text-sm font-bold text-slate-900 dark:text-white">
                                    {{ readableDateRange }}
                                </p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-300 mt-0.5">
                                    {{ totalDays === 1 ? 'Covered schedule day' : `Covers all ${totalDays} days in range` }}
                                </p>
                            </div>

                            <!-- Date Inputs -->
                            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100 dark:border-slate-700">
                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1 flex items-center gap-1">
                                        <i class="mdi mdi-calendar-start"></i> From Date
                                    </label>
                                    <v-date-picker v-model:value="startDate" format="YYYY-MM-DD" valueType="format"
                                        placeholder="Start date"
                                        :inputClass="'w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 transition-all focus:outline-none focus:ring-2'" />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1 flex items-center gap-1">
                                        <i class="mdi mdi-calendar-end"></i> To Date
                                    </label>
                                    <v-date-picker v-if="selectedType !== 'ot'" v-model:value="endDate" format="YYYY-MM-DD" valueType="format"
                                        placeholder="End date"
                                        :inputClass="'w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 transition-all focus:outline-none focus:ring-2'" />
                                    <div v-else class="px-3 py-2 bg-slate-100/70 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-400 dark:text-slate-400 cursor-not-allowed">
                                        {{ startDate || 'Single Day Only' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Single-Day Overtime Rule Alert -->
                            <div v-if="selectedType === 'ot' && totalDays > 1"
                                class="flex items-center gap-2 p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 text-rose-600 dark:text-rose-300">
                                <i class="mdi mdi-alert-circle-outline text-base shrink-0"></i>
                                <span class="text-[11px] font-semibold">Overtime application is single date only.</span>
                            </div>
                        </div>

                        <!-- 2. Leave Credit Balance Selection (for Leave only, Mirrors Mobile LeaveCreditSelector.tsx) -->
                        <div v-if="selectedType === 'leave' && selectedLeaveCredit"
                            class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="mdi mdi-calendar-check text-base text-rose-500"></i>
                                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Leave Type</span>
                                </div>
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full"
                                    :class="selectedLeaveCredit.idleave === 3
                                        ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/80 dark:text-amber-300 dark:border dark:border-amber-700/60'
                                        : (selectedLeaveCredit.balance < totalDays
                                            ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-300 dark:border dark:border-rose-700/60'
                                            : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/80 dark:text-emerald-300 dark:border dark:border-emerald-700/60')">
                                    {{ selectedLeaveCredit.idleave === 3 ? 'LWOP' : `${selectedLeaveCredit.balance} Day(s) Available` }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <div>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ selectedLeaveCredit.leavetype }}</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-300">
                                        Used: {{ selectedLeaveCredit.used || 0 }} · Pending: {{ selectedLeaveCredit.pending || 0 }}
                                    </p>
                                </div>
                                <button type="button" @click="selectedLeaveCredit = null; step = 1"
                                    class="text-xs font-bold text-rose-600 dark:text-rose-400 hover:underline flex items-center gap-1 cursor-pointer">
                                    <i class="mdi mdi-pencil-outline text-xs"></i> Change Leave Type
                                </button>
                            </div>
                            <div v-if="selectedLeaveCredit.idleave !== 3 && selectedLeaveCredit.balance < totalDays"
                                class="flex items-center gap-2 p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 text-rose-600 dark:text-rose-300">
                                <i class="mdi mdi-alert-circle-outline text-base shrink-0"></i>
                                <span class="text-[11px] font-semibold">Insufficient leave credits. Balance: {{ selectedLeaveCredit.balance }} day(s).</span>
                            </div>
                        </div>

                        <!-- 3. Application-Specific Forms (Mirrors Mobile Form Components) -->
                        
                        <!-- Change Shift Form (cs) - Exact mobile ChangeShiftForm parity -->
                        <div v-if="selectedType === 'cs'"
                            class="rounded-2xl border border-blue-100 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden shadow-xs">
                            
                            <!-- 1. Section Header -->
                            <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-blue-50 dark:border-slate-700 bg-blue-50/40 dark:bg-slate-800/90">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-blue-500/15 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                        <i class="mdi mdi-repeat text-base"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 dark:text-white">Shift Change Setup</p>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">Set the new schedule for covered dates</p>
                                    </div>
                                </div>
                                <button type="button" @click="generateSchedule" :disabled="!startDate || isGenerating"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 disabled:opacity-50 disabled:cursor-not-allowed bg-blue-100 hover:bg-blue-200 dark:bg-blue-950/50 dark:hover:bg-blue-900/60 text-blue-600 dark:text-blue-400 text-[11px] font-semibold rounded-md transition-all shrink-0 cursor-pointer">
                                    <i class="mdi text-xs leading-none" :class="isGenerating ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                                    <span>{{ isGenerating ? 'Loading...' : 'Refresh' }}</span>
                                </button>
                            </div>

                            <!-- 2. Content Body -->
                            <div class="p-4">
                                <!-- Empty State -->
                                <div v-if="!generatedEvents.length"
                                    class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed border-blue-200 dark:border-slate-700 bg-blue-50/20 dark:bg-slate-850/60">
                                    <div v-if="isGenerating" class="flex flex-col items-center gap-2 py-2">
                                        <i class="mdi mdi-loading mdi-spin text-2xl text-blue-600 dark:text-blue-400"></i>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Loading schedule preview...</p>
                                    </div>
                                    <div v-else class="flex flex-col items-center">
                                        <div class="w-11 h-11 rounded-full bg-blue-500/15 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-2.5">
                                            <i class="mdi mdi-calendar-search text-xl"></i>
                                        </div>
                                        <p class="text-xs font-bold text-slate-800 dark:text-slate-100 mb-0.5">No shift comparison yet</p>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-400 max-w-[280px]">
                                            Tap <button type="button" @click="generateSchedule" class="font-bold text-blue-600 dark:text-blue-400 hover:underline cursor-pointer">Refresh</button> above to preview current vs. new shifts.
                                        </p>
                                    </div>
                                </div>

                                <!-- Active State with Schedule Preview -->
                                <div v-else class="space-y-3.5">
                                    <!-- Quick Shift / Apply to All Days Bar -->
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-xl border bg-blue-50/70 dark:bg-blue-950/20 border-blue-200 dark:border-blue-900/50">
                                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                            <div class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-2xs">
                                                <i class="mdi mdi-lightning-bolt text-sm"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs font-bold text-slate-800 dark:text-slate-100">
                                                    {{ generatedEvents.length > 1 ? 'Apply to All Days' : 'Quick Shift Selector' }}
                                                </p>
                                                <p class="text-[10.5px] text-slate-500 dark:text-slate-400 truncate">
                                                    {{ generatedEvents.length > 1 ? `Batch assign all ${generatedEvents.length} days at once` : 'Quickly set schedule for this date' }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="shrink-0">
                                            <button type="button" @click="toggleShiftDropdown('bulk', $event)"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-all shadow-xs active:scale-95 cursor-pointer">
                                                <i class="mdi mdi-calendar-sync text-sm"></i>
                                                <span>{{ newShift ? getShiftLabel(newShift) : 'Choose Shift' }}</span>
                                                <i class="mdi mdi-chevron-down text-sm transition-transform duration-200"
                                                    :class="{ 'rotate-180': activeDropdownId === 'bulk' }"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Configuration Progress Bar -->
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-semibold text-slate-600 dark:text-slate-300">Configuration Progress</span>
                                            <span class="font-bold text-slate-500 dark:text-slate-400">
                                                {{ configuredCount }}/{{ generatedEvents.length }} set ({{ configuredPercent }}%)
                                            </span>
                                        </div>
                                        <div class="h-1.5 rounded-full bg-slate-100 dark:bg-slate-700 overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-300"
                                                :class="configuredPercent === 100 ? 'bg-emerald-500' : 'bg-blue-600'"
                                                :style="{ width: `${configuredPercent}%` }"></div>
                                        </div>
                                    </div>

                                    <!-- Stacked Form Cards (Exact 3-Row Layout from Mobile) -->
                                    <div class="space-y-3">
                                        <div v-for="(ev, idx) in generatedEvents" :key="`${ev.date || ev.start}-${idx}`"
                                            class="rounded-xl border p-3.5 transition-all"
                                            :class="ev.isHoliday
                                                ? 'border-rose-300 dark:border-rose-900/60 bg-white dark:bg-slate-900/80'
                                                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/80'">
                                            
                                            <!-- Row 1: Date & Status Banner -->
                                            <div class="flex items-center justify-between gap-2 mb-3">
                                                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                                    <!-- Date Badge -->
                                                    <div class="w-9.5 h-9.5 rounded-lg flex flex-col items-center justify-center shrink-0 border"
                                                        :class="ev.isHoliday
                                                            ? 'bg-rose-50 dark:bg-rose-950/40 border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400'
                                                            : 'bg-blue-50 dark:bg-blue-950/40 border-blue-200 dark:border-blue-900/50 text-blue-600 dark:text-blue-400'">
                                                        <span class="text-[9px] font-bold uppercase leading-none">{{ ev.dayName }}</span>
                                                        <span class="text-sm font-extrabold leading-tight mt-0.5">{{ ev.dayNumber }}</span>
                                                    </div>

                                                    <!-- Date Info -->
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex items-center gap-1.5">
                                                            <span v-if="ev.isHoliday" class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                                                            <span class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">
                                                                {{ ev.dayName }}, {{ ev.date || ev.start }}
                                                            </span>
                                                        </div>
                                                        <span class="text-[11px] leading-tight block mt-0.5"
                                                            :class="ev.isHoliday ? 'text-rose-600 dark:text-rose-400 font-semibold' : 'text-slate-500 dark:text-slate-400'">
                                                            {{ ev.isHoliday ? (ev.holidayTitle || 'Holiday') : (ev.isRestDay ? 'Scheduled Off' : 'Active Work Day') }}
                                                        </span>
                                                    </div>
                                                </div>

                                                <!-- Status and Holiday Badges -->
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <div v-if="ev.isHoliday"
                                                        class="px-2 py-0.5 rounded-full bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 text-[10px] font-bold flex items-center gap-1 border border-rose-200/60 dark:border-rose-800/40">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                        <span>Holiday</span>
                                                    </div>

                                                    <div v-if="ev.newshift"
                                                        class="px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 text-[10px] font-bold flex items-center gap-1 border border-emerald-200/60 dark:border-emerald-800/40">
                                                        <i class="mdi mdi-check text-xs font-black"></i>
                                                        <span>Configured</span>
                                                    </div>
                                                    <div v-else
                                                        class="px-2 py-0.5 rounded-full bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 text-[10px] font-bold flex items-center gap-1 border border-amber-200/60 dark:border-amber-800/40">
                                                        <span>Needs Selection</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Side-by-Side: Current Schedule (Left) & Requested New Shift (Right) -->
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-start">
                                                <!-- Left Column: Current Schedule -->
                                                <div>
                                                    <div class="flex items-center justify-between mb-1.5 h-4">
                                                        <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                                                            Current Schedule
                                                        </span>
                                                        <div class="px-2 py-0.5 rounded border text-[9.5px] font-bold shrink-0"
                                                            :class="ev.isRestDay
                                                                ? 'bg-slate-100 dark:bg-slate-700 border-slate-200 dark:border-slate-600 text-slate-500 dark:text-slate-300'
                                                                : 'bg-white dark:bg-slate-700/50 border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200'">
                                                            {{ ev.isRestDay ? 'Off' : 'Active' }}
                                                        </div>
                                                    </div>

                                                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80 min-h-[50px]">
                                                        <div class="flex items-center min-w-0 flex-1 mr-2">
                                                            <div class="w-6.5 h-6.5 rounded-full bg-slate-200/70 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0 mr-2.5 text-xs">
                                                                <i class="mdi mdi-clock-outline"></i>
                                                            </div>
                                                            <div class="min-w-0 flex-1">
                                                                <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 truncate leading-tight">
                                                                    {{ ev.isRestDay ? 'Rest Day' : ev.title }}
                                                                </p>
                                                                <p class="text-[10px] text-slate-400 dark:text-slate-400 mt-0.5">
                                                                    {{ ev.isRestDay ? 'Scheduled Off' : 'Current assigned schedule' }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right Column: Requested New Shift * -->
                                                <div>
                                                    <div class="flex items-center justify-between mb-1.5 h-4">
                                                        <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                                                            Requested New Shift <span class="text-rose-500">*</span>
                                                        </span>
                                                        <button v-if="ev.newshift" type="button" @click.stop="ev.newshift = null"
                                                            class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-500 hover:text-rose-600 dark:text-rose-400 cursor-pointer">
                                                            <i class="mdi mdi-close text-xs leading-none"></i>
                                                            <span>Reset</span>
                                                        </button>
                                                    </div>

                                                    <div @click="toggleShiftDropdown(idx, $event)"
                                                        class="flex items-center justify-between p-2.5 rounded-lg border transition-all cursor-pointer select-none min-h-[50px]"
                                                        :class="ev.newshift
                                                            ? 'border-blue-500 dark:border-blue-500 bg-blue-50/70 dark:bg-blue-950/30'
                                                            : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 hover:border-blue-400 dark:hover:border-blue-500'">
                                                        <div class="flex items-center min-w-0 flex-1 mr-2">
                                                            <div class="w-6.5 h-6.5 rounded-full flex items-center justify-center shrink-0 mr-2.5 text-xs"
                                                                :class="ev.newshift
                                                                    ? 'bg-blue-600 text-white shadow-2xs'
                                                                    : 'bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400'">
                                                                <i class="mdi mdi-calendar-sync"></i>
                                                            </div>
                                                            <div class="min-w-0 flex-1">
                                                                <p class="text-xs font-bold truncate leading-tight"
                                                                    :class="ev.newshift ? 'text-blue-700 dark:text-blue-300' : 'text-slate-700 dark:text-slate-300'">
                                                                    {{ getShiftLabel(ev.newshift) }}
                                                                </p>
                                                                <p class="text-[10px] mt-0.5 truncate"
                                                                    :class="ev.newshift ? 'text-blue-600/80 dark:text-blue-400/80' : 'text-slate-400 dark:text-slate-500'">
                                                                    {{ getShiftHours(ev.newshift) || 'Choose from available company shifts' }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <i class="mdi mdi-chevron-down text-slate-400 text-sm shrink-0 transition-transform duration-200"
                                                            :class="{ 'rotate-180 text-blue-600': activeDropdownId === idx }"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Attendance Adjustment Form (aa) -->
                        <div v-else-if="selectedType === 'aa'"
                            class="rounded-2xl border border-cyan-100 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden shadow-xs">
                            
                            <!-- Header (Mirrors mobile AttendanceAdjustmentForm header) -->
                            <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-cyan-50 dark:border-slate-700 bg-cyan-50/40 dark:bg-slate-800/90">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-cyan-100 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
                                        <i class="mdi mdi-clock-outline text-base"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 dark:text-white leading-tight">Time Log Correction</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">Set the actual time in / out for each day</p>
                                    </div>
                                </div>
                                <button type="button" @click="generateAaSchedule" :disabled="!startDate || isGeneratingAa"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 hover:bg-cyan-100 dark:hover:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800/60 text-xs font-semibold shadow-2xs transition-all shrink-0 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                    <i class="mdi text-xs leading-none" :class="isGeneratingAa ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                                    <span>{{ isGeneratingAa ? 'Loading...' : 'Refresh' }}</span>
                                </button>
                            </div>

                            <div class="p-4">
                                <!-- Empty State -->
                                <div v-if="!showAaTable || aaEvents.length === 0"
                                    class="flex flex-col items-center justify-center text-center py-8 px-4 rounded-xl border border-dashed border-cyan-200 dark:border-slate-700 bg-cyan-50/20 dark:bg-slate-850/60">
                                    <div class="w-10 h-10 rounded-full bg-cyan-100 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400 flex items-center justify-center mb-2">
                                        <i class="mdi mdi-clock-alert-outline text-xl"></i>
                                    </div>
                                    <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                                        {{ isGeneratingAa ? 'Loading schedule preview...' : 'No attendance logs found for selected dates' }}
                                    </p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 max-w-65">
                                        {{ isGeneratingAa ? 'Fetching shift records from server...' : 'Pick a date range above, then tap Refresh to preview schedule.' }}
                                    </p>
                                </div>

                                <!-- Skeleton Loading -->
                                <div v-else-if="isGeneratingAa" class="space-y-3">
                                    <div v-for="n in 3" :key="n" class="h-28 rounded-xl bg-slate-100 dark:bg-slate-700/60 animate-pulse"></div>
                                </div>

                                <!-- Day Cards List (Exact layout matching mobile AttendanceAdjustmentForm) -->
                                <div v-else class="space-y-3">
                                    <div v-for="(ev, idx) in aaEvents" :key="`${ev.date || ev.start}-${idx}`"
                                        class="rounded-xl border p-3.5 transition-all"
                                        :class="ev.isHoliday
                                            ? 'border-rose-300 dark:border-rose-900/60 bg-white dark:bg-slate-900/80'
                                            : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/80'">
                                        
                                        <!-- Row 1: Date & Net Hours -->
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                                <!-- Date Badge -->
                                                <div class="w-9.5 h-9.5 rounded-lg flex flex-col items-center justify-center shrink-0 border"
                                                    :class="ev.isHoliday
                                                        ? 'bg-rose-50 dark:bg-rose-950/40 border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400'
                                                        : 'bg-cyan-50 dark:bg-cyan-950/40 border-cyan-200 dark:border-cyan-900/50 text-cyan-600 dark:text-cyan-400'">
                                                    <span class="text-[9px] font-bold uppercase leading-none">{{ ev.dayName }}</span>
                                                    <span class="text-sm font-extrabold leading-tight mt-0.5">{{ ev.dayNumber }}</span>
                                                </div>

                                                <!-- Date Info -->
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <span v-if="ev.isHoliday" class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                                                        <span class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">
                                                            {{ ev.dayName }}, {{ ev.date || ev.start }}
                                                        </span>
                                                    </div>
                                                    <span class="text-[11px] leading-tight block mt-0.5"
                                                        :class="ev.isHoliday ? 'text-rose-600 dark:text-rose-400 font-semibold' : 'text-slate-500 dark:text-slate-400'">
                                                        {{ ev.isHoliday ? (ev.holidayTitle || 'Holiday') : (ev.title || 'Work Day') }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Badges: Holiday & Net Hours Pill -->
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <span v-if="ev.isHoliday"
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-900/50">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                    <span>Holiday</span>
                                                </span>

                                                <!-- Net Hours Pill -->
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold text-cyan-600 dark:text-cyan-400 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                                                    {{ formatNetHours(ev) }}h Net
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Row 2: Interactive Selectable Time Buttons -->
                                        <div class="grid grid-cols-2 gap-3">
                                            <!-- Time In Button Box -->
                                            <div>
                                                <label class="text-[11px] font-medium text-slate-500 dark:text-slate-400 block mb-1">Time In</label>
                                                <button type="button"
                                                    @click="openTimePicker(idx, 'timein')"
                                                    class="w-full flex items-center justify-between h-[42px] px-3 rounded-xl border transition-all cursor-pointer select-none text-left"
                                                    :class="ev.timein
                                                        ? 'border-cyan-300 dark:border-cyan-800/80 bg-cyan-50/50 dark:bg-slate-900 text-slate-800 dark:text-white'
                                                        : 'border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/80 text-slate-400 hover:border-cyan-400'">
                                                    <div class="flex items-center gap-2 min-w-0 flex-1">
                                                        <i class="mdi mdi-clock-outline text-sm leading-none shrink-0"
                                                            :class="ev.timein ? 'text-cyan-600 dark:text-cyan-400' : 'text-slate-400'"></i>
                                                        <span class="font-mono text-xs truncate"
                                                            :class="ev.timein ? 'font-bold text-slate-800 dark:text-slate-100' : 'font-medium text-slate-400'">
                                                            {{ ev.timein ? formatTime12(ev.timein) : 'Select Time' }}
                                                        </span>
                                                    </div>
                                                    <i class="mdi mdi-chevron-down text-slate-400 text-sm shrink-0 ml-1"></i>
                                                </button>
                                            </div>

                                            <!-- Time Out Button Box -->
                                            <div>
                                                <label class="text-[11px] font-medium text-slate-500 dark:text-slate-400 block mb-1">Time Out</label>
                                                <button type="button"
                                                    @click="openTimePicker(idx, 'timeout')"
                                                    class="w-full flex items-center justify-between h-[42px] px-3 rounded-xl border transition-all cursor-pointer select-none text-left"
                                                    :class="ev.timeout
                                                        ? 'border-amber-300 dark:border-amber-800/80 bg-amber-50/40 dark:bg-slate-900 text-slate-800 dark:text-white'
                                                        : 'border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/80 text-slate-400 hover:border-amber-400'">
                                                    <div class="flex items-center gap-2 min-w-0 flex-1">
                                                        <i class="mdi mdi-clock-outline text-sm leading-none shrink-0"
                                                            :class="ev.timeout ? 'text-amber-500' : 'text-slate-400'"></i>
                                                        <span class="font-mono text-xs truncate"
                                                            :class="ev.timeout ? 'font-bold text-slate-800 dark:text-slate-100' : 'font-medium text-slate-400'">
                                                            {{ ev.timeout ? formatTime12(ev.timeout) : 'Select Time' }}
                                                        </span>
                                                    </div>
                                                    <i class="mdi mdi-chevron-down text-slate-400 text-sm shrink-0 ml-1"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Overtime Form (ot) -->
                        <div v-else-if="selectedType === 'ot'"
                            class="rounded-2xl border border-amber-100 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden shadow-xs">
                            <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-amber-50 dark:border-slate-700 bg-amber-50/40 dark:bg-slate-800/90">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                                        <i class="mdi mdi-account-clock-outline text-lg"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 dark:text-white">Overtime Computation</p>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-300 truncate">Expected hours beyond regular shift</p>
                                    </div>
                                </div>
                                <button type="button" @click="generateOtSchedule" :disabled="!startDate || isGeneratingOt || totalDays > 1"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 disabled:opacity-50 disabled:cursor-not-allowed bg-amber-600 hover:bg-amber-700 text-white text-[11px] font-bold rounded-xl shadow-xs transition-all shrink-0 cursor-pointer">
                                    <i class="mdi text-sm leading-none" :class="isGeneratingOt ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                                    <span>{{ isGeneratingOt ? 'Loading...' : 'Generate' }}</span>
                                </button>
                            </div>

                            <div class="p-4">
                                <div v-if="!showOtSummary || otError"
                                    class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed"
                                    :class="otError ? 'border-rose-200 dark:border-rose-900/60 bg-rose-50/60 dark:bg-rose-950/30' : 'border-amber-200 dark:border-slate-700 bg-amber-50/20 dark:bg-slate-850/60'">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center mb-2"
                                        :class="otError ? 'bg-rose-100 dark:bg-rose-950/50 text-rose-500' : 'bg-amber-100 dark:bg-amber-950/50 text-amber-600'">
                                        <i class="mdi text-xl" :class="otError ? 'mdi-alert-circle-outline' : 'mdi-calendar-search'"></i>
                                    </div>
                                    <p class="text-xs font-bold" :class="otError ? 'text-rose-600 dark:text-rose-400' : 'text-slate-700 dark:text-slate-300'">
                                        {{ otError || 'No overtime summary yet' }}
                                    </p>
                                    <p v-if="!otError" class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-0.5 max-w-[260px]">
                                        Tap <strong>Generate</strong> to compute expected overtime from regular shift and logs.
                                    </p>
                                </div>

                                <div v-else-if="isGeneratingOt" class="h-20 rounded-xl bg-slate-100 dark:bg-slate-700/60 animate-pulse"></div>

                                <div v-else-if="otEvent" class="space-y-3">
                                    <div class="grid grid-cols-3 gap-2.5">
                                        <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-700/60 border border-slate-200/80 dark:border-slate-600">
                                            <p class="text-[8px] font-extrabold uppercase text-slate-400 dark:text-slate-400 tracking-wide mb-0.5">Shift</p>
                                            <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ otEvent.title }}</p>
                                        </div>
                                        <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-700/60 border border-slate-200/80 dark:border-slate-600">
                                            <p class="text-[8px] font-extrabold uppercase text-slate-400 dark:text-slate-400 tracking-wide mb-0.5">Reference Time</p>
                                            <p class="text-xs font-bold text-slate-800 dark:text-slate-100 font-mono">{{ formatTimeDisplay(otEvent.stime) }} – {{ formatTimeDisplay(otEvent.etime) }}</p>
                                        </div>
                                        <div class="p-2.5 rounded-xl border"
                                            :class="otPlanHours < 1
                                                ? 'bg-rose-50/60 dark:bg-rose-950/40 border-rose-200/70 dark:border-rose-800/60'
                                                : 'bg-amber-50/60 dark:bg-amber-950/40 border-amber-200/70 dark:border-amber-800/60'">
                                            <p class="text-[8px] font-extrabold uppercase tracking-wide mb-0.5" :class="otPlanHours < 1 ? 'text-rose-500' : 'text-amber-600 dark:text-amber-400'">Est. OT Hours</p>
                                            <p class="text-xs font-black font-mono" :class="otPlanHours < 1 ? 'text-rose-700 dark:text-rose-300' : 'text-amber-700 dark:text-amber-300'">+{{ otPlanHours }}h</p>
                                        </div>
                                    </div>

                                    <div v-if="otPlanHours < 1" class="flex items-start gap-2 p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 text-rose-600 dark:text-rose-300">
                                        <i class="mdi mdi-alert-circle-outline text-base shrink-0 mt-0.5"></i>
                                        <span class="text-[11px] font-semibold">Overtime must be at least 1 hour beyond regular shift hours.</span>
                                    </div>
                                    <p v-else class="text-[10px] text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                        <i class="mdi mdi-information-outline"></i>
                                        Final overtime hours are recomputed from actual time logs upon submission.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Official Business Trip Form (obt) -->
                        <div v-else-if="selectedType === 'obt'" class="space-y-3">
                            <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs space-y-2">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">Trip Classification</label>
                                <c-select v-model="obtTripType" :options="obtTripTypeOptions" placeholder="Select trip classification..." searchable class="w-full text-xs" />
                            </div>

                            <div class="rounded-2xl border border-purple-100 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden shadow-xs">
                                <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-purple-50 dark:border-slate-700 bg-purple-50/40 dark:bg-slate-800/90">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                                            <i class="mdi mdi-briefcase-outline text-lg"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-900 dark:text-white">Itinerary Schedule</p>
                                            <p class="text-[10.5px] text-slate-500 dark:text-slate-300 truncate">Confirm the covered period for each day</p>
                                        </div>
                                    </div>
                                    <button type="button" @click="generateObtSchedule" :disabled="!startDate || isGeneratingObt"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 disabled:opacity-50 disabled:cursor-not-allowed bg-purple-600 hover:bg-purple-700 text-white text-[11px] font-bold rounded-xl shadow-xs transition-all shrink-0 cursor-pointer">
                                        <i class="mdi text-sm leading-none" :class="isGeneratingObt ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                                        <span>{{ isGeneratingObt ? 'Loading...' : 'Generate' }}</span>
                                    </button>
                                </div>

                                <div class="p-4">
                                    <div v-if="!showObtTable"
                                        class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed border-purple-200 dark:border-slate-700 bg-purple-50/20 dark:bg-slate-850/60">
                                        <div class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 flex items-center justify-center mb-2">
                                            <i class="mdi mdi-calendar-search text-xl"></i>
                                        </div>
                                        <p class="text-xs font-bold text-slate-800 dark:text-slate-200">No trip schedule yet</p>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-0.5 max-w-[260px]">
                                            Pick a date range above, then tap <strong>Generate</strong> to set covered period.
                                        </p>
                                    </div>

                                    <div v-else-if="isGeneratingObt" class="space-y-2">
                                        <div v-for="n in 3" :key="n" class="h-14 rounded-xl bg-slate-100 dark:bg-slate-700/60 animate-pulse"></div>
                                    </div>

                                    <div v-else class="space-y-2 max-h-60 overflow-y-auto pr-0.5 scrollbar">
                                        <div v-for="(ev, idx) in obtEvents" :key="idx"
                                            class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                                            <div class="flex flex-col items-center justify-center w-11 h-11 rounded-xl bg-purple-600 text-white shrink-0 shadow-2xs">
                                                <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
                                                <span class="text-sm font-black leading-tight">{{ ev.start ? ev.start.split('T')[0].split(' ')[0].split('-').pop() : '' }}</span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ ev.title }}</p>
                                                <p class="text-[10.5px] font-bold mt-0.5 font-mono text-purple-600 dark:text-purple-400">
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

                        <!-- Leave Breakdown Form (leave) -->
                        <div v-else-if="selectedType === 'leave'"
                            class="rounded-2xl border border-rose-100 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden shadow-xs">
                            <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-rose-50 dark:border-slate-700 bg-rose-50/40 dark:bg-slate-800/90">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                                        <i class="mdi mdi-calendar-blank-outline text-lg"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 dark:text-white">Leave Breakdown</p>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-300 truncate">Confirm covered period for each day</p>
                                    </div>
                                </div>
                                <button type="button" @click="generateLeaveSchedule" :disabled="!startDate || isGeneratingLeave"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 disabled:opacity-50 disabled:cursor-not-allowed bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold rounded-xl shadow-xs transition-all shrink-0 cursor-pointer">
                                    <i class="mdi text-sm leading-none" :class="isGeneratingLeave ? 'mdi-loading mdi-spin' : 'mdi-refresh'"></i>
                                    <span>{{ isGeneratingLeave ? 'Loading...' : 'Generate' }}</span>
                                </button>
                            </div>

                            <div class="p-4">
                                <div v-if="!showLeaveTable"
                                    class="flex flex-col items-center justify-center text-center py-6 px-4 rounded-xl border border-dashed border-rose-200 dark:border-slate-700 bg-rose-50/20 dark:bg-slate-850/60">
                                    <div class="w-10 h-10 rounded-full bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-2">
                                        <i class="mdi mdi-calendar-search text-xl"></i>
                                    </div>
                                    <p class="text-xs font-bold text-slate-800 dark:text-slate-200">No leave schedule yet</p>
                                    <p class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-0.5 max-w-[260px]">
                                        Tap <strong>Generate</strong> to confirm the covered period per day.
                                    </p>
                                </div>

                                <div v-else-if="isGeneratingLeave" class="space-y-2">
                                    <div v-for="n in 3" :key="n" class="h-14 rounded-xl bg-slate-100 dark:bg-slate-700/60 animate-pulse"></div>
                                </div>

                                <div v-else class="space-y-2 max-h-56 overflow-y-auto pr-0.5 scrollbar">
                                    <div v-for="(ev, idx) in leaveEvents" :key="idx"
                                        class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                                        <div class="flex flex-col items-center justify-center w-11 h-11 rounded-xl bg-rose-600 text-white shrink-0 shadow-2xs">
                                            <span class="text-[8px] font-bold uppercase leading-none">{{ dayNameOf(ev.start) }}</span>
                                            <span class="text-sm font-black leading-tight">{{ ev.start ? ev.start.split('T')[0].split(' ')[0].split('-').pop() : '' }}</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ ev.title }}</p>
                                            <p class="text-[10.5px] font-bold mt-0.5 font-mono text-rose-600 dark:text-rose-400">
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

                        <!-- 4. Reason / Justification Section (App-Tailored with Quick Chips) -->
                        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0"
                                        :style="{ backgroundColor: `${activeAccentColor}18`, color: activeAccentColor }">
                                        <i class="mdi mdi-text-box-outline text-base"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Reason / Justification</span>
                                </div>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                                    Required (Min 5 chars)
                                </span>
                            </div>

                            <!-- Quick Reason Suggestion Chips (Mobile Ergonomic UX) -->
                            <div class="flex flex-wrap gap-1.5">
                                <button v-for="chip in quickReasonChips" :key="chip" type="button"
                                    @click="reason = chip"
                                    class="px-2.5 py-1 rounded-full text-[11px] font-medium border transition-all cursor-pointer"
                                    :class="reason === chip
                                        ? 'border-transparent text-white font-bold shadow-xs'
                                        : 'border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-slate-300 dark:hover:border-slate-500 bg-slate-50 dark:bg-slate-700/60'"
                                    :style="reason === chip ? { backgroundColor: activeAccentColor } : {}">
                                    {{ chip }}
                                </button>
                            </div>

                            <!-- Textarea -->
                            <textarea v-model="reason" rows="3"
                                class="w-full px-3.5 py-2.5 bg-slate-50/80 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:bg-white dark:focus:bg-slate-900 focus:ring-2 transition-all resize-none shadow-xs"
                                placeholder="Briefly describe the reason for this application..."></textarea>

                            <!-- Counter & Guidance -->
                            <div class="flex items-center justify-between pt-0.5 text-[11px]">
                                <span class="text-slate-500 dark:text-slate-400">Provide sufficient context for supervisor approval.</span>
                                <span class="font-semibold transition-colors"
                                    :class="reason.trim().length >= 5 ? 'font-bold' : 'text-slate-400 dark:text-slate-500'"
                                    :style="reason.trim().length >= 5 ? { color: activeAccentColor } : {}">
                                    {{ reason.trim().length }} chars
                                </span>
                            </div>
                        </div>

                        <!-- 5. Supporting Attachment Section (Hidden for Change Shift and Overtime, Mirrors Mobile) -->
                        <div v-if="selectedType !== 'cs' && selectedType !== 'ot'"
                            class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                                        <i class="mdi mdi-paperclip text-base"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Supporting Attachment</span>
                                </div>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                                    Optional
                                </span>
                            </div>

                            <!-- Attached State Card -->
                            <div v-if="attachment"
                                class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/60 border border-slate-200 dark:border-slate-600">
                                <div class="flex items-center gap-2.5 min-w-0 flex-1 mr-2">
                                    <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                                        <i class="mdi mdi-file-document-outline text-lg"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ attachment.name }}</p>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-400">{{ (attachment.size / 1024).toFixed(1) }} KB · Attached</p>
                                    </div>
                                </div>
                                <button type="button" @click="attachment = null"
                                    class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-500 flex items-center justify-center transition-colors cursor-pointer"
                                    title="Remove file">
                                    <i class="mdi mdi-trash-can-outline text-base"></i>
                                </button>
                            </div>

                            <!-- Empty Upload Dropzone -->
                            <label v-else
                                class="flex items-center gap-3.5 px-4 py-3 bg-slate-50/50 dark:bg-slate-900/60 border-2 border-dashed border-slate-200 dark:border-slate-700 hover:border-slate-400 dark:hover:border-slate-500 rounded-xl cursor-pointer transition-all group">
                                <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 dark:text-slate-400 group-hover:scale-105 transition-transform shrink-0">
                                    <i class="mdi mdi-cloud-upload-outline text-xl"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-700 dark:text-slate-200">
                                        Click or drop file to upload
                                    </p>
                                    <p class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-0.5">
                                        Supports PDF, JPG, PNG up to 5MB
                                    </p>
                                </div>
                                <input type="file" accept="image/*,application/pdf" class="hidden" @change="handleFileChange" />
                            </label>
                        </div>
                    </div>
                </Transition>
            </div>

            <!-- ── Actions Footer ─────────────────────────── -->
            <div class="flex items-center justify-between gap-3 px-6 py-4 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shrink-0">
                <button v-if="step === 2" @click="step = 1" type="button"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-all cursor-pointer">
                    <i class="mdi mdi-arrow-left text-sm leading-none"></i>
                    <span>Back to Types</span>
                </button>

                <div class="flex items-center gap-2.5 ml-auto">
                    <button @click="handleCancel" type="button"
                        class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer">
                        Cancel
                    </button>
                    <button v-if="step === 2" @click="handleProceed" type="button" :disabled="isProceedDisabled"
                        class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-extrabold rounded-xl transition-all shadow-md active:scale-95 cursor-pointer text-white"
                        :class="isProceedDisabled
                            ? 'bg-slate-200 dark:bg-slate-800 text-slate-400 dark:text-slate-500 cursor-not-allowed shadow-none'
                            : `bg-gradient-to-r ${activeGradientClass} hover:opacity-95 shadow-sm`">
                        <i class="mdi mdi-send text-sm leading-none"></i>
                        <span>Submit Application</span>
                    </button>
                </div>
            </div>
        </div>
    </Modal>

    <!-- Shift Selection Dropdown (Anchored directly to clicked design) -->
    <Teleport to="body">
        <div
            v-if="activeDropdownId !== null"
            ref="dropdownRef"
            class="fixed z-[99999] bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-2xl overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-150"
            :style="dropdownStyle"
            @click.stop
        >
            <!-- Dropdown Header / Search -->
            <div class="p-2 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/80">
                <div class="relative flex items-center">
                    <i class="mdi mdi-magnify absolute left-2.5 text-slate-400 dark:text-slate-500 text-sm pointer-events-none"></i>
                    <input
                        ref="dropdownSearchInput"
                        v-model="shiftDropdownSearch"
                        type="text"
                        placeholder="Search shift by name or time..."
                        class="w-full pl-8 pr-7 py-1.5 text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-hidden focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all"
                    />
                    <button
                        v-if="shiftDropdownSearch"
                        type="button"
                        @click="shiftDropdownSearch = ''"
                        class="absolute right-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                    >
                        <i class="mdi mdi-close-circle text-xs leading-none"></i>
                    </button>
                </div>
            </div>

            <!-- Shift Options Scrollable List -->
            <div class="max-h-60 overflow-y-auto overscroll-contain p-1.5 space-y-1 scrollbar" @scroll.stop>
                <div
                    v-for="opt in filteredShiftDropdownOptions"
                    :key="opt.id"
                    @click="selectShiftFromDropdown(opt.id)"
                    class="flex items-center justify-between gap-2.5 px-3 py-2 rounded-lg cursor-pointer transition-all select-none"
                    :class="isOptionActive(opt.id)
                        ? 'bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 font-bold border border-blue-200 dark:border-blue-800/80 shadow-2xs'
                        : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 border border-transparent'"
                >
                    <div class="min-w-0 flex-1">
                        <p class="text-xs truncate leading-tight" :class="isOptionActive(opt.id) ? 'font-bold' : 'font-medium'">
                            {{ opt.name }}
                        </p>
                        <p v-if="opt.time_in && opt.time_out" class="text-[10.5px] mt-0.5 flex items-center gap-1"
                            :class="isOptionActive(opt.id) ? 'text-blue-600 dark:text-blue-400' : 'text-slate-400 dark:text-slate-400'">
                            <i class="mdi mdi-clock-outline text-[11px] leading-none"></i>
                            <span>{{ formatTimeDisplay(opt.time_in) }} – {{ formatTimeDisplay(opt.time_out) }}</span>
                        </p>
                        <p v-else class="text-[10.5px] text-slate-400 dark:text-slate-400 mt-0.5 flex items-center gap-1">
                            <i class="mdi mdi-bed-clock text-[11px] leading-none"></i>
                            <span>Scheduled Off</span>
                        </p>
                    </div>

                    <div v-if="isOptionActive(opt.id)" class="w-5 h-5 rounded-full bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-2xs">
                        <i class="mdi mdi-check text-xs font-black"></i>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="filteredShiftDropdownOptions.length === 0" class="py-5 text-center flex flex-col items-center justify-center">
                    <i class="mdi mdi-magnify text-slate-400 text-lg mb-1"></i>
                    <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">No shifts found</p>
                    <p class="text-[10px] text-slate-400">Try searching another term</p>
                </div>
            </div>
        </div>
    </Teleport>

    <!-- Interactive Time Picker Modal (Mirrors Mobile TimePickerModal.tsx) -->
    <Teleport to="body">
        <div v-if="timePickerConfig.visible"
            class="fixed inset-0 z-99999 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs animate-in fade-in duration-150"
            @click.self="closeTimePicker">
            
            <div class="w-full max-w-sm bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl overflow-hidden flex flex-col p-5 animate-in zoom-in-95 duration-150"
                @click.stop>
                
                <!-- Header -->
                <div class="flex items-center justify-between gap-3 mb-3.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9.5 h-9.5 rounded-xl flex items-center justify-center shrink-0 border"
                            :class="timePickerConfig.targetType === 'timeout'
                                ? 'bg-amber-50 dark:bg-amber-950/40 border-amber-200 dark:border-amber-900/50 text-amber-600 dark:text-amber-400'
                                : 'bg-cyan-50 dark:bg-cyan-950/40 border-cyan-200 dark:border-cyan-900/50 text-cyan-600 dark:text-cyan-400'">
                            <i class="mdi mdi-clock-outline text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                                {{ timePickerConfig.title }}
                            </h4>
                            <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                                {{ timePickerConfig.dateLabel || 'Choose exact schedule hour & minute' }}
                            </p>
                        </div>
                    </div>
                    <button type="button" @click="closeTimePicker"
                        class="w-7 h-7 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                        <i class="mdi mdi-close text-base leading-none"></i>
                    </button>
                </div>

                <!-- Big Time Display Card with AM/PM Toggle -->
                <div class="bg-slate-50 dark:bg-slate-950/80 border border-slate-200 dark:border-slate-800 rounded-xl p-3.5 flex flex-col items-center justify-center mb-3">
                    <div class="flex items-center gap-3.5">
                        <span class="text-3xl font-extrabold font-mono tracking-wider text-slate-900 dark:text-white">
                            {{ String(selectedHour).padStart(2, '0') }}:{{ String(selectedMinute).padStart(2, '0') }}
                        </span>

                        <!-- AM / PM Pill Toggle -->
                        <div class="flex flex-col gap-1 p-1 bg-slate-200/80 dark:bg-slate-800 rounded-lg">
                            <button type="button"
                                @click="selectedAmPm = 'AM'"
                                class="px-2.5 py-0.5 rounded-md text-[11px] font-black transition-all cursor-pointer"
                                :class="selectedAmPm === 'AM'
                                    ? (timePickerConfig.targetType === 'timeout' ? 'bg-amber-500 text-white shadow-2xs' : 'bg-cyan-600 text-white shadow-2xs')
                                    : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200'">
                                AM
                            </button>
                            <button type="button"
                                @click="selectedAmPm = 'PM'"
                                class="px-2.5 py-0.5 rounded-md text-[11px] font-black transition-all cursor-pointer"
                                :class="selectedAmPm === 'PM'
                                    ? (timePickerConfig.targetType === 'timeout' ? 'bg-amber-500 text-white shadow-2xs' : 'bg-cyan-600 text-white shadow-2xs')
                                    : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200'">
                                PM
                            </button>
                        </div>
                    </div>
                    <span class="text-[11px] font-medium text-slate-400 dark:text-slate-500 mt-2">
                        24-Hour Format: <strong :class="timePickerConfig.targetType === 'timeout' ? 'text-amber-500' : 'text-cyan-600 dark:text-cyan-400'">{{ timePickerTime24 }}</strong>
                    </span>
                </div>

                <!-- Quick Presets -->
                <div class="mb-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 block mb-1.5">
                        Quick Presets
                    </span>
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar">
                        <button v-for="p in timePickerPresets" :key="p.label"
                            type="button"
                            @click="setTimePreset(p.h, p.m, p.ap)"
                            class="px-2.5 py-1 rounded-lg border text-xs font-semibold whitespace-nowrap transition-all cursor-pointer shrink-0"
                            :class="(selectedHour === p.h && selectedMinute === p.m && selectedAmPm === p.ap)
                                ? (timePickerConfig.targetType === 'timeout'
                                    ? 'bg-amber-50 dark:bg-amber-950/50 border-amber-300 dark:border-amber-800 text-amber-700 dark:text-amber-300 font-bold'
                                    : 'bg-cyan-50 dark:bg-cyan-950/50 border-cyan-300 dark:border-cyan-800 text-cyan-700 dark:text-cyan-300 font-bold')
                                : 'bg-slate-50 dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:border-slate-300'">
                            {{ p.label }}
                        </button>
                    </div>
                </div>

                <!-- Hour Selector (1 - 12) -->
                <div class="mb-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 block mb-1.5">
                        Hour ({{ String(selectedHour).padStart(2, '0') }})
                    </span>
                    <div class="grid grid-cols-6 gap-1.5">
                        <button v-for="h in timePickerHours" :key="h"
                            type="button"
                            @click="selectedHour = h"
                            class="py-1.5 rounded-lg border text-xs font-bold transition-all cursor-pointer text-center"
                            :class="selectedHour === h
                                ? (timePickerConfig.targetType === 'timeout'
                                    ? 'bg-amber-500 text-white border-amber-500 shadow-2xs'
                                    : 'bg-cyan-600 text-white border-cyan-600 shadow-2xs')
                                : 'bg-slate-50 dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:border-slate-300'">
                            {{ String(h).padStart(2, '0') }}
                        </button>
                    </div>
                </div>

                <!-- Minute Selector & Stepper -->
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                            Minute ({{ String(selectedMinute).padStart(2, '0') }})
                        </span>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="adjustPickerMinute(-1)"
                                class="w-5 h-5 rounded flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 cursor-pointer">
                                <i class="mdi mdi-minus text-xs"></i>
                            </button>
                            <button type="button" @click="adjustPickerMinute(1)"
                                class="w-5 h-5 rounded flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 cursor-pointer">
                                <i class="mdi mdi-plus text-xs"></i>
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-6 gap-1.5">
                        <button v-for="m in timePickerMinuteChips" :key="m"
                            type="button"
                            @click="selectedMinute = m"
                            class="py-1.5 rounded-lg border text-xs font-bold transition-all cursor-pointer text-center"
                            :class="selectedMinute === m
                                ? (timePickerConfig.targetType === 'timeout'
                                    ? 'bg-amber-500 text-white border-amber-500 shadow-2xs'
                                    : 'bg-cyan-600 text-white border-cyan-600 shadow-2xs')
                                : 'bg-slate-50 dark:bg-slate-800/80 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:border-slate-300'">
                            {{ String(m).padStart(2, '0') }}
                        </button>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="closeTimePicker"
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all cursor-pointer">
                        Cancel
                    </button>
                    <button type="button" @click="confirmTimePicker"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white transition-all shadow-xs active:scale-95 cursor-pointer"
                        :class="timePickerConfig.targetType === 'timeout'
                            ? 'bg-amber-500 hover:bg-amber-600'
                            : 'bg-cyan-600 hover:bg-cyan-700'">
                        <i class="mdi mdi-check text-sm leading-none"></i>
                        <span>Confirm Time</span>
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue';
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

// Quick Reason Suggestion Chips matching Mobile App
const quickReasonChips = [
    'Personal Errand',
    'Emergency Situation',
    'Medical Appointment',
    'Transportation Issue',
    'Family Matter',
];

// Computed Colors & Gradients for current selection
const activeAccentColor = computed(() => {
    if (isManager.value) return '#DC2626';
    switch (selectedType.value) {
        case 'cs': return '#2563EB';
        case 'aa': return '#0891B2';
        case 'ot': return '#D97706';
        case 'obt': return '#8B5CF6';
        case 'leave': return '#DC2626';
        default: return '#2563EB';
    }
});

const activeGradientClass = computed(() => {
    if (isManager.value) return 'from-red-600 to-rose-600';
    switch (selectedType.value) {
        case 'cs': return 'from-[#2563EB] to-[#3B82F6]';
        case 'aa': return 'from-[#0891B2] to-[#22D3EE]';
        case 'ot': return 'from-[#CB793A] to-[#D97706]';
        case 'obt': return 'from-[#8B5CF6] to-[#A78BFA]';
        case 'leave': return 'from-[#DC2626] to-[#F87171]';
        default: return 'from-[#2563EB] to-[#3B82F6]';
    }
});

const readableDateRange = computed(() => {
    if (!startDate.value) return '';
    const formatReadable = (str: string) => {
        try {
            const parts = str.split('-');
            if (parts.length === 3) {
                const d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
                return d.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: '2-digit', year: 'numeric' });
            }
        } catch {}
        return str;
    };
    if (selectedType.value === 'ot' || !endDate.value || startDate.value === endDate.value) {
        return formatReadable(startDate.value);
    }
    return `${formatReadable(startDate.value)} → ${formatReadable(endDate.value)}`;
});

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

        const rawEvents = res.generated_events || [];
        const dayNames = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];

        generatedEvents.value = rawEvents.map((ev: any) => {
            const dateStr = ev.start || ev.date || startDate.value;
            const d = new Date(`${dateStr}T00:00:00`);
            const dayOfWeek = isNaN(d.getDay()) ? 0 : d.getDay();
            const dd = isNaN(d.getDate()) ? dateStr.slice(-2) : String(d.getDate()).padStart(2, '0');
            const isRest = (ev.title || '').toLowerCase().includes('rest') || ev.className === 'bg-success-subtle';
            const isHoliday = ev.h_flag === 1 || !!ev.h_flag;

            return {
                ...ev,
                date: dateStr,
                dayName: dayNames[dayOfWeek],
                dayNumber: dd,
                title: ev.title || (isRest ? 'Rest Day' : 'Regular Shift'),
                isRestDay: isRest,
                isHoliday: isHoliday,
                holidayTitle: ev.description || (isHoliday ? 'Holiday' : null),
                newshift: ev.newshift ?? (newShift.value ? newShift.value : null),
                idpayperiod: ev.idpayperiod,
                idshift: ev.idshift,
                oldshift: ev.oldshift ?? ev.idshift,
                start: ev.start || dateStr,
                end: ev.end || dateStr,
            };
        });

        if (res.shifts?.length) apiShiftOptions.value = res.shifts;
        if (newShift.value) {
            generatedEvents.value.forEach((ev) => { ev.newshift = newShift.value; });
        }
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate schedule.');
    } finally {
        isGenerating.value = false;
    }
}

function handleMasterShiftChange(val: any) {
    newShift.value = val;
    if (generatedEvents.value.length) {
        generatedEvents.value.forEach((ev) => { ev.newshift = val; });
    } else {
        generateSchedule();
    }
}

// Missed Logs / Attendance Adjustment (aa) Fields
const aaEvents = ref<any[]>([]);
const isGeneratingAa = ref(false);
const showAaTable = ref(false);

function formatTime12(t24?: string) {
    if (!t24 || !t24.includes(':')) return 'Select time';
    const parts = t24.split(':').map(Number);
    const h = parts[0];
    const m = parts[1];
    if (isNaN(h) || isNaN(m)) return t24;
    const ampm = h >= 12 ? 'PM' : 'AM';
    const h12 = h % 12 === 0 ? 12 : h % 12;
    return `${String(h12).padStart(2, '0')}:${String(m).padStart(2, '0')} ${ampm}`;
}

// Calculates net hours deducting 1-hour lunch break if gross hours > 5 (matching mobile exactly)
function aaHours(ev: any) {
    if (!ev?.timein || !ev?.timeout) return '0.00';
    const [ih, im] = String(ev.timein).split(':').map(Number);
    const [oh, om] = String(ev.timeout).split(':').map(Number);
    let total = (oh * 60 + om) - (ih * 60 + im);
    if (total < 0) total += 24 * 60;
    let hours = total / 60;
    if (hours > 5) {
        hours -= 1; // standard 1h lunch deduction
    }
    return hours > 0 ? hours.toFixed(2) : '0.00';
}

function formatNetHours(ev: any) {
    const h = parseFloat(aaHours(ev));
    return isNaN(h) ? '0' : (Number.isInteger(h) ? h.toString() : h.toFixed(1));
}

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

        const rawEvents = res.generated_events || [];
        const dayNames = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];

        aaEvents.value = rawEvents.map((ev: any) => {
            const dateStr = ev.start || ev.date || startDate.value;
            const d = new Date(`${dateStr}T00:00:00`);
            const dayOfWeek = isNaN(d.getDay()) ? 0 : d.getDay();
            const dd = isNaN(d.getDate()) ? dateStr.slice(-2) : String(d.getDate()).padStart(2, '0');
            const isRest = (ev.title || '').toLowerCase().includes('rest') || ev.className === 'bg-success-subtle';
            const isHoliday = ev.h_flag === 1 || !!ev.h_flag;

            return {
                ...ev,
                date: dateStr,
                dayName: dayNames[dayOfWeek],
                dayNumber: dd,
                title: ev.title || (isRest ? 'Rest Day' : 'Work Day'),
                isRestDay: isRest,
                isHoliday: isHoliday,
                holidayTitle: ev.description || (isHoliday ? 'Holiday' : null),
                timein: ev.timein ? String(ev.timein).substring(0, 5) : (isRest ? '' : '08:00'),
                timeout: ev.timeout ? String(ev.timeout).substring(0, 5) : (isRest ? '' : '17:00'),
                idpayperiod: ev.idpayperiod,
                idshift: ev.idshift,
                start: ev.start || dateStr,
                end: ev.end || dateStr,
            };
        });
    } catch (err: any) {
        toast.error(err?.response?.data?.message || err?.message || 'Failed to generate attendance adjustment schedule.');
    } finally {
        isGeneratingAa.value = false;
    }
}

// Time Picker Modal State (Mirrors Mobile TimePickerModal.tsx)
const timePickerConfig = ref<{
    visible: boolean;
    index: number;
    targetType: 'timein' | 'timeout';
    initialTime: string;
    title: string;
    dateLabel: string;
}>({
    visible: false,
    index: 0,
    targetType: 'timein',
    initialTime: '08:00',
    title: 'Select Time In',
    dateLabel: '',
});

const selectedHour = ref(8);
const selectedMinute = ref(0);
const selectedAmPm = ref<'AM' | 'PM'>('AM');

function openTimePicker(index: number, targetType: 'timein' | 'timeout') {
    const ev = aaEvents.value[index];
    if (!ev) return;

    const initial = targetType === 'timein'
        ? (ev.timein || '08:00')
        : (ev.timeout || '17:00');

    let [h, m] = initial.split(':').map(Number);
    if (isNaN(h)) h = targetType === 'timeout' ? 17 : 8;
    if (isNaN(m)) m = 0;

    const ampm: 'AM' | 'PM' = h >= 12 ? 'PM' : 'AM';
    const hour12 = h % 12 === 0 ? 12 : h % 12;

    selectedHour.value = hour12;
    selectedMinute.value = m;
    selectedAmPm.value = ampm;

    timePickerConfig.value = {
        visible: true,
        index,
        targetType,
        initialTime: initial,
        title: targetType === 'timein' ? 'Select Time In' : 'Select Time Out',
        dateLabel: `${ev.dayName || ''}, ${ev.date || ev.start || ''}`,
    };
}

function closeTimePicker() {
    timePickerConfig.value.visible = false;
}

const timePickerTime24 = computed(() => {
    let h24 = selectedHour.value;
    if (selectedAmPm.value === 'PM') {
        h24 = selectedHour.value === 12 ? 12 : selectedHour.value + 12;
    } else {
        h24 = selectedHour.value === 12 ? 0 : selectedHour.value;
    }
    const hh = String(h24).padStart(2, '0');
    const mm = String(selectedMinute.value).padStart(2, '0');
    return `${hh}:${mm}`;
});

function confirmTimePicker() {
    const { index, targetType } = timePickerConfig.value;
    if (aaEvents.value[index]) {
        if (targetType === 'timein') {
            aaEvents.value[index].timein = timePickerTime24.value;
        } else {
            aaEvents.value[index].timeout = timePickerTime24.value;
        }
    }
    closeTimePicker();
}

function setTimePreset(h: number, m: number, ap: 'AM' | 'PM') {
    selectedHour.value = h;
    selectedMinute.value = m;
    selectedAmPm.value = ap;
}

function adjustPickerMinute(delta: number) {
    let next = selectedMinute.value + delta;
    if (next >= 60) next = 0;
    if (next < 0) next = 59;
    selectedMinute.value = next;
}

const timePickerPresets = computed(() => {
    if (timePickerConfig.value.targetType === 'timein') {
        return [
            { label: '07:00 AM', h: 7, m: 0, ap: 'AM' as const },
            { label: '07:30 AM', h: 7, m: 30, ap: 'AM' as const },
            { label: '08:00 AM', h: 8, m: 0, ap: 'AM' as const },
            { label: '08:30 AM', h: 8, m: 30, ap: 'AM' as const },
            { label: '09:00 AM', h: 9, m: 0, ap: 'AM' as const },
            { label: '10:00 AM', h: 10, m: 0, ap: 'AM' as const },
        ];
    }
    return [
        { label: '04:00 PM', h: 4, m: 0, ap: 'PM' as const },
        { label: '04:30 PM', h: 4, m: 30, ap: 'PM' as const },
        { label: '05:00 PM', h: 5, m: 0, ap: 'PM' as const },
        { label: '05:30 PM', h: 5, m: 30, ap: 'PM' as const },
        { label: '06:00 PM', h: 6, m: 0, ap: 'PM' as const },
        { label: '07:00 PM', h: 7, m: 0, ap: 'PM' as const },
    ];
});

const timePickerHours = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];
const timePickerMinuteChips = [0, 5, 10, 15, 20, 25, 30, 35, 40, 45, 50, 55];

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
    if (totalDays.value > 1) {
        otError.value = 'Overtime application is single date only.';
        return;
    }
    isGeneratingOt.value = true;
    showOtSummary.value = true;
    otError.value = '';
    try {
        const payload: any = {
            type: 'ot',
            date: { startDate: startDate.value, endDate: startDate.value },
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
    { label: 'Whole (1.0d)', value: 1, id: 1, text: 'Whole (1.0d)' },
    { label: '1st Half (0.5d)', value: 2, id: 2, text: '1st Half (0.5d)' },
    { label: '2nd Half (0.5d)', value: 3, id: 3, text: '2nd Half (0.5d)' },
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
    const isUnpaid = credit.idleave === 3 || credit.idleave === 34 || credit.leavetype?.toLowerCase().includes('without pay');
    if (!isUnpaid && !credit.balance) {
        toast.warning('No available leave credit. Please select another type or apply for Leave Without Pay (LWOP).', { timeout: 3500 });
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

// Normalized Shift Options with rich time & code data
const normalizedShiftOptions = computed<any[]>(() => {
    const rawList = apiShiftOptions.value.length
        ? apiShiftOptions.value
        : (props.options?.shift?.length
            ? props.options.shift
            : [
                { id: 1, name: 'Morning Shift', code: 'MS', time_in: '06:00:00', time_out: '15:00:00' },
                { id: 2, name: 'Regular Shift', code: 'RS', time_in: '08:00:00', time_out: '17:00:00' },
                { id: 3, name: 'Mid Shift', code: 'MD', time_in: '14:00:00', time_out: '23:00:00' },
                { id: 4, name: 'Night Shift', code: 'NS', time_in: '22:00:00', time_out: '07:00:00' },
                { id: 5, name: 'Day Off / Rest Day', code: 'OFF', time_in: '', time_out: '' },
            ]);

    return rawList.map((opt: any) => {
        if (typeof opt === 'object' && opt !== null) {
            const id = opt.id ?? opt.value ?? opt.text;
            const name = opt.name || opt.text || opt.label || String(id);
            const code = opt.code || '';
            const time_in = opt.time_in || opt.stime || '';
            const time_out = opt.time_out || opt.ftime || '';
            const isOff = name.toLowerCase().includes('off') || name.toLowerCase().includes('rest');
            const hoursFormatted = (time_in && time_out)
                ? ` (${formatTimeDisplay(time_in)} – ${formatTimeDisplay(time_out)})`
                : '';
            const displayLabel = `${name}${hoursFormatted}`;
            return {
                id,
                value: id,
                name,
                label: displayLabel,
                text: displayLabel,
                code,
                time_in,
                time_out,
                icon: isOff ? 'mdi mdi-bed-clock' : 'mdi mdi-clock-outline',
            };
        }
        return {
            id: opt,
            value: opt,
            name: String(opt),
            label: String(opt),
            text: String(opt),
            code: '',
            time_in: '',
            time_out: '',
            icon: 'mdi mdi-clock-outline',
        };
    });
});

// Shift options for Change Shift dropdown
const shiftOptions = computed(() => normalizedShiftOptions.value);

function getShiftObj(val: any) {
    if (val === null || val === undefined || val === '') return null;
    return normalizedShiftOptions.value.find((s) => s.id === val || s.id == val || s.value === val || s.name === val) || null;
}

function getShiftLabel(val: any) {
    if (val === null || val === undefined || val === '') return 'Tap to select new shift...';
    const found = getShiftObj(val);
    return found ? found.name : String(val);
}

function getShiftHours(val: any) {
    const found = getShiftObj(val);
    if (!found || (!found.time_in && !found.time_out)) return '';
    const inFormatted = formatTimeDisplay(found.time_in);
    const outFormatted = formatTimeDisplay(found.time_out);
    return `Working Hours: ${inFormatted} – ${outFormatted}`;
}

// Shift Dropdown Anchored State
const activeDropdownId = ref<number | 'bulk' | null>(null);
const activeDropdownTargetEl = ref<HTMLElement | null>(null);
const shiftDropdownSearch = ref('');
const dropdownStyle = ref<Record<string, string>>({});
const dropdownRef = ref<HTMLElement | null>(null);
const dropdownSearchInput = ref<HTMLInputElement | null>(null);

function updateDropdownPosition(event?: Event) {
    if (activeDropdownId.value === null || !activeDropdownTargetEl.value) return;

    // Do not reposition or close if scroll event came from inside the dropdown list itself
    if (event && dropdownRef.value && (dropdownRef.value === event.target || dropdownRef.value.contains(event.target as Node))) {
        return;
    }

    const rect = activeDropdownTargetEl.value.getBoundingClientRect();

    // If trigger element has scrolled far outside viewport, close the dropdown
    if (rect.bottom < 40 || rect.top > window.innerHeight - 40) {
        closeShiftDropdown();
        return;
    }

    const spaceBelow = window.innerHeight - rect.bottom;
    const dropdownHeight = 280;
    const openAbove = spaceBelow < dropdownHeight && rect.top > spaceBelow;
    const width = Math.max(rect.width, 280);

    dropdownStyle.value = {
        position: 'fixed',
        left: `${Math.max(12, Math.min(rect.left, window.innerWidth - width - 16))}px`,
        width: `${width}px`,
        zIndex: '99999',
        ...(openAbove
            ? { bottom: `${window.innerHeight - rect.top + 6}px` }
            : { top: `${rect.bottom + 6}px` }
        ),
    };
}

function toggleShiftDropdown(targetId: number | 'bulk', event: MouseEvent) {
    if (activeDropdownId.value === targetId) {
        closeShiftDropdown();
        return;
    }
    activeDropdownId.value = targetId;
    shiftDropdownSearch.value = '';
    activeDropdownTargetEl.value = (event.currentTarget as HTMLElement) || (event.target as HTMLElement);

    updateDropdownPosition();

    nextTick(() => {
        dropdownSearchInput.value?.focus();
    });
}

function closeShiftDropdown() {
    activeDropdownId.value = null;
    activeDropdownTargetEl.value = null;
    shiftDropdownSearch.value = '';
}

function selectShiftFromDropdown(shiftId: any) {
    if (activeDropdownId.value === 'bulk') {
        handleMasterShiftChange(shiftId);
    } else if (typeof activeDropdownId.value === 'number' && generatedEvents.value[activeDropdownId.value]) {
        generatedEvents.value[activeDropdownId.value].newshift = shiftId;
    }
    closeShiftDropdown();
}

function isOptionActive(shiftId: any) {
    if (activeDropdownId.value === 'bulk') {
        return newShift.value === shiftId || newShift.value == shiftId;
    }
    if (typeof activeDropdownId.value === 'number' && generatedEvents.value[activeDropdownId.value]) {
        const cur = generatedEvents.value[activeDropdownId.value].newshift;
        return cur === shiftId || cur == shiftId;
    }
    return false;
}

const filteredShiftDropdownOptions = computed(() => {
    const q = shiftDropdownSearch.value.trim().toLowerCase();
    const list = normalizedShiftOptions.value;
    if (!q) return list;
    return list.filter((opt) => {
        const name = (opt.name || '').toLowerCase();
        const code = (opt.code || '').toLowerCase();
        const timeIn = (opt.time_in || '').toLowerCase();
        const timeOut = (opt.time_out || '').toLowerCase();
        const formattedIn = formatTimeDisplay(opt.time_in).toLowerCase();
        const formattedOut = formatTimeDisplay(opt.time_out).toLowerCase();
        const timeRange = `${timeIn} ${timeOut} ${formattedIn} ${formattedOut}`;
        return name.includes(q) || code.includes(q) || timeRange.includes(q);
    });
});

const handleClickOutside = (event: MouseEvent) => {
    if (activeDropdownId.value === null) return;
    const target = event.target as HTMLElement;
    if (activeDropdownTargetEl.value && activeDropdownTargetEl.value.contains(target)) return;
    if (dropdownRef.value && dropdownRef.value.contains(target)) return;
    closeShiftDropdown();
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    window.addEventListener('scroll', updateDropdownPosition, true);
    window.addEventListener('resize', updateDropdownPosition);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    window.removeEventListener('scroll', updateDropdownPosition, true);
    window.removeEventListener('resize', updateDropdownPosition);
});

const totalDays = computed(() => {
    if (!startDate.value) return 0;
    if (selectedType.value === 'ot' || !endDate.value || startDate.value === endDate.value) return 1;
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
    if (!selectedType.value) return true;
    if (!reason.value.trim() || reason.value.trim().length < 5) return true;
    switch (selectedType.value) {
        case 'cs':
            return !generatedEvents.value.length || generatedEvents.value.some((ev) => !ev.newshift);
        case 'aa':
            return !aaEvents.value.length || aaEvents.value.some((ev) => !ev.timein || !ev.timeout);
        case 'ot':
            return !otEvent.value || otPlanHours.value < 1 || totalDays.value > 1;
        case 'obt':
            return !obtTripType.value || !obtEvents.value.length || obtEvents.value.some((ev) => !ev.period);
        case 'leave':
            if (!selectedLeaveCredit.value || !leaveEvents.value.length) return true;
            if (selectedLeaveCredit.value.idleave !== 3 && selectedLeaveCredit.value.balance < totalDays.value) return true;
            return false;
        default:
            return false;
    }
});

function resetGeneratedState() {
    newShift.value = '';
    generatedEvents.value = [];
    apiShiftOptions.value = [];
    showGeneratedTable.value = false;
    closeShiftDropdown();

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
    closeShiftDropdown();
    closeTimePicker();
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
        endDate.value = type === 'ot' ? props.selectedDate.startDate : (props.selectedDate.endDate || props.selectedDate.startDate);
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
    if (selectedType.value === 'ot') {
        endDate.value = newVal;
    } else if (newVal && (!endDate.value || endDate.value < newVal)) {
        endDate.value = newVal;
    }
    if (selectedType.value === 'cs' && newVal) {
        generateSchedule();
    }
    if (selectedType.value === 'aa' && newVal) {
        generateAaSchedule();
    }
});

watch(selectedType, (newType) => {
    if (newType === 'ot' && startDate.value) {
        endDate.value = startDate.value;
    }
    if (newType === 'cs' && startDate.value) {
        generateSchedule();
    }
    if (newType === 'aa' && startDate.value) {
        generateAaSchedule();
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
            if (props.presetType === 'ot') {
                endDate.value = sDate;
            }
            step.value = 2;
        }
    } else {
        resetDraft();
    }
}, { immediate: true });

function handleFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0] || null;
    if (file) {
        const maxBytes = 5 * 1024 * 1024; // 5MB limit matching mobile
        if (file.size > maxBytes) {
            toast.warning('The selected file exceeds the 5MB size limit. Please choose a smaller document or image.');
            target.value = '';
            return;
        }
    }
    attachment.value = file;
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
        endDate: selectedType.value === 'ot' ? startDate.value : endDate.value,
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
