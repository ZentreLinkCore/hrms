<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <Toast />
        <LoadingState :is-visible="isLoading" message="Loading approval matrix..." />

        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto w-full space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <ApproverMatrixHeader :classification="classification" :stats="stats" />
                <ApproverMatrixToolbar @add="showModal('add_approver')" />
                <ApproverMatrixTable
                    :rows="matrixRows"
                    :get-profile-src="getProfileSrc"
                    @edit="(row) => showModal('update_approver', row)"
                    @delete="deleteRowType"
                />
            </div>
        </main>

        <!-- ─── Approver Setup Modal ─────────────────────────────────────────── -->
        <Modal v-model:show="showModalDialog" dialogClass="max-w-3xl transition-all duration-300 ease-in-out">
            <div class="flex flex-col">

                <!-- Header -->
                <div class="modal-header border-b border-slate-100 dark:border-slate-800 px-5 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center shadow shadow-indigo-500/30">
                            <i class="mdi mdi-account-cog text-white text-lg"></i>
                        </div>
                        <div>
                            <h5 class="text-base font-black text-slate-900 dark:text-white tracking-tight">Approver Setup</h5>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500 font-medium mt-0.5">Configure the approval chain for this job level</p>
                        </div>
                    </div>
                    <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border-0" @click="closeModal" aria-label="Close">
                        <i class="mdi mdi-close text-lg"></i>
                    </button>
                </div>

                <!-- Body — two-panel layout -->
                <div class="modal-body p-0 max-h-[72vh] overflow-y-auto flex flex-col lg:flex-row">

                    <!-- ── LEFT PANEL: Setup Details ─────────────────────────── -->
                    <div class="lg:w-[280px] shrink-0 p-5 bg-slate-50/70 dark:bg-slate-800/40 border-b lg:border-b-0 lg:border-r border-slate-200 dark:border-slate-700/60 space-y-5">

                        <!-- Panel heading -->
                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded-lg bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center">
                                <i class="mdi mdi-tune text-indigo-600 dark:text-indigo-400 text-sm"></i>
                            </div>
                            <span class="text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.18em]">Setup Details</span>
                        </div>

                        <!-- Job Level -->
                        <div>
                            <label class="flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                                <i class="mdi mdi-layers-outline text-slate-400 text-sm"></i>
                                Job Level
                            </label>
                            <c-select v-model="approvalSetup.lvlid" :options="filter.joblvl" placeholder="Select level" searchable />
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                                <i class="mdi mdi-toggle-switch-outline text-slate-400 text-sm"></i>
                                Status
                            </label>
                            <c-select
                                v-model="approvalSetup.stat"
                                :options="[{ id: 1, text: 'Active' }, { id: 0, text: 'Inactive' }]"
                                placeholder="Select status"
                                searchable
                            />
                        </div>

                        <!-- Positions Under Approval -->
                        <div>
                            <label class="flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                                <i class="mdi mdi-briefcase-outline text-slate-400 text-sm"></i>
                                Positions Under Approval
                            </label>
                            <c-select
                                class="position-under"
                                v-model="approvalSetup.position_ids"
                                :options="filter.positions"
                                placeholder="Select positions"
                                searchable
                                multiple
                            />
                        </div>
                    </div>

                    <!-- ── RIGHT PANEL: Approval Chain ───────────────────────── -->
                    <div class="flex-1 p-5">

                        <!-- Panel heading -->
                        <div class="flex items-center gap-2.5 mb-5">
                            <div class="w-6 h-6 rounded-lg bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center">
                                <i class="mdi mdi-source-branch text-indigo-600 dark:text-indigo-400 text-sm"></i>
                            </div>
                            <span class="text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.18em]">Approval Chain</span>
                            <span class="ml-1 px-2 py-0.5 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-[10px] font-bold text-indigo-600 dark:text-indigo-400">
                                {{ approverList.length }} step{{ approverList.length !== 1 ? 's' : '' }}
                            </span>
                        </div>

                        <!-- Empty chain placeholder -->
                        <div
                            v-if="approverList.length === 0 && !addNewApprover"
                            class="mb-5 flex flex-col items-center justify-center py-8 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 text-center"
                        >
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-3">
                                <i class="mdi mdi-account-multiple-outline text-2xl text-slate-400 dark:text-slate-500"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-500 dark:text-slate-400">No approvers added yet</p>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Click "Add Approver" below to start building the chain</p>
                        </div>

                        <!-- Vertical timeline -->
                        <div class="space-y-0">
                            <template v-for="(app, index) in approverList.slice().sort((a, b) => a.sort - b.sort)" :key="index">
                                <div class="flex gap-3">

                                    <!-- Step indicator column -->
                                    <div class="flex flex-col items-center shrink-0 w-9">
                                        <!-- Numbered badge -->
                                        <div
                                            class="w-9 h-9 rounded-full flex items-center justify-center text-[12px] font-black text-white shadow-md shrink-0 z-10"
                                            :style="getStepStyle(app.sort)"
                                        >
                                            {{ app.sort }}
                                        </div>
                                        <!-- Connecting line -->
                                        <div class="w-0.5 flex-1 bg-gradient-to-b from-slate-200 to-slate-100 dark:from-slate-700 dark:to-slate-800 min-h-[20px]"></div>
                                    </div>

                                    <!-- Step card -->
                                    <div class="flex-1 pb-4">
                                        <div class="rounded-xl border border-slate-200/80 dark:border-slate-700/60 bg-white dark:bg-slate-800/60 overflow-hidden">

                                            <!-- Main approver row -->
                                            <div class="flex items-center gap-3 px-3.5 py-3">
                                                <img
                                                    :src="getProfileSrc(app.account.pic)"
                                                    alt=""
                                                    class="w-9 h-9 rounded-full ring-2 ring-white dark:ring-slate-700 object-cover shrink-0"
                                                />
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-bold text-slate-800 dark:text-white truncate leading-tight">{{ app.account.approver_name }}</p>
                                                    <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ app.account.position_name }}</p>
                                                </div>

                                                <!-- Action buttons — always visible -->
                                                <div class="flex items-center gap-1 shrink-0">
                                                    <button
                                                        v-if="app.approver_sub.length < 1"
                                                        type="button"
                                                        title="Add sub-approver"
                                                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-teal-50 dark:hover:bg-teal-950/40 border border-transparent hover:border-teal-200/80 transition-all"
                                                        @click="showForm('add_sub_app', index)"
                                                    >
                                                        <i class="mdi mdi-account-plus-outline text-sm"></i>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        title="Edit approver"
                                                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/40 border border-transparent hover:border-indigo-200/80 transition-all"
                                                        @click="showForm('edit_app', index)"
                                                    >
                                                        <i class="mdi mdi-pencil text-sm"></i>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        title="Remove approver"
                                                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-transparent hover:border-rose-200/80 transition-all"
                                                        @click.prevent="deleteForm(app, index, 'delete_approver')"
                                                    >
                                                        <i class="mdi mdi-trash-can-outline text-sm"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Sub-approver block -->
                                            <div
                                                v-if="app.approver_sub?.length"
                                                class="mx-3.5 mb-3.5 rounded-lg bg-teal-50 dark:bg-teal-950/25 border border-teal-100 dark:border-teal-800/50 px-3 py-2.5"
                                            >
                                                <div v-for="(sub, subIndex) in app.approver_sub" :key="subIndex" class="flex items-center gap-2.5">
                                                    <div class="w-5 h-5 rounded-full bg-teal-100 dark:bg-teal-900/50 flex items-center justify-center shrink-0">
                                                        <i class="mdi mdi-account-switch-outline text-teal-600 dark:text-teal-400 text-xs"></i>
                                                    </div>
                                                    <img :src="getProfileSrc(sub?.account?.pic)" class="w-7 h-7 rounded-full ring-1 ring-teal-200 dark:ring-teal-700 object-cover shrink-0" alt="" />
                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="text-[9px] font-black text-teal-600 dark:text-teal-400 uppercase tracking-wider">Sub-Approver</span>
                                                        </div>
                                                        <p class="text-xs font-semibold text-slate-700 dark:text-slate-300 truncate leading-tight">{{ sub?.account?.approver_name }}</p>
                                                        <p class="text-[9px] text-slate-400 mt-0.5">{{ sub?.sdate }} – {{ sub?.edate }}</p>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        title="Edit sub-approver"
                                                        class="inline-flex items-center justify-center w-6 h-6 rounded-lg text-teal-500 hover:text-teal-700 hover:bg-teal-100 dark:hover:bg-teal-900/50 transition-all shrink-0"
                                                        @click="editSubApprover(sub, index)"
                                                    >
                                                        <i class="mdi mdi-pencil text-xs"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Edit approver inline form -->
                                            <div
                                                v-if="editApproverForm[index]"
                                                class="mx-3.5 mb-3.5 rounded-lg bg-indigo-50 dark:bg-indigo-950/20 border border-indigo-200/80 dark:border-indigo-800/50 p-3 space-y-2.5"
                                            >
                                                <div class="flex items-center gap-2">
                                                    <i class="mdi mdi-pencil text-indigo-500 text-sm"></i>
                                                    <span class="text-[10px] font-black text-indigo-700 dark:text-indigo-400 uppercase tracking-wider">Change Approver</span>
                                                </div>
                                                <c-select v-model="approver[`name${index}`]" :options="filter.employees" placeholder="Select approver" searchable />
                                                <div class="flex justify-end gap-2">
                                                    <button type="button" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all" @click="cancelButton('main', index)">
                                                        Cancel
                                                    </button>
                                                    <button type="button" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white shadow-sm shadow-indigo-500/25 transition-all" @click="saveForm('main', approver, index)">
                                                        Save
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Add / Edit sub-approver inline form -->
                                            <div
                                                v-if="addSubApproverForm[index]"
                                                class="mx-3.5 mb-3.5 rounded-lg bg-teal-50 dark:bg-teal-950/20 border border-teal-200/80 dark:border-teal-800/50 p-3 space-y-2.5"
                                            >
                                                <div class="flex items-center gap-2">
                                                    <i class="mdi mdi-account-plus text-teal-600 text-sm"></i>
                                                    <span class="text-[10px] font-black text-teal-700 dark:text-teal-400 uppercase tracking-wider">{{ text[index]?.title }}</span>
                                                </div>
                                                <c-select v-model="subApprover['name' + index]" :options="filter.employees" placeholder="Select sub approver" searchable />
                                                <div class="grid grid-cols-2 gap-2">
                                                    <v-date-picker v-model:value="subApprover['startDate' + index]" format="YYYY-MM-DD" value-type="format" placeholder="Start date" />
                                                    <v-date-picker v-model:value="subApprover['endDate' + index]" format="YYYY-MM-DD" value-type="format" placeholder="End date" />
                                                </div>
                                                <div class="flex justify-end gap-2">
                                                    <button type="button" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all" @click="cancelButton('main', index)">
                                                        Cancel
                                                    </button>
                                                    <button type="button" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white shadow-sm shadow-teal-500/25 transition-all" @click="saveForm(text[index]?.checker, subApprover, index)">
                                                        {{ text[index]?.button }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Dotted "Add Approver" step -->
                            <div class="flex gap-3 items-start">
                                <div class="flex flex-col items-center shrink-0 w-9">
                                    <button
                                        type="button"
                                        class="w-9 h-9 rounded-full border-2 border-dashed border-indigo-300 dark:border-indigo-700 flex items-center justify-center text-indigo-400 dark:text-indigo-500 hover:border-indigo-400 dark:hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/30 transition-all shrink-0"
                                        @click="showForm('add_approver')"
                                    >
                                        <i class="mdi mdi-plus text-lg"></i>
                                    </button>
                                </div>
                                <div class="flex-1 pt-2">
                                    <button
                                        type="button"
                                        class="text-sm font-bold text-indigo-500 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors"
                                        @click="showForm('add_approver')"
                                    >
                                        Add Approver
                                    </button>
                                    <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">Add a new step to the approval chain</p>
                                </div>
                            </div>

                            <!-- Add New Approver form -->
                            <div
                                v-if="addNewApprover"
                                class="ml-12 mt-3 rounded-xl border border-indigo-200/80 dark:border-indigo-800/50 bg-indigo-50/60 dark:bg-indigo-950/20 p-4 space-y-3"
                            >
                                <div class="flex items-center gap-2 mb-1">
                                    <i class="mdi mdi-account-plus text-indigo-600 dark:text-indigo-400 text-base"></i>
                                    <span class="text-xs font-black text-indigo-700 dark:text-indigo-400 uppercase tracking-wider">New Approver</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Approver Type</label>
                                        <c-select v-model="newapprover.approver_type" :options="filter.approver_type" placeholder="Select type" />
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Approver Name</label>
                                        <c-select v-model="newapprover.approver" :options="filter.employees" placeholder="Select employee" searchable />
                                    </div>
                                </div>
                                <div class="flex justify-end gap-2 pt-1">
                                    <button type="button" class="px-4 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all" @click="cancelButton('new_approver')">
                                        Cancel
                                    </button>
                                    <button type="button" class="px-4 py-2 text-xs font-bold rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white shadow-md shadow-indigo-500/25 transition-all" @click.prevent="saveForm('new_approver', newapprover)">
                                        Add Approver
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer border-t border-slate-100 dark:border-slate-800 px-5 py-4 flex items-center justify-between gap-3">
                    <button
                        type="button"
                        class="px-4 py-2.5 text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all"
                        @click="closeModal"
                    >
                        Close
                    </button>
                    <button
                        type="button"
                        class="px-6 py-2.5 text-sm font-bold rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white shadow-md shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all active:scale-[0.97]"
                        @click.prevent="saveAppmatrix"
                    >
                        <i class="mdi mdi-content-save-outline mr-1.5"></i>
                        Save Changes
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>

<script setup>
import LoadingState from "@/src/components/LoadingState.vue";
import Modal from "@/src/components/Modal.vue";
import { useApproverMatrix } from "../../composables/useApproverMatrix";

import ApproverMatrixHeader from "../../components/approver_matrix/ApproverMatrixHeader.vue";
import ApproverMatrixToolbar from "../../components/approver_matrix/ApproverMatrixToolbar.vue";
import ApproverMatrixTable from "../../components/approver_matrix/ApproverMatrixTable.vue";

const STEP_GRADIENTS = [
    "background: linear-gradient(135deg, #34d399, #059669)",   // teal/emerald — step 1
    "background: linear-gradient(135deg, #818cf8, #6366f1)",   // indigo/violet — step 2
    "background: linear-gradient(135deg, #fbbf24, #f59e0b)",   // amber/orange  — step 3
    "background: linear-gradient(135deg, #38bdf8, #0ea5e9)",   // sky/cyan       — step 4
    "background: linear-gradient(135deg, #f472b6, #ec4899)",   // rose/pink      — step 5
];

function getStepStyle(sort) {
    return STEP_GRADIENTS[(Number(sort) - 1) % STEP_GRADIENTS.length];
}

const {
    classification,
    matrixRows,
    stats,
    isLoading,
    showModalDialog,
    filter,
    approvalSetup,
    approverList,
    approver,
    subApprover,
    newapprover,
    text,
    addNewApprover,
    addSubApproverForm,
    editApproverForm,
    getProfileSrc,
    showModal,
    closeModal,
    showForm,
    cancelButton,
    saveForm,
    deleteForm,
    editSubApprover,
    saveAppmatrix,
    deleteRowType,
} = useApproverMatrix();
</script>

<style scoped>
.position-under > .select-input {
    height: 15vh;
    border-top: none !important;
    border-right: none !important;
    border-left: none !important;
    border-bottom: 1px solid var(--falcon-gray-300) !important;
    background-color: transparent !important;
    border-radius: 0 !important;
}
</style>
