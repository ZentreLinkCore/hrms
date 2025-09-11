<style scoped>

</style>

<template>
    <div class="offcanvas offcanvas-end border-0 w-100" id="filter-offcanvas" tabindex="-1" v-offcanvas-back aria-labelledby="settings-offcanvas">
        <div class="offcanvas-header settings-panel-header justify-content-between bg-shape">
            <div class="z-1 py-1">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h5 class="text-white mb-0 me-2">
                        <span class="fas fa-filter me-2 fs-9"></span>Filter Timesheets
                    </h5>
                    <button class="btn btn-primary btn-sm rounded-pill mt-0 mb-0" data-theme-control="reset" @click="onPeriodChanged({reload: 'reload'})" style="font-size:12px">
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
            <period-component
              :change_period_flag="data.timesheet.value.period?.check_period_flag" :data="{
              period: data.timesheet.value.period,
              selectedCutoffPeriod: data.selectedCutoffPeriod.value
            }" @periodChanged="onPeriodChanged" :reload="false" />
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
  
  const routeParams = {
    empid: empid.value,
    from: props.data.timesheet.value.period.period_start,
    to: props.data.timesheet.value.period.period_end,
  };
  
  handleOnPeriodChange(routeParams, params);
};


const handleOnPeriodChange = async (routeParams, params) => {
  props.data.isLoading.value = true;
  await props.data.getTimesheetDetails({ ...routeParams, ...params });
  const updateRouteParams = {
    empid: empid.value,
    from: props.data.timesheet.value.period.period_start,
    to: props.data.timesheet.value.period.period_end,
  };

  router.push({
    path: "/timekeeping/timesheet-reports/timesheet-details",
    query: updateRouteParams,
  });
};
</script>