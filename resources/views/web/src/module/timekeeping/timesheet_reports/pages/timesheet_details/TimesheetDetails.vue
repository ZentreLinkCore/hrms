<style lang="scss">
@use './assets/scss/TimesheetDetails.scss';

@media (max-width: 991px) {
  .inbox_people {
    display: none !important;
  }
  
  .time_details_content {
    margin: 0 !important;
    width: 100% !important;
  }
  
  .chevron-left {
    display: inline-block !important;
  }
}

@media (max-width: 767px) {
  .nav-pills {
    display: none !important;
  } 
}
</style>

<template>
  <div class="page-content">
    <timesheet-details-header />

    <div class="card shadow-none">
      <!-- Card Header -->
      <div class="card-header bg-body-tertiary">
        <div class="d-flex align-items-center justify-content-between">

          <!-- Period Selector -->
          <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
            <period-component :change_period_flag="timesheetStore.timesheet.value.period?.check_period_flag" :data="{
              period: timesheetStore.timesheet.value.period,
              selectedCutoffPeriod: timesheetStore.selectedCutoffPeriod.value
            }" @periodChanged="onPeriodChanged" />
          </div>

          <!-- Status + Employee Count -->
          <div class="d-flex align-items-center">
            <span class="me-2">
              Status <span class="badge rounded-pill badge-subtle-success">Active</span>
            </span>
            <span class="me-2">
              Employees <span class="d-none d-sm-inline-block">(100)</span>
            </span>
          </div>

        </div>
      </div>

      <!-- Content -->
      <div class="inbox_msg">
        <!-- Sidebar -->
        <div class="inbox_people">
          <div class="headind_srch p-2">
            <input v-model="searchQuery" type="text" class="form-control" placeholder="Search employee..." />
          </div>
          <timesheet-details-simplebar :timesheet="timesheetStore.timesheet" @selectEmployee="handleSelectEmployee" />
        </div>

        <!-- Timesheet Details -->
        <div class="time_details_content">
          <div class="card shadow-none border">
            <Loading :isVisible="timesheetStore.isLoading.value" />

            <!-- Tabs -->
            <div v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length">
              <div class="sticky-header">
                <div class="card-header bg-body-tertiary py-3 mx-0">
                  <div class="d-flex flex-md-row align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                      <a class="text-700 d-flex align-items-center d-none chevron-left" type="button">
                        <i class="fas fa-chevron-left"></i>
                      </a>
                      <div class="avatar avatar-2xl status-online flex-shrink-0">
                        <img class="rounded-circle"
                            :src="`${ timesheetStore.selectedEmployee.value.profile ? '/assets/images/profile/'+timesheetStore.selectedEmployee.value.profile : '/assets/images/profile/default.webp' }`"
                            alt="">
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="mb-0 fw-semi-bold">
                          <a class="stretched-link text-900">
                            {{ timesheetStore.selectedEmployee.value.empid }} {{ timesheetStore.selectedEmployee.value.fullname }}
                          </a>
                        </h6>
                        <p class="text-500 fs-11 mb-0">{{ timesheetStore.selectedEmployee.value.position }}</p>
                      </div>
                    </div>
                    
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

              <!-- Table -->
              <simplebar style="max-height: 31.2rem;">
                <timesheet-details-table :timesheet="timesheetStore.timesheet.value" :show-columns="activeTab" />
              </simplebar>
            </div>
            <!-- Empty State -->
            <div v-else class="d-flex flex-column align-items-center justify-content-center no-data py-5 text-muted">
              <img src="/public/assets/images/illustrations/empty.png" alt="No Timesheet Data" class="mb-3"
                style="width: 120px; opacity: 0.7;" />
              <h5 class="mb-1">No Timesheet Records</h5>
              <p class="mb-0">
                No employees are currently selected to display timesheet entries.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, inject } from "vue";
import { useToast } from "primevue/usetoast";
import { useTimesheetDetails } from "./script/useTimesheetDetails";

import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import TimesheetDetailsHeader from "./components/TimesheetDetailsHeader.vue";
import TimesheetDetailsSimplebar from "./components/TimesheetDetailsSimplebar.vue";
import TimesheetDetailsTable from "./components/TimesheetDetailsTable.vue";
import simplebar from "simplebar-vue";
import { useRoute, useRouter } from "vue-router";

// Store & Router
const timesheetStore = useTimesheetDetails();
const router = useRouter();
const route = useRoute();

// State
const toast = useToast();
const activeTab = ref(1);
const searchQuery = ref("");
const periodChanged = ref({});
const empid = ref(route.query.empid);
const user = inject('user');
const selectedEmployee = ref({});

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

  await timesheetStore.getTimesheetDetails({ ...routeParams, ...period });
  router.push({
    path: "/timekeeping/timesheet-reports/timesheet-details",
    query: { ...routeParams },
  });
  
  selectedEmployee.value = employee;
};

const handleOnPeriodChange = async (routeParams, params) => {
  timesheetStore.isLoading.value = true;
  await timesheetStore.getTimesheetDetails({ ...routeParams, ...params });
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