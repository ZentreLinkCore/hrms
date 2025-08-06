<template>
    <div class="page-content">
        <Toast />
        
        <timesheet-details-header />
    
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
                    <timesheet-details-simplebar :timesheet-period="timesheetPeriod" />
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
                                    <timesheet-details-table :timesheet-period="timesheetPeriod" />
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
import { useToast } from "primevue/usetoast";
import { useTimesheetDetails } from "../script/useTimesheetDetails";
import PeriodComponent from '@/src/components/custom/PeriodComponent.vue';
import TimesheetDetailsHeader from "../components/TimesheetDetailsHeader.vue";
import TimesheetDetailsSimplebar from "../components/TimesheetDetailsSimplebar.vue";
import TimesheetDetailsTable from "../components/TimesheetDetailsTable.vue";
const toast = useToast();

const { timesheetPeriod, selectedCutoffPeriod, getTimesheetDetails } = useTimesheetDetails();

</script>