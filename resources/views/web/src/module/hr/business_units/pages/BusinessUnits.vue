<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading business units..." />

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
                        <span class="text-slate-800 dark:text-slate-200 font-bold uppercase tracking-wider text-[10px]">Business Units</span>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Header Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200/65 bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-lg dark:border-slate-700 mb-6">
            <!-- Decorative Background Glows -->
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-indigo-500/10 blur-2xl"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6 z-1">
                <div class="flex items-center gap-5">
                    <!-- Icon Container -->
                    <div class="hidden sm:flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-800/80 border border-slate-700/50 shadow-inner">
                        <img class="h-10 w-10 object-contain" src="/public/assets/images/illustrations/reports-greeting.png" alt="Business Units" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white tracking-tight">
                            Business <span class="text-teal-400">Units</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-400 max-w-3xl leading-relaxed">
                            A division of an organization focused on specific operations, services, or markets.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar & Actions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm mb-6 p-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Left: Show entries & Sort -->
                <div class="flex flex-wrap items-center gap-4">
                    <!-- Entries Selector -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Show</span>
                        <select v-model="entriesPerPage" @change="filterUnits(entriesPerPage, 'entries')" 
                                class="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer">
                            <option value="10">10 Entries</option>
                            <option value="20">20 Entries</option>
                            <option value="30">30 Entries</option>
                            <option value="50">50 Entries</option>
                            <option value="100">100 Entries</option>
                            <option value="500">500 Entries</option>
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Sort</span>
                        <select v-model="filter.sort" @change="filterUnits(filter.sort, 'sort')" 
                                class="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer">
                            <option value="">Relevance</option>
                            <option value="ASC">Name (A-Z)</option>
                            <option value="DESC">Name (Z-A)</option>
                        </select>
                    </div>
                </div>

                <!-- Right: Search & Add Unit Button -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full lg:w-auto">
                    <!-- Search Input -->
                    <form @submit.prevent="filterUnits(filter.search, 'search')" class="relative flex-1 sm:w-80 lg:w-96">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-550 text-lg"></i>
                        <input v-model="filter.search" type="search" placeholder="Search business units..."
                            class="w-full pl-9 pr-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all duration-200 shadow-sm" />
                    </form>

                    <!-- Add Button -->
                    <button class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition-all cursor-pointer whitespace-nowrap" 
                            type="button" @click="showModal('addUnit')">
                        <i class="fas fa-plus"></i>
                        <span>Add Unit</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Render List (Table) View -->
        <div class="overflow-x-auto scrollbar-thin border border-slate-200/60 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 shadow-sm">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50 text-slate-400 dark:text-slate-500 uppercase tracking-wider font-black">
                        <th class="px-6 py-3 whitespace-nowrap">Classification</th>
                        <th class="px-6 py-3 whitespace-nowrap">Type</th>
                        <th class="px-6 py-3 whitespace-nowrap">Head</th>
                        <th class="px-6 py-3 whitespace-nowrap">Location</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Status</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr v-for="row in units.data" :key="row.unitid"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                            <router-link :to="'/hr/business-units/approver-matrix?classification=' + encodeURIComponent(row.name)"
                                         class="text-teal-600 dark:text-teal-400 hover:underline">
                                {{ row.name }}
                            </router-link>
                        </td>
                        <td class="px-6 py-4 font-medium text-slate-900 dark:text-white whitespace-nowrap">{{ row.type || '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ row.head || '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-500 dark:text-slate-400">{{ row.location || '-' }}</td>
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
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 justify-center">
                                <button @click="showModal('updateUnits', row)"
                                        class="inline-flex items-center justify-center p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer shadow-sm"
                                        title="Edit">
                                    <i class="far fa-edit text-xs"></i>
                                </button>
                                <button @click="deleteRowType(row.unitid)"
                                        class="inline-flex items-center justify-center p-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-600 border border-rose-100 dark:border-rose-900/30 hover:bg-rose-100 dark:hover:bg-rose-950/40 transition-all cursor-pointer shadow-sm"
                                        title="Delete">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!units.data || units.data.length === 0">
                        <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-users-slash text-2xl text-slate-300 dark:text-slate-600"></i>
                                <span>No business units found matching the filters.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div v-if="units.data && units.data.length > 0" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
            <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 text-center sm:text-left">
                Showing <span class="text-slate-900 dark:text-white">{{ units.from || 0 }}-{{ units.to || 0 }}</span> of <span class="text-slate-900 dark:text-white">{{ units.total || 0 }}</span> entries
            </div>
            <div class="flex justify-center sm:justify-end">
                <center-pagination
                    :data="{ 
                        from: units.from ?? 0, 
                        to: units.to ?? 0, 
                        total: units.total ?? 0
                    }"
                    :currentPage="units.current_page ?? 0" 
                    :totalPages="units.last_page ?? 0" 
                    :limit="3"
                    :isLoading="isLoading"
                    @page-changed="changePage">
                </center-pagination>
            </div>
        </div>
        
        <!-- Add Modal -->
        <div class="modal fade" id="addBusinessUnit" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-3xl shadow-xl overflow-hidden">
                    <div class="modal-header border-b border-slate-100 dark:border-slate-800/80 p-4">
                        <h5 class="modal-title text-sm font-black text-slate-800 dark:text-white">Create Business Unit</h5>
                        <button type="button" class="btn-close dark:invert border-0" data-bs-dismiss="modal" aria-label="Close" @click="handleReset"></button>
                    </div>
                    <div class="modal-body p-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Unit Type</label>
                                <c-select
                                    v-model="add.unittype"
                                    :options="options.unittype" 
                                    :placeholder="'Select Unit Type'"
                                    searchable
                                />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Classification Name</label>
                                <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" placeholder="Enter Name" v-model="add.name" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Head</label>
                                <c-select
                                    v-model="add.idhead"
                                    :options="options.empname" 
                                    :placeholder="'Select Employee'" 
                                    searchable
                                />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Classification Under</label>
                                <c-select
                                    v-model="add.idunder"
                                    :options="options.units" 
                                    :placeholder="'Select Classification'"
                                    searchable 
                                />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Site</label>
                                <c-select
                                    v-model="add.site" 
                                    :options="options.site" 
                                    :placeholder="'Select Site'" 
                                />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Status</label>
                                <c-select 
                                    v-model="add.status"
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
                        <button class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all cursor-pointer" type="button" @click="addUnit">
                            Save Unit
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
         <!-- Update Modal -->
        <div class="modal fade" id="editBusinessUnit" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-3xl shadow-xl overflow-hidden">
                    <div class="modal-header border-b border-slate-100 dark:border-slate-800/80 p-4">
                        <h5 class="modal-title text-sm font-black text-slate-800 dark:text-white">Update Business Unit</h5>
                        <button type="button" class="btn-close dark:invert border-0" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Unit Type</label>
                                <c-select
                                    v-model="edit.unittype"
                                    :options="options.unittype" 
                                    :placeholder="'Select Unit Type'"
                                    searchable
                                />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Classification Name</label>
                                <input type="text" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all shadow-sm" v-model="edit.name" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Head</label>
                                <c-select
                                    v-model="edit.idhead"
                                    :options="options.empname" 
                                    :placeholder="'Select Employee'" 
                                    searchable
                                />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Classification Under</label>
                                <c-select
                                    v-model="edit.idunder"
                                    :options="options.units" 
                                    :placeholder="'Select Classification'"
                                    searchable 
                                />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Site</label>
                                <c-select
                                    v-model="edit.site" 
                                    :options="options.site" 
                                    :placeholder="'Select Site'" 
                                />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Status</label>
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
                        <button class="px-4 py-2 text-xs font-semibold rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/50 transition-all cursor-pointer" type="button" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button class="px-5 py-2 text-xs font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-md transition-all cursor-pointer" type="button" @click="updateUnit">
                            Update Unit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { useToast } from "primevue/usetoast";
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const toast = useToast();

const isLoading = ref(false);
const units = ref({data:[]});
const options = ref({
    units : [],
    unittype : [],
    empname : [],
    site: []
});

const filter = ref({
    entries: 10,
    sort: "",
    search: "",
});

async function getBusinessUnit(params = {}) {
    isLoading.value = true;
    
    await http.get("api/hr/businessunit", { params }).then((res) => {
        units.value = res.data.units;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterUnit = ref({});

async function changePage(page) {
    let filterValue = filterUnit.value;
    await getBusinessUnit({ page, ...filterValue });
}

const filterUnits = async (filterVal, type) => {
    filterUnit.value[type] = filterVal;
    if (type === 'search') filter.value.search = filterVal;
    if (type === 'sort') filter.value.sort = filterVal;
    let filterValue = filterUnit.value;
    await getBusinessUnit({ ...filterValue });
}

const edit = ref({});
const add = ref({});
const showModal = (type, col) => {
    if(type === 'updateUnits'){
        edit.value = {
            unittype: col.unittype,
            name: col.name,
            idhead: col.idhead,
            idunder: col.idunder,
            site: col.site,
            status: col.status,
            unitid: col.unitid
        }
        $("#editBusinessUnit").modal("show");
    }
    
    if(type === 'addUnit'){
        $("#addBusinessUnit").modal("show");
    }
}

const addUnit = async () => {
    await http.post('api/hr/businessunit', add.value).then((res) => {
        $("#addBusinessUnit").modal("hide");
        add.value = {};
        getBusinessUnit();
    })
}

const handleReset = () => {
    add.value = {};
};

const updateUnit = async () => {
    await http.post(`api/hr/businessunit/${edit.value.unitid}`, { _method: 'PUT', ...edit.value }).then((res) => {
        let filterValue = filterUnit.value;
        getBusinessUnit({...filterValue}).then(() => {
            $("#editBusinessUnit").modal("hide");
            toast.add({ 
                severity: 'success', 
                summary: 'Success', 
                detail: 'Business Unit Updated Successfully', 
                life: 3000 
            });
        })
    })
}

const deleteRowType = async (id) => {
    Swal.fire({
        title: "Are you sure",
        text: 'You want to delete this Business Unit ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            http.delete(`api/hr/businessunit/${id}`).then((res) => {
                getBusinessUnit().then(() => {
                    toast.add({ 
                        severity: 'success', 
                        summary: 'Success', 
                        detail: 'Business Unit Deleted Successfully', 
                        life: 3000 
                    });
                })
            });
        }
    });
}

onMounted(async () => {
    getBusinessUnit();
});
</script>