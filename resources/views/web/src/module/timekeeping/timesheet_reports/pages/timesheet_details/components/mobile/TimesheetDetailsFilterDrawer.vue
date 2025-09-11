<style scoped></style>

<template>
  <div class="offcanvas offcanvas-end border-0 w-100" id="filter-offcanvas" tabindex="-1" v-offcanvas-back
    aria-labelledby="settings-offcanvas">
    <div class="offcanvas-header settings-panel-header justify-content-between bg-shape">
      <div class="z-1 py-1">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <h5 class="text-white mb-0 me-2">
            <span class="fas fa-filter me-2 fs-9"></span>Filter Timesheets
          </h5>
          <button class="btn btn-primary btn-sm rounded-pill mt-0 mb-0" data-theme-control="reset"
            @click="onPeriodChanged({ reload: 'reload' })" style="font-size:12px">
            <span class="fas fa-redo-alt me-1" data-fa-transform="shrink-3"></span>Reset
          </button>
        </div>
        <p class="mb-0 fs-10 text-white opacity-75">Refine your timesheets here.</p>
      </div>
      <div class="z-1" data-bs-theme="dark">
        <button class="btn-close z-1 mt-0" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
    </div>
    <div class="offcanvas-body scrollbar-overlay h-100" id="themeController">
      <!-- Static Filter Options -->
      <div>
        <h6 class="fw-bold mb-2">Filters</h6>

        <div class="mb-3">
          <label class="form-label">Cutoff Period</label>
          <!-- Existing Period Component -->
          <period-component :change_period_flag="data.timesheet.value.period?.check_period_flag"
            :data="{
              period: data.timesheet.value.period,
              selectedCutoffPeriod: data.selectedCutoffPeriod.value
            }" @periodChanged="onPeriodChanged" />
        </div>
        <!-- Filter 1: Department -->
        <div class="mb-3">
          <label for="department" class="form-label">Department</label>
          <select id="department" class="form-select">
            <option value="">All</option>
            <option value="hr">HR</option>
            <option value="finance">Finance</option>
            <option value="it">IT</option>
          </select>
        </div>

        <!-- Filter 2: Status -->
        <div class="mb-3">
          <label for="status" class="form-label">Status</label>
          <select id="status" class="form-select">
            <option value="">All</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="terminated">Terminated</option>
          </select>
        </div>

        <!-- Filter 3: Employee Type -->
        <div class="mb-3">
          <label for="employeeType" class="form-label">Employee Type</label>
          <select id="employeeType" class="form-select">
            <option value="">All</option>
            <option value="fulltime">Full-time</option>
            <option value="parttime">Part-time</option>
            <option value="contract">Contract</option>
          </select>
        </div>

        <!-- Apply Button -->
        <button class="btn btn-primary w-100" data-bs-dismiss="offcanvas" @click.prevent="applyFilters(data.timesheet.value.period)">Apply Filters</button>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref } from 'vue';
import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import { useRoute, useRouter } from "vue-router";

const props = defineProps({
  data: {
    type: Object,
    required: true
  }
});

const router = useRouter();
const route = useRoute();

const periodChanged = ref({});
const empid = ref(route.query.empid);

const onPeriodChanged = async (params) => {
  periodChanged.value = params;

  handleOnPeriodChange(params);
};


const handleOnPeriodChange = async (params) => {
  await http.post("api/timekeeping/getPeriod", params).then((res) => {
    props.data.timesheet.value.period = res.data.period;

    const sdate = res.data.period.period_start;
    const edate = res.data.period.period_end;
    props.data.selectedCutoffPeriod.value = [
        new Date(`${sdate}T00:00:00+08:00`),
        new Date(`${edate}T00:00:00+08:00`)
    ];
  })
};

const applyFilters = async (period) => {
  const updateRouteParams = {
    empid: empid.value,
    from: period.period_start,
    to: period.period_end,
  };

  props.data.isLoading.value = true;
  await props.data.getTimesheetDetails({ ...updateRouteParams }).then(() => {
    router.push({
      path: "/timekeeping/timesheet-reports/timesheet-details",
      query: updateRouteParams,
    });
  });
};
</script>