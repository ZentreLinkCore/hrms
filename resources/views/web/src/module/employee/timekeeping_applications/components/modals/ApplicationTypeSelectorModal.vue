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
                                    :disabled="isValidatingOt"
                                    class="group relative text-left p-4 rounded-2xl border border-slate-200 dark:border-slate-700/80 bg-white dark:bg-slate-800 hover:bg-slate-50/80 dark:hover:bg-slate-750 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 dark:hover:border-slate-600 active:scale-[0.98] cursor-pointer shadow-2xs"
                                    :class="option.type === 'ot' && isValidatingOt ? 'opacity-75 cursor-wait' : ''">
                                    
                                    <span v-if="filedTypes.includes(option.type)"
                                        class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 text-[8.5px] font-bold uppercase tracking-wider border border-emerald-300 dark:border-emerald-600/60 shadow-2xs">
                                        Filed
                                    </span>

                                    <div class="flex items-center gap-3.5">
                                        <!-- Vibrant Gradient Icon Badge (Matches Mobile NewApplicationModal) -->
                                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br flex items-center justify-center shrink-0 shadow-sm transition-transform duration-200 group-hover:scale-105 text-white ring-1 ring-white/20"
                                            :class="option.gradient">
                                            <i v-if="option.type === 'ot' && isValidatingOt" class="mdi mdi-loading mdi-spin text-xl leading-none"></i>
                                            <i v-else class="text-xl leading-none" :class="option.icon"></i>
                                        </div>
                                        
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                                {{ option.label }}
                                            </p>
                                            <p class="text-xs text-slate-500 dark:text-slate-300 leading-snug mt-0.5 line-clamp-1 group-hover:text-slate-600 dark:group-hover:text-slate-200">
                                                {{ option.type === 'ot' && isValidatingOt ? 'Validating overtime eligibility...' : option.description }}
                                            </p>
                                        </div>

                                        <i v-if="option.type === 'ot' && isValidatingOt" class="mdi mdi-loading mdi-spin text-amber-500 text-lg shrink-0"></i>
                                        <i v-else class="mdi mdi-chevron-right text-slate-400 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-white text-xl shrink-0 transition-all group-hover:translate-x-1"></i>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <!-- 1B: Choose Leave Type (Step 1 Sub-flow) -->
                        <div v-else class="space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-4 rounded-full bg-emerald-500"></span>
                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-100 flex items-center gap-1.5">
                                    <i class="mdi mdi-calendar-multiselect text-sm text-emerald-500"></i>
                                    Choose Leave Type
                                </h4>
                            </div>

                            <div class="rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-xs bg-white dark:bg-slate-800">
                                <div v-if="isLoadingLeaveCredits" class="p-4 space-y-2.5">
                                    <div v-for="n in 3" :key="n" class="h-14 rounded-xl bg-slate-100 dark:bg-slate-700/60 animate-pulse"></div>
                                </div>
                                <div v-else class="divide-y divide-slate-100 dark:divide-slate-700 max-h-72 overflow-y-auto scrollbar">
                                    <button v-for="credit in leaveCredits" :key="credit.idleave" type="button" @click="selectLeaveCredit(credit)"
                                        class="w-full flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-emerald-50/50 dark:hover:bg-slate-700/60 transition-all text-left group cursor-pointer">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors truncate">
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

                        <!-- 1. Date / Time Range Recap Card (Mirrors Mobile FilingDateRecapCard.tsx) -->
                        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i :class="selectedType === 'ot' ? 'mdi mdi-clock-outline' : 'mdi mdi-calendar-range'" class="text-base" :style="{ color: activeAccentColor }"></i>
                                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">
                                        {{ selectedType === 'ot' ? 'Application Time Range' : 'Application Date Range' }}
                                    </span>
                                </div>
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full"
                                    :style="{ backgroundColor: `${activeAccentColor}18`, color: activeAccentColor }">
                                    {{ selectedType === 'ot' ? (otDurationHours > 0 ? `+${otDurationHours.toFixed(1)}h OT Duration` : 'Auto-detected') : `${totalDays} ${totalDays === 1 ? 'Day' : 'Days'} Selected` }}
                                </span>
                            </div>

                            <!-- Display readable date or overtime time range -->
                            <div class="pt-0.5">
                                <p class="text-[11px] text-slate-500 dark:text-slate-300 mt-0.5">
                                    <template v-if="selectedType === 'ot'">
                                        Covered Schedule Date: <strong class="text-slate-700 dark:text-slate-200">{{ readableDateRange }}</strong> (Auto-detected from timesheet & shift logs)
                                    </template>
                                    <template v-else>
                                        {{ totalDays === 1 ? 'Covered schedule day' : `Covers all ${totalDays} days in range` }}
                                    </template>
                                </p>
                            </div>

                            <!-- When NOT Overtime: From Date and To Date pickers -->
                            <div v-if="selectedType !== 'ot'" class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100 dark:border-slate-700">
                                <div>
                                    <label class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">
                                        <i class="mdi mdi-calendar-start"></i> From Date
                                    </label>
                                    <v-date-picker v-model:value="startDate" format="YYYY-MM-DD" valueType="format"
                                        placeholder="Start date"
                                        :inputClass="'w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 transition-all focus:outline-none focus:ring-2'" />
                                </div>
                                <div>
                                    <label class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">
                                        <i class="mdi mdi-calendar-end"></i> To Date
                                    </label>
                                    <v-date-picker v-model:value="endDate" format="YYYY-MM-DD" valueType="format"
                                        placeholder="End date"
                                        :inputClass="'w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 transition-all focus:outline-none focus:ring-2'" />
                                </div>
                            </div>

                            <!-- When Overtime (OT): Start Time and End Time (Auto-detected, Read-only, Non-editable) -->
                            <div v-else class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100 dark:border-slate-700">
                                <div>
                                    <label class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">
                                        <i class="mdi mdi-clock-start text-amber-600 dark:text-amber-400"></i> Start Time
                                    </label>
                                    <div class="px-3.5 py-2.5 bg-slate-100/80 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-800 dark:text-slate-100 flex items-center justify-between cursor-not-allowed select-none shadow-2xs">
                                        <span class="truncate font-mono">{{ otFormattedStartTime }}</span>
                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 uppercase tracking-wider shrink-0 ml-1">Auto</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1">
                                        <i class="mdi mdi-clock-end text-amber-600 dark:text-amber-400"></i> End Time
                                    </label>
                                    <div class="px-3.5 py-2.5 bg-slate-100/80 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-800 dark:text-slate-100 flex items-center justify-between cursor-not-allowed select-none shadow-2xs">
                                        <span class="truncate font-mono">{{ otFormattedEndTime }}</span>
                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 uppercase tracking-wider shrink-0 ml-1">Auto</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Modular Application Forms -->
                        <ChangeShift
                            v-if="selectedType === 'cs'"
                            :start-date="startDate"
                            :end-date="endDate"
                            :is-manager="isManager"
                            :current-employee="currentEmployee"
                            :options="options"
                            @update:data="formSubmissions.cs = $event"
                            @update:valid="formValidities.cs = $event"
                        />

                        <AttendanceAdjustment
                            v-else-if="selectedType === 'aa'"
                            :start-date="startDate"
                            :end-date="endDate"
                            :is-manager="isManager"
                            :current-employee="currentEmployee"
                            @update:data="formSubmissions.aa = $event"
                            @update:valid="formValidities.aa = $event"
                        />

                        <Overtime
                            v-else-if="selectedType === 'ot'"
                            :start-date="startDate"
                            :end-date="endDate"
                            :total-days="totalDays"
                            :is-manager="isManager"
                            :current-employee="currentEmployee"
                            @update:data="formSubmissions.ot = $event"
                            @update:valid="formValidities.ot = $event"
                        />

                        <OfficialBusinessTrip
                            v-else-if="selectedType === 'obt'"
                            :start-date="startDate"
                            :end-date="endDate"
                            :is-manager="isManager"
                            :current-employee="currentEmployee"
                            @update:data="formSubmissions.obt = $event"
                            @update:valid="formValidities.obt = $event"
                        />

                        <Leaves
                            v-else-if="selectedType === 'leave'"
                            :start-date="startDate"
                            :end-date="endDate"
                            :total-days="totalDays"
                            :is-manager="isManager"
                            :current-employee="currentEmployee"
                            :selected-leave-credit="selectedLeaveCredit"
                            @change-leave-type="handleChangeLeaveType"
                            @update:data="formSubmissions.leave = $event"
                            @update:valid="formValidities.leave = $event"
                        />

                        <!-- 3. Reason / Justification Section (App-Tailored with Quick Chips) -->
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

                        <!-- 4. Supporting Attachment Section (Hidden for Change Shift and Overtime, Mirrors Mobile) -->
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
                <button v-if="step === 2 || (step === 1 && selectedType === 'leave')"
                    @click="step === 2 ? (step = 1) : (selectedType = null)"
                    type="button"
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

    <!-- Overtime Requirement Alert Modal using Modal.vue -->
    <Modal
        :show="showOtAlertModal && !!otAlertMessage"
        dialog-class="max-w-sm"
        @close="handleCloseOtAlert"
        @update:show="handleCloseOtAlert"
    >
        <div class="p-6 space-y-4">
            <!-- Top Header Row: Badge & Close Button -->
            <div class="flex items-start justify-between gap-3">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 border border-amber-300 dark:border-amber-700/60 bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 shadow-2xs">
                    <i class="mdi mdi-alert-circle text-2xl leading-none"></i>
                </div>

                <button
                    type="button"
                    @click="handleCloseOtAlert"
                    class="w-8 h-8 rounded-full flex items-center justify-center bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors cursor-pointer"
                >
                    <i class="mdi mdi-close text-base"></i>
                </button>
            </div>

            <!-- Title & Subtitle -->
            <div>
                <h3 class="text-base font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Overtime Requirement Notice
                </h3>
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mt-0.5">
                    Attendance records and minimum 1-hour overtime required
                </p>
            </div>

            <!-- Message Content Box -->
            <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 text-xs text-slate-700 dark:text-slate-300 leading-relaxed font-medium">
                {{ otAlertMessage }}
            </div>

            <!-- Action Buttons -->
            <div class="space-y-2 pt-1">
                <!-- Choose Another Date (Primary Amber for Overtime) -->
                <button
                    type="button"
                    @click="handleSelectAnotherDate"
                    class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 active:scale-[0.98] transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer"
                >
                    <span>Choose Another Date</span>
                    <i class="mdi mdi-arrow-right text-sm"></i>
                </button>

                <!-- Dismiss Button -->
                <button
                    type="button"
                    @click="handleCloseOtAlert"
                    class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-slate-700 transition-all active:scale-[0.98] cursor-pointer"
                >
                    Okay, Got It
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useToast } from 'vue-toastification';
import Modal from '@/src/components/Modal.vue';
import {
    APPLICATION_TYPE_OPTIONS,
    APPLICATION_TYPE_COLOR_STYLES,
    setFormattedDate,
    formatOtTimeWithDate,
    resolveOtDates,
    QUICK_REASONS_BY_TYPE,
    DEFAULT_QUICK_REASONS,
} from '../../utils/timekeeping_applications.utils';
import { useTimekeepingApplicationsApi } from '../../api/timekeeping_applications.api';
import { useMyTeamApi } from '@/src/module/manager/myteam/api/myteam.api';
import type { EmployeeApplicationType } from '../../types/types.timekeeping_applications';
import {
    ChangeShift,
    AttendanceAdjustment,
    Overtime,
    OfficialBusinessTrip,
    Leaves,
} from '../tabs';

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

