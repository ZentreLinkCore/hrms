<style>
.inbox_people {
    float: left;
    overflow: hidden;
    width: 15%;
    border-right: 1px solid var(--falcon-border-color);
}

.headind_srch {
    overflow: hidden;
    border-bottom: 1px solid var(--falcon-border-color);
}

.chat-contact:hover:after, .chat-contact:focus:after, .chat-contact.active:after {
    background-color: rgba(121, 135, 161, 0.2) !important;
}
.chat-contact:after {
    width: 100% !important;
}

.time_details_content {
    float: left;
    padding: 15px;
    width: 85%;
}

.no-data {
    height: 36rem;
}

.calendar {
    width: 2.5rem !important;
}
.calendar .calendar-month {
    font-size: 0.60rem !important;
}
.calendar .calendar-day {
    font-size: 0.70rem !important;
}
</style>

<template>
    <div class="page-content">
        <timesheet-details-header />
        <div class="card shadow-none">
            <div class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <period-component-copy
                            :data="{ period: timesheetStore.timesheet.value.period, selectedCutoffPeriod: timesheetStore.selectedCutoffPeriod.value }"
                            @periodChanged="onPeriodChanged" />
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="me-2">Status <span class="badge rounded-pill badge-subtle-success">Active</span></span>
                        <span class="me-2">Employees <span class="d-none d-sm-inline-block">(100)</span></span>
                    </div>
                </div>
            </div>
            <div class="inbox_msg">
                <div class="inbox_people">
                    <div class="headind_srch">
                        <div class="p-2">
                            <input
                                v-model="searchQuery"
                                type="text"
                                class="form-control"
                                placeholder="Search employee..."
                            />
                        </div>
                    </div>
                    <timesheet-details-simplebar :timesheet="timesheetStore.timesheet" @selectEmployee="handleSelectEmployee" />
                </div>
                <div class="time_details_content">
                    <div v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length" class="card shadow-none border">
                        <Loading :isVisible="timesheetStore.isLoading.value" />
                        <div class="sticky-header">
                            <div class="card-header bg-body-tertiary pt-3 pb-2">
                                <ul class="nav nav-pills mb-2">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" data-wizard-step="1" data-bs-toggle="pill" @click="setActiveTab(1)" data-bs-target="#form-wizard-tab1" type="button" role="tab" aria-controls="form-wizard-tab1" aria-selected="true">
                                            <span class="d-none d-md-inline-block fs-10">Timesheet</span>
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" data-wizard-step="2" data-bs-toggle="pill" @click="setActiveTab(2)" data-bs-target="#form-wizard-tab2" type="button" role="tab" aria-controls="form-wizard-tab2" aria-selected="false" tabindex="-1">
                                            <span class="d-none d-md-inline-block fs-10">Applications</span>
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            <div class="progress" role="progressbar" style="height: 2px;" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar"></div>
                            </div>
                        </div>
                        <simplebar style="max-height: 31.2rem;">
                            <timesheet-details-table :timesheet="timesheetStore.timesheet.value" :show-columns="activeTab" />
                        </simplebar>
                    </div>
                    <div v-else class="d-flex flex-column align-items-center justify-content-center no-data py-5 text-muted">
                        <img src="/public/assets/images/illustrations/empty.png" alt="No Timesheet Data" style="width: 120px; opacity: 0.7;" class="mb-3" />
                        <h5 class="mb-1">No Timesheet Records</h5>
                        <p class="mb-0">No employees are currently selected to display timesheet entries.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useToast } from "primevue/usetoast";
import { useTimesheetDetails } from "./script/useTimesheetDetails";
import PeriodComponentCopy from '@/src/components/custom/PeriodComponentCopy.vue';
import TimesheetDetailsHeader from "./components/TimesheetDetailsHeader.vue";
import TimesheetDetailsSimplebar from "./components/TimesheetDetailsSimplebar.vue";
import TimesheetDetailsTable from "./components/TimesheetDetailsTable.vue";
import simplebar from 'simplebar-vue';
import { useRoute, useRouter } from "vue-router";

const timesheetStore = useTimesheetDetails();

const toast = useToast();
const router = useRouter();
const route = useRoute();
const activeTab = ref(1);
const setActiveTab = (tab) => {
    activeTab.value = tab;
};

const searchQuery = ref('');
const periodChanged = ref({});
const empid = ref(route.query.empid);

const onPeriodChanged = async (params) => {
    periodChanged.value = params;
    
    const routeParams = { 
        empid: empid.value, 
        from: timesheetStore.timesheet.value.period.period_start,
        to: timesheetStore.timesheet.value.period.period_end
    };
    
    handleOnPeriodChange(routeParams, params);
};

const handleSelectEmployee = async (employee) => {
    empid.value = employee.empid;
    timesheetStore.isLoading.value = true;
    await timesheetStore.selectEmployee(empid.value, periodChanged.value);
    router.push({ 
        path: "/timekeeping/timesheet-reports/timesheet-details", 
        query: { empid: empid.value } 
    });
};

const handleOnPeriodChange = async (routeParams, params) =>{
    await timesheetStore.getTimesheetDetails({ ...routeParams, ...params }).then(()=>{
        const updateRouteParams = { 
            empid: empid.value, 
            from: timesheetStore.timesheet.value.period.period_start,
            to: timesheetStore.timesheet.value.period.period_end
         };
        
        router.push({ 
            path: "/timekeeping/timesheet-reports/timesheet-details", 
            query: updateRouteParams
        });
    });
}

</script>