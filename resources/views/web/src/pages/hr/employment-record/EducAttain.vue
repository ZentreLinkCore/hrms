<template>
    <div class="page-content">
        <Toast />
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div><!--/.bg-holder-->
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm ms-1" type="button" @click="goBack">
                            <span class="fa fa-arrow-left" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Back</span>
                        </button>
                    </div>
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/hr_educ_attain.png" alt="" />
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Educational <span class="text-info fw-medium">Attainment</span></h4>
                            <h6 class="mb-1 text-primary">Summarizes your academic qualifications, including degrees, institutions, <br> and relevant coursework or certifications.</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card fs-10">
            <div :class="`card-header ${!isGridViewVisible ? 'bg-body-tertiary' : ''}`">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="me-2">Show</span>
                        <select v-model="entriesPerPage" @change="updateEntries(entriesPerPage)" class="form-select form-select-sm">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="500">500</option>
                        </select>
                        <span class="ms-2">Entries</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <button class="btn btn-falcon-default btn-sm ms-4" type="button" @click="toggleGridView">
                            <span :class="isGridViewVisible ? 'mdi mdi-view-grid' : 'mdi mdi-view-list'" data-fa-transform="shrink-3 down-1"></span>
                        </button>
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="printContent('printTable')">
                            <span class="fas fa-print" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Print</span>
                        </button>
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="exportEducationalAttain">
                            <span class="fas fa-file-excel" data-fa-transform="shrink-3"></span>
                            <span class="ms-1">Export</span>
                        </button>
                    </div>
                </div>
            </div>
            <div v-if="!isGridViewVisible" class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center justify-content-between">
                        <form class="row gx-2">
                            <div class="col-auto">
                                <span class="me-2">Sort By:</span>
                            </div>
                            <div class="col-auto">
                                <select class="form-select form-select-sm" v-model="filter.sort" @change="filterEmpEducAttain(filter.sort, 'sort')">
                                    <option value="">Relevance</option>
                                    <option value="ASC">Names (A-Z)</option>
                                    <option value="DESC">Names (Z-A)</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <form @submit.prevent="filterEmpEducAttain(filter.search, 'search')" class="d-flex align-items-center justify-content-between justify-content-lg-end">
                            <div class="input-group input-search-width">
                                <input class="form-control form-control-sm shadow-none search" v-model="filter.search" type="search" placeholder="Search..." aria-label="search" />
                                <button type="submit" class="btn btn-sm btn-outline-secondary border-300 hover-border-secondary">
                                    <span class="fa fa-search fs-10"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body bg-body-tertiary" v-if="!isGridViewVisible">
                <div class="row">
                    <div class="col-lg-4 col-xl-4 mb-3" v-for="emp in educattain.data" :key="emp.id"> 
                        <div class="bg-body-card border rounded-2 h-100 p-3">
                            <div class="text-center">
                                <div class="avatar avatar-4xl text-center">                                                
                                    <img class="img-thumbnail img-fluid rounded-circle mb-3 shadow-sm" :src="emp.profile ? `/assets/images/profile/${emp.profile}` : '/assets/images/profile/default.webp'" alt="Profile" />
                                </div>
                            </div>
                            <div class="text-center mt-2">
                                <h5 class="mb-1 text-800 fs-9" v-html="highlightMatch(emp.empid)"></h5>
                                <h5 class="mb-1 text-800 fs-9" v-html="highlightMatch(emp.fullname)"></h5>
                            </div>
                            <div class="text-center mt-1">
                                <span class="badge rounded-pill" :class="getStatusClass(emp.status)">
                                    {{ getStatusLabel(emp.status) }}
                                </span>
                            </div>
                            <div class="text-center mt-2" style="padding: 30px;">
                                <table :class="['table widget-26', type]">
                                    <tbody>
                                        <tr>
                                            <td style="padding: 3px; font-weight: 900; text-align: center;">LEVEL</td>
                                            <td style="padding: 3px; font-weight: 900; text-align: center;">SCHOOL</td>
                                            <td style="padding: 3px; font-weight: 900; text-align: center;">FROM</td>
                                            <td style="padding: 3px; font-weight: 900; text-align: center;">TO</td>
                                        </tr>
                                        <tr v-for="at in emp.education" :key="at.school">
                                            <td style="padding: 3px; text-align: left;" v-html="highlightMatch(at.lvl)"></td>
                                            <td style="padding: 3px; text-align: left;" v-html="highlightMatch(at.school)"></td>
                                            <td style="padding: 3px; text-align: left;" v-html="highlightMatch(at.from)"></td>
                                            <td style="padding: 3px; text-align: left;" v-html="highlightMatch(at.to)"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <Pagination :data="{ from: educattain.from, to: educattain.to, total: educattain.total }"
                :currentPage="educattain.current_page || 1" :totalPages="educattain.last_page || 1" :limit="3"
                :isLoading="isLoading" @page-changed="changePage" />
            </div>
            <div v-else class="card-body">
                <table-component
                    :title="'Hire Date'"
                    :type="'table-bordered'"
                    :header="{ column: ['EmpID', 'Employee Name', 'Attainment', 'School', 'From', 'To'
                            ] }"
                    :body="
                    {
                        addClass: { button:'text-center' },
                        column:
                        [
                            'empid', 'fullname',
                            {
                                type: 'custom',
                                custom: function(row) {
                                    return row.education.map(e => e.lvl).join('<br>');
                                }
                            },
                            {
                                type: 'custom',
                                custom: function(row) {
                                    return row.education.map(e => e.school).join('<br>');
                                }
                            },
                            {
                                type: 'custom',
                                custom: function(row) {
                                    return row.education.map(e => e.from).join('<br>');
                                }
                            },
                            {
                                type: 'custom',
                                custom: function(row) {
                                    return row.education.map(e => e.to).join('<br>');
                                }
                            }
                        ]
                    }"
                    :data="educattain"
                    :highlight="filterEducAttain.search"
                    :forms="{'sort': true, 'search': true}"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterEmpEducAttain(filter, type)">
                </table-component>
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
                    Educational Attainment Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 50px;">EmpID</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Employee Name</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 1500px;" colspan="5">Educational Background</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="ea in educattain.data" :key="ea.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ ea.empid }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ ea.fullname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">
                            <div>
                                <table style="width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 11px;">
                                    <tbody>
                                        <tr>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Level</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">School</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">From</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">To</td>
                                        </tr>
                                        <tr v-for="at in ea.education" :key="at.school">
                                            <td style="padding: 3px; text-align: left;">{{ at.lvl }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ at.school }}</td>
                                            <td style="padding: 3px; text-align: center;">{{ at.from }}</td>
                                            <td style="padding: 3px; text-align: center;">{{ at.to }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

const props = defineProps({
    type: { type: String, default: null }
});

const isLoading = ref(false);
const educattain = ref({data:[]});
const options = ref({
    units : []
});

const filter = ref({
    entries: 10,
    sort: "",
    search: "",
})

const goBack = () => {
    router.back();
};

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportEducationalAttain = () => proxy.$exportTable("printTable", "Employee Educational Attainment.xlsx", "educ_attain");

async function getEducAttain(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/educAttainment", { params }).then((res) => {
        educattain.value = res.data.educattain;
        console.log(educattain.value);
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterEducAttain = ref({});

async function updateEntries(entries) {
    let filterValue = filterEducAttain.value;
    const urlData = { entries , ...filterValue };
    await getEducAttain(urlData);
}

async function changePage(page) {
    let filterValue = filterEducAttain.value;
    await getEducAttain({ page, ...filterValue });
}

const filterEmpEducAttain = async (filter, type) => {
    filterEducAttain.value[type] = filter;
    let filterValue = filterEducAttain.value;

    await getEducAttain({ ...filterValue });
}

const isGridViewVisible = ref(true);

function toggleGridView() {
    isGridViewVisible.value = !isGridViewVisible.value;
    localStorage.setItem('isGridView', isGridViewVisible.value);
}

function highlightMatch(text) {
    const search = filter.value.search;
    if (!search) return text;

    const escapedSearch = search.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
    const pattern = new RegExp(`(${escapedSearch})`, 'gi');
    return text.replace(pattern, '<mark>$1</mark>');
}

function getStatusLabel(status) {
    if (status === 1) return 'Active';
    if (status === 3) return 'Resigned';
    return 'Inactive';
}
function getStatusClass(status) {
    if (status === 1) return 'border border-success text-success';
    if (status === 3) return 'border border-danger text-danger';
    return 'border border-secondary text-secondary';
}

onMounted(async () => {
    getEducAttain();

    const isGridView = localStorage.getItem('isGridView');
    if (isGridView) {
        isGridViewVisible.value = isGridView === 'true';
    }
});
</script>