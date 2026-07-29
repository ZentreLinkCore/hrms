<template>
    <div class="space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <div
                        class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                        <i class="fa fa-money-bill-wave text-emerald-600 dark:text-emerald-400"></i>
                    </div>
                    Compensation Details
                </h2>
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                    <i class="fa fa-lock"></i>
                    Confidential Information
                </span>
            </div>

            <!-- Salary Card -->
            <div
                class="bg-gradient-to-br from-emerald-500 to-cyan-600 rounded-2xl p-6 mb-6 text-white shadow-lg shadow-emerald-500/20">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-emerald-100 text-sm font-medium">Base Monthly Salary</p>
                    <div class="flex gap-2">
                        <button @click="openHistoryModal"
                            class="text-[10px] bg-white/10 hover:bg-white/20 backdrop-blur-md px-2.5 py-1.5 rounded-lg transition-all font-bold flex items-center gap-1.5">
                            <i class="fa fa-history"></i>
                            History
                        </button>
                        <button @click="toggleInlineSalary"
                            class="text-[10px] bg-white/20 hover:bg-white/30 backdrop-blur-md px-2.5 py-1.5 rounded-lg transition-all font-bold flex items-center gap-1.5">
                            <i v-if="!isSalaryVisible" class="fa fa-eye"></i>
                            <i v-else class="fa fa-eye-slash"></i>
                            {{ isSalaryVisible ? 'Hide' : 'Show' }}
                        </button>
                    </div>
                </div>
                <p class="text-4xl font-bold mb-4 font-mono tracking-tight">
                    {{ isSalaryVisible ? revealedSalary : '••••••••••' }}
                </p>
                <div class="flex items-center gap-4 text-xs text-emerald-100 font-medium">
                    <span class="bg-white/10 px-2.5 py-1 rounded-lg">Effective: {{ isSalaryVisible ?
                        revealedEffectiveDate : 'MMM DD, YYYY' }}</span>
                    <span>•</span>
                    <span>Monthly</span>
                </div>
            </div>

            <!-- Payroll Configuration -->
            <div class="flex items-center justify-between mb-4">
                <h3
                    class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                    <span class="w-1 h-4 bg-cyan-500 rounded-full"></span>
                    Payroll Configuration
                </h3>
                <button @click="openPayrollConfigModal"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 hover:bg-cyan-100 transition-all border border-cyan-100 dark:border-cyan-800/50">
                    <i class="fa fa-pencil-alt"></i>
                    Edit
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-4">
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Days in a Month</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.daysmonth ||
                        '26.0833' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Paygroup</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.paygrp ||
                        'Monthlies' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Release Through</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.payrelease ||
                        'Bank' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        CBA</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.cba ||
                        'Non-Member' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Remaining Period</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.remaining_period
                        || '0' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Service Charge</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.sc_stat ? 'Yes' :
                        'No' }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Absences</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.absences || 'N/A'
                        }}</p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Lates</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.lates || 'N/A' }}
                    </p>
                </div>
                <div
                    class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                        Undertime</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.employee?.undertime || 'N/A'
                        }}</p>
                </div>
            </div>
        </div>

        <!-- Manual Compensation & Allowances Group -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Allowances & Benefits -->
            <div class="space-y-6">
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 h-full flex flex-col">
                    <div class="flex items-center justify-between mb-4">
                        <h3
                            class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1 h-4 bg-emerald-500 rounded-full"></span>
                            Monthly Allowances
                        </h3>
                        <div class="relative" ref="allowanceDropdownRef">
                            <button @click="showAllowanceDropdown = !showAllowanceDropdown"
                                class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-emerald-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                                <i class="fa fa-ellipsis-v text-xs"></i>
                            </button>
                            <div v-if="showAllowanceDropdown"
                                class="absolute right-0 top-full mt-1 w-44 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1.5 z-50 animate-in fade-in zoom-in duration-200 origin-top-right">
                                <button @click="openAllowanceModal('allowances'); showAllowanceDropdown = false;"
                                    class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-emerald-500 flex items-center gap-2 transition-colors">
                                    <i class="fa fa-coins text-[9px]"></i>
                                    Configure Allowances
                                </button>
                                <div class="h-px bg-slate-100 dark:bg-slate-700 my-1 mx-2"></div>
                                <button @click="openAllowanceModal('benefits'); showAllowanceDropdown = false;"
                                    class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-emerald-500 flex items-center gap-2 transition-colors">
                                    <i class="fa fa-shield-alt text-[9px]"></i>
                                    Configure Benefits
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3 max-h-[305px] overflow-y-auto pr-1">
                        <div v-for="(allowance, index) in compensationAllowances" :key="index"
                            class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800 hover:shadow-md transition-all">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ allowance.type }}</p>
                                    <span
                                        class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700 uppercase">
                                        {{allowanceMethods.find(m => m.id == allowance.method)?.text ??
                                            allowance.method}}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs font-bold text-slate-900 dark:text-white font-mono">
                                        ₱{{ Number(allowance.amount).toLocaleString(undefined, {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }) }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div v-for="p in ['1H', '2H']" :key="p"
                                        class="flex items-center gap-1.5 opacity-50 transition-opacity"
                                        :class="{ 'opacity-100': (allowance.period || []).includes(p) }">
                                        <div class="w-1.5 h-1.5 rounded-full"
                                            :class="(allowance.period || []).includes(p) ? 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]' : 'bg-slate-300 dark:bg-slate-700'">
                                        </div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider"
                                            :class="(allowance.period || []).includes(p) ? 'text-slate-700 dark:text-slate-300' : 'text-slate-400 font-medium'">
                                            {{ p }}
                                        </span>
                                    </div>
                                </div>
                                <span v-if="!(allowance.period || []).length"
                                    class="text-[10px] font-bold text-slate-400 italic">No Allowance set</span>
                            </div>
                        </div>

                        <!-- Empty State: Allowances -->
                        <div v-if="!compensationAllowances.length"
                            class="flex flex-col items-center justify-center py-10 px-6 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/30">
                            <div class="relative mb-4">
                                <div
                                    class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center shadow-inner">
                                    <i class="fa fa-money-bill-wave text-xl text-emerald-400 dark:text-emerald-500"></i>
                                </div>
                                <div
                                    class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 flex items-center justify-center">
                                    <i class="fa fa-plus text-[8px] text-slate-400"></i>
                                </div>
                            </div>
                            <p class="text-sm font-bold text-slate-600 dark:text-slate-300 mb-1">No Allowances Yet</p>
                            <p class="text-[11px] text-slate-400 dark:text-slate-500 text-center mb-4 leading-relaxed">
                                Add monthly allowances like transportation,<br>meal, or communication allowances.</p>
                            <button @click="openAllowanceModal('allowances')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 border border-emerald-200 dark:border-emerald-800/60 transition-all">
                                <i class="fa fa-plus"></i>
                                Add Allowance
                            </button>
                        </div>
                    </div>

                    <div class="mt-auto pt-6">
                        <h3
                            class="text-sm font-bold text-slate-900 dark:text-white mb-4 uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1 h-4 bg-cyan-500 rounded-full"></span>
                            Benefits Package
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <span v-for="benefit in compensationBenefits" :key="benefit"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-cyan-50 dark:bg-cyan-900/20 text-cyan-700 dark:text-cyan-400 border border-cyan-100 dark:border-cyan-800/50">
                                <i class="fa fa-check"></i>
                                {{ benefit }}
                            </span>
                            <!-- Empty State: Benefits -->
                            <div v-if="!compensationBenefits.length"
                                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl border border-dashed border-cyan-100 dark:border-cyan-900/40 bg-cyan-50/40 dark:bg-cyan-900/10">
                                <div
                                    class="w-7 h-7 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center flex-shrink-0">
                                    <i class="fa fa-gift text-xs text-cyan-400 dark:text-cyan-500"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400">No benefits enrolled
                                    </p>
                                    <p class="text-[10px] text-slate-400 dark:text-slate-500">Benefits will appear here
                                        once assigned.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Manual Settings (SSS, Pagibig, Philhealth) -->
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3
                        class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-4 bg-amber-500 rounded-full"></span>
                        Manual Processing Settings
                    </h3>
                    <div class="relative" ref="manualCompDropdownRef">
                        <button @click="showManualCompDropdown = !showManualCompDropdown"
                            class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-amber-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                            <i class="fa fa-ellipsis-v text-xs"></i>
                        </button>
                        <div v-if="showManualCompDropdown"
                            class="absolute right-0 top-full mt-1 w-44 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1.5 z-50 animate-in fade-in zoom-in duration-200 origin-top-right">
                            <button @click="openManualCompModal(); showManualCompDropdown = false;"
                                class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-amber-500 flex items-center gap-2 transition-colors">
                                <i class="fa fa-pencil-alt text-[9px]"></i>
                                Edit Settings
                            </button>
                            <div class="h-px bg-slate-100 dark:bg-slate-700 my-1 mx-2"></div>
                            <button @click="openPreviousEmployerModal(); showManualCompDropdown = false;"
                                class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-amber-500 flex items-center gap-2 transition-colors">
                                <i class="fa fa-history text-[9px]"></i>
                                Previous Employer
                            </button>
                        </div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div v-for="setting in manualSettings" :key="setting.name"
                        class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800">
                        <div class="flex justify-between items-start mb-3">
                            <p class="text-xs font-bold text-slate-900 dark:text-white">{{ setting.name }}</p>
                            <span
                                class="text-[10px] font-bold px-2 py-0.5 rounded uppercase"
                                :class="setting.mode === 'Default' 
                                    ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400' 
                                    : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400'">
                                {{ setting.mode }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase">Period</p>
                                <p class="text-xs font-semibold text-slate-700 dark:text-slate-300 capitalize">
                                    {{ setting.period || 'No Deduction' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-bold text-slate-400 uppercase">Amount</p>
                                <p class="text-xs font-bold text-slate-900 dark:text-white font-mono">
                                    ₱{{ Number(setting.amount).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="p-4 rounded-xl bg-slate-900 dark:bg-slate-900/50 border border-slate-800 text-white shadow-xl">
                        <div class="flex justify-between items-center mb-3">
                            <p class="text-xs font-bold">Internal Revenue</p>
                            <span
                                class="text-[10px] font-bold px-2 py-0.5 rounded bg-cyan-500/20 text-cyan-300 uppercase">
                                {{ data.employee?.internal_revenue || 'Table-Based' }}
                            </span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Deduction Period:</span>
                                <span class="font-semibold capitalize">
                                    {{ data.employee?.internal_revenue_period_type || 'No Deduction' }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Previous Employer:</span>
                                <span class="font-semibold" :class="data.employee?.prev_employer ? 'text-emerald-400' : 'text-slate-400'">
                                    {{ data.employee?.prev_employer ? 'Yes' : 'No' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Banking Information Footer -->
        <div
            class="bg-gradient-to-r from-slate-50 to-white dark:from-slate-700/30 dark:to-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3
                    class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
                    <i class="fa fa-credit-card text-cyan-500"></i>
                    Banking Information
                </h3>
                <button v-if="isBankAccVisible" @click="isBankingInfoModalVisible = true"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-cyan-600 bg-cyan-50 dark:bg-cyan-900/20 hover:bg-cyan-100 transition-all border border-cyan-100 dark:border-cyan-800/50 cursor-pointer">
                    <i class="fa fa-pencil-alt"></i>
                    Edit
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                        <i class="fa fa-university text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Primary Bank
                        </p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ data.employee?.banktype || 'N/A' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                        <i class="fa fa-check-circle text-xl"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-0.5">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Account Number</p>
                            <button @click="toggleBankAccount"
                                class="cursor-pointer text-slate-400 hover:text-cyan-500 transition-colors"
                                :title="isBankAccVisible ? 'Hide account number' : 'Show account number'">
                                <i :class="isBankAccVisible ? 'fa fa-eye' : 'fa fa-eye-slash'" class="text-xs"></i>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono tracking-widest">
                            {{ isBankAccVisible ? data.employee?.bank_acc_no :
                                maskAccountNumber(data.employee?.bank_acc_no) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <ShowSalary :data="data" v-model:show="isPasswordModalVisible" :is-verified="isVerified"
        :pending-action="pendingAction" :modal-view="modalView" @verified="handleSalaryVerified"
        @salary-updated="$emit('success')" />

    <Allowance v-model:show="showAllowanceModal" :initialTab="allowanceInitialTab" :data="props.data" @save="handleAllowanceSave" />

    <ManualProcessingSettings v-model:show="isManualCompModalVisible" :data="data" @save="handleManualCompSave"
        @open-previous-employer="openPreviousEmployerModal" />

    <PreviousEmployer v-model:show="isPreviousEmployerModalVisible" :data="manualCompData"
        @save="handlePreviousEmployerSave" @cancel="handlePreviousEmployerCancel" />

    <PayrollConfiguration v-model:show="isPayrollConfigModalVisible" :data="data" @success="$emit('success')" />

    <BankingInformationModal v-model:show="isBankingInfoModalVisible" :data="data" @success="$emit('success')" />
</template>

<script setup>
import { ref, computed } from 'vue';
import { onClickOutside } from '@vueuse/core';
import ShowSalary from '../modals/ShowSalaryModal.vue';
import Allowance from '../modals/AllowanceModal.vue';
import ManualProcessingSettings from '../modals/ManualProcessingSettingsModal.vue';
import PreviousEmployer from '../modals/PreviousEmployerModal.vue';
import PayrollConfiguration from '../modals/PayrollConfigurationModal.vue';
import BankingInformationModal from '../modals/BankingInformationModal.vue';

import { useEmployeesDetails } from '../../../composables/useEmployeesDetails';
import { useEmployeesApi } from '../../../api/employees.api';

const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['success']);

const { handleUpdateDetails } = useEmployeesDetails();
const apiRequest = useEmployeesApi();

const isBankAccVisible = ref(false);
const isSalaryVisible = ref(false);
const isVerified = ref(false);
const revealedSalary = ref(null);
const revealedEffectiveDate = ref(null);
const pendingAction = ref(null);
const modalView = ref('verify');
const isPasswordModalVisible = ref(false);
const showAllowanceModal = ref(false);
const isManualCompModalVisible = ref(false);
const isPreviousEmployerModalVisible = ref(false);
const isPayrollConfigModalVisible = ref(false);
const isBankingInfoModalVisible = ref(false);

const showManualCompDropdown = ref(false);
const manualCompDropdownRef = ref(null);
onClickOutside(manualCompDropdownRef, () => {
    showManualCompDropdown.value = false;
});

const showAllowanceDropdown = ref(false);
const allowanceDropdownRef = ref(null);
onClickOutside(allowanceDropdownRef, () => {
    showAllowanceDropdown.value = false;
});

const allowanceInitialTab = ref('allowances');
const manualCompData = ref({
    previousEmployer: {
        hasPrevious: false, financials: {}
    }
});
const payrollConfigData = ref({
    paygroup: 'Monthlies',
    cba_status: 'Non Member',
    days_in_a_month: '26',
    release_through: 'Bank',
    remaining_period: '0',
    sc_stat: false,
    absences: '0',
    lates: '0',
    undertime: '0'
});
// ── Backend-driven allowances & benefits ──────────────────────────────────
const compensationAllowances = computed(() => props.data?.compensation?.allowances ?? []);
const compensationBenefits = computed(() => props.data?.compensation?.benefits ?? []);
const allowanceMethods = computed(() => props.data?.options?.allowance_method ?? []);

const manualSettings = computed(() => {
    const emp = props.data?.employee ?? {};
    return [
        {
            name: 'SSS',
            mode: emp.sss_type || 'Default',
            period: emp.sss_period_type || 'No Deduction',
            amount: emp.sss_amount || 0
        },
        {
            name: 'Pag-ibig',
            mode: emp.ibig_type || 'Default',
            period: emp.ibig_period_type || 'No Deduction',
            amount: emp.ibig_amount || 0
        },
        {
            name: 'Philhealth',
            mode: emp.philhealth_type || 'Default',
            period: emp.philhealth_period_type || 'No Deduction',
            amount: emp.philhealth_amount || 0
        }
    ];
});

const toggleBankAccount = () => {
    if (!isVerified.value && !isBankAccVisible.value) {
        pendingAction.value = 'bank';
        modalView.value = 'verify';
        clearErrors();
        isPasswordModalVisible.value = true;
    } else {
        isBankAccVisible.value = !isBankAccVisible.value;
    }
};

const maskAccountNumber = (accountNumber) => {
    if (!accountNumber) return 'N/A';
    const visibleDigits = 4;
    const maskedPart = '*'.repeat(accountNumber.length - visibleDigits);
    return maskedPart + accountNumber.slice(-visibleDigits);
};

const toggleInlineSalary = () => {
    if (!isVerified.value && !isSalaryVisible.value) {
        pendingAction.value = 'toggle';
        modalView.value = 'verify';
        clearErrors();
        isPasswordModalVisible.value = true;
    } else {
        isSalaryVisible.value = !isSalaryVisible.value;
    }
}

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};

const clearErrors = () => {
    // Logic to clear errors if any
};

const handleSalaryVerified = (salary, effectiveDate) => {
    isVerified.value = true;
    revealedSalary.value = salary;
    revealedEffectiveDate.value = effectiveDate;

    if (pendingAction.value === 'bank') {
        isBankAccVisible.value = true;
    } else {
        isSalaryVisible.value = true;
    }
};

const openHistoryModal = () => {
    if (!isVerified.value) {
        pendingAction.value = 'history';
        modalView.value = 'verify';
    } else {
        modalView.value = 'history';
    }
    isPasswordModalVisible.value = true;
};

const openPayrollConfigModal = () => {
    isPayrollConfigModalVisible.value = true;
};

const handlePayrollConfigSave = (data) => {
    payrollConfigData.value = data;
};

const openAllowanceModal = (tab = 'allowances') => {
    allowanceInitialTab.value = typeof tab === 'string' ? tab : 'allowances';
    showAllowanceModal.value = true;
};

const handleAllowanceSave = () => {
    // Re-fetch employee details from parent so compensation data is fresh
    emit('success');
};

const openManualCompModal = () => {
    isManualCompModalVisible.value = true;
};

const handleManualCompSave = async (payload) => {
    await handleUpdateDetails(payload, {
        successMessage: 'Manual processing settings updated successfully',
        errorMessage: 'Failed to update manual processing settings',
        onSuccess: async () => {
            // If previous employer was toggled to false, save that too
            if (payload.prev_employer === 0 && props.data.employee.prev_employer) {
                const prevPayload = {
                    id: props.data.employee.id,
                    prev_employer: 0,
                    type: 'previous_employer'
                };
                await handleUpdateDetails(prevPayload, {
                    successMessage: 'Previous employer details cleared',
                    errorMessage: 'Failed to clear previous employer details',
                });
            }
            emit('success');
        }
    });
};

const openPreviousEmployerModal = async () => {
    try {
        const res = await apiRequest.showPrevEmployer({ idacct: props.data.employee.id });
        manualCompData.value.previousEmployer = {
            name: res?.prev_employername || '',
            tin: res?.prev_tin || '',
            address: res?.prev_regaddr || '',
            zipCode: res?.prev_code || '',
            financials: {
                gross: Number(res?.prev_gross_amount || 0),
                taxable: Number(res?.prev_taxincome || 0),
                nonTaxable: Number(res?.prev_nontaxincome || 0),
                additionalExclusion: Number(res?.prev_additional_exclusion || 0),
                thirteenthMonth: Number(res?.prev_13th_month_pay || 0),
                deMinimis: Number(res?.prev_deminimis || 0),
                taxWithheld: Number(res?.prev_wtax || 0)
            },
            hasPrevious: props.data.employee.prev_employer ? true : false
        };
    } catch (e) {
        console.error("Failed to load previous employer data", e);
    }
    isPreviousEmployerModalVisible.value = true;
};

const handlePreviousEmployerSave = async (data) => {
    const payload = {
        id: props.data.employee.id,
        prev_employer: 1,
        employer: data.name,
        tin: data.tin,
        registered_address: data.address,
        zip_code: data.zipCode,
        gross: data.financials?.gross,
        taxable: data.financials?.taxable,
        nontax: data.financials?.nonTaxable,
        additional: data.financials?.additionalExclusion,
        month13th: data.financials?.thirteenthMonth,
        deminimis: data.financials?.deMinimis,
        taxwithheld: data.financials?.taxWithheld,
        type: 'previous_employer'
    };

    await handleUpdateDetails(payload, {
        successMessage: 'Previous employer details updated successfully',
        errorMessage: 'Failed to update previous employer details',
        onSuccess: () => {
            emit('success');
        }
    });
};

const handlePreviousEmployerCancel = () => {
    manualCompData.value.previousEmployer.hasPrevious = false;
};

// employeeDetails computed removed — data now comes from props.data.compensation
</script>