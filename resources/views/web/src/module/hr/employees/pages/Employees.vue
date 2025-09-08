<style lang="scss">
@use "/public/assets/scss/hr/employee.scss";
</style>

<template>
    <Spinner :isVisible="isLoading" />
    <div class="page-content">
        <div class="card">
            <div :class="`card-header ${!isGridViewVisible ? 'bg-body-tertiary' : ''}`">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0" id="followers">Employees List <span class="d-none d-sm-inline-block">({{ totalEmployees }})</span></h5>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                            <button class="btn btn-falcon-default btn-sm me-2" type="button" @click="toggleGridView">
                                <span :class="isGridViewVisible ? 'mdi mdi-view-grid' : 'mdi mdi-view-list'" data-fa-transform="shrink-3 down-1"></span>
                            </button>
                            <button class="btn btn-falcon-default btn-sm me-2" type="button">
                                <span class="fas fa-plus" data-fa-transform="shrink-3"></span>
                                <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Add Employee</span>
                            </button>
                            <button class="btn btn-falcon-default btn-sm" type="button">
                                <span class="fas fa-search" data-fa-transform="shrink-3"></span>
                                <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Search</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body bg-body-tertiary" v-if="isGridViewVisible">
                <div class="row">
                    <div class="col-lg-4 col-xl-4 mb-3" v-for="emp in data.data" :key="emp.id"> 
                        <div class="bg-body-card border rounded-1 h-100 p-3">
                            <div class="text-center">
                                <div class="avatar avatar-4xl text-center">                                                
                                    <img class="img-thumbnail img-fluid rounded-circle mb-3 shadow-sm" :src="emp.profile ? `/assets/images/profile/${emp.profile}` : '/assets/images/profile/default.webp'" alt="Profile" />
                                </div>
                            </div>
                            <div class="text-center mt-2">
                                <h5 class="mb-1 text-800 fs-9">{{ emp.fullname }}</h5>  
                                <p class="mb-0 fs-10">{{ emp.position }}</p>
                            </div>
                            <div class="text-center mt-1">
                                <span class="badge rounded-pill border border-primary text-primary">{{ emp.access_type }}</span>
                            </div>
                            <div class="mt-3 pt-1">
                                <p class="fs-10 mb-1 d-flex align-items-center"><i class="bx bx-id-card me-2"></i> <strong>{{ emp.empid }}</strong></p>
                                <p class="fs-10 mb-1 d-flex align-items-center"><i class="bx bx-phone me-2"></i> <strong>{{ emp.contact_number ?? 'N/A' }}</strong></p>
                                <p class="fs-10 mb-1 d-flex align-items-center"><i :class="`me-2 bx ${emp.gender === 'Male' ? 'bx-male-sign' : emp.gender === 'Female' ? 'bx-female-sign' : 'bx-help-circle' }`"></i> <strong>{{ emp.gender ?? 'N/A' }}</strong></p>
                                <p class="fs-10 mb-1 d-flex align-items-center text-capitalize"><i :class="['me-2 bx bxs-circle', emp.status_str + '-dot']"></i> <strong>{{ emp.status_str }}</strong></p>
                            </div>
                            <div class="mt-3 mt-md-4 mt-lg-3 order-md-1 order-lg-0">
                                <router-link class="btn btn-primary btn-md w-100" type="button"
                                    :to="{ path: 'employees/details', query: { empid: emp.empid } }">
                                    View 201 Record
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
                <Pagination :data="{ from: data.from, to: data.to, total: data.total }"
                :currentPage="data.current_page || 1" :totalPages="data.last_page || 1" :limit="3"
                :isLoading="isLoading" @page-changed="changePage" />
            </div>
            <div v-else class="card-body">
                <div class="row flex-between-center mb-2">
                    <div class="col-sm-auto mb-2 mb-sm-0">
                        <h6 class="mb-0">Showing <b>{{ data.from }}-{{ data.to }}</b> of <b>{{ data.total }}</b> result</h6>
                    </div>
                    <div class="col-sm-auto">
                        <div class="row gx-2 align-items-center">
                            <div class="col-auto">
                                <form class="row gx-2">
                                    <div class="col-auto">
                                        <small>Sort by: </small>
                                    </div>
                                    <div class="col-auto">
                                        <select class="form-select form-select-sm" v-model="filter.sort" @change="handleSearch">
                                            <option value="">Relevance</option>
                                            <option value="ASC">Names (A-Z)</option>
                                            <option value="DESC">Names (Z-A)</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table widget-26 mb-0 fs-10">
                        <thead class="bg-body-tertiary">
                            <tr>
                                <th class="text-center text-800">#</th>
                                <th class="text-800">Fullname</th>
                                <th class="text-center text-800">Account Type</th>
                                <th class="text-center text-800">Position</th>
                                <th class="text-800 sort">Gender</th>
                                <th class="text-center text-800">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="emp in data.data" :key="emp.id">
                                <td class="text-center align-middle">
                                    <div class="avatar avatar-xl">                                                
                                        <img class="rounded-circle" :src="emp.profile ? `/assets/images/profile/${emp.profile}` : '/assets/images/profile/default.webp'" alt="Profile" />
                                    </div>
                                </td>
                                <td>
                                    <div class="widget-26-job-title text-900">
                                        <router-link  :to="{ path: 'employees/details', query: { empid: emp.empid } }">{{ emp.empid }}
                                            <p class="m-0">
                                                {{ emp.fullname }}
                                            </p>
                                        </router-link>
                                    </div>
                                </td>
                                <td class="text-center align-middle text-900">
                                    {{ emp.access_type }}
                                </td>
                                <td class="text-center align-middle text-900">
                                    {{ emp.position }}
                                </td>
                                <td class="align-middle text-900">
                                    <i :class="`mdi ${emp.gender === 'Male' ? 'mdi-gender-male' : emp.gender === 'Female' ? 'mdi-gender-female' : 'mdi-help-circle'}`" class="font-size-15 pe-2 text-primary"></i>
                                    <span class="text-capitalize">{{ emp.gender || 'N/A' }}</span>
                                </td>
                                <td class="text-center align-middle text-900">
                                    <i :class="['mdi', 'mdi-circle', emp.status_str + '-dot']" class="font-size-15 pe-2"></i>
                                    <span class="text-capitalize">{{ emp.status_str }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center">
                    <center-pagination 
                        :data="{ from: data.from, to: data.to, total: data.total }"
                        :currentPage="data.current_page || 1" 
                        :totalPages="data.last_page || 1" 
                        :limit="3"
                        @page-changed="changePage">
                    </center-pagination>
                </div>
            </div>
        </div>
        <div class="modal fade" id="searchFilter" v-if="isSearchModalVisible" tabindex="-1" aria-labelledby="searchFilterLabel">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Search : Employees</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="form-group">
                                    <CSelect :options="filterEmployees" v-model="filter.employee"
                                        :placeholder="'Select Employees'" />
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <CSelect :options="filterPosition" v-model="filter.position"
                                        :placeholder="'Select Position'" />
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <CSelect :options="filterUnits" v-model="filter.units"
                                        :placeholder="'Select Classification'" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-icon-text" @click.prevent="handleReset">
                            <i class="icon-lg mdi mdi-cached"></i>
                            Reset
                        </button>
                        <button type="button" class="btn btn-success btn-icon-text" @click.prevent="handleSearch">
                            <i class="icon-lg mdi mdi-magnify"></i>
                            Search
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const data = ref([]);
const isLoading = ref(false);
const filter = ref({
    sort: "",
});
const filterEmployees = ref([]);
const filterPosition = ref([]);
const filterUnits = ref([]);
const totalEmployees = ref(0);
const isGridViewVisible = ref(true);
const isSearchModalVisible = ref(false);

async function fetchEmployees(params = {}) {
    isLoading.value = true;
    await http.get("api/hr/employees", { params }).then((res) => {
        data.value = res.data.employees;
        filterEmployees.value = res.data.filter.employees;
        filterPosition.value = res.data.filter.positions;
        filterUnits.value = res.data.filter.units;
        totalEmployees.value = res.data.list;

        isSearchModalVisible.value = false;
        isLoading.value = false;
    })
}

function toggleGridView() {
    isGridViewVisible.value = !isGridViewVisible.value;
    localStorage.setItem('isGridView', isGridViewVisible.value);
}

function getStatusClass(status) {
    switch (status) {
        case 'active':
            return 'bg-success';
        case 'inactive':
            return 'bg-secondary';
        case 'resign':
            return 'bg-danger';
        default:
            return '';
    }
}

async function handleSearch() {
    const urlData = {
        id: filter.value.employee,
        position: filter.value.position,
        unit: filter.value.units,
        sort: filter.value.sort
    };

    await fetchEmployees(urlData);
}

async function handleReset() {
    await fetchEmployees();
}

async function changePage(page) {
    if (isLoading.value) return;
    await fetchEmployees({ page });
}

onMounted(async () => {
    fetchEmployees();
    const isGridView = localStorage.getItem('isGridView');
    if (isGridView) {
        isGridViewVisible.value = isGridView === 'true';
    }
});
</script>