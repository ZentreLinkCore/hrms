<style scoped>
.approver-list {
    padding-bottom: 0.25rem;
    white-space: nowrap;
}

.approver-column {
    display: inline-block !important;
    width: 16rem;
    white-space: normal;
    vertical-align: top;
    margin-right: 1rem;
}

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

<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading approval matrix..." />

        <!-- Back Navigation & Breadcrumbs -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex items-center gap-2 text-sm font-semibold">
                    <li>
                        <router-link to="/hr/business-units" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                            <i class="mdi mdi-home text-base"></i>
                        </router-link>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <router-link to="/hr/business-units" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors uppercase tracking-wider text-[10px]">Business Units</router-link>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-800 dark:text-slate-200 font-bold uppercase tracking-wider text-[10px]">Approver Matrix</span>
                    </li>
                </ol>
            </nav>

            <router-link to="/hr/business-units"
                class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors group">
                <i class="fa fa-arrow-left transition-transform group-hover:-translate-x-1"></i>
                Back to Business Units
            </router-link>
        </div>

        <!-- Header Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200/60 bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-lg dark:border-slate-700 mb-6">
            <!-- Decorative Background Glows -->
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-indigo-500/10 blur-2xl"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6 z-1">
                <div class="flex items-center gap-5">
                    <!-- Icon Container -->
                    <div class="hidden sm:flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-800/80 border border-slate-700/50 shadow-inner">
                        <img class="h-10 w-10 object-contain" src="/public/assets/images/illustrations/approval.png" alt="Approver Matrix" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white tracking-tight">
                            Approver <span class="text-teal-400">Matrix</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-400 max-w-3xl leading-relaxed">
                            Approver matrix is a list of approvers, roles, and limits for decision approvals.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar & Actions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm mb-6 p-4">
            <div class="flex items-center justify-between gap-4">
                <span class="text-sm font-black text-slate-800 dark:text-slate-200 tracking-tight">Setup List</span>
                
                <button class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition-all cursor-pointer whitespace-nowrap" 
                        type="button" @click="showModal('add_approver')">
                    <i class="fas fa-plus"></i>
                    <span>Add Approver</span>
                </button>
            </div>
        </div>

        <!-- Render List (Table) View -->
        <div class="overflow-x-auto scrollbar-thin border border-slate-200/60 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 shadow-sm">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50 text-slate-400 dark:text-slate-500 uppercase tracking-wider font-black">
                        <th class="px-6 py-3 whitespace-nowrap">Job Level</th>
                        <th class="px-6 py-3 whitespace-nowrap">Approvers</th>
                        <th class="px-6 py-3 whitespace-nowrap">Positions Under Approval</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Status</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr v-for="row in appmatrix" :key="row.id"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">{{ row.lvlname }}</td>
                        
                        <!-- Approvers Avatar List -->
                        <td class="px-6 py-4">
                            <div class="space-y-3" v-if="row.approver_list && row.approver_list.length > 0">
                                <div v-for="approver in row.approver_list" :key="approver.id" class="flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-full ring-2 ring-slate-100 dark:ring-slate-800 overflow-hidden bg-slate-100 flex-shrink-0">
                                        <img class="w-full h-full object-cover" 
                                             :src="approver.account.pic ? (approver.account.pic.startsWith('http') || approver.account.pic.startsWith('/') ? approver.account.pic : `/assets/images/profile/${approver.account.pic}`) : '/assets/images/profile/default.webp'" 
                                             alt="Approver" />
                                    </div>
                                    <div>
                                        <h6 class="text-[9px] font-black text-teal-600 dark:text-teal-400 uppercase tracking-wider leading-none">Approver {{ approver.sort }}</h6>
                                        <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ approver.account.approver_name }}</span>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-slate-400 dark:text-slate-550 italic">No Approver Found</div>
                        </td>

                        <!-- Positions Badges -->
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5" v-if="row.positions && row.positions.length > 0">
                                <span v-for="pos in row.positions" :key="pos.id" 
                                      class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-teal-50 dark:bg-teal-950/20 text-teal-600 dark:text-teal-400 border border-teal-100/50 dark:border-teal-900/30">
                                    {{ pos.text }}
                                </span>
                            </div>
                            <div v-else class="text-slate-400 dark:text-slate-550 italic">No Position Listed</div>
                        </td>

                        <!-- Status Badge -->
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border',
                                row.status === 1 
                                    ? 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-900/30'
                                    : 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-600 border-rose-100 dark:border-rose-900/30'
                            ]">
                                {{ row.status === 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 justify-center">
                                <button @click="showModal('update_approver', row)"
                                        class="inline-flex items-center justify-center p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer shadow-sm"
                                        title="Sequence Setup">
                                    <i class="far fa-edit text-xs"></i>
                                </button>
                                <button @click="deleteRowType(row.id)"
                                        class="inline-flex items-center justify-center p-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-600 border border-rose-100 dark:border-rose-900/30 hover:bg-rose-100 dark:hover:bg-rose-950/40 transition-all cursor-pointer shadow-sm"
                                        title="Delete">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!appmatrix || appmatrix.length === 0">
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-users-slash text-2xl text-slate-300 dark:text-slate-600"></i>
                                <span>No approver matrices listed.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Setup Modal -->
        <Modal v-model:show="showModalDialog" dialogClass="modal-lg">
            <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-3xl shadow-xl overflow-hidden">
                <div class="modal-header border-b border-slate-100 dark:border-slate-800/80 p-4">
                    <h5 class="modal-title text-sm font-black text-slate-800 dark:text-white">Approver Setup</h5>
                    <button type="button" class="btn-close dark:invert border-0" @click="showModalDialog = false" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-5">
                    <form>
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <!-- Left: Basic Config Inputs -->
                            <div class="lg:col-span-4 space-y-4 border-b lg:border-b-0 lg:border-r border-slate-200/60 dark:border-slate-800 pb-6 lg:pb-0 lg:pr-6">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Job Level</label>
                                    <c-select class="w-100"
                                        v-model="approvalSetup.lvlid"
                                        :options="filter.joblvl"
                                        :placeholder="'Select Level'"
                                        searchable
                                    />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Status</label>
                                    <c-select class="w-100"
                                        v-model="approvalSetup.stat"
                                        :options="[
                                            { id: 1, text: 'Active' },
                                            { id: 0, text: 'Inactive' }
                                        ]"
                                        :placeholder="'Select Status'"
                                        searchable
                                    />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Positions Under Approval</label>
                                    <c-select class="w-100 position-under"
                                        v-model="approvalSetup.position_ids"
                                        :options="filter.positions"
                                        :placeholder="'Select Positions'"
                                        searchable
                                        multiple
                                    />
                                </div>
                            </div>

                            <!-- Right: Approvers Sequence list -->
                            <div class="lg:col-span-8 flex flex-col">
                                <h4 class="text-[11px] font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider mb-3">Approver Sequence Flow</h4>
                                
                                <div class="approver-list overflow-x-auto scrollbar-thin flex gap-4 pb-4">
                                    <!-- Card items -->
                                    <div class="approver-column bg-slate-50 dark:bg-slate-950 p-4 border border-slate-200 dark:border-slate-800 rounded-2xl flex-shrink-0 relative" 
                                         v-for="(app, index) in approverList.slice().sort((a, b) => a.sort - b.sort)" 
                                         :key="index">
                                        
                                        <div class="flex flex-col h-full justify-between">
                                            <!-- Card Header & Dropdown actions -->
                                            <div class="flex items-center justify-between border-b border-slate-200/50 dark:border-slate-800/80 pb-2 mb-3">
                                                <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Approver {{ app.sort }}</h5>
                                                
                                                <div class="dropdown font-sans-serif position-static d-inline-block">
                                                    <button class="btn btn-link text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 btn-sm p-0 border-0 dropdown-toggle dropdown-caret-none" type="button" id="dropdown-approver-1" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                                                         <i class="fas fa-ellipsis-h text-xs leading-none"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end border dark:border-slate-800 py-2 shadow-sm" aria-labelledby="dropdown-approver-1">
                                                        <a class="dropdown-item py-1.5 text-xs text-slate-700 dark:text-slate-300" type="button" v-if="app.approver_sub.length < 1" @click="showForm('add_sub_app', index)">Add Sub Approver</a>
                                                        <a class="dropdown-item py-1.5 text-xs text-slate-700 dark:text-slate-300" type="button" @click="showForm('edit_app', index)">Edit Approver</a>
                                                        <div class="dropdown-divider dark:border-slate-800"></div>
                                                        <a class="dropdown-item py-1.5 text-xs text-danger" type="button" @click.prevent="deleteForm(app, index, 'delete_approver')">Delete Approver</a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Approver info -->
                                            <div class="flex items-center gap-2.5 mb-3">
                                                <div class="h-9 w-9 rounded-full ring-2 ring-slate-100 dark:ring-slate-800 overflow-hidden bg-slate-100 flex-shrink-0">
                                                    <img class="w-full h-full object-cover" 
                                                         :src="app.account.pic ? (app.account.pic.startsWith('http') || app.account.pic.startsWith('/') ? app.account.pic : '/assets/images/profile/' + app.account.pic) : '/assets/images/profile/default.webp'" 
                                                         alt="Approver" />
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-bold text-slate-800 dark:text-white truncate leading-tight">{{ app.account.approver_name }}</p>
                                                    <p class="text-[10px] text-slate-400 dark:text-slate-500 truncate mt-0.5">{{ app.account.position_name }}</p>
                                                </div>
                                            </div>

                                            <!-- Sub-approvers details -->
                                            <div v-if="app.approver_sub && Array.isArray(app.approver_sub) && app.approver_sub.length > 0" class="mt-2 pt-2 border-t border-slate-200/50 dark:border-slate-800/80">
                                                <div v-for="(sub, subIndex) in app.approver_sub" :key="subIndex">
                                                    <h6 class="text-[9px] font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider mb-2">Sub-Approver</h6>
                                                    <div class="flex gap-2">
                                                        <div class="h-8 w-8 rounded-full ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden bg-slate-100 flex-shrink-0 mt-0.5">
                                                            <img class="w-full h-full object-cover" 
                                                                 :src="sub?.['account']['pic'] ? (sub?.['account']['pic'].startsWith('http') || sub?.['account']['pic'].startsWith('/') ? sub?.['account']['pic'] : '/assets/images/profile/' + sub?.['account']['pic']) : '/assets/images/profile/default.webp'" 
                                                                 alt="Sub Approver" />
                                                        </div>
                                                        <div class="min-w-0 flex-1">
                                                            <div class="flex justify-between items-start gap-1">
                                                                <p class="text-[10px] font-bold text-slate-700 dark:text-slate-300 truncate leading-tight">{{ sub?.['account']['approver_name'] }}</p>
                                                                
                                                                <div class="dropdown font-sans-serif position-static d-inline-block">
                                                                    <button class="btn btn-link text-slate-400 hover:text-slate-600 p-0 border-0 dropdown-toggle dropdown-caret-none" type="button" id="dropdown-sub-approver-1" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                                                                        <i class="fas fa-ellipsis-h text-[10px] leading-none"></i>
                                                                    </button>
                                                                    <div class="dropdown-menu dropdown-menu-end border dark:border-slate-800 py-1 shadow-sm" aria-labelledby="dropdown-sub-approver-1">
                                                                        <a class="dropdown-item py-1 text-[11px] text-slate-700 dark:text-slate-300" @click="editSubApprover(sub, index, 'edit_sub')">Edit Sub</a>
                                                                        <div class="dropdown-divider dark:border-slate-800"></div>
                                                                        <a class="dropdown-item py-1 text-[11px] text-danger" @click="deleteForm(sub, index, 'delete_sub')">Delete Sub</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="text-[9px] text-slate-400 dark:text-slate-500 truncate">{{ sub?.['account']['position_name'] }}</p>
                                                            <div class="text-[8px] font-bold text-slate-400 dark:text-slate-500 mt-1 leading-none">
                                                                {{ sub['sdate'] }} to {{ sub['edate'] }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Edit Approver Field form -->
                                            <div class="mt-3 bg-white dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800 p-3 rounded-xl shadow-inner text-xs" v-if="editApproverForm[index]">
                                                <h6 class="text-[10px] font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider mb-2">Edit Approver</h6>
                                                <div class="space-y-3">
                                                    <div>
                                                        <label class="block text-[9px] text-slate-400 font-semibold mb-1">Employee Name</label>
                                                        <c-select class="w-100"
                                                            v-model="approver[`name${index}`]"
                                                            :options="filter.employees" 
                                                            placeholder="Select Approver"
                                                            searchable
                                                        />
                                                    </div>
                                                    <div class="flex items-center gap-1.5 justify-end mt-2">
                                                        <button type="button" class="px-2 py-1 text-[10px] font-semibold text-slate-500 hover:text-slate-700" @click="cancelButton('main', index)">Cancel</button>
                                                        <button type="button" class="px-3 py-1 text-[10px] font-bold bg-teal-600 text-white rounded-lg hover:bg-teal-700" @click="saveForm('main', approver, index)">Save</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Add/Edit Sub Approver Form -->
                                            <div class="mt-3 bg-white dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800 p-3 rounded-xl shadow-inner text-xs" v-if="addSubApproverForm[index]">
                                                <h6 class="text-[10px] font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider mb-2">{{ text[index].title }}</h6>
                                                <form @submit.prevent="saveForm(text[index].checker, subApprover, index)" class="space-y-2">
                                                    <div>
                                                        <label class="block text-[9px] text-slate-400 font-semibold mb-1">Sub Approver Name</label>
                                                        <c-select class="w-100"
                                                            v-model="subApprover['name' + index]"
                                                            :options="filter.employees" 
                                                            placeholder="Select Sub Approver"
                                                            searchable
                                                        />
                                                    </div>
                                                    <div>
                                                        <label class="block text-[9px] text-slate-400 font-semibold mb-1">Start Date</label>
                                                        <v-date-picker class="w-100"
                                                            v-model:value="subApprover['startDate' + index]"
                                                            format="YYYY-MM-DD"
                                                            valueType="format"
                                                            placeholder="Start Date"
                                                            :inputClass="'form-control fs-10'"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label class="block text-[9px] text-slate-400 font-semibold mb-1">End Date</label>
                                                        <v-date-picker class="w-100"
                                                            v-model:value="subApprover['endDate' + index]"
                                                            format="YYYY-MM-DD"
                                                            valueType="format"
                                                            placeholder="End Date"
                                                            :inputClass="'form-control fs-10'"
                                                        />
                                                    </div>
                                                    <div class="flex items-center gap-1.5 justify-end mt-3">
                                                        <button type="button" class="px-2 py-1 text-[10px] font-semibold text-slate-500 hover:text-slate-700" @click="cancelButton('main', index)">Cancel</button>
                                                        <button type="submit" class="px-3 py-1 text-[10px] font-bold bg-teal-600 text-white rounded-lg hover:bg-teal-700">{{ text[index].button }}</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-teal-600 dark:text-teal-400 hover:underline cursor-pointer" type="button" @click="showForm('add_approver')">
                                    <i class="fas fa-plus"></i>
                                    <span>Add New Approver</span>
                                </button>
                            </div>

                            <!-- Add New Approver sidebar form inside modal -->
                            <div class="lg:col-span-12 mt-4 pt-4 border-t border-slate-200 dark:border-slate-800" v-if="addNewApprover">
                                <h4 class="text-[11px] font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider mb-3">Add New Approver</h4>
                                <form class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Approver Type</label>
                                        <c-select class="w-100"
                                            v-model="newapprover.approver_type"
                                            :options="filter.approver_type" 
                                            placeholder="Select Approver Type"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Approver Name</label>
                                        <c-select class="w-100"
                                            v-model="newapprover.approver"
                                            :options="filter.employees" 
                                            placeholder="Select Employee"
                                            searchable
                                        />
                                    </div>
                                    <div class="sm:col-span-2 flex items-center justify-end gap-2 mt-2">
                                        <button type="button" class="px-4 py-2 text-xs font-semibold rounded-lg text-slate-500 hover:text-slate-700" @click="cancelButton('new_approver', index)">Cancel</button>
                                        <button type="button" class="px-5 py-2 text-xs font-bold bg-teal-600 text-white rounded-lg hover:bg-teal-700 shadow-sm" @click.prevent="saveForm('new_approver', newapprover)">Add Approver</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div class="modal-footer border-t border-slate-100 dark:border-slate-800/80 p-4 flex justify-between gap-4">
                    <button type="button" class="px-4 py-2 text-xs font-semibold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer" @click="showModalDialog = false">Close</button>
                    <button type="button" class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all cursor-pointer" @click.prevent="saveAppmatrix">Save Changes</button>
                </div>
            </div>
        </Modal>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from "vue-router";
import { useToast } from "primevue/usetoast";
import LoadingState from "@/src/components/LoadingState.vue";
import Modal from '@/src/components/Modal.vue';

const toast = useToast();
const route = useRoute();
const router = useRouter();

const appmatrix = ref([]);
const subApprover = ref([]);

const isLoading = ref(false);
const showSubApprover = ref([]);
const addNewApprover = ref(false);
const approverList = ref([]);
const approvalSetup = ref({});
const approver = ref({});
const addSubApproverForm = ref([]);
const editApproverForm = ref([]);
const filter = ref({});
const text = ref([]);
const newapprover = ref({});
const deleteIds = ref([]);
const showModalDialog = ref(false);

const getApproverMatrix = async (params = {}) => {
    isLoading.value = true;
    params = {
        unit: route.query.classification,
    };
    
    await http.get("api/hr/appmatrix", { params }).then((res) => {
        appmatrix.value = res.data;
        isLoading.value = false;
    }).catch(() => {
        isLoading.value = false;
    });
};

const showModal = (type, row) => {
    showModalDialog.value = true;
    http.post("api/hr/showFilter").then((res) => {
        filter.value = res.data;
        
        if(type === 'update_approver') {
            approvalSetup.value = row;
            approverList.value = approvalSetup.value.approver_list.map(item => ({ ...item })) ?? [];
            
            approvalSetup.value.position_ids = approvalSetup.value.positions.map(pos => pos.id) ?? [];
            approvalSetup.value.stat = row.status;

            addSubApproverForm.value = [];
            editApproverForm.value = [];   
        } else {
            approvalSetup.value = {
                id: 0,
                unitid: appmatrix.value.idunit,
                lvlid: null,
                stat: 1,
                position_ids: [],
            };
        }
    });
};

const showForm = (type, index) => {
    if (!filter.value.originalEmployees) {
        filter.value.originalEmployees = [...filter.value.employees];
    }

    filter.value.employees = filter.value.originalEmployees.filter(employee =>
        !approverList.value.some(approver => approver.idacct === employee.id)
    ) || [];

    if (type === 'add_approver') {
        addNewApprover.value = true;
        addSubApproverForm.value = [];
        editApproverForm.value = [];
        newapprover.value = {};

        const approverTypeList = [
            { id: 1, text: 'Approver 1' },
            { id: 2, text: 'Approver 2' },
            { id: 3, text: 'Approver 3' },
            { id: 4, text: 'Approver 4' },
            { id: 5, text: 'Approver 5' }
        ];

        filter.value.approver_type = approverTypeList.filter(type =>
            !approverList.value.some(approver => approver.sort === type.id)
        );

    } else if (type === 'delete_approver') {
        approverList.value.splice(index, 1);
    } else if (type === 'delete_sub') {
        showSubApprover.value[index] = false;
        
    } else if (type === 'add_sub_app') {
        text.value[index] = {
            title: 'Add Sub Approver',
            button: 'Add',
            checker: 'addSub'
        };
        subApprover.value['id' + index] = null;
        subApprover.value['name' + index] = null;
        subApprover.value['startDate' + index] = null;
        subApprover.value['endDate' + index] = null;

        addSubApproverForm.value[index] = true;
        editApproverForm.value[index] = false;
    } else if (type === 'edit_app') { 
        approver.value['name' + index] = approverList.value[index].account.id;
        editApproverForm.value[index] = true;
        addSubApproverForm.value[index] = false;
    }
};

const cancelButton = (type, index) => {
    addSubApproverForm.value[index] = false;
    editApproverForm.value[index] = false;
    
    if (type === 'new_approver') {
        addNewApprover.value = false;
    }
};

const isSaving = ref(false);

const saveForm = async (type, data, index) => {
    if (isSaving.value) {
        return;
    }
    isSaving.value = true;

    let params = {};

    if (type === 'new_approver') {
        params = {
            id: data['approver'],
        };
    } else {
        if (!data['name' + index]) {
            toast.add({
                severity: 'warn',
                summary: 'Warning',
                detail: 'Approver ' + (index + 1) + ' cannot be empty!',
                life: 3000
            });
            isSaving.value = false;
            return;
        }

        params = {
            id: data['name' + index],
        };
    }

    try {
        const res = await http.post("api/hr/approverFormControl", params);
        const response = res.data;

        if (type === 'new_approver') {
            approverList.value.push({
                account: response,
                id: 0,
                approver_matrix_id: approvalSetup.value.id,
                approver_sub: [],
                sort: data['approver_type'],
                idacct: data['approver']
            });
            editApproverForm.value.push(false);
            addSubApproverForm.value.push(false);
            addNewApprover.value = false;
        }

        if (type === 'main') {
            approverList.value[index].account = response;
            editApproverForm.value[index] = false;
        }

        if (type === 'addSub') {
            if (!approverList.value[index]) {
                console.error(`Approver at index ${index} does not exist.`);
                isSaving.value = false;
                return;
            }

            if (!approverList.value[index].approver_sub) {
                approverList.value[index].approver_sub = [];
            }

            approverList.value[index].approver_sub.push({
                account: response,
                id: 0,
                sdate: data['startDate' + index],
                edate: data['endDate' + index]
            });
            addSubApproverForm.value[index] = false;
        }

        if (type === 'editSub') {
            approverList.value[index].approver_sub = [{
                account: response,
                id: data['id' + index],
                sdate: data['startDate' + index],
                edate: data['endDate' + index]
            }];
            addSubApproverForm.value[index] = false;
        }
    } catch (error) {
        console.error("Error saving form:", error);
    } finally {
        isSaving.value = false;
    }
};

const deleteForm = (data, index, type) => {
    if (type === 'delete_approver') {
        approverList.value[index].delete_app_id = data['id'];
        approverList.value[index].approver_sub = [];
        approverList.value.splice(index, 1);

        if (data['id'] !== 0) {
            deleteIds.value.push(data['id']);
        }
    }
    
    if (type === 'delete_sub') {
        showSubApprover.value[index] = false;
        approverList.value[index].approver_sub_id = data['id'];
        approverList.value[index].approver_sub = [];
    }
};

const editSubApprover = (data, index) => {
    text.value[index] = {
        title: 'Edit Sub Approver',
        button: 'Update',
        checker: 'editSub'
    };
    
    addSubApproverForm.value[index] = true;
    addNewApprover.value = false;
    editApproverForm.value[index] = false;
    
    subApprover.value['id' + index] = data.id;
    subApprover.value['name' + index] = data.account.id;
    subApprover.value['startDate' + index] = data.sdate;
    subApprover.value['endDate' + index] = data.edate;
};

const validateForm = (data) => {
    const validationMessages = [
        { condition: !data.lvlid, message: 'Job Level cannot be empty!' },
        { condition: data.stat === null || data.stat === undefined, message: 'Status cannot be empty!' },
        { condition: !data.position_ids || data.position_ids.length < 1, message: 'Positions Under Approval cannot be empty!' },
        { condition: approverList.value.length < 1, message: 'Approver List cannot be empty!' }
    ];

    for (const { condition, message } of validationMessages) {
        if (condition) {
            toast.add({
                severity: 'warn',
                summary: 'Warning',
                detail: message,
                life: 3000
            });
            return false;
        }
    }

    return true;
};

const saveAppmatrix = async () => {    
    if (!validateForm(approvalSetup.value)) {
        return;
    }
    
    if (addNewApprover.value || addSubApproverForm.value.some(form => form) || editApproverForm.value.some(form => form)) {
        toast.add({ 
            severity: 'warn', 
            summary: 'Warning', 
            detail: 'Please close or save the form before saving the approver matrix!', 
            life: 3000 
        });
        return;
    }
    
    const params = {
        approverList: approverList.value,
        approvalSetup: approvalSetup.value,
    };
    
    delete params.approvalSetup.status;

    if (Array.isArray(deleteIds.value) && deleteIds.value.length > 0) {
        params.deleteIds = deleteIds.value.filter(id => typeof id === 'number' && id > 0);
    }

    await http.post("api/hr/saveAppMatrix", params).then(() => {
        showModalDialog.value = false;
        getApproverMatrix().then(() => {
            toast.add({ 
                severity: 'success', 
                summary: 'Success', 
                detail: 'Approver Matrix saved successfully!', 
                life: 3000 
            });
        });
    }).catch((error) => {
        toast.add({ 
            severity: 'warn',
            summary: 'Warning',
            detail: error.original.response.data.message,
            life: 3000
        });
    });
};

const deleteRowType = (id) => {
    console.log(id);
    Swal.fire({
        title: "Are you sure",
        text: 'You want to delete this Approver Setup ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            const params = {
                delete_setup: id,
            };
            
            http.post("api/hr/saveAppMatrix", params).then(() => {
                getApproverMatrix().then(() => {
                    toast.add({ 
                        severity: 'success', 
                        summary: 'Success', 
                        detail: 'Approver Setup Deleted Successfully', 
                        life: 3000 
                    });
                });
            });
        }
    });
};

onMounted(() => {
    getApproverMatrix();
});
</script>