// Overtime Pre-Validation & Alert Modal State (Matches Mobile Parity)
const showOtAlertModal = ref(false);
const otAlertMessage = ref<string | null>(null);
const isValidatingOt = ref(false);

// Form Fields
const startDate = ref('');
const endDate = ref('');
const reason = ref('');
const attachment = ref<File | null>(null);

// Subcomponent Data & Validity Store
const formSubmissions = ref<Record<string, any>>({
    cs: [],
    aa: [],
    ot: null,
    obt: null,
    leave: [],
});

const formValidities = ref<Record<string, boolean>>({
    cs: false,
    aa: false,
    ot: false,
    obt: false,
    leave: false,
});

// Quick Reason Suggestion Chips tailored per Application Type
const quickReasonChips = computed(() => {
    if (!selectedType.value) return DEFAULT_QUICK_REASONS;
    return QUICK_REASONS_BY_TYPE[selectedType.value] || DEFAULT_QUICK_REASONS;
});

// Computed Colors & Gradients for current selection
const activeAccentColor = computed(() => {
    if (isManager.value) return '#DC2626';
    switch (selectedType.value) {
        case 'cs': return '#2563EB';
        case 'aa': return '#0891B2';
        case 'ot': return '#D97706';
        case 'obt': return '#8B5CF6';
        case 'leave': return '#059669';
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
        case 'leave': return 'from-[#059669] to-[#10B981]';
        default: return 'from-[#2563EB] to-[#3B82F6]';
    }
});

