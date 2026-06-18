<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading positions..." />

        <!-- Back Navigation & Breadcrumbs -->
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
                        <span class="text-slate-400 dark:text-slate-500 uppercase tracking-wider text-[10px]">Organizational Data</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-800 dark:text-slate-200 font-bold uppercase tracking-wider text-[10px]">Positions</span>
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
                        <img class="h-10 w-10 object-contain" src="/public/assets/images/illustrations/careers-icon.webp" alt="Job Positions" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white tracking-tight">
                            Job <span class="text-teal-400">Positions</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-400 max-w-3xl leading-relaxed">
                            A specific job role held by an employee, encompassing their responsibilities, duties, and level of authority within the organization.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar & Actions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm mb-6 p-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Left: Show entries & Search -->
                <div class="flex flex-wrap items-center gap-4 w-full lg:w-auto">
                    <!-- Entries Selector -->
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

                    <!-- Search Input -->
                    <form @submit.prevent="filterPosition(filterPos.search, 'search')" class="relative flex-1 sm:w-80 lg:w-96">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                        <input v-model="filterPos.search" type="search" placeholder="Search positions..."
                            @input="filterPosition(filterPos.search, 'search')"
                            class="w-full pl-9 pr-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all duration-200 shadow-sm" />
                    </form>
                </div>

                <!-- Right: Buttons -->
                <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto justify-end">
                    <!-- Add Button -->
                    <button class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap" 
                            type="button" @click="showModal('addPosition')">
                        <i class="fas fa-plus"></i>
                        <span>Add</span>
                    </button>
                    <!-- Upload Button -->
                    <button class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap" 
                            type="button" @click="showModal('uploadPosition')">
                        <i class="fas fa-upload"></i>
                        <span>Upload</span>
                    </button>
                    <!-- Print Button -->
                    <button class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap" 
                            type="button" @click="printContent('printTable')">
                        <i class="fas fa-print"></i>
                        <span>Print</span>
                    </button>
                    <!-- Export Button -->
                    <button class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer whitespace-nowrap" 
                            type="button" @click="exportPosition">
                        <i class="fas fa-file-excel"></i>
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
                        <th class="px-6 py-3 whitespace-nowrap">Position</th>
                        <th class="px-6 py-3 whitespace-nowrap">Unit</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Status</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr v-for="row in positions.data" :key="row.posid"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                            {{ row.position }}
                        </td>
                        <td class="px-6 py-4 font-medium whitespace-nowrap text-slate-700 dark:text-slate-300">
                            {{ row.unitname || '-' }}
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border',
                                row.status === 1 
                                    ? 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30'
                                    : 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-455 border-rose-100/50 dark:border-rose-900/30'
                            ]">
                                {{ row.status === 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 justify-center">
                                <button @click="showModal('updateUnits', row)"
                                        class="inline-flex items-center justify-center p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-750 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                        title="Edit">
                                    <i class="far fa-edit text-xs"></i>
                                </button>
                                <button @click="deleteRowType(row.posid)"
                                        class="inline-flex items-center justify-center p-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-455 border border-rose-100 dark:border-rose-900/30 hover:bg-rose-100 dark:hover:bg-rose-950/40 transition-all hover:scale-105 active:scale-95 cursor-pointer shadow-sm"
                                        title="Delete">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!positions.data || positions.data.length === 0">
                        <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-users-slash text-2xl text-slate-300 dark:text-slate-600"></i>
                                <span>No job positions found matching the filters.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div v-if="positions.data && positions.data.length > 0" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
            <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 text-center sm:text-left">
                Showing <span class="text-slate-900 dark:text-white">{{ positions.from || 0 }}-{{ positions.to || 0 }}</span> of <span class="text-slate-900 dark:text-white">{{ positions.total || 0 }}</span> entries
            </div>
            <div class="flex justify-center sm:justify-end">
                <center-pagination
                    :data="{ 
                        from: positions.from ?? 0, 
                        to: positions.to ?? 0, 
                        total: positions.total ?? 0
                    }"
                    :currentPage="positions.current_page ?? 0" 
                    :totalPages="positions.last_page ?? 0" 
                    :limit="3"
                    :isLoading="isLoading"
                    @page-changed="changePage">
                </center-pagination>
            </div>
        </div>
        
        <!-- Add Modal -->
        <div class="modal fade" id="addPosition" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-3xl shadow-xl overflow-hidden">
                    <div class="modal-header border-b border-slate-100 dark:border-slate-800/80 p-4">
                        <h5 class="modal-title text-sm font-black text-slate-800 dark:text-white">Create Position</h5>
                        <button type="button" class="btn-close dark:invert border-0" data-bs-dismiss="modal" aria-label="Close" @click="handleReset"></button>
                    </div>
                    <div class="modal-body p-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-550 uppercase tracking-wider mb-1">Position</label>
                                <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" placeholder="Enter Position Name" v-model="add.position" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-550 uppercase tracking-wider mb-1">Business Unit</label>
                                <c-select
                                    v-model="add.units"
                                    :options="options.units" 
                                    :placeholder="'Select Business Unit'"
                                    searchable 
                                />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-t border-slate-100 dark:border-slate-800/80 p-4 flex justify-end gap-2">
                        <button class="px-4 py-2 text-xs font-semibold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer" type="button" data-bs-dismiss="modal" @click="handleReset">
                            Cancel
                        </button>
                        <button class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all cursor-pointer" type="button" @click="addPosition">
                            Save Position
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
         <!-- Update Modal -->
        <div class="modal fade" id="editPosition" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-3xl shadow-xl overflow-hidden">
                    <div class="modal-header border-b border-slate-100 dark:border-slate-800/80 p-4">
                        <h5 class="modal-title text-sm font-black text-slate-800 dark:text-white">Update Position</h5>
                        <button type="button" class="btn-close dark:invert border-0" data-bs-dismiss="modal" aria-label="Close" @click="handleReset"></button>
                    </div>
                    <div class="modal-body p-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-550 uppercase tracking-wider mb-1">Position Name</label>
                                <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="edit.position" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-550 uppercase tracking-wider mb-1">Business Unit</label>
                                <c-select
                                    v-model="edit.units"
                                    :options="options.units" 
                                    :placeholder="'Select Business Unit'" 
                                    searchable
                                />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-550 uppercase tracking-wider mb-1">Status</label>
                                <c-select 
                                    v-model="edit.status"
                                    :options="[
                                        {id: 1, text: 'Active'}, 
                                        {id: 2, text: 'Inactive'}]" 
                                    :placeholder="'Select Status'" 
                                />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-t border-slate-100 dark:border-slate-800/80 p-4 flex justify-end gap-2">
                        <button class="px-4 py-2 text-xs font-semibold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer" type="button" data-bs-dismiss="modal" @click="handleReset">
                            Cancel
                        </button>
                        <button class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all cursor-pointer" type="button" @click="updateUnit">
                            Update Position
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Modal -->
        <div class="modal fade" id="uploadPosition" tabindex="-1" aria-labelledby="uploadPositionLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-3xl shadow-xl overflow-hidden">
                    <div class="modal-header border-b border-slate-100 dark:border-slate-800/80 p-4">
                        <h5 class="modal-title text-sm font-black text-slate-800 dark:text-white" id="uploadPositionLabel">Upload Files</h5>
                        <button type="button" class="btn-close dark:invert border-0" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-5">
                        <input
                            type="file"
                            ref="fileInput"
                            class="dropify"
                            data-max-file-size="10M"
                            data-allowed-file-extensions="xls xlsx csv"
                            @change="handleFileChange"
                        />
                    </div>
                    <div class="modal-footer border-t border-slate-100 dark:border-slate-800/80 p-4 flex flex-wrap justify-between items-center gap-2">
                        <button type="button" class="px-4 py-2 text-xs font-bold rounded-lg bg-emerald-655 hover:bg-emerald-700 text-white shadow-sm transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer" @click="exportTemplate">
                            Download Template
                        </button>
                        <div class="flex gap-2">
                            <button type="button" class="px-4 py-2 text-xs font-semibold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer" @click="previewFile" :disabled="!selectedFile">
                                Preview
                            </button>
                            <button type="button" class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer" @click="uploadFile" :disabled="!selectedFile">
                                Upload
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Template Sample -->
        <div class="print-only">
            <table id="tempsample" style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">POSITION</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">BUSINESS UNIT</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">Airport Representative</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">4</td>
                    </tr>
                </tbody>
            </table>

            <table id="sheet2temp">
                <tbody>
                    <tr>
                        <td>ID</td>
                        <td>DESCRIPTION</td>
                    </tr>
                    <tr v-for="pos in options.units" :key="pos.value">
                        <td>{{ pos.id }}</td>
                        <td>{{ pos.text }}</td>
                    </tr>
                    <tr></tr>
                    <tr></tr>
                    <tr>
                        <td>Instruction: Please use ID upon entry from "BUSINESS UNIT" field from `Position Temp` sheet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Preview Modal -->
        <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered custom-modal-width">
                <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-3xl shadow-xl overflow-hidden">
                    <div class="modal-header border-b border-slate-100 dark:border-slate-800/80 p-4">
                        <h5 class="modal-title text-sm font-black text-slate-800 dark:text-white" id="previewModalLabel">File Preview</h5>
                        <button type="button" class="btn-close dark:invert border-0" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-5">
                        <div v-if="fileType === 'image'" class="flex justify-center items-center">
                            <img :src="filePreview" alt="Preview Image" class="max-h-[500px] rounded-lg object-contain shadow" />
                        </div>
                        <div v-else-if="fileType === 'pdf'">
                            <iframe :src="filePreview" class="w-full h-[500px] rounded-lg border-0"></iframe>
                        </div>
                        <div v-else-if="fileType === 'csv'" class="max-h-[500px] overflow-auto rounded-lg border border-slate-200 dark:border-slate-800">
                            <table class="w-full border-collapse text-left text-[11px] text-slate-700 dark:text-slate-350">
                                <thead class="sticky top-0 bg-slate-900 text-white text-xs font-bold border-b border-slate-800">
                                    <tr>
                                        <th class="px-4 py-2.5 whitespace-nowrap" v-for="(header, index) in csvHeaders" :key="index">{{ header }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-950/20" v-for="(row, index) in csvData" :key="index">
                                        <td class="px-4 py-2 whitespace-nowrap" v-for="(cell, cellIndex) in row" :key="cellIndex">{{ cell }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-else class="text-center py-12 text-slate-400 dark:text-slate-500">
                            <p>No preview available for this file type.</p>
                        </div>
                    </div>
                    <div class="modal-footer border-t border-slate-100 dark:border-slate-800/80 p-4 flex justify-end">
                        <button type="button" class="px-4 py-2 text-xs font-semibold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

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
                    Positions
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px">Position</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 500px;">Unit</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in positions.data" :key="p.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.position }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ p.unitname }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref, inject, getCurrentInstance } from "vue";
import { useToast } from "primevue/usetoast";
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const toast = useToast();
import 'dropify';
import 'dropify/dist/css/dropify.css';
import $ from 'jquery';
import "jquery-ui-dist/jquery-ui";
import Modal from 'bootstrap/js/dist/modal';

