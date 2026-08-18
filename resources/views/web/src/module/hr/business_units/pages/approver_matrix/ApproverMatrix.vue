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
                <div class="modal-header border-b border-slate-100 dark:border-slate-800 px-6 py-4.5 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/40">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-100 dark:from-emerald-950/60 dark:to-teal-900/40 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center shadow-2xs">
                            <i class="mdi mdi-account-cog text-emerald-600 dark:text-emerald-400 text-xl"></i>
                        </div>
                        <div>
                            <h5 class="text-base font-black text-slate-900 dark:text-white tracking-tight">Approver Setup</h5>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Configure the approval chain and positions for this job level</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border-0 cursor-pointer"
                        @click="closeModal"
                        aria-label="Close"
                    >
                        <i class="mdi mdi-close text-xl"></i>
                    </button>
                </div>

                <!-- Body — two-panel layout -->
                <div class="modal-body p-0 max-h-[72vh] overflow-y-auto flex flex-col lg:flex-row">

                    <!-- ── LEFT PANEL: Setup Details ─────────────────────────── -->
                    <div class="lg:w-[280px] shrink-0 p-5 bg-slate-50/70 dark:bg-slate-800/40 border-b lg:border-b-0 lg:border-r border-slate-200/80 dark:border-slate-700/60 space-y-4.5">

                        <!-- Panel heading -->
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center">
                                <i class="mdi mdi-tune text-emerald-600 dark:text-emerald-400 text-xs"></i>
                            </div>
                            <span class="text-[10px] font-black text-slate-700 dark:text-slate-300 uppercase tracking-[0.16em]">Setup Details</span>
                        </div>

                        <!-- Job Level -->
                        <div>
                            <label class="flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                                <i class="mdi mdi-layers-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
                                Job Level
                            </label>
                            <c-select v-model="approvalSetup.lvlid" :options="filter.joblvl" placeholder="Select level" searchable />
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                                <i class="mdi mdi-toggle-switch-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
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
                            <label class="flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                                <i class="mdi mdi-briefcase-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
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
                    <div class="flex-1 p-5.5">

                        <!-- Panel heading -->
                        <div class="flex items-center gap-2 mb-5">
                            <div class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center">
                                <i class="mdi mdi-source-branch text-emerald-600 dark:text-emerald-400 text-xs"></i>
                            </div>
                            <span class="text-[10px] font-black text-slate-700 dark:text-slate-300 uppercase tracking-[0.16em]">Approval Chain</span>
                            <span class="ml-1.5 px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/80 dark:border-emerald-800/60 text-[10px] font-bold text-emerald-700 dark:text-emerald-300">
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
                            <p class="text-sm font-bold text-slate-600 dark:text-slate-300">No approvers added yet</p>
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
                                            class="w-8 h-8 rounded-full flex items-center justify-center text-[11px] font-black text-white shadow-2xs shrink-0 z-10"
                                            :style="getStepStyle(app.sort)"
                                        >
                                            {{ app.sort }}
                                        </div>
                                        <!-- Connecting line -->
                                        <div class="w-0.5 flex-1 bg-gradient-to-b from-slate-200 to-slate-100 dark:from-slate-700 dark:to-slate-800 min-h-[20px]"></div>
                                    </div>

                                    <!-- Step card -->
                                    <div class="flex-1 pb-4">
                                        <div class="rounded-xl border border-slate-200/80 dark:border-slate-700/60 bg-white dark:bg-slate-800/60 shadow-2xs overflow-hidden">

                                            <!-- Main approver row -->
                                            <div class="flex items-center gap-3 px-3.5 py-3">
                                                <img
                                                    :src="getProfileSrc(app.account.pic)"
                                                    alt=""
                                                    class="w-9 h-9 rounded-full ring-2 ring-white dark:ring-slate-700 object-cover shrink-0"
                                                />
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs sm:text-sm font-bold text-slate-800 dark:text-white truncate leading-tight">{{ app.account.approver_name }}</p>
                                                    <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ app.account.position_name }}</p>
                                                </div>

                                                <!-- Action buttons -->
                                                <div class="flex items-center gap-1 shrink-0">
                                                    <button
                                                        v-if="app.approver_sub.length < 1"
                                                        type="button"
                                                        title="Add sub-approver"
                                                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 border border-transparent hover:border-emerald-200/80 transition-all cursor-pointer"
                                                        @click="showForm('add_sub_app', index)"
                                                    >
                                                        <i class="mdi mdi-account-plus-outline text-sm"></i>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        title="Edit approver"
                                                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 border border-transparent hover:border-emerald-200/80 transition-all cursor-pointer"
                                                        @click="showForm('edit_app', index)"
                                                    >
                                                        <i class="mdi mdi-pencil text-sm"></i>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        title="Remove approver"
                                                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-transparent hover:border-rose-200/80 transition-all cursor-pointer"
                                                        @click.prevent="deleteForm(app, index, 'delete_approver')"
                                                    >
                                                        <i class="mdi mdi-trash-can-outline text-sm"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Sub-approver block -->
                                            <div
                                                v-if="app.approver_sub?.length"
                                                class="mx-3.5 mb-3.5 rounded-lg bg-teal-50/70 dark:bg-teal-950/30 border border-teal-200/70 dark:border-teal-900/60 px-3 py-2.5"
                                            >
                                                <div v-for="(sub, subIndex) in app.approver_sub" :key="subIndex" class="flex items-center gap-2.5">
                                                    <div class="w-5 h-5 rounded-full bg-teal-100 dark:bg-teal-900/50 flex items-center justify-center shrink-0">
                                                        <i class="mdi mdi-account-switch-outline text-teal-600 dark:text-teal-400 text-xs"></i>
                                                    </div>
                                                    <img :src="getProfileSrc(sub?.account?.pic)" class="w-7 h-7 rounded-full ring-1 ring-teal-300 dark:ring-teal-700 object-cover shrink-0" alt="" />
                                                    <div class="flex-1 min-w-0">
                                                        <span class="text-[9px] font-black text-teal-700 dark:text-teal-400 uppercase tracking-wider">Sub-Approver</span>
                                                        <p class="text-xs font-semibold text-slate-700 dark:text-slate-300 truncate leading-tight">{{ sub?.account?.approver_name }}</p>
                                                        <p class="text-[9px] text-slate-400 mt-0.5">{{ sub?.sdate }} – {{ sub?.edate }}</p>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        title="Edit sub-approver"
                                                        class="inline-flex items-center justify-center w-6 h-6 rounded-lg text-teal-600 hover:text-teal-800 hover:bg-teal-100 dark:hover:bg-teal-900/50 transition-all shrink-0 cursor-pointer"
                                                        @click="editSubApprover(sub, index)"
                                                    >
                                                        <i class="mdi mdi-pencil text-xs"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Edit approver inline form -->
                                            <div
                                                v-if="editApproverForm[index]"
                                                class="mx-3.5 mb-3.5 rounded-xl bg-emerald-50/60 dark:bg-emerald-950/20 border border-emerald-200/80 dark:border-emerald-800/50 p-3.5 space-y-2.5"
                                            >
                                                <div class="flex items-center gap-2">
                                                    <i class="mdi mdi-pencil text-emerald-600 text-sm"></i>
                                                    <span class="text-[10px] font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">Change Approver</span>
                                                </div>
                                                <c-select v-model="approver[`name${index}`]" :options="filter.employees" placeholder="Select approver" searchable />
                                                <div class="flex justify-end gap-2">
                                                    <button type="button" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all cursor-pointer" @click="cancelButton('main', index)">
                                                        Cancel
                                                    </button>
                                                    <button type="button" class="px-3.5 py-1.5 text-xs font-bold rounded-lg bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white shadow-2xs transition-all cursor-pointer" @click="saveForm('main', approver, index)">
                                                        Save
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Add / Edit sub-approver inline form -->
                                            <div
                                                v-if="addSubApproverForm[index]"
                                                class="mx-3.5 mb-3.5 rounded-xl bg-teal-50/60 dark:bg-teal-950/20 border border-teal-200/80 dark:border-teal-800/50 p-3.5 space-y-2.5"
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
                                                    <button type="button" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all cursor-pointer" @click="cancelButton('main', index)">
                                                        Cancel
                                                    </button>
                                                    <button type="button" class="px-3.5 py-1.5 text-xs font-bold rounded-lg bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white shadow-2xs transition-all cursor-pointer" @click="saveForm(text[index]?.checker, subApprover, index)">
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
                                        class="w-8 h-8 rounded-full border-2 border-dashed border-emerald-300 dark:border-emerald-700 flex items-center justify-center text-emerald-600 dark:text-emerald-400 hover:border-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 transition-all shrink-0 cursor-pointer"
                                        @click="showForm('add_approver')"
                                    >
                                        <i class="mdi mdi-plus text-base"></i>
                                    </button>
                                </div>
                                <div class="flex-1 pt-1.5">
                                    <button
                                        type="button"
                                        class="text-xs sm:text-sm font-bold text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 transition-colors cursor-pointer"
                                        @click="showForm('add_approver')"
                                    >
                                        Add Approver Step
                                    </button>
                                    <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">Append a new level to the sequential approval chain</p>
                                </div>
                            </div>

                            <!-- Add New Approver form -->
                            <div
                                v-if="addNewApprover"
                                class="ml-11 mt-3 rounded-2xl border border-emerald-200/80 dark:border-emerald-800/50 bg-emerald-50/60 dark:bg-emerald-950/20 p-4 space-y-3"
                            >
                                <div class="flex items-center gap-2 mb-1">
                                    <i class="mdi mdi-account-plus text-emerald-600 dark:text-emerald-400 text-base"></i>
                                    <span class="text-xs font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">New Approver</span>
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
                                    <button type="button" class="px-4 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all cursor-pointer" @click="cancelButton('new_approver')">
                                        Cancel
                                    </button>
                                    <button type="button" class="px-4.5 py-2 text-xs font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white shadow-sm shadow-emerald-600/25 transition-all cursor-pointer active:scale-98" @click.prevent="saveForm('new_approver', newapprover)">
                                        Add Approver
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer border-t border-slate-100 dark:border-slate-800 px-6 py-4 flex items-center justify-between gap-3 bg-slate-50/60 dark:bg-slate-900/30">
                    <button
                        type="button"
                        class="px-4.5 py-2 text-xs font-bold rounded-xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-all cursor-pointer"
                        @click="closeModal"
                    >
                        Close
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-bold rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white shadow-sm shadow-emerald-600/25 hover:shadow-md hover:shadow-emerald-600/35 transition-all cursor-pointer active:scale-98"
                        @click.prevent="saveAppmatrix"
                    >
                        <i class="mdi mdi-content-save-outline text-base"></i>
                        <span>Save Changes</span>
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
    "background: linear-gradient(135deg, #059669, #047857)",   // emerald — step 1
    "background: linear-gradient(135deg, #0d9488, #0f766e)",   // teal — step 2
    "background: linear-gradient(135deg, #0284c7, #0369a1)",   // sky — step 3
    "background: linear-gradient(135deg, #6366f1, #4f46e5)",   // indigo — step 4
    "background: linear-gradient(135deg, #d97706, #b45309)",   // amber — step 5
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
