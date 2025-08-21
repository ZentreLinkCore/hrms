<style>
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
        <Toast />
        
        <timesheet-details-header />
    
        <div class="card card-chat overflow-hidden fs-10">
            <div class="card-header bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                        <period-component
                            :data="{ period: timeSheet.period, selectedCutoffPeriod: selectedCutoffPeriod }"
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
                    <div style="position: relative; height: auto; overflow: auto;">
                        <timesheet-details-simplebar :time-sheet="timeSheet" />
                    </div>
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
                        <div class="app-content-body mt-3">
                            <div class="fs-9 tab-content app-tab-content p-3 pt-0 theme-wizard">
                                <div class="card-header bg-body-tertiary pt-3 pb-2">
                                    <ul class="nav nav-pills mb-2">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" data-wizard-step="1" data-bs-toggle="pill" @click="setActiveTab(1)" data-bs-target="#form-wizard-tab1" type="button" role="tab" aria-controls="form-wizard-tab1" aria-selected="true">
                                                <span class="d-none d-md-inline-block fs-10">Work Hours</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" data-wizard-step="2" data-bs-toggle="pill" @click="setActiveTab(2)" data-bs-target="#form-wizard-tab2" type="button" role="tab" aria-controls="form-wizard-tab2" aria-selected="false" tabindex="-1">
                                                <span class="d-none d-md-inline-block fs-10">Adjustments</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" data-wizard-step="3" data-bs-toggle="pill" @click="setActiveTab(3)" data-bs-target="#form-wizard-tab3" type="button" role="tab" aria-controls="form-wizard-tab3" aria-selected="false" tabindex="-1">
                                                <span class="d-none d-md-inline-block fs-10">Applications</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" data-wizard-step="4" data-bs-toggle="pill" @click="setActiveTab(4)" data-bs-target="#form-wizard-tab4" type="button" role="tab" aria-controls="form-wizard-tab4" aria-selected="false" tabindex="-1">
                                                <span class="d-none d-md-inline-block fs-10">Processing</span>
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                                <div class="progress" role="progressbar" style="height: 2px;" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar"></div>
                                </div>
                                <div class="table-responsive scrollbar mb-3">
                                    <timesheet-details-table :time-sheet="timeSheet" :show-columns="activeTab" />
                                </div>
                                <div class="table-responsive">
                                    <timesheet-details-table-total :grandtotal="timeSheet.timesheets?.grandtotal" />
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
import { ref } from 'vue';
import { useToast } from "primevue/usetoast";
import { useTimesheetDetails } from "../script/useTimesheetDetails";
import PeriodComponent from '@/src/components/custom/PeriodComponent.vue';
import TimesheetDetailsHeader from "../components/TimesheetDetailsHeader.vue";
import TimesheetDetailsSimplebar from "../components/TimesheetDetailsSimplebar.vue";
import TimesheetDetailsTable from "../components/TimesheetDetailsTable.vue";
import TimesheetDetailsTableTotal from "../components/TimesheetDetailsTableTotal.vue";

const toast = useToast();
const activeTab = ref(1);
const setActiveTab = (tab) => {
    activeTab.value = tab;
    console.log(`Active tab set to: ${activeTab.value}`);
};

const searchQuery = ref('')
const { timeSheet, selectedCutoffPeriod, getTimesheetDetails } = useTimesheetDetails();

</script>