// Overtime Auto-Detected Time Range State & Formatters (Strict non-editable date-prefix parity)
const otRawEvent = computed(() => formSubmissions.value.ot);

const otResolvedDates = computed(() => {
    if (!otRawEvent.value) {
        return { startDate: startDate.value, endDate: startDate.value };
    }
    return resolveOtDates(
        startDate.value,
        otRawEvent.value.stime,
        otRawEvent.value.etime,
        otRawEvent.value.shift_stime,
        otRawEvent.value.shift_ftime,
        otRawEvent.value.timein,
        otRawEvent.value.date_in,
        otRawEvent.value.date_out,
        otRawEvent.value.ot_start_date,
        otRawEvent.value.ot_end_date
    );
});

const otFormattedStartTime = computed(() => {
    if (otRawEvent.value?.formatted_start_time) return otRawEvent.value.formatted_start_time;
    if (!otRawEvent.value?.stime) return '—';
    return formatOtTimeWithDate(otRawEvent.value.stime, otResolvedDates.value.startDate, startDate.value);
});

const otFormattedEndTime = computed(() => {
    if (otRawEvent.value?.formatted_end_time) return otRawEvent.value.formatted_end_time;
    if (!otRawEvent.value?.etime) return '—';
    return formatOtTimeWithDate(otRawEvent.value.etime, otResolvedDates.value.endDate, startDate.value);
});