const isLoading = ref(false);
const positions = ref({data:[]});
const options = ref({
    units : []
});

const fileInput = ref(null);
const selectedFile = ref(null);
const isFileSelected = ref(null);
const filePreview = ref("");
const fileType = ref("");
const csvHeaders = ref([]);
const csvData = ref([]);

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportPosition = () => proxy.$exportTable("printTable", "Position.xlsx", "position");

const exportTemplate = () => {
    const positionTable = document.getElementById("tempsample");
    const sheet2TemplateTable = document.getElementById("sheet2temp");

    const positionSheet = XLSX.utils.table_to_sheet(positionTable);
    const buSheet = XLSX.utils.table_to_sheet(sheet2TemplateTable);

    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, positionSheet, "Position");
    XLSX.utils.book_append_sheet(workbook, buSheet, "Business Unit Ref");

    XLSX.writeFile(workbook, "PositionTemp.xlsx");
};

async function getPosition(params = {}) {
    isLoading.value = true;
    
    await http.get("api/hr/position", { params }).then((res) => {
        positions.value = res.data.positions;
        options.value = res.data.filter;
        isLoading.value = false;
    }).catch(() => {
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterPos = ref({
    search: ""
});

async function updateEntries(entries) {
    let filterValue = filterPos.value;
    const urlData = { entries , ...filterValue };
    await getPosition(urlData);
}

async function changePage(page) {
    let filterValue = filterPos.value;
    await getPosition({ page, entries : entriesPerPage.value, ...filterValue });
}

const filterPosition = async (filterVal, type) => {
    filterPos.value[type] = filterVal;
    const params = {};
    params[type] = filterPos.value[type];
    await getPosition(params);
}

const edit = ref({});
const add = ref({});
const showModal = (type, col) => {
    if(type === 'updateUnits'){
        edit.value = {
            position: col.position,
            units: col.unitid,
            status: col.status,
            posid: col.posid
        }
        $("#editPosition").modal("show");
    }
    
    if(type === 'addPosition'){
        $("#addPosition").modal("show");
    }

    if(type === 'uploadPosition') {
        $("#uploadPosition").modal("show");
    }
}

const handleReset = () => {
    add.value = {
        position: '',
        units: null
    };
};

const addPosition = async () => {
    await http.post('api/hr/position', add.value)
        .then((res) => {
            if (res.data.success) {
                $("#addPosition").modal("hide");
                toast.add({
                    severity: 'success', 
                    summary: 'Success', 
                    detail: 'Position Created Successfully', 
                    life: 3000
                });
                getPosition();
            }
        })
        .catch((error) => {
            const errorMsg = error.original.response.data.message;
            showAlert('warning', 'Warning!', errorMsg);
        });
}

const updateUnit = async () => {
    http.put(`api/hr/position/${edit.value.posid}`, edit.value)
        .then(() => {
            let filterValue = filterPos.value;
            return getPosition({ ...filterValue });
        })
        .then(() => {
            $("#editPosition").modal("hide");
            toast.add({ 
                severity: 'success', 
                summary: 'Success', 
                detail: 'Position Updated Successfully', 
                life: 3000 
            });
        })
        .catch((error) => {
            const errorMsg = error.original.response.data.message;
            showAlert('warning', 'Warning!', errorMsg);
        });
};

const deleteRowType = async (id) => {
    Swal.fire({
        title: "Are you sure",
        text: 'You want to delete this Position?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            http.delete(`api/hr/position/${id}`).then((res) => {
                getPosition().then(() => {
                    showAlert('success', 'Deleted!', 'Position Deleted Successfully');
                })
            });
        }
    });
}

