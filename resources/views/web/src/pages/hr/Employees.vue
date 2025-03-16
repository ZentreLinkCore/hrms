<style scoped>
.card {
    box-shadow: 0 4px 25px 0 rgba(0, 0, 0, 0.1);
    /* border: none;
    border-radius: 0.5rem; */
}

.avatar-md {
    height: 5rem;
    width: 5rem;
}

.img-thumbnail {
    padding: 0.25rem;
    background-color: #f1f3f7;
    /* border: 1px solid #eff0f2; */
    border-radius: 0.75rem;
}

.avatar-title {
    align-items: center;
    background-color: #3b76e1;
    color: #fff;
    display: flex;
    font-weight: 500;
    height: 100%;
    justify-content: center;
    width: 100%;
}

.active-dot {
    color: green;
}

.inactive-dot {
    color: grey;
}

.resign-dot {
    color: red;
}

.widget-26 {
    color: #3c4142;
    font-weight: 400;
}

.widget-26 .widget-26-job-emp-img img {
    width: 35px;
    height: 35px;
    border-radius: 50%;
}

.widget-26 .widget-26-job-title {
    min-width: 100px;
}

.widget-26 .widget-26-job-title a {
    font-weight: 400;
    font-size: 0.875rem;
    color: var(--bs-body-color);
    line-height: 1.5;
}

.widget-26 .widget-26-job-title a:hover {
    color: #68CBD7;
    text-decoration: none;
}

.widget-26 .widget-26-job-title .employer-name {
    margin: 0;
    line-height: 1.5;
    font-weight: 400;
    color: var(--bs-body-color);
    font-size: 0.8125rem;
}

.widget-26 .widget-26-job-title .employer-name:hover {
    color: #68CBD7;
    text-decoration: none;
}

.widget-26 .widget-26-job-title .time {
    font-size: 12px;
    font-weight: 400;
}

.search-body {
    margin-bottom: 1.5rem;
}

.search-body .search-result .result-header .result-actions {
    text-align: right;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.search-body .search-result .result-header .result-actions .result-sorting {
    display: flex;
    align-items: center;
}

.search-body .search-result .result-header .result-actions .result-sorting span {
    flex-shrink: 0;
    font-size: 0.8125rem;
}

.search-body .search-result .result-header .result-actions .result-sorting select {
    color: #68CBD7;
}

.search-body .search-result .result-header .result-actions .result-sorting select option {
    color: #3c4142;
}
</style>

<template>
    <Spinner :isVisible="isLoading" />
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">HR ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Employees</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <h5 class="card-title">Employees List <span class="text-muted fw-normal ms-2">({{ totalEmployees
                            }})</span></h5>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                    <!-- <button type="button" class="btn btn-outline-primary btn-icon-text">
                        <i class=" icon-lg mdi mdi-view-grid"></i>
                    </button> -->
                    <button type="button" class="btn btn-outline-primary btn-icon-text"
                        @click="isGridViewVisible = !isGridViewVisible">
                        <i class="icon-lg" :class="isGridViewVisible ? 'mdi mdi-view-grid' : 'mdi mdi-view-list'"></i>
                    </button>

                    <button type="button" class="btn btn-outline-primary btn-icon-text">
                        <i class="icon-lg mdi mdi-plus"></i>
                        Add New
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-icon-text" data-bs-toggle="modal"
                        data-bs-target="#searchFilter">
                        <i class="icon-lg mdi mdi-account-search"></i>
                        Search
                    </button>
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
                            <div class="row search-body">
                                <div class="col-lg-12">
                                    <div class="search-result">
                                        <div class="result-header">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="result-actions">
                                                        <div>Showing: <b>{{ data.from }}-{{ data.to }}</b> of <b>{{
                                                                data.total }}</b> result</div>
                                                        <div class="result-sorting">
                                                            <span>Sort By:</span>
                                                            <select class="form-control border-0" id="exampleOption" v-model="filter.sort" @change="handleSearch">
                                                                <option value="">Relevance</option>
                                                                <option value="ASC">Names (A-Z)</option>
                                                                <option value="DESC">Names (Z-A)</option>
                                                            </select>
                                                        </div>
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
                                                                    <router-link :to="{ path: 'employees/details', query: { empid: emp.empid } }">{{ emp.fullname }}
                                                                        <p class="m-0">
                                                                            {{ emp.empid }}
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
                                                                <span style="text-transform: capitalize;">{{ emp.gender || 'N/A' }}</span>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <i :class="['mdi', 'mdi-circle', emp.status_str + '-dot']" class="font-size-15 pe-2"></i>
                                                                <span style="text-transform: capitalize;">{{ emp.status_str }}</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <CenterPagination :data="{ from: data.from, to: data.to, total: data.total }"
                                :currentPage="data.current_page || 1" :totalPages="data.last_page || 1" :limit="3"
                                :isLoading="isLoading" @page-changed="changePage" />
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

onMounted(async () => {
    fetchEmployees();
});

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
</script>