const otDurationHours = computed(() => {
    return Number(otRawEvent.value?.planhrs || 0);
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

const totalDays = computed(() => {
    if (!startDate.value) return 0;
    if (selectedType.value === 'ot' || !endDate.value || startDate.value === endDate.value) return 1;
    const start = new Date(startDate.value);
    const end = new Date(endDate.value);
    const diffTime = Math.abs(end.getTime() - start.getTime());
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
    return isNaN(diffDays) ? 1 : diffDays;
});

const selectedOption = computed(() => typeOptions.find((o) => o.type === selectedType.value) || null);
const formattedDate = computed(() => (props.date ? setFormattedDate(props.date) : ''));

// Leave Credits for Step 1
const leaveCredits = ref<any[]>([]);
const isLoadingLeaveCredits = ref(false);
const selectedLeaveCredit = ref<any>(null);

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
}

function handleChangeLeaveType() {
    selectedLeaveCredit.value = null;
    step.value = 1;
}

const isProceedDisabled = computed(() => {
    if (isManager.value && !currentEmployee.value) return true;
    if (!selectedType.value) return true;
    if (!reason.value.trim() || reason.value.trim().length < 5) return true;
    return !formValidities.value[selectedType.value];
});

function resetGeneratedState() {
    formSubmissions.value = {
        cs: [],
        aa: [],
        ot: null,
        obt: null,
        leave: [],
    };
    formValidities.value = {
        cs: false,
        aa: false,
        ot: false,
        obt: false,
        leave: false,
    };
    selectedLeaveCredit.value = null;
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

/**
 * Validates Overtime eligibility against checkExistingLogs and generateSchedule.
 * Prevents proceeding to the form if attendance records are missing or calculated OT < 1 hour.
 */
async function checkOtEligibility(dateStr: string): Promise<{ eligible: boolean; message?: string; planhrs?: number }> {
    const targetDate = dateStr || startDate.value || props.selectedDate?.startDate || props.date || new Date().toISOString().split('T')[0];
    const payload: any = {
        type: 'ot',
        date: { startDate: targetDate, endDate: targetDate },
    };
    if (isManager.value && currentEmployee.value) {
        payload.idacct = currentEmployee.value.id || currentEmployee.value.idacct;
        payload.empid = currentEmployee.value.empid;
    }

    try {
        const checkRes = await employeeApi.checkExistingLogs(payload);

        if (checkRes?.status === true) {
            return {
                eligible: false,
                message: checkRes.message || 'Cannot file overtime: No attendance record (time in/out) or approved attendance adjustment found for this date, or overtime is less than 1 hour.',
            };
        }

        // Also check schedule generation (matching mobile _layout.tsx lines 337-345)
        const schedRes = isManager.value && currentEmployee.value
            ? await managerApi.generateSchedule(payload)
            : await employeeApi.generateSchedule(payload);

        const genEvents = schedRes?.generated_events;
        const ev = Array.isArray(genEvents) ? genEvents[0] : genEvents;
        let planHours = 0;
        if (ev) {
            const stime = ev.stime ? String(ev.stime).substring(0, 5) : '00:00';
            const etime = ev.etime ? String(ev.etime).substring(0, 5) : '00:00';
            if (stime !== '00:00' && etime !== '00:00' && stime !== etime) {
                const [sh, sm] = stime.split(':').map(Number);
                const [eh, em] = etime.split(':').map(Number);
                let diffMinutes = (eh * 60 + em) - (sh * 60 + sm);
                if (diffMinutes < 0) diffMinutes += 24 * 60;
                planHours = Math.round((diffMinutes / 60) * 10) / 10;
            }
        }

        if (planHours < 1 && (!checkRes || checkRes.planhrs < 1)) {
            return {
                eligible: false,
                message: 'Cannot file overtime: Overtime must be at least 1 hour beyond your regular shift.',
            };
        }

        if (ev) {
            const stime = ev.stime ? String(ev.stime).substring(0, 5) : '00:00';
            const etime = ev.etime ? String(ev.etime).substring(0, 5) : '00:00';
            const dates = resolveOtDates(
                targetDate,
                stime,
                etime,
                ev.shift_stime,
                ev.shift_ftime,
                ev.timein,
                ev.date_in,
                ev.date_out,
                ev.ot_start_date,
                ev.ot_end_date
            );
            formSubmissions.value.ot = {
                ...ev,
                stime,
                etime,
                ot_start_date: dates.startDate,
                ot_end_date: dates.endDate,
                formatted_start_time: formatOtTimeWithDate(stime, dates.startDate, targetDate),
                formatted_end_time: formatOtTimeWithDate(etime, dates.endDate, targetDate),
                planhrs: planHours || checkRes?.planhrs || 0,
            };
        }

        return {
            eligible: true,
            planhrs: planHours || checkRes?.planhrs || 0,
        };
    } catch (err: any) {
        console.error('Error checking OT eligibility:', err);
        return {
            eligible: false,
            message: err?.response?.data?.message || err?.message || 'Failed to validate overtime eligibility for this date.',
        };
    }
}

function handleCloseOtAlert() {
    showOtAlertModal.value = false;
    otAlertMessage.value = null;
    if (step.value === 2 && selectedType.value === 'ot') {
        step.value = 1;
        selectedType.value = null;
    }
}

function handleSelectAnotherDate() {
    showOtAlertModal.value = false;
    otAlertMessage.value = null;
    selectedType.value = null;
    step.value = 1;
}

async function selectType(type: EmployeeApplicationType) {
    if (isManager.value && !currentEmployee.value) {
        toast.warning('Please select a team member first before choosing an application type.', { timeout: 3000 });
        return;
    }

    if (type === 'ot') {
        const targetDate = startDate.value || props.selectedDate?.startDate || props.date || new Date().toISOString().split('T')[0];
        startDate.value = targetDate;
        endDate.value = targetDate;

        isValidatingOt.value = true;
        try {
            const result = await checkOtEligibility(targetDate);
            if (!result.eligible) {
                otAlertMessage.value = result.message || 'Cannot file overtime: No attendance record found for this date, or overtime is less than 1 hour.';
                showOtAlertModal.value = true;
                selectedType.value = null;
                step.value = 1;
                return;
            }

            selectedType.value = 'ot';
            step.value = 2;
        } finally {
            isValidatingOt.value = false;
        }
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

let otDateDebounceTimer: any = null;
watch(startDate, (newVal, oldVal) => {
    if (selectedType.value === 'ot') {
        endDate.value = newVal;
        if (step.value === 2 && newVal && newVal !== oldVal) {
            clearTimeout(otDateDebounceTimer);
            otDateDebounceTimer = setTimeout(async () => {
                const res = await checkOtEligibility(newVal);
                if (!res.eligible) {
                    otAlertMessage.value = res.message || 'Cannot file overtime: No attendance record found for this date, or overtime is less than 1 hour.';
                    showOtAlertModal.value = true;
                }
            }, 350);
        }
    } else if (newVal && (!endDate.value || endDate.value < newVal)) {
        endDate.value = newVal;
    }
});

watch(selectedType, (newType) => {
    if (newType === 'ot' && startDate.value) {
        endDate.value = startDate.value;
    }
});

// Quick Filing Shortcuts pass a presetType so the wizard opens straight to Step 2 details form
watch(() => props.show, async (val) => {
    if (val) {
        const sDate = props.selectedDate?.startDate || props.date || '';
        const eDate = props.selectedDate?.endDate || sDate;
        startDate.value = sDate;
        endDate.value = eDate;

        if (props.presetType) {
            if (props.presetType === 'ot') {
                endDate.value = sDate;
                await selectType('ot');
            } else {
                selectType(props.presetType);
            }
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
            return { additional: { type: 'cs', remarks }, data: formSubmissions.value.cs };
        case 'aa':
            return { additional: { type: 'aa', remarks }, data: formSubmissions.value.aa };
        case 'ot':
            return { additional: { type: 'ot', remarks }, data: formSubmissions.value.ot };
        case 'obt':
            return {
                additional: {
                    type: 'obt',
                    remarks,
                    obt_type: formSubmissions.value.obt?.obt_type || '',
                },
                data: formSubmissions.value.obt?.events || [],
            };
        case 'leave':
            return {
                additional: { type: 'leave', remarks },
                data: (formSubmissions.value.leave || []).map((ev: any) => ({
                    ...ev,
                    idleave: selectedLeaveCredit.value?.idleave,
                })),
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