onMounted(async () => {
    getPosition();

    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;

    const modalIds = ['addPosition', 'editPosition', 'uploadPosition', 'previewModal'];

    modalIds.forEach(id => {
        const modal = document.getElementById(id);
        if (modal) makeDraggable(modal);
    });

    const dropifyInstance = $(".dropify").dropify({
        messages: {
            default: "Drag and drop a file here or click to upload",
            replace: "Drag and drop or click to replace",
            remove: "Remove",
        },
    });

    dropifyInstance.on("dropify.error.fileSize", () => {
        showAlert("error", "File Too Large", "The file size exceeds the 10MB limit!");
    });

    dropifyInstance.on("dropify.error.fileExtension", () => {
        showAlert("error", "Invalid File Type", "Only XLS, XLSX, and CSV files are allowed!");
    });

    $(".dropify").on("change", handleFileChange);
});

const handleFileChange = (event) => {
    if (event.target.files.length > 0) {
        selectedFile.value = event.target.files[0];
    } else {
        selectedFile.value = null;
    }
};

const previewFile = async () => {
    if (!selectedFile.value) {
        alert("No File Selected. Please select a file before previewing.");
        return;
    }

    const file = selectedFile.value;
    const fileExtension = file.name.split(".").pop().toLowerCase();

    if (["png", "jpg", "jpeg"].includes(fileExtension)) {
        fileType.value = "image";
        filePreview.value = URL.createObjectURL(file);
    } else if (fileExtension === "pdf") {
        fileType.value = "pdf";
        filePreview.value = URL.createObjectURL(file);
    } else if (["csv", "xls", "xlsx"].includes(fileExtension)) {
        fileType.value = "csv";
        const reader = new FileReader();
        reader.onload = (e) => {
            const data = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, { type: "array" });
            const sheetName = workbook.SheetNames[0];
            const sheet = XLSX.utils.sheet_to_json(workbook.Sheets[sheetName], { header: 1 });

            csvHeaders.value = sheet[0] || [];
            csvData.value = sheet.slice(1, 500);
        };
        reader.readAsArrayBuffer(file);
    } else {
        fileType.value = "unknown";
        filePreview.value = "";
    }

    const previewModal = new Modal(document.getElementById("previewModal"));
    previewModal.show();
};

