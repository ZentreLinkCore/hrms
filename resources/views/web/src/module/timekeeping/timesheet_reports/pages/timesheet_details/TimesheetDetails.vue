<style lang="scss">
@use './assets/scss/TimesheetDetails.scss';
</style>

<template>
  <div class="page-content">
    <timesheet-details-header />

    <div class="card shadow-none">
      <!-- Card Header -->
      <div class="card-header bg-body-tertiary m-0 p-0">
        <div class="d-flex justify-content-between align-items-center px-3 py-2 header-content">
          <!-- Start: Status + Employee Count -->
          <div class="d-flex align-items-center">
            <span class="me-2">
              Status <span class="badge rounded-pill badge-subtle-success">Active</span>
            </span>
            <span class="me-2">
              Employees <span>({{ timesheetStore.countEmployees.value }})</span>
            </span>
          </div>

          <!-- End: Period Selector + Buttons -->
          <div class="d-flex align-items-center">
            <period-component
              :change_period_flag="timesheetStore.timesheet.value.period?.check_period_flag" :data="{
              period: timesheetStore.timesheet.value.period,
              selectedCutoffPeriod: timesheetStore.selectedCutoffPeriod.value
            }" @periodChanged="onPeriodChanged" />
            <button class="btn btn-falcon-default btn-sm ms-2 header-filter"
                type="button"
                @click="showFilterModal = true">
                <span class="fas fa-filter" data-fa-transform="shrink-3 down-2"></span>
            </button>
            
            <!-- <a class="btn btn-sm btn-falcon-default py-0 px-2 d-none filter-button" type="button"
              href="#filter-offcanvas" data-bs-toggle="offcanvas">
              <span class="fas fa-ellipsis-h"></span>
            </a> -->
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="inbox_msg">
        <!-- Sidebar -->
        <div class="inbox_people">
          <div class="headind_srch p-2">
            <input v-model="timesheetStore.searchQuery.value" type="text" class="form-control" placeholder="Search employee..." />
          </div>
          <timesheet-details-simplebar :timesheet="timesheetStore.filteredEmployees.value" @selectEmployee="handleSelectEmployee" />
        </div>

        <!-- Timesheet Details -->
        <div class="time_details_content">
          <div class="card shadow-none border">
            <Loading :isVisible="timesheetStore.isLoading.value" />

            <!-- Tabs -->
              <div class="sticky-header border-bottom">
                <div class="card-header bg-body-tertiary py-2 px-3 mx-0">
                  <div class="d-flex flex-md-row align-items-center justify-content-between">
                    <div>
                      <div class="d-flex align-items-center gap-3" v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length">
                        <div class="avatar avatar-2xl status-online flex-shrink-0">
                          <img class="rounded-circle"
                            :src="`${ timesheetStore.selectedEmployee.value.profile ? timesheetStore.selectedEmployee.value.profile : '/assets/images/profile/default.webp' }`"
                            alt="">
                        </div>
                        <div class="d-flex flex-column justify-content-center">
                          <span class="fw-semi-bold chat-contact-content pe-3">{{ timesheetStore.selectedEmployee.value.empid }}</span>
                          <h6 class="mb-0 fw-semi-bold">
                            <span class="text-900">{{ timesheetStore.selectedEmployee.value.fullname }} </span>
                          </h6>
                          <p class="text-500 fs-11 mb-0">{{ timesheetStore.selectedEmployee.value.position }}</p>
                        </div>
                      </div>
                    </div>

                    <a class="btn btn-sm btn-falcon-default d-none filter-button" 
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#timesheet-mobile-drawer"
                        aria-controls="timesheet-mobile-drawer"
                    >
                      <span class="fas fa-chevron-down"></span>
                    </a>

                    <ul class="nav nav-pills" role="tablist">
                      <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-wizard-step="1" data-bs-toggle="pill"
                          data-bs-target="#form-wizard-tab1" type="button" role="tab" aria-controls="form-wizard-tab1"
                          aria-selected="true" @click="setActiveTab(1)">
                          <span class="d-none d-md-inline-block fs-10">Timesheet</span>
                        </button>
                      </li>
                      <li class="nav-item" role="presentation">
                        <button class="nav-link" data-wizard-step="2" data-bs-toggle="pill"
                          data-bs-target="#form-wizard-tab2" type="button" role="tab" aria-controls="form-wizard-tab2"
                          aria-selected="false" tabindex="-1" @click="setActiveTab(2)">
                          <span class="d-none d-md-inline-block fs-10">Applications</span>
                        </button>
                      </li>
                    </ul>
                  </div>
                </div>

                <!-- Progress Bar -->
                <div class="progress" role="progressbar" style="height: 2px;">
                  <div class="progress-bar"></div>
                </div>
              </div>
              
              <timesheet-details-mobile-tab class="d-none mobile-tab" @tabChanged="setActiveTab" />

              <!-- Table -->
              <div v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length">
                <simplebar style="max-height: 31.2rem;">
                  <timesheet-details-table :timesheet="timesheetStore.timesheet.value" :show-columns="activeTab" />
                </simplebar>
              </div>
              <div v-else>
                <div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted" style="height: 31.2rem">
                  <img src="/public/assets/images/illustrations/empty.png" alt="No Data" style="width: 120px; opacity: 0.7;" class="mb-3" />
                  <h5 class="mb-3 text-center">No Timesheet Data</h5>
                  <p class="mx-3 text-center">There are no timesheet records available for the selected employee and period.</p>
                </div>
              </div>
          </div>
        </div>
      </div>
    </div>
    <timesheet-details-drawer :timesheet="timesheetStore" @selectEmployee="handleSelectEmployee" @showFilterModal="showFilterModal = true" />
    <timesheet-details-filter-dialog v-model:show="showFilterModal" />
  </div>
