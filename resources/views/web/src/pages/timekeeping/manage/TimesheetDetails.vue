<template>
    <div class="page-content">
        <Toast />

        <!-- Header Card -->
        <div class="card shadow-none border mb-3">
            <div class="bg-holder bg-card d-none d-md-block"></div>
            <div class="card-header z-1">
                <div class="row flex-between-center gx-0">
                    <div class="col-lg-auto d-flex align-items-center">
                        <img class="img-fluid" src="/public/assets/images/illustrations/reports-greeting.png" alt="" />
                        <div class="ms-x1">
                            <h4 class="mb-0 text-primary fw-bold">
                                Timesheet <span class="text-info fw-medium">Details</span>
                            </h4>
                            <h6 class="mb-1 text-primary">
                                View and manage detailed records of employee working hours, attendance, and time
                                entries.
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timesheet Card -->
        <div class="card card-chat overflow-hidden fs-10">
            <div class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <period-component
                            :data="{ period: timesheetPeriod.period, selectedCutoffPeriod: selectedCutoffPeriod }"
                            @periodChanged="getTimesheetDetails" />
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="me-2">Status <span class="badge rounded-pill badge-subtle-success">Active</span></span>
                        <span class="me-2">Employees <span class="d-none d-sm-inline-block">(100)</span></span>
                    </div>
                </div>
            </div>

            <!-- Table Body -->
            <div class="card-body d-flex p-0 h-100">
                <div class="app-sidebar">
                    <div class="p-2 border-end">
                        <input
                            v-model="searchQuery"
                            type="text"
                            class="form-control"
                            placeholder="Search employee..."
                        />
                    </div>
                    <simplebar class="app-sidebar-list" style="max-height: calc(100vh); overflow: auto;">
                        <div class="nav nav-tabs border-0 flex-column" role="tablist" aria-orientation="vertical">
                             <div class="hover-actions-trigger chat-contact nav-item" v-for="(item, index) in timesheetPeriod.employees" :key="index">
                                <div class="d-flex">
                                    <a class="nav-link nav-link-tk d-flex align-items-center text-1000 py-2x2" type="button">
                                        <!-- <i class="fas fa-sync-alt me-2"></i> -->
                                        <div class="avatar avatar-xl status-online">
                                            <img class="rounded-circle" :src="`${ item.profile && item.profile !== undefined ? '/assets/images/profile/'+item.profile : '/assets/images/profile/default.webp' }`" alt="" />
                                        </div>
                                        
                                        <div class="flex-1 chat-contact-body ms-2 d-md-none d-lg-block">
                                            <div  class="min-w-0">
                                                <span class="chat-contact-content pe-3">{{ item.empid }}</span>
                                                <h6 class="mb-0 chat-contact-title">{{ item.fullname }}</h6>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </simplebar>
                </div>
                <div class="tab-content card-app-content">
                    <div class="tab-pane card-app-pane active" id="chat-0" role="tabpanel" aria-labelledby="chat-link-0" style="height: 100%;">
                        <div class="card-app-content-header">
                            <div class="row flex-between-center">
                                <div class="col-6 col-sm-8 d-flex align-items-center"><a class="pe-3 text-700 d-md-none contacts-list-show" type="button">
                                    <div class="fas fa-chevron-left"></div>
                                    </a>
                                    <div class="min-w-0">
                                    <h5 class="mb-0 text-truncate fs-9">Test</h5>
                                    <div class="fs-11 text-400">Test</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="app-content-body">
                            <div class="fs-9 tab-content app-tab-content p-3 pt-0">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Entry Date</th>
                                                <th>In Time</th>
                                                <th>Out Time</th>
                                                <th>Hours Worked</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(entry, index) in timesheetPeriod.entries" :key="index">
                                                <td>{{ entry.entry_date }}</td>
                                                <td>{{ entry.in_time }}</td>
                                                <td>{{ entry.out_time }}</td>
                                                <td>{{ entry.hours_worked }}</td>
                                                <td>{{ entry.status }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { useToast } from "primevue/usetoast";
import PeriodComponent from '@/src/components/custom/PeriodComponent.vue';
import simplebar from 'simplebar-vue';

const toast = useToast();
const entriesPerPage = ref('10');
const timesheetPeriod = ref([]);
const selectedCutoffPeriod = ref([]);
const expandedRows = ref([]);

function toggleExpand(rowId) {
    const index = expandedRows.value.indexOf(rowId);
    if (index > -1) {
        expandedRows.value.splice(index, 1);
    } else {
        expandedRows.value.push(rowId);
    }
}

async function getTimesheetDetails(params = {}) {
    await axios.get("api/timekeeping/timesheet_details", { params }).then((res) => {
        timesheetPeriod.value = res.data;
        
        const sdate = timesheetPeriod.value.period.period_start;
        const edate = timesheetPeriod.value.period.period_end;

        selectedCutoffPeriod.value = [
            new Date(`${sdate}T00:00:00+08:00`),
            new Date(`${edate}T00:00:00+08:00`)
        ];
    })
}

onMounted(() => {
    getTimesheetDetails();
});

</script>