<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Spinner Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading preferences..." />

        <!-- Breadcrumbs & Navigation -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex items-center gap-2 text-sm">
                    <li>
                        <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                            <i class="mdi mdi-home text-base"></i>
                        </a>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-400 dark:text-slate-500 uppercase tracking-wider text-[10px]">HR Access</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-400 dark:text-slate-500 uppercase tracking-wider text-[10px]">Settings</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-800 dark:text-slate-200 font-bold uppercase tracking-wider text-[10px]">Preferences</span>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Header Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-lg mb-6">
            <!-- Decorative Background Glows -->
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-indigo-500/10 blur-2xl"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6 z-1">
                <div class="flex items-center gap-5">
                    <!-- Icon Container -->
                    <div class="hidden sm:flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-800/80 border border-slate-700/50 shadow-inner">
                        <img class="h-10 w-10 object-contain" src="/public/assets/images/illustrations/reports-greeting.png" alt="Preferences" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white tracking-tight">
                            System <span class="text-teal-400">Preferences</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-400 max-w-3xl leading-relaxed">
                            Configure system parameters, regional formats, organizational configurations, and remarks.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar & Actions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm mb-6 p-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Left: Show entries -->
                <div class="flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Show</span>
                        <select v-model="entriesPerPage" @change="updateEntries(entriesPerPage)" 
                                class="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer">
                            <option value="10">10 Entries</option>
                            <option value="20">20 Entries</option>
                            <option value="30">30 Entries</option>
                            <option value="50">50 Entries</option>
                            <option value="100">100 Entries</option>
                            <option value="500">500 Entries</option>
                        </select>
                    </div>
                </div>

                <!-- Right: Buttons -->
                <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto justify-end">
                    <!-- Add Button -->
                    <button class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap" 
                            type="button" @click="isAddModalVisible = true">
                        <i class="mdi mdi-plus"></i>
                        <span>Add Preference</span>
                    </button>
                    <!-- Search Button -->
                    <button class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap" 
                            type="button" @click="isSearchModalVisible = true">
                        <i class="mdi mdi-magnify"></i>
                        <span>Search</span>
                    </button>
                    <!-- Print Button -->
                    <button class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap" 
                            type="button" @click="printContent('printTable')">
                        <i class="mdi mdi-printer-outline"></i>
                        <span>Print</span>
                    </button>
                    <!-- Export Button -->
                    <button class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap" 
                            type="button" @click="exportTable">
                        <i class="mdi mdi-export-variant"></i>
                        <span>Export</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Render List (Table) View -->
        <div class="overflow-x-auto scrollbar-thin border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 shadow-sm">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50 text-slate-400 dark:text-slate-500 uppercase tracking-wider font-black">
                        <th class="px-6 py-3 whitespace-nowrap">Code</th>
                        <th class="px-6 py-3 whitespace-nowrap">Description</th>
                        <th class="px-6 py-3 whitespace-nowrap">Remarks</th>
                        <th class="px-6 py-3 whitespace-nowrap">Measure</th>
                        <th class="px-6 py-3 whitespace-nowrap">Value</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Status</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr v-if="totalItems === 0">
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-users-slash text-2xl text-slate-300 dark:text-slate-600"></i>
                                <span>No preferences found matching the filters.</span>
                            </div>
                        </td>
                    </tr>
                    <tr v-else v-for="p in data.data" :key="p.alias"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        
                        <!-- Code Column -->
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-slate-900 dark:text-white">
                            <div v-if="edit.id !== p.id">{{ p.alias }}</div>
                            <div v-else>
                                <input type="text" class="w-full px-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="edit.code" />
                            </div>
                        </td>
                        
                        <!-- Description Column -->
                        <td class="px-6 py-4 font-semibold text-slate-800 dark:text-slate-200">
                            <div v-if="edit.id !== p.id">{{ p.prefname }}</div>
                            <div v-else>
                                <input type="text" class="w-full px-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="edit.name" />
                            </div>
                        </td>
                        
                        <!-- Remarks Column -->
                        <td class="px-6 py-4 text-slate-500 dark:text-slate-400">
                            <div v-if="edit.id !== p.id">{{ p.remarks || '-' }}</div>
                            <div v-else>
                                <input type="text" class="w-full px-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="edit.remarks" />
                            </div>
                        </td>
                        
                        <!-- Measure Column -->
                        <td class="px-6 py-4 whitespace-nowrap text-slate-650 dark:text-slate-400">
                            <div v-if="edit.id !== p.id">{{ p.measure || '-' }}</div>
                            <div v-else class="w-36">
                                <CSelect id="measure" :options="filterOptions.measure" v-model="edit.measure" :placeholder="'Select Status'"/>
                            </div>
                        </td>
                        
                        <!-- Value Column -->
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-800 dark:text-slate-300">
                            <div v-if="edit.id !== p.id">{{ p.value }}</div>
                            <div v-else>
                                <input type="text" class="w-full px-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="edit.value" />
                            </div>
                        </td>
                        
                        <!-- Status Column -->
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div v-if="edit.id !== p.id">
                                <span :class="[
                                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border',
                                    p.status === 'Active' 
                                        ? 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30'
                                        : 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border-rose-100/50 dark:border-rose-900/30'
                                ]">
                                    {{ p.status }}
                                </span>
                            </div>
                            <div v-else class="w-28 mx-auto">
                                <CSelect id="status" 
                                    v-model="edit.status"
                                    :options="[
                                        {value: 0, label: 'Disable'}, 
                                        {value: 1, label: 'Active'}]" 
                                    :placeholder="'Select Status'"
                                />
                            </div>
                        </td>
                        
                        <!-- Actions Column -->
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 justify-center">
                                <template v-if="edit.id === p.id">
                                    <!-- Save inline edit -->
                                    <button @click="savePreference"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border border-emerald-100/50 dark:border-emerald-900/30 hover:bg-emerald-100 dark:hover:bg-emerald-950/40 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                            title="Save">
                                        <i class="mdi mdi-check text-xs"></i>
                                    </button>
                                    <!-- Cancel inline edit -->
                                    <button @click="cancelEdit"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border border-rose-100/50 dark:border-rose-900/30 hover:bg-rose-100 dark:hover:bg-rose-950/40 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                            title="Cancel">
                                        <i class="mdi mdi-close text-xs"></i>
                                    </button>
                                </template>
                                <template v-else>
                                    <!-- Trigger inline edit -->
                                    <button @click="editPreference(p)"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-750 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                            title="Edit">
                                        <i class="mdi mdi-pencil text-xs"></i>
                                    </button>
                                    <!-- Delete preference -->
                                    <button @click="deletePreference(p)"
                                            class="inline-flex items-center justify-center p-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border border-rose-100 dark:border-rose-900/30 hover:bg-rose-100 dark:hover:bg-rose-950/40 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                            title="Delete">
                                        <i class="mdi mdi-delete text-xs"></i>
                                    </button>
                                </template>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div v-if="data.data && data.data.length > 0" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
            <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 text-center sm:text-left">
                Showing <span class="text-slate-900 dark:text-white">{{ data.from || 0 }}-{{ data.to || 0 }}</span> of <span class="text-slate-900 dark:text-white">{{ data.total || 0 }}</span> entries
            </div>
            <div class="flex justify-center sm:justify-end">
                <center-pagination
                    :data="{ 
                        from: data.from ?? 0, 
                        to: data.to ?? 0, 
                        total: data.total ?? 0
                    }"
                    :currentPage="data.current_page ?? 0" 
                    :totalPages="data.last_page ?? 0" 
                    :limit="3"
                    :isLoading="isLoading"
                    @page-changed="changePage">
                </center-pagination>
            </div>
        </div>

        <!-- Search Modal -->
        <Modal v-model:show="isSearchModalVisible" dialogClass="max-w-md transition-all duration-300 ease-in-out">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 backdrop-blur-md">
                <h5 class="text-sm font-black text-slate-800 dark:text-white">Search Preferences</h5>
                <button type="button" @click="isSearchModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="mdi mdi-close text-lg"></i>
                </button>
            </div>
            <div class="p-5 space-y-4 bg-white dark:bg-slate-900">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Description Keyword</label>
                        <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="filter.description" placeholder="Enter Description" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Code</label>
                        <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="filter.code" placeholder="Enter Code" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Measure</label>
                        <CSelect :options="filterOptions.measure" v-model="filter.measure" placeholder="Select Measure" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Status</label>
                        <CSelect id="status" 
                            v-model="filter.status"
                            :options="[
                                {value: 0, label: 'Disable'}, 
                                {value: 1, label: 'Active'}]" 
                            :placeholder="'Select Status'"
                        />
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800/80 p-4 flex justify-between gap-4 bg-slate-50/50 dark:bg-slate-800/50">
                <button type="button" class="px-4 py-2 text-xs font-bold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer" @click="handleReset">
                    Reset Filters
                </button>
                <button type="button" class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all cursor-pointer" @click="handleSearch">
                    Search
                </button>
            </div>
        </Modal>

        <!-- Add Modal -->
        <Modal v-model:show="isAddModalVisible" dialogClass="max-w-md transition-all duration-300 ease-in-out">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 backdrop-blur-md">
                <h5 class="text-sm font-black text-slate-800 dark:text-white">Add Preference</h5>
                <button type="button" @click="isAddModalVisible = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="mdi mdi-close text-lg"></i>
                </button>
            </div>
            <div class="p-5 space-y-4 bg-white dark:bg-slate-900">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Code</label>
                        <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="add.code" placeholder="Enter Code" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Name</label>
                        <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="add.name" placeholder="Enter Name" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Remarks</label>
                        <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="add.remarks" placeholder="Enter Remarks" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Measure</label>
                        <CSelect :options="filterOptions.measure" v-model="add.measure" placeholder="Select Measure" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Value</label>
                        <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="add.value" placeholder="Enter Value" />
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800/80 p-4 flex justify-end gap-2 bg-slate-50/50 dark:bg-slate-800/50">
                <button type="button" class="px-4 py-2 text-xs font-semibold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer" @click="isAddModalVisible = false">
                    Cancel
                </button>
                <button type="button" class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all cursor-pointer" @click="handleAddPreference">
                    Add Preference
                </button>
            </div>
        </Modal>

        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    HR Access - Preferences
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 8cqi">Code</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 90px;">Description</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Remarks</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 300px;">Measure</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in data.data" :key="p.alias">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.alias }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.prefname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.remarks }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.measure }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.value }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject } from "vue";
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import Modal from "@/src/components/Modal.vue";