</template>

<script setup>
import { ref, inject, onMounted } from "vue";
import { useToast } from "primevue/usetoast";
import { useTimesheetDetails } from "./script/useTimesheetDetails";

import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import TimesheetDetailsHeader from "./components/TimesheetDetailsHeader.vue";
import TimesheetDetailsSimplebar from "./components/TimesheetDetailsSimplebar.vue";
import TimesheetDetailsTable from "./components/TimesheetDetailsTable.vue";
import TimesheetDetailsDrawer from "./components/mobile/TimesheetDetailsDrawer.vue";
import TimesheetDetailsMobileTab from "./components/mobile/TimesheetDetailsMobileTab.vue";
import TimesheetDetailsFilterDialog from "./components/dialog/TimesheetDetailsFilterDialog.vue";
import simplebar from "simplebar-vue";
import { useRoute, useRouter } from "vue-router";

// Store & Router
const timesheetStore = useTimesheetDetails();
const router = useRouter();
const route = useRoute();

// State
const toast = useToast();
const activeTab = ref(1);
const periodChanged = ref({});
const empid = ref(route.query.empid);
const user = inject('user');
const showFilterModal = ref(false);

// Methods
const setActiveTab = (tab) => (activeTab.value = tab);

const onPeriodChanged = async (params) => {
  periodChanged.value = params;

  const routeParams = {
    empid: empid.value,
    from: timesheetStore.timesheet.value.period.period_start,
    to: timesheetStore.timesheet.value.period.period_end,
  };

  handleOnPeriodChange(routeParams, params);
};

const handleSelectEmployee = async (employee) => {
  empid.value = employee.empid;
  timesheetStore.isLoading.value = true;

  const period = periodChanged.value;
  const routeParams = {
    empid: empid.value,
    from: route.query.from,
    to: route.query.to,
  };

  await timesheetStore.fetchTimesheetDetails({ ...routeParams, ...period });
  router.push({
    path: "/timekeeping/timesheet-reports/timesheet-details",
    query: { ...routeParams },
  });
};

const handleOnPeriodChange = async (routeParams, params) => {
  timesheetStore.isLoading.value = true;
  await timesheetStore.fetchTimesheetDetails({ ...routeParams, ...params });
  const updateRouteParams = {
    empid: empid.value,
    from: timesheetStore.timesheet.value.period.period_start,
    to: timesheetStore.timesheet.value.period.period_end,
  };

  router.push({
    path: "/timekeeping/timesheet-reports/timesheet-details",
    query: updateRouteParams,
  });
};
</script>