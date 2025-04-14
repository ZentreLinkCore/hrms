<style lang="scss">
@use "/public/assets/scss/hr/employee.scss";
</style>

<template>
    <Spinner :isVisible="isLoading" />
    <div class="page-content">
        <div class="card mb-3">
            <div class="card-body">
                <div class="row flex-between-center">
                    <div class="col-sm-auto mb-2 mb-sm-0">
                        <h6 class="mb-0">Employees List <span class="text-muted fw-normal">({{ totalEmployees }})</span></h6>
                    </div>
                    <div class="col-sm-auto">
                        <div class="row gx-2 align-items-center">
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
            </div>
        </div>

        <div v-if="isGridViewVisible">
            <div class="row">
                <div v-for="emp in data.data" :key="emp.id" class="col-xl-3 col-sm-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center">
                                <img :src="emp.profile ? `/assets/images/profile/${emp.profile}` : '/assets/images/profile/default.webp'"
                                    alt=""
                                    :class="`avatar-md rounded-circle img-thumbnail ${getStatusClass(emp.status_str)}`" />
                            </div>
                            <div class="text-center mt-2">
                                <p class="font-size-16">{{ emp.fullname }}</p>
                                <span class="badge rounded-pill border border-success text-success">{{ emp.position }}</span>
                            </div>
                            <div class="text-center mt-1">
                                <span class="badge rounded-pill border border-primary text-primary">{{ emp.access_type }}</span>
                            </div>
                            <div class="mt-3 pt-1">
                                <p class="text-muted mb-0">
                                    <i class="mdi mdi-badge-account-horizontal font-size-15 align-middle pe-2 text-primary"></i>
                                    {{ emp.empid }}</p>
                                <p class="text-muted mb-0 mt-2"><i
                                        class="mdi mdi-phone font-size-15 align-middle pe-2 text-primary"></i> {{
                                    emp.contact_number || 'N/A' }}</p>
                                <p class="text-muted mb-0 mt-2"><i
                                        :class="`mdi ${emp.gender === 'Male' ? 'mdi-gender-male' : emp.gender === 'Female' ? 'mdi-gender-female' : 'mdi-help-circle'} font-size-15 align-middle pe-2 text-primary`"></i>
                                    {{ emp.gender || 'N/A' }}</p>
                                <p class="text-muted mb-0 mt-2"><i :class="['mdi', 'mdi-circle', emp.status_str + '-dot']"
                                        class="font-size-15 align-middle pe-2"></i> {{ emp.status_str }}</p>
                            </div>
                            <div class="d-grid gap-2 pt-4">
                                <router-link class="btn btn-primary btn-sm"
                                    :to="{ path: 'employees/details', query: { empid: emp.empid } }">View 201
                                    Record</router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <Pagination :data="{ from: data.from, to: data.to, total: data.total }"
                :currentPage="data.current_page || 1" :totalPages="data.last_page || 1" :limit="3"
                :isLoading="isLoading" @page-changed="changePage" />
        </div>

        <div v-else>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card card-margin">
                        <div class="card-body">
                            <div class="row search-body mb-3">
                                <div class="col-lg-12">
                                    <div class="search-result">
                                        <div class="row flex-between-center">
                                            <div class="col-sm-auto mb-2 mb-sm-0">
                                                <h6 class="mb-0">Showing <b>{{ data.from }}-{{ data.to }}</b> of <b>{{ data.total }}</b></h6>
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
                                                                    <option selected="">Relevance</option>
                                                                    <option value="ASC">Names (A-Z)</option>
                                                                    <option value="DESC">Names (Z-A)</option>
                                                                </select>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="result-body">
                                            <div class="table-responsive">
                                                <table class="table widget-26">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">#</th>
                                                            <th>Fullname</th>
                                                            <th class="text-center">Account Type</th>
                                                            <th class="text-center">Position</th>
                                                            <th>Gender</th>
                                                            <th class="text-center">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="emp in data.data" :key="emp.id">
                                                            <td class="text-center align-middle">
                                                                <div class="widget-26-job-emp-img">
                                                                    <img :src="emp.profile ? `/assets/images/profile/${emp.profile}` : '/assets/images/profile/default.webp'"
                                                                        alt="Profile" />
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="widget-26-job-title">
                                                                    <router-link :to="{ path: 'employees/details', query: { empid: emp.empid } }">{{ emp.empid }}
                                                                        <p class="m-0">
                                                                            {{ emp.fullname }}
                                                                        </p>
                                                                    </router-link>
                                                                </div>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                {{ emp.access_type }}
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                {{ emp.position }}
                                                            </td>
                                                            <td class="align-middle">
                                                                <i :class="`mdi ${emp.gender === 'Male' ? 'mdi-gender-male' : emp.gender === 'Female' ? 'mdi-gender-female' : 'mdi-help-circle'}`" class="font-size-15 pe-2 text-primary"></i>
                                                                <span class="text-capitalize">{{ emp.gender || 'N/A' }}</span>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <i :class="['mdi', 'mdi-circle', emp.status_str + '-dot']" class="font-size-15 pe-2"></i>
                                                                <span class="text-capitalize">{{ emp.status_str }}</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <!-- <button class="btn btn-falcon-default btn-sm me-2" type="button" disabled="disabled" data-bs-toggle="tooltip" data-bs-placement="top" title="first">
                                    <span class="fas fa-angle-double-left"></span>
                                </button>
                                <button class="btn btn-falcon-default btn-sm me-2" type="button" disabled="disabled" data-bs-toggle="tooltip" data-bs-placement="top" title="prev">
                                    <span class="fas fa-angle-left"></span>
                                </button>
                                <a class="btn btn-sm btn-falcon-default text-primary me-2" href="#!">1</a>
                                <a class="btn btn-sm btn-falcon-default me-2" href="#!">2</a>
                                <a class="btn btn-sm btn-falcon-default me-2" href="#!">
                                    <span class="fas fa-ellipsis-h"></span>
                                </a>
                                <a class="btn btn-sm btn-falcon-default me-2" href="#!">35</a>
                                <button class="btn btn-falcon-default btn-sm me-2" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="next">
                                    <span class="fas fa-angle-right"></span>
                                </button>
                                <button class="btn btn-falcon-default btn-sm" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="last">
                                    <span class="fas fa-angle-double-right"></span>
                                </button> -->

                                <center-pagination 
                                    :data="{ from: data.from, to: data.to, total: data.total }"
                                    :currentPage="data.current_page || 1" 
                                    :totalPages="data.last_page || 1" 
                                    :limit="3"
                                    :isLoading="isLoading"
                                    @page-changed="changePage">
                                </center-pagination>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="searchFilter" tabindex="-1" aria-labelledby="searchFilterLabel">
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

async function fetchEmployees(params = {}) {
    isLoading.value = true;
    await axios.get("api/hr/employees", { params }).then((res) => {
        data.value = res.data.employees;
        filterEmployees.value = res.data.filter.employees;
        filterPosition.value = res.data.filter.positions;
        filterUnits.value = res.data.filter.units;
        totalEmployees.value = res.data.list;

        $("#searchFilter").modal("hide");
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