const data = ref([]);
const isLoading = ref(false);
const entriesPerPage = ref('10');

const isSearchModalVisible = ref(false);
const isAddModalVisible = ref(false);

const totalItems = ref([]);
const columnCount = ref([]);

const add = ref({
    code : '',
    name : '',
    remarks : '',
    measure : '',
    value : ''
});

const edit = ref({
  id: '',
  code: '',
  name: '',
  remarks: '',
  measure: '',
  value: '',
  status: ''
});

const errors = ref({
    code: '',
    name: '',
    measure: '',
    value: ''
});

const filter = ref({
    code : '',
    description : '',
    measure : '',
    status : ''
});

const filterOptions = ref({
    measure : [],
});

const printContent = inject('printContent');

async function getPreference(params = {}) {
    isLoading.value = true;
    await http.get("api/hr/preferences", { params }).then((res) => {
        data.value = res.data.preferences;
        filterOptions.value = res.data.filter;
        totalItems.value = res.data.list;
        columnCount.value = res.data.column;
        isSearchModalVisible.value = false;
        isLoading.value = false;
    }).catch(() => {
        isLoading.value = false;
    })
}

onMounted(async () => {
    getPreference();
});

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "preference" });
        XLSX.writeFile(workbook, "preference.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

async function handleSearch() {
    const urlData = {
        code: filter.value.code,
        description: filter.value.description,
        measure: filter.value.measure,
        status: filter.value.status,
    };
    await getPreference(urlData);
}

const handleAddPreference = async () => {
    const fields = ['code', 'name', 'measure', 'value'];
    errors.value = Object.fromEntries(fields.map(f => [f, '']));

    const valid = fields.every(field => {
        if (!add.value[field]) errors.value[field] = `${field.charAt(0).toUpperCase() + field.slice(1)} is required.`;
        return !!add.value[field];
    });

    if (!valid) {
        showAlert('error', 'Validation Error', Object.values(errors.value).filter(Boolean).join('\n'));
        return;
    }

    try {
        const { data } = await http.post("api/hr/addPreferences", add.value);
        if (data.success) {
            add.value = { code: '',
                          name: '',
                          remarks: '',
                          measure: '',
                          value: ''
                        };
            await getPreference();
            isAddModalVisible.value = false;
            showAlert('success', 'Success!', data.message);
        } else {
            showAlert('error', 'Error!', data.message);
        }
    } catch (error) {
        showAlert('error', error.response?.status === 422 ? 'Validation Error' : error.response ? 'Server Error' : 'Network Error', error.response?.data?.message || 'An error occurred while adding the preference. Please try again.');
    }
};

async function handleReset() {
    filter.value.code = '';
    filter.value.description = '';
    filter.value.measure = '';
    filter.value.status = '';
    await getPreference();
};

async function changePage(page) {
    let filterValue = filter.value;
    const urlData = { page, entries : entriesPerPage.value , ...filterValue };
    await getPreference(urlData);
}

async function updateEntries(entries) {
    let filterValue = filter.value;
    const urlData = { entries , ...filterValue };
    await getPreference(urlData);
}

let originalData = {};

const editPreference = (preference) => {
    originalData = { ...preference };

    edit.value.id = preference.id;
    edit.value.code = preference.alias;
    edit.value.name = preference.prefname;
    edit.value.remarks = preference.remarks;
    edit.value.measure = preference.idmeasure;
    edit.value.value = preference.value;
    edit.value.status = preference.flags;
};

const cancelEdit = () => {
    edit.value = {
        id: '',
        code: '',
        name: '',
        remarks: '',
        measure: '',
        value: '',
        status: ''
    };
};

const savePreference = async () => {
    try {
        const response = await http.post('/api/hr/updatePreferences', {
            id: edit.value.id,
            code: edit.value.code,
            name: edit.value.name,
            remarks: edit.value.remarks,
            measure: edit.value.measure,
            value: edit.value.value,
            status: edit.value.status
        });

        if (response.data.success) {
            edit.value = {
                id: '',
                code: '',
                name: '',
                remarks: '',
                measure: '',
                value: '',
                status: ''
            };
            await getPreference();
            showAlert('success', 'Preferences Updated', response.data.message);
        } else {
            showAlert('error', 'Error', response.data.message);
        }
    } catch (error) {
        console.error('Error updating preference:', error);
        showAlert('error', 'Error', 'An error occurred while updating the preference.');
    }
};

// Alert for add and update
const showAlert = (icon, title, text) => {
    Swal.fire({
        icon,
        title,
        text,
        width: '250px',
        timer: 3000,
        didOpen: () => Object.assign(Swal.getPopup().style, {
            position: 'fixed',
            top: '175px',
            borderRadius: '8px',
            fontSize: '12px',
            zIndex: '9999'
        })
    });
};

const deletePreference = async (preference) => {
    const confirmDelete = await Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete the "${preference.prefname}" preference?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (confirmDelete.isConfirmed) {
        try {
            const response = await http.post('/api/hr/deletePreferences', {
                id: preference.id,
                name: preference.prefname
            });

            if (response.data.success) {
                await getPreference();
                showAlert('success', 'Deleted!', response.data.message);
            } else {
                showAlert('error', 'Error!', response.data.message);
            }
        } catch (error) {
            console.error('Error deleting preference:', error);
            showAlert('error', 'Error', 'An error occurred while deleting the preference.');
        }
    }
};
</script>