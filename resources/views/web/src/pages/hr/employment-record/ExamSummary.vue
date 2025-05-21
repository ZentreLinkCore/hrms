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
                    <div class="col-lg-auto d-flex align-items-center"><img class="img-fluid" src="/public/assets/images/illustrations/hr_exams_taken.webp" alt="" />
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">Examinations <span class="text-info fw-medium">Taken</span></h4>
                            <h6 class="mb-1 text-primary">A list of standardized tests completed by an individual, <br> including test names, dates, and scores, highlighting <br> relevant academic achievements and qualifications.</h6>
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
                        <select v-model="entriesPerPage" @change="filterEmpExamsTaken(entriesPerPage, 'entries')" class="form-select form-select-sm">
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
                        <button class="btn btn-falcon-default btn-sm ms-2" type="button" @click="exportExamsTaken">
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
                                <select class="form-select form-select-sm" v-model="filter.sort" @change="filterEmpExamsTaken(filter.sort, 'sort')">
                                    <option value="">Relevance</option>
                                    <option value="ASC">Names (A-Z)</option>
                                    <option value="DESC">Names (Z-A)</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <form @submit.prevent="filterEmpExamsTaken(filter.search, 'search')" class="d-flex align-items-center justify-content-between justify-content-lg-end">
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
                    <div class="col-lg-4 col-xl-4 mb-3" v-for="emp in examtaken.data" :key="emp.id"> 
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
                                            <td style="padding: 3px; font-weight: 900; text-align: center;">ORGANIZATION</td>
                                            <td style="padding: 3px; font-weight: 900; text-align: center;">EXAM</td>
                                            <td style="padding: 3px; font-weight: 900; text-align: center;">LOCATION</td>
                                            <td style="padding: 3px; font-weight: 900; text-align: center;">DATE</td>
                                            <td style="padding: 3px; font-weight: 900; text-align: center;">FACILITATOR</td>
                                        </tr>
                                        <tr v-for="we in emp.exams" :key="we.school">
                                            <td style="padding: 3px; text-align: left;" v-html="highlightMatch(we.issueorg)"></td>
                                            <td style="padding: 3px; text-align: left;" v-html="highlightMatch(we.description)"></td>
                                            <td style="padding: 3px; text-align: left;" v-html="highlightMatch(we.location)"></td>
                                            <td style="padding: 3px; text-align: left;" v-html="highlightMatch(we.date)"></td>
                                            <td style="padding: 3px; text-align: left;" v-html="highlightMatch(we.facilitator)"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <Pagination :data="{ from: examtaken.from, to: examtaken.to, total: examtaken.total }"
                :currentPage="examtaken.current_page || 1" :totalPages="examtaken.last_page || 1" :limit="3"
                :isLoading="isLoading" @page-changed="changePage" />
            </div>
            <div v-else class="card-body">
                <table-component
                    :title="'Examinations Taken'"
                    :type="'table-bordered'"
                    :header="{ column: ['EmpID', 'Employee Name', 'Organization', 'Exam', 'Location', 'Date', 'Facilitator'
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
                                    return row.exams.map(e => e.issueorg).join('<br>');
                                }
                            },
                            {
                                type: 'custom',
                                custom: function(row) {
                                    return row.exams.map(e => e.description).join('<br>');
                                }
                            },
                            {
                                type: 'custom',
                                custom: function(row) {
                                    return row.exams.map(e => e.location).join('<br>');
                                }
                            },
                            {
                                type: 'custom',
                                custom: function(row) {
                                    return row.exams.map(e => e.date).join('<br>');
                                }
                            },
                            {
                                type: 'custom',
                                custom: function(row) {
                                    return row.exams.map(e => e.facilitator).join('<br>');
                                }
                            }
                        ]
                    }"
                    :data="examtaken"
                    :highlight="filterExamsTaken.search"
                    :forms="{'sort': true, 'search': true}"
                    @page_changed="(page) => changePage(page)"
                    @search="(filter, type) => filterEmpExamsTaken(filter, type)">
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
                    Examinations Taken Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 50px;">EmpID</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Employee Name</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 100px;" colspan="5">Employment History</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="et in examtaken.data" :key="et.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ et.empid }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ et.fullname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">
                            <div>
                                <table style="width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 11px;">
                                    <tbody>
                                        <tr>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Organization</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Exam</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Location</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Date</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Facilitator</td>
                                        </tr>
                                        <tr v-for="ex in et.exams" :key="ex.description" style="padding-bottom: 10px;">
                                            <td style="padding: 3px; text-align: left;">{{ ex.issueorg }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ ex.description }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ ex.location }}</td>
                                            <td style="padding: 3px; text-align: center;">{{ ex.date }}</td>
                                            <td style="padding: 3px; text-align: center;">{{ ex.facilitator }}</td>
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
import TableComponent from '@/src/components/custom/TableComponent.vue';

const router = useRouter();

const props = defineProps({
    type: { type: String, default: null }
});

const isLoading = ref(false);
const examtaken = ref({data:[]});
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
const exportExamsTaken = () => proxy.$exportTable("printTable", "Employee Exams Taken.xlsx", "exam_taken");

async function getExamsTaken(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/examstaken", { params }).then((res) => {
        examtaken.value = res.data.examinationtaken;
        options.value = res.data.filter;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterExamsTaken = ref({});

async function changePage(page) {
    let filterValue = filterExamsTaken.value;
    await getExamsTaken({ page, ...filterValue });
}

const filterEmpExamsTaken = async (filter, type) => {
    filterExamsTaken.value[type] = filter;
    let filterValue = filterExamsTaken.value;

    await getExamsTaken({ ...filterValue });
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
    getExamsTaken();

    const isGridView = localStorage.getItem('isGridView');
    if (isGridView) {
        isGridViewVisible.value = isGridView === 'true';
    }
});
</script>