const expectedHeaders = ["POSITION", "BUSINESS UNIT"];

const uploadFile = async () => {
    if (!selectedFile.value) {
        showAlert("error", "No File Selected", "Please select a file before uploading.");
        return;
    }

    const file = selectedFile.value;
    const fileExtension = file.name.split(".").pop().toLowerCase();

    if (!["csv", "xls", "xlsx"].includes(fileExtension)) {
        showAlert("error", "Invalid File Type", "Please upload a valid Excel or CSV file.");
        return;
    }

    const reader = new FileReader();
    reader.onload = async (e) => {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: "array" });
        const sheetName = workbook.SheetNames[0];
        const sheet = XLSX.utils.sheet_to_json(workbook.Sheets[sheetName], { header: 1 });

        if (!sheet.length) {
            showAlert("error", "Invalid File", "The selected file is empty.");
            return;
        }

        const uploadedHeaders = sheet[0].map(header => header.trim().toUpperCase());

        if (!validateHeaders(uploadedHeaders, expectedHeaders)) {
            showAlert("error", "Invalid File Format", "The uploaded file does not match the required template.");
            return;
        }

        const formData = new FormData();
        formData.append("file", file);

        const response = await http.post("/api/hr/uploadPosition", formData, {
            headers: { "Content-Type": "multipart/form-data" },
        });

        if (response.data.success) {
            showAlert("success", "Upload Successful", response.data.message);
            isFileSelected.value = false;
            $(".dropify").data("dropify").clearElement();
            $("#uploadPosition").modal("hide");
            await getPosition();
        } else {
            await handleUploadError(response.data);
        }
    };
    reader.readAsArrayBuffer(file);
};

