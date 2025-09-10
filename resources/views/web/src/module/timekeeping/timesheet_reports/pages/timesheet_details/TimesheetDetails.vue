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
  .header-filter {
    display: none !important;
  }
  .filter-button {
    display: inline-block !important;
  }
  .header-content {
    align-items: flex-start;
    gap: 0.5rem;
  }
}

.p-drawer {
  background: var(--falcon-emphasis-bg) !important;
  border: none !important;
}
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
              Employees <span>(100)</span>
            </span>
          </div>

          <!-- End: Period Selector + Buttons -->
          <div class="d-flex align-items-center">
            <period-component class="header-filter"
              :change_period_flag="timesheetStore.timesheet.value.period?.check_period_flag" :data="{
              period: timesheetStore.timesheet.value.period,
              selectedCutoffPeriod: timesheetStore.selectedCutoffPeriod.value
            }" @periodChanged="onPeriodChanged" />
            <button class="btn btn-falcon-default btn-sm ms-sm-1 me-2 header-filter" type="button">
              <span class="fas fa-filter" data-fa-transform="shrink-3 down-2"></span>
            </button>
            <button class="btn btn-sm btn-falcon-default py-0 px-2 d-none filter-button" data-bs-toggle="modal"
              data-bs-target="#staticBackdrop" type="button">
              <span class="fas fa-ellipsis-h"></span>
            </button>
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
                <div class="card-header bg-body-tertiary py-2 px-3 mx-0">
                  <div class="d-flex flex-md-row align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                      <div class="avatar avatar-2xl status-online flex-shrink-0">
                        <img class="rounded-circle"
                          :src="`${ timesheetStore.selectedEmployee.value.profile ? '/assets/images/profile/'+timesheetStore.selectedEmployee.value.profile : '/assets/images/profile/default.webp' }`"
                          alt="">
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <span class="fw-semi-bold chat-contact-content pe-3">{{
                          timesheetStore.selectedEmployee.value.empid }}</span>
                        <h6 class="mb-0 fw-semi-bold">
                          <span class="text-900">{{ timesheetStore.selectedEmployee.value.fullname }} </span>
                        </h6>
                        <p class="text-500 fs-11 mb-0">{{ timesheetStore.selectedEmployee.value.position }}</p>
                      </div>
                    </div>

                    <button class="btn btn-sm btn-falcon-default d-none filter-button" @click="visibleRight = true" type="button">
                      <span class="fas fa-chevron-down"></span>
                    </button>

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
    
    <Drawer v-model:visible="visibleRight" header="Select Employee" position="right">
        <IconField>
            <InputIcon class="fas fa-search" />
            <InputText v-model="value1" placeholder="Search" class="w-100" />
        </IconField>
        <OrderList v-model="products" dataKey="id" breakpoint="575px" scrollHeight="20rem">
            <template #option="{ option , selected }">
                <div class="flex flex-wrap p-1 items-center gap-4 w-full">
                    <img class="w-12 shrink-0 rounded" :src="'https://primefaces.org/cdn/primevue/images/product/' + option.image" :alt="option.name" />
                    <div class="flex-1 flex flex-col">
                        <span class="font-medium text-sm">{{ option.name }}</span>
                        <span :class="['text-sm', { 'text-surface-500 dark:text-surface-400': !selected, 'text-inherit': selected }]">{{ option.category }}</span>
                    </div>
                    <span class="font-bold sm:ml-8">${{ option.price }}</span>
                </div>
            </template>
        </OrderList>
    </Drawer>

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>This is some placeholder content to show the scrolling behavior for modals. We use repeated line breaks
              to demonstrate how content can exceed minimum inner height, thereby showing inner scrolling. When content
              becomes longer than the predefined max-height of modal, content will be cropped and scrollable within the
              modal.</p>
            <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
            <p>This content should appear at the bottom after you scroll.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Understood</button>
          </div>
        </div>
      </div>
    </div>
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
import simplebar from "simplebar-vue";
import { useRoute, useRouter } from "vue-router";

const products = ref(null);

onMounted(() => {
    products.value = [
      {
        id: '1000',
        code: 'f230fh0g3',
        name: 'Bamboo Watch',
        description: 'Product Description',
        image: 'bamboo-watch.jpg',
        price: 65,
        category: 'Accessories',
        quantity: 24,
        inventoryStatus: 'INSTOCK',
        rating: 5
    }
  ];
});

// Store & Router
const timesheetStore = useTimesheetDetails();
const router = useRouter();
const route = useRoute();
const visibleRight = ref(false);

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