const validateHeaders = (uploaded, expected) => {
    return expected.every(header => uploaded.includes(header));
};

const handleUploadError = async (responseData) => {
    let errorMessage = responseData.message;

    let showError = await Swal.fire({
        title: "Duplicate Entries",
        text: errorMessage,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Show Error",
        cancelButtonText: "OK",
        reverseButtons: true,
        didOpen: () => {
            $(".swal2-popup").draggable({
                handle: ".swal2-title",
                containment: "body",
            });
        },
    });

    if (showError.isConfirmed && responseData.duplicates && responseData.duplicates.length > 0) {
        let duplicateMessage = `<div style="max-height: 1200px; overflow-y: auto;">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Row</th>
                        <th>Position</th>
                        <th>Error</th>
                    </tr>
                </thead>
                <tbody>`;

        responseData.duplicates.forEach((row) => {
            duplicateMessage += `
                <tr>
                    <td>${row.row}</td>
                    <td>${row.data.position}</td>
                    <td>${row.error}</td>
                </tr>`;
        });

        duplicateMessage += `</tbody></table></div>`;

        await Swal.fire({
            title: "Error Logs",
            html: duplicateMessage,
            width: "700px",
            didOpen: () => {
                $(".swal2-popup").draggable({
                    handle: ".swal2-title",
                    containment: "body",
                });
            },
        });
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
</script>